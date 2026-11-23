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

			<!-- wp:heading {"level":1,"fontSize":"hero"} -->
			<h1 class="wp-block-heading has-hero-font-size"><?php esc_html_e( 'Sitios web', 'tpo' ); ?><br><?php esc_html_e( 'que trabajan', 'tpo' ); ?><br><?php esc_html_e( 'para', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'vos', 'tpo' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-hero__bajada">
				<!-- wp:paragraph -->
				<p><?php echo wp_kses_post( __( '<strong>El desarrollo de sitios web profesionales es mucho más que armar una página online:</strong> es tu presencia digital, te representa y puede generar oportunidades para tu negocio las 24 horas del día.', 'tpo' ) ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Desarrollo sitios web pensados en base a funcionalidad, claridad, rapidez y seguridad, con un objetivo concreto: que tu web funcione correctamente desde el primer día, genere confianza y acompañe el crecimiento de tu proyecto.', 'tpo' ); ?></p>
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
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/servicios/' ) ); ?>"><?php esc_html_e( 'Ver servicios disponibles', 'tpo' ); ?></a></div>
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
