<?php
/**
 * Funciones del tema TPO.
 *
 * El tema solo se ocupa de la presentación. La funcionalidad va en el plugin tpo-core.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Versión de un archivo del tema según su fecha de modificación.
 * Así el navegador descarga la versión nueva cada vez que cambia el archivo.
 *
 * @param string $ruta Ruta relativa al tema.
 * @return string
 */
function tpo_version_archivo( $ruta ) {
	$archivo = get_theme_file_path( $ruta );
	return file_exists( $archivo ) ? (string) filemtime( $archivo ) : wp_get_theme()->get( 'Version' );
}

/**
 * Carga los estilos globales en el sitio.
 */
function tpo_cargar_estilos() {
	wp_enqueue_style(
		'tpo-tema',
		get_theme_file_uri( 'assets/css/tema.css' ),
		array( 'global-styles' ),
		tpo_version_archivo( 'assets/css/tema.css' )
	);

	wp_enqueue_style(
		'tpo-modo-oscuro',
		get_theme_file_uri( 'assets/css/modo-oscuro.css' ),
		array( 'tpo-tema' ),
		tpo_version_archivo( 'assets/css/modo-oscuro.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'tpo_cargar_estilos' );

/**
 * Usa los mismos estilos dentro del editor de bloques.
 */
function tpo_estilos_editor() {
	add_editor_style( array( 'assets/css/tema.css', 'assets/css/modo-oscuro.css' ) );
}
add_action( 'after_setup_theme', 'tpo_estilos_editor' );
