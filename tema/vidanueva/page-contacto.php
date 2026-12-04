<?php
/* Template Name: Contacto */
get_header();
the_post();
$dir = vn_opcion( 'direccion' );
?>
<header class="vn-portada">
	<div class="vn-contenedor">
		<h1><?php the_title(); ?></h1>
		<div class="vn-portada__intro"><?php the_content(); ?></div>
	</div>
</header>
<div class="vn-contenedor vn-seccion vn-dos" id="peticiones">
	<div class="vn-contacto">
		<a class="vn-contacto__item" href="<?php echo esc_url( vn_tel_url() ); ?>"><?php echo vn_icono( 'telefono', 22 ); ?><span><small>Teléfono</small><?php echo esc_html( vn_opcion( 'telefono' ) ); ?></span></a>
		<a class="vn-contacto__item" href="<?php echo esc_url( vn_whatsapp_url( 'Hola Vida Nueva, ' ) ); ?>" target="_blank" rel="noopener"><?php echo vn_icono( 'whatsapp', 22 ); ?><span><small>WhatsApp</small>Escríbenos</span></a>
		<?php if ( vn_opcion( 'correo' ) ) : ?>
			<a class="vn-contacto__item" href="mailto:<?php echo esc_attr( antispambot( vn_opcion( 'correo' ) ) ); ?>"><?php echo vn_icono( 'correo', 22 ); ?><span><small>Correo</small><?php echo esc_html( antispambot( vn_opcion( 'correo' ) ) ); ?></span></a>
		<?php endif; ?>
		<div class="vn-contacto__item"><?php echo vn_icono( 'ubicacion', 22 ); ?><span><small>Dirección</small><?php echo esc_html( $dir ); ?></span></div>
		<iframe class="vn-mapa" title="Mapa de ubicación" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="<?php echo esc_url( 'https://maps.google.com/maps?q=' . rawurlencode( $dir ) . '&z=16&output=embed' ); ?>"></iframe>
	</div>
	<div class="vn-caja vn-caja--oscura">
		<h2>Envíanos un mensaje</h2>
		<?php echo vn_formulario_peticion( array( 'contacto' ), 'Enviar mensaje' ); // phpcs:ignore ?>
	</div>
</div>
<?php
get_footer();
