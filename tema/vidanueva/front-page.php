<?php
get_header();
$hoy      = (int) vn_ahora()->format( 'w' );
$dias     = vn_dias();
$nosotros = get_page_by_path( 'nosotros' );
?>

<?php get_template_part( 'template-parts/slider' ); ?>

<section class="vn-seccion vn-contenedor">
	<div class="vn-seccion__cab">
		<h2>Hoy, <?php echo esc_html( strtolower( $dias[ $hoy ] ) ); ?>, en Vida Nueva</h2>
		<a href="<?php echo esc_url( vn_url_pagina( 'programacion' ) ); ?>">Programación de la semana →</a>
	</div>
	<?php get_template_part( 'template-parts/lista-dia', null, array( 'dia' => $hoy, 'compacta' => true ) ); ?>
</section>

<?php
$videos = vn_consulta_videos( array( 'por_pagina' => 6 ) );
?>
<section class="vn-seccion vn-seccion--suave">
	<div class="vn-contenedor">
		<div class="vn-seccion__cab">
			<h2>Revive nuestros programas</h2>
			<a href="<?php echo esc_url( vn_url_pagina( 'revive' ) ); ?>">Ver todos los videos →</a>
		</div>
		<?php if ( $videos->have_posts() ) : ?>
			<?php $con_videos = vn_programas_con_videos(); ?>
			<?php if ( $con_videos ) : ?>
				<div class="vn-chips" aria-label="Filtrar por programa">
					<?php foreach ( $con_videos as $p ) : ?>
						<a class="vn-chip" href="<?php echo esc_url( add_query_arg( 'programa', get_post_field( 'post_name', $p['id'] ), vn_url_pagina( 'revive' ) ) ); ?>"><?php echo esc_html( $p['nombre'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="vn-rejilla vn-rejilla--videos">
				<?php
				while ( $videos->have_posts() ) {
					$videos->the_post();
					get_template_part( 'template-parts/tarjeta-video' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php else : ?>
			<p class="vn-vacio">Muy pronto encontrarás aquí nuestros programas. Mientras tanto, visita nuestro <a href="<?php echo esc_url( vn_opcion( 'youtube' ) ); ?>" target="_blank" rel="noopener">canal de YouTube</a>.</p>
		<?php endif; ?>
	</div>
</section>

<?php $versiculo = vn_versiculo_hoy(); ?>
<section class="vn-seccion vn-contenedor vn-dos vn-dos--igual" aria-label="Versículo del día y cómo escucharnos">
	<figure class="vn-versiculo">
		<figcaption class="vn-versiculo__cab">Versículo del día</figcaption>
		<blockquote class="vn-versiculo__texto">
			<p><?php echo esc_html( $versiculo['texto'] ); ?></p>
		</blockquote>
		<cite class="vn-versiculo__cita"><?php echo esc_html( $versiculo['cita'] ); ?></cite>
		<a class="vn-boton vn-boton--chico vn-versiculo__compartir" href="<?php echo esc_url( vn_versiculo_compartir( $versiculo ) ); ?>" target="_blank" rel="noopener" data-no-ajax><?php echo vn_icono( 'whatsapp', 18 ); // phpcs:ignore ?> Compartir por WhatsApp</a>
	</figure>

	<div class="vn-escuchanos">
		<h2>Escúchanos donde estés</h2>
		<p>En el <strong>101.9 FM</strong> en Mérida y en vivo por internet desde cualquier lugar: tu celular, tu computadora o tu tableta.</p>
		<a class="vn-boton vn-boton--vivo" href="<?php echo esc_url( vn_url_pagina( 'reproductor' ) ); ?>" data-vn-play><?php echo vn_icono( 'play', 18 ); // phpcs:ignore ?> Escuchar en vivo</a>
		<ul class="vn-escuchanos__lista">
			<?php if ( vn_opcion( 'whatsapp' ) ) : ?>
				<li><a href="<?php echo esc_url( vn_whatsapp_url() ); ?>" target="_blank" rel="noopener" data-no-ajax><?php echo vn_icono( 'whatsapp', 20 ); // phpcs:ignore ?> <span><b>WhatsApp cabina</b> Pide tu canción o manda un saludo</span></a></li>
			<?php endif; ?>
			<?php foreach ( vn_redes() as $clave => $red ) : ?>
				<li><a href="<?php echo esc_url( $red['url'] ); ?>" target="_blank" rel="noopener" data-no-ajax><?php echo vn_icono( $clave, 20 ); // phpcs:ignore ?> <span><b><?php echo esc_html( $red['nombre'] ); ?></b> <?php echo 'youtube' === $clave ? 'Mira nuestros programas en video' : 'Síguenos'; ?></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="vn-seccion vn-contenedor vn-dos" id="peticiones">
	<div class="vn-caja vn-nosotros-corto">
		<?php if ( $nosotros && has_post_thumbnail( $nosotros ) ) : ?>
			<?php echo get_the_post_thumbnail( $nosotros, 'vn-tarjeta', array( 'class' => 'vn-nosotros-corto__img', 'loading' => 'lazy' ) ); ?>
		<?php endif; ?>
		<h2>Nosotros</h2>
		<p><?php echo esc_html( $nosotros ? ( has_excerpt( $nosotros ) ? get_the_excerpt( $nosotros ) : wp_trim_words( $nosotros->post_content, 40 ) ) : '' ); ?></p>
		<a class="vn-mas" href="<?php echo esc_url( vn_url_pagina( 'nosotros' ) ); ?>">Conoce nuestra historia →</a>
	</div>
	<div class="vn-caja vn-caja--oscura">
		<h2>Peticiones y saludos</h2>
		<p>Pide una canción, manda un saludo o una petición de oración.</p>
		<?php echo vn_formulario_peticion(); // phpcs:ignore ?>
	</div>
</section>

<?php
get_footer();
