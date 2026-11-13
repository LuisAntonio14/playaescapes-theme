<?php
/**
 * Pie de página del sitio: marca, Destinos (menú), Legal (páginas de Ajustes) y derechos.
 * Textos tomados del diseño de Marketing; POR CONFIRMAR su redacción final.
 */

$pe_aviso    = function_exists( 'pe_url_pagina_ajuste' ) ? pe_url_pagina_ajuste( 'aviso_privacidad' ) : '';
$pe_terminos = function_exists( 'pe_url_pagina_ajuste' ) ? pe_url_pagina_ajuste( 'terminos' ) : '';
?>

<footer class="pe-pie">
	<div class="pe-pie__contenido">

		<div class="pe-pie__columnas">

			<div class="pe-pie__marca">
				<img class="pe-pie__logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-playaescapes.svg' ); ?>" alt="Playa Escapes" width="180" height="30">
				<p class="pe-pie__descripcion"><?php echo esc_html( pe_tema_t( 'Agencia especializada en Sandos Hotels & Resorts. Cancún, Riviera Maya y Los Cabos.' ) ); ?></p>
			</div>

			<?php if ( has_nav_menu( 'pie_destinos' ) ) : ?>
				<nav class="pe-pie__columna" aria-label="<?php echo esc_attr( pe_tema_t( 'Destinos' ) ); ?>">
					<h2 class="pe-pie__titulo"><?php echo esc_html( pe_tema_t( 'Destinos' ) ); ?></h2>
					<?php
					wp_nav_menu( array(
						'theme_location' => 'pie_destinos',
						'container'      => false,
						'menu_class'     => 'pe-pie__lista',
						'depth'          => 1,
						'fallback_cb'    => false,
					) );
					?>
				</nav>
			<?php endif; ?>

			<?php if ( $pe_aviso || $pe_terminos ) : ?>
				<nav class="pe-pie__columna" aria-label="<?php echo esc_attr( pe_tema_t( 'Legal' ) ); ?>">
					<h2 class="pe-pie__titulo"><?php echo esc_html( pe_tema_t( 'Legal' ) ); ?></h2>
					<ul class="pe-pie__lista">
						<?php if ( $pe_aviso ) : ?>
							<li><a href="<?php echo esc_url( $pe_aviso ); ?>"><?php echo esc_html( pe_tema_t( 'Aviso de privacidad' ) ); ?></a></li>
						<?php endif; ?>
						<?php if ( $pe_terminos ) : ?>
							<li><a href="<?php echo esc_url( $pe_terminos ); ?>"><?php echo esc_html( pe_tema_t( 'Términos y condiciones' ) ); ?></a></li>
						<?php endif; ?>
					</ul>
				</nav>
			<?php endif; ?>

		</div>

		<hr class="pe-pie__linea">

		<div class="pe-pie__inferior">
			<p><?php echo esc_html( sprintf( pe_tema_t( '© %s Playa Escapes. Todos los derechos reservados.' ), date_i18n( 'Y' ) ) ); ?></p>
			<p><?php echo esc_html( pe_tema_t( 'Especialistas en Sandos Hotels & Resorts' ) ); ?></p>
		</div>

	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>