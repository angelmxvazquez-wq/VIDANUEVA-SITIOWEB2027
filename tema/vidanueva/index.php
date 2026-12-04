<?php
get_header();
?>
<header class="vn-portada">
	<div class="vn-contenedor"><h1><?php echo esc_html( is_search() ? 'Resultados para: ' . get_search_query() : wp_strip_all_tags( get_the_archive_title() ?: get_bloginfo( 'name' ) ) ); ?></h1></div>
</header>
<div class="vn-contenedor vn-seccion">
	<?php if ( have_posts() ) : ?>
		<div class="vn-rejilla vn-rejilla--eventos">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="vn-evento">
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="vn-evento__img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'vn-tarjeta' ); ?></a>
					<?php endif; ?>
					<div class="vn-evento__info">
						<h2 class="vn-h3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<p><?php echo esc_html( get_the_excerpt() ); ?></p>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p class="vn-vacio">No encontramos nada aquí.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
