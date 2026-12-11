<?php
/**
 * Title: Inicio · Hero
 * Slug: tpo/inicio-hero
 * Categories: tpo-secciones
 * Description: Portada con título grande, bajada, dos botones y el globo animado.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-hero tpo-hero--inicio tpo-puntos","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-hero tpo-hero--inicio tpo-puntos">
	<!-- wp:group {"className":"tpo-hero__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-hero__grid">
		<!-- wp:group {"className":"tpo-hero__texto tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-hero__texto tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-status"} -->
			<p class="tpo-status"><?php esc_html_e( 'Presencia digital que trabaja las 24 horas del día', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php esc_html_e( 'Páginas web profesionales', 'tpo' ); ?><br><?php esc_html_e( 'que trabajan para', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'vos', 'tpo' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-hero__bajada">
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Hago páginas web profesionales para negocios y profesionales que quieren una web que los represente bien y les traiga consultas, también cuando están durmiendo.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Me encargo del diseño de la estructura de tu página web y del desarrollo completo: tu web es tu presencia digital, lo primero que ve un cliente antes de escribirte.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><strong><?php esc_html_e( 'Una web bien construida no solo se ve profesional: trabaja para tu negocio.', 'tpo' ); ?></strong></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons {"className":"tpo-botones"} -->
			<div class="wp-block-buttons tpo-botones">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Hablemos sobre tu proyecto', 'tpo' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/servicios-de-diseno-web/' ) ); ?>"><?php esc_html_e( 'Ver servicios disponibles', 'tpo' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:tpo/globo /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
