<?php
/**
 * Panel "Vida Nueva" en el escritorio de WordPress.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
	register_setting( 'vn_opciones_grupo', 'vn_opciones', array(
		'type'              => 'array',
		'sanitize_callback' => 'vn_sanitizar_opciones',
	) );
} );

function vn_campos_opciones() {
	return array(
		'Estación'      => array(
			'siglas'  => array( 'Siglas', 'text' ),
			'eslogan' => array( 'Eslogan', 'text' ),
		),
		'Contacto'      => array(
			'telefono'  => array( 'Teléfono', 'text' ),
			'whatsapp'  => array( 'WhatsApp (con 52, solo números)', 'text', 'Ejemplo: 529993546914' ),
			'correo'    => array( 'Correo de contacto', 'email', 'Aquí llegan las peticiones y mensajes. Si lo dejas vacío se usa el correo del administrador.' ),
			'direccion' => array( 'Dirección', 'textarea' ),
		),
		'Redes sociales' => array(
			'facebook'  => array( 'Facebook (URL)', 'url' ),
			'instagram' => array( 'Instagram (URL)', 'url' ),
			'youtube'   => array( 'YouTube (URL del canal)', 'url' ),
			'tiktok'    => array( 'TikTok (URL)', 'url' ),
		),
		'Radio en vivo' => array(
			'stream'        => array( 'URL del stream', 'url' ),
			'metadatos_url' => array( 'URL de metadatos (opcional)', 'url', 'Déjalo vacío: el tema detecta solo cómo leer el nombre de la canción. Úsalo solo si tu proveedor te da una URL específica.' ),
			'zona'          => array( 'Zona horaria de la programación', 'text', 'Mérida: America/Merida' ),
			'musica_nombre' => array( 'Texto cuando no hay programa ni datos de canción', 'text' ),
		),
		'YouTube'       => array(
			'yt_canal_id' => array( 'ID del canal (se detecta solo)', 'text', 'Empieza con UC… Se obtiene automáticamente de la URL del canal.' ),
			'yt_api_key'  => array( 'Clave de API de YouTube (opcional)', 'text', 'Sin clave se importan los 15 videos más recientes cada hora. Con clave se importa todo el historial del canal.' ),
			'yt_auto'     => array( 'Importar videos automáticamente cada hora', 'checkbox' ),
		),
	);
}

function vn_sanitizar_opciones( $in ) {
	$out = get_option( 'vn_opciones', array() );
	foreach ( vn_campos_opciones() as $campos ) {
		foreach ( $campos as $k => $c ) {
			$v = isset( $in[ $k ] ) ? $in[ $k ] : '';
			switch ( $c[1] ) {
				case 'url':
					$out[ $k ] = esc_url_raw( trim( $v ) );
					break;
				case 'email':
					$out[ $k ] = sanitize_email( $v );
					break;
				case 'textarea':
					$out[ $k ] = sanitize_textarea_field( $v );
					break;
				case 'checkbox':
					$out[ $k ] = $v ? '1' : '0';
					break;
				default:
					$out[ $k ] = sanitize_text_field( $v );
			}
		}
	}
	// Si cambia el stream o el canal, volver a detectar.
	$antes = get_option( 'vn_opciones', array() );
	if ( ( $antes['stream'] ?? '' ) !== $out['stream'] || ( $antes['metadatos_url'] ?? '' ) !== $out['metadatos_url'] ) {
		delete_option( 'vn_meta_metodo' );
		delete_transient( 'vn_meta_sin_servidor' );
	}
	if ( ( $antes['youtube'] ?? '' ) !== $out['youtube'] ) {
		$out['yt_canal_id'] = '';
	}
	return $out;
}

add_action( 'admin_menu', function () {
	add_menu_page( 'Vida Nueva', 'Vida Nueva', 'manage_options', 'vidanueva', 'vn_pagina_opciones', 'dashicons-microphone', 3 );
	add_submenu_page( 'vidanueva', 'Ajustes de la estación', 'Ajustes', 'manage_options', 'vidanueva', 'vn_pagina_opciones' );
} );

function vn_pagina_opciones() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o = wp_parse_args( get_option( 'vn_opciones', array() ), vn_opciones_defecto() );
	?>
	<div class="wrap">
		<h1>Vida Nueva 101.9 FM · Ajustes</h1>
		<?php if ( isset( $_GET['vn_msg'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( wp_unslash( $_GET['vn_msg'] ) ); ?></p></div>
		<?php endif; ?>

		<div style="display:flex;flex-wrap:wrap;gap:16px;margin:16px 0">
			<div class="card" style="margin:0;max-width:420px">
				<h2>Videos de YouTube</h2>
				<p><?php echo esc_html( vn_youtube_estado() ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'vn_importar' ); ?>
					<input type="hidden" name="action" value="vn_importar_videos">
					<?php submit_button( 'Importar videos ahora', 'secondary', 'submit', false ); ?>
				</form>
			</div>
			<div class="card" style="margin:0;max-width:420px">
				<h2>Nombre de la canción</h2>
				<p><?php echo esc_html( vn_metadatos_estado() ); ?></p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'vn_probar_meta' ); ?>
					<input type="hidden" name="action" value="vn_probar_metadatos">
					<?php submit_button( 'Probar ahora', 'secondary', 'submit', false ); ?>
				</form>
			</div>
			<div class="card" style="margin:0;max-width:420px">
				<h2>Contenido inicial</h2>
				<p>Crea lo que falte: páginas, menús, programas y horarios. No borra ni cambia lo que ya existe.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'vn_instalar' ); ?>
					<input type="hidden" name="action" value="vn_instalar">
					<?php submit_button( 'Crear contenido que falte', 'secondary', 'submit', false ); ?>
				</form>
			</div>
		</div>

		<form method="post" action="options.php">
			<?php settings_fields( 'vn_opciones_grupo' ); ?>
			<?php foreach ( vn_campos_opciones() as $titulo => $campos ) : ?>
				<h2 class="title"><?php echo esc_html( $titulo ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( $campos as $k => $c ) :
						$id = 'vn_' . $k;
						$n  = 'vn_opciones[' . $k . ']';
						$v  = isset( $o[ $k ] ) ? $o[ $k ] : '';
						?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $c[0] ); ?></label></th>
							<td>
								<?php if ( 'textarea' === $c[1] ) : ?>
									<textarea class="large-text" rows="3" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $n ); ?>"><?php echo esc_textarea( $v ); ?></textarea>
								<?php elseif ( 'checkbox' === $c[1] ) : ?>
									<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $n ); ?>" value="1" <?php checked( '1', $v ); ?>>
								<?php else : ?>
									<input class="regular-text" type="<?php echo esc_attr( 'url' === $c[1] ? 'url' : ( 'email' === $c[1] ? 'email' : 'text' ) ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $n ); ?>" value="<?php echo esc_attr( $v ); ?>">
								<?php endif; ?>
								<?php if ( ! empty( $c[2] ) ) : ?>
									<p class="description"><?php echo esc_html( $c[2] ); ?></p>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php submit_button( 'Guardar ajustes' ); ?>
		</form>

		<h2 class="title">¿Dónde se edita cada cosa?</h2>
		<ul style="list-style:disc;padding-left:20px">
			<li><strong>Logo:</strong> Apariencia → Personalizar → Identidad del sitio.</li>
			<li><strong>Programas, horarios y banners del slider:</strong> menú <em>Programas</em>.</li>
			<li><strong>Videos (Revive nuestros programas):</strong> menú <em>Videos</em>. Se importan solos de YouTube.</li>
			<li><strong>Texto de Nosotros, Misión, Visión y Valores:</strong> Páginas → Nosotros.</li>
			<li><strong>Peticiones y mensajes recibidos:</strong> menú <em>Peticiones</em>.</li>
			<li><strong>Menús:</strong> Apariencia → Menús.</li>
		</ul>
	</div>
	<?php
}

/** Redirige de vuelta al panel con un mensaje. */
function vn_volver_al_panel( $mensaje ) {
	wp_safe_redirect( add_query_arg( 'vn_msg', rawurlencode( $mensaje ), admin_url( 'admin.php?page=vidanueva' ) ) );
	exit;
}
