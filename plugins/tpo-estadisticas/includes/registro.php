<?php
/**
 * Registro de eventos: suma uno al total de la combinación correspondiente.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de evento que se guardan y la métrica de los ajustes que los activa.
 *
 * @return array<string, string> Tipo → métrica.
 */
function tpoe_tipos() {
	return array(
		'llamar'        => 'llamar',
		'whatsapp'      => 'whatsapp',
		'email'         => 'email',
		'form_envio'    => 'formularios',
		'form_abandono' => 'formularios',
		'boton'         => 'botones',
		'copia'         => 'copias',
		'red'           => 'redes',
		'mapa'          => 'mapas',
		'descarga'      => 'descargas',
		'vista'         => 'vistas',
		'entrada'       => 'origen',
		'campania'      => 'campanias',
		'404'           => 'error404',
		'lectura'       => 'lectura',
		'salida'        => 'salidas',
		'tiempo'        => 'tiempo',
	);
}

/**
 * Suma un evento.
 *
 * @param string $tipo        Tipo de evento (ver tpoe_tipos()).
 * @param string $detalle     Detalle: red social, nombre del botón, origen, etc.
 * @param string $objeto      Página: «p:ID» si es contenido de WordPress, o la ruta.
 * @param int    $dispositivo 1 = celular, 0 = computadora.
 * @return bool Si se guardó.
 */
function tpoe_registrar( $tipo, $detalle = '', $objeto = '', $dispositivo = 0 ) {
	global $wpdb;

	$tipos = tpoe_tipos();
	if ( ! isset( $tipos[ $tipo ] ) || ! tpoe_metrica_activa( $tipos[ $tipo ] ) ) {
		return false;
	}

	$detalle     = mb_substr( (string) $detalle, 0, 100 );
	$objeto      = mb_substr( (string) $objeto, 0, 191 );
	$dispositivo = $dispositivo ? 1 : 0;
	$pais        = tpoe_metrica_activa( 'pais' ) ? tpoe_pais() : '';

	// Día y hora en la zona horaria del sitio (Ajustes → Generales).
	$ahora = current_datetime();
	$dia   = $ahora->format( 'Y-m-d' );
	$hora  = (int) $ahora->format( 'G' );

	$clave = md5( implode( '|', array( $dia, $hora, $tipo, $detalle, $objeto, $dispositivo, $pais ) ) );
	$tabla = tpoe_tabla();

	// Una sola consulta: crea la fila o suma uno si ya existe.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Tabla propia; un contador no tiene sentido cachearlo.
	$resultado = $wpdb->query(
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- El nombre de la tabla sale de $wpdb->prefix.
			"INSERT INTO {$tabla} (clave, dia, hora, tipo, detalle, objeto, dispositivo, pais, total)
			VALUES (%s, %s, %d, %s, %s, %s, %d, %s, 1)
			ON DUPLICATE KEY UPDATE total = total + 1",
			$clave,
			$dia,
			$hora,
			$tipo,
			$detalle,
			$objeto,
			$dispositivo,
			$pais
		)
	);

	return false !== $resultado;
}

/**
 * País de la visita según Cloudflare (no se guarda la IP). Vacío si no hay dato.
 *
 * @return string Código de dos letras en mayúsculas.
 */
function tpoe_pais() {
	$pais = isset( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ) ) : '';

	// XX = desconocido, T1 = red Tor: no son países.
	if ( ! preg_match( '/^[A-Z]{2}$/', $pais ) || in_array( $pais, array( 'XX', 'T1' ), true ) ) {
		return '';
	}

	return $pais;
}

/**
 * ¿La petición viene de un robot? Revisa el navegador declarado.
 *
 * @return bool
 */
function tpoe_es_robot() {
	$agente = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';

	if ( '' === $agente ) {
		return true;
	}

	$patron = '/bot|crawl|spider|slurp|headless|lighthouse|pagespeed|gtmetrix|pingdom|uptime|monitor|preview|facebookexternalhit|embedly|curl|wget|python|java\/|go-http|axios|node-fetch|phantom|selenium|puppeteer|playwright/i';

	return (bool) preg_match( $patron, $agente );
}

/**
 * ¿El usuario actual está entre los roles que no se cuentan?
 *
 * @return bool
 */
function tpoe_usuario_excluido() {
	if ( ! is_user_logged_in() ) {
		return false;
	}

	$usuario = wp_get_current_user();

	return (bool) array_intersect( (array) $usuario->roles, (array) tpoe_ajuste( 'roles_excluidos' ) );
}

/**
 * Clasifica el sitio de origen de una visita.
 *
 * @param string $dominio Dominio de la página anterior (sin «www.»), o vacío si no hay.
 * @return string «directo», «buscador:google», «red:instagram», «ia:chatgpt», «web:dominio.com»…
 */
function tpoe_clasificar_origen( $dominio ) {
	$dominio = strtolower( preg_replace( '/^www\./', '', (string) $dominio ) );

	if ( '' === $dominio ) {
		return 'directo';
	}

	$grupos = array(
		'ia'       => array(
			'chatgpt'    => '/(^|\.)(chatgpt\.com|openai\.com)$/',
			'perplexity' => '/(^|\.)perplexity\.ai$/',
			'gemini'     => '/^gemini\.google\.com$/',
			'copilot'    => '/^copilot\.microsoft\.com$/',
			'claude'     => '/(^|\.)claude\.ai$/',
		),
		// El correo web va antes que los buscadores: mail.google.com no es Google búsqueda.
		'email'    => array(
			'webmail' => '/^(mail\.google\.com|outlook\.live\.com|outlook\.office\.com|mail\.yahoo\.com|com\.google\.android\.gm)$/',
		),
		'buscador' => array(
			'google'     => '/(^|\.)google\.(com?\.)?[a-z]{2,3}$|^com\.google\.android\.googlequicksearchbox$/',
			'bing'       => '/(^|\.)bing\.com$/',
			'duckduckgo' => '/(^|\.)duckduckgo\.com$/',
			'yahoo'      => '/(^|\.)yahoo\.(com?\.)?[a-z]{2,3}$/',
			'ecosia'     => '/(^|\.)ecosia\.org$/',
			'brave'      => '/^search\.brave\.com$/',
			'yandex'     => '/(^|\.)yandex\.(com?\.)?[a-z]{2,3}$/',
		),
		'red'      => array(
			'instagram' => '/(^|\.)instagram\.com$/',
			'facebook'  => '/(^|\.)(facebook\.com|fb\.com|fb\.me)$/',
			'linkedin'  => '/(^|\.)(linkedin\.com|lnkd\.in)$/',
			'tiktok'    => '/(^|\.)tiktok\.com$/',
			'youtube'   => '/(^|\.)(youtube\.com|youtu\.be)$/',
			'x'         => '/(^|\.)(x\.com|twitter\.com|t\.co)$/',
			'whatsapp'  => '/(^|\.)(whatsapp\.com|wa\.me)$/',
			'threads'   => '/(^|\.)threads\.net$/',
			'pinterest' => '/(^|\.)pinterest\.(com?\.)?[a-z]{2,3}$/',
		),
	);

	foreach ( $grupos as $grupo => $sitios ) {
		foreach ( $sitios as $nombre => $patron ) {
			if ( preg_match( $patron, $dominio ) ) {
				return $grupo . ':' . $nombre;
			}
		}
	}

	return 'web:' . mb_substr( $dominio, 0, 90 );
}
