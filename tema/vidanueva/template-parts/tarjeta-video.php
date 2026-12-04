<?php
/** Tarjeta de video. Usar dentro de un loop de videos. */
$yt   = vn_video_id( get_the_ID() );
$prog = (int) get_post_meta( get_the_ID(), '_vn_programa', true );
if ( ! $yt ) {
	return;
}
?>
<article class="vn-video">
	<a class="vn-video__enlace" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $yt ); ?>" data-yt="<?php echo esc_attr( $yt ); ?>" data-titulo="<?php echo esc_attr( get_the_title() ); ?>" target="_blank" rel="noopener">
		<span class="vn-video__img">
			<img src="<?php echo esc_url( vn_video_miniatura( $yt ) ); ?>" alt="" loading="lazy" width="480" height="360">
			<span class="vn-video__play" aria-hidden="true"><?php echo vn_icono( 'play', 22 ); ?></span>
		</span>
		<span class="vn-video__titulo"><?php the_title(); ?></span>
	</a>
	<p class="vn-video__meta">
		<?php if ( $prog ) : ?><a href="<?php echo esc_url( add_query_arg( 'programa', get_post_field( 'post_name', $prog ), vn_url_pagina( 'revive' ) ) ); ?>"><?php echo esc_html( get_the_title( $prog ) ); ?></a> · <?php endif; ?>
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></time>
	</p>
</article>
