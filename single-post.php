<?php
/**
 * Artículo del blog. Diseño de Marketing (Figma), basado en la estructura del demo de Vercel.
 * Solo aplica a las entradas (Posts); promociones y hoteles no lo usan.
 */

get_header();

$pe_categoria_default = (int) get_option( 'default_category' );
$pe_pagina_blog       = (int) get_option( 'page_for_posts' );
$pe_url_blog          = $pe_pagina_blog ? get_permalink( $pe_pagina_blog ) : home_url( '/' );
$pe_url_reservar      = function_exists( 'pe_url_formulario' ) ? pe_url_formulario() : home_url( '/' );
$pe_wa_numero         = function_exists( 'pe_ajuste' ) ? pe_ajuste( 'whatsapp_numero' ) : '';
?>

<main class="pe-articulo">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		// Categorías del artículo, sin mostrar "Sin categoría".
		$pe_categorias = array();
		foreach ( get_the_category() as $pe_categoria ) {
			if ( (int) $pe_categoria->term_id !== $pe_categoria_default ) {
				$pe_categorias[] = $pe_categoria->name;
			}
		}
		?>

		<section class="pe-articulo__portada">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'class' => 'pe-articulo__imagen', 'alt' => '' ) ); ?>
			<?php endif; ?>

			<div class="pe-articulo__portada-textos">
				<?php if ( $pe_categorias ) : ?>
					<ul class="pe-articulo__categorias">
						<?php foreach ( $pe_categorias as $pe_nombre ) : ?>
							<li><?php echo esc_html( $pe_nombre ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<h1 class="pe-articulo__titulo"><?php the_title(); ?></h1>
				<p class="pe-articulo__fecha"><?php echo esc_html( get_the_date( pe_tema_t( 'j \d\e F \d\e Y' ) ) ); ?> · Playa Escapes</p>
			</div>
		</section>

		<?php if ( has_excerpt() ) : ?>
			<div class="pe-articulo__entrada">
				<p><?php echo esc_html( get_the_excerpt() ); ?></p>
			</div>
		<?php endif; ?>

		<article <?php post_class( 'pe-articulo__cuerpo' ); ?>>

			<div class="pe-articulo__contenido">
				<?php the_content(); ?>
			</div>

			<?php // Recuadro de conversión. Textos POR CONFIRMAR con Marketing y Dani. ?>
			<aside class="pe-articulo__cta">
				<p class="pe-articulo__cta-previo"><?php echo esc_html( pe_tema_t( '¿Te interesa este hotel?' ) ); ?></p>
				<h2 class="pe-articulo__cta-titulo"><?php echo esc_html( pe_tema_t( 'Reserva con un especialista Sandos' ) ); ?></h2>
				<p class="pe-articulo__cta-texto"><?php echo esc_html( pe_tema_t( 'Servicio sin costo adicional. Cotización en menos de un día hábil.' ) ); ?></p>
				<div class="pe-articulo__cta-botones">
					<a class="pe-articulo__boton pe-articulo__boton--principal" href="<?php echo esc_url( $pe_url_reservar ); ?>"><?php echo esc_html( pe_tema_t( 'Reservar ahora' ) ); ?></a>

					<?php
					if ( '' !== $pe_wa_numero ) :
						$pe_wa_mensaje = trim( pe_tema_t( pe_ajuste( 'whatsapp_mensaje' ) ) . ' (' . pe_tema_t( 'Artículo:' ) . ' ' . get_the_title() . ')' );
						$pe_wa_url     = 'https://wa.me/' . $pe_wa_numero . '?text=' . rawurlencode( $pe_wa_mensaje );
						?>
						<a class="pe-articulo__boton pe-articulo__boton--secundario" href="<?php echo esc_url( $pe_wa_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( pe_tema_t( 'WhatsApp directo' ) ); ?></a>
					<?php endif; ?>
				</div>
			</aside>

			<a class="pe-articulo__volver" href="<?php echo esc_url( $pe_url_blog ); ?>">
				<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M13 8H3M7 4 3 8l4 4" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
				<?php echo esc_html( pe_tema_t( 'Volver al blog' ) ); ?>
			</a>

		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();