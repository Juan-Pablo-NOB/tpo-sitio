<?php
/**
 * Informe mensual por email: el día 1 (o el primer día que haya visitas al sitio)
 * se envía el resumen del mes anterior a los correos elegidos en los ajustes.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Correos que reciben el informe (válidos y sin repetir).
 *
 * @return string[]
 */
function tpoe_correos_informe() {
	$correos = array();
	foreach ( preg_split( '/[\s,;]+/', (string) tpoe_ajuste( 'informe_correos' ) ) as $correo ) {
		$correo = sanitize_email( $correo );
		if ( is_email( $correo ) ) {
			$correos[] = strtolower( $correo );
		}
	}

	return array_values( array_unique( $correos ) );
}

/**
 * Tarea diaria: si cambió el mes y el informe de ese mes no salió, lo envía.
 */
function tpoe_revisar_informe() {
	if ( ! tpoe_ajuste( 'informe_activo' ) || ! tpoe_correos_informe() ) {
		return;
	}

	$mes = current_datetime()->modify( 'first day of last month' )->format( 'Y-m' );

	if ( get_option( 'tpoe_informe_enviado' ) === $mes ) {
		return;
	}

	if ( tpoe_enviar_informe( $mes ) ) {
		update_option( 'tpoe_informe_enviado', $mes, false );
	}
}
add_action( 'tpoe_tarea_diaria', 'tpoe_revisar_informe', 20 );

/**
 * Período de un informe mensual: el mes (hasta hoy si está en curso) y el período con que se compara.
 *
 * @param string $mes Mes en formato Y-m.
 * @return array{rango: array, nombre_mes: string, mes_antes: string}
 */
function tpoe_periodo_informe( $mes ) {
	$inicio = new DateTimeImmutable( $mes . '-01', wp_timezone() );
	$hoy    = current_datetime()->setTime( 0, 0 );
	$fin    = $inicio->modify( 'last day of this month' );
	if ( $fin > $hoy ) {
		$fin = $hoy;
	}

	// Mes incompleto (el informe de prueba): se compara con los mismos días del mes anterior.
	$antes_desde = $inicio->modify( 'first day of last month' );
	$antes_hasta = $inicio->modify( 'last day of last month' );
	if ( $fin < $inicio->modify( 'last day of this month' ) ) {
		$mismos = $antes_desde->modify( '+' . ( (int) $fin->format( 'j' ) - 1 ) . ' days' );
		if ( $mismos < $antes_hasta ) {
			$antes_hasta = $mismos;
		}
	}

	/* translators: formato de fecha para el mes del informe (ver https://www.php.net/manual/es/datetime.format.php). */
	$formato = _x( 'F \\d\\e Y', 'mes del informe', 'tpo-estadisticas' );

	return array(
		'rango'      => array(
			'desde'       => $inicio->format( 'Y-m-d' ),
			'hasta'       => $fin->format( 'Y-m-d' ),
			'antes_desde' => $antes_desde->format( 'Y-m-d' ),
			'antes_hasta' => $antes_hasta->format( 'Y-m-d' ),
		),
		'nombre_mes' => wp_date( $formato, $inicio->getTimestamp() ),
		'mes_antes'  => wp_date( 'F', $antes_desde->getTimestamp() ),
	);
}

/**
 * Arma y envía el informe de un mes.
 *
 * @param string   $mes      Mes en formato Y-m.
 * @param string[] $correos  Destinatarios; vacío para usar los de los ajustes.
 * @return bool Si wp_mail lo aceptó.
 */
function tpoe_enviar_informe( $mes, $correos = array() ) {
	$correos = $correos ? $correos : tpoe_correos_informe();
	if ( ! $correos ) {
		return false;
	}

	$periodo = tpoe_periodo_informe( $mes );
	$sitio   = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$asunto  = sprintf(
		/* translators: 1: nombre del sitio, 2: mes y año. */
		__( 'Así le fue a %1$s en %2$s', 'tpo-estadisticas' ),
		$sitio,
		$periodo['nombre_mes']
	);

	$cuerpo = tpoe_html_informe( $periodo['rango'], $periodo['nombre_mes'], $periodo['mes_antes'], $mes );

	$tipo_html = static function () {
		return 'text/html';
	};
	add_filter( 'wp_mail_content_type', $tipo_html );
	$enviado = wp_mail( $correos, $asunto, $cuerpo );
	remove_filter( 'wp_mail_content_type', $tipo_html );

	return (bool) $enviado;
}

/**
 * Dirección para descargar el informe de un mes en PDF. No lleva nonce: es solo lectura
 * y tiene que seguir funcionando cuando se abre días después desde el correo.
 *
 * @param string $mes Mes en formato Y-m.
 * @return string
 */
function tpoe_url_informe_pdf( $mes ) {
	return add_query_arg(
		array(
			'action' => 'tpoe_informe_pdf',
			'mes'    => $mes,
		),
		admin_url( 'admin-post.php' )
	);
}

/**
 * Muestra el informe del mes listo para «Guardar como PDF»: el mismo diseño del correo,
 * en una hoja A4, y abre la ventana de impresión del navegador.
 * Solo para quien puede ver las estadísticas (si no inició sesión, WordPress se la pide).
 */
function tpoe_informe_pdf() {
	if ( ! tpoe_puede_ver() ) {
		wp_die( esc_html__( 'No tenés permiso para ver estas estadísticas.', 'tpo-estadisticas' ), '', array( 'response' => 403 ) );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo lectura (ver tpoe_url_informe_pdf()).
	$mes = isset( $_GET['mes'] ) ? sanitize_text_field( wp_unslash( $_GET['mes'] ) ) : '';
	if ( ! preg_match( '/^\d{4}-(0[1-9]|1[0-2])$/', $mes ) || $mes > current_datetime()->format( 'Y-m' ) ) {
		wp_die( esc_html__( 'El mes no es válido.', 'tpo-estadisticas' ), '', array( 'response' => 400 ) );
	}

	$periodo = tpoe_periodo_informe( $mes );

	nocache_headers();
	echo tpoe_html_informe( $periodo['rango'], $periodo['nombre_mes'], $periodo['mes_antes'], $mes, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Armado con valores escapados.
	exit;
}
add_action( 'admin_post_tpoe_informe_pdf', 'tpoe_informe_pdf' );

/**
 * Sin sesión iniciada: primero se pide el usuario y después se vuelve al PDF.
 */
function tpoe_informe_pdf_sin_sesion() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo arma la dirección de vuelta.
	$mes = isset( $_GET['mes'] ) ? sanitize_text_field( wp_unslash( $_GET['mes'] ) ) : '';

	wp_safe_redirect( wp_login_url( tpoe_url_informe_pdf( $mes ) ) );
	exit;
}
add_action( 'admin_post_nopriv_tpoe_informe_pdf', 'tpoe_informe_pdf_sin_sesion' );

/**
 * Logo del informe: el elegido en los ajustes o, si no hay, el ícono del sitio.
 *
 * @return array{url: string}
 */
function tpoe_logo_informe() {
	$id   = (int) tpoe_ajuste( 'informe_logo_id' );
	$logo = $id ? (string) wp_get_attachment_image_url( $id, 'thumbnail' ) : (string) tpoe_ajuste( 'informe_logo' );

	return array(
		'url' => '' !== $logo ? $logo : (string) get_site_icon_url( 128 ),
	);
}

/**
 * HTML del informe.
 *
 * Todo con tablas y estilos en línea: es lo único que se ve igual en Gmail, Outlook,
 * Apple Mail y los celulares. Tipografía y colores de la marca; si el programa de correo
 * no tiene Roboto, usa Helvetica o Arial.
 *
 * @param array  $rango      Rango del mes y del período con el que se compara.
 * @param string $nombre_mes Mes y año legibles.
 * @param string $mes_antes  Nombre del mes anterior.
 * @param string $mes        Mes en formato Y-m (para el enlace al PDF).
 * @param bool   $pdf        Si es la versión para guardar como PDF (sin enlaces y con impresión automática).
 * @return string
 */
function tpoe_html_informe( $rango, $nombre_mes, $mes_antes = '', $mes = '', $pdf = false ) {
	$desde    = $rango['desde'];
	$hasta    = $rango['hasta'];
	$actual   = tpoe_totales( $desde, $hasta );
	$anterior = tpoe_totales( $rango['antes_desde'], $rango['antes_hasta'] );
	$contacto = tpoe_tipos_contacto();
	$sitio    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$logo     = tpoe_logo_informe();

	// Marca.
	$acento = '#801c16';
	$tinta  = '#192a3d';
	$gris   = '#3a4f66';
	$linea  = '#e1e8ed';
	$suave  = '#f7e9e8';
	$fondo  = '#f2f5f7';
	$letra  = "font-family:Roboto,'Helvetica Neue',Helvetica,Arial,sans-serif;";
	$mono   = "font-family:'Fira Code',Consolas,'Courier New',monospace;";
	// Números: la letra de la marca con cifras del mismo ancho (se alinean en columnas).
	$cifras = $letra . 'font-variant-numeric:tabular-nums;';

	$total = 0;
	$antes = 0;
	foreach ( $contacto as $tipo ) {
		$total += (int) ( $actual[ $tipo ] ?? 0 );
		$antes += (int) ( $anterior[ $tipo ] ?? 0 );
	}
	$hay_previo = array_sum( $anterior ) > 0;

	/*
	 * Piezas reutilizables.
	 */

	// Variación respecto del mes anterior, en una píldora de color.
	$variacion = static function ( $a, $b, $grande = false ) use ( $letra, $gris, $hay_previo, $mes_antes ) {
		$v = $hay_previo ? tpoe_variacion( (int) $a, (int) $b ) : null;
		if ( null === $v ) {
			return '';
		}

		$texto = 0 === $v
			? __( 'igual que', 'tpo-estadisticas' )
			: ( $v > 0 ? '▲ +' : '▼ ' ) . $v . '% ' . __( 'vs.', 'tpo-estadisticas' );
		$color = $v > 0 ? '#0a6b3d' : ( $v < 0 ? '#801c16' : $gris );
		$fondo = $v > 0 ? '#e3f2ea' : ( $v < 0 ? '#f7e9e8' : '#eef1f4' );

		return '<span style="' . $letra . 'display:inline-block;padding:' . ( $grande ? '4px 10px' : '2px 8px' ) . ';border-radius:999px;background:' . $fondo . ';color:' . $color . ';font-size:' . ( $grande ? '13px' : '12px' ) . ';font-weight:600;white-space:nowrap">' . esc_html( $texto . ' ' . $mes_antes ) . '</span>';
	};

	// Título de sección con una línea de la marca a la izquierda.
	$seccion = static function ( $titulo, $bajada = '' ) use ( $letra, $tinta, $gris, $acento ) {
		$html = '<tr><td style="padding:32px 32px 12px"><table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>'
			. '<td width="4" style="width:4px;background:' . $acento . ';border-radius:2px">&nbsp;</td>'
			. '<td style="padding-left:12px"><h2 style="' . $letra . 'margin:0;font-size:18px;line-height:24px;font-weight:700;color:' . $tinta . '">' . esc_html( $titulo ) . '</h2>';
		if ( '' !== $bajada ) {
			$html .= '<p style="' . $letra . 'margin:4px 0 0;font-size:13px;line-height:19px;color:' . $gris . '">' . esc_html( $bajada ) . '</p>';
		}

		return $html . '</td></tr></table></td></tr>';
	};

	// Barras horizontales: nombre y número arriba, barra de color abajo.
	$barras = static function ( $filas, $un_color = '' ) use ( $letra, $cifras, $tinta, $gris, $fondo ) {
		$filas = array_values(
			array_filter(
				$filas,
				static function ( $f ) {
					return $f['n'] > 0;
				}
			)
		);
		if ( ! $filas ) {
			return '';
		}

		// Para barras, solo los tonos que contrastan con el fondo gris claro.
		$colores = array( '#801c16', '#e0574f', '#4a0f0b', '#b3352d', '#f08a82', '#3a4f66' );
		$maximo  = max( 1, max( array_column( $filas, 'n' ) ) );
		$html    = '<tr><td style="padding:0 32px"><table role="presentation" width="100%" cellspacing="0" cellpadding="0">';

		foreach ( $filas as $i => $fila ) {
			$ancho = max( 2, (int) round( $fila['n'] / $maximo * 100 ) );
			$color = '' !== $un_color ? $un_color : $colores[ $i % count( $colores ) ];
			$extra = ! empty( $fila['extra'] ) ? ' <span style="color:' . $gris . ';font-size:12px">· ' . esc_html( $fila['extra'] ) . '</span>' : '';

			$html .= '<tr><td style="' . $letra . 'padding:10px 0 6px;font-size:14px;line-height:20px;color:' . $tinta . '">' . esc_html( $fila['nombre'] ) . $extra . '</td>'
				. '<td align="right" style="' . $cifras . 'padding:10px 0 6px 12px;font-size:15px;font-weight:600;color:' . $tinta . ';white-space:nowrap">' . esc_html( tpoe_numero( $fila['n'] ) ) . '</td></tr>'
				. '<tr><td colspan="2" style="padding:0"><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:' . $fondo . ';border-radius:5px"><tr>'
				. '<td width="' . $ancho . '%" style="width:' . $ancho . '%;height:10px;line-height:10px;font-size:0;background:' . $color . ';border-radius:5px">&nbsp;</td>'
				. ( $ancho < 100 ? '<td style="height:10px;line-height:10px;font-size:0">&nbsp;</td>' : '' )
				. '</tr></table></td></tr>';
		}

		return $html . '</table></td></tr>';
	};

	// Torta (imagen PNG) con su leyenda al lado. Si no se puede dibujar, se muestran barras.
	$torta = static function ( $filas, $titulo ) use ( $letra, $cifras, $tinta, $gris, $linea, $barras ) {
		$filas = array_values(
			array_filter(
				$filas,
				static function ( $f ) {
					return $f['n'] > 0;
				}
			)
		);
		if ( ! $filas ) {
			return '';
		}

		// Más de 7 porciones no se leen: las más chicas se juntan en «Otros».
		if ( count( $filas ) > 7 ) {
			$otros = array_sum( array_column( array_slice( $filas, 6 ), 'n' ) );
			$filas = array_slice( $filas, 0, 6 );

			$filas[] = array(
				'nombre' => __( 'Otros', 'tpo-estadisticas' ),
				'n'      => $otros,
			);
		}

		$url = tpoe_torta_png( array_column( $filas, 'n' ) );
		if ( '' === $url ) {
			return $barras( $filas );
		}

		$total   = max( 1, array_sum( array_column( $filas, 'n' ) ) );
		$leyenda = '';
		foreach ( $filas as $i => $fila ) {
			$leyenda .= '<tr>'
				. '<td width="14" valign="middle" style="width:14px;padding:7px 0"><div style="width:12px;height:12px;border-radius:3px;background:' . tpoe_color( $i ) . ';font-size:0;line-height:0">&nbsp;</div></td>'
				. '<td style="' . $letra . 'padding:7px 8px;font-size:14px;line-height:18px;color:' . $tinta . ';border-bottom:1px solid ' . $linea . '">' . esc_html( $fila['nombre'] ) . '</td>'
				. '<td align="right" style="' . $cifras . 'padding:7px 0;font-size:14px;font-weight:600;color:' . $tinta . ';white-space:nowrap;border-bottom:1px solid ' . $linea . '">' . esc_html( tpoe_numero( $fila['n'] ) ) . '</td>'
				. '<td align="right" style="' . $cifras . 'padding:7px 0 7px 10px;font-size:13px;color:' . $gris . ';white-space:nowrap;border-bottom:1px solid ' . $linea . '">' . esc_html( round( $fila['n'] / $total * 100 ) . '%' ) . '</td>'
				. '</tr>';
		}

		$descripcion = $titulo . ': ' . implode(
			', ',
			array_map(
				static function ( $f ) use ( $total ) {
					return $f['nombre'] . ' ' . round( $f['n'] / $total * 100 ) . '%';
				},
				$filas
			)
		);

		return '<tr><td style="padding:4px 32px 0"><table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>'
			. '<td width="160" valign="middle" class="tpoe-col tpoe-col--img" style="width:160px;padding-right:20px"><img src="' . esc_url( $url ) . '" width="160" height="160" alt="' . esc_attr( $descripcion ) . '" style="display:block;width:160px;height:160px;border:0"></td>'
			. '<td valign="middle" class="tpoe-col"><table role="presentation" width="100%" cellspacing="0" cellpadding="0">' . $leyenda . '</table></td>'
			. '</tr></table></td></tr>';
	};

	// Tarjeta chica con un número.
	$tarjeta = static function ( $titulo, $valor, $comparacion = '' ) use ( $letra, $cifras, $tinta, $gris, $linea ) {
		return '<td valign="top" style="padding:16px;border:1px solid ' . $linea . ';border-radius:8px;background:#ffffff">'
			. '<p style="' . $letra . 'margin:0 0 6px;font-size:12px;line-height:16px;color:' . $gris . ';text-transform:uppercase;letter-spacing:.5px">' . esc_html( $titulo ) . '</p>'
			. '<p style="' . $cifras . 'margin:0 0 8px;font-size:26px;line-height:28px;font-weight:600;color:' . $tinta . '">' . esc_html( $valor ) . '</p>'
			. $comparacion . '</td>';
	};

	/*
	 * Datos.
	 */

	$nombres_contacto = array(
		'whatsapp'   => __( 'WhatsApp', 'tpo-estadisticas' ),
		'llamar'     => __( 'Llamadas', 'tpo-estadisticas' ),
		'email'      => __( 'Correos electrónicos', 'tpo-estadisticas' ),
		'form_envio' => __( 'Formularios enviados', 'tpo-estadisticas' ),
	);
	$canales          = array();
	foreach ( $contacto as $tipo ) {
		$canales[] = array(
			'nombre' => $nombres_contacto[ $tipo ] ?? tpoe_nombre_tipo( $tipo ),
			'n'      => (int) ( $actual[ $tipo ] ?? 0 ),
		);
	}

	$dispositivos = tpoe_filas( tpoe_agrupar( array( 'vista' ), $desde, $hasta, 'dispositivo' ), 'tpoe_nombre_dispositivo' );
	$origenes     = tpoe_filas_origen_grupos( $rango );
	$pag_contacto = tpoe_filas_paginas( tpoe_agrupar( $contacto, $desde, $hasta, 'objeto', 5 ) );
	$pag_vistas   = tpoe_filas_paginas( tpoe_agrupar( array( 'vista' ), $desde, $hasta, 'objeto', 5 ) );
	$por_tramo    = tpoe_agrupar( array( 'tiempo' ), $desde, $hasta, 'detalle' );
	$medio        = tpoe_tiempo_medio( $por_tramo );
	$copias       = (int) ( $actual['copia'] ?? 0 );

	$tramos = array();
	foreach ( tpoe_tramos_tiempo() as $clave => $tramo ) {
		$tramos[] = array(
			'nombre' => $tramo['nombre'],
			'n'      => (int) ( $por_tramo[ $clave ] ?? 0 ),
		);
	}

	$botones = array();
	foreach ( tpoe_agrupar_doble( array( 'boton' ), $desde, $hasta, 'detalle', 'objeto', 5 ) as $fila ) {
		$botones[] = array(
			'nombre' => $fila['a'],
			'extra'  => tpoe_pagina( $fila['b'] )['titulo'],
			'n'      => $fila['n'],
		);
	}

	// Lo más destacado del mes, en frases cortas.
	$destacados = array();
	if ( $total > 0 ) {
		$dias   = array(
			1 => __( 'Los lunes', 'tpo-estadisticas' ),
			2 => __( 'Los martes', 'tpo-estadisticas' ),
			3 => __( 'Los miércoles', 'tpo-estadisticas' ),
			4 => __( 'Los jueves', 'tpo-estadisticas' ),
			5 => __( 'Los viernes', 'tpo-estadisticas' ),
			6 => __( 'Los sábados', 'tpo-estadisticas' ),
			7 => __( 'Los domingos', 'tpo-estadisticas' ),
		);
		$semana = tpoe_por_dia_semana( $contacto, $desde, $hasta );
		arsort( $semana );
		/* translators: %s: día de la semana en plural, por ejemplo «Los martes». */
		$destacados[] = sprintf( __( '%s es cuando más te contactan.', 'tpo-estadisticas' ), $dias[ (int) array_key_first( $semana ) ] );
	}
	if ( $origenes ) {
		/* translators: %s: origen, por ejemplo «Buscadores». */
		$destacados[] = sprintf( __( 'La mayoría de las visitas llegó desde: %s.', 'tpo-estadisticas' ), $origenes[0]['nombre'] );
	}
	if ( $pag_vistas ) {
		/* translators: %s: título de la página. */
		$destacados[] = sprintf( __( 'La página más vista fue «%s».', 'tpo-estadisticas' ), $pag_vistas[0]['nombre'] );
	}
	if ( $copias > 0 ) {
		/* translators: %s: cantidad. */
		$destacados[] = sprintf( _n( '%s persona copió tu teléfono o tu correo para escribirte por otro lado.', '%s personas copiaron tu teléfono o tu correo para escribirte por otro lado.', $copias, 'tpo-estadisticas' ), tpoe_numero( $copias ) );
	}

	$resumen = sprintf(
		/* translators: 1: cantidad de contactos, 2: mes. */
		_n( '%1$s contacto en %2$s.', '%1$s contactos en %2$s.', $total, 'tpo-estadisticas' ),
		tpoe_numero( $total ),
		$nombre_mes
	);

	ob_start();
	?>
<!doctype html>
<html lang="<?php echo esc_attr( get_bloginfo( 'language' ) ); ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="color-scheme" content="light">
<title><?php echo esc_html( $nombre_mes ); ?></title>
<style>
	@media print {
		@page { size: A4; margin: 12mm; }
		body, body > table { background: #ffffff !important; }
		body > table > tbody > tr > td { padding: 0 !important; }
		* { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
		.tpoe-sin-pdf { display: none !important; }
		tr { break-inside: avoid; }
	}
	@media (max-width: 480px) {
		.tpoe-col { display: block !important; width: 100% !important; padding: 0 0 12px !important; }
		.tpoe-col--img img { margin: 0 auto !important; }
	}
</style>
	<?php if ( $pdf ) : ?>
<script>window.addEventListener( 'load', function () { window.setTimeout( function () { window.print(); }, 400 ); } );</script>
	<?php endif; ?>
</head>
<body style="margin:0;padding:0;background:<?php echo esc_attr( $fondo ); ?>">
	<div style="display:none;max-height:0;overflow:hidden;opacity:0"><?php echo esc_html( $resumen ); ?></div>
	<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:<?php echo esc_attr( $fondo ); ?>"><tr><td align="center" style="padding:24px 12px">
	<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#ffffff;border-radius:12px;overflow:hidden">

		<tr><td style="height:6px;line-height:6px;font-size:0;background:<?php echo esc_attr( $acento ); ?>">&nbsp;</td></tr>

		<?php // Cabecera: logo y nombre del sitio. ?>
		<tr><td style="padding:24px 32px 0">
			<table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
				<td valign="middle">
					<table role="presentation" cellspacing="0" cellpadding="0"><tr>
						<?php if ( '' !== $logo['url'] ) : ?>
							<td valign="middle" style="padding-right:12px"><img src="<?php echo esc_url( $logo['url'] ); ?>" width="44" height="44" alt="" style="display:block;width:44px;height:44px;border:0;border-radius:8px"></td>
						<?php endif; ?>
						<td valign="middle" style="<?php echo esc_attr( $letra ); ?>font-size:17px;font-weight:700;color:<?php echo esc_attr( $tinta ); ?>"><?php echo esc_html( $sitio ); ?></td>
					</tr></table>
				</td>
				<td align="right" valign="middle" style="<?php echo esc_attr( $mono ); ?>font-size:11px;letter-spacing:1px;text-transform:uppercase;color:<?php echo esc_attr( $acento ); ?>;white-space:nowrap"><?php esc_html_e( 'Informe mensual', 'tpo-estadisticas' ); ?></td>
			</tr></table>
		</td></tr>

		<?php // Saludo. ?>
		<tr><td style="padding:28px 32px 0">
			<h1 style="<?php echo esc_attr( $letra ); ?>margin:0 0 12px;font-size:26px;line-height:32px;font-weight:700;color:<?php echo esc_attr( $tinta ); ?>">
				<?php
				/* translators: %s: mes y año. */
				echo esc_html( sprintf( __( 'Así le fue a tu web en %s', 'tpo-estadisticas' ), $nombre_mes ) );
				?>
			</h1>
			<p style="<?php echo esc_attr( $letra ); ?>margin:0;font-size:15px;line-height:23px;color:<?php echo esc_attr( $gris ); ?>">
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: nombre del sitio. */
						__( 'Hola. Este es el resumen del mes de %s: cuántas personas quisieron contactarte, desde dónde llegaron y qué páginas funcionan mejor. Todo en dos minutos de lectura.', 'tpo-estadisticas' ),
						$sitio
					)
				);
				?>
			</p>
		</td></tr>

		<?php // Número principal: contactos del mes. ?>
		<tr><td style="padding:24px 32px 0">
			<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:<?php echo esc_attr( $suave ); ?>;border-radius:10px"><tr><td style="padding:22px 24px">
				<p style="<?php echo esc_attr( $letra ); ?>margin:0 0 4px;font-size:13px;line-height:18px;font-weight:600;letter-spacing:.5px;text-transform:uppercase;color:<?php echo esc_attr( $acento ); ?>"><?php esc_html_e( 'Contactos desde la web', 'tpo-estadisticas' ); ?></p>
				<p style="<?php echo esc_attr( $cifras ); ?>margin:0 0 10px;font-size:52px;line-height:54px;font-weight:700;color:<?php echo esc_attr( $acento ); ?>"><?php echo esc_html( tpoe_numero( $total ) ); ?></p>
				<p style="<?php echo esc_attr( $letra ); ?>margin:0;font-size:14px;line-height:21px;color:<?php echo esc_attr( $tinta ); ?>">
					<?php
					if ( $hay_previo ) {
						echo $variacion( $total, $antes, true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Armado con valores escapados.
						echo ' ';
						echo esc_html(
							sprintf(
								/* translators: %s: cantidad de contactos del mes anterior. */
								_n( '(%s el mes anterior)', '(%s el mes anterior)', $antes, 'tpo-estadisticas' ),
								tpoe_numero( $antes )
							)
						);
					} else {
						esc_html_e( 'Es el primer mes con datos: desde el próximo informe vas a ver la comparación con el mes anterior.', 'tpo-estadisticas' );
					}
					?>
				</p>
			</td></tr></table>
		</td></tr>

		<?php // Tarjetas. ?>
		<tr><td style="padding:12px 32px 0">
			<table role="presentation" width="100%" cellspacing="0" cellpadding="0"><tr>
				<?php
				// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Las tarjetas se arman con valores escapados.
				echo $tarjeta( __( 'Visitas', 'tpo-estadisticas' ), tpoe_numero( $actual['entrada'] ?? 0 ), $variacion( $actual['entrada'] ?? 0, $anterior['entrada'] ?? 0 ) );
				echo '<td width="12" style="width:12px">&nbsp;</td>';
				echo $tarjeta( __( 'Páginas vistas', 'tpo-estadisticas' ), tpoe_numero( $actual['vista'] ?? 0 ), $variacion( $actual['vista'] ?? 0, $anterior['vista'] ?? 0 ) );
				if ( null !== $medio ) {
					echo '<td width="12" style="width:12px">&nbsp;</td>';
					echo $tarjeta( __( 'Tiempo medio', 'tpo-estadisticas' ), tpoe_duracion( $medio ) );
				}
				// phpcs:enable
				?>
			</tr></table>
		</td></tr>

		<?php
		// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Las secciones se arman con valores escapados.
		if ( $destacados ) {
			echo $seccion( __( 'Lo más destacado', 'tpo-estadisticas' ) );
			echo '<tr><td style="padding:0 32px"><table role="presentation" width="100%" cellspacing="0" cellpadding="0">';
			foreach ( $destacados as $frase ) {
				echo '<tr><td width="22" valign="top" style="width:22px;padding:6px 0;' . $letra . 'font-size:15px;line-height:22px;color:' . $acento . ';font-weight:700">✓</td><td style="padding:6px 0;' . $letra . 'font-size:15px;line-height:22px;color:' . $tinta . '">' . esc_html( $frase ) . '</td></tr>';
			}
			echo '</table></td></tr>';
		}

		if ( $total > 0 ) {
			echo $seccion( __( 'Cómo te contactaron', 'tpo-estadisticas' ), __( 'Clics en WhatsApp, en tu teléfono y en tu correo, y formularios enviados.', 'tpo-estadisticas' ) );
			echo $torta( $canales, __( 'Contactos por canal', 'tpo-estadisticas' ) );
		}

		if ( $pag_contacto ) {
			echo $seccion( __( 'Páginas que más contactos generaron', 'tpo-estadisticas' ), __( 'Dónde estaba la persona cuando decidió escribirte o llamarte.', 'tpo-estadisticas' ) );
			echo $barras( $pag_contacto, $acento );
		}

		if ( $origenes ) {
			echo $seccion( __( 'De dónde llegaron las visitas', 'tpo-estadisticas' ) );
			echo $torta( $origenes, __( 'Visitas por origen', 'tpo-estadisticas' ) );
		}

		if ( $dispositivos ) {
			echo $seccion( __( 'Celular o computadora', 'tpo-estadisticas' ), __( 'Desde qué dispositivo vieron tus páginas.', 'tpo-estadisticas' ) );
			echo $torta( $dispositivos, __( 'Páginas vistas por dispositivo', 'tpo-estadisticas' ) );
		}

		if ( $pag_vistas ) {
			echo $seccion( __( 'Páginas más vistas', 'tpo-estadisticas' ) );
			echo $barras( $pag_vistas );
		}

		if ( null !== $medio ) {
			echo $seccion( __( 'Cuánto tiempo se quedan', 'tpo-estadisticas' ), __( 'Tiempo con cada página a la vista.', 'tpo-estadisticas' ) );
			echo $barras( $tramos );
		}

		if ( $botones ) {
			echo $seccion( __( 'Botones más usados', 'tpo-estadisticas' ) );
			echo $barras( $botones );
		}
		// phpcs:enable
		?>

		<?php // Botón al panel (no en el PDF). ?>
		<tr class="tpoe-sin-pdf"><td align="center" style="padding:36px 32px 8px">
			<table role="presentation" cellspacing="0" cellpadding="0"><tr><td style="border-radius:8px;background:<?php echo esc_attr( $acento ); ?>">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=tpoe-panel&periodo=mes_anterior' ) ); ?>" style="<?php echo esc_attr( $letra ); ?>display:inline-block;padding:14px 28px;font-size:15px;line-height:20px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:8px"><?php esc_html_e( 'Ver todas las estadísticas', 'tpo-estadisticas' ); ?></a>
			</td></tr></table>
			<?php if ( '' !== $mes && ! $pdf ) : ?>
				<p style="<?php echo esc_attr( $letra ); ?>margin:16px 0 0;font-size:14px;line-height:20px">
					<a href="<?php echo esc_url( tpoe_url_informe_pdf( $mes ) ); ?>" style="color:<?php echo esc_attr( $acento ); ?>;font-weight:700;text-decoration:underline"><?php esc_html_e( 'Descargar este informe en PDF', 'tpo-estadisticas' ); ?></a>
				</p>
				<p style="<?php echo esc_attr( $letra ); ?>margin:4px 0 0;font-size:12px;line-height:18px;color:<?php echo esc_attr( $gris ); ?>"><?php esc_html_e( 'Se abre en tu web (con tu usuario): elegí «Guardar como PDF» en la ventana de impresión.', 'tpo-estadisticas' ); ?></p>
			<?php endif; ?>
		</td></tr>

		<tr><td style="padding:24px 32px 28px">
			<p style="<?php echo esc_attr( $letra ); ?>margin:0;padding-top:16px;border-top:1px solid <?php echo esc_attr( $linea ); ?>;font-size:12px;line-height:18px;color:<?php echo esc_attr( $gris ); ?>">
				<?php esc_html_e( 'Estadísticas sin cookies: solo se cuentan totales, sin datos de las personas que visitan la web.', 'tpo-estadisticas' ); ?>
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: nombre del sitio. */
						__( 'Recibís este correo porque tu dirección está en los ajustes de estadísticas de %s.', 'tpo-estadisticas' ),
						$sitio
					)
				);
				?>
			</p>
		</td></tr>
	</table>
	</td></tr></table>
</body>
</html>
	<?php
	return (string) ob_get_clean();
}

/**
 * Botón «Enviar un informe de prueba» de los ajustes: manda el mes en curso al usuario actual.
 */
function tpoe_informe_prueba() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tenés permiso para hacer esto.', 'tpo-estadisticas' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'tpoe_informe_prueba' );

	$correos = tpoe_correos_informe();
	if ( ! $correos ) {
		$correos = array( wp_get_current_user()->user_email );
	}

	$ok = tpoe_enviar_informe( current_datetime()->format( 'Y-m' ), $correos );

	wp_safe_redirect( add_query_arg( 'tpoe_prueba', $ok ? 'ok' : 'error', admin_url( 'options-general.php?page=tpo-estadisticas' ) ) );
	exit;
}
add_action( 'admin_post_tpoe_informe_prueba', 'tpoe_informe_prueba' );
