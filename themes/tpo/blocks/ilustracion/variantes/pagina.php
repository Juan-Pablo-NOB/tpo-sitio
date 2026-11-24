<?php
/**
 * Variante "pagina" (hero de Web estratégica): una página simple que se arma sola.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<svg class="tpo-boceto" viewBox="0 0 320 240" focusable="false">
	<rect class="tpo-boceto__marco" x="10" y="10" width="300" height="220" rx="12"/>
	<circle class="tpo-boceto__punto" cx="28" cy="27" r="3.5"/>
	<circle class="tpo-boceto__punto" cx="40" cy="27" r="3.5"/>
	<circle class="tpo-boceto__punto" cx="52" cy="27" r="3.5"/>
	<line class="tpo-boceto__linea" x1="10" y1="44" x2="310" y2="44"/>
	<rect class="tpo-boceto__barra tpo-boceto__barra--titulo" x="34" y="70" width="180" height="16" rx="3"/>
	<rect class="tpo-boceto__barra tpo-boceto__barra--titulo" x="34" y="94" width="140" height="16" rx="3"/>
	<rect class="tpo-boceto__barra" x="34" y="124" width="230" height="6" rx="3"/>
	<rect class="tpo-boceto__barra" x="34" y="138" width="200" height="6" rx="3"/>
	<rect class="tpo-boceto__barra" x="34" y="152" width="160" height="6" rx="3"/>
	<rect class="tpo-boceto__boton" x="34" y="176" width="96" height="26" rx="6"/>
	<path class="tpo-boceto__cursor" d="M150 160 l0 18 l5 -5 l4 8 l3 -1.5 l-4 -8 l7 0 z"/>
</svg>
