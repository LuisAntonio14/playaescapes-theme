<?php
/**
 * Artículo del blog. Estructura tomada del demo de Vercel (referencia indicada en la reunión),
 * con los colores y tipografías de la plantilla de Marketing.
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

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="pe-articulo__portada">
				<?php the_post_thumbnail( 'full', array( 'class' => 'pe-articulo__imagen', 'alt' => '' ) ); ?>
			</div>
		<?php endif; ?>

		<article <?php post_class( 'pe-articulo__cuerpo' ); ?>>

			<header class="pe-pagina__encabezado">
				<?php
				// Categorías del artículo, sin mostrar "Sin categoría".
				$pe_categorias = array();
				foreach ( get_the_category() as $pe_categoria ) {
					if ( (int) $pe_categoria->term_id !== $pe_categoria_default ) {
						$pe_categorias[] = $pe_categoria->name;
					}
				}
				?>
				<?php if ( $pe_categorias ) : ?>
					<ul class="pe-articulo__categorias">
						<?php foreach ( $pe_categorias as $pe_nombre ) : ?>
							<li><?php echo esc_html( $pe_nombre ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<h1 class="pe-pagina__titulo"><?php the_title(); ?></h1>
				<p class="pe-articulo__fecha"><?php echo esc_html( get_the_date( 'j \d\e F \d\e Y' ) ); ?> · Playa Escapes</p>

				<?php if ( has_excerpt() ) : ?>
					<p class="pe-articulo__entrada"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</header>

			<div class="pe-pagina__contenido">
				<?php the_content(); ?>
			</div>

			<?php // Recuadro de conversión, como en el demo. Textos POR CONFIRMAR con Marketing y Dani. ?>
			<aside class="pe-articulo__cta">
				<p class="pe-articulo__cta-previo">¿Te interesa este hotel?</p>
				<h2 class="pe-articulo__cta-titulo">Reserva con un especialista Sandos</h2>
				<p class="pe-articulo__cta-texto">Sin costo adicional. Respuesta en 24 horas.</p>

				<div class="pe-articulo__cta-botones">
					<a class="pe-boton" href="<?php echo esc_url( $pe_url_reservar ); ?>">Reservar ahora</a>

					<?php
					if ( '' !== $pe_wa_numero ) :
						$pe_wa_mensaje = trim( pe_ajuste( 'whatsapp_mensaje' ) . ' (Artículo: ' . get_the_title() . ')' );
						$pe_wa_url     = 'https://wa.me/' . $pe_wa_numero . '?text=' . rawurlencode( $pe_wa_mensaje );
						?>
						<a class="pe-boton pe-boton--whatsapp" href="<?php echo esc_url( $pe_wa_url ); ?>" target="_blank" rel="noopener">WhatsApp directo</a>
					<?php endif; ?>
				</div>
			</aside>

			<a class="pe-articulo__volver" href="<?php echo esc_url( $pe_url_blog ); ?>">&larr; Volver al blog</a>

		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();