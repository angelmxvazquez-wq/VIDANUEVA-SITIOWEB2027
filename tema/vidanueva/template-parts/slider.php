<?php
/** Slider de programas (página de inicio). */
$slides = array_values( array_filter( vn_programas(), function ( $p ) {
	return $p['en_slider'] && $p['horarios'];
} ) );
if ( ! $slides ) {
	return;
}
?>
<section class="vn-slider" aria-roledescription="carrusel" aria-label="Nuestros programas">
	<div class="vn-slider__pista">
		<?php foreach ( $slides as $i => $p ) :
			$imagen = $p['imagen'];
			?>
			<article class="vn-slide<?php echo 0 === $i ? ' is-activa' : ''; ?><?php echo $imagen ? ' vn-slide--imagen' : ''; ?><?php echo $p['con_texto'] && $imagen ? ' vn-slide--solo-imagen' : ''; ?>"
				data-programa="<?php echo (int) $p['id']; ?>"
				aria-roledescription="diapositiva" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' de ' . count( $slides ) . ': ' . $p['nombre'] ); ?>"
				style="--vn-slide-color: <?php echo esc_attr( $p['color'] ); ?>"
				<?php echo 0 === $i ? '' : 'aria-hidden="true"'; ?>>
				<?php if ( $imagen ) : ?>
					<picture class="vn-slide__fondo">
						<?php if ( $p['imagen_movil'] ) : ?><source media="(max-width: 700px)" srcset="<?php echo esc_url( $p['imagen_movil'] ); ?>"><?php endif; ?>
						<img src="<?php echo esc_url( $imagen ); ?>" alt="<?php echo esc_attr( $p['con_texto'] ? $p['nombre'] . ' — ' . implode( ', ', array_map( 'vn_texto_horario', $p['horarios'] ) ) : '' ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
					</picture>
				<?php else : ?>
					<svg class="vn-slide__ondas" viewBox="0 0 400 400" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="22" stroke-linecap="round"><path d="M230 120a110 110 0 0 1 0 160"/><path d="M280 70a180 180 0 0 1 0 260"/><path d="M330 20a250 250 0 0 1 0 360"/></g></svg>
				<?php endif; ?>
				<div class="vn-contenedor vn-slide__txt">
					<span class="vn-etiqueta vn-etiqueta--vivo vn-slide__vivo" hidden><span class="vn-punto"></span>AL AIRE AHORA</span>
					<?php if ( ! ( $p['con_texto'] && $imagen ) ) : ?>
						<h2 class="vn-slide__titulo"><?php echo esc_html( $p['nombre'] ); ?></h2>
						<?php foreach ( $p['horarios'] as $h ) : ?>
							<p class="vn-slide__horario"><?php echo esc_html( vn_texto_horario( $h ) ); ?></p>
						<?php endforeach; ?>
						<?php if ( $p['locutor'] ) : ?><p class="vn-slide__locutor">Con <?php echo esc_html( $p['locutor'] ); ?></p><?php endif; ?>
					<?php endif; ?>
					<div class="vn-slide__botones">
						<a class="vn-boton" href="<?php echo esc_url( vn_url_pagina( 'reproductor' ) ); ?>" data-vn-play><?php echo vn_icono( 'play', 16 ); ?> Escuchar en vivo</a>
						<a class="vn-boton vn-boton--borde" href="<?php echo esc_url( $p['url'] ); ?>">Ver programa</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
	<?php if ( count( $slides ) > 1 ) : ?>
		<div class="vn-contenedor vn-slider__controles">
			<div class="vn-slider__puntos">
				<?php foreach ( $slides as $i => $p ) : ?>
					<button type="button" class="vn-slider__punto<?php echo 0 === $i ? ' is-activo' : ''; ?>" aria-label="<?php echo esc_attr( 'Ver ' . $p['nombre'] ); ?>" data-ir="<?php echo (int) $i; ?>"></button>
				<?php endforeach; ?>
			</div>
			<div class="vn-slider__flechas">
				<button type="button" class="vn-slider__flecha" data-dir="-1" aria-label="Programa anterior"><?php echo vn_icono( 'izq', 22 ); ?></button>
				<button type="button" class="vn-slider__flecha" data-dir="1" aria-label="Programa siguiente"><?php echo vn_icono( 'der', 22 ); ?></button>
			</div>
		</div>
	<?php endif; ?>
</section>
