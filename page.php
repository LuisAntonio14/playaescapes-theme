<?php
/**
 * Plantilla general de páginas (Gracias, Aviso de privacidad, Términos, formulario, etc.).
 * Las páginas con plantilla propia (Contacto) o la página de entradas (Blog) no la usan.
 */

get_header();
?>

<main class="pe-pagina">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		$pe_etiqueta  = pe_tema_portada( 'etiqueta', '', get_the_ID() );
		$pe_titulo    = pe_tema_portada( 'titulo', get_the_title(), get_the_ID() );
		$pe_subtitulo = pe_tema_portada( 'subtitulo', '', get_the_ID() );
		?>
		<article <?php post_class(); ?>>
			<header class="pe-pagina__encabezado">
				<?php if ( $pe_etiqueta ) : ?>
					<p class="pe-blog__eyebrow"><?php echo esc_html( $pe_etiqueta ); ?></p>
				<?php endif; ?>
				<h1 class="pe-pagina__titulo"><?php echo esc_html( $pe_titulo ); ?></h1>
				<?php if ( $pe_subtitulo ) : ?>
					<p class="pe-pagina__subtitulo"><?php echo esc_html( $pe_subtitulo ); ?></p>
				<?php endif; ?>
			</header>

			<div class="pe-pagina__contenido">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php
get_footer();