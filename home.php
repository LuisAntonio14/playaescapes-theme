<?php
/**
 * Página de Blog (listado de entradas). Basada en el diseño "Blog" de Marketing.
 * WordPress la usa en la página elegida como "Página de entradas" en Ajustes > Lectura.
 */

get_header();

$pe_categoria_default = (int) get_option( 'default_category' );
?>

<main class="pe-blog">

	<?php $pe_pagina_blog = (int) get_option( 'page_for_posts' ); ?>
	<header class="pe-blog__encabezado">
		<p class="pe-blog__eyebrow"><?php echo esc_html( pe_tema_portada( 'etiqueta', pe_tema_t( 'Blog de viajes' ), $pe_pagina_blog ) ); ?></p>
		<h1 class="pe-blog__titulo"><?php echo esc_html( pe_tema_portada( 'titulo', pe_tema_t( 'Guías e inspiración para Sandos Hotels' ), $pe_pagina_blog ) ); ?></h1>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="pe-blog__lista">
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'pe-tarjeta' ); ?>>

					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'full', array( 'class' => 'pe-tarjeta__imagen', 'alt' => '' ) ); ?>
					<?php endif; ?>

					<div class="pe-tarjeta__contenido">
						<?php
						// Primera categoría del artículo, sin mostrar la categoría por defecto ("Sin categoría").
						foreach ( get_the_category() as $pe_categoria ) {
							if ( (int) $pe_categoria->term_id !== $pe_categoria_default ) {
								echo '<p class="pe-tarjeta__categoria">' . esc_html( $pe_categoria->name ) . '</p>';
								break;
							}
						}
						?>

						<h2 class="pe-tarjeta__titulo">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>

						<p class="pe-tarjeta__resumen"><?php echo esc_html( get_the_excerpt() ); ?></p>

						<p class="pe-tarjeta__fecha">
							<?php echo esc_html( get_the_date( pe_tema_t( 'j \d\e F \d\e Y' ) ) ); ?> · Playa Escapes
						</p>

						<a class="pe-tarjeta__boton" href="<?php the_permalink(); ?>">
							<?php echo esc_html( pe_tema_t( 'Ver más' ) ); ?>
							<svg viewBox="0 0 29 21" aria-hidden="true"><path d="M1 10.5h26M18 2l9 8.5L18 19" fill="none" stroke="currentColor" stroke-width="2"/></svg>
						</a>
					</div>

				</article>
			<?php endwhile; ?>
		</div>

		<?php
		the_posts_pagination( array(
			'prev_text' => esc_html( pe_tema_t( 'Anterior' ) ),
			'next_text' => esc_html( pe_tema_t( 'Siguiente' ) ),
		) );
		?>

	<?php else : ?>
		<p><?php echo esc_html( pe_tema_t( 'Muy pronto publicaremos nuestras primeras guías de viaje.' ) ); ?></p>
	<?php endif; ?>

</main>

<?php
get_footer();