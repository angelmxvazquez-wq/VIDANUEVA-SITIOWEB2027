<?php
/**
 * Versículo del día (Reina-Valera 1960).
 *
 * Cambia solo cada día, a la medianoche de Mérida. Desde Vida Nueva → Ajustes
 * se pueden escribir versículos propios; si el campo está vacío se usan estos.
 *
 * @package VidaNueva
 */

defined( 'ABSPATH' ) || exit;

/** Versículos que trae el tema: array( texto, cita ). */
function vn_versiculos_defecto() {
	return array(
		array( 'De modo que si alguno está en Cristo, nueva criatura es; las cosas viejas pasaron; he aquí todas son hechas nuevas.', '2 Corintios 5:17' ),
		array( 'Porque de tal manera amó Dios al mundo, que ha dado a su Hijo unigénito, para que todo aquel que en él cree, no se pierda, mas tenga vida eterna.', 'Juan 3:16' ),
		array( 'Jehová es mi pastor; nada me faltará.', 'Salmos 23:1' ),
		array( 'Todo lo puedo en Cristo que me fortalece.', 'Filipenses 4:13' ),
		array( 'Fíate de Jehová de todo tu corazón, y no te apoyes en tu propia prudencia. Reconócelo en todos tus caminos, y él enderezará tus veredas.', 'Proverbios 3:5-6' ),
		array( 'Mira que te mando que te esfuerces y seas valiente; no temas ni desmayes, porque Jehová tu Dios estará contigo en dondequiera que vayas.', 'Josué 1:9' ),
		array( 'Y sabemos que a los que aman a Dios, todas las cosas les ayudan a bien, esto es, a los que conforme a su propósito son llamados.', 'Romanos 8:28' ),
		array( 'Porque yo sé los pensamientos que tengo acerca de vosotros, dice Jehová, pensamientos de paz, y no de mal, para daros el fin que esperáis.', 'Jeremías 29:11' ),
		array( 'Venid a mí todos los que estáis trabajados y cargados, y yo os haré descansar.', 'Mateo 11:28' ),
		array( 'Dios es nuestro amparo y fortaleza, nuestro pronto auxilio en las tribulaciones.', 'Salmos 46:1' ),
		array( 'No temas, porque yo estoy contigo; no desmayes, porque yo soy tu Dios que te esfuerzo; siempre te ayudaré, siempre te sustentaré con la diestra de mi justicia.', 'Isaías 41:10' ),
		array( 'Pero los que esperan a Jehová tendrán nuevas fuerzas; levantarán alas como las águilas; correrán, y no se cansarán; caminarán, y no se fatigarán.', 'Isaías 40:31' ),
		array( 'Por nada estéis afanosos, sino sean conocidas vuestras peticiones delante de Dios en toda oración y ruego, con acción de gracias.', 'Filipenses 4:6' ),
		array( 'Y la paz de Dios, que sobrepasa todo entendimiento, guardará vuestros corazones y vuestros pensamientos en Cristo Jesús.', 'Filipenses 4:7' ),
		array( 'Mas buscad primeramente el reino de Dios y su justicia, y todas estas cosas os serán añadidas.', 'Mateo 6:33' ),
		array( 'Echando toda vuestra ansiedad sobre él, porque él tiene cuidado de vosotros.', '1 Pedro 5:7' ),
		array( 'Lámpara es a mis pies tu palabra, y lumbrera a mi camino.', 'Salmos 119:105' ),
		array( 'Jesús le dijo: Yo soy el camino, y la verdad, y la vida; nadie viene al Padre, sino por mí.', 'Juan 14:6' ),
		array( 'La paz os dejo, mi paz os doy; yo no os la doy como el mundo la da. No se turbe vuestro corazón, ni tenga miedo.', 'Juan 14:27' ),
		array( 'Porque por gracia sois salvos por medio de la fe; y esto no de vosotros, pues es don de Dios.', 'Efesios 2:8' ),
		array( 'Instruye al niño en su camino, y aun cuando fuere viejo no se apartará de él.', 'Proverbios 22:6' ),
		array( 'Pero yo y mi casa serviremos a Jehová.', 'Josué 24:15' ),
		array( 'Hijos, obedeced en el Señor a vuestros padres, porque esto es justo.', 'Efesios 6:1' ),
		array( 'Honra a tu padre y a tu madre, que es el primer mandamiento con promesa.', 'Efesios 6:2' ),
		array( 'Maridos, amad a vuestras mujeres, así como Cristo amó a la iglesia, y se entregó a sí mismo por ella.', 'Efesios 5:25' ),
		array( 'El amor es sufrido, es benigno; el amor no tiene envidia, el amor no es jactancioso, no se envanece.', '1 Corintios 13:4' ),
		array( 'Y ahora permanecen la fe, la esperanza y el amor, estos tres; pero el mayor de ellos es el amor.', '1 Corintios 13:13' ),
		array( 'Este es el día que hizo Jehová; nos gozaremos y alegraremos en él.', 'Salmos 118:24' ),
		array( 'Clama a mí, y yo te responderé, y te enseñaré cosas grandes y ocultas que tú no conoces.', 'Jeremías 33:3' ),
		array( 'Por la misericordia de Jehová no hemos sido consumidos, porque nunca decayeron sus misericordias. Nuevas son cada mañana; grande es tu fidelidad.', 'Lamentaciones 3:22-23' ),
		array( 'Encomienda a Jehová tu camino, y confía en él; y él hará.', 'Salmos 37:5' ),
		array( 'Deléitate asimismo en Jehová, y él te concederá las peticiones de tu corazón.', 'Salmos 37:4' ),
		array( 'El que habita al abrigo del Altísimo morará bajo la sombra del Omnipotente.', 'Salmos 91:1' ),
		array( 'Alzaré mis ojos a los montes; ¿de dónde vendrá mi socorro? Mi socorro viene de Jehová, que hizo los cielos y la tierra.', 'Salmos 121:1-2' ),
		array( 'Cercano está Jehová a los quebrantados de corazón; y salva a los contritos de espíritu.', 'Salmos 34:18' ),
		array( 'Gustad, y ved que es bueno Jehová; dichoso el hombre que confía en él.', 'Salmos 34:8' ),
		array( 'Crea en mí, oh Dios, un corazón limpio, y renueva un espíritu recto dentro de mí.', 'Salmos 51:10' ),
		array( 'Bendice, alma mía, a Jehová, y no olvides ninguno de sus beneficios.', 'Salmos 103:2' ),
		array( 'Todo lo que respira alabe a JAH. Aleluya.', 'Salmos 150:6' ),
		array( 'Estad quietos, y conoced que yo soy Dios.', 'Salmos 46:10' ),
		array( 'En paz me acostaré, y asimismo dormiré; porque solo tú, Jehová, me haces vivir confiado.', 'Salmos 4:8' ),
		array( 'Jehová es mi luz y mi salvación; ¿de quién temeré? Jehová es la fortaleza de mi vida; ¿de quién he de atemorizarme?', 'Salmos 27:1' ),
		array( 'En el principio era el Verbo, y el Verbo era con Dios, y el Verbo era Dios.', 'Juan 1:1' ),
		array( 'Yo soy la luz del mundo; el que me sigue, no andará en tinieblas, sino que tendrá la luz de la vida.', 'Juan 8:12' ),
		array( 'Y conoceréis la verdad, y la verdad os hará libres.', 'Juan 8:32' ),
		array( 'Yo he venido para que tengan vida, y para que la tengan en abundancia.', 'Juan 10:10' ),
		array( 'Le dijo Jesús: Yo soy la resurrección y la vida; el que cree en mí, aunque esté muerto, vivirá.', 'Juan 11:25' ),
		array( 'Un mandamiento nuevo os doy: Que os améis unos a otros; como yo os he amado, que también os améis unos a otros.', 'Juan 13:34' ),
		array( 'Estas cosas os he hablado para que en mí tengáis paz. En el mundo tendréis aflicción; pero confiad, yo he vencido al mundo.', 'Juan 16:33' ),
		array( 'Mas Dios muestra su amor para con nosotros, en que siendo aún pecadores, Cristo murió por nosotros.', 'Romanos 5:8' ),
		array( 'Porque la paga del pecado es muerte, mas la dádiva de Dios es vida eterna en Cristo Jesús Señor nuestro.', 'Romanos 6:23' ),
		array( '¿Qué, pues, diremos a esto? Si Dios es por nosotros, ¿quién contra nosotros?', 'Romanos 8:31' ),
		array( 'No os conforméis a este siglo, sino transformaos por medio de la renovación de vuestro entendimiento, para que comprobéis cuál sea la buena voluntad de Dios, agradable y perfecta.', 'Romanos 12:2' ),
		array( 'Así que la fe es por el oír, y el oír, por la palabra de Dios.', 'Romanos 10:17' ),
		array( 'Gozosos en la esperanza; sufridos en la tribulación; constantes en la oración.', 'Romanos 12:12' ),
		array( 'No seas vencido de lo malo, sino vence con el bien el mal.', 'Romanos 12:21' ),
		array( 'Bástate mi gracia; porque mi poder se perfecciona en la debilidad.', '2 Corintios 12:9' ),
		array( 'Porque por fe andamos, no por vista.', '2 Corintios 5:7' ),
		array( 'Mas el fruto del Espíritu es amor, gozo, paz, paciencia, benignidad, bondad, fe, mansedumbre, templanza; contra tales cosas no hay ley.', 'Gálatas 5:22-23' ),
		array( 'No nos cansemos, pues, de hacer bien; porque a su tiempo segaremos, si no desmayamos.', 'Gálatas 6:9' ),
		array( 'Sobrellevad los unos las cargas de los otros, y cumplid así la ley de Cristo.', 'Gálatas 6:2' ),
		array( 'Antes sed benignos unos con otros, misericordiosos, perdonándoos unos a otros, como Dios también os perdonó a vosotros en Cristo.', 'Efesios 4:32' ),
		array( 'Estando persuadido de esto, que el que comenzó en vosotros la buena obra, la perfeccionará hasta el día de Jesucristo.', 'Filipenses 1:6' ),
		array( 'Regocijaos en el Señor siempre. Otra vez digo: ¡Regocijaos!', 'Filipenses 4:4' ),
		array( 'Mi Dios, pues, suplirá todo lo que os falta conforme a sus riquezas en gloria en Cristo Jesús.', 'Filipenses 4:19' ),
		array( 'Y todo lo que hagáis, hacedlo de corazón, como para el Señor y no para los hombres.', 'Colosenses 3:23' ),
		array( 'Estad siempre gozosos. Orad sin cesar. Dad gracias en todo, porque esta es la voluntad de Dios para con vosotros en Cristo Jesús.', '1 Tesalonicenses 5:16-18' ),
		array( 'Porque no nos ha dado Dios espíritu de cobardía, sino de poder, de amor y de dominio propio.', '2 Timoteo 1:7' ),
		array( 'Ninguno tenga en poco tu juventud, sino sé ejemplo de los creyentes en palabra, conducta, amor, espíritu, fe y pureza.', '1 Timoteo 4:12' ),
		array( 'Es, pues, la fe la certeza de lo que se espera, la convicción de lo que no se ve.', 'Hebreos 11:1' ),
		array( 'Jesucristo es el mismo ayer, y hoy, y por los siglos.', 'Hebreos 13:8' ),
		array( 'Acerquémonos, pues, confiadamente al trono de la gracia, para alcanzar misericordia y hallar gracia para el oportuno socorro.', 'Hebreos 4:16' ),
		array( 'Y si alguno de vosotros tiene falta de sabiduría, pídala a Dios, el cual da a todos abundantemente y sin reproche, y le será dada.', 'Santiago 1:5' ),
		array( 'Acercaos a Dios, y él se acercará a vosotros.', 'Santiago 4:8' ),
		array( 'Si confesamos nuestros pecados, él es fiel y justo para perdonar nuestros pecados, y limpiarnos de toda maldad.', '1 Juan 1:9' ),
		array( 'Nosotros le amamos a él, porque él nos amó primero.', '1 Juan 4:19' ),
		array( 'He aquí, yo estoy a la puerta y llamo; si alguno oye mi voz y abre la puerta, entraré a él, y cenaré con él, y él conmigo.', 'Apocalipsis 3:20' ),
		array( 'Y he aquí yo estoy con vosotros todos los días, hasta el fin del mundo.', 'Mateo 28:20' ),
		array( 'Bienaventurados los de limpio corazón, porque ellos verán a Dios.', 'Mateo 5:8' ),
		array( 'Bienaventurados los pacificadores, porque ellos serán llamados hijos de Dios.', 'Mateo 5:9' ),
		array( 'Así alumbre vuestra luz delante de los hombres, para que vean vuestras buenas obras, y glorifiquen a vuestro Padre que está en los cielos.', 'Mateo 5:16' ),
		array( 'Pedid, y se os dará; buscad, y hallaréis; llamad, y se os abrirá.', 'Mateo 7:7' ),
		array( 'Porque donde están dos o tres congregados en mi nombre, allí estoy yo en medio de ellos.', 'Mateo 18:20' ),
		array( 'Amarás al Señor tu Dios con todo tu corazón, y con toda tu alma, y con toda tu mente.', 'Mateo 22:37' ),
		array( 'Jesús le dijo: Si puedes creer, al que cree todo le es posible.', 'Marcos 9:23' ),
		array( 'Porque nada hay imposible para Dios.', 'Lucas 1:37' ),
		array( 'Así os digo que hay gozo delante de los ángeles de Dios por un pecador que se arrepiente.', 'Lucas 15:10' ),
		array( 'Porque este mi hijo muerto era, y ha revivido; se había perdido, y es hallado.', 'Lucas 15:24' ),
		array( 'Porque el Hijo del Hombre vino a buscar y a salvar lo que se había perdido.', 'Lucas 19:10' ),
		array( 'Cree en el Señor Jesucristo, y serás salvo, tú y tu casa.', 'Hechos 16:31' ),
		array( 'Los cielos cuentan la gloria de Dios, y el firmamento anuncia la obra de sus manos.', 'Salmos 19:1' ),
		array( 'Sean gratos los dichos de mi boca y la meditación de mi corazón delante de ti, oh Jehová, roca mía, y redentor mío.', 'Salmos 19:14' ),
		array( 'He aquí, herencia de Jehová son los hijos; cosa de estima el fruto del vientre.', 'Salmos 127:3' ),
		array( 'Si Jehová no edificare la casa, en vano trabajan los que la edifican.', 'Salmos 127:1' ),
		array( '¡Mirad cuán bueno y cuán delicioso es habitar los hermanos juntos en armonía!', 'Salmos 133:1' ),
		array( 'Te alabaré; porque formidables, maravillosas son tus obras; estoy maravillado, y mi alma lo sabe muy bien.', 'Salmos 139:14' ),
		array( 'Él sana a los quebrantados de corazón, y venda sus heridas.', 'Salmos 147:3' ),
		array( 'Mujer virtuosa, ¿quién la hallará? Porque su estima sobrepasa largamente a la de las piedras preciosas.', 'Proverbios 31:10' ),
		array( 'Engañosa es la gracia, y vana la hermosura; la mujer que teme a Jehová, esa será alabada.', 'Proverbios 31:30' ),
		array( 'Sobre toda cosa guardada, guarda tu corazón; porque de él mana la vida.', 'Proverbios 4:23' ),
		array( 'La blanda respuesta quita la ira; mas la palabra áspera hace subir el furor.', 'Proverbios 15:1' ),
		array( 'Encomienda a Jehová tus obras, y tus pensamientos serán afirmados.', 'Proverbios 16:3' ),
		array( 'El corazón del hombre piensa su camino; mas Jehová endereza sus pasos.', 'Proverbios 16:9' ),
		array( 'En todo tiempo ama el amigo, y es como un hermano en tiempo de angustia.', 'Proverbios 17:17' ),
		array( 'El corazón alegre constituye buen remedio; mas el espíritu triste seca los huesos.', 'Proverbios 17:22' ),
		array( 'Torre fuerte es el nombre de Jehová; a él correrá el justo, y será levantado.', 'Proverbios 18:10' ),
		array( 'Hierro con hierro se aguza; y así el hombre aguza el rostro de su amigo.', 'Proverbios 27:17' ),
		array( 'Todo tiene su tiempo, y todo lo que se quiere debajo del cielo tiene su hora.', 'Eclesiastés 3:1' ),
		array( 'Mas él herido fue por nuestras rebeliones, molido por nuestros pecados; el castigo de nuestra paz fue sobre él, y por su llaga fuimos nosotros curados.', 'Isaías 53:5' ),
		array( 'Tú guardarás en completa paz a aquel cuyo pensamiento en ti persevera; porque en ti ha confiado.', 'Isaías 26:3' ),
		array( 'Cuando pases por las aguas, yo estaré contigo; y si por los ríos, no te anegarán.', 'Isaías 43:2' ),
		array( 'He aquí que yo hago cosa nueva; pronto saldrá a luz; ¿no la conoceréis?', 'Isaías 43:19' ),
		array( 'Sécase la hierba, marchítase la flor; mas la palabra del Dios nuestro permanece para siempre.', 'Isaías 40:8' ),
		array( 'Él da esfuerzo al cansado, y multiplica las fuerzas al que no tiene ningunas.', 'Isaías 40:29' ),
		array( 'Y me buscaréis y me hallaréis, porque me buscaréis de todo vuestro corazón.', 'Jeremías 29:13' ),
		array( 'Jehová está en medio de ti, poderoso, él salvará; se gozará sobre ti con alegría, callará de amor, se regocijará sobre ti con cánticos.', 'Sofonías 3:17' ),
		array( 'No con ejército, ni con fuerza, sino con mi Espíritu, ha dicho Jehová de los ejércitos.', 'Zacarías 4:6' ),
		array( 'Os daré corazón nuevo, y pondré espíritu nuevo dentro de vosotros.', 'Ezequiel 36:26' ),
		array( 'Jehová te bendiga, y te guarde; Jehová haga resplandecer su rostro sobre ti, y tenga de ti misericordia; Jehová alce sobre ti su rostro, y ponga en ti paz.', 'Números 6:24-26' ),
		array( 'Jehová va delante de ti; él estará contigo, no te dejará, ni te desamparará; no temas ni te intimides.', 'Deuteronomio 31:8' ),
		array( 'Porque el gozo de Jehová es vuestra fuerza.', 'Nehemías 8:10' ),
		array( 'Y vosotros, padres, no provoquéis a ira a vuestros hijos, sino criadlos en disciplina y amonestación del Señor.', 'Efesios 6:4' ),
		array( 'Pero sed hacedores de la palabra, y no tan solamente oidores, engañándoos a vosotros mismos.', 'Santiago 1:22' ),
		array( '¿No sabéis que los que corren en el estadio, todos a la verdad corren, pero uno solo se lleva el premio? Corred de tal manera que lo obtengáis.', '1 Corintios 9:24' ),
		array( 'He peleado la buena batalla, he acabado la carrera, he guardado la fe.', '2 Timoteo 4:7' ),
		array( 'Prosigo a la meta, al premio del supremo llamamiento de Dios en Cristo Jesús.', 'Filipenses 3:14' ),
		array( 'Cantad alegres a Dios, habitantes de toda la tierra. Servid a Jehová con alegría; venid ante su presencia con regocijo.', 'Salmos 100:1-2' ),
		array( 'Cantad a Jehová cántico nuevo; cantad a Jehová, toda la tierra.', 'Salmos 96:1' ),
		array( 'Entrad por sus puertas con acción de gracias, por sus atrios con alabanza; alabadle, bendecid su nombre.', 'Salmos 100:4' ),
		array( 'Alabad a Jehová, porque él es bueno, porque para siempre es su misericordia.', 'Salmos 136:1' ),
		array( '¿No ardía nuestro corazón en nosotros, mientras nos hablaba en el camino, y cuando nos abría las Escrituras?', 'Lucas 24:32' ),
		array( 'Confortará mi alma; me guiará por sendas de justicia por amor de su nombre.', 'Salmos 23:3' ),
		array( 'Aunque ande en valle de sombra de muerte, no temeré mal alguno, porque tú estarás conmigo; tu vara y tu cayado me infundirán aliento.', 'Salmos 23:4' ),
		array( 'Y Jesús crecía en sabiduría y en estatura, y en gracia para con Dios y los hombres.', 'Lucas 2:52' ),
		array( 'Así que, si el Hijo os libertare, seréis verdaderamente libres.', 'Juan 8:36' ),
		array( 'Yo soy la vid, vosotros los pámpanos; el que permanece en mí, y yo en él, este lleva mucho fruto; porque separados de mí nada podéis hacer.', 'Juan 15:5' ),
		array( 'Nadie tiene mayor amor que este, que uno ponga su vida por sus amigos.', 'Juan 15:13' ),
		array( 'Jehová peleará por vosotros, y vosotros estaréis tranquilos.', 'Éxodo 14:14' ),
		array( 'Esforzaos todos vosotros los que esperáis en Jehová, y tome aliento vuestro corazón.', 'Salmos 31:24' ),
		array( 'Por la noche durará el lloro, y a la mañana vendrá la alegría.', 'Salmos 30:5' ),
		array( 'Mas tú, Jehová, eres escudo alrededor de mí; mi gloria, y el que levanta mi cabeza.', 'Salmos 3:3' ),
		array( 'Me mostrarás la senda de la vida; en tu presencia hay plenitud de gozo; delicias a tu diestra para siempre.', 'Salmos 16:11' ),
		array( 'Pacientemente esperé a Jehová, y se inclinó a mí, y oyó mi clamor.', 'Salmos 40:1' ),
		array( 'Echa sobre Jehová tu carga, y él te sustentará; no dejará para siempre caído al justo.', 'Salmos 55:22' ),
		array( 'Dios, Dios mío eres tú; de madrugada te buscaré; mi alma tiene sed de ti.', 'Salmos 63:1' ),
		array( 'Hazme oír por la mañana tu misericordia, porque en ti he confiado; hazme saber el camino por donde ande, porque a ti he elevado mi alma.', 'Salmos 143:8' ),
		array( 'Oh Jehová, de mañana oirás mi voz; de mañana me presentaré delante de ti, y esperaré.', 'Salmos 5:3' ),
		array( 'Enséñanos de tal modo a contar nuestros días, que traigamos al corazón sabiduría.', 'Salmos 90:12' ),
		array( 'Bueno es alabarte, oh Jehová, y cantar salmos a tu nombre, oh Altísimo.', 'Salmos 92:1' ),
		array( 'En mi corazón he guardado tus dichos, para no pecar contra ti.', 'Salmos 119:11' ),
		array( 'Jehová cumplirá su propósito en mí.', 'Salmos 138:8' ),
	);
}

/**
 * Lista en uso: los del panel (uno por línea, «texto | cita») o los del tema.
 */
function vn_versiculos() {
	$propios = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) vn_opcion( 'versiculos' ) ) as $linea ) {
		$partes = array_map( 'trim', explode( '|', $linea ) );
		if ( count( $partes ) >= 2 && '' !== $partes[0] && '' !== end( $partes ) ) {
			$cita  = array_pop( $partes );
			$propios[] = array( implode( ' | ', $partes ), $cita );
		}
	}
	return $propios ? $propios : vn_versiculos_defecto();
}

/** El versículo de hoy (cambia a la medianoche de la estación). */
function vn_versiculo_hoy() {
	$lista = vn_versiculos();
	$ahora = vn_ahora();
	$dias  = (int) floor( ( $ahora->getTimestamp() + $ahora->getOffset() ) / DAY_IN_SECONDS );
	list( $texto, $cita ) = $lista[ $dias % count( $lista ) ];
	return array( 'texto' => $texto, 'cita' => $cita );
}

/** Enlace para compartir el versículo por WhatsApp. */
function vn_versiculo_compartir( $v ) {
	$msj = '«' . $v['texto'] . '» ' . $v['cita'] . "\n\nVersículo del día · " . get_bloginfo( 'name' ) . "\n" . home_url( '/' );
	return 'https://wa.me/?text=' . rawurlencode( $msj );
}
