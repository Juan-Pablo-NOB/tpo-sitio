<?php
/**
 * Variante "orbitas" (hero de Servicios): dos órbitas, una por tipo de web.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<svg class="tpo-orbitas" viewBox="0 0 300 300" focusable="false">
	<circle class="tpo-orbitas__trazo" cx="150" cy="150" r="60"/>
	<circle class="tpo-orbitas__trazo tpo-orbitas__trazo--punteado" cx="150" cy="150" r="112"/>
	<circle class="tpo-orbitas__centro" cx="150" cy="150" r="22"/>
	<text class="tpo-orbitas__texto" x="150" y="154" text-anchor="middle">web</text>
	<g class="tpo-orbitas__giro tpo-orbitas__giro--1"><circle class="tpo-orbitas__estrategica" cx="210" cy="150" r="9"/></g>
	<g class="tpo-orbitas__giro tpo-orbitas__giro--2"><circle class="tpo-orbitas__estructura" cx="38" cy="150" r="9"/></g>
</svg>
<div class="tpo-orbitas__leyenda">
	<span><i class="tpo-orbitas__punto tpo-orbitas__punto--estrategica"></i><?php esc_html_e( 'Web estratégica', 'tpo' ); ?></span>
	<span><i class="tpo-orbitas__punto tpo-orbitas__punto--estructura"></i><?php esc_html_e( 'Web con estructura', 'tpo' ); ?></span>
</div>
