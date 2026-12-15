<?php
/**
 * Consultas sobre la tabla de eventos para el panel y el informe.
 *
 * Todas reciben un rango de fechas (Y-m-d, ambos incluidos) y devuelven totales.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos que cuentan como contacto (alguien intentó comunicarse).
 *
 * @return string[]
 */
function tpoe_tipos_contacto() {
	return array( 'whatsapp', 'llamar', 'email', 'form_envio' );
}

/**
 * Nombre de cada tipo de evento, en plural, para mostrar.
 *
 * @param string $tipo Tipo.
 * @return string
 */
function tpoe_nombre_tipo( $tipo ) {
	$nombres = array(
		'whatsapp'      => __( 'WhatsApp', 'tpo-estadisticas' ),
		'llamar'        => __( 'Llamadas', 'tpo-estadisticas' ),
		'email'         => __( 'Emails', 'tpo-estadisticas' ),
		'form_envio'    => __( 'Formularios enviados', 'tpo-estadisticas' ),
		'form_abandono' => __( 'Formularios abandonados', 'tpo-estadisticas' ),
		'boton'         => __( 'Botones', 'tpo-estadisticas' ),
		'red'           => __( 'Redes sociales', 'tpo-estadisticas' ),
		'mapa'          => __( 'Cómo llegar', 'tpo-estadisticas' ),
		'descarga'      => __( 'Descargas', 'tpo-estadisticas' ),
		'vista'         => __( 'Páginas vistas', 'tpo-estadisticas' ),
		'entrada'       => __( 'Visitas', 'tpo-estadisticas' ),
		'campania'      => __( 'Campañas', 'tpo-estadisticas' ),
		'404'           => __( 'Páginas no encontradas', 'tpo-estadisticas' ),
		'lectura'       => __( 'Lectura', 'tpo-estadisticas' ),
		'copia'         => __( 'Copiaron tu teléfono o correo', 'tpo-estadisticas' ),
		'salida'        => __( 'Enlaces a otras webs', 'tpo-estadisticas' ),
		'tiempo'        => __( 'Tiempo en la página', 'tpo-estadisticas' ),
	);

	return $nombres[ $tipo ] ?? $tipo;
}

/**
 * Tramos de tiempo en la página: clave → nombre y segundos que representa (el punto medio del tramo,
 * para calcular un promedio aproximado sin guardar tiempos individuales).
 *
 * @return array<string, array{nombre: string, corto: string, segundos: int}>
 */
function tpoe_tramos_tiempo() {
	return array(
		'0-10'    => array(
			'nombre'   => __( 'Menos de 10 s', 'tpo-estadisticas' ),
			'corto'    => __( '< 10 s', 'tpo-estadisticas' ),
			'segundos' => 5,
		),
		'10-30'   => array(
			'nombre'   => __( '10 a 30 s', 'tpo-estadisticas' ),
			'corto'    => __( '10–30 s', 'tpo-estadisticas' ),
			'segundos' => 20,
		),
		'30-60'   => array(
			'nombre'   => __( '30 s a 1 min', 'tpo-estadisticas' ),
			'corto'    => __( '30–60 s', 'tpo-estadisticas' ),
			'segundos' => 45,
		),
		'60-180'  => array(
			'nombre'   => __( '1 a 3 min', 'tpo-estadisticas' ),
			'corto'    => __( '1–3 min', 'tpo-estadisticas' ),
			'segundos' => 120,
		),
		'180-600' => array(
			'nombre'   => __( '3 a 10 min', 'tpo-estadisticas' ),
			'corto'    => __( '3–10 min', 'tpo-estadisticas' ),
			'segundos' => 360,
		),
		'600+'    => array(
			'nombre'   => __( 'Más de 10 min', 'tpo-estadisticas' ),
			'corto'    => __( '+10 min', 'tpo-estadisticas' ),
			'segundos' => 720,
		),
	);
}

/**
 * Tiempo medio aproximado a partir de los totales por tramo.
 *
 * @param array<string, int> $por_tramo Tramo → cantidad.
 * @return int|null Segundos, o null si no hay datos.
 */
function tpoe_tiempo_medio( $por_tramo ) {
	$tramos   = tpoe_tramos_tiempo();
	$cantidad = 0;
	$segundos = 0;
	foreach ( $por_tramo as $tramo => $n ) {
		if ( isset( $tramos[ $tramo ] ) ) {
			$cantidad += (int) $n;
			$segundos += (int) $n * $tramos[ $tramo ]['segundos'];
		}
	}

	return $cantidad > 0 ? (int) round( $segundos / $cantidad ) : null;
}

/**
 * Duración legible: «45 s», «1 min 20 s».
 *
 * @param int|null $segundos Segundos.
 * @return string
 */
function tpoe_duracion( $segundos ) {
	if ( null === $segundos ) {
		return '—';
	}
	if ( $segundos < 60 ) {
		/* translators: %d: segundos. */
		return sprintf( __( '%d s', 'tpo-estadisticas' ), $segundos );
	}

	$minutos = intdiv( $segundos, 60 );
	$resto   = $segundos % 60;

	return $resto
		/* translators: 1: minutos, 2: segundos. */
		? sprintf( __( '%1$d min %2$d s', 'tpo-estadisticas' ), $minutos, $resto )
		/* translators: %d: minutos. */
		: sprintf( __( '%d min', 'tpo-estadisticas' ), $minutos );
}

/**
 * Totales agrupados por dos columnas a la vez (por ejemplo, botón y página).
 *
 * @param string[] $tipos  Tipos de evento.
 * @param string   $desde  Fecha inicial.
 * @param string   $hasta  Fecha final.
 * @param string   $campo1 Primera columna.
 * @param string   $campo2 Segunda columna.
 * @param int      $limite Máximo de filas (0 = todas).
 * @return array<int, array{a: string, b: string, n: int}>
 */
function tpoe_agrupar_doble( $tipos, $desde, $hasta, $campo1, $campo2, $limite = 0 ) {
	global $wpdb;

	$campos = array( 'detalle', 'objeto', 'dispositivo', 'pais', 'tipo' );
	$tipos  = array_values( (array) $tipos );
	if ( ! in_array( $campo1, $campos, true ) || ! in_array( $campo2, $campos, true ) || ! $tipos ) {
		return array();
	}

	$tabla   = tpoe_tabla();
	$tope    = $limite > 0 ? ' LIMIT ' . (int) $limite : '';
	$valores = array_merge( $tipos, array( $desde, $hasta ) );

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- Tabla, columnas y tope salen de listas cerradas; los marcadores se arman según la cantidad de tipos.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Tabla propia.
	$filas = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT {$campo1} AS a, {$campo2} AS b, SUM(total) AS n FROM {$tabla}
			WHERE tipo IN (" . tpoe_marcadores( $tipos ) . ") AND dia BETWEEN %s AND %s
			GROUP BY {$campo1}, {$campo2} ORDER BY n DESC{$tope}",
			$valores
		),
		ARRAY_A
	);
	// phpcs:enable

	$resultado = array();
	foreach ( (array) $filas as $fila ) {
		$resultado[] = array(
			'a' => (string) $fila['a'],
			'b' => (string) $fila['b'],
			'n' => (int) $fila['n'],
		);
	}

	return $resultado;
}

/**
 * Lista de marcadores %s para usar con IN ().
 *
 * @param array $valores Valores.
 * @return string
 */
function tpoe_marcadores( $valores ) {
	return implode( ', ', array_fill( 0, count( $valores ), '%s' ) );
}

/**
 * Total por tipo en el rango.
 *
 * @param string $desde Fecha inicial.
 * @param string $hasta Fecha final.
 * @return array<string, int> Tipo → total.
 */
function tpoe_totales( $desde, $hasta ) {
	global $wpdb;

	$tabla = tpoe_tabla();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Tabla propia; los datos cambian a cada visita.
	$filas = $wpdb->get_results(
		// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- El nombre de la tabla sale de $wpdb->prefix.
		$wpdb->prepare( "SELECT tipo, SUM(total) AS n FROM {$tabla} WHERE dia BETWEEN %s AND %s GROUP BY tipo", $desde, $hasta ),
		ARRAY_A
	);

	$totales = array();
	foreach ( (array) $filas as $fila ) {
		$totales[ $fila['tipo'] ] = (int) $fila['n'];
	}

	return $totales;
}

/**
 * Agrupa los totales de uno o varios tipos por una columna.
 *
 * @param string[] $tipos  Tipos de evento.
 * @param string   $desde  Fecha inicial.
 * @param string   $hasta  Fecha final.
 * @param string   $campo  Columna: dia, hora, detalle, objeto, dispositivo, pais o tipo.
 * @param int      $limite Máximo de filas (0 = todas), ordenadas de mayor a menor.
 * @return array<string, int> Valor de la columna → total.
 */
function tpoe_agrupar( $tipos, $desde, $hasta, $campo, $limite = 0 ) {
	global $wpdb;

	$campos = array( 'dia', 'hora', 'detalle', 'objeto', 'dispositivo', 'pais', 'tipo' );
	$tipos  = array_values( (array) $tipos );
	if ( ! in_array( $campo, $campos, true ) || ! $tipos ) {
		return array();
	}

	$tabla   = tpoe_tabla();
	$orden   = in_array( $campo, array( 'dia', 'hora' ), true ) ? "{$campo} ASC" : 'n DESC';
	$tope    = $limite > 0 ? ' LIMIT ' . (int) $limite : '';
	$valores = array_merge( $tipos, array( $desde, $hasta ) );

	// phpcs:disable WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.PreparedSQL.NotPrepared, WordPress.DB.PreparedSQLPlaceholders.UnfinishedPrepare, WordPress.DB.PreparedSQLPlaceholders.ReplacementsWrongNumber -- Tabla, columna, orden y tope salen de listas cerradas; los marcadores se arman según la cantidad de tipos.
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Tabla propia.
	$filas = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT {$campo} AS valor, SUM(total) AS n FROM {$tabla}
			WHERE tipo IN (" . tpoe_marcadores( $tipos ) . ") AND dia BETWEEN %s AND %s
			GROUP BY {$campo} ORDER BY {$orden}{$tope}",
			$valores
		),
		ARRAY_A
	);
	// phpcs:enable

	$resultado = array();
	foreach ( (array) $filas as $fila ) {
		$resultado[ (string) $fila['valor'] ] = (int) $fila['n'];
	}

	return $resultado;
}

/**
 * Totales por página y tipo de lectura, para el porcentaje que llega a la mitad y al final.
 *
 * @param string $desde Fecha inicial.
 * @param string $hasta Fecha final.
 * @return array<string, array{vistas: int, 50: int, 100: int, tiempo: array<string, int>}>
 */
function tpoe_lectura_por_pagina( $desde, $hasta ) {
	global $wpdb;

	$tabla = tpoe_tabla();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Tabla propia.
	$filas = $wpdb->get_results(
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- El nombre de la tabla sale de $wpdb->prefix.
			"SELECT objeto, tipo, detalle, SUM(total) AS n FROM {$tabla}
			WHERE tipo IN ('vista', 'lectura', 'tiempo') AND dia BETWEEN %s AND %s
			GROUP BY objeto, tipo, detalle",
			$desde,
			$hasta
		),
		ARRAY_A
	);

	$paginas = array();
	foreach ( (array) $filas as $fila ) {
		$objeto = $fila['objeto'];
		if ( ! isset( $paginas[ $objeto ] ) ) {
			$paginas[ $objeto ] = array(
				'vistas' => 0,
				'50'     => 0,
				'100'    => 0,
				'tiempo' => array(),
			);
		}

		if ( 'vista' === $fila['tipo'] ) {
			$paginas[ $objeto ]['vistas'] += (int) $fila['n'];
		} elseif ( 'tiempo' === $fila['tipo'] ) {
			$paginas[ $objeto ]['tiempo'][ $fila['detalle'] ] = ( $paginas[ $objeto ]['tiempo'][ $fila['detalle'] ] ?? 0 ) + (int) $fila['n'];
		} elseif ( isset( $paginas[ $objeto ][ $fila['detalle'] ] ) ) {
			$paginas[ $objeto ][ $fila['detalle'] ] += (int) $fila['n'];
		}
	}

	// Solo páginas con lectura o tiempo medidos, ordenadas por vistas.
	$paginas = array_filter(
		$paginas,
		static function ( $p ) {
			return $p['50'] > 0 || $p['100'] > 0 || $p['tiempo'];
		}
	);
	uasort(
		$paginas,
		static function ( $a, $b ) {
			return $b['vistas'] <=> $a['vistas'];
		}
	);

	return $paginas;
}

/**
 * Totales por día de la semana (1 = lunes … 7 = domingo).
 *
 * @param string[] $tipos Tipos.
 * @param string   $desde Fecha inicial.
 * @param string   $hasta Fecha final.
 * @return array<int, int>
 */
function tpoe_por_dia_semana( $tipos, $desde, $hasta ) {
	$semana = array_fill( 1, 7, 0 );
	foreach ( tpoe_agrupar( $tipos, $desde, $hasta, 'dia' ) as $dia => $n ) {
		$semana[ (int) gmdate( 'N', strtotime( $dia . ' 12:00:00 UTC' ) ) ] += $n;
	}

	return $semana;
}

/**
 * Serie diaria completa (los días sin datos van en cero).
 *
 * @param string[] $tipos Tipos.
 * @param string   $desde Fecha inicial.
 * @param string   $hasta Fecha final.
 * @return array<string, int> Fecha → total.
 */
function tpoe_serie_diaria( $tipos, $desde, $hasta ) {
	$datos = tpoe_agrupar( $tipos, $desde, $hasta, 'dia' );
	$serie = array();

	$dia = new DateTimeImmutable( $desde );
	$fin = new DateTimeImmutable( $hasta );
	while ( $dia <= $fin ) {
		$clave           = $dia->format( 'Y-m-d' );
		$serie[ $clave ] = $datos[ $clave ] ?? 0;
		$dia             = $dia->modify( '+1 day' );
	}

	return $serie;
}

/**
 * Nombre legible de una página guardada como «p:ID» o como ruta.
 *
 * @param string $objeto Valor de la columna objeto.
 * @return array{titulo: string, url: string}
 */
function tpoe_pagina( $objeto ) {
	if ( 0 === strpos( $objeto, 'p:' ) ) {
		$id     = (int) substr( $objeto, 2 );
		$titulo = get_the_title( $id );

		if ( (int) get_option( 'page_on_front' ) === $id ) {
			$titulo = __( 'Inicio', 'tpo-estadisticas' );
		}

		return array(
			'titulo' => '' !== $titulo ? $titulo : sprintf( '#%d', $id ),
			'url'    => (string) get_permalink( $id ),
		);
	}

	if ( '' === $objeto ) {
		return array(
			'titulo' => __( '(sin página)', 'tpo-estadisticas' ),
			'url'    => '',
		);
	}

	return array(
		'titulo' => '/' === $objeto ? __( 'Inicio', 'tpo-estadisticas' ) : $objeto,
		'url'    => home_url( $objeto ),
	);
}

/**
 * Nombre legible de un origen («buscador:google» → «Google»).
 *
 * @param string $origen Origen guardado.
 * @return array{grupo: string, nombre: string}
 */
function tpoe_origen( $origen ) {
	$grupos  = array(
		'directo'  => __( 'Directo', 'tpo-estadisticas' ),
		'buscador' => __( 'Buscadores', 'tpo-estadisticas' ),
		'red'      => __( 'Redes sociales', 'tpo-estadisticas' ),
		'ia'       => __( 'Asistentes de IA', 'tpo-estadisticas' ),
		'email'    => __( 'Correo electrónico', 'tpo-estadisticas' ),
		'web'      => __( 'Otras webs', 'tpo-estadisticas' ),
	);
	$nombres = array(
		'google'     => 'Google',
		'bing'       => 'Bing',
		'duckduckgo' => 'DuckDuckGo',
		'yahoo'      => 'Yahoo',
		'ecosia'     => 'Ecosia',
		'brave'      => 'Brave',
		'yandex'     => 'Yandex',
		'instagram'  => 'Instagram',
		'facebook'   => 'Facebook',
		'linkedin'   => 'LinkedIn',
		'tiktok'     => 'TikTok',
		'youtube'    => 'YouTube',
		'x'          => 'X (Twitter)',
		'whatsapp'   => 'WhatsApp',
		'threads'    => 'Threads',
		'pinterest'  => 'Pinterest',
		'chatgpt'    => 'ChatGPT',
		'perplexity' => 'Perplexity',
		'gemini'     => 'Gemini',
		'copilot'    => 'Copilot',
		'claude'     => 'Claude',
		'webmail'    => __( 'Correo web', 'tpo-estadisticas' ),
	);

	$partes = explode( ':', $origen, 2 );
	$grupo  = $partes[0];
	$nombre = $partes[1] ?? '';

	return array(
		'grupo'  => $grupos[ $grupo ] ?? $grupos['web'],
		'nombre' => '' === $nombre ? ( $grupos[ $grupo ] ?? $origen ) : ( $nombres[ $nombre ] ?? $nombre ),
	);
}

/**
 * Nombre de un país a partir de su código.
 *
 * @param string $codigo Código ISO de dos letras.
 * @return string
 */
function tpoe_nombre_pais( $codigo ) {
	if ( '' === $codigo ) {
		return __( 'Sin dato', 'tpo-estadisticas' );
	}

	if ( class_exists( 'Locale' ) ) {
		$nombre = Locale::getDisplayRegion( '-' . $codigo, get_user_locale() );
		if ( $nombre && $nombre !== $codigo ) {
			return $nombre;
		}
	}

	return $codigo;
}

/**
 * Variación porcentual entre dos totales, o null si no hay base para comparar.
 *
 * @param int $actual   Total actual.
 * @param int $anterior Total del período anterior.
 * @return int|null
 */
function tpoe_variacion( $actual, $anterior ) {
	if ( $anterior <= 0 ) {
		return null;
	}

	return (int) round( ( $actual - $anterior ) / $anterior * 100 );
}
