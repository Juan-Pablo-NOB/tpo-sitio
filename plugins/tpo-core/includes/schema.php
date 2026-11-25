<?php
/**
 * Datos estructurados del negocio (ProfessionalService) en la portada.
 *
 * Los datos salen de Ajustes → TPO Core. Con Rank Math activo se suman a su grafo
 * (filtro rank_math/json_ld): un solo bloque JSON-LD, sin repetir la Organization que
 * Rank Math ya publica. Sin Rank Math se imprimen aparte.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nodo ProfessionalService armado con los ajustes. Los campos vacíos no se incluyen.
 *
 * @return array
 */
function tpo_core_nodo_servicio() {
	$ajustes = tpo_core_ajuste();
	$inicio  = home_url( '/' );

	$nodo = array(
		'@type'       => 'ProfessionalService',
		'@id'         => $inicio . '#servicio',
		'name'        => $ajustes['nombre'] ? $ajustes['nombre'] : get_bloginfo( 'name' ),
		'url'         => $inicio,
		'description' => $ajustes['descripcion'],
		'serviceType' => $ajustes['tipo_servicio'],
		'telephone'   => $ajustes['whatsapp'] ? '+' . $ajustes['whatsapp'] : '',
		'email'       => $ajustes['correo'],
		'founder'     => array( '@id' => $inicio . '#person' ),
	);

	$direccion = array_filter(
		array(
			'addressLocality' => $ajustes['localidad'],
			'addressRegion'   => $ajustes['region'],
			'addressCountry'  => $ajustes['pais'],
		)
	);
	if ( $direccion ) {
		$nodo['address'] = array_merge( array( '@type' => 'PostalAddress' ), $direccion );
	}

	$areas = tpo_core_lineas( $ajustes['areas'] );
	if ( $areas ) {
		$nodo['areaServed'] = array_map(
			static fn( $pais ) => array(
				'@type' => 'Country',
				'name'  => $pais,
			),
			$areas
		);
	}

	$redes = tpo_core_lineas( $ajustes['redes'] );
	if ( $redes ) {
		$nodo['sameAs'] = $redes;
	}

	// Cada línea: "Nombre | Descripción | URL".
	$ofertas = array();
	foreach ( tpo_core_lineas( $ajustes['servicios'] ) as $linea ) {
		$partes   = array_map( 'trim', explode( '|', $linea ) );
		$servicio = array_filter(
			array(
				'@type'       => 'Service',
				'name'        => $partes[0] ?? '',
				'description' => $partes[1] ?? '',
				'url'         => $partes[2] ?? '',
			)
		);
		$ofertas[] = array(
			'@type'       => 'Offer',
			'itemOffered' => $servicio,
		);
	}
	if ( $ofertas ) {
		$nodo['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => $ajustes['tipo_servicio'] ? $ajustes['tipo_servicio'] : __( 'Servicios', 'tpo-core' ),
			'itemListElement' => $ofertas,
		);
	}

	$logo = get_site_icon_url( 512 );
	if ( $logo ) {
		$nodo['image'] = $logo;
	}

	// Quita los textos vacíos (descripción, teléfono…) para no publicar campos en blanco.
	$nodo = array_filter( $nodo, static fn( $valor ) => '' !== $valor );

	/**
	 * Permite ajustar el nodo sin tocar el plugin.
	 *
	 * @param array $nodo Datos del ProfessionalService.
	 */
	return apply_filters( 'tpo_core_schema_servicio', $nodo );
}

/**
 * Con Rank Math: agrega el nodo a su grafo, solo en la portada y si está activado.
 *
 * @param array $datos Nodos del grafo de Rank Math.
 * @return array
 */
function tpo_core_schema_rank_math( $datos ) {
	if ( is_front_page() && tpo_core_ajuste( 'schema_activo' ) ) {
		$datos['ProfessionalService'] = tpo_core_nodo_servicio();
	}
	return $datos;
}
add_filter( 'rank_math/json_ld', 'tpo_core_schema_rank_math', 99 );

/**
 * Sin Rank Math (por ejemplo en Local): imprime el nodo en un bloque propio.
 */
function tpo_core_schema_sin_rank_math() {
	if ( defined( 'RANK_MATH_VERSION' ) || ! is_front_page() || ! tpo_core_ajuste( 'schema_activo' ) ) {
		return;
	}

	$nodo = array_merge( array( '@context' => 'https://schema.org' ), tpo_core_nodo_servicio() );
	unset( $nodo['founder'] ); // Sin Rank Math no existe el nodo #person al que apunta.

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $nodo, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
	);
}
add_action( 'wp_head', 'tpo_core_schema_sin_rank_math', 30 );
