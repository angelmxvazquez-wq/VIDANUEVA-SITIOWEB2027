<?php
/**
 * Peticiones (canción, saludo, oración) y mensajes de contacto.
 * Se guardan en el menú "Peticiones" y se envían por correo.
 */
defined( 'ABSPATH' ) || exit;

function vn_tipos_peticion() {
	return array( 'cancion' => 'Petición de canción', 'saludo' => 'Saludo', 'oracion' => 'Petición de oración', 'contacto' => 'Mensaje de contacto' );
}

add_action( 'init', function () {
	register_post_type( 'peticion', array(
		'labels'          => array( 'name' => 'Peticiones', 'singular_name' => 'Petición', 'all_items' => 'Todas las peticiones', 'edit_item' => 'Ver petición', 'not_found' => 'Sin peticiones' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 6,
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

/** Formulario reutilizable. $tipos: claves permitidas. */
function vn_formulario_peticion( $tipos = array( 'cancion', 'saludo', 'oracion' ), $boton = 'Enviar' ) {
	$todos = vn_tipos_peticion();
	ob_start();
	?>
	<form class="vn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="vn_peticion">
		<?php wp_nonce_field( 'vn_peticion', 'vn_nonce' ); ?>
		<div class="vn-form__fila">
			<label>Nombre<input type="text" name="nombre" required maxlength="80" autocomplete="name"></label>
			<?php if ( count( $tipos ) > 1 ) : ?>
				<label>¿Qué deseas enviar?
					<select name="tipo">
						<?php foreach ( $tipos as $t ) : ?>
							<option value="<?php echo esc_attr( $t ); ?>"><?php echo esc_html( $todos[ $t ] ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php else : ?>
				<input type="hidden" name="tipo" value="<?php echo esc_attr( $tipos[0] ); ?>">
				<label>Teléfono o correo<input type="text" name="contacto" maxlength="120"></label>
			<?php endif; ?>
		</div>
		<label>Mensaje<textarea name="mensaje" rows="4" required maxlength="2000"></textarea></label>
		<label class="vn-oculto" aria-hidden="true">Sitio web<input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label>
		<label class="vn-form__aviso"><input type="checkbox" name="acepto" value="1" required> <span>He leído el <a href="<?php echo esc_url( vn_url_pagina( 'aviso-de-privacidad' ) ); ?>">aviso de privacidad</a>.</span></label>
		<button type="submit" class="vn-boton"><?php echo esc_html( $boton ); ?></button>
		<p class="vn-form__estado" role="status" aria-live="polite"><?php
			if ( isset( $_GET['vn_enviado'] ) ) {
				echo '1' === $_GET['vn_enviado'] ? '¡Gracias! Recibimos tu mensaje.' : 'No se pudo enviar. Intenta de nuevo en un momento.';
			}
		?></p>
	</form>
	<?php
	return ob_get_clean();
}

function vn_procesar_peticion() {
	$ajax = ! empty( $_SERVER['HTTP_X_REQUESTED_WITH'] );
	$ok   = false;
	$msg  = 'No se pudo enviar. Intenta de nuevo en un momento.';
	$ip   = md5( ( $_SERVER['REMOTE_ADDR'] ?? '' ) . wp_salt() );

	if ( ! wp_verify_nonce( sanitize_key( $_POST['vn_nonce'] ?? '' ), 'vn_peticion' ) ) {
		$msg = 'La página caducó. Recárgala e intenta de nuevo.';
	} elseif ( ! empty( $_POST['sitio_web'] ) ) {
		$ok = true; // robot: se ignora en silencio
	} elseif ( get_transient( 'vn_pet_' . $ip ) ) {
		$msg = 'Espera un minuto antes de enviar otro mensaje.';
	} else {
		$nombre   = sanitize_text_field( wp_unslash( $_POST['nombre'] ?? '' ) );
		$mensaje  = sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ?? '' ) );
		$contacto = sanitize_text_field( wp_unslash( $_POST['contacto'] ?? '' ) );
		$tipos    = vn_tipos_peticion();
		$tipo     = sanitize_key( $_POST['tipo'] ?? 'saludo' );
		$tipo     = isset( $tipos[ $tipo ] ) ? $tipo : 'saludo';
		if ( $nombre && $mensaje ) {
			$id = wp_insert_post( array(
				'post_type'    => 'peticion',
				'post_status'  => 'private',
				'post_title'   => $tipos[ $tipo ] . ' — ' . $nombre,
				'post_content' => $mensaje . ( $contacto ? "\n\nContacto: " . $contacto : '' ),
			) );
			if ( $id && ! is_wp_error( $id ) ) {
				$ok  = true;
				$msg = '¡Gracias, ' . $nombre . '! Recibimos tu mensaje.';
				set_transient( 'vn_pet_' . $ip, 1, MINUTE_IN_SECONDS );
				$para = vn_opcion( 'correo' ) ?: get_option( 'admin_email' );
				wp_mail( $para, '[Vida Nueva] ' . $tipos[ $tipo ] . ' de ' . $nombre, $mensaje . ( $contacto ? "\n\nContacto: " . $contacto : '' ) . "\n\nVer todas: " . admin_url( 'edit.php?post_type=peticion' ) );
			}
		} else {
			$msg = 'Escribe tu nombre y tu mensaje.';
		}
	}
	if ( $ajax ) {
		wp_send_json( array( 'ok' => $ok, 'mensaje' => $msg ) );
	}
	wp_safe_redirect( add_query_arg( 'vn_enviado', $ok ? '1' : '0', wp_get_referer() ?: home_url( '/' ) ) . '#peticiones' );
	exit;
}
add_action( 'admin_post_vn_peticion', 'vn_procesar_peticion' );
add_action( 'admin_post_nopriv_vn_peticion', 'vn_procesar_peticion' );

/* Contador de peticiones nuevas en el menú */
add_action( 'admin_menu', function () {
	global $menu;
	$n = (int) get_transient( 'vn_pet_nuevas' );
	if ( false === get_transient( 'vn_pet_nuevas' ) ) {
		$n = count( get_posts( array( 'post_type' => 'peticion', 'post_status' => 'private', 'date_query' => array( array( 'after' => '1 day ago' ) ), 'numberposts' => 99, 'fields' => 'ids' ) ) );
		set_transient( 'vn_pet_nuevas', $n, 5 * MINUTE_IN_SECONDS );
	}
	foreach ( (array) $menu as $i => $m ) {
		if ( isset( $m[2] ) && 'edit.php?post_type=peticion' === $m[2] && $n ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod">' . $n . '</span>';
		}
	}
}, 99 );
