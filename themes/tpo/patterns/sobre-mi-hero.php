<?php
/**
 * Title: Sobre mí · Hero
 * Slug: tpo/sobre-mi-hero
 * Categories: tpo-secciones
 * Description: Presentación con la terminal que escribe el código de "tu web".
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
			<p class="tpo-etiqueta"><?php esc_html_e( 'Sobre mí', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php esc_html_e( 'Soy Juan Pablo,', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'desarrollador web freelance', 'tpo' ); ?></mark></h1>
			<!-- /wp:heading -->

			<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-hero__bajada">
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Como desarrollador web freelance, trabajo con un objetivo concreto:', 'tpo' ); ?> <strong><?php esc_html_e( 'crear sitios bien construidos desde la base, que funcionen correctamente y acompañen los objetivos de cada proyecto.', 'tpo' ); ?></strong></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'No se trata solo de hacer una web, sino de que tenga sentido, sea confiable y pueda crecer en el tiempo.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->
				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Soy desarrollador web en Almería (Roquetas de Mar) y trabajo en remoto con clientes de España y Latinoamérica.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:tpo/ilustracion {"variante":"terminal"} /-->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
