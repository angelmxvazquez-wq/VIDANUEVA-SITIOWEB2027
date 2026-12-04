<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'vidanueva', VN_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 200, 'width' => 600, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( array(
		'principal' => 'Menú principal (encabezado)',
		'pie'       => 'Menú del pie de página',
		'legal'     => 'Enlaces legales (pie de página)',
	) );

	add_image_size( 'vn-banner', 1920, 800, true );
	add_image_size( 'vn-banner-movil', 1080, 1350, true );
	add_image_size( 'vn-tarjeta', 640, 400, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'vn-fuentes', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap', array(), null );
	wp_enqueue_style( 'vn-reproductor', VN_URI . '/assets/reproductor/radio-player.css', array(), VN_VERSION );
	wp_enqueue_style( 'vn-main', VN_URI . '/assets/css/main.css', array( 'vn-reproductor' ), VN_VERSION );

	wp_enqueue_script( 'vn-reproductor', VN_URI . '/assets/reproductor/radio-player.js', array(), VN_VERSION, true );
	wp_add_inline_script( 'vn-reproductor', 'window.RADIO_CONFIG = ' . wp_json_encode( vn_config_reproductor() ) . ';', 'before' );
	wp_enqueue_script( 'vn-main', VN_URI . '/assets/js/main.js', array( 'vn-reproductor' ), VN_VERSION, true );
	wp_localize_script( 'vn-main', 'VN', array(
		'ajax'     => admin_url( 'admin-post.php' ),
		'popup'    => vn_url_pagina( 'reproductor' ),
		'zona'     => vn_opcion( 'zona' ),
	) );
} );

/** Clase para dejar espacio a la barra del reproductor. */
add_filter( 'body_class', function ( $c ) {
	if ( ! is_page_template( 'page-reproductor.php' ) ) {
		$c[] = 'vn-con-barra';
	}
	return $c;
} );

/** Longitud de extractos. */
add_filter( 'excerpt_length', function () {
	return 32;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/** URL de una página creada por el tema (por su slug). */
function vn_url_pagina( $slug ) {
	$p = get_page_by_path( $slug );
	return $p ? get_permalink( $p ) : home_url( '/' . $slug . '/' );
}

/** Menú de respaldo si aún no se asigna uno. */
function vn_menu_respaldo() {
	echo '<ul class="vn-nav__lista">';
	foreach ( array( '' => 'Inicio', 'programacion' => 'Programación', 'revive' => 'Revive', 'eventos' => 'Eventos', 'nosotros' => 'Nosotros', 'contacto' => 'Contacto' ) as $slug => $t ) {
		$url = $slug ? vn_url_pagina( $slug ) : home_url( '/' );
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $t ) . '</a></li>';
	}
	echo '</ul>';
}
