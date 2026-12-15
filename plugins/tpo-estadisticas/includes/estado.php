<?php
/**
 * Pestaña «Estado del sitio»: actualizaciones, publicaciones, copias de seguridad y avisos básicos.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cantidad de entradas publicadas entre dos fechas.
 *
 * @param string $desde Fecha inicial (Y-m-d).
 * @param string $hasta Fecha final (Y-m-d).
 * @return int
 */
function tpoe_entradas_publicadas( $desde, $hasta ) {
	$consulta = new WP_Query(
		array(
			'post_type'              => 'post',
			'post_status'            => 'publish',
			'fields'                 => 'ids',
			'posts_per_page'         => 1,
			'no_found_rows'          => false,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
			'date_query'             => array(
				array(
					'after'     => $desde,
					'before'    => $hasta,
					'inclusive' => true,
				),
			),
		)
	);

	return (int) $consulta->found_posts;
}

/**
 * Última copia de seguridad, si un plugin de copias conocido la informa.
 *
 * @return array{fecha: int, origen: string}|null
 */
function tpoe_ultima_copia() {
	// UpdraftPlus.
	$updraft = get_option( 'updraft_last_backup' );
	if ( is_array( $updraft ) && ! empty( $updraft['backup_time'] ) ) {
		return array(
			'fecha'  => (int) $updraft['backup_time'],
			'origen' => 'UpdraftPlus',
		);
	}

	// BackWPup guarda la última ejecución de cada tarea.
	if ( class_exists( 'BackWPup_Option' ) && method_exists( 'BackWPup_Option', 'get_job_ids' ) ) {
		$ultima = 0;
		foreach ( (array) BackWPup_Option::get_job_ids() as $tarea ) {
			$ultima = max( $ultima, (int) BackWPup_Option::get( $tarea, 'lastrun' ) );
		}
		if ( $ultima > 0 ) {
			return array(
				'fecha'  => $ultima,
				'origen' => 'BackWPup',
			);
		}
	}

	/**
	 * Permite informar la fecha de la última copia desde otro plugin o desde el hosting.
	 *
	 * @param array|null $copia Array con 'fecha' (marca de tiempo) y 'origen', o null.
	 */
	$copia = apply_filters( 'tpoe_ultima_copia', null );

	return is_array( $copia ) && ! empty( $copia['fecha'] ) ? $copia : null;
}

/**
 * Fila de la tabla de estado.
 *
 * @param string    $titulo Qué se revisa.
 * @param bool|null $bien Si está bien; null si no hay dato para juzgarlo.
 * @param string    $texto  Detalle.
 */
function tpoe_fila_estado( $titulo, $bien, $texto ) {
	?>
	<tr>
		<th scope="row"><?php echo esc_html( $titulo ); ?></th>
		<td>
			<?php if ( null === $bien ) : ?>
				<span>—</span>
			<?php elseif ( $bien ) : ?>
				<span class="tpoe-ok"><span aria-hidden="true">✓</span> <?php esc_html_e( 'Bien', 'tpo-estadisticas' ); ?></span>
			<?php else : ?>
				<span class="tpoe-aviso"><span aria-hidden="true">!</span> <?php esc_html_e( 'Revisar', 'tpo-estadisticas' ); ?></span>
			<?php endif; ?>
		</td>
		<td><?php echo esc_html( $texto ); ?></td>
	</tr>
	<?php
}

/**
 * Contenido de la pestaña.
 */
function tpoe_seccion_estado() {
	require_once ABSPATH . 'wp-admin/includes/update.php';
	require_once ABSPATH . 'wp-admin/includes/plugin.php';

	$actualizaciones = wp_get_update_data();
	$cuentas         = $actualizaciones['counts'];

	$hoy       = current_datetime();
	$este_mes  = tpoe_entradas_publicadas( $hoy->modify( 'first day of this month' )->format( 'Y-m-d' ), $hoy->format( 'Y-m-d' ) );
	$mes_antes = tpoe_entradas_publicadas( $hoy->modify( 'first day of last month' )->format( 'Y-m-d' ), $hoy->modify( 'last day of last month' )->format( 'Y-m-d' ) );
	$copia     = tpoe_ultima_copia();
	$visible   = '1' === (string) get_option( 'blog_public' );
	$https     = 0 === strpos( home_url(), 'https://' );
	?>
	<section class="tpoe-bloque tpoe-bloque--ancho">
		<h2><?php esc_html_e( 'Estado del sitio', 'tpo-estadisticas' ); ?></h2>

		<table class="widefat striped tpoe-estado">
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Qué se revisa', 'tpo-estadisticas' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Estado', 'tpo-estadisticas' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Detalle', 'tpo-estadisticas' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				tpoe_fila_estado(
					__( 'WordPress', 'tpo-estadisticas' ),
					0 === (int) $cuentas['wordpress'],
					0 === (int) $cuentas['wordpress']
						/* translators: %s: versión de WordPress. */
						? sprintf( __( 'Versión %s, al día.', 'tpo-estadisticas' ), get_bloginfo( 'version' ) )
						/* translators: %s: versión de WordPress. */
						: sprintf( __( 'Versión %s: hay una actualización disponible.', 'tpo-estadisticas' ), get_bloginfo( 'version' ) )
				);

				tpoe_fila_estado(
					__( 'Plugins', 'tpo-estadisticas' ),
					0 === (int) $cuentas['plugins'],
					0 === (int) $cuentas['plugins']
						? __( 'Todos al día.', 'tpo-estadisticas' )
						/* translators: %d: cantidad de plugins. */
						: sprintf( _n( '%d plugin con actualización pendiente.', '%d plugins con actualizaciones pendientes.', (int) $cuentas['plugins'], 'tpo-estadisticas' ), (int) $cuentas['plugins'] )
				);

				tpoe_fila_estado(
					__( 'Tema', 'tpo-estadisticas' ),
					0 === (int) $cuentas['themes'],
					0 === (int) $cuentas['themes']
						? __( 'Al día.', 'tpo-estadisticas' )
						/* translators: %d: cantidad de temas. */
						: sprintf( _n( '%d tema con actualización pendiente.', '%d temas con actualizaciones pendientes.', (int) $cuentas['themes'], 'tpo-estadisticas' ), (int) $cuentas['themes'] )
				);

				tpoe_fila_estado(
					__( 'Versión de PHP', 'tpo-estadisticas' ),
					version_compare( PHP_VERSION, '8.1', '>=' ),
					version_compare( PHP_VERSION, '8.1', '>=' )
						/* translators: %s: versión de PHP. */
						? sprintf( __( 'PHP %s.', 'tpo-estadisticas' ), PHP_VERSION )
						/* translators: %s: versión de PHP. */
						: sprintf( __( 'PHP %s: conviene pasar a 8.1 o superior desde el panel del hosting.', 'tpo-estadisticas' ), PHP_VERSION )
				);

				tpoe_fila_estado(
					__( 'Conexión segura (HTTPS)', 'tpo-estadisticas' ),
					$https,
					$https ? __( 'El sitio usa HTTPS.', 'tpo-estadisticas' ) : __( 'El sitio no usa HTTPS: los navegadores lo marcan como no seguro.', 'tpo-estadisticas' )
				);

				tpoe_fila_estado(
					__( 'Visible en Google', 'tpo-estadisticas' ),
					$visible,
					$visible
						? __( 'Los buscadores pueden indexar el sitio.', 'tpo-estadisticas' )
						: __( 'Está marcada la opción «Disuadir a los motores de búsqueda» (Ajustes → Lectura): el sitio no aparece en Google.', 'tpo-estadisticas' )
				);

				tpoe_fila_estado(
					__( 'Copia de seguridad', 'tpo-estadisticas' ),
					null === $copia ? null : ( time() - (int) $copia['fecha'] ) < 8 * DAY_IN_SECONDS,
					null !== $copia
						/* translators: 1: fecha, 2: plugin que la hizo. */
						? sprintf( __( 'Última copia: %1$s (%2$s).', 'tpo-estadisticas' ), wp_date( get_option( 'date_format' ) . ' H:i', (int) $copia['fecha'] ), $copia['origen'] )
						: __( 'No hay un plugin de copias que informe la fecha. Si el hosting hace copias automáticas, se consultan en su panel.', 'tpo-estadisticas' )
				);
				?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Entradas publicadas', 'tpo-estadisticas' ); ?></th>
					<td>—</td>
					<td>
						<?php
						printf(
							/* translators: 1: entradas de este mes, 2: entradas del mes anterior. */
							esc_html__( 'Este mes: %1$s. Mes anterior: %2$s.', 'tpo-estadisticas' ),
							esc_html( tpoe_numero( $este_mes ) ),
							esc_html( tpoe_numero( $mes_antes ) )
						);
						?>
					</td>
				</tr>
			</tbody>
		</table>
	</section>
	<?php
}
