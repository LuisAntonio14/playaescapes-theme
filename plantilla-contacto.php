<?php
/**
 * Template Name: Contacto
 *
 * Plantilla de la página de Contacto (diseño de Marketing).
 * - Portada: imagen destacada de la página.
 * - Columna izquierda: texto del editor de la página y datos de Ajustes > PlayaEscapes.
 * - Columna derecha: formulario [pe_contacto] del plugin PlayaEscapes Core.
 */

get_header();

$pe_dato = function ( $clave ) {
	return function_exists( 'pe_ajuste' ) ? pe_ajuste( $clave ) : '';
};

$pe_correo     = $pe_dato( 'correo_contacto' );
$pe_direccion  = $pe_dato( 'direccion' );
$pe_facebook   = $pe_dato( 'facebook' );
$pe_instagram  = $pe_dato( 'instagram' );
$pe_tel_texto  = function_exists( 'pe_telefono_texto' ) ? pe_telefono_texto() : '';
$pe_tel_enlace = function_exists( 'pe_telefono_enlace' ) ? pe_telefono_enlace() : '';
$pe_paises     = function_exists( 'pe_telefonos_paises' ) ? pe_telefonos_paises() : array();
?>

<main class="pe-contacto">
	<?php while ( have_posts() ) : the_post(); ?>

		<section class="pe-portada"<?php if ( has_post_thumbnail() ) : ?> style="background-image: url('<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>');"<?php endif; ?>>
			<div class="pe-portada__textos">
				<h1 class="pe-portada__titulo"><?php echo esc_html( pe_tema_portada( 'titulo', pe_tema_t( 'Estamos aquí para ti' ), get_the_ID() ) ); ?></h1>
				<p class="pe-portada__subtitulo"><?php echo esc_html( pe_tema_portada( 'subtitulo', pe_tema_t( 'Tu próxima experiencia comienza con nosotros.' ), get_the_ID() ) ); ?></p>
			</div>
		</section>

		<div class="pe-contacto__contenido">

			<section class="pe-contacto__info">
				<h2 class="pe-contacto__titulo"><?php echo esc_html( pe_tema_t( '¿Cómo podemos ayudarte?' ) ); ?></h2>
				<div class="pe-contacto__intro"><?php the_content(); ?></div>

				<?php if ( $pe_correo ) : ?>
					<div class="pe-dato">
						<p class="pe-dato__etiqueta"><?php echo esc_html( pe_tema_t( 'Correo' ) ); ?></p>
						<p class="pe-dato__valor"><a href="mailto:<?php echo esc_attr( $pe_correo ); ?>"><?php echo esc_html( $pe_correo ); ?></a></p>
					</div>
				<?php endif; ?>

				<?php if ( $pe_paises || $pe_tel_texto ) : ?>
					<div class="pe-dato">
						<p class="pe-dato__etiqueta"><?php echo esc_html( pe_tema_t( 'Teléfono' ) ); ?></p>

						<?php if ( $pe_paises ) : ?>
							<?php // Diseño: cuadrícula de 2 columnas, país en negritas y número debajo. ?>
							<ul class="pe-dato__paises">
								<?php foreach ( $pe_paises as $pe_pais ) : ?>
									<li>
										<strong><?php echo esc_html( pe_tema_t( $pe_pais['pais'] ) ); ?>:</strong>
										<?php if ( $pe_pais['enlace'] ) : ?>
											<a href="<?php echo esc_url( $pe_pais['enlace'] ); ?>"><?php echo esc_html( $pe_pais['numero'] ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $pe_pais['numero'] ); ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php elseif ( $pe_tel_enlace ) : ?>
							<?php // Respaldo: si no hay teléfonos por país, se muestra el teléfono principal. ?>
							<p class="pe-dato__valor"><a href="<?php echo esc_url( $pe_tel_enlace ); ?>"><?php echo esc_html( $pe_tel_texto ); ?></a></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $pe_direccion ) : ?>
					<div class="pe-dato">
						<p class="pe-dato__etiqueta"><?php echo esc_html( pe_tema_t( 'Ubicación' ) ); ?></p>
						<p class="pe-dato__valor"><?php echo nl2br( esc_html( $pe_direccion ) ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( $pe_facebook || $pe_instagram ) : ?>
					<div class="pe-redes">
						<?php if ( $pe_facebook ) : ?>
							<a href="<?php echo esc_url( $pe_facebook ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( pe_tema_t( 'Facebook de Playa Escapes' ) ); ?>">
								<?php echo pe_tema_icono( 'facebook' ); ?>
							</a>
						<?php endif; ?>
						<?php if ( $pe_instagram ) : ?>
							<a href="<?php echo esc_url( $pe_instagram ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( pe_tema_t( 'Instagram de Playa Escapes' ) ); ?>">
								<?php echo pe_tema_icono( 'instagram' ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</section>

			<section class="pe-contacto__formulario">
				<h2 class="pe-contacto__titulo pe-contacto__titulo--form"><?php echo esc_html( pe_tema_t( 'Ponte en contacto con nosotros' ) ); ?></h2>
				<?php echo do_shortcode( '[pe_contacto]' ); ?>
			</section>

		</div>

	<?php endwhile; ?>
</main>

<?php
get_footer();