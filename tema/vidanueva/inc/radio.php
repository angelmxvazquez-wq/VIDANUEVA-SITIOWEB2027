<?php
/**
 * Reproductor: configuración y lectura del nombre de la canción.
 *
 * El navegador consulta /wp-json/vidanueva/v1/ahora y WordPress pregunta al servidor
 * de streaming (así no hay problemas de CORS). Se prueban, en orden:
 * Centova Cast, AzuraCast, Icecast, Shoutcast y, como último recurso,
 * los metadatos ICY del propio stream (funciona con casi cualquier servidor).
 */
defined( 'ABSPATH' ) || exit;

/** Configuración que recibe radio-player.js */
function vn_config_reproductor() {
	$prog = array();
	foreach ( vn_programas() as $p ) {
		foreach ( $p['horarios'] as $h ) {
			$prog[] = array(
				'id'      => $p['id'],
				'nombre'  => $p['nombre'],
				'locutor' => $p['locutor'],
				'dias'    => array_map( 'intval', (array) $h['dias'] ),
				'inicio'  => $h['inicio'],
				'fin'     => $h['fin'],
				'imagen'  => $p['miniatura'] ?: '',
			);
		}
	}
	return array(
		'nombre'       => 'Vida Nueva 101.9 FM',
		'eslogan'      => vn_opcion( 'eslogan' ),
		'logo'         => vn_icono_url(),
		'stream'       => vn_opcion( 'stream' ),
		'zonaHoraria'  => vn_opcion( 'zona' ),
		'caratulas'    => true,
		'metadatos'    => array(
			'tipo'         => 'json',
			'url'          => rest_url( 'vidanueva/v1/ahora' ),
			'rutaTitulo'   => 'titulo',
			'rutaArtista'  => 'artista',
			'rutaCaratula' => 'caratula',
			'intervalo'    => 15,
		),
		'programacion' => $prog,
	);
}

add_action( 'rest_api_init', function () {
	register_rest_route( 'vidanueva/v1', '/ahora', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function () {
			$r = vn_cancion_actual();
			$res = new WP_REST_Response( $r ?: array( 'titulo' => '', 'artista' => '' ) );
			$res->header( 'Cache-Control', 'public, max-age=10' );
			return $res;
		},
	) );
} );

/** Canción actual (con caché de 10 segundos). */
function vn_cancion_actual() {
	$c = get_transient( 'vn_cancion' );
	if ( false !== $c ) {
		return $c;
	}
	$r = null;
	$m = get_option( 'vn_meta_metodo' );
	if ( $m && isset( $m['tipo'], $m['url'] ) ) {
		$r = vn_meta_leer( $m['tipo'], $m['url'] );
		// Entre canciones puede no haber título: solo se vuelve a detectar tras varios fallos seguidos.
		$fallos = $r ? 0 : (int) get_option( 'vn_meta_fallos', 0 ) + 1;
		update_option( 'vn_meta_fallos', $fallos, false );
		if ( $fallos >= 30 ) {
			delete_option( 'vn_meta_metodo' );
			update_option( 'vn_meta_fallos', 0, false );
		}
	} elseif ( ! get_transient( 'vn_meta_sin_servidor' ) ) {
		$r = vn_meta_detectar();
		if ( ! $r ) {
			set_transient( 'vn_meta_sin_servidor', 1, 10 * MINUTE_IN_SECONDS ); // no insistir en cada visita
		}
	}
	set_transient( 'vn_cancion', $r ?: array(), 10 );
	return $r;
}

/** Lista de lugares donde buscar metadatos a partir del stream. */
function vn_meta_candidatos() {
	$propia = vn_opcion( 'metadatos_url' );
	if ( $propia ) {
		return array( array( 'auto', $propia ) );
	}
	$s = vn_opcion( 'stream' );
	$u = wp_parse_url( $s );
	if ( empty( $u['host'] ) ) {
		return array();
	}
	$base = ( $u['scheme'] ?? 'https' ) . '://' . $u['host'] . ( isset( $u['port'] ) ? ':' . $u['port'] : '' );
	$ruta = $u['path'] ?? '/';
	$dir  = rtrim( dirname( $ruta ), '/' );
	$c    = array();
	if ( preg_match( '~^/(?:proxy|stream)/([^/]+)~', $ruta, $m ) ) {
		$c[] = array( 'centova', $base . '/rpc/' . $m[1] . '/streaminfo.get' );
		$c[] = array( 'azuracast', $base . '/api/nowplaying/' . $m[1] );
	}
	if ( preg_match( '~^/(?:listen|radio)/([^/]+)~', $ruta, $m ) ) {
		$c[] = array( 'azuracast', $base . '/api/nowplaying/' . $m[1] );
	}
	$c[] = array( 'icecast', $base . $dir . '/status-json.xsl' );
	$c[] = array( 'icecast', $base . '/status-json.xsl' );
	$c[] = array( 'shoutcast', $base . $dir . '/stats?sid=1&json=1' );
	$c[] = array( 'shoutcast', $base . '/stats?sid=1&json=1' );
	$c[] = array( 'icy', $s );
	return $c;
}

function vn_meta_detectar() {
	foreach ( vn_meta_candidatos() as $c ) {
		$r = vn_meta_leer( $c[0], $c[1] );
		if ( $r ) {
			update_option( 'vn_meta_metodo', array( 'tipo' => $c[0], 'url' => $c[1] ), false );
			return $r;
		}
	}
	return null;
}

function vn_separar_titulo( $t ) {
	$t = trim( html_entity_decode( (string) $t, ENT_QUOTES, 'UTF-8' ) );
	if ( '' === $t ) {
		return null;
	}
	$p = explode( ' - ', $t, 2 );
	return 2 === count( $p ) ? array( 'artista' => trim( $p[0] ), 'titulo' => trim( $p[1] ) ) : array( 'artista' => '', 'titulo' => $t );
}

/** Lee metadatos con un método dado. Devuelve array( artista, titulo, caratula ) o null. */
function vn_meta_leer( $tipo, $url ) {
	if ( 'icy' === $tipo ) {
		$r = vn_meta_icy( $url );
	} else {
		$res = wp_remote_get( $url, array( 'timeout' => 5, 'redirection' => 2 ) );
		if ( is_wp_error( $res ) || 200 !== wp_remote_retrieve_response_code( $res ) ) {
			return null;
		}
		$cuerpo = wp_remote_retrieve_body( $res );
		$j      = json_decode( $cuerpo, true );
		$r      = is_array( $j ) ? vn_meta_desde_json( $j ) : null;
		if ( ! $r && 'auto' === $tipo && $cuerpo && strlen( $cuerpo ) < 300 ) {
			$r = vn_separar_titulo( wp_strip_all_tags( $cuerpo ) ); // texto plano tipo "Artista - Canción"
		}
	}
	if ( ! $r || '' === $r['titulo'] || preg_match( '/^(unknown|desconocido|-|n\/a|untitled)$/i', $r['titulo'] ) ) {
		return null;
	}
	$r['caratula'] = isset( $r['caratula'] ) && preg_match( '~^https?://~', $r['caratula'] ) && ! preg_match( '/nocover|default|placeholder/i', $r['caratula'] ) ? $r['caratula'] : '';
	return array_map( 'sanitize_text_field', $r );
}

/** Reconoce las respuestas JSON más comunes. */
function vn_meta_desde_json( $j ) {
	// Centova Cast: {"data":[{"song":"A - T","track":{"artist":"A","title":"T","imageurl":"..."}}]}
	if ( isset( $j['data'][0] ) && is_array( $j['data'][0] ) ) {
		$d = $j['data'][0];
		if ( ! empty( $d['track']['title'] ) ) {
			return array( 'artista' => $d['track']['artist'] ?? '', 'titulo' => $d['track']['title'], 'caratula' => $d['track']['imageurl'] ?? '' );
		}
		if ( ! empty( $d['song'] ) ) {
			return vn_separar_titulo( $d['song'] );
		}
	}
	// AzuraCast
	if ( isset( $j[0]['now_playing'] ) ) {
		$j = $j[0];
	}
	if ( isset( $j['now_playing']['song'] ) ) {
		$s = $j['now_playing']['song'];
		return ! empty( $s['title'] ) ? array( 'artista' => $s['artist'] ?? '', 'titulo' => $s['title'], 'caratula' => $s['art'] ?? '' ) : vn_separar_titulo( $s['text'] ?? '' );
	}
	// Icecast
	if ( isset( $j['icestats'] ) ) {
		$src = $j['icestats']['source'] ?? null;
		if ( ! $src ) {
			return null;
		}
		$src = isset( $src['listenurl'] ) || isset( $src['title'] ) ? array( $src ) : $src;
		$ruta = wp_parse_url( vn_opcion( 'stream' ), PHP_URL_PATH );
		$elegida = null;
		foreach ( $src as $s ) {
			if ( $ruta && isset( $s['listenurl'] ) && substr( $s['listenurl'], -strlen( $ruta ) ) === $ruta ) {
				$elegida = $s;
			}
		}
		foreach ( $src as $s ) {
			if ( ! $elegida && ! empty( $s['title'] ) ) {
				$elegida = $s;
			}
		}
		if ( ! $elegida ) {
			return null;
		}
		if ( ! empty( $elegida['artist'] ) && ! empty( $elegida['title'] ) ) {
			return array( 'artista' => $elegida['artist'], 'titulo' => $elegida['title'] );
		}
		return vn_separar_titulo( $elegida['title'] ?? ( $elegida['yp_currently_playing'] ?? '' ) );
	}
	// Shoutcast v2
	if ( isset( $j['songtitle'] ) ) {
		return vn_separar_titulo( $j['songtitle'] );
	}
	// Genérico
	foreach ( array( 'title', 'titulo', 'song', 'current_song', 'nowplaying' ) as $k ) {
		if ( ! empty( $j[ $k ] ) && is_string( $j[ $k ] ) ) {
			$r = vn_separar_titulo( $j[ $k ] );
			if ( ! empty( $j['artist'] ) ) {
				$r = array( 'artista' => $j['artist'], 'titulo' => $j[ $k ] );
			}
			return $r;
		}
	}
	return null;
}

/** Lee el título directamente del stream (metadatos ICY). */
function vn_meta_icy( $url, $saltos = 0 ) {
	$u = wp_parse_url( $url );
	if ( empty( $u['host'] ) || $saltos > 2 ) {
		return null;
	}
	$ssl    = 'https' === ( $u['scheme'] ?? '' );
	$puerto = $u['port'] ?? ( $ssl ? 443 : 80 );
	$ctx    = stream_context_create( array( 'ssl' => array( 'verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true ) ) );
	$fp     = @stream_socket_client( ( $ssl ? 'ssl://' : 'tcp://' ) . $u['host'] . ':' . $puerto, $errno, $errstr, 5, STREAM_CLIENT_CONNECT, $ctx );
	if ( ! $fp ) {
		return null;
	}
	stream_set_timeout( $fp, 5 );
	$ruta = ( $u['path'] ?? '/' ) . ( isset( $u['query'] ) ? '?' . $u['query'] : '' );
	fwrite( $fp, "GET {$ruta} HTTP/1.0\r\nHost: {$u['host']}\r\nIcy-MetaData: 1\r\nUser-Agent: VidaNueva-WordPress/1.0\r\nConnection: close\r\n\r\n" );

	$cab = '';
	while ( ! feof( $fp ) && false === strpos( $cab, "\r\n\r\n" ) && strlen( $cab ) < 16384 ) {
		$l = fgets( $fp, 4096 );
		if ( false === $l ) {
			break;
		}
		$cab .= $l;
	}
	if ( preg_match( '/^HTTP\/\S+ 30[1237].*?^location:\s*(\S+)/ims', $cab, $m ) ) {
		fclose( $fp );
		return vn_meta_icy( trim( $m[1] ), $saltos + 1 );
	}
	if ( ! preg_match( '/^icy-metaint:\s*(\d+)/im', $cab, $m ) ) {
		fclose( $fp );
		return null;
	}
	$intervalo = (int) $m[1];
	$leido     = 0;
	while ( $leido < $intervalo && ! feof( $fp ) ) {
		$trozo = fread( $fp, min( 8192, $intervalo - $leido ) );
		if ( false === $trozo || '' === $trozo ) {
			break;
		}
		$leido += strlen( $trozo );
	}
	$largo = ord( (string) fread( $fp, 1 ) ) * 16;
	$meta  = '';
	while ( strlen( $meta ) < $largo && ! feof( $fp ) ) {
		$meta .= fread( $fp, $largo - strlen( $meta ) );
	}
	fclose( $fp );
	if ( preg_match( "/StreamTitle='(.*?)';/s", $meta, $m ) ) {
		$t = $m[1];
		if ( ! mb_check_encoding( $t, 'UTF-8' ) ) {
			$t = mb_convert_encoding( $t, 'UTF-8', 'ISO-8859-1' );
		}
		return vn_separar_titulo( $t );
	}
	return null;
}

function vn_metadatos_estado() {
	$m = get_option( 'vn_meta_metodo' );
	$nombres = array( 'centova' => 'Centova Cast', 'azuracast' => 'AzuraCast', 'icecast' => 'Icecast', 'shoutcast' => 'Shoutcast', 'icy' => 'metadatos del stream', 'auto' => 'URL personalizada' );
	return $m ? 'Leyendo el nombre de la canción desde ' . ( $nombres[ $m['tipo'] ] ?? $m['tipo'] ) . '.' : 'Todavía no se ha detectado. Se detecta sola la primera vez que alguien abre el sitio, o con el botón.';
}

add_action( 'admin_post_vn_probar_metadatos', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'vn_probar_meta' ) ) {
		wp_die( 'No autorizado' );
	}
	delete_option( 'vn_meta_metodo' );
	delete_transient( 'vn_cancion' );
	delete_transient( 'vn_meta_sin_servidor' );
	$r = vn_cancion_actual();
	vn_volver_al_panel( $r ? 'Funciona. Sonando ahora: ' . trim( $r['artista'] . ' - ' . $r['titulo'], ' -' ) . ' (' . vn_metadatos_estado() . ')' : 'No se pudo leer el nombre de la canción. Revisa la URL del stream o pide a tu proveedor la URL de metadatos.' );
} );
