<?php
/**
 * Desinstalación: borra los ajustes del plugin.
 *
 * Los títulos y descripciones de cada página (campos _tpo_seo_*) y la lista de redirecciones
 * se conservan a propósito: perderlos dañaría el posicionamiento si se reinstala.
 *
 * @package TPO_SEO
 */

// Solo se ejecuta desde la desinstalación de WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tpo_seo_ajustes' );
delete_option( 'tpo_seo_404' );
delete_option( 'tpo_seo_impactos' );
delete_transient( 'tpo_seo_ids_noindex' );
delete_transient( 'tpo_seo_llms' );
delete_transient( 'tpo_seo_salud' );
delete_option( 'tpo_seo_indexnow' );
delete_option( 'tpo_seo_migracion_rm' );
