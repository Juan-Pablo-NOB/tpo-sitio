<?php
/**
 * Gráficos para el informe por email.
 *
 * Los programas de correo no ejecutan JavaScript ni muestran SVG, así que:
 * las barras se arman con tablas HTML (se ven en todos) y las tortas son imágenes PNG
 * que se dibujan con la librería GD de PHP y se guardan en la carpeta de subidas.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Colores de la marca para series: tonos de rojo bien distintos entre sí, alternando
 * oscuro y claro para que dos porciones vecinas siempre se distingan, y un gris azulado al final.
 *
 * @return string[]
 */
function tpoe_paleta() {
	/**
	 * Permite cambiar los colores de los gráficos del informe.
	 *
	 * @param string[] $colores Colores hexadecimales en orden de uso.
	 */
	return (array) apply_filters( 'tpoe_paleta', array( '#801c16', '#e0574f', '#4a0f0b', '#f4a49e', '#b3352d', '#fbd3cf', '#3a4f66', '#c9d2da' ) );
}

/**
 * Color de la paleta según la posición (vuelve a empezar si hay más series que colores).
 *
 * @param int $indice Posición.
 * @return string
 */
function tpoe_color( $indice ) {
	$paleta = tpoe_paleta();

	return $paleta[ $indice % count( $paleta ) ];
}

/**
 * Carpeta de los gráficos del informe (dentro de wp-content/uploads).
 *
 * @return array{dir: string, url: string}|null Null si no se puede escribir.
 */
function tpoe_carpeta_graficos() {
	$subidas = wp_upload_dir( null, false );
	if ( ! empty( $subidas['error'] ) ) {
		return null;
	}

	$dir = trailingslashit( $subidas['basedir'] ) . 'tpo-estadisticas';
	if ( ! wp_mkdir_p( $dir ) ) {
		return null;
	}

	// Sin listado de archivos: los nombres no se pueden adivinar.
	if ( ! file_exists( $dir . '/index.php' ) ) {
		file_put_contents( $dir . '/index.php', "<?php\n// Silencio.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Archivo vacío de protección, una sola vez.
	}

	return array(
		'dir' => $dir,
		'url' => trailingslashit( $subidas['baseurl'] ) . 'tpo-estadisticas',
	);
}

/**
 * Convierte un color hexadecimal en un color de GD.
 *
 * @param GdImage $imagen Imagen.
 * @param string  $hex    Color #rrggbb.
 * @return int
 */
function tpoe_color_gd( $imagen, $hex ) {
	$hex = ltrim( $hex, '#' );

	return (int) imagecolorallocate( $imagen, (int) hexdec( substr( $hex, 0, 2 ) ), (int) hexdec( substr( $hex, 2, 2 ) ), (int) hexdec( substr( $hex, 4, 2 ) ) );
}

/**
 * Dibuja una torta en forma de anillo y devuelve la dirección del PNG.
 *
 * Se dibuja a cuatro veces el tamaño y se achica al final: así los bordes quedan suaves.
 * La imagen sale al doble del tamaño en que se muestra, para pantallas de alta densidad.
 * El nombre del archivo depende de los datos: el mismo informe reutiliza la misma imagen.
 *
 * @param int[] $valores Valores en el orden de la leyenda.
 * @return string Dirección de la imagen, o vacío si no se pudo dibujar.
 */
function tpoe_torta_png( $valores ) {
	$valores = array_map( 'intval', array_values( $valores ) );
	$total   = array_sum( $valores );

	if ( $total <= 0 || ! function_exists( 'imagecreatetruecolor' ) ) {
		return '';
	}

	$carpeta = tpoe_carpeta_graficos();
	if ( ! $carpeta ) {
		return '';
	}

	$nombre = 'torta-' . substr( hash_hmac( 'sha256', wp_json_encode( array( $valores, tpoe_paleta() ) ), wp_salt( 'auth' ) ), 0, 24 ) . '.png';
	$ruta   = $carpeta['dir'] . '/' . $nombre;
	$url    = $carpeta['url'] . '/' . $nombre;

	if ( file_exists( $ruta ) ) {
		return $url;
	}

	$final  = 320;
	$escala = 4;
	$lado   = $final * $escala;
	$centro = (int) ( $lado / 2 );
	$diam   = $lado - 8 * $escala;

	$grande = imagecreatetruecolor( $lado, $lado );
	$blanco = tpoe_color_gd( $grande, '#ffffff' );
	imagefill( $grande, 0, 0, $blanco );

	// Porciones: empiezan arriba (270° en GD) y avanzan en el sentido del reloj.
	$acumulado = 0;
	$bordes    = array();
	foreach ( $valores as $i => $valor ) {
		if ( $valor <= 0 ) {
			continue;
		}

		$inicio     = 270 + (int) round( $acumulado / $total * 360 );
		$acumulado += $valor;
		$fin        = 270 + (int) round( $acumulado / $total * 360 );
		$color      = tpoe_color_gd( $grande, tpoe_color( $i ) );

		if ( $valor === $total ) {
			imagefilledellipse( $grande, $centro, $centro, $diam, $diam, $color );
			break;
		}

		if ( $fin > $inicio ) {
			imagefilledarc( $grande, $centro, $centro, $diam, $diam, $inicio, $fin, $color, IMG_ARC_PIE );
			$bordes[] = $inicio;
		}
	}

	// Separación blanca entre porciones: ayuda a distinguir tonos parecidos.
	if ( count( $bordes ) > 1 ) {
		imagesetthickness( $grande, 3 * $escala );
		foreach ( $bordes as $angulo ) {
			$rad = deg2rad( $angulo );
			imageline( $grande, $centro, $centro, (int) round( $centro + cos( $rad ) * $diam / 2 ), (int) round( $centro + sin( $rad ) * $diam / 2 ), $blanco );
		}
		imagesetthickness( $grande, 1 );
	}

	// Agujero del anillo.
	$hueco = (int) round( $diam * 0.56 );
	imagefilledellipse( $grande, $centro, $centro, $hueco, $hueco, $blanco );

	$imagen = imagecreatetruecolor( $final, $final );
	imagecopyresampled( $imagen, $grande, 0, 0, 0, 0, $final, $final, $lado, $lado );
	$guardado = imagepng( $imagen, $ruta, 9 );

	return $guardado ? $url : '';
}

/**
 * Borra los gráficos de informes de hace más de cuatro meses.
 */
function tpoe_borrar_graficos_viejos() {
	$carpeta = tpoe_carpeta_graficos();
	if ( ! $carpeta ) {
		return;
	}

	foreach ( (array) glob( $carpeta['dir'] . '/torta-*.png' ) as $archivo ) {
		if ( is_string( $archivo ) && filemtime( $archivo ) < time() - 120 * DAY_IN_SECONDS ) {
			wp_delete_file( $archivo );
		}
	}
}
add_action( 'tpoe_tarea_diaria', 'tpoe_borrar_graficos_viejos', 40 );
