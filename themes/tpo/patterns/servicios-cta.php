<?php
/**
 * Title: Servicios · Llamado intermedio
 * Slug: tpo/servicios-cta
 * Categories: tpo-secciones, call-to-action
 * Description: Pregunta grande y botón a WhatsApp, en una sola fila.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-llamado tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-llamado tpo-revelar">
		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( '¿Tenés un proyecto en mente o querés mejorar lo que ya tenés?', 'tpo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Escribime por WhatsApp', 'tpo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
