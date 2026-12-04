<?php
defined( 'ABSPATH' ) || exit;

/** Valores por defecto de las opciones del tema. */
function vn_opciones_defecto() {
	return array(
		'telefono'      => '999 354 6914',
		'whatsapp'      => '529993546914',
		'correo'        => '',
		'direccion'     => 'Calle 38 x 35 y 37, Tablaje 26121, Col. Chichí Suárez, C.P. 97306, Mérida, Yucatán',
		'facebook'      => '',
		'instagram'     => '',
		'tiktok'        => '',
		'youtube'       => 'https://www.youtube.com/@VIDANUEVA101.9FM',
		'siglas'        => 'XHCSAG',
		'eslogan'       => 'La radio de la familia',
		'stream'        => 'https://cast5.asurahosting.com/proxy/lavision/stream',
		'metadatos_url' => '',
		'zona'          => 'America/Merida',
		'musica_nombre' => 'Música continua',
		'yt_canal_id'   => '',
		'yt_api_key'    => '',
		'yt_auto'       => '1',
	);
}

/** Lee una opción del tema. */
function vn_opcion( $clave ) {
	$o = get_option( 'vn_opciones', array() );
	$d = vn_opciones_defecto();
	if ( isset( $o[ $clave ] ) && '' !== $o[ $clave ] ) {
		return $o[ $clave ];
	}
	return isset( $d[ $clave ] ) ? $d[ $clave ] : '';
}

function vn_guardar_opcion( $clave, $valor ) {
	$o           = get_option( 'vn_opciones', array() );
	$o[ $clave ] = $valor;
	update_option( 'vn_opciones', $o );
}

/** Minúsculas y sin acentos, para comparar textos. */
function vn_normalizar( $texto ) {
	$texto = remove_accents( wp_strip_all_tags( (string) $texto ) );
	$texto = strtolower( $texto );
	return trim( preg_replace( '/[^a-z0-9]+/', ' ', $texto ) );
}

/** Zona horaria de la estación. */
function vn_zona() {
	try {
		return new DateTimeZone( vn_opcion( 'zona' ) );
	} catch ( Exception $e ) {
		return wp_timezone();
	}
}

/** Fecha y hora actual en la estación. */
function vn_ahora() {
	return new DateTimeImmutable( 'now', vn_zona() );
}

/** URL del logo (personalizado o el del tema). */
function vn_logo_url( $tam = 'medium' ) {
	$id = get_theme_mod( 'custom_logo' );
	if ( $id ) {
		$img = wp_get_attachment_image_url( $id, $tam );
		if ( $img ) {
			return $img;
		}
	}
	return VN_URI . '/assets/img/logo.svg';
}

/** Imagen cuadrada para el reproductor: Icono del sitio, o el icono provisional del tema. */
function vn_icono_url() {
	$icono = get_site_icon_url( 512 );
	if ( $icono ) {
		return $icono;
	}
	return get_theme_mod( 'custom_logo' ) ? vn_logo_url( 'medium_large' ) : VN_URI . '/assets/img/icono.svg';
}

function vn_whatsapp_url( $texto = '' ) {
	$num = preg_replace( '/\D+/', '', vn_opcion( 'whatsapp' ) );
	return 'https://wa.me/' . $num . ( $texto ? '?text=' . rawurlencode( $texto ) : '' );
}

function vn_tel_url() {
	return 'tel:+52' . substr( preg_replace( '/\D+/', '', vn_opcion( 'telefono' ) ), -10 );
}

/** Íconos SVG en línea. */
function vn_icono( $nombre, $tam = 20 ) {
	$i = array(
		'facebook'  => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/>',
		'youtube'   => '<rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z"/>',
		'tiktok'    => '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.5 3 2.5 5 5.5 5"/>',
		'whatsapp'  => '<path d="M3.5 20.5l1.3-4.2A8.5 8.5 0 1 1 8 19.6z"/><path d="M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.6-2-1-1 .9c-1-.4-2.4-1.8-2.8-2.8l.9-1-1-2z"/>',
		'telefono'  => '<path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2"/>',
		'correo'    => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
		'ubicacion' => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'play'      => '<path d="M7 4.5v15a1 1 0 0 0 1.5.86l12-7.5a1 1 0 0 0 0-1.72l-12-7.5A1 1 0 0 0 7 4.5z" fill="currentColor" stroke="none"/>',
		'izq'       => '<path d="M15 18l-6-6 6-6"/>',
		'der'       => '<path d="M9 18l6-6-6-6"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'cerrar'    => '<path d="M6 6l12 12M18 6L6 18"/>',
		'buscar'    => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'calendario'=> '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
	);
	if ( ! isset( $i[ $nombre ] ) ) {
		return '';
	}
	return '<svg class="vn-icono" width="' . (int) $tam . '" height="' . (int) $tam . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $i[ $nombre ] . '</svg>';
}

/** Redes sociales configuradas. */
function vn_redes() {
	$r = array();
	foreach ( array( 'facebook' => 'Facebook', 'instagram' => 'Instagram', 'youtube' => 'YouTube', 'tiktok' => 'TikTok' ) as $k => $n ) {
		$u = vn_opcion( $k );
		if ( $u ) {
			$r[ $k ] = array( 'url' => $u, 'nombre' => $n );
		}
	}
	return $r;
}
