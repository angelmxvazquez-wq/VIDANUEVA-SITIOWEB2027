<?php
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<header class="vn-portada">
		<div class="vn-contenedor"><h1><?php the_title(); ?></h1></div>
	</header>
	<article class="vn-contenedor vn-contenedor--texto vn-texto">
		<?php the_content(); ?>
		<?php wp_link_pages(); ?>
	</article>
	<?php
endwhile;
get_footer();
