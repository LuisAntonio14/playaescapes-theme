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
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Lato:wght@400;700;900&display=swap',		array(),
		null
	);

	wp_enqueue_style(
		'playaescapes-theme',
		get_stylesheet_uri(),
		array( 'pe-fuentes' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'pe_tema_estilos' );