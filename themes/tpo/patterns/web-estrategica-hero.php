<?php
/**
 * Title: Web estratégica · Hero
 * Slug: tpo/web-estrategica-hero
 * Categories: tpo-secciones
 * Description: Título, bajada, botón a WhatsApp y la ilustración de una página que se arma.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-hero tpo-hero--pagina tpo-puntos","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-hero tpo-hero--pagina tpo-puntos">
	<!-- wp:group {"className":"tpo-hero__grid","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-hero__grid">
		<!-- wp:group {"className":"tpo-hero__texto tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-hero__texto tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><a href="<?php echo esc_url( home_url( '/servicios-de-diseno-web/' ) ); ?>"><?php esc_html_e( 'Servicios', 'tpo' ); ?></a> / <?php esc_html_e( 'Web estratégica', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php esc_html_e( 'Web estratégica: la página web para emprendedores que', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'muestra lo importante', 'tpo' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-hero__bajada">
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'La web estratégica es una página web para emprendedores y proyectos que recién arrancan: muestra los servicios que brindás de forma clara y ordenada, genera confianza y facilita el contacto.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:buttons {"className":"tpo-botones"} -->
			<div class="wp-block-buttons tpo-botones">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Hablemos de tu proyecto', 'tpo' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->

		<!-- wp:tpo/ilustracion {"variante":"pagina"} /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
