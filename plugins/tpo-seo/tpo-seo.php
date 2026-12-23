<?php
/**
 * Plugin Name:       TPO SEO
 * Plugin URI:        https://tuprofesiononline.com
 * Description:       SEO propio de Tu Profesión Online: títulos, descripciones, canónicas, robots y etiquetas para redes. Reemplaza a Rank Math.
 * Version:           0.4.4
 * Requires at least: 6.7
 * Requires PHP:      8.1
 * Author:            Juan Pablo Righi
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tpo-seo
 * Domain Path:       /languages
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TPO_SEO_VERSION', '0.4.4' );
define( 'TPO_SEO_FILE', __FILE__ );
define( 'TPO_SEO_DIR', plugin_dir_path( __FILE__ ) );
define( 'TPO_SEO_URL', plugin_dir_url( __FILE__ ) );

require_once TPO_SEO_DIR . 'includes/ajustes.php';
require_once TPO_SEO_DIR . 'includes/datos.php';
require_once TPO_SEO_DIR . 'includes/cabecera.php';
require_once TPO_SEO_DIR . 'includes/esquema.php';
require_once TPO_SEO_DIR . 'includes/sitemap.php';
require_once TPO_SEO_DIR . 'includes/redirecciones.php';
require_once TPO_SEO_DIR . 'includes/migracion.php';
require_once TPO_SEO_DIR . 'includes/analisis.php';
require_once TPO_SEO_DIR . 'includes/indexnow.php';
require_once TPO_SEO_DIR . 'includes/preguntas.php';
require_once TPO_SEO_DIR . 'includes/editor.php';

/**
 * ¿Rank Math está activo? Mientras lo esté, este plugin no imprime nada en el front
 * (modo convivencia): se puede instalar y comparar sin duplicar etiquetas.
 *
 * @return bool
 */
function tpo_seo_rank_math_activo() {
	return defined( 'RANK_MATH_VERSION' );
}

/**
 * ¿Este plugin debe imprimir las etiquetas en el front?
 *
 * @return bool
 */
function tpo_seo_activo_en_front() {
	/**
	 * Permite forzar el modo (por ejemplo, para pruebas).
	 *
	 * @param bool $activo Verdadero si debe imprimir.
	 */
	return (bool) apply_filters( 'tpo_seo_activo_en_front', ! tpo_seo_rank_math_activo() );
}

/**
 * Activación: guarda los ajustes iniciales tomando los de Rank Math si existen.
 */
function tpo_seo_activar() {
	if ( false === get_option( 'tpo_seo_ajustes', false ) ) {
		add_option( 'tpo_seo_ajustes', tpo_seo_ajustes_iniciales() );
	}
}
register_activation_hook( __FILE__, 'tpo_seo_activar' );

/**
 * Al actualizar el plugin: completa los ajustes nuevos que falten (sin tocar los ya guardados).
 */
function tpo_seo_completar_ajustes() {
	$guardados = get_option( 'tpo_seo_ajustes', false );
	if ( ! is_array( $guardados ) ) {
		return;
	}

	$faltan = array_diff_key( tpo_seo_ajustes_defecto(), $guardados );
	if ( $faltan ) {
		update_option( 'tpo_seo_ajustes', array_merge( $guardados, array_intersect_key( tpo_seo_ajustes_iniciales(), $faltan ) ) );
	}
}
add_action( 'admin_init', 'tpo_seo_completar_ajustes' );
