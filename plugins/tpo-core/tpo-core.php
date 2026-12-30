<?php
/**
 * Plugin Name:       TPO Core
 * Plugin URI:        https://tuprofesiononline.com
 * Description:       Funcionalidad propia de Tu Profesión Online: proyectos, formulario de contacto y bloques con datos.
 * Version:           0.12.0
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

define( 'TPO_CORE_VERSION', '0.12.0' );
define( 'TPO_CORE_FILE', __FILE__ );
define( 'TPO_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'TPO_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once TPO_CORE_DIR . 'includes/ajustes.php';
require_once TPO_CORE_DIR . 'includes/proyectos.php';
require_once TPO_CORE_DIR . 'includes/contacto.php';
require_once TPO_CORE_DIR . 'includes/consultas-aviso.php';
require_once TPO_CORE_DIR . 'includes/inicio-ficha.php';
require_once TPO_CORE_DIR . 'includes/inicio-proyecto.php';
require_once TPO_CORE_DIR . 'includes/inicio-archivos.php';
require_once TPO_CORE_DIR . 'includes/inicio-idioma.php';
require_once TPO_CORE_DIR . 'includes/whatsapp.php';
require_once TPO_CORE_DIR . 'includes/schema.php';
require_once TPO_CORE_DIR . 'includes/imagenes.php';
require_once TPO_CORE_DIR . 'includes/rendimiento.php';

/**
 * Registra los bloques compilados del plugin (carpeta build/, generada con npm run build).
 */
function tpo_core_registrar_bloques() {
	foreach ( array( 'proyectos', 'formulario' ) as $nombre ) {
		$bloque = TPO_CORE_DIR . 'build/' . $nombre;

		if ( file_exists( $bloque . '/block.json' ) ) {
			register_block_type( $bloque );
		}
	}
}
add_action( 'init', 'tpo_core_registrar_bloques' );

/**
 * Aviso en el escritorio si falta compilar los bloques.
 */
function tpo_core_aviso_compilar() {
	if ( ! current_user_can( 'activate_plugins' ) || file_exists( TPO_CORE_DIR . 'build/proyectos/block.json' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__( 'TPO Core: faltan los bloques compilados. Ejecutá "npm install" y "npm run build" en la carpeta del plugin.', 'tpo-core' )
	);
}
add_action( 'admin_notices', 'tpo_core_aviso_compilar' );

/**
 * Al activar: registra el tipo de contenido y crea los sectores básicos si no existen.
 */
function tpo_core_activar() {
	tpo_core_registrar_proyectos();
	tpo_core_registrar_consultas();

	$sectores = array(
		'juridico'    => __( 'Jurídico', 'tpo-core' ),
		'reformas'    => __( 'Reformas', 'tpo-core' ),
		'servicios'   => __( 'Servicios', 'tpo-core' ),
		'gastronomia' => __( 'Gastronomía', 'tpo-core' ),
	);

	foreach ( $sectores as $slug => $nombre ) {
		if ( ! term_exists( $slug, 'tpo_sector' ) ) {
			wp_insert_term( $nombre, 'tpo_sector', array( 'slug' => $slug ) );
		}
	}
}
register_activation_hook( TPO_CORE_FILE, 'tpo_core_activar' );

/**
 * Al desactivar: quita la limpieza diaria de archivos del formulario de inicio de proyecto.
 */
function tpo_core_desactivar() {
	wp_clear_scheduled_hook( 'tpo_core_inicio_limpieza' );
}
register_deactivation_hook( TPO_CORE_FILE, 'tpo_core_desactivar' );
