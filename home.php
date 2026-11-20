<?php
/**
 * Página de Blog (listado de entradas). Diseño nuevo de Marketing (Carlos): cuadrícula de 3 columnas.
 * WordPress la usa en la página elegida como "Página de entradas" en Ajustes > Lectura.
 */

get_header();

$pe_categoria_default = (int) get_option( 'default_category' );
$pe_pagina_blog       = (int) get_option( 'page_for_posts' );
?>

<main class="pe-blog2">

	<?php // El diseño no muestra título; se conserva oculto para Google y lectores de pantalla. ?>
	<h1 class="screen-reader-text"><?php echo esc_html( pe_tema_portada( 'titulo', pe_tema_t( 'Guías e inspiración para Sandos Hotels' ), $pe_pagina_blog ) ); ?></h1>

	<?php if ( have_posts() ) : ?>
		<div class="pe-blog2__lista">
			<?php while ( have_posts() ) : the_post(); ?>
				<?php
				// Primera categoría del artículo, sin mostrar la categoría por defecto ("Sin categoría").
				$pe_cat = '';
				foreach ( get_the_category() as $pe_categoria ) {
					if ( (int) $pe_categoria->term_id !== $pe_categoria_default ) {
						$pe_cat = $pe_categoria->name;
						break;
					}
				}
				?>
				<article <?php post_class( 'pe-post' ); ?>>

					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large', array( 'class' => 'pe-post__imagen', 'alt' => '', 'loading' => 'lazy' ) ); ?>
					<?php endif; ?>

					<?php if ( '' !== $pe_cat ) : ?>
						<p class="pe-post__categoria"><?php echo esc_html( $pe_cat ); ?></p>
					<?php endif; ?>

					<div class="pe-post__contenido">
						<p class="pe-post__fecha">
							<svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><rect x="1.5" y="2.5" width="13" height="12" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M1.5 6h13M5 1v3M11 1v3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
							<?php echo esc_html( get_the_date( pe_tema_t( 'j \d\e F \d\e Y' ) ) ); ?>
						</p>

						<h2 class="pe-post__titulo">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>

						<p class="pe-post__resumen"><?php echo esc_html( get_the_excerpt() ); ?></p>

						<a class="pe-post__boton" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
							<?php echo esc_html( pe_tema_t( 'Ver más' ) ); ?>
							<svg viewBox="0 0 23 16" width="23" height="16" aria-hidden="true"><path d="M1 8h20M14 1.5 21 8l-7 6.5" fill="none" stroke="currentColor" stroke-width="2"/></svg>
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
		<p class="pe-blog2__vacio"><?php echo esc_html( pe_tema_t( 'Muy pronto publicaremos nuestras primeras guías de viaje.' ) ); ?></p>
	<?php endif; ?>

</main>

<?php
get_footer();