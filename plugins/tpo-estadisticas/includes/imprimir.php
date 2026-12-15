<?php
/**
 * Informe para imprimir o guardar como PDF: una página limpia, sin menús del escritorio,
 * que abre la ventana de impresión del navegador («Guardar como PDF»).
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enlace al informe imprimible del período.
 *
 * @param array $rango Rango (desde y hasta).
 * @return string URL con nonce.
 */
function tpoe_url_imprimir( $rango ) {
	return wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'tpoe_imprimir',
				'desde'  => $rango['desde'],
				'hasta'  => $rango['hasta'],
			),
			admin_url( 'admin-post.php' )
		),
		'tpoe_imprimir'
	);
}

/**
 * Muestra el informe imprimible.
 */
function tpoe_imprimir() {
	if ( ! tpoe_puede_ver() ) {
		wp_die( esc_html__( 'No tenés permiso para ver estas estadísticas.', 'tpo-estadisticas' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'tpoe_imprimir' );

	$desde = isset( $_GET['desde'] ) ? sanitize_text_field( wp_unslash( $_GET['desde'] ) ) : '';
	$hasta = isset( $_GET['hasta'] ) ? sanitize_text_field( wp_unslash( $_GET['hasta'] ) ) : '';
	if ( ! tpoe_fecha_valida( $desde ) || ! tpoe_fecha_valida( $hasta ) || $desde > $hasta ) {
		wp_die( esc_html__( 'Las fechas no son válidas.', 'tpo-estadisticas' ), '', array( 'response' => 400 ) );
	}

	// Período anterior de la misma duración, como en el panel.
	$inicio      = new DateTimeImmutable( $desde, wp_timezone() );
	$fin         = new DateTimeImmutable( $hasta, wp_timezone() );
	$dias        = (int) $inicio->diff( $fin )->days + 1;
	$antes_hasta = $inicio->modify( '-1 day' );
	$rango       = array(
		'desde'       => $desde,
		'hasta'       => $hasta,
		'antes_desde' => $antes_hasta->modify( '-' . ( $dias - 1 ) . ' days' )->format( 'Y-m-d' ),
		'antes_hasta' => $antes_hasta->format( 'Y-m-d' ),
	);

	$actual   = tpoe_totales( $desde, $hasta );
	$anterior = tpoe_totales( $rango['antes_desde'], $rango['antes_hasta'] );
	$contacto = tpoe_tipos_contacto();
	$suma     = static function ( $totales, $tipos ) {
		return array_sum( array_intersect_key( $totales, array_flip( $tipos ) ) );
	};
	$sitio    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$enviados = $actual['form_envio'] ?? 0;
	$empezado = $enviados + ( $actual['form_abandono'] ?? 0 );
	$u_cont   = array( __( 'contacto', 'tpo-estadisticas' ), __( 'contactos', 'tpo-estadisticas' ) );
	$u_vis    = array( __( 'visita', 'tpo-estadisticas' ), __( 'visitas', 'tpo-estadisticas' ) );

	// Estilos del panel (mismo diseño) más los propios del papel, en línea: la página es independiente.
	$estilos = (string) file_get_contents( TPOE_DIR . 'assets/panel.css' ) . "\n" . (string) file_get_contents( TPOE_DIR . 'assets/imprimir.css' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Archivos propios del plugin.

	nocache_headers();
	header( 'Content-Type: text/html; charset=utf-8' );
	?>
	<!doctype html>
	<html <?php language_attributes(); ?>>
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="robots" content="noindex, nofollow">
		<title>
			<?php
			/* translators: 1: nombre del sitio, 2: fecha inicial, 3: fecha final. */
			echo esc_html( sprintf( __( 'Estadísticas de %1$s del %2$s al %3$s', 'tpo-estadisticas' ), $sitio, tpoe_fecha( $desde, 'j-m-Y' ), tpoe_fecha( $hasta, 'j-m-Y' ) ) );
			?>
		</title>
		<style><?php echo wp_strip_all_tags( $estilos ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CSS propio del plugin, sin etiquetas. ?></style>
	</head>
	<body class="tpoe-informe-cuerpo">
		<div class="tpoe-barra-impresion">
			<button type="button" class="tpoe-boton-imprimir" onclick="window.print()"><?php esc_html_e( 'Guardar como PDF o imprimir', 'tpo-estadisticas' ); ?></button>
			<span><?php esc_html_e( 'En la ventana que se abre, elegí «Guardar como PDF» como destino.', 'tpo-estadisticas' ); ?></span>
		</div>

		<main class="tpoe-panel tpoe-informe">
			<header class="tpoe-informe__cabecera">
				<p class="tpoe-informe__sitio"><?php echo esc_html( $sitio ); ?></p>
				<h1><?php esc_html_e( 'Informe de estadísticas', 'tpo-estadisticas' ); ?></h1>
				<p class="tpoe-informe__rango">
					<?php
					printf(
						/* translators: 1: fecha inicial, 2: fecha final, 3: fecha inicial anterior, 4: fecha final anterior. */
						esc_html__( 'Del %1$s al %2$s, comparado con el %3$s al %4$s.', 'tpo-estadisticas' ),
						esc_html( tpoe_fecha( $rango['desde'], 'j M Y' ) ),
						esc_html( tpoe_fecha( $rango['hasta'], 'j M Y' ) ),
						esc_html( tpoe_fecha( $rango['antes_desde'], 'j M Y' ) ),
						esc_html( tpoe_fecha( $rango['antes_hasta'], 'j M Y' ) )
					);
					?>
				</p>
			</header>

			<div class="tpoe-tarjetas">
				<?php
				tpoe_tarjeta( __( 'Contactos', 'tpo-estadisticas' ), $suma( $actual, $contacto ), $suma( $anterior, $contacto ), __( 'WhatsApp, llamadas, emails y formularios', 'tpo-estadisticas' ) );
				tpoe_tarjeta( __( 'Visitas', 'tpo-estadisticas' ), $actual['entrada'] ?? 0, $anterior['entrada'] ?? 0, __( 'Veces que alguien entró al sitio', 'tpo-estadisticas' ) );
				tpoe_tarjeta( __( 'Páginas vistas', 'tpo-estadisticas' ), $actual['vista'] ?? 0, $anterior['vista'] ?? 0 );
				?>
			</div>

			<div class="tpoe-tarjetas tpoe-tarjetas--chicas">
				<?php
				foreach ( $contacto as $tipo ) {
					tpoe_tarjeta( tpoe_nombre_tipo( $tipo ), $actual[ $tipo ] ?? 0, $anterior[ $tipo ] ?? 0 );
				}
				?>
			</div>

			<div class="tpoe-bloques">
				<section class="tpoe-bloque tpoe-bloque--ancho">
					<h2><?php esc_html_e( 'Contactos por día', 'tpo-estadisticas' ); ?></h2>
					<?php
					$serie = tpoe_serie_grafico( $contacto, $rango );
					tpoe_grafico( $serie, __( 'Contactos por día', 'tpo-estadisticas' ), $u_cont, tpoe_paso_etiquetas( count( $serie ) ), true );
					?>
				</section>

				<section class="tpoe-bloque tpoe-bloque--ancho">
					<h2><?php esc_html_e( 'Visitas por día', 'tpo-estadisticas' ); ?></h2>
					<?php
					$serie = tpoe_serie_grafico( array( 'entrada' ), $rango );
					tpoe_grafico( $serie, __( 'Visitas por día', 'tpo-estadisticas' ), $u_vis, tpoe_paso_etiquetas( count( $serie ) ), true );
					?>
				</section>

				<section class="tpoe-bloque">
					<h2><?php esc_html_e( 'Páginas que más contactos generan', 'tpo-estadisticas' ); ?></h2>
					<?php tpoe_ranking( tpoe_filas_paginas( tpoe_agrupar( $contacto, $desde, $hasta, 'objeto', 8 ) ), __( 'Página', 'tpo-estadisticas' ), __( 'Contactos', 'tpo-estadisticas' ) ); ?>
				</section>

				<section class="tpoe-bloque">
					<h2><?php esc_html_e( 'De dónde llegan', 'tpo-estadisticas' ); ?></h2>
					<?php tpoe_ranking( tpoe_filas_origen_grupos( $rango ), __( 'Origen', 'tpo-estadisticas' ), __( 'Visitas', 'tpo-estadisticas' ) ); ?>
				</section>

				<section class="tpoe-bloque">
					<h2><?php esc_html_e( 'Páginas más vistas', 'tpo-estadisticas' ); ?></h2>
					<?php tpoe_ranking( tpoe_filas_paginas( tpoe_agrupar( array( 'vista' ), $desde, $hasta, 'objeto', 8 ) ), __( 'Página', 'tpo-estadisticas' ), __( 'Vistas', 'tpo-estadisticas' ) ); ?>
				</section>

				<section class="tpoe-bloque">
					<h2><?php esc_html_e( 'WhatsApp y formularios', 'tpo-estadisticas' ); ?></h2>
					<?php
					tpoe_ranking(
						tpoe_filas(
							tpoe_agrupar( array( 'whatsapp' ), $desde, $hasta, 'detalle' ),
							static function ( $valor ) {
								return 'flotante' === $valor ? __( 'WhatsApp: botón flotante', 'tpo-estadisticas' ) : __( 'WhatsApp: enlaces en el texto', 'tpo-estadisticas' );
							}
						),
						__( 'Lugar', 'tpo-estadisticas' ),
						__( 'Clics', 'tpo-estadisticas' )
					);
					?>
					<?php if ( $empezado > 0 ) : ?>
						<p class="tpoe-dato tpoe-dato--abajo">
							<?php
							printf(
								/* translators: 1: porcentaje enviado, 2: enviados, 3: empezados. */
								esc_html__( 'Se completa el %1$s%% de los formularios que se empiezan (%2$s de %3$s).', 'tpo-estadisticas' ),
								esc_html( (string) round( $enviados / $empezado * 100 ) ),
								esc_html( tpoe_numero( $enviados ) ),
								esc_html( tpoe_numero( $empezado ) )
							);
							?>
						</p>
					<?php endif; ?>
				</section>
			</div>

			<footer class="tpoe-pie">
				<?php
				printf(
					/* translators: %s: fecha y hora de generación. */
					esc_html__( 'Generado el %s.', 'tpo-estadisticas' ),
					esc_html( wp_date( get_option( 'date_format' ) . ' H:i' ) )
				);
				?>
				<?php esc_html_e( 'Sin cookies y sin datos personales: solo se guardan totales por día.', 'tpo-estadisticas' ); ?>
				<?php esc_html_e( 'TPO Estadísticas · Tu Profesión Online.', 'tpo-estadisticas' ); ?>
			</footer>
		</main>

		<script>
			// Abre la ventana de impresión al cargar (con una pausa para que el diseño termine de dibujarse).
			window.addEventListener( 'load', function () {
				window.setTimeout( function () {
					window.print();
				}, 400 );
			} );
		</script>
	</body>
	</html>
	<?php
	exit;
}
add_action( 'admin_post_tpoe_imprimir', 'tpoe_imprimir' );
