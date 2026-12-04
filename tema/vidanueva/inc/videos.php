<?php
/**
 * Tipo de contenido "Video" para "Revive nuestros programas".
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'video', array(
		'labels'             => array(
			'name'          => 'Videos',
			'singular_name' => 'Video',
			'add_new'       => 'Añadir video',
			'add_new_item'  => 'Añadir video de YouTube',
			'edit_item'     => 'Editar video',
			'all_items'     => 'Todos los videos',
			'not_found'     => 'No hay videos todavía',
			'search_items'  => 'Buscar videos',
		),
		'public'             => false,
		'show_ui'            => true,
		'show_in_rest'       => false,
		'menu_icon'          => 'dashicons-video-alt3',
		'menu_position'      => 5,
		'supports'           => array( 'title' ),
	) );
} );

function vn_youtube_id_de_url( $url ) {
	$url = trim( (string) $url );
	if ( preg_match( '/^[\w-]{11}$/', $url ) ) {
		return $url;
	}
	if ( preg_match( '~(?:youtu\.be/|v=|/embed/|/shorts/|/live/)([\w-]{11})~', $url, $m ) ) {
		return $m[1];
	}
	return '';
}

function vn_video_id( $post_id ) {
	return get_post_meta( $post_id, '_vn_yt_id', true );
}

function vn_video_miniatura( $yt_id, $calidad = 'hqdefault' ) {
	return 'https://i.ytimg.com/vi/' . rawurlencode( $yt_id ) . '/' . $calidad . '.jpg';
}

/** Busca el video por ID de YouTube. */
function vn_video_por_yt( $yt_id ) {
	$q = get_posts( array( 'post_type' => 'video', 'post_status' => 'any', 'meta_key' => '_vn_yt_id', 'meta_value' => $yt_id, 'numberposts' => 1, 'fields' => 'ids' ) );
	return $q ? (int) $q[0] : 0;
}

/** Programa que corresponde a un título de video (por coincidencia de nombre). */
function vn_programa_para_titulo( $titulo ) {
	$t      = ' ' . vn_normalizar( $titulo ) . ' ';
	$mejor  = 0;
	$largo  = 0;
	foreach ( vn_programas() as $p ) {
		$n = vn_normalizar( $p['nombre'] );
		if ( $n && false !== strpos( $t, ' ' . $n . ' ' ) && strlen( $n ) > $largo ) {
			$mejor = $p['id'];
			$largo = strlen( $n );
		}
	}
	return $mejor;
}

/* ---------- Editor ---------- */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'vn_video_datos', 'Video de YouTube', 'vn_metabox_video', 'video', 'normal', 'high' );
} );

function vn_metabox_video( $post ) {
	wp_nonce_field( 'vn_video', 'vn_video_nonce' );
	$id   = vn_video_id( $post->ID );
	$prog = (int) get_post_meta( $post->ID, '_vn_programa', true );
	?>
	<p>
		<label for="vn_yt_url"><strong>Enlace del video</strong></label><br>
		<input class="large-text" id="vn_yt_url" name="vn_yt_url" value="<?php echo esc_attr( $id ? 'https://www.youtube.com/watch?v=' . $id : '' ); ?>" placeholder="https://www.youtube.com/watch?v=…">
		<span class="description">Si dejas el título vacío, se toma el de YouTube.</span>
	</p>
	<?php if ( $id ) : ?>
		<p><img src="<?php echo esc_url( vn_video_miniatura( $id, 'mqdefault' ) ); ?>" alt="" style="max-width:320px;border-radius:8px"></p>
	<?php endif; ?>
	<p>
		<label for="vn_programa"><strong>Programa</strong></label><br>
		<select id="vn_programa" name="vn_programa">
			<option value="0">— Otros —</option>
			<?php foreach ( vn_programas() as $p ) : ?>
				<option value="<?php echo (int) $p['id']; ?>" <?php selected( $prog, $p['id'] ); ?>><?php echo esc_html( $p['nombre'] ); ?></option>
			<?php endforeach; ?>
		</select>
		<span class="description">Sirve para el filtro de la página «Revive nuestros programas».</span>
	</p>
	<?php
}

add_action( 'save_post_video', function ( $id ) {
	if ( ! isset( $_POST['vn_video_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vn_video_nonce'] ), 'vn_video' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	$yt = vn_youtube_id_de_url( wp_unslash( $_POST['vn_yt_url'] ?? '' ) );
	update_post_meta( $id, '_vn_yt_id', $yt );
	update_post_meta( $id, '_vn_programa', absint( $_POST['vn_programa'] ?? 0 ) );

	if ( $yt && '' === trim( get_the_title( $id ) ) ) {
		$r = wp_remote_get( 'https://www.youtube.com/oembed?format=json&url=' . rawurlencode( 'https://www.youtube.com/watch?v=' . $yt ), array( 'timeout' => 8 ) );
		$j = json_decode( wp_remote_retrieve_body( $r ), true );
		if ( ! empty( $j['title'] ) ) {
			remove_all_actions( 'save_post_video' );
			wp_update_post( array( 'ID' => $id, 'post_title' => sanitize_text_field( $j['title'] ) ) );
		}
	}
} );

/* Columnas y filtro en la lista de videos */
add_filter( 'manage_video_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'vn_mini' => '', 'title' => 'Título', 'vn_programa' => 'Programa', 'date' => 'Fecha' );
} );
add_action( 'manage_video_posts_custom_column', function ( $col, $id ) {
	if ( 'vn_mini' === $col && ( $yt = vn_video_id( $id ) ) ) {
		echo '<img src="' . esc_url( vn_video_miniatura( $yt, 'default' ) ) . '" alt="" width="80" style="border-radius:4px">';
	}
	if ( 'vn_programa' === $col ) {
		$p = (int) get_post_meta( $id, '_vn_programa', true );
		echo $p ? esc_html( get_the_title( $p ) ) : '—';
	}
}, 10, 2 );
add_action( 'restrict_manage_posts', function ( $tipo ) {
	if ( 'video' !== $tipo ) {
		return;
	}
	$sel = absint( $_GET['vn_programa'] ?? 0 );
	echo '<select name="vn_programa"><option value="">Todos los programas</option>';
	foreach ( vn_programas() as $p ) {
		printf( '<option value="%d" %s>%s</option>', (int) $p['id'], selected( $sel, $p['id'], false ), esc_html( $p['nombre'] ) );
	}
	echo '</select>';
} );
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'video' === $q->get( 'post_type' ) && ! empty( $_GET['vn_programa'] ) ) {
		$q->set( 'meta_key', '_vn_programa' );
		$q->set( 'meta_value', absint( $_GET['vn_programa'] ) );
	}
} );

/** Consulta de videos para el sitio. */
function vn_consulta_videos( $args = array() ) {
	$a = wp_parse_args( $args, array( 'programa' => 0, 'buscar' => '', 'pagina' => 1, 'por_pagina' => 12 ) );
	$q = array(
		'post_type'      => 'video',
		'post_status'    => 'publish',
		'posts_per_page' => $a['por_pagina'],
		'paged'          => max( 1, (int) $a['pagina'] ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);
	if ( $a['programa'] ) {
		$q['meta_query'] = array( array( 'key' => '_vn_programa', 'value' => (int) $a['programa'] ) );
	}
	if ( $a['buscar'] ) {
		$q['s'] = $a['buscar'];
	}
	return new WP_Query( $q );
}

/** Programas que tienen al menos un video. */
function vn_programas_con_videos() {
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT DISTINCT pm.meta_value FROM {$wpdb->postmeta} pm JOIN {$wpdb->posts} p ON p.ID = pm.post_id WHERE pm.meta_key = '_vn_programa' AND p.post_type = 'video' AND p.post_status = 'publish'" );
	$ids = array_map( 'intval', $ids );
	return array_filter( vn_programas(), function ( $p ) use ( $ids ) {
		return in_array( $p['id'], $ids, true );
	} );
}
