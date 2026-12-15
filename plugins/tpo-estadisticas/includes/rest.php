<?php
/**
 * Punto de entrada REST que recibe los eventos del navegador: POST /wp-json/tpoe/v1/evento.
 *
 * Es público a propósito (lo usan visitantes sin sesión), así que no se confía en nada
 * de lo que llega: la petición tiene que venir del propio sitio, de un navegador real
 * y sin pasarse del límite por minuto, y cada dato se valida contra una lista cerrada.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Máximo de eventos por minuto desde una misma conexión.
 */
const TPOE_LIMITE_MINUTO = 120;

/**
 * Registra la ruta.
 */
function tpoe_registrar_ruta() {
	register_rest_route(
		'tpoe/v1',
		'/evento',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'tpoe_recibir_evento',
			'permission_callback' => 'tpoe_permiso_evento',
			'args'                => array(
				't' => array(
					'type'     => 'string',
					'required' => true,
					'enum'     => array( 'llamar', 'whatsapp', 'email', 'form_abandono', 'boton', 'red', 'mapa', 'descarga', 'vista', 'entrada', 'campania', '404', 'lectura', 'copia', 'salida', 'tiempo' ),
				),
				'd' => array(
					'type'      => 'string',
					'default'   => '',
					'maxLength' => 200,
				),
				'p' => array(
					'type'    => 'integer',
					'default' => 0,
					'minimum' => 0,
				),
				'r' => array(
					'type'      => 'string',
					'default'   => '',
					'maxLength' => 500,
				),
				'm' => array(
					'type'    => 'integer',
					'default' => 0,
					'minimum' => 0,
					'maximum' => 1,
				),
				'o' => array(
					'type'      => 'string',
					'default'   => '',
					'maxLength' => 253,
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'tpoe_registrar_ruta' );

/**
 * Permiso: misma web, navegador real y dentro del límite por minuto.
 *
 * @param WP_REST_Request $peticion Petición.
 * @return true|WP_Error
 */
function tpoe_permiso_evento( WP_REST_Request $peticion ) {
	$propio = wp_parse_url( home_url(), PHP_URL_HOST );
	$origen = $peticion->get_header( 'origin' );
	$origen = $origen ? $origen : $peticion->get_header( 'referer' );
	$host   = $origen ? wp_parse_url( $origen, PHP_URL_HOST ) : '';

	if ( ! $host || strtolower( $host ) !== strtolower( (string) $propio ) ) {
		return new WP_Error( 'tpoe_origen', 'Origen no permitido.', array( 'status' => 403 ) );
	}

	if ( tpoe_es_robot() || tpoe_usuario_excluido() ) {
		return new WP_Error( 'tpoe_excluido', 'No se cuenta.', array( 'status' => 403 ) );
	}

	if ( ! tpoe_dentro_del_limite() ) {
		return new WP_Error( 'tpoe_limite', 'Demasiadas peticiones.', array( 'status' => 429 ) );
	}

	return true;
}

/**
 * Límite por minuto. La conexión se identifica con un resumen cifrado que dura
 * un minuto: no se guarda la IP ni se puede recuperar a partir del resumen.
 *
 * @return bool
 */
function tpoe_dentro_del_limite() {
	$ip = '';
	foreach ( array( 'HTTP_CF_CONNECTING_IP', 'REMOTE_ADDR' ) as $campo ) {
		if ( ! empty( $_SERVER[ $campo ] ) ) {
			$ip = sanitize_text_field( wp_unslash( $_SERVER[ $campo ] ) );
			break;
		}
	}

	$clave  = 'tpoe_l_' . substr( hash_hmac( 'sha256', $ip . gmdate( 'YmdHi' ), wp_salt( 'nonce' ) ), 0, 24 );
	$cuenta = (int) get_transient( $clave );

	if ( $cuenta >= TPOE_LIMITE_MINUTO ) {
		return false;
	}

	set_transient( $clave, $cuenta + 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * Valida el evento y lo suma.
 *
 * @param WP_REST_Request $peticion Petición.
 * @return WP_REST_Response
 */
function tpoe_recibir_evento( WP_REST_Request $peticion ) {
	$tipo    = (string) $peticion->get_param( 't' );
	$detalle = tpoe_validar_detalle( $tipo, (string) $peticion->get_param( 'd' ), (string) $peticion->get_param( 'o' ) );

	if ( null !== $detalle ) {
		$objeto = '404' === $tipo
			? tpoe_ruta( (string) $peticion->get_param( 'r' ) )
			: tpoe_objeto( (int) $peticion->get_param( 'p' ), (string) $peticion->get_param( 'r' ) );

		tpoe_registrar( $tipo, $detalle, $objeto, (int) $peticion->get_param( 'm' ) );
	}

	// Siempre 204: quien envía no necesita saber si se guardó.
	return new WP_REST_Response( null, 204 );
}

/**
 * Valida el detalle según el tipo. Devuelve null si no es válido.
 *
 * @param string $tipo    Tipo de evento.
 * @param string $detalle Detalle enviado.
 * @param string $origen  Dominio de origen (solo para «entrada»).
 * @return string|null
 */
function tpoe_validar_detalle( $tipo, $detalle, $origen ) {
	$detalle = trim( $detalle );

	switch ( $tipo ) {
		case 'vista':
		case '404':
			return '';

		case 'llamar':
			// Solo dígitos y «+»: es el número del negocio, no de quien visita.
			return substr( (string) preg_replace( '/[^0-9+]/', '', $detalle ), 0, 20 );

		case 'email':
			$correo = sanitize_email( $detalle );
			return $correo ? strtolower( $correo ) : '';

		case 'whatsapp':
			return in_array( $detalle, array( 'flotante', 'cabecera', 'pie', 'contenido', 'enlace' ), true ) ? $detalle : null;

		case 'red':
			$redes = array( 'instagram', 'facebook', 'linkedin', 'tiktok', 'youtube', 'x', 'threads', 'pinterest' );
			return in_array( $detalle, $redes, true ) ? $detalle : null;

		case 'mapa':
			return in_array( $detalle, array( 'google', 'apple', 'waze', 'otro' ), true ) ? $detalle : 'otro';

		case 'lectura':
			return in_array( $detalle, array( '50', '100' ), true ) ? $detalle : null;

		case 'tiempo':
			return array_key_exists( $detalle, tpoe_tramos_tiempo() ) ? $detalle : null;

		case 'copia':
			return in_array( $detalle, array( 'telefono', 'email' ), true ) ? $detalle : null;

		case 'salida':
			// Solo el dominio de destino, nunca la dirección completa.
			$dominio = strtolower( (string) preg_replace( '/[^a-zA-Z0-9.\-]/', '', $detalle ) );
			$dominio = (string) preg_replace( '/^www\./', '', $dominio );
			return '' !== $dominio && false !== strpos( $dominio, '.' ) ? mb_substr( $dominio, 0, 100 ) : null;

		case 'descarga':
			$archivo = sanitize_file_name( wp_basename( $detalle ) );
			return '' !== $archivo ? mb_substr( $archivo, 0, 100 ) : null;

		case 'entrada':
			$dominio = strtolower( (string) preg_replace( '/[^a-zA-Z0-9.\-]/', '', $origen ) );
			return tpoe_clasificar_origen( $dominio );

		case 'boton':
		case 'campania':
		case 'form_abandono':
			$texto = sanitize_text_field( $detalle );
			if ( 'campania' === $tipo ) {
				$texto = strtolower( $texto );
			}
			return '' !== $texto ? mb_substr( $texto, 0, 100 ) : null;
	}

	return null;
}

/**
 * Página donde ocurrió el evento: «p:ID» si es contenido publicado, si no la ruta.
 *
 * @param int    $id   ID del contenido que informa la página.
 * @param string $ruta Ruta de la página.
 * @return string
 */
function tpoe_objeto( $id, $ruta ) {
	if ( $id > 0 && 'publish' === get_post_status( $id ) ) {
		return 'p:' . $id;
	}

	return tpoe_ruta( $ruta );
}

/**
 * Normaliza una ruta: sin dominio, sin parámetros y con barra al principio.
 *
 * @param string $ruta Ruta o URL.
 * @return string
 */
function tpoe_ruta( $ruta ) {
	$camino = (string) wp_parse_url( $ruta, PHP_URL_PATH );
	$camino = '/' . ltrim( rawurldecode( $camino ), '/' );
	$camino = (string) preg_replace( '/[^\p{L}\p{N}\/\-_.~%]/u', '', $camino );

	return mb_substr( $camino, 0, 191 );
}
