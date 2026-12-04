<?php
/**
 * Campos extra de páginas: Nosotros (Misión, Visión, Valores).
 */
defined( 'ABSPATH' ) || exit;

function vn_es_pagina_nosotros( $post ) {
	return $post && 'page' === $post->post_type && ( 'nosotros' === $post->post_name || 'page-nosotros.php' === get_page_template_slug( $post ) );
}

add_action( 'add_meta_boxes_page', function ( $post ) {
	if ( vn_es_pagina_nosotros( $post ) ) {
		add_meta_box( 'vn_nosotros', 'Misión, visión y valores', 'vn_metabox_nosotros', 'page', 'normal', 'high' );
	}
} );

function vn_metabox_nosotros( $post ) {
	wp_nonce_field( 'vn_nosotros', 'vn_nosotros_nonce' );
	echo '<p class="description">El texto principal (nuestra historia) se escribe arriba, en el editor. La imagen destacada se muestra junto a él. El resumen (extracto) aparece en la página de inicio.</p>';
	foreach ( array( 'mision' => 'Misión', 'vision' => 'Visión', 'valores' => 'Valores (uno por línea)' ) as $k => $t ) {
		printf(
			'<p><label for="vn_%1$s"><strong>%2$s</strong></label><textarea class="large-text" rows="4" id="vn_%1$s" name="vn_%1$s">%3$s</textarea></p>',
			esc_attr( $k ),
			esc_html( $t ),
			esc_textarea( get_post_meta( $post->ID, '_vn_' . $k, true ) )
		);
	}
}

add_action( 'save_post_page', function ( $id ) {
	if ( ! isset( $_POST['vn_nosotros_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vn_nosotros_nonce'] ), 'vn_nosotros' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	foreach ( array( 'mision', 'vision', 'valores' ) as $k ) {
		update_post_meta( $id, '_vn_' . $k, sanitize_textarea_field( wp_unslash( $_POST[ 'vn_' . $k ] ?? '' ) ) );
	}
} );

/* La página Nosotros usa el editor clásico de bloques con extracto visible */
add_action( 'init', function () {
	add_post_type_support( 'page', 'excerpt' );
} );

/* Aviso para revisar los textos legales */
add_action( 'admin_notices', function () {
	if ( ! current_user_can( 'manage_options' ) || get_option( 'vn_legal_revisado' ) ) {
		return;
	}
	if ( isset( $_GET['vn_legal_ok'] ) && check_admin_referer( 'vn_legal_ok' ) ) {
		update_option( 'vn_legal_revisado', 1 );
		return;
	}
	$links = array();
	foreach ( array( 'aviso-de-privacidad', 'terminos-y-condiciones', 'politica-de-cookies', 'defensoria-de-las-audiencias', 'codigo-de-etica' ) as $s ) {
		$p = get_page_by_path( $s );
		if ( $p ) {
			$links[] = '<a href="' . esc_url( get_edit_post_link( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>';
		}
	}
	if ( ! $links ) {
		return;
	}
	echo '<div class="notice notice-warning"><p><strong>Vida Nueva:</strong> revisa y completa los textos legales (los datos entre [corchetes]) con su asesor legal: ' . wp_kses_post( implode( ', ', $links ) ) . '. <a href="' . esc_url( wp_nonce_url( add_query_arg( 'vn_legal_ok', 1 ), 'vn_legal_ok' ) ) . '">Ya los revisé, ocultar aviso</a></p></div>';
} );

/* Programas y Nosotros usan el editor clásico: así los campos de horario,
   banner, misión y visión quedan a la vista en lugar de un panel escondido. */
add_filter( 'use_block_editor_for_post', function ( $usar, $post ) {
	if ( $post && ( 'programa' === $post->post_type || vn_es_pagina_nosotros( $post ) ) ) {
		return false;
	}
	return $usar;
}, 10, 2 );
add_filter( 'use_block_editor_for_post_type', function ( $usar, $tipo ) {
	return 'programa' === $tipo ? false : $usar;
}, 10, 2 );
