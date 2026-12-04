<?php
/* Template Name: Revive nuestros programas */
get_header();
the_post();
$slug     = sanitize_title( wp_unslash( $_GET['programa'] ?? '' ) );
$buscar   = sanitize_text_field( wp_unslash( $_GET['buscar'] ?? '' ) );
$pagina   = max( 1, absint( $_GET['pg'] ?? 1 ) );
$prog     = $slug ? get_page_by_path( $slug, OBJECT, 'programa' ) : null;
$videos   = vn_consulta_videos( array( 'programa' => $prog ? $prog->ID : 0, 'buscar' => $buscar, 'pagina' => $pagina ) );
$opciones = vn_programas_con_videos();
$base     = get_permalink();
?>
<header class="vn-portada">
	<div class="vn-contenedor">
		<h1><?php the_title(); ?></h1>
		<div class="vn-portada__intro"><?php the_content(); ?></div>
	</div>
</header>
<div class="vn-contenedor vn-seccion">
	<form class="vn-filtros" method="get" action="<?php echo esc_url( $base ); ?>" role="search" data-vn-filtros>
		<label class="vn-filtros__campo">
			<span>Programa</span>
			<select name="programa">
				<option value="">Todos los programas</option>
				<?php foreach ( $opciones as $o ) : $s = get_post_field( 'post_name', $o['id'] ); ?>
					<option value="<?php echo esc_attr( $s ); ?>" <?php selected( $slug, $s ); ?>><?php echo esc_html( $o['nombre'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<label class="vn-filtros__campo vn-filtros__campo--buscar">
			<span>Buscar</span>
			<input type="search" name="buscar" value="<?php echo esc_attr( $buscar ); ?>" placeholder="Tema, invitado, fecha…">
		</label>
		<button class="vn-boton" type="submit"><?php echo vn_icono( 'buscar', 18 ); ?> Filtrar</button>
	</form>

	<?php if ( $opciones ) : ?>
		<div class="vn-chips">
			<a class="vn-chip<?php echo $slug ? '' : ' is-activo'; ?>" href="<?php echo esc_url( $base ); ?>">Todos</a>
			<?php foreach ( $opciones as $o ) : $s = get_post_field( 'post_name', $o['id'] ); ?>
				<a class="vn-chip<?php echo $slug === $s ? ' is-activo' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'programa', $s, $base ) ); ?>"><?php echo esc_html( $o['nombre'] ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<?php if ( $videos->have_posts() ) : ?>
		<p class="vn-nota"><?php echo esc_html( sprintf( _n( '%d video', '%d videos', $videos->found_posts, 'vidanueva' ), $videos->found_posts ) . ( $prog ? ' de ' . get_the_title( $prog ) : '' ) ); ?></p>
		<div class="vn-rejilla vn-rejilla--videos">
			<?php
			while ( $videos->have_posts() ) {
				$videos->the_post();
				get_template_part( 'template-parts/tarjeta-video' );
			}
			wp_reset_postdata();
			?>
		</div>
		<nav class="vn-paginas" aria-label="Más videos">
			<?php
			echo paginate_links( array( // phpcs:ignore
				'base'      => add_query_arg( 'pg', '%#%', $base ),
				'format'    => '',
				'current'   => $pagina,
				'total'     => $videos->max_num_pages,
				'add_args'  => array_filter( array( 'programa' => $slug, 'buscar' => $buscar ) ),
				'prev_text' => '← Anteriores',
				'next_text' => 'Siguientes →',
			) );
			?>
		</nav>
	<?php else : ?>
		<p class="vn-vacio">No encontramos videos<?php echo $buscar ? ' para «' . esc_html( $buscar ) . '»' : ''; ?>. <a href="<?php echo esc_url( $base ); ?>">Ver todos</a></p>
	<?php endif; ?>
</div>
<?php
get_footer();
