<?php
/**
 * Title: Llamado a la acción de entrada
 * Slug: tpo/cta-entrada
 * Categories: call-to-action
 *
 * Cierre de cada entrada: invitación a escribir por WhatsApp y enlaces
 * a servicios y presupuesto (enlazado interno desde todas las entradas).
 *
 * @package TPO
 */

?>
<!-- wp:group {"className":"tpo-cta-entrada","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group tpo-cta-entrada">
	<!-- wp:group {"className":"tpo-cta-entrada__texto","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cta-entrada__texto">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><?php esc_html_e( '¿Te sirvió?', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"fontSize":"x-large"} -->
		<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( '¿Hablamos sobre tu proyecto web?', 'tpo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Si necesitás una web que se entienda de un vistazo, bien construida y pensada para cumplir un objetivo, escribime y lo vemos juntos.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"tpo-cta-entrada__enlaces"} -->
		<p class="tpo-cta-entrada__enlaces">
		<?php
		printf(
			/* translators: 1: URL de servicios, 2: URL de presupuesto. */
			wp_kses_post( __( 'Podés ver mis <a href="%1$s">servicios de diseño web</a> o <a href="%2$s">pedir un presupuesto de página web</a> sin compromiso.', 'tpo' ) ),
			esc_url( home_url( '/servicios-de-diseno-web/' ) ),
			esc_url( home_url( '/presupuesto-de-pagina-web/' ) )
		);
		?>
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Hablemos sobre tu proyecto', 'tpo' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
