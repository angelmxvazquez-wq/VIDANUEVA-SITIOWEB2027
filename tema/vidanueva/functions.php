<?php
/**
 * Tema Vida Nueva 101.9 FM
 */
defined( 'ABSPATH' ) || exit;

define( 'VN_VERSION', '1.0.0' );
define( 'VN_DIR', get_template_directory() );
define( 'VN_URI', get_template_directory_uri() );

foreach ( array( 'utilidades', 'setup', 'opciones', 'programas', 'videos', 'youtube', 'radio', 'peticiones', 'eventos', 'versiculos', 'paginas', 'instalador' ) as $vn_archivo ) {
	require_once VN_DIR . '/inc/' . $vn_archivo . '.php';
}
