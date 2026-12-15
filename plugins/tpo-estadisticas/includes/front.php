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
	$navegador = array( 'llamar', 'whatsapp', 'email', 'formularios', 'botones', 'copias', 'redes', 'mapas', 'descargas', 'vistas', 'origen', 'campanias', 'error404', 'salidas', 'lectura', 'tiempo' );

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

	$id    = tpoe_id_actual();
	$datos = array(
		// Dirección relativa: funciona igual si la página se abre por http o https, con o sin www.
		'url'      => esc_url_raw( wp_make_link_relative( rest_url( 'tpoe/v1/evento' ) ) ),
		'id'       => $id,
		'es404'    => is_404(),
		'metricas' => $metricas,
		'botones'  => tpoe_botones(),
		'elegidos' => tpoe_botones_elegidos( $id ),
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

/**
 * Atributos que piden a los optimizadores no tocar el script de medición:
 * LiteSpeed Cache (no retrasarlo hasta que la persona interactúe), Cloudflare Rocket Loader
 * y otros plugins de caché. Si se retrasa, las visitas que no tocan la página no se cuentan.
 *
 * @return array<string, string>
 */
function tpoe_atributos_sin_optimizar() {
	return array(
		'data-no-optimize' => '1',
		'data-no-defer'    => '1',
		'data-cfasync'     => 'false',
	);
}

/**
 * Agrega esos atributos al archivo del script.
 *
 * @param array $atributos Atributos de la etiqueta.
 * @return array
 */
function tpoe_atributos_script( $atributos ) {
	if ( isset( $atributos['id'] ) && 'tpoe-js' === $atributos['id'] ) {
		$atributos = array_merge( $atributos, tpoe_atributos_sin_optimizar() );
	}

	return $atributos;
}
add_filter( 'wp_script_attributes', 'tpoe_atributos_script' );

/**
 * Y a los datos en línea que el script necesita (deben llegar antes que el script).
 *
 * @param array $atributos Atributos de la etiqueta.
 * @return array
 */
function tpoe_atributos_script_en_linea( $atributos ) {
	if ( isset( $atributos['id'] ) && 'tpoe-js-before' === $atributos['id'] ) {
		$atributos = array_merge( $atributos, tpoe_atributos_sin_optimizar() );
	}

	return $atributos;
}
add_filter( 'wp_inline_script_attributes', 'tpoe_atributos_script_en_linea' );

/**
 * Respaldo por si algún optimizador o versión no usa los filtros de atributos:
 * revisa la etiqueta final (script y datos en línea) y agrega lo que falte.
 *
 * @param string $etiqueta Etiquetas <script> que imprime WordPress.
 * @param string $handle   Nombre del script.
 * @return string
 */
function tpoe_etiqueta_script( $etiqueta, $handle ) {
	if ( 'tpoe' !== $handle || false !== strpos( $etiqueta, 'data-no-optimize' ) ) {
		return $etiqueta;
	}

	return str_replace( '<script ', '<script data-no-optimize="1" data-no-defer="1" data-cfasync="false" ', $etiqueta );
}
add_filter( 'script_loader_tag', 'tpoe_etiqueta_script', 10, 2 );
