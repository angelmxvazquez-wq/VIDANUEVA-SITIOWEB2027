<?php
/**
 * Importación automática de videos del canal de YouTube.
 * - Sin clave de API: lee el feed RSS público (los 15 videos más recientes).
 * - Con clave de API: recorre toda la lista de subidas del canal.
 */
defined( 'ABSPATH' ) || exit;

function vn_yt_peticion( $url ) {
	return wp_remote_get( $url, array(
		'timeout'    => 15,
		'user-agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36',
		'headers'    => array( 'Accept-Language' => 'es-MX,es;q=0.9', 'Cookie' => 'CONSENT=YES+cb; SOCS=CAI' ),
	) );
}

/** Obtiene (y guarda) el ID del canal UC… a partir de la URL del canal. */
function vn_yt_canal_id() {
	$id = vn_opcion( 'yt_canal_id' );
	if ( preg_match( '/^UC[\w-]{22}$/', $id ) ) {
		return $id;
	}
	$url = vn_opcion( 'youtube' );
	if ( preg_match( '~/channel/(UC[\w-]{22})~', $url, $m ) ) {
		vn_guardar_opcion( 'yt_canal_id', $m[1] );
		return $m[1];
	}
	if ( ! $url ) {
		return '';
	}
	$html = wp_remote_retrieve_body( vn_yt_peticion( $url ) );
	foreach ( array(
		'~<link rel="canonical" href="https://www\.youtube\.com/channel/(UC[\w-]{22})"~',
		'~"externalId":"(UC[\w-]{22})"~',
		'~<meta itemprop="identifier" content="(UC[\w-]{22})"~',
		'~channel_id=(UC[\w-]{22})~',
		'~"channelId":"(UC[\w-]{22})"~',
	) as $patron ) {
		if ( preg_match( $patron, $html, $m ) ) {
			vn_guardar_opcion( 'yt_canal_id', $m[1] );
			return $m[1];
		}
	}
	return '';
}

/** Crea o actualiza un video importado. Devuelve true si es nuevo. */
function vn_yt_guardar_video( $yt, $titulo, $fecha_iso, $descripcion = '' ) {
	if ( ! preg_match( '/^[\w-]{11}$/', $yt ) ) {
		return false;
	}
	if ( vn_video_por_yt( $yt ) ) {
		return false;
	}
	$fecha = $fecha_iso ? get_date_from_gmt( gmdate( 'Y-m-d H:i:s', strtotime( $fecha_iso ) ) ) : current_time( 'mysql' );
	$id    = wp_insert_post( array(
		'post_type'    => 'video',
		'post_status'  => 'publish',
		'post_title'   => sanitize_text_field( $titulo ),
		'post_content' => sanitize_textarea_field( wp_html_excerpt( $descripcion, 1500 ) ),
		'post_date'    => $fecha,
	) );
	if ( ! $id || is_wp_error( $id ) ) {
		return false;
	}
	update_post_meta( $id, '_vn_yt_id', $yt );
	update_post_meta( $id, '_vn_programa', vn_programa_para_titulo( $titulo ) );
	return true;
}

/** Importa videos. Devuelve array( 'nuevos' => n, 'error' => '' ). */
function vn_yt_importar( $completo = false ) {
	$canal = vn_yt_canal_id();
	if ( ! $canal ) {
		return array( 'nuevos' => 0, 'error' => 'No se pudo obtener el ID del canal. Escríbelo a mano en Ajustes (empieza con UC…).' );
	}
	$nuevos = 0;
	$key    = vn_opcion( 'yt_api_key' );

	if ( $key ) {
		$uploads = 'UU' . substr( $canal, 2 );
		$token   = '';
		$paginas = 0;
		do {
			$url = add_query_arg( array( 'part' => 'snippet', 'maxResults' => 50, 'playlistId' => $uploads, 'key' => $key, 'pageToken' => $token ), 'https://www.googleapis.com/youtube/v3/playlistItems' );
			$j   = json_decode( wp_remote_retrieve_body( vn_yt_peticion( $url ) ), true );
			if ( empty( $j['items'] ) ) {
				if ( ! empty( $j['error']['message'] ) ) {
					return array( 'nuevos' => $nuevos, 'error' => 'YouTube respondió: ' . $j['error']['message'] );
				}
				break;
			}
			$nuevos_pagina = 0;
			foreach ( $j['items'] as $it ) {
				$s = $it['snippet'];
				if ( in_array( $s['title'], array( 'Private video', 'Deleted video' ), true ) ) {
					continue;
				}
				$nuevos_pagina += vn_yt_guardar_video( $s['resourceId']['videoId'] ?? '', $s['title'], $s['publishedAt'] ?? '', $s['description'] ?? '' ) ? 1 : 0;
			}
			$nuevos += $nuevos_pagina;
			$token   = $j['nextPageToken'] ?? '';
			$paginas++;
			// En importaciones periódicas basta con revisar hasta encontrar videos ya importados.
		} while ( $token && $paginas < 60 && ( $completo || $nuevos_pagina > 0 ) );
	} else {
		$r = vn_yt_peticion( 'https://www.youtube.com/feeds/videos.xml?channel_id=' . $canal );
		if ( is_wp_error( $r ) || 200 !== wp_remote_retrieve_response_code( $r ) ) {
			return array( 'nuevos' => 0, 'error' => 'No se pudo leer el feed de YouTube.' );
		}
		$xml = @simplexml_load_string( wp_remote_retrieve_body( $r ) );
		if ( ! $xml ) {
			return array( 'nuevos' => 0, 'error' => 'El feed de YouTube no es válido.' );
		}
		foreach ( $xml->entry as $e ) {
			$yt    = (string) $e->children( 'yt', true )->videoId;
			$media = $e->children( 'media', true )->group;
			$desc  = $media ? (string) $media->children( 'media', true )->description : '';
			$nuevos += vn_yt_guardar_video( $yt, (string) $e->title, (string) $e->published, $desc ) ? 1 : 0;
		}
	}
	update_option( 'vn_yt_ultima', array( 'fecha' => time(), 'nuevos' => $nuevos ) );
	return array( 'nuevos' => $nuevos, 'error' => '' );
}

function vn_youtube_estado() {
	$u     = get_option( 'vn_yt_ultima' );
	$total = wp_count_posts( 'video' )->publish;
	$txt   = sprintf( 'Hay %d videos publicados.', $total );
	if ( $u ) {
		$txt .= ' Última importación: ' . wp_date( 'j M Y, g:i a', $u['fecha'] ) . ' (' . (int) $u['nuevos'] . ' nuevos).';
	}
	$txt .= vn_opcion( 'yt_api_key' ) ? ' Modo: historial completo (con clave de API).' : ' Modo: videos recientes (sin clave de API).';
	return $txt;
}

/* Botón "Importar ahora" */
add_action( 'admin_post_vn_importar_videos', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'vn_importar' ) ) {
		wp_die( 'No autorizado' );
	}
	$r = vn_yt_importar( true );
	vn_volver_al_panel( $r['error'] ? $r['error'] : sprintf( 'Listo: %d videos nuevos importados.', $r['nuevos'] ) );
} );

/* Importación automática cada hora */
add_action( 'vn_youtube_cron', function () {
	if ( '1' === vn_opcion( 'yt_auto' ) ) {
		vn_yt_importar( false );
	}
} );
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'vn_youtube_cron' ) ) {
		wp_schedule_event( time() + 60, 'hourly', 'vn_youtube_cron' );
	}
} );
add_action( 'switch_theme', function () {
	wp_clear_scheduled_hook( 'vn_youtube_cron' );
} );
