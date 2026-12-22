<?php
/**
 * Preguntas frecuentes escritas en el contenido → schema FAQPage.
 * Lee el bloque de preguntas que dejó Rank Math (queda guardado como HTML aunque el plugin no esté)
 * y los bloques nativos «Detalles» (core/details): el resumen es la pregunta y el interior, la respuesta.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Recorre los bloques (también los anidados) y junta preguntas y respuestas.
 *
 * @param array $bloques Bloques de parse_blocks().
 * @return array<int, array{0: string, 1: string}>
 */
function tpo_seo_preguntas_de_bloques( $bloques ) {
	$pares = array();
	foreach ( $bloques as $bloque ) {
		$nombre = (string) ( $bloque['blockName'] ?? '' );

		if ( 'rank-math/faq-block' === $nombre ) {
			foreach ( (array) ( $bloque['attrs']['questions'] ?? array() ) as $item ) {
				if ( isset( $item['visible'] ) && ! $item['visible'] ) {
					continue;
				}
				$pares[] = array( wp_strip_all_tags( (string) ( $item['title'] ?? '' ) ), (string) ( $item['content'] ?? '' ) );
			}
		} elseif ( 'core/details' === $nombre && preg_match( '/<summary[^>]*>(.*?)<\/summary>(.*)<\/details>/is', (string) render_block( $bloque ), $m ) ) {
			$pares[] = array( wp_strip_all_tags( $m[1] ), $m[2] );
		}

		if ( ! empty( $bloque['innerBlocks'] ) ) {
			$pares = array_merge( $pares, tpo_seo_preguntas_de_bloques( $bloque['innerBlocks'] ) );
		}
	}

	return $pares;
}

/**
 * Suma el nodo FAQPage si la entrada tiene preguntas en el contenido y nadie lo agregó antes.
 *
 * @param array $datos Nodos del grafo.
 * @return array
 */
function tpo_seo_schema_preguntas_contenido( $datos ) {
	if ( ! is_singular() ) {
		return $datos;
	}
	foreach ( $datos as $nodo ) {
		if ( is_array( $nodo ) && in_array( 'FAQPage', (array) ( $nodo['@type'] ?? array() ), true ) ) {
			return $datos;
		}
	}

	$items = array();
	foreach ( tpo_seo_preguntas_de_bloques( parse_blocks( (string) get_post_field( 'post_content', get_queried_object_id() ) ) ) as $par ) {
		$pregunta  = trim( $par[0] );
		$respuesta = trim(
			wp_kses(
				$par[1],
				array(
					'a'      => array( 'href' => true ),
					'strong' => array(),
					'em'     => array(),
					'br'     => array(),
					'p'      => array(),
					'ul'     => array(),
					'ol'     => array(),
					'li'     => array(),
				)
			)
		);
		if ( '' === $pregunta || '' === wp_strip_all_tags( $respuesta ) ) {
			continue;
		}
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $pregunta,
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $respuesta,
			),
		);
	}

	if ( $items ) {
		$datos['TPOSeoPreguntas'] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => $items,
		);
	}

	return $datos;
}
add_filter( 'tpo_seo_json_ld', 'tpo_seo_schema_preguntas_contenido', 40 );
