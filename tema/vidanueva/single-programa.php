<?php
get_header();
the_post();
$p      = vn_programas()[ get_the_ID() ] ?? null;
$videos = vn_consulta_videos( array( 'programa' => get_the_ID(), 'por_pagina' => 6 ) );
?>
<header class="vn-programa-cab" style="--vn-slide-color: <?php echo esc_attr( $p ? $p['color'] : '#12233f' ); ?>">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php the_post_thumbnail( 'vn-banner', array( 'class' => 'vn-programa-cab__img', 'alt' => '' ) ); ?>
	<?php endif; ?>
	<div class="vn-contenedor vn-programa-cab__txt">
		<span class="vn-etiqueta">Programa</span>
		<h1><?php the_title(); ?></h1>
		<?php if ( $p ) : foreach ( $p['horarios'] as $h ) : ?>
			<p class="vn-slide__horario"><?php echo esc_html( vn_texto_horario( $h ) ); ?></p>
		<?php endforeach; endif; ?>
		<?php if ( $p && $p['locutor'] ) : ?><p class="vn-slide__locutor">Con <?php echo esc_html( $p['locutor'] ); ?></p><?php endif; ?>
		<a class="vn-boton" href="<?php echo esc_url( vn_url_pagina( 'reproductor' ) ); ?>" data-vn-play><?php echo vn_icono( 'play', 16 ); ?> Escuchar en vivo</a>
	</div>
</header>

<?php if ( trim( get_the_content() ) ) : ?>
	<div class="vn-contenedor vn-contenedor--texto vn-seccion vn-texto"><?php the_content(); ?></div>
<?php endif; ?>

<section class="vn-seccion vn-seccion--suave">
	<div class="vn-contenedor">
		<div class="vn-seccion__cab">
			<h2>Revive <?php the_title(); ?></h2>
			<?php if ( $videos->found_posts > 6 ) : ?>
				<a href="<?php echo esc_url( add_query_arg( 'programa', get_post_field( 'post_name' ), vn_url_pagina( 'revive' ) ) ); ?>">Ver los <?php echo (int) $videos->found_posts; ?> videos →</a>
			<?php endif; ?>
		</div>
		<?php if ( $videos->have_posts() ) : ?>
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
			<p class="vn-vacio">Aún no hay videos de este programa. Visita nuestro <a href="<?php echo esc_url( vn_opcion( 'youtube' ) ); ?>" target="_blank" rel="noopener">canal de YouTube</a>.</p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
