<?php
/* Template Name: Nosotros */
get_header();
the_post();
$mision  = get_post_meta( get_the_ID(), '_vn_mision', true );
$vision  = get_post_meta( get_the_ID(), '_vn_vision', true );
$valores = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( get_the_ID(), '_vn_valores', true ) ) ) );
?>
<header class="vn-portada">
	<div class="vn-contenedor"><h1><?php the_title(); ?></h1></div>
</header>
<div class="vn-contenedor vn-seccion vn-dos vn-dos--centrado">
	<div class="vn-texto"><?php the_content(); ?></div>
	<?php if ( has_post_thumbnail() ) : ?>
		<figure class="vn-foto"><?php the_post_thumbnail( 'large' ); ?></figure>
	<?php endif; ?>
</div>
<?php if ( $mision || $vision || $valores ) : ?>
	<section class="vn-seccion vn-seccion--suave">
		<div class="vn-contenedor vn-rejilla vn-rejilla--tres">
			<?php if ( $mision ) : ?><div class="vn-caja"><h2>Misión</h2><p><?php echo nl2br( esc_html( $mision ) ); ?></p></div><?php endif; ?>
			<?php if ( $vision ) : ?><div class="vn-caja"><h2>Visión</h2><p><?php echo nl2br( esc_html( $vision ) ); ?></p></div><?php endif; ?>
			<?php if ( $valores ) : ?>
				<div class="vn-caja"><h2>Valores</h2>
					<ul class="vn-valores"><?php foreach ( $valores as $v ) : ?><li><?php echo esc_html( $v ); ?></li><?php endforeach; ?></ul>
				</div>
			<?php endif; ?>
		</div>
	</section>
<?php endif; ?>
<?php
get_footer();
