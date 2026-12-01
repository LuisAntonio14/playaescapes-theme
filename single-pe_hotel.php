<?php
/**
 * Página de cada hotel (ficha de hotel). Diseño final de Figma de Marketing.
 * Si cambia, se ajusta esta plantilla y su bloque en style.css ("PÁGINA DE HOTEL").
 *
 * Qué se edita desde el administrador (Hoteles > el hotel):
 * - Cuadro "Página del hotel": portada, amenidades (título y texto), dos bloques, ubicación y galería.
 * - Cuadro "Datos del hotel": Ubicación y Tipo (etiquetas de la portada) y "Qué incluye" (amenidades).
 * - Ajustes > PlayaEscapes: teléfonos por país y correo de contacto (sección Ubicación).
 * Encabezados: H1 = nombre del hotel; H2 = amenidades y cada bloque; H2 ocultos para Ubicación y Galería.
 */

get_header();

while ( have_posts() ) :
	the_post();

	$pe_id    = get_the_ID();
	$pe_datos = function_exists( 'pe_hotel_pagina' ) ? pe_hotel_pagina( $pe_id ) : array();
	$pe_datos = wp_parse_args(
		$pe_datos,
		array(
			'portada'           => (int) get_post_thumbnail_id( $pe_id ),
			'titulo'            => '',
			'descripcion'       => '',
			'ubicacion'         => '',
			'tipos'             => array(),
			'amenidades_titulo' => '',
			'amenidades_texto'  => '',
			'amenidades'        => array(),
			'bloques'           => array(),
			'direccion'         => '',
			'cercanos'          => array(),
			'mapa'              => '',
			'galeria'           => array(),
		)
	);

	$pe_titulo      = '' !== $pe_datos['titulo'] ? $pe_datos['titulo'] : get_the_title();
	$pe_descripcion = '' !== $pe_datos['descripcion'] ? $pe_datos['descripcion'] : get_the_excerpt();
	$pe_nombre_es   = function_exists( 'pe_hotel_nombre_es' ) ? pe_hotel_nombre_es( $pe_id ) : get_the_title();
	$pe_portada     = $pe_datos['portada'] ? wp_get_attachment_image_url( $pe_datos['portada'], 'full' ) : '';

	// Solo los bloques que tienen algo que mostrar.
	$pe_bloques = array_filter( $pe_datos['bloques'], function ( $b ) {
		return $b['imagen'] || '' !== $b['titulo'] || '' !== $b['texto'];
	} );

	// Teléfonos y correo: los mismos de todo el sitio (Ajustes > PlayaEscapes).
	$pe_telefonos = function_exists( 'pe_telefonos_paises' ) ? pe_telefonos_paises() : array();
	$pe_correo    = function_exists( 'pe_ajuste' ) ? pe_ajuste( 'correo_contacto' ) : '';
	?>

	<main class="pe-fh">

		<section class="pe-fh__portada"<?php echo $pe_portada ? ' style="background-image:url(\'' . esc_url( $pe_portada ) . '\');"' : ''; ?>>
			<div class="pe-fh__portada-textos">
				<?php if ( '' !== $pe_datos['ubicacion'] || $pe_datos['tipos'] ) : ?>
					<ul class="pe-fh__etiquetas">
						<?php if ( '' !== $pe_datos['ubicacion'] ) : ?>
							<li>
								<svg class="pe-fh__pin" viewBox="0 0 12 16" aria-hidden="true" focusable="false"><path d="M6 0a6 6 0 0 0-6 6c0 4.5 6 10 6 10s6-5.5 6-10a6 6 0 0 0-6-6zm0 8.2A2.2 2.2 0 1 1 6 3.8a2.2 2.2 0 0 1 0 4.4z" fill="currentColor"/></svg>
								<?php echo esc_html( $pe_datos['ubicacion'] ); ?>
							</li>
						<?php endif; ?>
						<?php foreach ( $pe_datos['tipos'] as $pe_tipo ) : ?>
							<li><?php echo esc_html( $pe_tipo ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<h1 class="pe-fh__titulo"><?php echo pe_tema_formato( $pe_titulo ); // Ya escapado. ?></h1>

				<?php if ( '' !== trim( $pe_descripcion ) ) : ?>
					<div class="pe-fh__descripcion"><?php echo wpautop( pe_tema_formato( $pe_descripcion ) ); // Ya escapado. ?></div>
				<?php endif; ?>
			</div>

			<?php
			// Barra de reserva con este hotel ya elegido (se pega arriba al bajar, como en el Inicio).
			if ( function_exists( 'pe_widget_reserva' ) ) {
				pe_widget_reserva( $pe_nombre_es, get_the_title() );
			}
			?>
		</section>

		<?php if ( $pe_datos['amenidades'] ) : ?>
			<?php $pe_filas = (int) ceil( count( $pe_datos['amenidades'] ) / 4 ); ?>
			<section class="pe-fh__amenidades">
				<?php if ( '' !== $pe_datos['amenidades_titulo'] ) : ?>
					<h2 class="pe-fh__seccion-titulo"><?php echo pe_tema_formato( $pe_datos['amenidades_titulo'] ); // Ya escapado. ?></h2>
				<?php else : ?>
					<h2 class="screen-reader-text"><?php echo esc_html( pe_tema_t( 'Amenidades' ) ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $pe_datos['amenidades_texto'] ) : ?>
					<p class="pe-fh__seccion-texto"><?php echo pe_tema_formato( $pe_datos['amenidades_texto'] ); // Ya escapado. ?></p>
				<?php endif; ?>
				<ul class="pe-fh__lista" style="--pe-filas: <?php echo esc_attr( $pe_filas ); ?>;">
					<?php foreach ( $pe_datos['amenidades'] as $pe_amenidad ) : ?>
						<li>
							<?php echo pe_tema_amenidad_icono( $pe_amenidad ); // SVG del tema. ?>
							<span><?php echo esc_html( $pe_amenidad ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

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

		<?php if ( '' !== $pe_datos['direccion'] ) : ?>
			<section class="pe-fh__ubicacion">
				<h2 class="screen-reader-text"><?php echo esc_html( pe_tema_t( 'Ubicación' ) ); ?></h2>
				<div class="pe-fh__ubicacion-caja">
					<div class="pe-fh__datos">
						<address class="pe-fh__direccion"><?php echo nl2br( esc_html( $pe_datos['direccion'] ) ); ?></address>

						<?php if ( $pe_telefonos || '' !== $pe_correo ) : ?>
							<ul class="pe-fh__telefonos">
								<?php foreach ( $pe_telefonos as $pe_tel ) : ?>
									<li>
										<strong><?php echo esc_html( pe_tema_t( $pe_tel['pais'] ) ); ?>:</strong>
										<?php if ( '' !== $pe_tel['enlace'] ) : ?>
											<a href="<?php echo esc_url( $pe_tel['enlace'] ); ?>"><?php echo esc_html( $pe_tel['numero'] ); ?></a>
										<?php else : ?>
											<?php echo esc_html( $pe_tel['numero'] ); ?>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
								<?php if ( '' !== $pe_correo ) : ?>
									<li><a class="pe-fh__correo" href="<?php echo esc_url( 'mailto:' . $pe_correo ); ?>"><?php echo esc_html( $pe_correo ); ?></a></li>
								<?php endif; ?>
							</ul>
						<?php endif; ?>

						<?php if ( $pe_datos['cercanos'] ) : ?>
							<ul class="pe-fh__cercanos">
								<?php foreach ( $pe_datos['cercanos'] as $pe_lugar ) : ?>
									<li>
										<span><?php echo esc_html( $pe_lugar['lugar'] ); ?></span>
										<span class="pe-fh__distancia"><?php echo esc_html( $pe_lugar['distancia'] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>

					<?php if ( '' !== $pe_datos['mapa'] ) : ?>
						<div class="pe-fh__mapa">
							<iframe src="<?php echo esc_url( $pe_datos['mapa'] ); ?>" title="<?php echo esc_attr( pe_tema_t( 'Mapa de ubicación' ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( $pe_datos['galeria'] ) : ?>
			<?php $pe_varias = count( $pe_datos['galeria'] ) > 1; ?>
			<section class="pe-fh__galeria" id="pe-fh-galeria">
				<h2 class="screen-reader-text"><?php echo esc_html( pe_tema_t( 'Galería de fotos' ) ); ?></h2>
				<div class="pe-fh__pista">
					<?php foreach ( $pe_datos['galeria'] as $pe_n => $pe_foto ) : ?>
						<?php echo wp_get_attachment_image( $pe_foto, 'full', false, array( 'class' => 'pe-fh__foto', 'loading' => 'lazy', 'sizes' => '100vw' ) ); ?>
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