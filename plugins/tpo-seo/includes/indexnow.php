<?php
/**
 * IndexNow: avisa a Bing, Yandex y otros buscadores cada vez que se publica o actualiza contenido.
 * (Google no usa IndexNow; para Google está el mapa del sitio.)
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clave de IndexNow del sitio (se crea la primera vez).
 *
 * @return string
 */
function tpo_seo_clave_indexnow() {
	$clave = (string) get_option( 'tpo_seo_indexnow', '' );
	if ( ! preg_match( '/^[a-f0-9]{32}$/', $clave ) ) {
		$clave = md5( wp_generate_password( 32, false ) );
		update_option( 'tpo_seo_indexnow', $clave, true );
	}

	return $clave;
}

/**
 * Responde el archivo de verificación /{clave}.txt.
 */
function tpo_seo_archivo_indexnow() {
	if ( is_admin() || ! tpo_seo_activo_en_front() ) {
		return;
	}

	$ruta  = isset( $_SERVER['REQUEST_URI'] ) ? tpo_seo_ruta( esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) ) : '';
	$clave = (string) get_option( 'tpo_seo_indexnow', '' );
	if ( '' !== $clave && $ruta === $clave . '.txt' ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo esc_html( $clave );
		exit;
	}
}
add_action( 'init', 'tpo_seo_archivo_indexnow', 1 );

/**
 * Envía la dirección a IndexNow al publicar o actualizar (solo en producción y sin Rank Math).
 *
 * @param string  $nuevo  Estado nuevo.
 * @param string  $viejo  Estado anterior.
 * @param WP_Post $post   Entrada.
 */
function tpo_seo_avisar_indexnow( $nuevo, $viejo, $post ) {
	if ( 'publish' !== $nuevo || ! tpo_seo_activo_en_front() || 'production' !== wp_get_environment_type() ) {
		return;
	}
	if ( wp_is_post_revision( $post ) || wp_is_post_autosave( $post ) || ! in_array( $post->post_type, tpo_seo_tipos(), true ) || tpo_seo_dato( $post->ID, 'noindex' ) ) {
		return;
	}

	$clave = tpo_seo_clave_indexnow();
	wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'blocking' => false,
			'timeout'  => 3,
			'headers'  => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'     => wp_json_encode(
				array(
					'host'        => (string) wp_parse_url( home_url(), PHP_URL_HOST ),
					'key'         => $clave,
					'keyLocation' => home_url( '/' . $clave . '.txt' ),
					'urlList'     => array( get_permalink( $post ) ),
				)
			),
		)
	);
}
add_action( 'transition_post_status', 'tpo_seo_avisar_indexnow', 10, 3 );
