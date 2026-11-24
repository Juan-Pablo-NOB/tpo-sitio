<?php
/**
 * Render del bloque Formulario de contacto: delega en includes/contacto.php.
 *
 * @package TPO_Core
 *
 * @var array $attributes Atributos del bloque.
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo tpo_core_formulario_html( get_block_wrapper_attributes( array( 'class' => 'tpo-formulario' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- la función escapa cada salida.
