<?php
/**
 * Encabezado del sitio: logo, menú principal, teléfono y botón Reservar.
 * El teléfono y la dirección del formulario vienen del plugin PlayaEscapes Core.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="pe-header">
		<?php
		// Barra superior en todas las páginas (diseños de Marketing).
		$pe_barra_tel   = function_exists( 'pe_telefono_texto' ) ? pe_telefono_texto() : '';
		$pe_barra_enlace = function_exists( 'pe_telefono_enlace' ) ? pe_telefono_enlace() : '';
		?>
		<div class="pe-header__barra">
			<span><?php echo esc_html( pe_tema_t( 'Atención personalizada en menos de 24 horas' ) ); ?></span>
			<?php if ( '' !== $pe_barra_tel && '' !== $pe_barra_enlace ) : ?>
				<a class="pe-header__barra-tel" href="<?php echo esc_url( $pe_barra_enlace ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.61 21 3 13.39 3 4c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
					<span><?php echo esc_html( $pe_barra_tel ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	<div class="pe-header__contenido">

		<a class="pe-header__logo" href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( pe_tema_t( 'Playa Escapes, ir al inicio' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo-playaescapes.svg' ); ?>" alt="Playa Escapes" width="180" height="30">
		</a>

		<nav class="pe-header__menu" id="pe-menu-principal" aria-label="<?php echo esc_attr( pe_tema_t( 'Menú principal' ) ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'principal',
				'container'      => false,
				'menu_class'     => 'pe-menu',
				'depth'          => 1,
				'fallback_cb'    => false,
			) );
			?>
		</nav>

		<div class="pe-header__acciones">
			<?php
			// Selector de idioma (diseño de Figma de Marketing, 1 de diciembre).
			if ( function_exists( 'pll_the_languages' ) ) :
				$pe_idiomas = pll_the_languages( array( 'raw' => 1 ) );
				if ( ! empty( $pe_idiomas ) && count( $pe_idiomas ) > 1 ) :
					?>
					<?php
					$pe_idioma_actual = '';
					foreach ( $pe_idiomas as $pe_idioma ) {
						if ( ! empty( $pe_idioma['current_lang'] ) ) {
							$pe_idioma_actual = $pe_idioma['name'];
						}
					}
					?>
					<div class="pe-idiomas" data-pe-idiomas>
						<button type="button" class="pe-idiomas__boton" aria-expanded="false" aria-controls="pe-idiomas-lista" aria-label="<?php echo esc_attr( 'Idioma / Language: ' . $pe_idioma_actual ); ?>">
							<svg class="pe-idiomas__globo" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.9 6h-2.95a15.7 15.7 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.9 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14a8.2 8.2 0 0 1 0-4h3.38a16.5 16.5 0 0 0 0 4H4.26zm.82 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.99 7.99 0 0 1 5.08 16zm2.95-8H5.08a7.99 7.99 0 0 1 4.33-3.56A15.7 15.7 0 0 0 8.03 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66a14.7 14.7 0 0 1 0-4h4.68a14.7 14.7 0 0 1 0 4zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 0 1-4.33 3.56zM16.36 14a16.5 16.5 0 0 0 0-4h3.38a8.2 8.2 0 0 1 0 4h-3.38z" fill="currentColor"/></svg>
							<span><?php echo esc_html( $pe_idioma_actual ); ?></span>
							<svg class="pe-idiomas__flecha" viewBox="0 0 17 17" aria-hidden="true" focusable="false"><path d="M2 6l6.5 6.5L15 6" fill="none" stroke="currentColor" stroke-width="1.83" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</button>
						<ul class="pe-idiomas__lista" id="pe-idiomas-lista" hidden>
							<?php foreach ( $pe_idiomas as $pe_idioma ) : ?>
								<li>
									<a class="pe-idiomas__opcion" href="<?php echo esc_url( $pe_idioma['url'] ); ?>" hreflang="<?php echo esc_attr( $pe_idioma['slug'] ); ?>" lang="<?php echo esc_attr( $pe_idioma['slug'] ); ?>"<?php echo ! empty( $pe_idioma['current_lang'] ) ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $pe_idioma['name'] ); ?></a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
					<?php
				endif;
			endif;

			$pe_tel_texto  = function_exists( 'pe_telefono_texto' ) ? pe_telefono_texto() : '';
			$pe_tel_enlace = function_exists( 'pe_telefono_enlace' ) ? pe_telefono_enlace() : '';
			if ( '' !== $pe_tel_texto && '' !== $pe_tel_enlace ) :
				?>
				<a class="pe-header__telefono" href="<?php echo esc_url( $pe_tel_enlace ); ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1C10.61 21 3 13.39 3 4c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
					<span><?php echo esc_html( $pe_tel_texto ); ?></span>
				</a>
			<?php endif; ?>

			<?php $pe_url_reservar = function_exists( 'pe_url_formulario' ) ? pe_url_formulario() : home_url( '/' ); ?>
			<?php
			$pe_reservar_texto = pe_tema_t( 'Reservar ahora' );			$pe_reservar_corto = strtok( $pe_reservar_texto, ' ' ); // En celular, solo la primera palabra (Book Now → Book).
			?>
			<a class="pe-boton" href="<?php echo esc_url( $pe_url_reservar ); ?>" aria-label="<?php echo esc_attr( $pe_reservar_texto ); ?>">
				<span class="pe-boton__largo"><?php echo esc_html( $pe_reservar_texto ); ?></span>
				<span class="pe-boton__corto" aria-hidden="true"><?php echo esc_html( $pe_reservar_corto ); ?></span>
			</a>
		</div>

		<button type="button" class="pe-header__boton-menu" aria-controls="pe-menu-principal" aria-expanded="false" aria-label="<?php echo esc_attr( pe_tema_t( 'Abrir menú' ) ); ?>" data-abrir="<?php echo esc_attr( pe_tema_t( 'Abrir menú' ) ); ?>" data-cerrar="<?php echo esc_attr( pe_tema_t( 'Cerrar menú' ) ); ?>">
			<span></span>
			<span></span>
			<span></span>
		</button>

	</div>
</header>