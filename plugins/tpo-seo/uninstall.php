<?php
/**
 * Desinstalación: borra los ajustes del plugin.
 *
 * Los títulos y descripciones de cada página (campos _tpo_seo_*) se conservan a propósito:
 * son contenido del sitio y perderlos dañaría el posicionamiento si se reinstala.
 *
 * @package TPO_SEO
 */

// Solo se ejecuta desde la desinstalación de WordPress.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tpo_seo_ajustes' );
