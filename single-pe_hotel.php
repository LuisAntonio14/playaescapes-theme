<?php
/**
 * Página de cada hotel. Diseño de Figma de Marketing, PENDIENTE DE APROBACIÓN FINAL:
 * si cambia, se ajusta esta plantilla y su bloque en style.css ("PÁGINA DE HOTEL").
 *
 * Qué se edita desde el administrador (Hoteles > el hotel):
 * - Cuadro "Página del hotel": título (*cursiva*), descripción (**negritas**), dos bloques y galería.
 * - Cuadro "Datos del hotel" > "Qué incluye": las amenidades (un punto por línea).
 * Encabezados: H1 = título de la página; H2 = cada bloque; H2 ocultos para Amenidades y Galería.
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pe_id    = get_the_ID();
	$pe_datos = function_exists( 'pe_hotel_pagina' )
		? pe_hotel_pagina( $pe_id )
		: array( 'titulo' => '', 'descripcion' => '', 'amenidades' => array(), 'bloques' => array(), 'galeria' => array() );

	$pe_titulo      = '' !== $pe_datos['titulo'] ? $pe_datos['titulo'] : get_the_title();
	$pe_descripcion = '' !== $pe_datos['descripcion'] ? $pe_datos['descripcion'] : get_the_excerpt();
	$pe_nombre_es   = function_exists( 'pe_hotel_nombre_es' ) ? pe_hotel_nombre_es( $pe_id ) : get_the_title();

	// Solo los bloques que tienen algo que mostrar.
	$pe_bloques = array_filter( $pe_datos['bloques'], function ( $b ) {
		return $b['imagen'] || '' !== $b['titulo'] || '' !== $b['texto'];
	} );

	// Barra de reserva con este hotel ya elegido (fija arriba al bajar).
	if ( function_exists( 'pe_widget_reserva' ) ) {
		pe_widget_reserva( $pe_nombre_es, get_the_title() );
	}
	?>

	<main class="pe-fh">

		<section class="pe-fh__intro">
			<div class="pe-fh__presentacion">
				<h1 class="pe-fh__titulo"><?php echo pe_tema_formato( $pe_titulo ); // Ya escapado. ?></h1>
				<?php if ( '' !== trim( $pe_descripcion ) ) : ?>
					<div class="pe-fh__descripcion"><?php echo wpautop( pe_tema_formato( $pe_descripcion ) ); // Ya escapado. ?></div>
				<?php endif; ?>
			</div>

			<?php if ( $pe_datos['amenidades'] ) : ?>
				<div class="pe-fh__amenidades">
					<h2 class="screen-reader-text"><?php echo esc_html( pe_tema_t( 'Amenidades' ) ); ?></h2>
					<ul class="pe-fh__lista">
						<?php foreach ( $pe_datos['amenidades'] as $pe_amenidad ) : ?>
							<li>
								<?php echo pe_tema_amenidad_icono( $pe_amenidad ); // SVG del tema. ?>
								<span><?php echo esc_html( $pe_amenidad ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</section>

		<?php if ( $pe_bloques ) : ?>
			<section class="pe-fh__bloques">
				<?php foreach ( $pe_bloques as $pe_bloque ) : ?>
					<article class="pe-fh__bloque">
						<?php if ( $pe_bloque['imagen'] ) : ?>
							<?php echo wp_get_attachment_image( $pe_bloque['imagen'], 'large', false, array( 'class' => 'pe-fh__bloque-imagen', 'loading' => 'lazy' ) ); ?>
						<?php endif; ?>
						<?php if ( '' !== $pe_bloque['titulo'] ) : ?>
							<h2 class="pe-fh__bloque-titulo"><?php echo pe_tema_formato( $pe_bloque['titulo'] ); // Ya escapado. ?></h2>
						<?php endif; ?>
						<?php if ( '' !== $pe_bloque['texto'] ) : ?>
							<div class="pe-fh__bloque-texto"><?php echo wpautop( pe_tema_formato( $pe_bloque['texto'] ) ); // Ya escapado. ?></div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</section>
		<?php endif; ?>

		<?php if ( $pe_datos['galeria'] ) : ?>
			<?php $pe_varias = count( $pe_datos['galeria'] ) > 1; ?>
			<section class="pe-fh__galeria" id="pe-fh-galeria">
				<h2 class="screen-reader-text"><?php echo esc_html( pe_tema_t( 'Galería de fotos' ) ); ?></h2>
				<div class="pe-fh__pista">
					<?php foreach ( $pe_datos['galeria'] as $pe_n => $pe_foto ) : ?>
						<?php echo wp_get_attachment_image( $pe_foto, 'full', false, array( 'class' => 'pe-fh__foto', 'loading' => $pe_n ? 'lazy' : 'eager', 'sizes' => '100vw' ) ); ?>
					<?php endforeach; ?>
				</div>
				<?php if ( $pe_varias ) : ?>
					<button type="button" class="pe-fh__flecha pe-fh__flecha--anterior" data-pe-fh-paso="-1" aria-label="<?php echo esc_attr( pe_tema_t( 'Anterior' ) ); ?>">&lsaquo;</button>
					<button type="button" class="pe-fh__flecha pe-fh__flecha--siguiente" data-pe-fh-paso="1" aria-label="<?php echo esc_attr( pe_tema_t( 'Siguiente' ) ); ?>">&rsaquo;</button>
					<script>
					(function () {
						var galeria = document.getElementById('pe-fh-galeria');
						var pista = galeria.querySelector('.pe-fh__pista');
						galeria.querySelectorAll('[data-pe-fh-paso]').forEach(function (boton) {
							boton.addEventListener('click', function () {
								var paso = +boton.getAttribute('data-pe-fh-paso');
								var maximo = pista.scrollWidth - pista.clientWidth;
								if (paso > 0 && pista.scrollLeft >= maximo - 5) {
									pista.scrollTo({ left: 0, behavior: 'smooth' });
								} else if (paso < 0 && pista.scrollLeft <= 5) {
									pista.scrollTo({ left: maximo, behavior: 'smooth' });
								} else {
									pista.scrollBy({ left: paso * pista.clientWidth, behavior: 'smooth' });
								}
							});
						});
					})();
					</script>
				<?php endif; ?>
			</section>
		<?php endif; ?>

	</main>

	<?php
endwhile;

get_footer();
