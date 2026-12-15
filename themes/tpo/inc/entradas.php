<?php
/**
 * Entradas del blog: índice de contenidos (con anclas en los h2) y tiempo de lectura.
 *
 * El índice y las anclas salen del mismo lugar (los <h2> del contenido, en orden),
 * así los enlaces del índice siempre coinciden con los id que se agregan al texto.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Lista los títulos h2 de un contenido con su ancla.
 *
 * @param string $contenido HTML del contenido (guardado o ya renderizado).
 * @return array<int, array{texto: string, id: string}>
 */
function tpo_titulos_h2( $contenido ) {
	$titulos = array();
	$usados  = array();

	if ( ! preg_match_all( '#<h2\b([^>]*)>(.*?)</h2>#is', (string) $contenido, $coincidencias, PREG_SET_ORDER ) ) {
		return $titulos;
	}

	foreach ( $coincidencias as $h2 ) {
		$texto = trim( wp_strip_all_tags( $h2[2] ) );
		if ( '' === $texto ) {
			continue;
		}

		// Si el título ya tiene un id (ancla puesta en el editor), se respeta.
		if ( preg_match( '#\bid=["\']([^"\']+)["\']#i', $h2[1], $id_existente ) ) {
			$id = $id_existente[1];
		} else {
			$id   = sanitize_title( $texto );
			$base = $id;
			$n    = 2;
			while ( isset( $usados[ $id ] ) ) {
				$id = $base . '-' . ( $n++ );
			}
		}

		$usados[ $id ] = true;
		$titulos[]     = array(
			'texto' => $texto,
			'id'    => $id,
		);
	}

	return $titulos;
}

/**
 * Agrega el id a cada h2 del contenido de las entradas para que el índice pueda enlazarlos.
 *
 * @param string $contenido Contenido ya renderizado.
 * @return string
 */
function tpo_anclas_h2( $contenido ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $contenido;
	}

	$titulos = tpo_titulos_h2( $contenido );
	$i       = 0;

	return preg_replace_callback(
		'#<h2\b([^>]*)>#i',
		static function ( $etiqueta ) use ( $titulos, &$i ) {
			// Mismo criterio que tpo_titulos_h2(): los h2 vacíos no cuentan.
			if ( ! isset( $titulos[ $i ] ) ) {
				return $etiqueta[0];
			}
			$id = $titulos[ $i ]['id'];
			++$i;
			if ( preg_match( '#\bid=#i', $etiqueta[1] ) ) {
				return $etiqueta[0];
			}
			return '<h2 id="' . esc_attr( $id ) . '"' . $etiqueta[1] . '>';
		},
		$contenido
	);
}
add_filter( 'the_content', 'tpo_anclas_h2', 20 );

/**
 * Minutos de lectura estimados (200 palabras por minuto, mínimo 1).
 *
 * @param int $post_id ID de la entrada.
 * @return int
 */
function tpo_minutos_lectura( $post_id ) {
	$texto    = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ) );
	$palabras = count( preg_split( '/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY ) );

	return max( 1, (int) ceil( $palabras / 200 ) );
}

/**
 * Rank Math: el índice "En este artículo" de las entradas lo dibuja el tema (bloque tpo/indice),
 * así que su prueba "usar tabla de contenidos" debe darlo por cumplido sin agregar su bloque
 * (habría dos índices). Rank Math reconoce el índice por un plugin activo: se registra TPO Core,
 * que va siempre junto a este tema.
 *
 * @param array $plugins Plugins de índice que reconoce Rank Math (ruta => nombre).
 * @return array
 */
function tpo_rank_math_indice( $plugins ) {
	$plugins['tpo-core/tpo-core.php'] = 'TPO (índice del tema)';
	return $plugins;
}
add_filter( 'rank_math/researches/toc_plugins', 'tpo_rank_math_indice' );
