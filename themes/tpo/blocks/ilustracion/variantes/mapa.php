<?php
/**
 * Variante "mapa" (hero de Web con estructura): mapa del sitio que se dibuja.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<svg class="tpo-mapa" viewBox="0 0 320 240" focusable="false">
	<path class="tpo-mapa__linea" d="M160 52 V80 M160 80 H60 V108 M160 80 V108 M160 80 H260 V108"/>
	<path class="tpo-mapa__linea tpo-mapa__linea--2" d="M60 132 V150 M60 150 H30 V168 M60 150 H90 V168 M160 132 V168 M260 132 V150 M260 150 H230 V168 M260 150 H290 V168"/>
	<rect class="tpo-mapa__nodo tpo-mapa__nodo--raiz" x="120" y="24" width="80" height="28" rx="6"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:.5s" x="25" y="108" width="70" height="24" rx="6"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:.6s" x="125" y="108" width="70" height="24" rx="6"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:.7s" x="225" y="108" width="70" height="24" rx="6"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:1s" x="10" y="168" width="40" height="20" rx="5"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:1.05s" x="70" y="168" width="40" height="20" rx="5"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:1.1s" x="140" y="168" width="40" height="20" rx="5"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:1.15s" x="210" y="168" width="40" height="20" rx="5"/>
	<rect class="tpo-mapa__nodo" style="animation-delay:1.2s" x="270" y="168" width="40" height="20" rx="5"/>
	<text class="tpo-mapa__texto" x="160" y="42" text-anchor="middle"><?php esc_html_e( 'inicio', 'tpo' ); ?></text>
	<text class="tpo-mapa__texto" x="60" y="124" text-anchor="middle"><?php esc_html_e( 'servicios', 'tpo' ); ?></text>
	<text class="tpo-mapa__texto" x="160" y="124" text-anchor="middle"><?php esc_html_e( 'nosotros', 'tpo' ); ?></text>
	<text class="tpo-mapa__texto" x="260" y="124" text-anchor="middle"><?php esc_html_e( 'contacto', 'tpo' ); ?></text>
	<circle class="tpo-mapa__pulso" r="3.5"><animateMotion dur="5s" repeatCount="indefinite" path="M160 52 V80 H60 V108 M60 132 V150 H90 V168"/></circle>
</svg>
