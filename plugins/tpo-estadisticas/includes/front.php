<?php
/**
 * Script de medición en la parte pública del sitio.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Métricas que se miden desde el navegador (los formularios enviados se cuentan en el servidor).
 *
 * @return string[]
 */
function tpoe_metricas_navegador() {
	$navegador = array( 'llamar', 'whatsapp', 'email', 'formularios', 'botones', 'redes', 'mapas', 'descargas', 'vistas', 'origen', 'campanias', 'error404', 'lectura' );

	return array_values( array_filter( $navegador, 'tpoe_metrica_activa' ) );
}

/**
 * Carga el script de medición, salvo para los roles que no se cuentan.
 */
function tpoe_cargar_script() {
	if ( is_admin() || is_feed() || is_preview() || is_customize_preview() || tpoe_usuario_excluido() ) {
		return;
	}

	$metricas = tpoe_metricas_navegador();
	if ( ! $metricas ) {
		return;
	}

	wp_enqueue_script(
		'tpoe',
		TPOE_URL . 'assets/tpoe.js',
		array(),
		(string) filemtime( TPOE_DIR . 'assets/tpoe.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	$datos = array(
		// Dirección relativa: funciona igual si la página se abre por http o https, con o sin www.
		'url'      => esc_url_raw( wp_make_link_relative( rest_url( 'tpoe/v1/evento' ) ) ),
		'id'       => tpoe_id_actual(),
		'es404'    => is_404(),
		'metricas' => $metricas,
		'botones'  => tpoe_botones(),
		'flotante' => (string) tpoe_ajuste( 'selector_flot' ),
	);

	wp_add_inline_script( 'tpoe', 'var tpoeDatos = ' . wp_json_encode( $datos ) . ';', 'before' );
}
add_action( 'wp_enqueue_scripts', 'tpoe_cargar_script' );

/**
 * ID del contenido que se está viendo (0 en listados, búsquedas, etc.).
 *
 * @return int
 */
function tpoe_id_actual() {
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}

	// La página de entradas (blog) es una página aunque WordPress la trate como listado.
	if ( is_home() && ! is_front_page() ) {
		return (int) get_option( 'page_for_posts' );
	}

	if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
		return (int) get_option( 'page_on_front' );
	}

	return 0;
}
