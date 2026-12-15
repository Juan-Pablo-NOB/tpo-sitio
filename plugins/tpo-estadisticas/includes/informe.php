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

	$inicio = new DateTimeImmutable( $mes . '-01', wp_timezone() );
	$hoy    = current_datetime()->setTime( 0, 0 );
	$fin    = $inicio->modify( 'last day of this month' );
	if ( $fin > $hoy ) {
		$fin = $hoy;
	}

	$rango = array(
		'desde'       => $inicio->format( 'Y-m-d' ),
		'hasta'       => $fin->format( 'Y-m-d' ),
		'antes_desde' => $inicio->modify( 'first day of last month' )->format( 'Y-m-d' ),
		'antes_hasta' => $inicio->modify( 'last day of last month' )->format( 'Y-m-d' ),
	);

	$nombre_mes = wp_date( 'F Y', $inicio->getTimestamp() );
	$sitio      = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$asunto     = sprintf(
		/* translators: 1: nombre del sitio, 2: mes y año. */
		__( '%1$s: estadísticas de %2$s', 'tpo-estadisticas' ),
		$sitio,
		$nombre_mes
	);

	$cuerpo = tpoe_html_informe( $rango, $nombre_mes );

	$tipo_html = static function () {
		return 'text/html';
	};
	add_filter( 'wp_mail_content_type', $tipo_html );
	$enviado = wp_mail( $correos, $asunto, $cuerpo );
	remove_filter( 'wp_mail_content_type', $tipo_html );

	return (bool) $enviado;
}

/**
 * HTML del informe. Tablas y estilos en línea: es lo que mejor se ve en todos los programas de correo.
 *
 * @param array  $rango      Rango del mes y del mes anterior.
 * @param string $nombre_mes Mes legible.
 * @return string
 */
function tpoe_html_informe( $rango, $nombre_mes ) {
	$actual   = tpoe_totales( $rango['desde'], $rango['hasta'] );
	$anterior = tpoe_totales( $rango['antes_desde'], $rango['antes_hasta'] );
	$contacto = tpoe_tipos_contacto();
	$paginas  = tpoe_filas_paginas( tpoe_agrupar( $contacto, $rango['desde'], $rango['hasta'], 'objeto', 5 ) );
	$origenes = array_slice( tpoe_filas_origen_grupos( $rango ), 0, 5 );

	$celda = 'padding:8px 10px;border-bottom:1px solid #e5e5e5;font-family:Arial,sans-serif;font-size:14px;color:#1d2327;';
	$num   = $celda . 'text-align:right;white-space:nowrap;';

	$variacion = static function ( $a, $b ) {
		$v = tpoe_variacion( $a, $b );
		if ( null === $v ) {
			return '<span style="color:#50575e">—</span>';
		}
		$color = $v > 0 ? '#00703c' : ( $v < 0 ? '#b32d2e' : '#50575e' );
		return '<span style="color:' . esc_attr( $color ) . '">' . esc_html( ( $v > 0 ? '+' : '' ) . $v . '%' ) . '</span>';
	};

	$filas = '';
	$total = 0;
	$antes = 0;
	foreach ( array_merge( $contacto, array( 'entrada', 'vista' ) ) as $tipo ) {
		$a = (int) ( $actual[ $tipo ] ?? 0 );
		$b = (int) ( $anterior[ $tipo ] ?? 0 );
		if ( in_array( $tipo, $contacto, true ) ) {
			$total += $a;
			$antes += $b;
		}
		$filas .= '<tr><td style="' . $celda . '">' . esc_html( tpoe_nombre_tipo( $tipo ) ) . '</td><td style="' . $num . '"><strong>' . esc_html( tpoe_numero( $a ) ) . '</strong></td><td style="' . $num . '">' . $variacion( $a, $b ) . '</td></tr>';
	}

	$lista = static function ( $titulo, $items ) use ( $celda, $num ) {
		if ( ! $items ) {
			return '';
		}
		$html = '<h2 style="font-family:Arial,sans-serif;font-size:16px;color:#1d2327;margin:28px 0 8px">' . esc_html( $titulo ) . '</h2><table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse">';
		foreach ( $items as $item ) {
			$html .= '<tr><td style="' . $celda . '">' . esc_html( $item['nombre'] ) . '</td><td style="' . $num . '">' . esc_html( tpoe_numero( $item['n'] ) ) . '</td></tr>';
		}
		return $html . '</table>';
	};

	ob_start();
	?>
	<!doctype html>
	<html lang="<?php echo esc_attr( get_bloginfo( 'language' ) ); ?>">
	<head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?php echo esc_html( $nombre_mes ); ?></title></head>
	<body style="margin:0;padding:0;background:#f0f0f1">
		<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f0f0f1"><tr><td align="center" style="padding:24px 12px">
			<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;border-radius:6px">
				<tr><td style="padding:28px 28px 8px">
					<p style="font-family:Arial,sans-serif;font-size:13px;color:#50575e;margin:0 0 4px"><?php echo esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?></p>
					<h1 style="font-family:Arial,sans-serif;font-size:22px;color:#1d2327;margin:0 0 16px">
						<?php
						/* translators: %s: mes y año. */
						echo esc_html( sprintf( __( 'Así le fue a tu web en %s', 'tpo-estadisticas' ), $nombre_mes ) );
						?>
					</h1>
					<p style="font-family:Arial,sans-serif;font-size:15px;color:#1d2327;margin:0 0 8px">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: cantidad de contactos. */
								_n( 'Recibiste %s contacto desde la web.', 'Recibiste %s contactos desde la web.', $total, 'tpo-estadisticas' ),
								tpoe_numero( $total )
							)
						);
						?>
						<?php echo $variacion( $total, $antes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado dentro de la función. ?>
						<span style="color:#50575e"><?php esc_html_e( 'respecto del mes anterior', 'tpo-estadisticas' ); ?></span>
					</p>

					<table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;margin-top:16px">
						<?php echo $filas; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Armado con valores escapados. ?>
					</table>

					<?php
					echo $lista( __( 'Páginas que más contactos generaron', 'tpo-estadisticas' ), $paginas ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Armado con valores escapados.
					echo $lista( __( 'De dónde llegaron las visitas', 'tpo-estadisticas' ), $origenes ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Armado con valores escapados.
					?>

					<p style="margin:28px 0 8px">
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=tpoe-panel&periodo=mes_anterior' ) ); ?>" style="display:inline-block;background:#2271b1;color:#ffffff;text-decoration:none;font-family:Arial,sans-serif;font-size:14px;padding:10px 18px;border-radius:4px"><?php esc_html_e( 'Ver todas las estadísticas', 'tpo-estadisticas' ); ?></a>
					</p>
				</td></tr>
				<tr><td style="padding:16px 28px 24px;font-family:Arial,sans-serif;font-size:12px;color:#50575e">
					<?php esc_html_e( 'Estadísticas sin cookies: solo se cuentan totales, sin datos de las personas que visitan la web.', 'tpo-estadisticas' ); ?>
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
