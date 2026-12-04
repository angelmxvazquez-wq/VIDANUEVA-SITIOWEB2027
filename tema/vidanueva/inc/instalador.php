<?php
/**
 * Contenido inicial: se crea al activar el tema (una sola vez) o con el botón
 * "Crear contenido que falte" en Vida Nueva → Ajustes. Nunca borra ni modifica
 * lo que ya existe: solo agrega lo que falta.
 */
defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', function () {
	if ( ! get_option( 'vn_instalado' ) ) {
		vn_instalar();
		update_option( 'vn_instalado', VN_VERSION );
	}
	flush_rewrite_rules();
} );

add_action( 'admin_post_vn_instalar', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'vn_instalar' ) ) {
		wp_die( 'No autorizado' );
	}
	$r = vn_instalar();
	flush_rewrite_rules();
	vn_volver_al_panel( sprintf( 'Listo. Se crearon %d páginas y %d programas nuevos. Lo que ya existía no se tocó.', $r['paginas'], $r['programas'] ) );
} );

/** Convierte una lista sencilla en bloques de Gutenberg. */
function vn_bloques( $partes ) {
	$html = '';
	foreach ( $partes as $p ) {
		list( $tipo, $txt ) = $p;
		if ( 'h2' === $tipo || 'h3' === $tipo ) {
			$nivel = 'h3' === $tipo ? ' {"level":3}' : '';
			$html .= "<!-- wp:heading{$nivel} -->\n<{$tipo} class=\"wp-block-heading\">{$txt}</{$tipo}>\n<!-- /wp:heading -->\n\n";
		} elseif ( 'ul' === $tipo ) {
			$items = '';
			foreach ( $txt as $li ) {
				$items .= "<!-- wp:list-item -->\n<li>{$li}</li>\n<!-- /wp:list-item -->\n";
			}
			$html .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">{$items}</ul>\n<!-- /wp:list -->\n\n";
		} else {
			$html .= "<!-- wp:paragraph -->\n<p>{$txt}</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return $html;
}

function vn_programas_iniciales() {
	$lv = array( 1, 2, 3, 4, 5 );
	return array(
		array( 'Angelito al Aire', array( array( $lv, '06:30', '08:30' ), array( $lv, '13:00', '14:00' ) ) ),
		array( 'Restauremos Familias', array( array( array( 1 ), '09:00', '10:30' ) ) ),
		array( 'Espíritu de Liderazgo', array( array( array( 2 ), '09:00', '10:30' ) ) ),
		array( 'Escuela para Padres', array( array( array( 3 ), '09:00', '10:30' ) ) ),
		array( 'Mujer a Mujer', array( array( array( 4 ), '09:00', '10:30' ) ) ),
		array( 'Activar tu Fe y Afirmar tu Propósito', array( array( array( 5 ), '09:00', '10:30' ) ) ),
		array( 'Deportes a Tiempo', array( array( array( 1, 3, 5 ), '11:00', '12:00' ) ) ),
		array( 'Restaurados para Restaurar', array( array( array( 2 ), '11:00', '12:00' ) ) ),
		array( 'Directo al Corazón', array( array( array( 4 ), '11:00', '12:00' ) ) ),
		array( 'Pródigos', array( array( array( 1 ), '18:00', '19:00' ) ) ),
		array( 'Vidas de Alto Rendimiento', array( array( array( 3 ), '18:00', '19:00' ) ) ),
		array( 'Corazones Encendidos', array( array( array( 6 ), '09:00', '10:00' ) ) ),
		array( 'Transformación 360', array( array( array( 6 ), '10:00', '11:00' ) ) ),
		array( 'Youth Worship', array( array( array( 6 ), '11:00', '12:30' ) ) ),
	);
}

function vn_paginas_iniciales() {
	$dir   = vn_opcion( 'direccion' );
	$tel   = vn_opcion( 'telefono' );
	$fecha = 'diciembre de 2026';
	$resp  = '[RAZÓN SOCIAL DEL CONCESIONARIO]';
	$mail  = vn_opcion( 'correo' ) ?: '[CORREO DE CONTACTO]';

	return array(
		'inicio'       => array( 'Inicio', '', '' ),
		'programacion' => array( 'Programación', 'page-programacion.php', vn_bloques( array(
			array( 'p', 'Conoce los programas de Vida Nueva 101.9 FM. Fuera de estos horarios te acompañamos con la mejor música.' ),
		) ) ),
		'revive'       => array( 'Revive nuestros programas', 'page-revive.php', vn_bloques( array(
			array( 'p', 'Todos nuestros programas se transmiten también por YouTube. ¿Te perdiste alguno? Aquí puedes volver a verlo.' ),
		) ) ),
		'eventos'      => array( 'Eventos', 'page-eventos.php', vn_bloques( array(
			array( 'p', 'Acompáñanos en nuestros próximos eventos. Regístrate para asegurar tu lugar.' ),
		) ) ),
		'nosotros'     => array( 'Nosotros', 'page-nosotros.php', vn_bloques( array(
			array( 'p', 'Vida Nueva 101.9 FM es la radio de la familia en Mérida, Yucatán.' ),
			array( 'p', '[ESCRIBE AQUÍ LA HISTORIA DE LA ESTACIÓN: cuándo empezó a transmitir, quiénes la fundaron, qué la inspira y a quién acompaña cada día.]' ),
		) ), 'Vida Nueva 101.9 FM es la radio de la familia en Mérida, Yucatán. Música, programas y un mensaje de fe y esperanza para cada hogar.' ),
		'contacto'     => array( 'Contacto', 'page-contacto.php', vn_bloques( array(
			array( 'p', 'Escríbenos, llámanos o mándanos un WhatsApp. Con gusto te atendemos.' ),
		) ) ),
		'reproductor'  => array( 'Reproductor', 'page-reproductor.php', '' ),

		'aviso-de-privacidad' => array( 'Aviso de privacidad', '', vn_bloques( array(
			array( 'p', '<em>Última actualización: ' . $fecha . '.</em>' ),
			array( 'h2', 'Responsable de tus datos' ),
			array( 'p', $resp . ', concesionario de la estación Vida Nueva 101.9 FM (XHCSAG), con domicilio en ' . $dir . ', es responsable del uso y protección de tus datos personales, conforme a la legislación mexicana en materia de protección de datos personales en posesión de los particulares.' ),
			array( 'h2', '¿Qué datos recabamos?' ),
			array( 'p', 'Podemos recabar tu nombre, teléfono, correo electrónico y el contenido de tus mensajes cuando:' ),
			array( 'ul', array( 'Nos envías una petición de canción, un saludo, una petición de oración o un mensaje de contacto.', 'Te registras a uno de nuestros eventos.', 'Te comunicas con nosotros por teléfono, WhatsApp o redes sociales.' ) ),
			array( 'p', '<strong>Datos sensibles:</strong> las peticiones de oración pueden incluir información sobre tu salud, tu familia o tus creencias religiosas. Al enviarlas nos das tu consentimiento expreso para leerlas y, si así lo indicas, mencionarlas al aire. Te recomendamos no incluir datos de terceros sin su permiso.' ),
			array( 'h2', '¿Para qué usamos tus datos?' ),
			array( 'p', 'Finalidades necesarias: atender tus peticiones y saludos (incluida su mención al aire solo con tu nombre de pila), administrar tu registro a eventos y responder tus mensajes.' ),
			array( 'p', 'Finalidades adicionales: avisarte de eventos y programación especial. Si no deseas recibir estos avisos, escríbenos a ' . $mail . '.' ),
			array( 'h2', 'Transferencias' ),
			array( 'p', 'No vendemos ni compartimos tus datos con terceros, salvo cuando lo requiera una autoridad competente o sea necesario para operar el sitio (por ejemplo, el proveedor de hospedaje web).' ),
			array( 'h2', 'Tus derechos (ARCO) y revocación del consentimiento' ),
			array( 'p', 'Puedes acceder, rectificar, cancelar u oponerte al uso de tus datos, así como revocar tu consentimiento, enviando una solicitud a ' . $mail . ' con tu nombre, un medio para responderte, una identificación y la descripción de lo que solicitas. Te responderemos dentro de los plazos que marca la ley.' ),
			array( 'h2', 'Cookies' ),
			array( 'p', 'Este sitio utiliza cookies y tecnologías similares. Consulta nuestra <a href="' . esc_url( home_url( '/politica-de-cookies/' ) ) . '">política de cookies</a>.' ),
			array( 'h2', 'Cambios a este aviso' ),
			array( 'p', 'Cualquier cambio a este aviso de privacidad se publicará en esta misma página.' ),
		) ) ),

		'terminos-y-condiciones' => array( 'Términos y condiciones', '', vn_bloques( array(
			array( 'p', '<em>Última actualización: ' . $fecha . '.</em>' ),
			array( 'p', 'Al usar este sitio aceptas los siguientes términos. Si no estás de acuerdo, te pedimos no utilizarlo.' ),
			array( 'h2', 'Uso del sitio' ),
			array( 'p', 'El sitio de Vida Nueva 101.9 FM ofrece la señal en vivo de la estación, información de programación, videos de programas anteriores, eventos y formularios de contacto. Su uso es gratuito y personal.' ),
			array( 'h2', 'Contenido' ),
			array( 'p', 'Los textos, logotipos, imágenes, audio y video del sitio pertenecen a ' . $resp . ' o a sus respectivos autores. No está permitido reproducirlos con fines comerciales sin autorización por escrito.' ),
			array( 'h2', 'Transmisión en vivo' ),
			array( 'p', 'Procuramos que la señal por internet esté disponible siempre, pero puede interrumpirse por mantenimiento o fallas técnicas ajenas a nosotros.' ),
			array( 'h2', 'Peticiones, saludos y mensajes' ),
			array( 'p', 'Las peticiones y saludos se atienden según la programación y a criterio de la cabina; no garantizamos que todos se mencionen al aire. Nos reservamos el derecho de no publicar mensajes ofensivos, discriminatorios o contrarios a la ley.' ),
			array( 'h2', 'Registro a eventos' ),
			array( 'p', 'El registro a eventos está sujeto a cupo. Te pedimos proporcionar datos verdaderos. La estación puede modificar o cancelar un evento por causas de fuerza mayor; en ese caso avisaremos a las personas registradas por los medios de contacto proporcionados.' ),
			array( 'h2', 'Enlaces a otros sitios' ),
			array( 'p', 'El sitio incluye videos de YouTube y enlaces a redes sociales. Esos servicios tienen sus propios términos y políticas de privacidad.' ),
			array( 'h2', 'Legislación aplicable' ),
			array( 'p', 'Estos términos se rigen por las leyes de los Estados Unidos Mexicanos. Para cualquier controversia, las partes se someten a los tribunales competentes de Mérida, Yucatán.' ),
		) ) ),

		'politica-de-cookies' => array( 'Política de cookies', '', vn_bloques( array(
			array( 'p', '<em>Última actualización: ' . $fecha . '.</em>' ),
			array( 'p', 'Las cookies son pequeños archivos que los sitios guardan en tu navegador. Este sitio usa:' ),
			array( 'ul', array(
				'<strong>Técnicas y de preferencias:</strong> necesarias para que el sitio funcione, por ejemplo recordar el volumen del reproductor.',
				'<strong>De terceros:</strong> al reproducir un video, YouTube (Google) puede guardar cookies propias; usamos su modo de privacidad mejorada. Las tipografías se cargan desde Google Fonts. El sistema de registro a eventos puede usar cookies propias.',
			) ),
			array( 'p', 'Puedes borrar o bloquear las cookies desde la configuración de tu navegador. Si las bloqueas, algunas funciones podrían no estar disponibles.' ),
		) ) ),

		'defensoria-de-las-audiencias' => array( 'Defensoría de las audiencias', '', vn_bloques( array(
			array( 'p', 'La defensoría de las audiencias recibe, atiende y da respuesta a las observaciones, quejas, sugerencias y peticiones de quienes escuchan Vida Nueva 101.9 FM (XHCSAG) sobre los contenidos transmitidos.' ),
			array( 'h2', 'Defensor(a) de las audiencias' ),
			array( 'ul', array( 'Nombre: [NOMBRE DEL DEFENSOR O DEFENSORA]', 'Correo: [CORREO DE LA DEFENSORÍA]', 'Teléfono: [TELÉFONO]', 'Horario de atención: [DÍAS Y HORARIO]', 'Domicilio: ' . $dir ) ),
			array( 'h2', '¿Cómo presentar una observación o queja?' ),
			array( 'p', 'Envía tu escrito por correo electrónico o entrégalo en nuestro domicilio, indicando: tu nombre completo, un medio de contacto (correo o teléfono), el nombre del programa, la fecha y hora aproximada de la transmisión y la descripción de tu observación.' ),
			array( 'p', '[REVISAR CON SU ASESOR LEGAL: plazos para presentar y responder reclamaciones conforme a la Ley Federal de Telecomunicaciones y Radiodifusión y los lineamientos vigentes.]' ),
		) ) ),

		'codigo-de-etica' => array( 'Código de ética', '', vn_bloques( array(
			array( 'p', '[PUBLICAR AQUÍ EL CÓDIGO DE ÉTICA DE LA ESTACIÓN, tal como fue emitido y registrado ante la autoridad en materia de telecomunicaciones y radiodifusión.]' ),
			array( 'p', 'Vida Nueva 101.9 FM se conduce con base en los siguientes principios:' ),
			array( 'ul', array( 'Respeto a la dignidad de las personas y a los derechos humanos.', 'Veracidad e independencia en la información.', 'Protección de niñas, niños y adolescentes.', 'No discriminación e inclusión.', 'Diferenciación clara entre contenidos y publicidad.', 'Respeto a la pluralidad y a la libertad de expresión.' ) ),
		) ) ),
	);
}

/** Crea lo que falte. */
function vn_instalar() {
	$res = array( 'paginas' => 0, 'programas' => 0 );

	// Opciones por defecto (sin pisar las existentes).
	$o = get_option( 'vn_opciones', array() );
	update_option( 'vn_opciones', wp_parse_args( $o, vn_opciones_defecto() ) );

	// Programas.
	$colores = array( '#12233f', '#0f4c75', '#163a5f', '#0b5a86', '#1b3a66' );
	foreach ( vn_programas_iniciales() as $i => $p ) {
		$existe = get_posts( array( 'post_type' => 'programa', 'title' => $p[0], 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids' ) );
		if ( $existe ) {
			continue;
		}
		$id = wp_insert_post( array( 'post_type' => 'programa', 'post_status' => 'publish', 'post_title' => $p[0], 'menu_order' => $i ) );
		if ( $id && ! is_wp_error( $id ) ) {
			$h = array();
			foreach ( $p[1] as $fila ) {
				$h[] = array( 'dias' => $fila[0], 'inicio' => $fila[1], 'fin' => $fila[2] );
			}
			update_post_meta( $id, '_vn_horarios', $h );
			update_post_meta( $id, '_vn_color', $colores[ $i % count( $colores ) ] );
			update_post_meta( $id, '_vn_en_slider', '1' );
			$res['programas']++;
		}
	}

	// Páginas.
	$ids = array();
	foreach ( vn_paginas_iniciales() as $slug => $d ) {
		$p = get_page_by_path( $slug );
		if ( $p ) {
			$ids[ $slug ] = $p->ID;
			continue;
		}
		$id = wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $d[0],
			'post_name'    => $slug,
			'post_content' => $d[2],
			'post_excerpt' => $d[3] ?? '',
		) );
		if ( $id && ! is_wp_error( $id ) ) {
			if ( $d[1] ) {
				update_post_meta( $id, '_wp_page_template', $d[1] );
			}
			if ( 'nosotros' === $slug ) {
				update_post_meta( $id, '_vn_mision', 'Llevar a cada hogar un mensaje de fe, esperanza y valores, con música y programas que fortalezcan a la familia.' );
				update_post_meta( $id, '_vn_vision', 'Ser la radio de la familia en Yucatán: una compañía cercana que inspira vidas transformadas.' );
				update_post_meta( $id, '_vn_valores', "Fe\nFamilia\nServicio\nRespeto\nIntegridad" );
			}
			$ids[ $slug ] = $id;
			$res['paginas']++;
		}
	}

	// Portada y aviso de privacidad.
	if ( 'page' !== get_option( 'show_on_front' ) || ! get_option( 'page_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['inicio'] );
	}
	if ( ! get_option( 'wp_page_for_privacy_policy' ) || ! get_post( get_option( 'wp_page_for_privacy_policy' ) ) || 'publish' !== get_post_status( get_option( 'wp_page_for_privacy_policy' ) ) ) {
		update_option( 'wp_page_for_privacy_policy', $ids['aviso-de-privacidad'] );
	}

	// Menús.
	$menus = array(
		'principal' => array( 'Menú principal', array( 'inicio' => 'Inicio', 'programacion' => 'Programación', 'revive' => 'Revive', 'eventos' => 'Eventos', 'nosotros' => 'Nosotros', 'contacto' => 'Contacto' ) ),
		'pie'       => array( 'Menú del pie', array( 'programacion' => 'Programación', 'revive' => 'Revive nuestros programas', 'eventos' => 'Eventos', 'nosotros' => 'Nosotros', 'contacto' => 'Contacto' ) ),
		'legal'     => array( 'Legal', array( 'aviso-de-privacidad' => '', 'terminos-y-condiciones' => '', 'politica-de-cookies' => '', 'defensoria-de-las-audiencias' => '', 'codigo-de-etica' => '' ) ),
	);
	$ubic = get_theme_mod( 'nav_menu_locations', array() );
	foreach ( $menus as $lugar => $m ) {
		if ( ! empty( $ubic[ $lugar ] ) && wp_get_nav_menu_object( $ubic[ $lugar ] ) ) {
			continue;
		}
		$obj     = wp_get_nav_menu_object( $m[0] );
		$menu_id = $obj ? $obj->term_id : wp_create_nav_menu( $m[0] );
		if ( is_wp_error( $menu_id ) ) {
			continue;
		}
		if ( ! $obj ) {
			foreach ( $m[1] as $slug => $titulo ) {
				if ( empty( $ids[ $slug ] ) ) {
					continue;
				}
				$item = array( 'menu-item-object-id' => $ids[ $slug ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' );
				if ( $titulo ) {
					$item['menu-item-title'] = $titulo;
				}
				wp_update_nav_menu_item( $menu_id, 0, $item );
			}
		}
		$ubic[ $lugar ] = $menu_id;
	}
	set_theme_mod( 'nav_menu_locations', $ubic );

	return $res;
}
