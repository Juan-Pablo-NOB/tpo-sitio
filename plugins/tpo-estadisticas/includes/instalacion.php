<?php
/**
 * Instalación: tabla de datos, actualizaciones de su estructura y tareas programadas.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Versión de la estructura de la tabla. Se sube solo cuando cambia la tabla.
 */
const TPOE_VERSION_BD = '1';

/**
 * Nombre completo de la tabla de eventos (con el prefijo del sitio).
 *
 * @return string
 */
function tpoe_tabla() {
	global $wpdb;

	return $wpdb->prefix . 'tpoe_eventos';
}

/**
 * Crea o actualiza la tabla.
 *
 * Guarda totales, no visitas sueltas: una fila por combinación de día, hora,
 * tipo de evento, detalle, página, dispositivo y país, con un contador.
 * La columna "clave" resume esa combinación para sumar con una sola consulta.
 */
function tpoe_crear_tabla() {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$tabla   = tpoe_tabla();
	$charset = $wpdb->get_charset_collate();

	// dbDelta exige este formato: dos espacios antes de PRIMARY KEY y sin coma final.
	$sql = "CREATE TABLE {$tabla} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		clave char(32) NOT NULL,
		dia date NOT NULL,
		hora tinyint(3) unsigned NOT NULL DEFAULT 0,
		tipo varchar(24) NOT NULL,
		detalle varchar(100) NOT NULL DEFAULT '',
		objeto varchar(191) NOT NULL DEFAULT '',
		dispositivo tinyint(3) unsigned NOT NULL DEFAULT 0,
		pais char(2) NOT NULL DEFAULT '',
		total int(10) unsigned NOT NULL DEFAULT 0,
		PRIMARY KEY  (id),
		UNIQUE KEY clave (clave),
		KEY dia_tipo (dia,tipo)
	) {$charset};";

	dbDelta( $sql );

	update_option( 'tpoe_version_bd', TPOE_VERSION_BD, false );
}

/**
 * Al activar: tabla, ajustes por defecto y limpieza diaria.
 */
function tpoe_activar() {
	tpoe_crear_tabla();

	if ( false === get_option( 'tpoe_ajustes' ) ) {
		add_option( 'tpoe_ajustes', tpoe_ajustes_defecto(), '', false );
	}

	if ( ! wp_next_scheduled( 'tpoe_tarea_diaria' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tpoe_tarea_diaria' );
	}
}

/**
 * Al desactivar: quita la tarea programada. Los datos se conservan
 * (solo se borran al eliminar el plugin, en uninstall.php).
 */
function tpoe_desactivar() {
	wp_clear_scheduled_hook( 'tpoe_tarea_diaria' );
}

/**
 * Si el plugin se actualizó sin reactivarlo, pone al día la tabla y la tarea.
 */
function tpoe_revisar_version() {
	if ( get_option( 'tpoe_version_bd' ) !== TPOE_VERSION_BD ) {
		tpoe_crear_tabla();
	}

	if ( ! wp_next_scheduled( 'tpoe_tarea_diaria' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tpoe_tarea_diaria' );
	}

	tpoe_sumar_metricas_nuevas();
}
add_action( 'admin_init', 'tpoe_revisar_version' );

/**
 * Las métricas que agrega una actualización quedan activas también en los sitios
 * que ya tenían los ajustes guardados (las que la persona desmarcó siguen desmarcadas).
 */
function tpoe_sumar_metricas_nuevas() {
	$todas     = tpoe_claves_metricas();
	$conocidas = get_option( 'tpoe_metricas_conocidas' );

	if ( false === $conocidas ) {
		// Las que existían hasta la versión 0.3.
		$conocidas = array( 'llamar', 'whatsapp', 'email', 'formularios', 'botones', 'redes', 'mapas', 'descargas', 'vistas', 'origen', 'campanias', 'pais', 'error404', 'lectura' );
	}

	$nuevas = array_diff( $todas, (array) $conocidas );
	if ( ! $nuevas ) {
		return;
	}

	$ajustes = get_option( 'tpoe_ajustes' );
	if ( is_array( $ajustes ) && isset( $ajustes['metricas'] ) ) {
		$ajustes['metricas'] = array_values( array_unique( array_merge( (array) $ajustes['metricas'], $nuevas ) ) );
		update_option( 'tpoe_ajustes', $ajustes );
	}

	update_option( 'tpoe_metricas_conocidas', $todas, false );
}
