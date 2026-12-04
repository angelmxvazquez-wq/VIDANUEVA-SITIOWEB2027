<?php
/* Template Name: Programación */
get_header();
the_post();
$hoy = (int) vn_ahora()->format( 'w' );
?>
<header class="vn-portada">
	<div class="vn-contenedor">
		<h1><?php the_title(); ?></h1>
		<div class="vn-portada__intro"><?php the_content(); ?></div>
	</div>
</header>
<div class="vn-contenedor vn-seccion">
	<div class="vn-tabs" role="tablist" aria-label="Días de la semana">
		<?php foreach ( vn_dias() as $n => $nombre ) : ?>
			<button type="button" role="tab" class="vn-tab" id="vn-tab-<?php echo (int) $n; ?>" aria-controls="vn-dia-<?php echo (int) $n; ?>" aria-selected="<?php echo $n === $hoy ? 'true' : 'false'; ?>" data-dia="<?php echo (int) $n; ?>">
				<span class="vn-tab__largo"><?php echo esc_html( $nombre ); ?></span><span class="vn-tab__corto"><?php echo esc_html( mb_substr( $nombre, 0, 3 ) ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>
	<?php foreach ( vn_dias() as $n => $nombre ) : ?>
		<section class="vn-dia" id="vn-dia-<?php echo (int) $n; ?>" role="tabpanel" aria-labelledby="vn-tab-<?php echo (int) $n; ?>" data-dia="<?php echo (int) $n; ?>">
			<h2 class="vn-dia__titulo"><?php echo esc_html( $nombre ); ?></h2>
			<?php get_template_part( 'template-parts/lista-dia', null, array( 'dia' => $n ) ); ?>
		</section>
	<?php endforeach; ?>
	<p class="vn-nota">Fuera de estos horarios: la mejor música, las 24 horas.</p>
</div>
<?php
get_footer();
