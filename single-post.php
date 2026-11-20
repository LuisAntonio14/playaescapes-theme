<?php
/**
 * Artículo del blog. Diseño nuevo de Marketing (Carlos): portada a todo lo ancho,
 * índice fijo a la izquierda (se genera solo con los subtítulos H2) y texto a la derecha.
 * Solo aplica a las entradas (Posts); promociones y hoteles no lo usan.
 */

get_header();

$pe_categoria_default = (int) get_option( 'default_category' );
$pe_url_reservar      = function_exists( 'pe_url_formulario' ) ? pe_url_formulario() : home_url( '/' );
$pe_wa_numero         = function_exists( 'pe_ajuste' ) ? pe_ajuste( 'whatsapp_numero' ) : '';
?>

<main class="pe-art">
	<?php while ( have_posts() ) : the_post(); ?>
		<?php
		// Categorías del artículo, sin mostrar "Sin categoría".
		$pe_categorias = array();
		foreach ( get_the_category() as $pe_categoria ) {
			if ( (int) $pe_categoria->term_id !== $pe_categoria_default ) {
				$pe_categorias[] = $pe_categoria->name;
			}
		}

		// Título: la parte hasta los dos puntos va en negritas (ejemplo: "La Catrina:" historia...).
		$pe_titulo      = get_the_title();
		$pe_titulo_html = esc_html( $pe_titulo );
		$pe_dos_puntos  = strpos( $pe_titulo, ':' );
		if ( false !== $pe_dos_puntos ) {
			$pe_titulo_html = '<strong>' . esc_html( substr( $pe_titulo, 0, $pe_dos_puntos + 1 ) ) . '</strong>' . esc_html( substr( $pe_titulo, $pe_dos_puntos + 1 ) );
		}

		// Contenido: a cada subtítulo H2 se le da un id para el índice.
		$pe_contenido = apply_filters( 'the_content', get_the_content() );
		$pe_indice    = array();
		$pe_usados    = array();
		$pe_contenido = preg_replace_callback(
			'/<h2([^>]*)>(.*?)<\/h2>/is',
			function ( $m ) use ( &$pe_indice, &$pe_usados ) {
				$texto = trim( wp_strip_all_tags( $m[2] ) );
				if ( '' === $texto ) {
					return $m[0];
				}
				if ( preg_match( '/\bid=["\']([^"\']+)["\']/', $m[1], $id_previo ) ) {
					$id    = $id_previo[1];
					$attrs = $m[1];
				} else {
					$base = sanitize_title( $texto );
					$id   = '' !== $base ? $base : 'seccion';
					$n    = 2;
					while ( isset( $pe_usados[ $id ] ) ) {
						$id = $base . '-' . $n++;
					}
					$attrs = $m[1] . ' id="' . esc_attr( $id ) . '"';
				}
				$pe_usados[ $id ] = true;
				$pe_indice[]      = array( 'id' => $id, 'texto' => $texto );
				return '<h2' . $attrs . '>' . $m[2] . '</h2>';
			},
			$pe_contenido
		);
		?>

		<section class="pe-art__portada">
			<?php if ( has_post_thumbnail() ) : ?>
				<?php the_post_thumbnail( 'full', array( 'class' => 'pe-art__imagen', 'alt' => '' ) ); ?>
			<?php endif; ?>

			<div class="pe-art__portada-textos">
				<?php if ( $pe_categorias ) : ?>
					<ul class="pe-art__categorias">
						<?php foreach ( $pe_categorias as $pe_nombre ) : ?>
							<li><?php echo esc_html( $pe_nombre ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<h1 class="pe-art__titulo"><?php echo $pe_titulo_html; // Ya escapado arriba. ?></h1>

				<p class="pe-art__fecha">
					<svg viewBox="0 0 16 16" width="16" height="16" aria-hidden="true"><rect x="1.5" y="2.5" width="13" height="12" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.3"/><path d="M1.5 6h13M5 1v3M11 1v3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
					<?php echo esc_html( get_the_date( pe_tema_t( 'j \d\e F \d\e Y' ) ) ); ?>
				</p>
			</div>
		</section>

		<div class="pe-art__cuerpo">

			<?php if ( $pe_indice ) : ?>
				<nav class="pe-art__indice" aria-label="<?php echo esc_attr( pe_tema_t( 'Contenido' ) ); ?>">
					<ol>
						<li><a href="#pe-art-inicio" class="pe-activo"><?php echo esc_html( pe_tema_t( 'Introducción' ) ); ?></a></li>
						<?php foreach ( $pe_indice as $pe_item ) : ?>
							<li><a href="#<?php echo esc_attr( $pe_item['id'] ); ?>"><?php echo esc_html( $pe_item['texto'] ); ?></a></li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>

			<article <?php post_class( 'pe-art__texto' ); ?> id="pe-art-inicio">
				<?php // El diseño repite el título al inicio del texto; es solo visual (el título principal es el de la portada). ?>
				<p class="pe-art__titulo-texto" aria-hidden="true"><?php echo esc_html( $pe_titulo ); ?></p>

				<div class="pe-art__contenido">
					<?php echo $pe_contenido; // Contenido del editor de WordPress. ?>
				</div>

				<?php // Recuadro de reserva: no está en el diseño nuevo; se conserva por la petición de Diego. POR CONFIRMAR. ?>
				<aside class="pe-art__cta">
					<p class="pe-art__cta-previo"><?php echo esc_html( pe_tema_t( '¿Te interesa este hotel?' ) ); ?></p>
					<h2 class="pe-art__cta-titulo"><?php echo esc_html( pe_tema_t( 'Reserva con un especialista Sandos' ) ); ?></h2>
					<p class="pe-art__cta-texto"><?php echo esc_html( pe_tema_t( 'Servicio sin costo adicional. Cotización en menos de un día hábil.' ) ); ?></p>
					<div class="pe-art__cta-botones">
						<a class="pe-boton" href="<?php echo esc_url( $pe_url_reservar ); ?>"><?php echo esc_html( pe_tema_t( 'Reservar ahora' ) ); ?></a>
						<?php
						if ( '' !== $pe_wa_numero ) :
							$pe_wa_mensaje = trim( pe_tema_t( pe_ajuste( 'whatsapp_mensaje' ) ) . ' (' . pe_tema_t( 'Artículo:' ) . ' ' . $pe_titulo . ')' );
							$pe_wa_url     = 'https://wa.me/' . $pe_wa_numero . '?text=' . rawurlencode( $pe_wa_mensaje );
							?>
							<a class="pe-art__boton-secundario" href="<?php echo esc_url( $pe_wa_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( pe_tema_t( 'WhatsApp directo' ) ); ?></a>
						<?php endif; ?>
					</div>
				</aside>
			</article>

		</div>

		<?php if ( $pe_indice ) : ?>
			<script>
			// Resalta en el índice la sección que se está leyendo.
			(function () {
				var enlaces = document.querySelectorAll('.pe-art__indice a');
				if (!('IntersectionObserver' in window) || !enlaces.length) { return; }
				var porId = {};
				enlaces.forEach(function (a) { porId[a.getAttribute('href').slice(1)] = a; });
				var secciones = [document.getElementById('pe-art-inicio')].concat(
					Array.prototype.slice.call(document.querySelectorAll('.pe-art__contenido h2[id]'))
				);
				var observador = new IntersectionObserver(function (entradas) {
					entradas.forEach(function (e) {
						if (e.isIntersecting && porId[e.target.id]) {
							enlaces.forEach(function (a) { a.classList.remove('pe-activo'); });
							porId[e.target.id].classList.add('pe-activo');
						}
					});
				}, { rootMargin: '-20% 0px -70% 0px' });
				secciones.forEach(function (s) { if (s) { observador.observe(s); } });
			})();
			</script>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();