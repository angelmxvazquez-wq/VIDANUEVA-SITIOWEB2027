</main>

<footer id="vn-pie" class="vn-pie">
	<div class="vn-contenedor vn-pie__grid">
		<div class="vn-pie__marca">
			<img class="vn-pie__logo" src="<?php echo esc_url( vn_logo_url( 'medium_large' ) ); ?>" alt="Vida Nueva 101.9 FM · <?php echo esc_attr( vn_opcion( 'eslogan' ) ); ?>" width="240" height="77" loading="lazy">
			<div class="vn-redes">
				<?php foreach ( vn_redes() as $k => $r ) : ?>
					<a href="<?php echo esc_url( $r['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $r['nombre'] ); ?>"><?php echo vn_icono( $k, 20 ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div>
			<h2 class="vn-pie__titulo">Contacto</h2>
			<ul class="vn-pie__lista">
				<li><a href="<?php echo esc_url( vn_tel_url() ); ?>"><?php echo vn_icono( 'telefono', 16 ); ?> <?php echo esc_html( vn_opcion( 'telefono' ) ); ?></a></li>
				<li><a href="<?php echo esc_url( vn_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php echo vn_icono( 'whatsapp', 16 ); ?> WhatsApp</a></li>
				<?php if ( vn_opcion( 'correo' ) ) : ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( vn_opcion( 'correo' ) ) ); ?>"><?php echo vn_icono( 'correo', 16 ); ?> <?php echo esc_html( antispambot( vn_opcion( 'correo' ) ) ); ?></a></li>
				<?php endif; ?>
				<li class="vn-pie__dir"><?php echo vn_icono( 'ubicacion', 16 ); ?> <span><?php echo esc_html( vn_opcion( 'direccion' ) ); ?></span></li>
			</ul>
		</div>
		<div>
			<h2 class="vn-pie__titulo">La estación</h2>
			<?php wp_nav_menu( array( 'theme_location' => 'pie', 'container' => false, 'menu_class' => 'vn-pie__lista', 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
		<div>
			<h2 class="vn-pie__titulo">Legal</h2>
			<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'vn-pie__lista', 'depth' => 1, 'fallback_cb' => false ) ); ?>
		</div>
	</div>
	<div class="vn-pie__base">
		<div class="vn-contenedor">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Vida Nueva 101.9 FM · <?php echo esc_html( vn_opcion( 'siglas' ) ); ?></span>
			<span>Todos los derechos reservados</span>
		</div>
	</div>
</footer>

<div id="vn-reproductor" class="vn-reproductor" data-radio-player data-rp-layout="barra"></div>

<dialog class="vn-modal" id="vn-modal" aria-label="Video">
	<div class="vn-modal__caja">
		<button type="button" class="vn-modal__cerrar" aria-label="Cerrar video"><?php echo vn_icono( 'cerrar', 24 ); ?></button>
		<div class="vn-modal__video"></div>
		<p class="vn-modal__titulo"></p>
	</div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
