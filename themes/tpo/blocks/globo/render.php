<?php
/**
 * Render del globo animado del hero de Inicio (decorativo).
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-globo' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?> aria-hidden="true">
	<span class="tpo-globo__chip tpo-globo__chip--1"><span class="tpo-punto"></span><?php esc_html_e( 'Carga rápida', 'tpo' ); ?></span>
	<span class="tpo-globo__chip tpo-globo__chip--2">↗ <?php esc_html_e( 'Enfocada en contacto', 'tpo' ); ?></span>
	<svg class="tpo-globo__svg" viewBox="0 0 400 400" focusable="false">
		<ellipse class="tpo-globo__orbita" cx="200" cy="200" rx="190" ry="70" transform="rotate(-24 200 200)"/>
		<circle class="tpo-globo__trazo" cx="200" cy="200" r="150"/>
		<ellipse class="tpo-globo__trazo tpo-globo__meridiano" cx="200" cy="200" rx="150" ry="150"/>
		<ellipse class="tpo-globo__trazo tpo-globo__meridiano" cx="200" cy="200" rx="150" ry="150"/>
		<ellipse class="tpo-globo__trazo tpo-globo__meridiano" cx="200" cy="200" rx="150" ry="150"/>
		<ellipse class="tpo-globo__trazo tpo-globo__meridiano" cx="200" cy="200" rx="150" ry="150"/>
		<path class="tpo-globo__trazo" d="M50 200h300M68 125h264M68 275h264"/>
		<path class="tpo-globo__flecha" d="M30 335 C 125 305, 190 255, 230 190 S 302 88, 356 56"/>
		<path class="tpo-globo__flecha tpo-globo__punta" d="M324 50 L358 54 L350 88"/>
		<circle class="tpo-globo__satelite" r="5"><animateMotion dur="9s" repeatCount="indefinite" path="M390 200 a190 70 0 1 1 -380 0 a190 70 0 1 1 380 0"/></circle>
	</svg>
</div>
