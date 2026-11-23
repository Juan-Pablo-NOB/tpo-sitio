<?php
/**
 * Render del botón de modo claro/oscuro.
 *
 * El sitio arranca en oscuro. El texto accesible y los íconos se actualizan con assets/js/tema.js.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<button type="button" <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-modo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?> aria-label="<?php esc_attr_e( 'Cambiar a modo claro', 'tpo' ); ?>" data-label-claro="<?php esc_attr_e( 'Cambiar a modo claro', 'tpo' ); ?>" data-label-oscuro="<?php esc_attr_e( 'Cambiar a modo oscuro', 'tpo' ); ?>">
	<svg class="tpo-modo__sol" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
	<svg class="tpo-modo__luna" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
</button>
