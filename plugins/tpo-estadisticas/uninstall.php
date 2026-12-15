<?php
/**
 * Limpieza al borrar el plugin desde el escritorio (no al desactivarlo):
 * borra la tabla de estadísticas, los ajustes y la tarea programada.
 *
 * @package TPO_Estadisticas
 */

// Solo WordPress puede ejecutar este archivo, y solo durante la desinstalación.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

$tpoe_tabla = $wpdb->prefix . 'tpoe_eventos';

// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Tabla propia; el nombre sale de $wpdb->prefix.
$wpdb->query( "DROP TABLE IF EXISTS {$tpoe_tabla}" );

delete_option( 'tpoe_ajustes' );
delete_option( 'tpoe_version_bd' );
delete_option( 'tpoe_informe_enviado' );
delete_option( 'tpoe_botones_detectados' );
delete_option( 'tpoe_metricas_conocidas' );

// Gráficos de los informes guardados en wp-content/uploads/tpo-estadisticas.
$tpoe_subidas = wp_upload_dir( null, false );
$tpoe_carpeta = trailingslashit( $tpoe_subidas['basedir'] ) . 'tpo-estadisticas';
if ( is_dir( $tpoe_carpeta ) ) {
	foreach ( (array) glob( $tpoe_carpeta . '/*' ) as $tpoe_archivo ) {
		if ( is_string( $tpoe_archivo ) && is_file( $tpoe_archivo ) ) {
			wp_delete_file( $tpoe_archivo );
		}
	}
	rmdir( $tpoe_carpeta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- Carpeta propia, ya vacía.
}

wp_clear_scheduled_hook( 'tpoe_tarea_diaria' );

// Contadores del límite por minuto que hayan quedado vivos.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Limpieza única al desinstalar.
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_tpoe_l_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_tpoe_l_' ) . '%'
	)
);
