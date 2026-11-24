<?php
/**
 * Datos estructurados del negocio (ProfessionalService) en la portada.
 *
 * Con Rank Math activo se suma a su grafo (filtro rank_math/json_ld): un solo bloque JSON-LD,
 * sin repetir la Organization que Rank Math ya publica. Sin Rank Math se imprime aparte.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Nodo ProfessionalService con los datos del negocio.
 *
 * @return array
 */
function tpo_core_nodo_servicio() {
	$inicio = home_url( '/' );

	$nodo = array(
		'@type'           => 'ProfessionalService',
		'@id'             => $inicio . '#servicio',
		'name'            => 'Tu Profesión Online',
		'url'             => $inicio,
		'description'     => __( 'Desarrollo de sitios web profesionales para emprendedores, profesionales y negocios que quieren tener presencia online y atraer clientes.', 'tpo-core' ),
		'serviceType'     => __( 'Desarrollo de sitios web', 'tpo-core' ),
		'telephone'       => '+' . TPO_CORE_WHATSAPP,
		'email'           => TPO_CORE_CORREO,
		'address'         => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Roquetas de Mar',
			'addressRegion'   => 'Almería',
			'addressCountry'  => 'ES',
		),
		'areaServed'      => array(
			array(
				'@type' => 'Country',
				'name'  => 'España',
			),
			array(
				'@type' => 'Country',
				'name'  => 'Argentina',
			),
			array(
				'@type' => 'Country',
				'name'  => 'México',
			),
		),
		'founder'         => array( '@id' => $inicio . '#person' ),
		'sameAs'          => array(
			'https://www.instagram.com/tuprofesiononline_ok/',
			'https://www.linkedin.com/in/juan-pablo-righi-9bb3583b7/',
		),
		'hasOfferCatalog' => array(
			'@type'           => 'OfferCatalog',
			'name'            => __( 'Servicios de desarrollo web', 'tpo-core' ),
			'itemListElement' => array(
				array(
					'@type'       => 'Offer',
					'itemOffered' => array(
						'@type'       => 'Service',
						'name'        => __( 'Web estratégica', 'tpo-core' ),
						'description' => __( 'Una base web clara y funcional para empezar bien.', 'tpo-core' ),
						'url'         => home_url( '/servicios/web-estrategica/' ),
					),
				),
				array(
					'@type'       => 'Offer',
					'itemOffered' => array(
						'@type'       => 'Service',
						'name'        => __( 'Web con estructura', 'tpo-core' ),
						'description' => __( 'Orden, confianza y profesionalismo para comunicar más.', 'tpo-core' ),
						'url'         => home_url( '/servicios/web-con-estructura/' ),
					),
				),
			),
		),
	);

	$logo = get_site_icon_url( 512 );
	if ( $logo ) {
		$nodo['image'] = $logo;
	}

	/**
	 * Permite ajustar el nodo sin tocar el plugin.
	 *
	 * @param array $nodo Datos del ProfessionalService.
	 */
	return apply_filters( 'tpo_core_schema_servicio', $nodo );
}

/**
 * Con Rank Math: agrega el nodo a su grafo, solo en la portada.
 *
 * @param array $datos Nodos del grafo de Rank Math.
 * @return array
 */
function tpo_core_schema_rank_math( $datos ) {
	if ( is_front_page() ) {
		$datos['ProfessionalService'] = tpo_core_nodo_servicio();
	}
	return $datos;
}
add_filter( 'rank_math/json_ld', 'tpo_core_schema_rank_math', 99 );

/**
 * Sin Rank Math (por ejemplo en Local): imprime el nodo en un bloque propio.
 */
function tpo_core_schema_sin_rank_math() {
	if ( defined( 'RANK_MATH_VERSION' ) || ! is_front_page() ) {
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
