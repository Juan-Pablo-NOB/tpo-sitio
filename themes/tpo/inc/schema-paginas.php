<?php
/**
 * Tipo de página en los datos estructurados: Presupuesto como ContactPage
 * y Sobre mí como AboutPage. Funciona con Rank Math y con TPO SEO (filtro tpo_seo_json_ld).
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipo de página según la dirección (las páginas tienen plantilla propia y slug fijo).
 *
 * @return string ContactPage, AboutPage o vacío.
 */
function tpo_tipo_pagina_actual() {
	if ( is_page( 'presupuesto-de-pagina-web' ) ) {
		return 'ContactPage';
	}
	if ( is_page( 'desarrollador-web-freelance' ) ) {
		return 'AboutPage';
	}
	return '';
}

/**
 * Ajusta el grafo de Rank Math: cambia el tipo del nodo WebPage o, si no existe, lo crea.
 * En Presupuesto además quita cualquier Service: los servicios están en sus propias páginas.
 *
 * @param array $datos Nodos del grafo de Rank Math.
 * @return array
 */
function tpo_schema_tipo_pagina( $datos ) {
	$tipo = tpo_tipo_pagina_actual();
	if ( '' === $tipo ) {
		return $datos;
	}

	$inicio     = home_url( '/' );
	$encontrado = false;

	foreach ( $datos as $clave => $nodo ) {
		if ( ! is_array( $nodo ) || ! isset( $nodo['@type'] ) ) {
			continue;
		}
		$tipos = (array) $nodo['@type'];

		if ( 'ContactPage' === $tipo && in_array( 'Service', $tipos, true ) ) {
			unset( $datos[ $clave ] );
			continue;
		}
		if ( in_array( 'WebPage', $tipos, true ) ) {
			$datos[ $clave ]['@type'] = $tipo;
			$encontrado               = true;
		}
	}

	if ( ! $encontrado ) {
		$datos['TPOPagina'] = array(
			'@type'    => $tipo,
			'@id'      => get_permalink() . '#webpage',
			'url'      => get_permalink(),
			'name'     => wp_get_document_title(),
			'isPartOf' => array( '@id' => $inicio . '#website' ),
			'about'    => array( '@id' => $inicio . '#organization' ),
		);
	}

	return $datos;
}
add_filter( 'rank_math/json_ld', 'tpo_schema_tipo_pagina', 30 );
add_filter( 'tpo_seo_json_ld', 'tpo_schema_tipo_pagina', 30 );
