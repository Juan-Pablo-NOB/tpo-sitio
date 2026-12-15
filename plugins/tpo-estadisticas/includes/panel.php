<?php
/**
 * Panel de estadísticas: menú «Estadísticas», recuadro en el Escritorio y exportación a Excel.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿El usuario actual puede ver las estadísticas? (roles elegidos en los ajustes).
 *
 * @return bool
 */
function tpoe_puede_ver() {
	if ( current_user_can( 'manage_options' ) ) {
		return true;
	}

	if ( ! is_user_logged_in() ) {
		return false;
	}

	return (bool) array_intersect( (array) wp_get_current_user()->roles, (array) tpoe_ajuste( 'roles_ver' ) );
}

/**
 * Menú «Estadísticas» en la barra lateral del escritorio.
 */
function tpoe_menu_panel() {
	if ( ! tpoe_puede_ver() ) {
		return;
	}

	add_menu_page(
		__( 'Estadísticas', 'tpo-estadisticas' ),
		__( 'Estadísticas', 'tpo-estadisticas' ),
		'read',
		'tpoe-panel',
		'tpoe_pagina_panel',
		'dashicons-chart-bar',
		3
	);
}
add_action( 'admin_menu', 'tpoe_menu_panel' );

/**
 * Estilos del panel y del recuadro del escritorio.
 *
 * @param string $pantalla Pantalla actual.
 */
function tpoe_estilos_panel( $pantalla ) {
	if ( ! in_array( $pantalla, array( 'toplevel_page_tpoe-panel', 'index.php' ), true ) ) {
		return;
	}

	wp_enqueue_style( 'tpoe-panel', TPOE_URL . 'assets/panel.css', array(), (string) filemtime( TPOE_DIR . 'assets/panel.css' ) );

	// Al tocar una fecha, el período pasa solo a «Elegir fechas».
	wp_register_script( 'tpoe-panel', false, array(), TPOE_VERSION, true );
	wp_enqueue_script( 'tpoe-panel' );
	wp_add_inline_script(
		'tpoe-panel',
		"document.querySelectorAll('.tpoe-fechas input').forEach(function(c){c.addEventListener('change',function(){var s=document.getElementById('tpoe-periodo');if(s){s.value='personal';}});});"
	);
}
add_action( 'admin_enqueue_scripts', 'tpoe_estilos_panel' );

/**
 * Períodos disponibles en el selector.
 *
 * @return array<string, string>
 */
function tpoe_periodos() {
	return array(
		'7'            => __( 'Últimos 7 días', 'tpo-estadisticas' ),
		'30'           => __( 'Últimos 30 días', 'tpo-estadisticas' ),
		'mes'          => __( 'Este mes', 'tpo-estadisticas' ),
		'mes_anterior' => __( 'Mes anterior', 'tpo-estadisticas' ),
		'90'           => __( 'Últimos 3 meses', 'tpo-estadisticas' ),
		'365'          => __( 'Últimos 12 meses', 'tpo-estadisticas' ),
		'personal'     => __( 'Elegir fechas', 'tpo-estadisticas' ),
	);
}

/**
 * Lee el período pedido y calcula el rango y el período anterior equivalente.
 *
 * @return array{periodo: string, desde: string, hasta: string, antes_desde: string, antes_hasta: string}
 */
function tpoe_rango() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Filtro de lectura por GET; no cambia datos.
	$periodo = isset( $_GET['periodo'] ) ? sanitize_key( wp_unslash( $_GET['periodo'] ) ) : '30';
	$desde_p = isset( $_GET['desde'] ) ? sanitize_text_field( wp_unslash( $_GET['desde'] ) ) : '';
	$hasta_p = isset( $_GET['hasta'] ) ? sanitize_text_field( wp_unslash( $_GET['hasta'] ) ) : '';
	// phpcs:enable

	if ( ! array_key_exists( $periodo, tpoe_periodos() ) ) {
		$periodo = '30';
	}

	$hoy = current_datetime()->setTime( 0, 0 );

	switch ( $periodo ) {
		case 'mes':
			$desde = $hoy->modify( 'first day of this month' );
			$hasta = $hoy;
			break;
		case 'mes_anterior':
			$desde = $hoy->modify( 'first day of last month' );
			$hasta = $hoy->modify( 'last day of last month' );
			break;
		case 'personal':
			$desde = tpoe_fecha_valida( $desde_p ) ? new DateTimeImmutable( $desde_p, wp_timezone() ) : $hoy->modify( '-29 days' );
			$hasta = tpoe_fecha_valida( $hasta_p ) ? new DateTimeImmutable( $hasta_p, wp_timezone() ) : $hoy;
			if ( $hasta > $hoy ) {
				$hasta = $hoy;
			}
			if ( $desde > $hasta ) {
				$desde = $hasta;
			}
			break;
		default:
			$desde = $hoy->modify( '-' . ( (int) $periodo - 1 ) . ' days' );
			$hasta = $hoy;
	}

	// Período anterior: misma cantidad de días, justo antes.
	$dias        = (int) $desde->diff( $hasta )->days + 1;
	$antes_hasta = $desde->modify( '-1 day' );
	$antes_desde = $antes_hasta->modify( '-' . ( $dias - 1 ) . ' days' );

	return array(
		'periodo'     => $periodo,
		'desde'       => $desde->format( 'Y-m-d' ),
		'hasta'       => $hasta->format( 'Y-m-d' ),
		'antes_desde' => $antes_desde->format( 'Y-m-d' ),
		'antes_hasta' => $antes_hasta->format( 'Y-m-d' ),
	);
}

/**
 * ¿Es una fecha válida con formato AAAA-MM-DD?
 *
 * @param string $fecha Fecha.
 * @return bool
 */
function tpoe_fecha_valida( $fecha ) {
	$partes = explode( '-', $fecha );

	return 3 === count( $partes ) && checkdate( (int) $partes[1], (int) $partes[2], (int) $partes[0] ) && 4 === strlen( $partes[0] );
}

/**
 * Fecha corta para mostrar (por ejemplo «3 dic»).
 *
 * @param string $fecha Fecha Y-m-d.
 * @param string $formato Formato de wp_date.
 * @return string
 */
function tpoe_fecha( $fecha, $formato = 'j M' ) {
	return (string) wp_date( $formato, strtotime( $fecha . ' 12:00:00 UTC' ), new DateTimeZone( 'UTC' ) );
}

/**
 * Número con separador de miles del idioma del sitio.
 *
 * @param int $n Número.
 * @return string
 */
function tpoe_numero( $n ) {
	return number_format_i18n( (int) $n );
}

/**
 * Indicador de variación respecto del período anterior.
 *
 * @param int $actual   Total actual.
 * @param int $anterior Total anterior.
 * @return string HTML escapado.
 */
function tpoe_html_variacion( $actual, $anterior ) {
	$variacion = tpoe_variacion( $actual, $anterior );

	if ( null === $variacion ) {
		return '<span class="tpoe-var tpoe-var--neutra">' . esc_html__( 'sin datos previos', 'tpo-estadisticas' ) . '</span>';
	}

	if ( 0 === $variacion ) {
		return '<span class="tpoe-var tpoe-var--neutra">' . esc_html__( 'igual que antes', 'tpo-estadisticas' ) . '</span>';
	}

	$sube  = $variacion > 0;
	$texto = sprintf(
		/* translators: %s: porcentaje con signo, por ejemplo +12%. */
		__( '%s respecto del período anterior', 'tpo-estadisticas' ),
		( $sube ? '+' : '' ) . $variacion . '%'
	);

	return sprintf(
		'<span class="tpoe-var tpoe-var--%1$s"><span aria-hidden="true">%2$s</span> %3$s</span>',
		$sube ? 'sube' : 'baja',
		$sube ? '▲' : '▼',
		esc_html( $texto )
	);
}

/**
 * Tarjeta con un número grande.
 *
 * @param string $titulo   Título.
 * @param int    $actual   Total actual.
 * @param int    $anterior Total anterior.
 * @param string $nota     Nota opcional debajo.
 */
function tpoe_tarjeta( $titulo, $actual, $anterior, $nota = '' ) {
	?>
	<div class="tpoe-tarjeta">
		<p class="tpoe-tarjeta__titulo"><?php echo esc_html( $titulo ); ?></p>
		<p class="tpoe-tarjeta__valor"><?php echo esc_html( tpoe_numero( $actual ) ); ?></p>
		<p class="tpoe-tarjeta__var"><?php echo tpoe_html_variacion( $actual, $anterior ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado en tpoe_html_variacion(). ?></p>
		<?php if ( '' !== $nota ) : ?>
			<p class="tpoe-tarjeta__nota"><?php echo esc_html( $nota ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Escala «redonda» para el eje vertical: tope y paso con números fáciles de leer.
 *
 * @param int $maximo Valor máximo de la serie.
 * @return array{tope: int, paso: int}
 */
function tpoe_escala( $maximo ) {
	if ( $maximo <= 4 ) {
		return array(
			'tope' => max( 1, $maximo ),
			'paso' => 1,
		);
	}

	$bruto     = $maximo / 4;
	$magnitud  = 10 ** (int) floor( log10( $bruto ) );
	$candidato = $magnitud;
	foreach ( array( 1, 2, 5, 10 ) as $factor ) {
		if ( $factor * $magnitud >= $bruto ) {
			$candidato = $factor * $magnitud;
			break;
		}
	}
	$paso = max( 1, (int) $candidato );

	return array(
		'tope' => (int) ( ceil( $maximo / $paso ) * $paso ),
		'paso' => $paso,
	);
}

/**
 * Gráfico de barras hecho con HTML y CSS (sin JavaScript ni librerías): eje vertical
 * con escala y líneas guía, nombre de lo que se mide, valor sobre cada barra y resumen
 * debajo. El texto mantiene su tamaño en cualquier ancho de pantalla. Cada barra
 * muestra su dato al pasar el mouse y el conjunto tiene descripción para lectores de pantalla.
 *
 * @param array<string, int> $serie     Etiqueta → valor.
 * @param string             $titulo    Título accesible.
 * @param string[]           $unidad    Unidad en singular y plural, por ejemplo array( 'contacto', 'contactos' ).
 * @param int                $etiquetas Cada cuántas barras se muestra la etiqueta del eje horizontal.
 * @param bool               $por_dia   Si la serie es por día (muestra el promedio diario).
 */
function tpoe_grafico( $serie, $titulo, $unidad, $etiquetas = 1, $por_dia = false ) {
	$cantidad = count( $serie );
	$total    = array_sum( $serie );

	if ( 0 === $cantidad || 0 === $total ) {
		echo '<p class="tpoe-vacio tpoe-vacio--grafico">' . esc_html__( 'Todavía no hay datos en este período.', 'tpo-estadisticas' ) . '</p>';
		return;
	}

	$nombre = static function ( $n ) use ( $unidad ) {
		return 1 === (int) $n ? $unidad[0] : $unidad[1];
	};

	$maximo   = max( $serie );
	$escala   = tpoe_escala( $maximo );
	$etiq_max = (string) array_search( $maximo, $serie, true );
	$valores  = $cantidad <= 31;
	$promedio = $total / $cantidad;

	$descripcion = sprintf(
		/* translators: 1: título, 2: total, 3: unidad, 4: etiqueta del punto mayor, 5: valor mayor. */
		__( '%1$s. Total: %2$s %3$s. El punto más alto es %4$s, con %5$s.', 'tpo-estadisticas' ),
		$titulo,
		tpoe_numero( $total ),
		$nombre( $total ),
		$etiq_max,
		tpoe_numero( $maximo )
	);
	?>
	<figure class="tpoe-grafico<?php echo $cantidad > 40 ? ' tpoe-grafico--denso' : ''; ?>">
		<p class="tpoe-grafico__unidad" aria-hidden="true"><?php echo esc_html( ucfirst( $unidad[1] ) ); ?></p>

		<div class="tpoe-grafico__area" role="img" aria-label="<?php echo esc_attr( $descripcion ); ?>">
			<div class="tpoe-grafico__escala" aria-hidden="true">
				<?php for ( $valor = 0; $valor <= $escala['tope']; $valor += $escala['paso'] ) : ?>
					<span class="tpoe-grafico__guia<?php echo 0 === $valor ? ' tpoe-grafico__guia--base' : ''; ?>" style="bottom:<?php echo esc_attr( (string) round( $valor / $escala['tope'] * 100, 3 ) ); ?>%"><span><?php echo esc_html( tpoe_numero( $valor ) ); ?></span></span>
				<?php endfor; ?>
			</div>

			<div class="tpoe-grafico__barras" aria-hidden="true" style="--tpoe-columnas:<?php echo esc_attr( (string) $cantidad ); ?>">
				<?php foreach ( $serie as $etiqueta => $valor ) : ?>
					<div class="tpoe-grafico__col" title="<?php echo esc_attr( $etiqueta . ': ' . tpoe_numero( $valor ) . ' ' . $nombre( $valor ) ); ?>">
						<?php if ( $valor > 0 ) : ?>
							<span class="tpoe-grafico__barra" style="height:<?php echo esc_attr( (string) round( $valor / $escala['tope'] * 100, 3 ) ); ?>%">
								<?php if ( $valores ) : ?>
									<span class="tpoe-grafico__valor"><?php echo esc_html( tpoe_numero( $valor ) ); ?></span>
								<?php endif; ?>
							</span>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="tpoe-grafico__eje" aria-hidden="true" style="--tpoe-columnas:<?php echo esc_attr( (string) $cantidad ); ?>">
			<?php
			$i = 0;
			foreach ( array_keys( $serie ) as $etiqueta ) :
				?>
				<span><?php echo 0 === $i % max( 1, $etiquetas ) ? esc_html( (string) $etiqueta ) : ''; ?></span>
				<?php
				++$i;
			endforeach;
			?>
		</div>

		<figcaption class="tpoe-grafico__resumen">
			<span><strong><?php echo esc_html( tpoe_numero( $total ) ); ?></strong> <?php echo esc_html( $nombre( $total ) ); ?> <?php esc_html_e( 'en total', 'tpo-estadisticas' ); ?></span>
			<?php if ( $por_dia ) : ?>
				<span>
					<strong><?php echo esc_html( number_format_i18n( $promedio, $promedio < 1 ? 2 : ( $promedio < 10 ? 1 : 0 ) ) ); ?></strong>
					<?php esc_html_e( 'por día en promedio', 'tpo-estadisticas' ); ?>
				</span>
			<?php endif; ?>
			<span>
				<?php esc_html_e( 'Más alto:', 'tpo-estadisticas' ); ?>
				<strong><?php echo esc_html( $etiq_max ); ?></strong>
				(<?php echo esc_html( tpoe_numero( $maximo ) . ' ' . $nombre( $maximo ) ); ?>)
			</span>
		</figcaption>
	</figure>
	<?php
}

/**
 * Tabla de ranking con barra proporcional.
 *
 * @param array<int, array{nombre: string, url?: string, n: int, extra?: string}> $filas Filas.
 * @param string                                                                  $col1  Encabezado de la primera columna.
 * @param string                                                                  $col2  Encabezado del total.
 * @param string                                                                  $vacio Texto si no hay datos.
 */
function tpoe_ranking( $filas, $col1, $col2, $vacio = '' ) {
	if ( ! $filas ) {
		echo '<p class="tpoe-vacio">' . esc_html( '' !== $vacio ? $vacio : __( 'Todavía no hay datos en este período.', 'tpo-estadisticas' ) ) . '</p>';
		return;
	}

	$maximo = max( 1, max( array_column( $filas, 'n' ) ) );
	?>
	<table class="widefat striped tpoe-ranking">
		<thead>
			<tr>
				<th scope="col"><?php echo esc_html( $col1 ); ?></th>
				<th scope="col" class="tpoe-num"><?php echo esc_html( $col2 ); ?></th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $filas as $fila ) : ?>
				<tr>
					<td>
						<?php if ( ! empty( $fila['url'] ) ) : ?>
							<a href="<?php echo esc_url( $fila['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $fila['nombre'] ); ?><span class="screen-reader-text"> <?php esc_html_e( '(se abre en una pestaña nueva)', 'tpo-estadisticas' ); ?></span></a>
						<?php else : ?>
							<?php echo esc_html( $fila['nombre'] ); ?>
						<?php endif; ?>
						<?php if ( ! empty( $fila['extra'] ) ) : ?>
							<span class="tpoe-extra"><?php echo esc_html( $fila['extra'] ); ?></span>
						<?php endif; ?>
						<span class="tpoe-barra" style="width:<?php echo esc_attr( (string) round( $fila['n'] / $maximo * 100, 1 ) ); ?>%" aria-hidden="true"></span>
					</td>
					<td class="tpoe-num"><?php echo esc_html( tpoe_numero( $fila['n'] ) ); ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<?php
}

/**
 * Convierte un agrupado por «objeto» en filas de ranking con el nombre de la página.
 *
 * @param array<string, int> $datos Objeto → total.
 * @return array
 */
function tpoe_filas_paginas( $datos ) {
	$ids = array();
	foreach ( array_keys( $datos ) as $objeto ) {
		if ( 0 === strpos( (string) $objeto, 'p:' ) ) {
			$ids[] = (int) substr( (string) $objeto, 2 );
		}
	}
	if ( $ids ) {
		_prime_post_caches( $ids, false, false );
	}

	$filas = array();
	foreach ( $datos as $objeto => $n ) {
		$pagina  = tpoe_pagina( (string) $objeto );
		$filas[] = array(
			'nombre' => $pagina['titulo'],
			'url'    => $pagina['url'],
			'n'      => $n,
		);
	}

	return $filas;
}

/**
 * Filas simples a partir de un agrupado, con una función que da el nombre.
 *
 * @param array<string, int> $datos  Valor → total.
 * @param callable|null      $nombre Función que recibe el valor y devuelve el nombre.
 * @return array
 */
function tpoe_filas( $datos, $nombre = null ) {
	$filas = array();
	foreach ( $datos as $valor => $n ) {
		$filas[] = array(
			'nombre' => $nombre ? (string) call_user_func( $nombre, (string) $valor ) : (string) $valor,
			'n'      => $n,
		);
	}

	return $filas;
}

/**
 * Pestañas del panel.
 *
 * @return array<string, string>
 */
function tpoe_pestanias() {
	return array(
		'resumen'   => __( 'Resumen', 'tpo-estadisticas' ),
		'contactos' => __( 'Contactos', 'tpo-estadisticas' ),
		'visitas'   => __( 'Visitas', 'tpo-estadisticas' ),
		'lectura'   => __( 'Lectura', 'tpo-estadisticas' ),
		'estado'    => __( 'Estado del sitio', 'tpo-estadisticas' ),
	);
}

/**
 * Pantalla principal de estadísticas.
 */
function tpoe_pagina_panel() {
	if ( ! tpoe_puede_ver() ) {
		wp_die( esc_html__( 'No tenés permiso para ver esta página.', 'tpo-estadisticas' ) );
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Navegación entre pestañas, solo lectura.
	$pestania = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'resumen';
	if ( ! array_key_exists( $pestania, tpoe_pestanias() ) ) {
		$pestania = 'resumen';
	}

	$rango = tpoe_rango();
	$base  = admin_url( 'admin.php?page=tpoe-panel' );
	?>
	<div class="wrap tpoe-panel">
		<div class="tpoe-cabecera">
			<h1><?php esc_html_e( 'Estadísticas', 'tpo-estadisticas' ); ?></h1>
			<p class="tpoe-cabecera__sitio"><?php echo esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ); ?></p>
		</div>

		<nav class="nav-tab-wrapper" aria-label="<?php esc_attr_e( 'Secciones de estadísticas', 'tpo-estadisticas' ); ?>">
			<?php
			foreach ( tpoe_pestanias() as $clave => $nombre ) :
				$tpoe_url_pestania = add_query_arg(
					array_filter(
						array(
							'tab'     => $clave,
							'periodo' => $rango['periodo'],
							'desde'   => 'personal' === $rango['periodo'] ? $rango['desde'] : '',
							'hasta'   => 'personal' === $rango['periodo'] ? $rango['hasta'] : '',
						)
					),
					$base
				);
				?>
				<a href="<?php echo esc_url( $tpoe_url_pestania ); ?>" class="nav-tab<?php echo $clave === $pestania ? ' nav-tab-active' : ''; ?>"<?php echo $clave === $pestania ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $nombre ); ?></a>
			<?php endforeach; ?>
		</nav>

		<?php if ( 'estado' !== $pestania ) : ?>
			<?php tpoe_selector_periodo( $rango, $pestania ); ?>
		<?php endif; ?>

		<div class="tpoe-contenido">
			<?php
			switch ( $pestania ) {
				case 'contactos':
					tpoe_seccion_contactos( $rango );
					break;
				case 'visitas':
					tpoe_seccion_visitas( $rango );
					break;
				case 'lectura':
					tpoe_seccion_lectura( $rango );
					break;
				case 'estado':
					tpoe_seccion_estado();
					break;
				default:
					tpoe_seccion_resumen( $rango );
			}
			?>
		</div>

		<p class="tpoe-pie">
			<?php esc_html_e( 'Sin cookies y sin datos personales: solo se guardan totales por día.', 'tpo-estadisticas' ); ?>
			<?php
			printf(
				/* translators: %s: enlace a Tu Profesión Online. */
				esc_html__( 'Desarrollado por %s.', 'tpo-estadisticas' ),
				'<a href="https://tuprofesiononline.com" target="_blank" rel="noopener noreferrer">Tu Profesión Online</a>'
			);
			?>
		</p>
	</div>
	<?php
}

/**
 * Selector de período y botón de exportar.
 *
 * @param array  $rango    Rango actual.
 * @param string $pestania Pestaña actual.
 */
function tpoe_selector_periodo( $rango, $pestania ) {
	$exportar = wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'tpoe_exportar',
				'desde'  => $rango['desde'],
				'hasta'  => $rango['hasta'],
			),
			admin_url( 'admin-post.php' )
		),
		'tpoe_exportar'
	);
	?>
	<form class="tpoe-filtro" method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>">
		<input type="hidden" name="page" value="tpoe-panel">
		<input type="hidden" name="tab" value="<?php echo esc_attr( $pestania ); ?>">

		<label for="tpoe-periodo"><?php esc_html_e( 'Período', 'tpo-estadisticas' ); ?></label>
		<select id="tpoe-periodo" name="periodo">
			<?php foreach ( tpoe_periodos() as $clave => $nombre ) : ?>
				<option value="<?php echo esc_attr( $clave ); ?>" <?php selected( $rango['periodo'], $clave ); ?>><?php echo esc_html( $nombre ); ?></option>
			<?php endforeach; ?>
		</select>

		<span class="tpoe-fechas">
			<label for="tpoe-desde"><?php esc_html_e( 'Desde', 'tpo-estadisticas' ); ?></label>
			<input type="date" id="tpoe-desde" name="desde" value="<?php echo esc_attr( $rango['desde'] ); ?>">
			<label for="tpoe-hasta"><?php esc_html_e( 'Hasta', 'tpo-estadisticas' ); ?></label>
			<input type="date" id="tpoe-hasta" name="hasta" value="<?php echo esc_attr( $rango['hasta'] ); ?>">
		</span>

		<?php submit_button( __( 'Ver', 'tpo-estadisticas' ), 'primary', '', false ); ?>
		<a class="button" href="<?php echo esc_url( $exportar ); ?>"><?php esc_html_e( 'Exportar a Excel (CSV)', 'tpo-estadisticas' ); ?></a>
		<a class="button" href="<?php echo esc_url( tpoe_url_imprimir( $rango ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Descargar PDF', 'tpo-estadisticas' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(se abre en una pestaña nueva)', 'tpo-estadisticas' ); ?></span></a>

		<p class="tpoe-rango">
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
	</form>
	<?php
}

/**
 * Serie diaria con etiquetas cortas, lista para el gráfico.
 *
 * @param string[] $tipos Tipos.
 * @param array    $rango Rango.
 * @return array<string, int>
 */
function tpoe_serie_grafico( $tipos, $rango ) {
	$serie = array();
	foreach ( tpoe_serie_diaria( $tipos, $rango['desde'], $rango['hasta'] ) as $dia => $n ) {
		$serie[ tpoe_fecha( $dia ) ] = $n;
	}

	return $serie;
}

/**
 * Cada cuántas barras se etiqueta el eje para que no se amontone.
 *
 * @param int $cantidad Cantidad de barras.
 * @return int
 */
function tpoe_paso_etiquetas( $cantidad ) {
	return max( 1, (int) ceil( $cantidad / 10 ) );
}

/**
 * Pestaña Resumen.
 *
 * @param array $rango Rango.
 */
function tpoe_seccion_resumen( $rango ) {
	$actual   = tpoe_totales( $rango['desde'], $rango['hasta'] );
	$anterior = tpoe_totales( $rango['antes_desde'], $rango['antes_hasta'] );
	$suma     = static function ( $totales, $tipos ) {
		return array_sum( array_intersect_key( $totales, array_flip( $tipos ) ) );
	};
	$contacto = tpoe_tipos_contacto();
	?>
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
			tpoe_grafico( $serie, __( 'Contactos por día', 'tpo-estadisticas' ), array( __( 'contacto', 'tpo-estadisticas' ), __( 'contactos', 'tpo-estadisticas' ) ), tpoe_paso_etiquetas( count( $serie ) ), true );
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Páginas que más contactos generan', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas_paginas( tpoe_agrupar( $contacto, $rango['desde'], $rango['hasta'], 'objeto', 10 ) ), __( 'Página', 'tpo-estadisticas' ), __( 'Contactos', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'De dónde llegan', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas_origen_grupos( $rango ), __( 'Origen', 'tpo-estadisticas' ), __( 'Visitas', 'tpo-estadisticas' ) ); ?>
		</section>
	</div>
	<?php
}

/**
 * Visitas agrupadas por tipo de origen (buscadores, redes, IA…).
 *
 * @param array $rango Rango.
 * @return array
 */
function tpoe_filas_origen_grupos( $rango ) {
	$grupos = array();
	foreach ( tpoe_agrupar( array( 'entrada' ), $rango['desde'], $rango['hasta'], 'detalle' ) as $origen => $n ) {
		$grupo            = tpoe_origen( (string) $origen )['grupo'];
		$grupos[ $grupo ] = ( $grupos[ $grupo ] ?? 0 ) + $n;
	}
	arsort( $grupos );

	return tpoe_filas( $grupos );
}

/**
 * Pestaña Contactos.
 *
 * @param array $rango Rango.
 */
function tpoe_seccion_contactos( $rango ) {
	$desde    = $rango['desde'];
	$hasta    = $rango['hasta'];
	$actual   = tpoe_totales( $desde, $hasta );
	$anterior = tpoe_totales( $rango['antes_desde'], $rango['antes_hasta'] );
	$contacto = tpoe_tipos_contacto();

	$enviados    = $actual['form_envio'] ?? 0;
	$abandonados = $actual['form_abandono'] ?? 0;
	$empezados   = $enviados + $abandonados;
	?>
	<div class="tpoe-tarjetas tpoe-tarjetas--chicas">
		<?php
		foreach ( array_merge( $contacto, array( 'form_abandono', 'copia', 'boton', 'red', 'mapa', 'descarga' ) ) as $tipo ) {
			tpoe_tarjeta( tpoe_nombre_tipo( $tipo ), $actual[ $tipo ] ?? 0, $anterior[ $tipo ] ?? 0 );
		}
		?>
	</div>

	<div class="tpoe-bloques">
		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'WhatsApp: desde dónde escriben', 'tpo-estadisticas' ); ?></h2>
			<?php
			tpoe_ranking(
				tpoe_filas(
					tpoe_agrupar( array( 'whatsapp' ), $desde, $hasta, 'detalle' ),
					'tpoe_nombre_lugar_whatsapp'
				),
				__( 'Lugar', 'tpo-estadisticas' ),
				__( 'Clics', 'tpo-estadisticas' )
			);
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Formularios', 'tpo-estadisticas' ); ?></h2>
			<?php if ( $empezados > 0 ) : ?>
				<p class="tpoe-dato">
					<?php
					printf(
						/* translators: 1: porcentaje enviado, 2: enviados, 3: empezados. */
						esc_html__( 'Se completa el %1$s%% de los formularios que se empiezan (%2$s de %3$s).', 'tpo-estadisticas' ),
						esc_html( (string) round( $enviados / $empezados * 100 ) ),
						esc_html( tpoe_numero( $enviados ) ),
						esc_html( tpoe_numero( $empezados ) )
					);
					?>
				</p>
			<?php endif; ?>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'form_envio' ), $desde, $hasta, 'detalle' ) ), __( 'Formulario enviado', 'tpo-estadisticas' ), __( 'Envíos', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Contactos por página', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas_paginas( tpoe_agrupar( $contacto, $desde, $hasta, 'objeto', 15 ) ), __( 'Página', 'tpo-estadisticas' ), __( 'Contactos', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Día de la semana', 'tpo-estadisticas' ); ?></h2>
			<?php
			$dias   = array(
				1 => __( 'Lunes', 'tpo-estadisticas' ),
				2 => __( 'Martes', 'tpo-estadisticas' ),
				3 => __( 'Miércoles', 'tpo-estadisticas' ),
				4 => __( 'Jueves', 'tpo-estadisticas' ),
				5 => __( 'Viernes', 'tpo-estadisticas' ),
				6 => __( 'Sábado', 'tpo-estadisticas' ),
				7 => __( 'Domingo', 'tpo-estadisticas' ),
			);
			$semana = array();
			foreach ( tpoe_por_dia_semana( $contacto, $desde, $hasta ) as $numero => $n ) {
				$semana[ mb_substr( $dias[ $numero ], 0, 3 ) ] = $n;
			}
			tpoe_grafico( $semana, __( 'Contactos por día de la semana', 'tpo-estadisticas' ), array( __( 'contacto', 'tpo-estadisticas' ), __( 'contactos', 'tpo-estadisticas' ) ) );
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Hora del día', 'tpo-estadisticas' ); ?></h2>
			<?php
			$horas = array_fill( 0, 24, 0 );
			foreach ( tpoe_agrupar( $contacto, $desde, $hasta, 'hora' ) as $hora => $n ) {
				$horas[ (int) $hora ] = $n;
			}
			$serie = array();
			foreach ( $horas as $hora => $n ) {
				$serie[ sprintf( '%02d h', $hora ) ] = $n;
			}
			tpoe_grafico( $serie, __( 'Contactos por hora del día', 'tpo-estadisticas' ), array( __( 'contacto', 'tpo-estadisticas' ), __( 'contactos', 'tpo-estadisticas' ) ), 3 );
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Celular o computadora', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( $contacto, $desde, $hasta, 'dispositivo' ), 'tpoe_nombre_dispositivo' ), __( 'Dispositivo', 'tpo-estadisticas' ), __( 'Contactos', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Botones', 'tpo-estadisticas' ); ?></h2>
			<?php
			$botones = array();
			foreach ( tpoe_agrupar_doble( array( 'boton' ), $desde, $hasta, 'detalle', 'objeto', 20 ) as $fila ) {
				$botones[] = array(
					'nombre' => $fila['a'],
					'extra'  => tpoe_pagina( $fila['b'] )['titulo'],
					'n'      => $fila['n'],
				);
			}
			tpoe_ranking( $botones, __( 'Botón y página', 'tpo-estadisticas' ), __( 'Clics', 'tpo-estadisticas' ), __( 'Sin clics en este período, o todavía no elegiste botones en los ajustes.', 'tpo-estadisticas' ) );
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Copiaron tu teléfono o correo', 'tpo-estadisticas' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Personas que seleccionaron y copiaron el dato en vez de tocar el enlace: suelen escribirte desde otra aplicación.', 'tpo-estadisticas' ); ?></p>
			<?php
			tpoe_ranking(
				tpoe_filas(
					tpoe_agrupar( array( 'copia' ), $desde, $hasta, 'detalle' ),
					static function ( $valor ) {
						return 'email' === $valor ? __( 'Correo', 'tpo-estadisticas' ) : __( 'Teléfono', 'tpo-estadisticas' );
					}
				),
				__( 'Dato copiado', 'tpo-estadisticas' ),
				__( 'Veces', 'tpo-estadisticas' )
			);
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Redes sociales', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'red' ), $desde, $hasta, 'detalle' ), static fn( $v ) => tpoe_origen( 'red:' . $v )['nombre'] ), __( 'Red', 'tpo-estadisticas' ), __( 'Clics', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Descargas', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'descarga' ), $desde, $hasta, 'detalle', 15 ) ), __( 'Archivo', 'tpo-estadisticas' ), __( 'Descargas', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Teléfonos y correos', 'tpo-estadisticas' ); ?></h2>
			<?php
			$destinos = array();
			foreach ( array( 'llamar', 'email' ) as $tipo ) {
				foreach ( tpoe_agrupar( array( $tipo ), $desde, $hasta, 'detalle' ) as $valor => $n ) {
					$destinos[] = array(
						'nombre' => '' !== (string) $valor ? (string) $valor : tpoe_nombre_tipo( $tipo ),
						'extra'  => tpoe_nombre_tipo( $tipo ),
						'n'      => $n,
					);
				}
			}
			tpoe_ranking( $destinos, __( 'Número o dirección', 'tpo-estadisticas' ), __( 'Clics', 'tpo-estadisticas' ) );
			?>
		</section>
	</div>
	<?php
}

/**
 * Nombre del lugar desde donde se tocó WhatsApp.
 *
 * @param string $valor Lugar guardado.
 * @return string
 */
function tpoe_nombre_lugar_whatsapp( $valor ) {
	$lugares = array(
		'flotante'  => __( 'Botón flotante', 'tpo-estadisticas' ),
		'cabecera'  => __( 'Cabecera (menú)', 'tpo-estadisticas' ),
		'pie'       => __( 'Pie de página', 'tpo-estadisticas' ),
		'contenido' => __( 'Botones y enlaces del contenido', 'tpo-estadisticas' ),
		'enlace'    => __( 'Botones y enlaces del contenido', 'tpo-estadisticas' ),
	);

	return $lugares[ $valor ] ?? $valor;
}

/**
 * Nombre del dispositivo.
 *
 * @param string $valor 1 o 0.
 * @return string
 */
function tpoe_nombre_dispositivo( $valor ) {
	return '1' === (string) $valor ? __( 'Celular', 'tpo-estadisticas' ) : __( 'Computadora', 'tpo-estadisticas' );
}

/**
 * Pestaña Visitas.
 *
 * @param array $rango Rango.
 */
function tpoe_seccion_visitas( $rango ) {
	$desde = $rango['desde'];
	$hasta = $rango['hasta'];
	?>
	<div class="tpoe-bloques">
		<section class="tpoe-bloque tpoe-bloque--ancho">
			<h2><?php esc_html_e( 'Visitas por día', 'tpo-estadisticas' ); ?></h2>
			<?php
			$serie = tpoe_serie_grafico( array( 'entrada' ), $rango );
			tpoe_grafico( $serie, __( 'Visitas por día', 'tpo-estadisticas' ), array( __( 'visita', 'tpo-estadisticas' ), __( 'visitas', 'tpo-estadisticas' ) ), tpoe_paso_etiquetas( count( $serie ) ), true );
			?>
		</section>

		<?php if ( tpoe_metrica_activa( 'tiempo' ) ) : ?>
			<section class="tpoe-bloque">
				<h2><?php esc_html_e( 'Cuánto tiempo se quedan', 'tpo-estadisticas' ); ?></h2>
				<?php
				$por_tramo = tpoe_agrupar( array( 'tiempo' ), $desde, $hasta, 'detalle' );
				$medio     = tpoe_tiempo_medio( $por_tramo );
				if ( null !== $medio ) {
					printf(
						'<p class="tpoe-dato">%s</p>',
						esc_html(
							sprintf(
								/* translators: %s: duración. */
								__( 'Tiempo medio en cada página: %s (aproximado).', 'tpo-estadisticas' ),
								tpoe_duracion( $medio )
							)
						)
					);
				}
				$serie = array();
				foreach ( tpoe_tramos_tiempo() as $clave => $tramo ) {
					$serie[ $tramo['corto'] ] = $por_tramo[ $clave ] ?? 0;
				}
				tpoe_grafico( $serie, __( 'Vistas según el tiempo en la página', 'tpo-estadisticas' ), array( __( 'vista', 'tpo-estadisticas' ), __( 'vistas', 'tpo-estadisticas' ) ) );
				?>
			</section>
		<?php endif; ?>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Páginas más vistas', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas_paginas( tpoe_agrupar( array( 'vista' ), $desde, $hasta, 'objeto', 15 ) ), __( 'Página', 'tpo-estadisticas' ), __( 'Vistas', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Por dónde entran', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas_paginas( tpoe_agrupar( array( 'entrada' ), $desde, $hasta, 'objeto', 10 ) ), __( 'Primera página vista', 'tpo-estadisticas' ), __( 'Visitas', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'De dónde llegan', 'tpo-estadisticas' ); ?></h2>
			<?php
			$filas = array();
			foreach ( tpoe_agrupar( array( 'entrada' ), $desde, $hasta, 'detalle', 20 ) as $origen => $n ) {
				$datos   = tpoe_origen( (string) $origen );
				$filas[] = array(
					'nombre' => $datos['nombre'],
					'extra'  => $datos['nombre'] !== $datos['grupo'] ? $datos['grupo'] : '',
					'n'      => $n,
				);
			}
			tpoe_ranking( $filas, __( 'Origen', 'tpo-estadisticas' ), __( 'Visitas', 'tpo-estadisticas' ) );
			?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Campañas', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'campania' ), $desde, $hasta, 'detalle', 15 ) ), __( 'Campaña (origen / medio / nombre)', 'tpo-estadisticas' ), __( 'Visitas', 'tpo-estadisticas' ), __( 'Sin campañas en este período. Se cuentan los enlaces con utm_source, por ejemplo: tusitio.com/?utm_source=instagram&utm_campaign=bio', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Celular o computadora', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'vista' ), $desde, $hasta, 'dispositivo' ), 'tpoe_nombre_dispositivo' ), __( 'Dispositivo', 'tpo-estadisticas' ), __( 'Vistas', 'tpo-estadisticas' ) ); ?>
		</section>

		<?php if ( tpoe_metrica_activa( 'pais' ) ) : ?>
			<section class="tpoe-bloque">
				<h2><?php esc_html_e( 'Países', 'tpo-estadisticas' ); ?></h2>
				<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'entrada' ), $desde, $hasta, 'pais', 15 ), 'tpoe_nombre_pais' ), __( 'País', 'tpo-estadisticas' ), __( 'Visitas', 'tpo-estadisticas' ), __( 'Sin datos de país: se necesita que el sitio use Cloudflare.', 'tpo-estadisticas' ) ); ?>
			</section>
		<?php endif; ?>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Enlaces a otras webs', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( 'salida' ), $desde, $hasta, 'detalle', 15 ) ), __( 'Web de destino', 'tpo-estadisticas' ), __( 'Clics', 'tpo-estadisticas' ), __( 'Nadie salió del sitio por un enlace en este período.', 'tpo-estadisticas' ) ); ?>
		</section>

		<section class="tpoe-bloque">
			<h2><?php esc_html_e( 'Páginas no encontradas (404)', 'tpo-estadisticas' ); ?></h2>
			<?php tpoe_ranking( tpoe_filas( tpoe_agrupar( array( '404' ), $desde, $hasta, 'objeto', 20 ) ), __( 'Dirección pedida', 'tpo-estadisticas' ), __( 'Veces', 'tpo-estadisticas' ), __( 'Ninguna en este período.', 'tpo-estadisticas' ) ); ?>
		</section>
	</div>
	<?php
}

/**
 * Pestaña Lectura.
 *
 * @param array $rango Rango.
 */
function tpoe_seccion_lectura( $rango ) {
	$paginas = array_slice( tpoe_lectura_por_pagina( $rango['desde'], $rango['hasta'] ), 0, 30, true );
	?>
	<section class="tpoe-bloque tpoe-bloque--ancho">
		<h2><?php esc_html_e( 'Hasta dónde leen', 'tpo-estadisticas' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Porcentaje de las vistas de cada página que llegaron a la mitad y al final, y tiempo medio aproximado con la página a la vista. En las páginas muy cortas no se mide hasta dónde leen.', 'tpo-estadisticas' ); ?></p>

		<?php if ( ! $paginas ) : ?>
			<p class="tpoe-vacio"><?php esc_html_e( 'Todavía no hay datos en este período.', 'tpo-estadisticas' ); ?></p>
		<?php else : ?>
			<table class="widefat striped tpoe-ranking">
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Página', 'tpo-estadisticas' ); ?></th>
						<th scope="col" class="tpoe-num"><?php esc_html_e( 'Vistas', 'tpo-estadisticas' ); ?></th>
						<th scope="col" class="tpoe-num"><?php esc_html_e( 'Llegan a la mitad', 'tpo-estadisticas' ); ?></th>
						<th scope="col" class="tpoe-num"><?php esc_html_e( 'Llegan al final', 'tpo-estadisticas' ); ?></th>
						<th scope="col" class="tpoe-num"><?php esc_html_e( 'Tiempo medio', 'tpo-estadisticas' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					foreach ( $paginas as $objeto => $datos ) :
						$pagina = tpoe_pagina( (string) $objeto );
						$vistas = max( 1, $datos['vistas'] );
						?>
						<tr>
							<td>
								<?php if ( $pagina['url'] ) : ?>
									<a href="<?php echo esc_url( $pagina['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $pagina['titulo'] ); ?><span class="screen-reader-text"> <?php esc_html_e( '(se abre en una pestaña nueva)', 'tpo-estadisticas' ); ?></span></a>
								<?php else : ?>
									<?php echo esc_html( $pagina['titulo'] ); ?>
								<?php endif; ?>
							</td>
							<td class="tpoe-num"><?php echo esc_html( tpoe_numero( $datos['vistas'] ) ); ?></td>
							<td class="tpoe-num"><?php echo esc_html( min( 100, round( $datos['50'] / $vistas * 100 ) ) . '%' ); ?></td>
							<td class="tpoe-num"><?php echo esc_html( min( 100, round( $datos['100'] / $vistas * 100 ) ) . '%' ); ?></td>
							<td class="tpoe-num"><?php echo esc_html( tpoe_duracion( tpoe_tiempo_medio( $datos['tiempo'] ) ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</section>
	<?php
}

/**
 * Recuadro en el Escritorio: el mes en curso contra los mismos días del mes anterior.
 */
function tpoe_registrar_widget() {
	if ( ! tpoe_puede_ver() ) {
		return;
	}

	wp_add_dashboard_widget( 'tpoe_resumen', __( 'Estadísticas del mes', 'tpo-estadisticas' ), 'tpoe_widget' );
}
add_action( 'wp_dashboard_setup', 'tpoe_registrar_widget' );

/**
 * Rango «este mes hasta hoy» y los mismos días del mes anterior (comparación justa).
 *
 * @return array{desde: string, hasta: string, antes_desde: string, antes_hasta: string}
 */
function tpoe_rango_mes_en_curso() {
	$hoy         = current_datetime()->setTime( 0, 0 );
	$desde       = $hoy->modify( 'first day of this month' );
	$antes_desde = $hoy->modify( 'first day of last month' );
	$fin_antes   = $hoy->modify( 'last day of last month' );
	$antes_hasta = $antes_desde->modify( '+' . ( (int) $hoy->format( 'j' ) - 1 ) . ' days' );

	if ( $antes_hasta > $fin_antes ) {
		$antes_hasta = $fin_antes;
	}

	return array(
		'desde'       => $desde->format( 'Y-m-d' ),
		'hasta'       => $hoy->format( 'Y-m-d' ),
		'antes_desde' => $antes_desde->format( 'Y-m-d' ),
		'antes_hasta' => $antes_hasta->format( 'Y-m-d' ),
	);
}

/**
 * Contenido del recuadro del Escritorio.
 */
function tpoe_widget() {
	$rango    = tpoe_rango_mes_en_curso();
	$actual   = tpoe_totales( $rango['desde'], $rango['hasta'] );
	$anterior = tpoe_totales( $rango['antes_desde'], $rango['antes_hasta'] );
	$filas    = array_merge( tpoe_tipos_contacto(), array( 'entrada' ) );
	?>
	<p class="tpoe-widget__rango">
		<?php
		printf(
			/* translators: 1: fecha inicial, 2: fecha final. */
			esc_html__( 'Del %1$s al %2$s, comparado con los mismos días del mes anterior.', 'tpo-estadisticas' ),
			esc_html( tpoe_fecha( $rango['desde'] ) ),
			esc_html( tpoe_fecha( $rango['hasta'] ) )
		);
		?>
	</p>
	<table class="tpoe-widget">
		<tbody>
			<?php foreach ( $filas as $tipo ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( tpoe_nombre_tipo( $tipo ) ); ?></th>
					<td class="tpoe-num"><strong><?php echo esc_html( tpoe_numero( $actual[ $tipo ] ?? 0 ) ); ?></strong></td>
					<td><?php echo tpoe_html_variacion( $actual[ $tipo ] ?? 0, $anterior[ $tipo ] ?? 0 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escapado en tpoe_html_variacion(). ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=tpoe-panel&periodo=mes' ) ); ?>"><?php esc_html_e( 'Ver todas las estadísticas', 'tpo-estadisticas' ); ?></a></p>
	<?php
}

/**
 * Exporta los datos del período a CSV (separado por punto y coma, como lo abre Excel en español).
 */
function tpoe_exportar() {
	if ( ! tpoe_puede_ver() ) {
		wp_die( esc_html__( 'No tenés permiso para exportar estas estadísticas.', 'tpo-estadisticas' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'tpoe_exportar' );

	global $wpdb;

	$desde = isset( $_GET['desde'] ) ? sanitize_text_field( wp_unslash( $_GET['desde'] ) ) : '';
	$hasta = isset( $_GET['hasta'] ) ? sanitize_text_field( wp_unslash( $_GET['hasta'] ) ) : '';
	if ( ! tpoe_fecha_valida( $desde ) || ! tpoe_fecha_valida( $hasta ) ) {
		wp_die( esc_html__( 'Las fechas no son válidas.', 'tpo-estadisticas' ), '', array( 'response' => 400 ) );
	}

	$tabla = tpoe_tabla();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Tabla propia, exportación puntual.
	$filas = $wpdb->get_results(
		$wpdb->prepare(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- El nombre de la tabla sale de $wpdb->prefix.
			"SELECT dia, tipo, detalle, objeto, dispositivo, pais, SUM(total) AS total FROM {$tabla}
			WHERE dia BETWEEN %s AND %s
			GROUP BY dia, tipo, detalle, objeto, dispositivo, pais
			ORDER BY dia ASC, tipo ASC",
			$desde,
			$hasta
		),
		ARRAY_A
	);

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="estadisticas-' . $desde . '-a-' . $hasta . '.csv"' );

	$salida = fopen( 'php://output', 'w' );
	// Marca UTF-8 para que Excel muestre bien los acentos.
	fwrite( $salida, "\xEF\xBB\xBF" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fwrite -- Salida directa del CSV.
	fputcsv( $salida, array( __( 'Día', 'tpo-estadisticas' ), __( 'Tipo', 'tpo-estadisticas' ), __( 'Detalle', 'tpo-estadisticas' ), __( 'Página', 'tpo-estadisticas' ), __( 'Dispositivo', 'tpo-estadisticas' ), __( 'País', 'tpo-estadisticas' ), __( 'Total', 'tpo-estadisticas' ) ), ';', '"', '\\' );

	foreach ( (array) $filas as $fila ) {
		$detalle = 'entrada' === $fila['tipo'] ? tpoe_origen( $fila['detalle'] )['nombre'] : $fila['detalle'];
		fputcsv(
			$salida,
			array(
				$fila['dia'],
				tpoe_nombre_tipo( $fila['tipo'] ),
				tpoe_csv_seguro( $detalle ),
				tpoe_csv_seguro( tpoe_pagina( $fila['objeto'] )['titulo'] ),
				tpoe_nombre_dispositivo( $fila['dispositivo'] ),
				$fila['pais'],
				(int) $fila['total'],
			),
			';',
			'"',
			'\\'
		);
	}

	fclose( $salida ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose -- Salida directa del CSV.
	exit;
}
add_action( 'admin_post_tpoe_exportar', 'tpoe_exportar' );

/**
 * Evita que Excel interprete un texto como fórmula (inyección en CSV).
 *
 * @param string $texto Texto de una celda.
 * @return string
 */
function tpoe_csv_seguro( $texto ) {
	$texto = (string) $texto;

	return preg_match( '/^[=+\-@\t\r]/', $texto ) ? "'" . $texto : $texto;
}
