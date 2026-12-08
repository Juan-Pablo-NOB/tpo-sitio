<?php
/**
 * Title: Contactos · Hero
 * Slug: tpo/contacto-hero
 * Categories: tpo-secciones
 * Description: Título, bajada y la conversación animada.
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
			<p class="tpo-etiqueta"><?php esc_html_e( 'Contacto', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php esc_html_e( 'Contacto y', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'presupuesto de página web', 'tpo' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-hero__bajada">
				<!-- wp:paragraph -->
				<p><strong><?php esc_html_e( 'Contame tu proyecto y te preparo un presupuesto de página web sin compromiso.', 'tpo' ); ?></strong></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Si llegaste hasta acá, probablemente estés evaluando tu sitio web o pensando en crear uno nuevo.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:tpo/ilustracion {"variante":"chat"} /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
