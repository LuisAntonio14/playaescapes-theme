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
			<a class="pe-hero__boton" href="<?php echo esc_url( $pe_boton_url ); ?>"><?php echo esc_html( $pe_boton_texto ); ?></a>
		</div>

		<?php if ( '' !== $pe_cert_url ) : ?>
			<a class="pe-hero__certificado" href="<?php echo esc_url( $pe_cert_url ); ?>" target="_blank" rel="noopener">
		<?php else : ?>
			<div class="pe-hero__certificado">
		<?php endif; ?>
				<span><?php echo esc_html( $pe_cert_texto ); ?></span>
				<img src="<?php echo esc_url( $pe_img_dir . 'logo-sandos-blanco.png' ); ?>" alt="Sandos Hotels &amp; Resorts" width="100" height="28">
		<?php echo '' !== $pe_cert_url ? '</a>' : '</div>'; ?>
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

</main>

<?php
get_footer();