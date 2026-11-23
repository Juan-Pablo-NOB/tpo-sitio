<?php
/**
 * Title: Cierre · ¿Hablamos?
 * Slug: tpo/cierre
 * Categories: tpo-secciones, call-to-action
 * Description: Sección final en negro con llamado a escribir por WhatsApp. Va al final de cada página.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-cierre","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-cierre">
	<!-- wp:group {"className":"tpo-cierre__texto tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cierre__texto tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><?php esc_html_e( 'Contacto', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( '¿Hablamos sobre tu proyecto web?', 'tpo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Si necesitás una web clara, bien construida y pensada para cumplir un objetivo, escribime y lo vemos juntos.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Hablemos sobre tu proyecto', 'tpo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
