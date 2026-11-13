<?php
/**
 * Funciones del tema PlayaEscapes.
 * Solo aspecto visual. La funcionalidad está en el plugin PlayaEscapes Core.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function pe_tema_configuracion() {
	add_theme_support( 'title-tag' );        // WordPress pone el <title> de cada página
	add_theme_support( 'post-thumbnails' );  // Imágenes destacadas
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );

	// Menús que se configuran en Apariencia > Menús.
	register_nav_menus( array(
		'principal'    => 'Menú principal',
		'pie_destinos' => 'Pie de página: Destinos',
	) );
}
add_action( 'after_setup_theme', 'pe_tema_configuracion' );

function pe_tema_estilos() {
	// Tipografías del diseño: Lato (400 y 700) e Inter (400 y 600).
	wp_enqueue_style(
		'pe-fuentes',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Lato:wght@400;700;900&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap',		array(),
		null
	);

	wp_enqueue_style(
		'playaescapes-theme',
		get_stylesheet_uri(),
		array( 'pe-fuentes' ),
		wp_get_theme()->get( 'Version' )
	);

	// Menú para celular (se carga al final de la página).
	wp_enqueue_script(
		'pe-menu',
		get_template_directory_uri() . '/assets/js/menu.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'pe_tema_estilos' );

// Íconos SVG del diseño (assets/img/iconos/). El color se controla desde el CSS.
function pe_tema_icono( $nombre, $clase = '' ) {
	$archivo = get_template_directory() . '/assets/img/iconos/' . sanitize_file_name( $nombre ) . '.svg';
	if ( ! file_exists( $archivo ) ) {
		return '';
	}
	$svg = file_get_contents( $archivo );
	// Cambia los colores fijos por el color del texto (currentColor).
	$svg = preg_replace( '/fill="(?!none)[^"]*"/', 'fill="currentColor"', $svg );
	// Lo oculta a lectores de pantalla (el enlace lleva su propia etiqueta).
	$svg = preg_replace( '/<svg /', '<svg aria-hidden="true" focusable="false" class="' . esc_attr( $clase ) . '" ', $svg, 1 );
	return $svg;
}

// Textos fijos traducibles (Languages > Translations). Vienen del plugin PlayaEscapes Core.
// Si el plugin no está activo, se muestra el texto en español.
function pe_tema_t( $texto ) {
	return function_exists( 'pe_t' ) ? pe_t( $texto ) : $texto;
}

// Textos de portada editables (vienen del plugin PlayaEscapes Core).
// Si el plugin no está activo o el campo está vacío, se usa el texto del diseño.
function pe_tema_portada( $campo, $defecto, $post_id = 0 ) {
	return function_exists( 'pe_portada_texto' ) ? pe_portada_texto( $campo, $defecto, $post_id ) : $defecto;
}