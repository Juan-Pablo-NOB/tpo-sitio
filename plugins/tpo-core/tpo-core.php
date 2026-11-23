<?php
/**
 * Plugin Name:       TPO Core
 * Plugin URI:        https://tuprofesiononline.com
 * Description:       Funcionalidad propia de Tu Profesión Online: proyectos, formulario de contacto y bloques con datos.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      8.1
 * Author:            Juan Pablo Righi
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tpo-core
 * Domain Path:       /languages
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TPO_CORE_VERSION', '0.1.0' );
define( 'TPO_CORE_FILE', __FILE__ );
define( 'TPO_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'TPO_CORE_URL', plugin_dir_url( __FILE__ ) );
