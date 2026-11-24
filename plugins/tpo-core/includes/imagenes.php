<?php
/**
 * Imágenes: los tamaños que WordPress genera al subir JPG o PNG se guardan en WebP.
 *
 * Usa la función nativa de WordPress (sin plugin). El archivo original queda como se subió;
 * en la web se muestran los tamaños generados, que pesan bastante menos.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Formato de salida de los tamaños generados.
 *
 * @param array $formatos Formato de origen => formato de salida.
 * @return array
 */
function tpo_core_formato_webp( $formatos ) {
	// Solo si el servidor puede escribir WebP (GD o Imagick con soporte).
	if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return $formatos;
	}

	$formatos['image/jpeg'] = 'image/webp';
	$formatos['image/png']  = 'image/webp';

	return $formatos;
}
add_filter( 'image_editor_output_format', 'tpo_core_formato_webp' );
