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
			// Selector de idioma PROVISIONAL (diseño por confirmar con Marketing).
			if ( function_exists( 'pll_the_languages' ) ) :
				$pe_idiomas = pll_the_languages( array( 'raw' => 1 ) );
				if ( ! empty( $pe_idiomas ) && count( $pe_idiomas ) > 1 ) :
					?>
					<nav class="pe-idiomas" aria-label="Idioma / Language">
						<?php foreach ( $pe_idiomas as $pe_idioma ) : ?>
							<?php if ( ! empty( $pe_idioma['current_lang'] ) ) : ?>
								<span class="pe-idiomas__actual" aria-current="true"><?php echo esc_html( strtoupper( $pe_idioma['slug'] ) ); ?></span>
							<?php else : ?>
								<a class="pe-idiomas__enlace" href="<?php echo esc_url( $pe_idioma['url'] ); ?>" hreflang="<?php echo esc_attr( $pe_idioma['slug'] ); ?>" lang="<?php echo esc_attr( $pe_idioma['slug'] ); ?>" title="<?php echo esc_attr( $pe_idioma['name'] ); ?>"><?php echo esc_html( strtoupper( $pe_idioma['slug'] ) ); ?></a>
							<?php endif; ?>
						<?php endforeach; ?>
					</nav>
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