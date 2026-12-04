<?php
/* Template Name: Eventos */
get_header();
the_post();
$eventos = vn_proximos_eventos( 12 );
?>
<header class="vn-portada">
	<div class="vn-contenedor">
		<h1><?php the_title(); ?></h1>
		<div class="vn-portada__intro"><?php the_content(); ?></div>
	</div>
</header>
<div class="vn-contenedor vn-seccion">
	<?php if ( $eventos ) : ?>
		<div class="vn-rejilla vn-rejilla--eventos">
			<?php foreach ( $eventos as $e ) { echo vn_tarjeta_evento( $e ); } // phpcs:ignore ?>
		</div>
	<?php else : ?>
		<p class="vn-vacio">Pronto anunciaremos nuevos eventos. Síguenos en redes sociales para enterarte.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
