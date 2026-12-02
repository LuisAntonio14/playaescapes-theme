<?php
/**
 * Página de inicio. Diseño de Marketing en Figma (marco "Ofertas").
 *
 * Paso H1: portada (imagen, título, subtítulo y botón), sello "Agencia certificada"
 * y franja de sellos. Las demás secciones se agregan en los siguientes pasos.
 *
 * Qué se edita desde el administrador:
 * - Imagen: "Imagen destacada" de la página Inicio.
 * - Título, subtítulo y botón: cuadro "Textos de portada" de la página Inicio.
 *   En el título, el texto entre *asteriscos* sale en cursiva.
 * - "Agencia certificada": Ajustes > PlayaEscapes (texto y enlace).
 */

// Formato sencillo para textos del Inicio: **negritas** y *cursivas*. Escapa el resto.
if ( ! function_exists( 'pe_inicio_formato' ) ) {
	function pe_inicio_formato( $texto ) {
		$html = esc_html( $texto );
		$html = preg_replace( '/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html );
		return preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', $html );
	}
}

get_header();

$pe_inicio_id = get_queried_object_id();

// Con Polylang, usa la versión de la página en el idioma actual (Inicio o Home).
if ( function_exists( 'pll_get_post' ) && $pe_inicio_id ) {
	$pe_traducida = pll_get_post( $pe_inicio_id );
	if ( $pe_traducida ) {
		$pe_inicio_id = $pe_traducida;
	}
}

// Lee un texto de portada de esta página; si está vacío, usa el del diseño.
$pe_portada = function ( $campo, $defecto ) use ( $pe_inicio_id ) {
	return function_exists( 'pe_portada_texto' ) ? pe_portada_texto( $campo, $defecto, $pe_inicio_id ) : $defecto;
};

$pe_titulo      = $pe_portada( 'titulo', pe_tema_t( 'Tu vacación perfecta en *Sandos Hotels*' ) );
$pe_subtitulo   = $pe_portada( 'subtitulo', pe_tema_t( 'Centro de promociones exclusivo de la cadena Sandos, en México' ) );
$pe_boton_texto = $pe_portada( 'boton_texto', pe_tema_t( 'Reservar ahora' ) );
$pe_boton_url   = $pe_portada( 'boton_enlace', '' );
if ( '' === $pe_boton_url ) {
	// Sin enlace propio: abre la ventana "Solicita tu reservación".
	$pe_boton_url = function_exists( 'pe_url_formulario' ) ? pe_url_formulario() : home_url( '/' );
}

$pe_imagen = has_post_thumbnail( $pe_inicio_id ) ? get_the_post_thumbnail_url( $pe_inicio_id, 'full' ) : '';

$pe_cert_texto = ( function_exists( 'pe_ajuste' ) && '' !== pe_ajuste( 'certificado_texto' ) )
	? pe_tema_t( pe_ajuste( 'certificado_texto' ) )
	: pe_tema_t( 'Agencia certificada por' );
$pe_cert_url = function_exists( 'pe_ajuste' ) ? pe_ajuste( 'certificado_url' ) : '';

// El texto entre *asteriscos* se muestra en cursiva.
$pe_titulo_html = preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', esc_html( $pe_titulo ) );

$pe_img_dir = get_template_directory_uri() . '/assets/img/';
?>

<main class="pe-inicio">

	<section class="pe-hero"<?php echo '' !== $pe_imagen ? ' style="background-image:url(\'' . esc_url( $pe_imagen ) . '\');"' : ''; ?>>
		<div class="pe-hero__contenido">
			<h1 class="pe-hero__titulo"><?php echo $pe_titulo_html; // Ya escapado arriba. ?></h1>
			<?php if ( '' !== $pe_subtitulo ) : ?>
				<p class="pe-hero__subtitulo"><?php echo esc_html( $pe_subtitulo ); ?></p>
			<?php endif; ?>
		</div>

		<?php // Abre la ventana "Agencia certificada" (contenido editable en Ajustes > PlayaEscapes). ?>
		<button type="button" class="pe-hero__certificado" data-pe-certificado aria-haspopup="dialog">
			<span><?php echo esc_html( $pe_cert_texto ); ?></span>
			<img src="<?php echo esc_url( $pe_img_dir . 'logo-sandos-blanco.png' ); ?>" alt="Sandos Hotels &amp; Resorts" width="100" height="28">
		</button>

		<?php // Widget de reserva (diseño Figma, reunión del 23 de noviembre). ?>
		<?php if ( function_exists( 'pe_widget_reserva' ) ) { pe_widget_reserva(); } ?>
	</section>

	<section class="pe-sellos" aria-label="<?php echo esc_attr( pe_tema_t( 'Especialistas en Sandos Hotels & Resorts' ) ); ?>">
		<ul class="pe-sellos__lista">
			<?php
			$pe_sellos = array(
				'reloj.svg'        => pe_tema_t( 'Respuesta en 24 horas' ),
				'chat.svg'         => pe_tema_t( 'Contacto directo, sin intermediarios' ),
				'especialista.svg' => pe_tema_t( 'Especialistas en Sandos Hotels & Resorts' ),
			);
			foreach ( $pe_sellos as $pe_icono => $pe_texto ) :
				?>
				<li class="pe-sello">
					<span class="pe-sello__icono"><img src="<?php echo esc_url( $pe_img_dir . 'iconos/' . $pe_icono ); ?>" alt="" width="24" height="24"></span>
					<span class="pe-sello__texto"><?php echo esc_html( $pe_texto ); ?></span>
				</li>
			<?php endforeach; ?>
		</ul>
	</section>

	<?php
	// ===== Sobre nosotros =====
	// Si la página tiene contenido en el editor, se usa ese; si no, el texto del diseño.
	$pe_contenido = trim( (string) get_post_field( 'post_content', $pe_inicio_id ) );
	?>
	<section class="pe-nosotros">
		<p class="pe-seccion-etiqueta"><?php echo esc_html( pe_tema_t( 'Sobre nosotros' ) ); ?></p>
		<?php if ( '' !== $pe_contenido ) : ?>
			<div class="pe-nosotros__contenido"><?php echo apply_filters( 'the_content', $pe_contenido ); // Contenido del editor. ?></div>
		<?php else : ?>
			<h2 class="pe-seccion-titulo"><?php echo pe_inicio_formato( pe_tema_t( 'En Playa Escapes somos la única agencia especializada exclusivamente en **Sandos Hotels &** *Resorts en México.*' ) ); ?></h2>
			<p class="pe-nosotros__texto"><?php echo esc_html( pe_tema_t( 'Conocemos cada propiedad, habitación y detalle que importa, para que elijas con total confianza.' ) ); ?></p>
		<?php endif; ?>
	</section>

	<?php
	// ===== Ofertas (carrusel de Hot Escapes vigentes) =====
	$pe_hoy     = current_time( 'Y-m-d' );
	$pe_ofertas = new WP_Query( array(
		'post_type'      => 'hot_escape',
		'post_status'    => 'publish',
		'posts_per_page' => 10,
		'orderby'        => 'date',
		'order'          => 'DESC',
		'no_found_rows'  => true,
		// Misma regla de vigencia que el resto del sitio.
		'meta_query'     => array(
			'relation' => 'AND',
			array(
				'relation' => 'OR',
				array( 'key' => '_pe_vigencia_inicio', 'compare' => 'NOT EXISTS' ),
				array( 'key' => '_pe_vigencia_inicio', 'value' => '', 'compare' => '=' ),
				array( 'key' => '_pe_vigencia_inicio', 'value' => $pe_hoy, 'compare' => '<=', 'type' => 'DATE' ),
			),
			array(
				'relation' => 'OR',
				array( 'key' => '_pe_vigencia_fin', 'compare' => 'NOT EXISTS' ),
				array( 'key' => '_pe_vigencia_fin', 'value' => '', 'compare' => '=' ),
				array( 'key' => '_pe_vigencia_fin', 'value' => $pe_hoy, 'compare' => '>=', 'type' => 'DATE' ),
			),
		),
	) );

	if ( $pe_ofertas->have_posts() ) :
		$pe_varias = $pe_ofertas->post_count > 1;
		?>
		<section class="pe-ofertas" id="ofertas" aria-label="<?php echo esc_attr( pe_tema_t( 'Oferta limitada' ) ); ?>">
			<div class="pe-ofertas__pista">
				<?php
				while ( $pe_ofertas->have_posts() ) :
					$pe_ofertas->the_post();
					$pe_o_id        = get_the_ID();
					$pe_o_etiqueta  = get_post_meta( $pe_o_id, '_pe_oferta_etiqueta', true );
					$pe_o_insignia  = get_post_meta( $pe_o_id, '_pe_oferta_insignia', true );
					$pe_o_subtitulo = get_post_meta( $pe_o_id, '_pe_oferta_subtitulo', true );
					$pe_o_precio    = (string) get_post_meta( $pe_o_id, '_pe_precio_desde', true );
					$pe_o_anterior  = (string) get_post_meta( $pe_o_id, '_pe_precio_anterior', true );
					$pe_o_fin       = get_post_meta( $pe_o_id, '_pe_vigencia_fin', true );
					$pe_o_hotel     = get_post_meta( $pe_o_id, '_pe_hotel', true );
					$pe_o_imagen    = has_post_thumbnail() ? get_the_post_thumbnail_url( $pe_o_id, 'full' ) : '';
					$pe_o_titulo    = get_the_title();

					// "Me interesa la oferta" abre la ventana de reserva con el hotel y la promoción.
					$pe_o_args = array( 'pe_reserva_promo' => wp_strip_all_tags( str_replace( '*', '', $pe_o_titulo ) ) );
					if ( '' !== $pe_o_hotel ) {
						$pe_o_args['pe_reserva_hotel'] = $pe_o_hotel;
					}
					$pe_o_url = function_exists( 'pe_url_formulario' )
						? add_query_arg( array_map( 'rawurlencode', $pe_o_args ), pe_url_formulario() )
						: home_url( '/' );
					?>
					<article class="pe-oferta"<?php echo '' !== $pe_o_imagen ? ' style="background-image:url(\'' . esc_url( $pe_o_imagen ) . '\');"' : ''; ?>>
						<div class="pe-oferta__contenido">
							<div class="pe-oferta__cabecera">
								<p class="pe-oferta__etiqueta"><?php echo esc_html( '' !== $pe_o_etiqueta ? $pe_o_etiqueta : pe_tema_t( 'Oferta limitada' ) ); ?></p>
								<?php if ( '' !== $pe_o_insignia ) : ?>
									<span class="pe-oferta__insignia"><?php echo esc_html( $pe_o_insignia ); ?></span>
								<?php endif; ?>
							</div>

							<h3 class="pe-oferta__titulo"><?php echo pe_inicio_formato( $pe_o_titulo ); ?></h3>

							<?php if ( '' !== $pe_o_subtitulo ) : ?>
								<p class="pe-oferta__subtitulo"><?php echo esc_html( $pe_o_subtitulo ); ?></p>
							<?php endif; ?>

							<?php if ( '' !== $pe_o_precio ) : ?>
								<div class="pe-oferta__precio">
									<div>
										<p class="pe-oferta__rotulo"><?php echo esc_html( pe_tema_t( 'Precio especial' ) ); ?></p>
										<?php if ( '' !== $pe_o_anterior && (int) $pe_o_anterior > (int) $pe_o_precio ) : ?>
											<p class="pe-oferta__antes"><s><?php echo esc_html( '$' . number_format_i18n( (int) $pe_o_anterior ) . ' MXN' ); ?></s></p>
										<?php endif; ?>
										<p class="pe-oferta__monto"><?php echo esc_html( '$' . number_format_i18n( (int) $pe_o_precio ) ); ?> <span><?php echo esc_html( pe_tema_t( 'MXN por persona / noche' ) ); ?></span></p>
									</div>
									<?php if ( '' !== $pe_o_anterior && (int) $pe_o_anterior > (int) $pe_o_precio ) : ?>
										<p class="pe-oferta__ahorro"><?php echo esc_html( sprintf( pe_tema_t( 'Ahorras %s MXN' ), '$' . number_format_i18n( (int) $pe_o_anterior - (int) $pe_o_precio ) ) ); ?></p>
									<?php endif; ?>
								</div>
							<?php endif; ?>

							<a class="pe-oferta__boton" href="<?php echo esc_url( $pe_o_url ); ?>"><?php echo esc_html( pe_tema_t( 'Me interesa la oferta' ) ); ?></a>

							<?php if ( '' !== $pe_o_fin ) : ?>
								<p class="pe-oferta__vigencia"><?php echo esc_html( pe_tema_t( 'Válido hasta' ) ); ?> <strong><?php echo esc_html( date_i18n( pe_tema_t( 'j \d\e F \d\e Y' ), strtotime( $pe_o_fin ) ) ); ?></strong></p>
							<?php endif; ?>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>

			<?php if ( $pe_varias ) : ?>
				<button type="button" class="pe-ofertas__flecha pe-ofertas__flecha--anterior" data-pe-paso="-1" aria-label="<?php echo esc_attr( pe_tema_t( 'Anterior' ) ); ?>">&lsaquo;</button>
				<button type="button" class="pe-ofertas__flecha pe-ofertas__flecha--siguiente" data-pe-paso="1" aria-label="<?php echo esc_attr( pe_tema_t( 'Siguiente' ) ); ?>">&rsaquo;</button>
				<script>
				(function () {
					var seccion = document.getElementById('ofertas');
					var pista = seccion.querySelector('.pe-ofertas__pista');
					seccion.querySelectorAll('[data-pe-paso]').forEach(function (boton) {
						boton.addEventListener('click', function () {
							var paso = +boton.getAttribute('data-pe-paso');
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

	<?php
	// ===== Nuestros hoteles =====
	// Toma los Hoteles publicados en el idioma actual, en orden alfabético.
	$pe_hoteles = new WP_Query( array(
		'post_type'      => 'pe_hotel',
		'post_status'    => 'publish',
		'posts_per_page' => 12,
		'orderby'        => 'title',
		'order'          => 'ASC',
		'no_found_rows'  => true,
	) );

	if ( $pe_hoteles->have_posts() ) :
		?>
		<section class="pe-hoteles" id="hoteles">
			<p class="pe-seccion-etiqueta"><?php echo esc_html( pe_tema_t( 'Nuestros hoteles' ) ); ?></p>
			<h2 class="pe-seccion-titulo"><?php echo pe_inicio_formato( pe_tema_t( '*Cuatro resorts.* Un solo especialista.' ) ); ?></h2>

			<div class="pe-hoteles__lista">
				<?php
				while ( $pe_hoteles->have_posts() ) :
					$pe_hoteles->the_post();
					$pe_h_id        = get_the_ID();
					$pe_h_ubicacion = get_post_meta( $pe_h_id, '_pe_hotel_ubicacion', true );
					$pe_h_tipos     = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $pe_h_id, '_pe_hotel_tipo', true ) ) ) );
					$pe_h_incluye   = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) get_post_meta( $pe_h_id, '_pe_hotel_incluye', true ) ) ) );
					$pe_h_precio    = get_post_meta( $pe_h_id, '_pe_hotel_precio_desde', true );
					?>
					<article class="pe-hotel">
						<a class="pe-hotel__imagen" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
							<?php endif; ?>
						</a>

						<div class="pe-hotel__info">
							<?php if ( '' !== $pe_h_ubicacion || $pe_h_tipos ) : ?>
								<ul class="pe-hotel__etiquetas">
									<?php if ( '' !== $pe_h_ubicacion ) : ?>
										<li class="pe-hotel__etiqueta">
											<svg viewBox="0 0 24 24" width="13" height="13" aria-hidden="true"><path fill="currentColor" d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></svg>
											<?php echo esc_html( $pe_h_ubicacion ); ?>
										</li>
									<?php endif; ?>
									<?php foreach ( $pe_h_tipos as $pe_h_tipo ) : ?>
										<li class="pe-hotel__etiqueta"><?php echo esc_html( $pe_h_tipo ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<h3 class="pe-hotel__nombre"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

							<?php if ( has_excerpt() ) : ?>
								<p class="pe-hotel__resumen"><?php echo esc_html( get_the_excerpt() ); ?></p>
							<?php endif; ?>

							<?php if ( $pe_h_incluye ) : ?>
								<ul class="pe-hotel__incluye">
									<?php foreach ( array_slice( $pe_h_incluye, 0, 3 ) as $pe_h_item ) : ?>
										<li><?php echo esc_html( $pe_h_item ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>

							<div class="pe-hotel__pie">
								<?php if ( '' !== (string) $pe_h_precio ) : ?>
									<p class="pe-hotel__precio"><?php echo esc_html( pe_tema_t( 'Desde' ) ); ?> <strong><?php echo esc_html( '$' . number_format_i18n( (int) $pe_h_precio ) ); ?></strong></p>
								<?php endif; ?>
								<a class="pe-hotel__boton" href="<?php the_permalink(); ?>"><?php echo esc_html( pe_tema_t( 'Conocer más' ) ); ?></a>
							</div>
						</div>
					</article>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
	<?php endif; ?>

	<?php // ===== Cómo funciona (3 pasos). El diseño repite el título de Nuestros hoteles (POR CONFIRMAR con Neri). ===== ?>
	<section class="pe-pasos">
		<p class="pe-seccion-etiqueta"><?php echo esc_html( pe_tema_t( 'Nuestros hoteles' ) ); ?></p>
		<h2 class="pe-seccion-titulo"><?php echo pe_inicio_formato( pe_tema_t( '*Cuatro resorts.* Un solo especialista.' ) ); ?></h2>
		<ol class="pe-pasos__lista">
			<?php
			$pe_pasos = array(
				array( pe_tema_t( 'Solicita tu reservación' ), pe_tema_t( 'Llena el formulario con tus fechas y preferencias. Sin compromisos ni costos extra.' ) ),
				array( pe_tema_t( 'Te contactamos en 24h' ), pe_tema_t( 'Un especialista en Sandos Hotels te envía opciones personalizadas con disponibilidad real.' ) ),
				array( pe_tema_t( 'Confirma y disfruta' ), pe_tema_t( 'Reserva con seguridad. Nos encargamos de todo el proceso.' ) ),
			);
			foreach ( $pe_pasos as $pe_n => $pe_paso ) :
				?>
				<li class="pe-paso">
					<span class="pe-paso__numero" aria-hidden="true"><?php echo esc_html( $pe_n + 1 ); ?></span>
					<h3 class="pe-paso__titulo"><?php echo esc_html( $pe_paso[0] ); ?></h3>
					<p class="pe-paso__texto"><?php echo esc_html( $pe_paso[1] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</section>

	<?php
	// ===== Testimonios (Reseñas del administrador, en el idioma actual) =====
	$pe_resenas = function_exists( 'pe_resenas_inicio' ) ? pe_resenas_inicio() : array();
	if ( $pe_resenas ) :
		// Foto de fondo opcional: assets/img/fondo-testimonios.jpg (si no existe, queda el azul).
		$pe_r_archivo = get_template_directory() . '/assets/img/fondo-testimonios.jpg';
		// El número de versión cambia cada vez que se sube la imagen, para que no se quede la copia vieja en caché.
		$pe_r_fondo = file_exists( $pe_r_archivo ) ? $pe_img_dir . 'fondo-testimonios.jpg?v=' . filemtime( $pe_r_archivo ) : '';
		$pe_r_estrella = '<svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6-4.9-4.6 6.6-.8z"/></svg>';
		?>
		<section class="pe-resenas" id="testimonios"<?php echo '' !== $pe_r_fondo ? ' style="--pe-resenas-fondo:url(\'' . esc_url( $pe_r_fondo ) . '\');"' : ''; ?>>
			<p class="pe-seccion-etiqueta"><?php echo esc_html( pe_tema_t( 'Testimonios' ) ); ?></p>
			<h2 class="pe-seccion-titulo"><?php echo pe_inicio_formato( pe_tema_t( 'Lo que dicen quienes *ya viajaron*' ) ); ?></h2>

			<div class="pe-resenas__carrusel">
				<ul class="pe-resenas__pista">
					<?php foreach ( $pe_resenas as $pe_r ) : ?>
						<li class="pe-resena">
							<div>
								<p class="pe-resena__estrellas">
									<?php for ( $pe_e = 1; $pe_e <= 5; $pe_e++ ) : ?>
										<span class="<?php echo $pe_e <= $pe_r['estrellas'] ? 'pe-resena__estrella' : 'pe-resena__estrella pe-resena__estrella--vacia'; ?>"><?php echo $pe_r_estrella; // SVG fijo. ?></span>
									<?php endfor; ?>
									<span class="screen-reader-text"><?php echo esc_html( $pe_r['estrellas'] . ' ' . pe_tema_t( 'de 5 estrellas' ) ); ?></span>
								</p>
								<blockquote class="pe-resena__texto"><p>&ldquo;<?php echo esc_html( $pe_r['texto'] ); ?>&rdquo;</p></blockquote>
							</div>
							<p class="pe-resena__autor">
								<strong><?php echo esc_html( $pe_r['nombre'] ); ?></strong>
								<?php if ( '' !== $pe_r['detalle'] ) : ?>
									<span><?php echo esc_html( $pe_r['detalle'] ); ?></span>
								<?php endif; ?>
							</p>
						</li>
					<?php endforeach; ?>
				</ul>

				<?php if ( count( $pe_resenas ) > 1 ) : ?>
					<button type="button" class="pe-resenas__flecha pe-resenas__flecha--anterior" data-pe-r-paso="-1" aria-label="<?php echo esc_attr( pe_tema_t( 'Reseñas anteriores' ) ); ?>" hidden>&lsaquo;</button>
					<button type="button" class="pe-resenas__flecha pe-resenas__flecha--siguiente" data-pe-r-paso="1" aria-label="<?php echo esc_attr( pe_tema_t( 'Siguientes reseñas' ) ); ?>" hidden>&rsaquo;</button>
					<script>
					(function () {
						var seccion = document.getElementById('testimonios');
						var pista = seccion.querySelector('.pe-resenas__pista');
						var flechas = seccion.querySelectorAll('[data-pe-r-paso]');
						// Las flechas solo aparecen si hay más reseñas de las que caben.
						function revisar() {
							var sobran = pista.scrollWidth > pista.clientWidth + 5;
							flechas.forEach(function (f) { f.hidden = !sobran; });
						}
						flechas.forEach(function (boton) {
							boton.addEventListener('click', function () {
								var paso = +boton.getAttribute('data-pe-r-paso');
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
						revisar();
						window.addEventListener('resize', revisar);
					})();
					</script>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// ===== Contacto =====
	// Teléfonos, WhatsApp y correo vienen de Ajustes > PlayaEscapes.
	$pe_c_telefonos = function_exists( 'pe_telefonos_paises' ) ? pe_telefonos_paises() : array();
	$pe_c_whatsapp  = function_exists( 'pe_ajuste' ) ? pe_ajuste( 'whatsapp_numero' ) : '';
	$pe_c_correo    = function_exists( 'pe_ajuste' ) ? pe_ajuste( 'correo_contacto' ) : '';
	$pe_c_wa_url    = '';
	if ( '' !== $pe_c_whatsapp ) {
		$pe_c_mensaje = pe_tema_t( pe_ajuste( 'whatsapp_mensaje' ) );
		$pe_c_wa_url  = 'https://wa.me/' . $pe_c_whatsapp . ( '' !== $pe_c_mensaje ? '?text=' . rawurlencode( $pe_c_mensaje ) : '' );
	}
	?>
	<section class="pe-contacto-inicio" id="contacto">
		<p class="pe-seccion-etiqueta"><?php echo esc_html( pe_tema_t( 'Contacto' ) ); ?></p>
		<h2 class="pe-seccion-titulo"><?php echo pe_inicio_formato( pe_tema_t( 'Hablemos de tu *próxima escapada*' ) ); ?></h2>
		<p class="pe-contacto-inicio__texto"><?php echo esc_html( pe_tema_t( 'Un especialista en Sandos Hotels te responde por el canal que prefieras. Atención personalizada, sin intermediarios.' ) ); ?></p>

		<?php if ( $pe_c_telefonos ) : ?>
			<ul class="pe-contacto-inicio__telefonos">
				<?php foreach ( $pe_c_telefonos as $pe_c_tel ) : ?>
					<li>
						<span class="pe-contacto-inicio__pais"><?php echo esc_html( pe_tema_t( $pe_c_tel['pais'] ) ); ?></span>
						<?php if ( '' !== $pe_c_tel['enlace'] ) : ?>
							<a href="<?php echo esc_url( $pe_c_tel['enlace'] ); ?>"><?php echo esc_html( $pe_c_tel['numero'] ); ?></a>
						<?php else : ?>
							<span><?php echo esc_html( $pe_c_tel['numero'] ); ?></span>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( '' !== $pe_c_wa_url || '' !== $pe_c_correo ) : ?>
			<div class="pe-contacto-inicio__botones">
				<?php if ( '' !== $pe_c_wa_url ) : ?>
					<a class="pe-contacto-inicio__boton pe-contacto-inicio__boton--lleno" href="<?php echo esc_url( $pe_c_wa_url ); ?>" target="_blank" rel="noopener">
						<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M4 4h16v12H9l-5 4z"/><path stroke="currentColor" stroke-width="1.6" stroke-linecap="round" d="M8 9h8M8 12.5h5"/></svg>
						<?php echo esc_html( pe_tema_t( 'Chatea con un especialista' ) ); ?>
					</a>
				<?php endif; ?>
				<?php if ( '' !== $pe_c_correo ) : ?>
					<a class="pe-contacto-inicio__boton" href="<?php echo esc_url( 'mailto:' . $pe_c_correo ); ?>">
						<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="m3 6 9 7 9-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
						<?php echo esc_html( $pe_c_correo ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</section>

</main>

<?php
get_footer();