<?php
/**
 * Tarea diaria: borra los datos más viejos que el plazo elegido en los ajustes.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Borra por tandas para no bloquear la tabla en sitios con muchos datos.
 */
function tpoe_borrar_datos_viejos() {
	global $wpdb;

	$meses = max( 1, (int) tpoe_ajuste( 'meses' ) );
	$corte = current_datetime()->modify( '-' . $meses . ' months' )->format( 'Y-m-d' );
	$tabla = tpoe_tabla();

	for ( $tanda = 0; $tanda < 20; $tanda++ ) {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery -- Tabla propia, borrado periódico.
		$borradas = $wpdb->query(
			// phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- El nombre de la tabla sale de $wpdb->prefix.
			$wpdb->prepare( "DELETE FROM {$tabla} WHERE dia < %s LIMIT 5000", $corte )
		);

		if ( ! $borradas || $borradas < 5000 ) {
			break;
		}
	}
}
add_action( 'tpoe_tarea_diaria', 'tpoe_borrar_datos_viejos' );
