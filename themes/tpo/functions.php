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

define( 'TPO_VERSION', wp_get_theme()->get( 'Version' ) );
