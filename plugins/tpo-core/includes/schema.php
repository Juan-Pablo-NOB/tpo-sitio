<?php
/**
 * Datos estructurados del negocio (ProfessionalService u Organization) y de cada servicio.
 *
 * Los datos salen de Ajustes → TPO Core. Con Rank Math activo se suman a su grafo
 * (filtro rank_math/json_ld) o al de TPO SEO (tpo_seo_json_ld): un solo bloque JSON-LD. Si el negocio es Organization, los
 * datos se agregan a la Organization que Rank Math ya publica, en lugar de repetirla.
 * Sin Rank Math se imprimen aparte.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fundador como persona propia (nombre y página), o vacío si no está cargado.
 *
 * @return array
 */
function tpo_core_nodo_fundador() {
	$ajustes = tpo_core_ajuste();
	if ( '' === $ajustes['fundador'] ) {
		return array();
	}

	return array_filter(
		array(
			'@type' => 'Person',
			'@id'   => home_url( '/' ) . '#fundador',
			'name'  => $ajustes['fundador'],
			'url'   => $ajustes['fundador_url'],
		)
	);
}

/**
 * Servicio de la página actual: la línea de Ajustes → Servicios cuya dirección coincide.
 *
 * @return array Nodo Service, o vacío si la página no es de servicio.
 */
function tpo_core_nodo_servicio_pagina() {
	if ( ! is_page() ) {
		return array();
	}

	$actual  = untrailingslashit( (string) get_permalink() );
	$ajustes = tpo_core_ajuste();

	foreach ( tpo_core_lineas( $ajustes['servicios'] ) as $linea ) {
		$partes = array_map( 'trim', explode( '|', $linea ) );
		if ( empty( $partes[2] ) || untrailingslashit( $partes[2] ) !== $actual ) {
			continue;
		}

		$nodo = array(
			'@type'       => 'Service',
			'@id'         => get_permalink() . '#service',
			'name'        => $partes[0],
			'description' => $partes[1] ?? '',
			'url'         => get_permalink(),
			'serviceType' => $ajustes['tipo_servicio'],
		);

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

		/**
		 * Permite ajustar el nodo de servicio sin tocar el plugin.
		 *
		 * @param array $nodo Datos del Service.
		 */
		return apply_filters( 'tpo_core_schema_servicio_pagina', array_filter( $nodo ) );
	}

	return array();
}

/**
 * Nodo ProfessionalService armado con los ajustes. Los campos vacíos no se incluyen.
 *
 * @return array
 */
function tpo_core_nodo_servicio() {
	$ajustes = tpo_core_ajuste();
	$inicio  = home_url( '/' );

	// Con calle: negocio local (ProfessionalService). Sin calle (trabajo desde casa o remoto):
	// Organization, porque Google exige la calle a todo LocalBusiness y marcaría el dato como inválido.
	$es_local = '' !== $ajustes['calle'];

	$nodo = array(
		'@type'       => $es_local ? 'ProfessionalService' : 'Organization',
		'@id'         => $inicio . '#servicio',
		'name'        => $ajustes['nombre'] ? $ajustes['nombre'] : get_bloginfo( 'name' ),
		'url'         => $inicio,
		'description' => $ajustes['descripcion'],
		// serviceType solo existe en los negocios locales; en Organization no es válido.
		'serviceType' => $es_local ? $ajustes['tipo_servicio'] : '',
		'telephone'   => $ajustes['whatsapp'] ? '+' . $ajustes['whatsapp'] : '',
		'email'       => $ajustes['correo'],
		'founder'     => tpo_core_nodo_fundador(),
	);

	$direccion = array_filter(
		array(
			'streetAddress'   => $ajustes['calle'],
			'postalCode'      => $ajustes['codigo_postal'],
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
		$partes    = array_map( 'trim', explode( '|', $linea ) );
		$servicio  = array_filter(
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

	// Quita los textos y listas vacíos para no publicar campos en blanco.
	$nodo = array_filter( $nodo, static fn( $valor ) => '' !== $valor && array() !== $valor );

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
	if ( ! tpo_core_ajuste( 'schema_activo' ) ) {
		return $datos;
	}

	$inicio  = home_url( '/' );
	$editora = $datos['publisher'] ?? array();
	$es_org  = isset( $editora['@type'] ) && in_array( 'Organization', (array) $editora['@type'], true );

	if ( is_front_page() ) {
		$nodo = tpo_core_nodo_servicio();

		if ( 'Organization' === $nodo['@type'] && $es_org ) {
			// Completa la Organization de Rank Math (mismo @id) en lugar de publicar otra.
			unset( $nodo['@id'], $nodo['@type'] );
			$datos['publisher'] = array_merge( $editora, $nodo );
		} else {
			$datos['ProfessionalService'] = $nodo;
		}
	}

	$servicio = tpo_core_nodo_servicio_pagina();
	if ( $servicio ) {
		// El prestador es la Organization de Rank Math si existe; si no, el nodo propio.
		$servicio['provider'] = array( '@id' => $es_org && ! empty( $editora['@id'] ) ? $editora['@id'] : $inicio . '#servicio' );

		// Si la página ya tiene un Service cargado en Rank Math, se completa ese (solo los datos
		// que le faltan) en lugar de publicar un segundo Service.
		$existente = null;
		foreach ( $datos as $clave => $nodo ) {
			if ( is_array( $nodo ) && isset( $nodo['@type'] ) && in_array( 'Service', (array) $nodo['@type'], true ) ) {
				$existente = $clave;
				break;
			}
		}

		if ( null !== $existente ) {
			unset( $servicio['@id'], $servicio['@type'], $servicio['name'], $servicio['description'], $servicio['serviceType'] );
			$datos[ $existente ] = array_merge( $servicio, $datos[ $existente ] );
		} else {
			$datos['TPOServicio'] = $servicio;
		}
	}

	return $datos;
}
add_filter( 'rank_math/json_ld', 'tpo_core_schema_rank_math', 99 );
add_filter( 'tpo_seo_json_ld', 'tpo_core_schema_rank_math', 99 );

/**
 * Con TPO SEO: el autor de las entradas es el mismo nodo que el fundador (si coinciden los nombres).
 *
 * @param string $id      Identificador por defecto.
 * @param int    $user_id ID del usuario.
 * @return string
 */
function tpo_core_autor_fundador( $id, $user_id ) {
	$autor    = get_userdata( $user_id );
	$fundador = tpo_core_ajuste( 'fundador' );

	if ( $autor && '' !== $fundador && $autor->display_name === $fundador ) {
		return home_url( '/' ) . '#fundador';
	}

	return $id;
}
add_filter( 'tpo_seo_id_autor', 'tpo_core_autor_fundador', 10, 2 );

/**
 * Sin Rank Math ni TPO SEO (por ejemplo en Local): imprime el nodo en un bloque propio.
 */
function tpo_core_schema_sin_rank_math() {
	if ( defined( 'RANK_MATH_VERSION' ) || defined( 'TPO_SEO_VERSION' ) || ! is_front_page() || ! tpo_core_ajuste( 'schema_activo' ) ) {
		return;
	}

	$nodo = array_merge( array( '@context' => 'https://schema.org' ), tpo_core_nodo_servicio() );

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $nodo, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG )
	);
}
add_action( 'wp_head', 'tpo_core_schema_sin_rank_math', 30 );

/**
 * Corrige og:image:type cuando la imagen social es WebP (Rank Math a veces informa image/png).
 * El tipo se deduce de la extensión del archivo.
 *
 * @param string $tipo Tipo MIME que calculó Rank Math.
 * @return string
 */
function tpo_core_tipo_imagen_social( $tipo ) {
	// Imagen social en orden de prioridad: la de Rank Math en la página, la destacada
	// y, por último, la imagen OpenGraph por defecto de Rank Math (ajustes globales).
	$id     = (int) get_queried_object_id();
	$imagen = (string) get_post_meta( $id, 'rank_math_facebook_image', true );
	if ( '' === $imagen && $id ) {
		$imagen = (string) get_the_post_thumbnail_url( $id, 'full' );
	}
	if ( '' === $imagen ) {
		$ajustes = get_option( 'rank-math-options-titles', array() );
		$imagen  = is_array( $ajustes ) && ! empty( $ajustes['open_graph_image'] ) ? (string) $ajustes['open_graph_image'] : '';
	}
	if ( '' === $imagen ) {
		return $tipo;
	}
	$tipos = array(
		'webp' => 'image/webp',
		'avif' => 'image/avif',
		'png'  => 'image/png',
		'jpg'  => 'image/jpeg',
		'jpeg' => 'image/jpeg',
	);
	$ext   = strtolower( (string) pathinfo( (string) wp_parse_url( $imagen, PHP_URL_PATH ), PATHINFO_EXTENSION ) );

	return $tipos[ $ext ] ?? $tipo;
}
add_filter( 'rank_math/opengraph/facebook/og_image_type', 'tpo_core_tipo_imagen_social' );
