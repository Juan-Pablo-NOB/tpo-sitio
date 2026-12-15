<?php
/**
 * Plugin Name:       TPO Estadísticas
 * Plugin URI:        https://tuprofesiononline.com
 * Description:       Estadísticas simples para el escritorio de WordPress: llamadas, WhatsApp, formularios, visitas y más. Sin cookies y sin guardar datos de las personas que visitan el sitio.
 * Version:           0.4.2
 * Requires at least: 6.4
 * Requires PHP:      8.0
 * Author:            Juan Pablo Righi · Tu Profesión Online
 * Author URI:        https://tuprofesiononline.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tpo-estadisticas
 * Domain Path:       /languages
 *
 * @package TPO_Estadisticas
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TPOE_VERSION', '0.4.2' );
define( 'TPOE_ARCHIVO', __FILE__ );
define( 'TPOE_DIR', plugin_dir_path( __FILE__ ) );
define( 'TPOE_URL', plugin_dir_url( __FILE__ ) );

require_once TPOE_DIR . 'includes/instalacion.php';
require_once TPOE_DIR . 'includes/ajustes.php';
require_once TPOE_DIR . 'includes/botones.php';
require_once TPOE_DIR . 'includes/registro.php';
require_once TPOE_DIR . 'includes/rest.php';
require_once TPOE_DIR . 'includes/front.php';
require_once TPOE_DIR . 'includes/formularios.php';
require_once TPOE_DIR . 'includes/limpieza.php';
require_once TPOE_DIR . 'includes/consultas.php';
require_once TPOE_DIR . 'includes/panel.php';
require_once TPOE_DIR . 'includes/estado.php';
require_once TPOE_DIR . 'includes/graficos.php';
require_once TPOE_DIR . 'includes/informe.php';
require_once TPOE_DIR . 'includes/imprimir.php';

register_activation_hook( __FILE__, 'tpoe_activar' );
register_deactivation_hook( __FILE__, 'tpoe_desactivar' );

/**
 * Carga las traducciones del plugin.
 */
function tpoe_cargar_textos() {
	load_plugin_textdomain( 'tpo-estadisticas', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
}
add_action( 'init', 'tpoe_cargar_textos' );

/**
 * Enlace a los ajustes en la lista de plugins.
 *
 * @param array $enlaces Enlaces de la fila del plugin.
 * @return array
 */
function tpoe_enlace_ajustes( $enlaces ) {
	$ajustes = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=tpo-estadisticas' ) ),
		esc_html__( 'Ajustes', 'tpo-estadisticas' )
	);
	array_unshift( $enlaces, $ajustes );

	return $enlaces;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'tpoe_enlace_ajustes' );
