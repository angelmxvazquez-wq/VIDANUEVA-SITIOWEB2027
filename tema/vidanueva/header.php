<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#12233f">
	<?php if ( ! has_site_icon() ) : ?><link rel="icon" href="<?php echo esc_url( VN_URI . '/assets/img/icono.svg' ); ?>"><?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="vn-saltar" href="#vn-contenido">Saltar al contenido</a>

<div id="vn-cabecera">
	<div class="vn-topbar">
		<div class="vn-contenedor vn-topbar__in">
			<div class="vn-topbar__datos">
				<a href="<?php echo esc_url( vn_tel_url() ); ?>"><?php echo vn_icono( 'telefono', 16 ); ?> <?php echo esc_html( vn_opcion( 'telefono' ) ); ?></a>
				<a href="<?php echo esc_url( vn_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vn_icono( 'whatsapp', 16 ); ?> WhatsApp cabina</a>
			</div>
			<div class="vn-redes">
				<?php foreach ( vn_redes() as $k => $r ) : ?>
					<a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $r['nombre'] ); ?>"><?php echo vn_icono( $k, 18 ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>

	<header class="vn-header">
		<div class="vn-contenedor vn-header__in">
			<a class="vn-marca" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<img class="vn-marca__logo" src="<?php echo esc_url( vn_logo_url( 'medium_large' ) ); ?>" alt="Vida Nueva 101.9 FM · <?php echo esc_attr( vn_opcion( 'eslogan' ) ); ?>" width="186" height="60">
			</a>

			<button class="vn-menu-btn" type="button" aria-controls="vn-nav" aria-expanded="false" aria-label="Abrir menú">
				<?php echo vn_icono( 'menu', 24 ); ?>
			</button>

			<nav id="vn-nav" class="vn-nav" aria-label="Principal">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'principal',
					'container'      => false,
					'menu_class'     => 'vn-nav__lista',
					'depth'          => 2,
					'fallback_cb'    => 'vn_menu_respaldo',
				) );
				?>
			</nav>

			<a class="vn-envivo" href="<?php echo esc_url( vn_url_pagina( 'reproductor' ) ); ?>" data-vn-play>
				<span class="vn-envivo__punto" aria-hidden="true"></span>
				<span class="vn-envivo__txt">Escuchar en vivo</span><span class="vn-envivo__corto" aria-hidden="true">En vivo</span>
			</a>
		</div>
	</header>
</div>

<main id="vn-contenido" class="vn-main" tabindex="-1">
