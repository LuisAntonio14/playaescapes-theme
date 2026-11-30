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


// ===== Página de hotel =====

// Formato sencillo de textos: **negritas** y *cursivas*. Escapa todo lo demás.
function pe_tema_formato( $texto ) {
	$html = esc_html( (string) $texto );
	$html = preg_replace( '/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html );
	return preg_replace( '/\*(.+?)\*/u', '<em>$1</em>', $html );
}

// Ícono de una amenidad según sus palabras (assets/img/amenidades). Si no reconoce ninguna, una palomita.
function pe_tema_amenidad_icono( $texto ) {
	$t      = strtolower( remove_accents( (string) $texto ) );
	$reglas = array(
		'/todo incluido|all.?inclusive/'                                    => 'todo-incluido',
		'/adult|\b18\b/'                                                    => 'solo-adultos',
		'/servicio a (la )?habitaci|servicio a cuarto|room service|24 ?h/' => 'servicio-cuartos',
		'/alberca|piscina|pool/'                                            => 'alberca',
		'/playa|beach/'                                                     => 'playa',
		'/\bspa\b/'                                                         => 'spa',
		'/restaurant/'                                                      => 'restaurante',
		'/\bbar(es|s)?\b/'                                                  => 'bar',
		'/tenis|tennis/'                                                    => 'tenis',
		'/acuatic|water ?sport/'                                            => 'deportes-acuaticos',
		'/wi.?fi|internet/'                                                 => 'wifi',
		'/gimnasio|\bgym|fitness/'                                          => 'gimnasio',
	);
	foreach ( $reglas as $patron => $archivo ) {
		if ( preg_match( $patron, $t ) ) {
			$ruta = get_template_directory() . '/assets/img/amenidades/' . $archivo . '.svg';
			if ( is_readable( $ruta ) ) {
				return str_replace( '<svg ', '<svg class="pe-fh__icono" aria-hidden="true" focusable="false" ', file_get_contents( $ruta ) );
			}
			break;
		}
	}
	return '<svg class="pe-fh__icono" aria-hidden="true" focusable="false" viewBox="0 0 32 32" fill="none"><path d="M6 17l7 7L26 9" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}