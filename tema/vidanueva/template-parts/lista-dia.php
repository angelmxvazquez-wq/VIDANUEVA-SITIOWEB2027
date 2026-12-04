<?php
/** Lista de programas de un día. $args['dia'] (0 = domingo), $args['compacta']. */
$dia   = (int) $args['dia'];
$lista = vn_programacion_dia( $dia );
if ( ! $lista ) : ?>
	<p class="vn-vacio">Música continua todo el día. Disfruta lo mejor de nuestra programación musical.</p>
	<?php
	return;
endif;
?>
<ol class="vn-agenda<?php echo empty( $args['compacta'] ) ? '' : ' vn-agenda--compacta'; ?>">
	<?php foreach ( $lista as $item ) :
		$p = $item['programa'];
		?>
		<li class="vn-agenda__item" data-inicio="<?php echo esc_attr( $item['inicio'] ); ?>" data-fin="<?php echo esc_attr( $item['fin'] ); ?>" data-dia="<?php echo (int) $dia; ?>">
			<span class="vn-agenda__hora"><?php echo esc_html( vn_hora( $item['inicio'] ) ); ?><small> a <?php echo esc_html( vn_hora( $item['fin'] ) ); ?></small></span>
			<?php if ( empty( $args['compacta'] ) && $p['miniatura'] ) : ?>
				<img class="vn-agenda__img" src="<?php echo esc_url( $p['miniatura'] ); ?>" alt="" loading="lazy" width="120" height="75">
			<?php endif; ?>
			<span class="vn-agenda__info">
				<a class="vn-agenda__nombre" href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $p['nombre'] ); ?></a>
				<?php if ( $p['locutor'] ) : ?><small>Con <?php echo esc_html( $p['locutor'] ); ?></small><?php endif; ?>
			</span>
			<span class="vn-etiqueta vn-etiqueta--vivo vn-agenda__vivo" hidden><span class="vn-punto"></span>AL AIRE</span>
		</li>
	<?php endforeach; ?>
</ol>
