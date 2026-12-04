<?php
/**
 * Tipo de contenido "Programa": nombre, horarios, locutor y banners del slider.
 */
defined( 'ABSPATH' ) || exit;

function vn_dias() {
	return array( 1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 0 => 'Domingo' );
}

add_action( 'init', function () {
	register_post_type( 'programa', array(
		'labels'       => array(
			'name'               => 'Programas',
			'singular_name'      => 'Programa',
			'add_new'            => 'Añadir programa',
			'add_new_item'       => 'Añadir programa',
			'edit_item'          => 'Editar programa',
			'all_items'          => 'Todos los programas',
			'featured_image'     => 'Banner para computadora (1920 × 800 px)',
			'set_featured_image' => 'Subir banner para computadora',
			'remove_featured_image' => 'Quitar banner',
			'use_featured_image' => 'Usar como banner',
			'not_found'          => 'No hay programas',
		),
		'public'       => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-format-audio',
		'menu_position'=> 4,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
		'rewrite'      => array( 'slug' => 'programa' ),
		'show_in_rest' => true,
	) );
} );

/* ---------- Datos ---------- */

/** Horarios de un programa: lista de array( 'dias' => int[], 'inicio' => 'HH:MM', 'fin' => 'HH:MM' ). */
function vn_programa_horarios( $id ) {
	$h = get_post_meta( $id, '_vn_horarios', true );
	return is_array( $h ) ? $h : array();
}

/** Todos los programas publicados con su información. */
function vn_programas() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$cache = array();
	$q     = get_posts( array( 'post_type' => 'programa', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC' ) ) );
	foreach ( $q as $p ) {
		$cache[ $p->ID ] = array(
			'id'          => $p->ID,
			'nombre'      => get_the_title( $p ),
			'url'         => get_permalink( $p ),
			'locutor'     => get_post_meta( $p->ID, '_vn_locutor', true ),
			'horarios'    => vn_programa_horarios( $p->ID ),
			'imagen'      => get_the_post_thumbnail_url( $p, 'vn-banner' ),
			'imagen_movil'=> ( $m = (int) get_post_meta( $p->ID, '_vn_banner_movil', true ) ) ? wp_get_attachment_image_url( $m, 'vn-banner-movil' ) : '',
			'miniatura'   => get_the_post_thumbnail_url( $p, 'vn-tarjeta' ),
			'color'       => get_post_meta( $p->ID, '_vn_color', true ) ?: '#12233f',
			'en_slider'   => '0' !== get_post_meta( $p->ID, '_vn_en_slider', true ),
			'con_texto'   => '1' === get_post_meta( $p->ID, '_vn_banner_con_texto', true ),
			'resumen'     => has_excerpt( $p ) ? get_the_excerpt( $p ) : '',
		);
	}
	return $cache;
}

/** Programas de un día (0 = domingo), ordenados por hora. */
function vn_programacion_dia( $dia ) {
	$lista = array();
	foreach ( vn_programas() as $p ) {
		foreach ( $p['horarios'] as $h ) {
			if ( in_array( (int) $dia, array_map( 'intval', (array) $h['dias'] ), true ) ) {
				$lista[] = array( 'programa' => $p, 'inicio' => $h['inicio'], 'fin' => $h['fin'] );
			}
		}
	}
	usort( $lista, function ( $a, $b ) {
		return strcmp( $a['inicio'], $b['inicio'] );
	} );
	return $lista;
}

/** Texto de horario legible: "Lunes a viernes · 6:30 a 8:30 a. m." */
function vn_hora( $hm ) {
	list( $h, $m ) = array_map( 'intval', explode( ':', $hm . ':0' ) );
	$suf = $h < 12 || 24 === $h ? 'a. m.' : 'p. m.';
	$h12 = $h % 12 ?: 12;
	return $h12 . ':' . str_pad( $m, 2, '0', STR_PAD_LEFT ) . ' ' . $suf;
}

function vn_texto_dias( $dias ) {
	$dias = array_map( 'intval', (array) $dias );
	sort( $dias );
	$n = vn_dias();
	if ( array( 1, 2, 3, 4, 5 ) === $dias ) {
		return 'Lunes a viernes';
	}
	if ( array( 0, 1, 2, 3, 4, 5, 6 ) === $dias ) {
		return 'Todos los días';
	}
	if ( array( 0, 6 ) === $dias ) {
		return 'Fines de semana';
	}
	// Lunes primero, domingo al final.
	usort( $dias, function ( $a, $b ) {
		return ( $a ?: 7 ) - ( $b ?: 7 );
	} );
	$nombres = array_map( function ( $d ) use ( $n ) {
		return $n[ $d ];
	}, $dias );
	if ( count( $nombres ) > 1 ) {
		$primero = array_shift( $nombres );
		$resto   = array_map( 'mb_strtolower', $nombres );
		$ultimo  = array_pop( $resto );
		return implode( ', ', array_merge( array( $primero ), $resto ) ) . ' y ' . $ultimo;
	}
	if ( ! $nombres ) {
		return '';
	}
	// Lunes a viernes ya terminan en "s"; sábado y domingo van en plural.
	return 's' === substr( $nombres[0], -1 ) ? $nombres[0] : $nombres[0] . 's';
}

function vn_texto_horario( $h ) {
	$t = vn_hora( $h['inicio'] ) . ' a ' . vn_hora( $h['fin'] );
	// "6:30 a. m. a 8:30 a. m." -> "6:30 a 8:30 a. m."
	$t = preg_replace( '/^(\S+) (a\. m\.|p\. m\.) a (\S+) \2$/', '$1 a $3 $2', $t );
	return vn_texto_dias( $h['dias'] ) . ' · ' . $t;
}

/* ---------- Editor (meta box) ---------- */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'vn_programa_datos', 'Horarios y detalles del programa', 'vn_metabox_programa', 'programa', 'normal', 'high' );
} );

function vn_metabox_programa( $post ) {
	wp_nonce_field( 'vn_programa', 'vn_programa_nonce' );
	$horarios = vn_programa_horarios( $post->ID );
	$filas    = max( 3, count( $horarios ) + 1 );
	$locutor  = get_post_meta( $post->ID, '_vn_locutor', true );
	$color    = get_post_meta( $post->ID, '_vn_color', true ) ?: '#12233f';
	$slider   = '0' !== get_post_meta( $post->ID, '_vn_en_slider', true );
	$contexto = '1' === get_post_meta( $post->ID, '_vn_banner_con_texto', true );
	$movil    = (int) get_post_meta( $post->ID, '_vn_banner_movil', true );
	?>
	<style>
		.vn-hor td, .vn-hor th { padding: 6px 8px; } .vn-hor label { margin-right: 8px; white-space: nowrap; }
		.vn-movil-prev img { max-width: 160px; height: auto; display: block; margin: 6px 0; border-radius: 6px; }
	</style>
	<p><strong>Horarios al aire</strong> (puedes poner varios, por ejemplo mañana y tarde).</p>
	<table class="widefat striped vn-hor">
		<thead><tr><th>Días</th><th>Inicio</th><th>Fin</th></tr></thead>
		<tbody>
		<?php for ( $i = 0; $i < $filas; $i++ ) :
			$h = isset( $horarios[ $i ] ) ? $horarios[ $i ] : array( 'dias' => array(), 'inicio' => '', 'fin' => '' );
			$d = array_map( 'intval', (array) $h['dias'] );
			?>
			<tr>
				<td>
					<?php foreach ( vn_dias() as $num => $nombre ) : ?>
						<label><input type="checkbox" name="vn_h[<?php echo (int) $i; ?>][dias][]" value="<?php echo (int) $num; ?>" <?php checked( in_array( $num, $d, true ) ); ?>> <?php echo esc_html( mb_substr( $nombre, 0, 3 ) ); ?></label>
					<?php endforeach; ?>
				</td>
				<td><input type="time" name="vn_h[<?php echo (int) $i; ?>][inicio]" value="<?php echo esc_attr( $h['inicio'] ); ?>"></td>
				<td><input type="time" name="vn_h[<?php echo (int) $i; ?>][fin]" value="<?php echo esc_attr( $h['fin'] ); ?>"></td>
			</tr>
		<?php endfor; ?>
		</tbody>
	</table>
	<p class="description">Guarda para que aparezca otra fila vacía. Para borrar un horario, desmarca todos sus días.</p>

	<table class="form-table" role="presentation">
		<tr>
			<th><label for="vn_locutor">Locutor(es)</label></th>
			<td><input class="regular-text" id="vn_locutor" name="vn_locutor" value="<?php echo esc_attr( $locutor ); ?>" placeholder="Ej. Ana López y Juan Pérez"></td>
		</tr>
		<tr>
			<th>Banner para celular</th>
			<td>
				<div class="vn-movil-prev"><?php echo $movil ? wp_get_attachment_image( $movil, 'medium' ) : ''; ?></div>
				<input type="hidden" name="vn_banner_movil" id="vn_banner_movil" value="<?php echo (int) $movil; ?>">
				<button type="button" class="button" id="vn_movil_elegir">Elegir imagen</button>
				<button type="button" class="button-link" id="vn_movil_quitar" <?php echo $movil ? '' : 'hidden'; ?>>Quitar</button>
				<p class="description">Vertical, 1080 × 1350 px. Opcional: si no hay, se usa el banner de computadora.</p>
			</td>
		</tr>
		<tr>
			<th>Slider de inicio</th>
			<td>
				<label><input type="checkbox" name="vn_en_slider" value="1" <?php checked( $slider ); ?>> Mostrar este programa en el slider</label><br>
				<label><input type="checkbox" name="vn_banner_con_texto" value="1" <?php checked( $contexto ); ?>> Mi banner ya trae el nombre y horario escritos (no poner texto encima)</label>
			</td>
		</tr>
		<tr>
			<th><label for="vn_color">Color de fondo</label></th>
			<td><input type="color" id="vn_color" name="vn_color" value="<?php echo esc_attr( $color ); ?>"> <span class="description">Se usa mientras no subas un banner.</span></td>
		</tr>
	</table>
	<p class="description"><strong>Banner para computadora:</strong> usa la caja «Banner para computadora» de la derecha (1920 × 800 px). El orden en el slider se cambia en «Atributos → Orden».</p>
	<script>
	jQuery(function ($) {
		var marco;
		$('#vn_movil_elegir').on('click', function (e) {
			e.preventDefault();
			marco = marco || wp.media({ title: 'Banner para celular', library: { type: 'image' }, multiple: false });
			marco.off('select').on('select', function () {
				var a = marco.state().get('selection').first().toJSON();
				$('#vn_banner_movil').val(a.id);
				$('.vn-movil-prev').html('<img src="' + (a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url) + '" alt="">');
				$('#vn_movil_quitar').prop('hidden', false);
			});
			marco.open();
		});
		$('#vn_movil_quitar').on('click', function () {
			$('#vn_banner_movil').val('');
			$('.vn-movil-prev').empty();
			$(this).prop('hidden', true);
		});
	});
	</script>
	<?php
}

add_action( 'admin_enqueue_scripts', function () {
	$s = get_current_screen();
	if ( $s && 'programa' === $s->post_type ) {
		wp_enqueue_media();
	}
} );

add_action( 'save_post_programa', function ( $id ) {
	if ( ! isset( $_POST['vn_programa_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vn_programa_nonce'] ), 'vn_programa' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$horarios = array();
	foreach ( (array) ( $_POST['vn_h'] ?? array() ) as $h ) {
		$dias   = array_values( array_unique( array_map( 'intval', (array) ( $h['dias'] ?? array() ) ) ) );
		$inicio = preg_match( '/^\d{2}:\d{2}$/', $h['inicio'] ?? '' ) ? $h['inicio'] : '';
		$fin    = preg_match( '/^\d{2}:\d{2}$/', $h['fin'] ?? '' ) ? $h['fin'] : '';
		if ( $dias && $inicio && $fin ) {
			$horarios[] = array( 'dias' => $dias, 'inicio' => $inicio, 'fin' => $fin );
		}
	}
	update_post_meta( $id, '_vn_horarios', $horarios );
	update_post_meta( $id, '_vn_locutor', sanitize_text_field( wp_unslash( $_POST['vn_locutor'] ?? '' ) ) );
	update_post_meta( $id, '_vn_banner_movil', absint( $_POST['vn_banner_movil'] ?? 0 ) );
	update_post_meta( $id, '_vn_en_slider', empty( $_POST['vn_en_slider'] ) ? '0' : '1' );
	update_post_meta( $id, '_vn_banner_con_texto', empty( $_POST['vn_banner_con_texto'] ) ? '0' : '1' );
	update_post_meta( $id, '_vn_color', sanitize_hex_color( wp_unslash( $_POST['vn_color'] ?? '' ) ) ?: '#12233f' );
} );

/* Columnas en la lista de programas */
add_filter( 'manage_programa_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2, true ) + array( 'vn_banner' => 'Banner', 'vn_horario' => 'Horario' ) + array_slice( $c, 2, null, true );
} );
add_action( 'manage_programa_posts_custom_column', function ( $col, $id ) {
	if ( 'vn_horario' === $col ) {
		echo esc_html( implode( ' | ', array_map( 'vn_texto_horario', vn_programa_horarios( $id ) ) ) ?: '—' );
	}
	if ( 'vn_banner' === $col ) {
		echo has_post_thumbnail( $id ) ? get_the_post_thumbnail( $id, array( 96, 40 ) ) : '<span style="color:#b32d2e">Falta banner</span>';
	}
}, 10, 2 );
