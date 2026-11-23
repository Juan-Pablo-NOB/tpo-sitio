<?php
/**
 * Title: Servicios · Hero
 * Slug: tpo/servicios-hero
 * Categories: tpo-secciones
 * Description: Título de la página de servicios con bajada y la ilustración de dos órbitas.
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
			<p class="tpo-etiqueta"><?php esc_html_e( 'Servicios', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php esc_html_e( 'Servicios de desarrollo web según tu', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'tipo de proyecto', 'tpo' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-hero__bajada">
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Los servicios de desarrollo web que ofrezco no son todos iguales: cada proyecto necesita un tipo distinto de sitio, según el negocio y el objetivo que cumple.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Por eso trabajo con servicios pensados según el tipo de negocio y el objetivo que cumple el sitio en cada caso.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><strong><?php esc_html_e( 'La idea es simple: que tu web esté bien construida, funcione correctamente y acompañe el crecimiento de tu proyecto desde el inicio.', 'tpo' ); ?></strong></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:tpo/ilustracion {"variante":"orbitas"} /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
