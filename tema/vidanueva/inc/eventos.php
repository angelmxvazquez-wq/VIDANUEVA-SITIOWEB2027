<?php
/**
 * Próximos eventos desde el plugin de eventos instalado.
 * Compatible con: The Events Calendar, Events Manager, Modern Events Calendar,
 * Eventin y EventON. El registro lo sigue manejando el plugin en la página de cada evento.
 */
defined( 'ABSPATH' ) || exit;

/** Devuelve lista de array( titulo, url, inicio (timestamp), lugar, imagen ). */
function vn_proximos_eventos( $n = 3 ) {
	$hoy   = vn_ahora();
	$lista = array();
	$posts = array();
	$fecha = null;

	if ( function_exists( 'tribe_get_events' ) ) {
		$posts = tribe_get_events( array( 'posts_per_page' => $n, 'start_date' => 'now' ) );
		$fecha = function ( $p ) {
			return (int) tribe_get_start_date( $p, false, 'U' );
		};
		$lugar = function ( $p ) {
			return function_exists( 'tribe_get_venue' ) ? tribe_get_venue( $p->ID ) : '';
		};
	} elseif ( post_type_exists( 'event' ) && ( class_exists( 'EM_Events' ) || defined( 'EM_VERSION' ) ) ) {
		$posts = get_posts( array( 'post_type' => 'event', 'numberposts' => $n, 'meta_key' => '_event_start', 'orderby' => 'meta_value', 'order' => 'ASC', 'meta_query' => array( array( 'key' => '_event_start', 'value' => $hoy->format( 'Y-m-d H:i:s' ), 'compare' => '>=', 'type' => 'DATETIME' ) ) ) );
		$fecha = function ( $p ) {
			return strtotime( get_post_meta( $p->ID, '_event_start', true ) );
		};
		$lugar = function ( $p ) {
			$loc = (int) get_post_meta( $p->ID, '_location_id', true );
			if ( $loc && class_exists( 'EM_Location' ) ) {
				$l = new EM_Location( $loc );
				return $l->location_name;
			}
			return '';
		};
	} elseif ( post_type_exists( 'mec-events' ) ) {
		$posts = get_posts( array( 'post_type' => 'mec-events', 'numberposts' => $n, 'meta_key' => 'mec_start_date', 'orderby' => 'meta_value', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'mec_start_date', 'value' => $hoy->format( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ) ) ) );
		$fecha = function ( $p ) {
			return strtotime( get_post_meta( $p->ID, 'mec_start_date', true ) . ' ' . sprintf( '%02d:%02d', (int) get_post_meta( $p->ID, 'mec_start_time_hour', true ) + ( 'PM' === get_post_meta( $p->ID, 'mec_start_time_ampm', true ) && 12 !== (int) get_post_meta( $p->ID, 'mec_start_time_hour', true ) ? 12 : 0 ), (int) get_post_meta( $p->ID, 'mec_start_time_minutes', true ) ) );
		};
		$lugar = function ( $p ) {
			$t = get_the_terms( $p->ID, 'mec_location' );
			return $t && ! is_wp_error( $t ) ? $t[0]->name : '';
		};
	} elseif ( post_type_exists( 'etn' ) ) {
		$posts = get_posts( array( 'post_type' => 'etn', 'numberposts' => $n, 'meta_key' => 'etn_start_date', 'orderby' => 'meta_value', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'etn_start_date', 'value' => $hoy->format( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ) ) ) );
		$fecha = function ( $p ) {
			return strtotime( get_post_meta( $p->ID, 'etn_start_date', true ) . ' ' . get_post_meta( $p->ID, 'etn_start_time', true ) );
		};
		$lugar = function ( $p ) {
			$l = get_post_meta( $p->ID, 'etn_event_location', true );
			return is_string( $l ) ? $l : '';
		};
	} elseif ( post_type_exists( 'ajde_events' ) ) {
		$posts = get_posts( array( 'post_type' => 'ajde_events', 'numberposts' => $n, 'meta_key' => 'evcal_srow', 'orderby' => 'meta_value_num', 'order' => 'ASC', 'meta_query' => array( array( 'key' => 'evcal_srow', 'value' => time(), 'compare' => '>=', 'type' => 'NUMERIC' ) ) ) );
		$fecha = function ( $p ) {
			return (int) get_post_meta( $p->ID, 'evcal_srow', true );
		};
		$lugar = function ( $p ) {
			$t = get_the_terms( $p->ID, 'event_location' );
			return $t && ! is_wp_error( $t ) ? $t[0]->name : '';
		};
	} else {
		return array();
	}

	foreach ( $posts as $p ) {
		$lista[] = array(
			'titulo' => get_the_title( $p ),
			'url'    => get_permalink( $p ),
			'inicio' => $fecha( $p ),
			'lugar'  => wp_strip_all_tags( (string) $lugar( $p ) ),
			'imagen' => get_the_post_thumbnail_url( $p, 'vn-tarjeta' ),
		);
	}
	return $lista;
}

/** ¿Hay algún plugin de eventos compatible activo? */
function vn_hay_plugin_eventos() {
	return function_exists( 'tribe_get_events' ) || ( post_type_exists( 'event' ) && ( class_exists( 'EM_Events' ) || defined( 'EM_VERSION' ) ) ) || post_type_exists( 'mec-events' ) || post_type_exists( 'etn' ) || post_type_exists( 'ajde_events' );
}

function vn_tarjeta_evento( $e ) {
	$meses = array( '', 'ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC' );
	$ts    = $e['inicio'] ?: time();
	ob_start();
	?>
	<article class="vn-evento">
		<a class="vn-evento__img" href="<?php echo esc_url( $e['url'] ); ?>" tabindex="-1" aria-hidden="true">
			<?php if ( $e['imagen'] ) : ?><img src="<?php echo esc_url( $e['imagen'] ); ?>" alt="" loading="lazy"><?php endif; ?>
			<span class="vn-evento__fecha"><b><?php echo esc_html( gmdate( 'j', $ts ) ); ?></b><?php echo esc_html( $meses[ (int) gmdate( 'n', $ts ) ] ); ?></span>
		</a>
		<div class="vn-evento__info">
			<h3><a href="<?php echo esc_url( $e['url'] ); ?>"><?php echo esc_html( $e['titulo'] ); ?></a></h3>
			<p><?php echo esc_html( trim( wp_date( 'l j \d\e F, g:i a', $ts, new DateTimeZone( 'UTC' ) ) . ( $e['lugar'] ? ' · ' . $e['lugar'] : '' ) ) ); ?></p>
			<a class="vn-boton vn-boton--chico" href="<?php echo esc_url( $e['url'] ); ?>">Registrarme</a>
		</div>
	</article>
	<?php
	return ob_get_clean();
}
