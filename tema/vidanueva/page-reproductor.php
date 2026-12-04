<?php
/* Template Name: Reproductor (ventana) */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#12233f">
	<?php if ( ! has_site_icon() ) : ?><link rel="icon" href="<?php echo esc_url( VN_URI . '/assets/img/icono.svg' ); ?>"><?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'vn-ventana' ); ?>>
	<main class="vn-ventana__in">
		<div data-radio-player data-rp-layout="tarjeta"></div>
		<a class="vn-ventana__sitio" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener">Ir al sitio de Vida Nueva</a>
	</main>
	<?php wp_footer(); ?>
</body>
</html>
