<?php
/**
 * Formulario de clientes: tratamiento de tú para clientes de España.
 *
 * Los textos del formulario están escritos con voseo. Si la ficha es de España,
 * el HTML del formulario pasa por un reemplazo de las formas de vos por las de tú.
 *
 * @package TPO_Core
 */

defined( 'ABSPATH' ) || exit;

/**
 * Indica si la ficha usa el tratamiento de tú (clientes de España).
 *
 * @param int $post_id ID de la ficha.
 * @return bool
 */
function tpo_core_inicio_es_tu( $post_id ) {
	return 'es' === get_post_meta( $post_id, 'tpo_pais', true );
}

/**
 * Pares voseo => tú usados en el formulario (en minúscula; las mayúsculas se agregan solas).
 *
 * Solo verbos en segunda persona: «recibí», «leí» o «envié» son primera persona y no se tocan.
 *
 * @return array
 */
function tpo_core_inicio_mapa_tu() {
	$mapa = array(
		'con vos'        => 'contigo',
		'para vos'       => 'para ti',
		'a vos'          => 'a ti',
		'tené en cuenta' => 'ten en cuenta',
		'tenés'          => 'tienes',
		'querés'         => 'quieres',
		'podés'          => 'puedes',
		'preferís'       => 'prefieres',
		'trabajás'       => 'trabajas',
		'necesitás'      => 'necesitas',
		'hacés'          => 'haces',
		'dedicás'        => 'dedicas',
		'sabés'          => 'sabes',
		'contás'         => 'cuentas',
		'ofrecés'        => 'ofreces',
		'compartís'      => 'compartes',
		'abonás'         => 'abonas',
		'sumás'          => 'sumas',
		'pegá'           => 'pega',
		'escribí'        => 'escribe',
		'escribime'      => 'escríbeme',
		'contame'        => 'cuéntame',
		'contactame'     => 'contáctame',
		'avisame'        => 'avísame',
		'decime'         => 'dime',
		'elegí'          => 'elige',
		'completá'       => 'completa',
		'probá'          => 'prueba',
		'volvé'          => 'vuelve',
		'tocá'           => 'toca',
		'respondé'       => 'responde',
		'respetá'        => 'respeta',
		'marcá'          => 'marca',
		'copiá'          => 'copia',
		'buscá'          => 'busca',
		'subí'           => 'sube',
		'subila'         => 'súbela',
		'subilas'        => 'súbelas',
		'mandámelas'     => 'mándamelas',
		'descargala'     => 'descárgala',
		'revisá'         => 'revisa',
		'revisala'       => 'revísala',
		'recargá'        => 'recarga',
		'recargala'      => 'recárgala',
		'esperá'         => 'espera',
		'mirá'           => 'mira',
		'usá'            => 'usa',
		'fijate'         => 'fíjate',
		'escribís'       => 'escribes',
		'acá'            => 'aquí',
	);
	$todo = array();
	foreach ( $mapa as $vos => $tu ) {
		$todo[ $vos ] = $tu;
		$todo[ mb_strtoupper( mb_substr( $vos, 0, 1 ) ) . mb_substr( $vos, 1 ) ] = mb_strtoupper( mb_substr( $tu, 0, 1 ) ) . mb_substr( $tu, 1 );
	}
	return $todo;
}

/**
 * Pasa un texto (o HTML) de voseo a tú.
 *
 * @param string $texto Texto original.
 * @return string
 */
function tpo_core_inicio_tutear( $texto ) {
	static $patron = null, $mapa = null;
	if ( null === $patron ) {
		$mapa   = tpo_core_inicio_mapa_tu();
		$claves = array_keys( $mapa );
		usort( $claves, static fn( $a, $b ) => mb_strlen( $b ) - mb_strlen( $a ) );
		$patron = '/(?<![\p{L}])(' . implode( '|', array_map( static fn( $c ) => preg_quote( $c, '/' ), $claves ) ) . ')(?![\p{L}])/u';
	}
	return (string) preg_replace_callback( $patron, static fn( $m ) => $mapa[ $m[1] ], (string) $texto );
}

/**
 * Mapa para el JavaScript del formulario (mensajes que se muestran al subir archivos y enviar).
 *
 * @return string JSON en base64, para que el reemplazo del HTML no lo toque.
 */
function tpo_core_inicio_mapa_tu_js() {
	return base64_encode( (string) wp_json_encode( tpo_core_inicio_mapa_tu() ) ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode -- solo protege el JSON del reemplazo de textos.
}

/**
 * Cabecera del tema en la página del formulario: el lema también pasa a tú.
 *
 * @param string $contenido HTML del bloque.
 * @param array  $bloque    Datos del bloque.
 * @return string
 */
function tpo_core_inicio_cabecera_tu( $contenido, $bloque ) {
	if ( 'core/paragraph' !== ( $bloque['blockName'] ?? '' ) || false === strpos( $contenido, 'tpo-cabecera-form' ) ) {
		return $contenido;
	}
	$token = isset( $_GET['f'] ) ? sanitize_key( wp_unslash( $_GET['f'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- el token del enlace es la llave de acceso.
	$ficha = $token ? tpo_core_inicio_ficha_por_token( $token ) : null;
	return ( $ficha && tpo_core_inicio_es_tu( $ficha->ID ) ) ? tpo_core_inicio_tutear( $contenido ) : $contenido;
}
add_filter( 'render_block', 'tpo_core_inicio_cabecera_tu', 10, 2 );
