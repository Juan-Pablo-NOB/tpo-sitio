<?php
/**
 * Limpieza al borrar el plugin desde el escritorio (no al desactivarlo).
 *
 * Borra los ajustes. Las consultas recibidas y los proyectos NO se borran:
 * son contenido del sitio y perderlos por desinstalar sería un error difícil de deshacer.
 *
 * @package TPO_Core
 */

// Solo WordPress puede ejecutar este archivo, y solo durante la desinstalación.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tpo_core_ajustes' );
