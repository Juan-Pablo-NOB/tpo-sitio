<?php
/**
 * Title: Caso Urgencias de Baterías · Hero
 * Slug: tpo/caso-urgencias-hero
 * Categories: tpo-secciones
 * Description: Encabezado del caso de estudio de urgenciasdebaterias.com con H1, bajada e introducción.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-hero tpo-hero--pagina tpo-puntos","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-hero tpo-hero--pagina tpo-puntos">
	<!-- wp:group {"className":"tpo-hero__texto tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-hero__texto tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><a href="<?php echo esc_url( home_url( '/desarrollador-web-freelance/' ) ); ?>"><?php esc_html_e( 'Portfolio', 'tpo' ); ?></a> / <?php esc_html_e( 'Caso de estudio', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading"><?php esc_html_e( 'Caso de estudio: rediseño y SEO local de', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'urgenciasdebaterias.com', 'tpo' ); ?></mark></h1>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-hero__bajada">
			<!-- wp:paragraph {"className":"tpo-texto-fuerte"} -->
			<p class="tpo-texto-fuerte"><?php esc_html_e( 'Un servicio de baterías a domicilio en Rosario que pasó de una sola página en un constructor cerrado a un sitio WordPress propio, pensado para que lo encuentren en Google y lo llamen.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Urgencias de Baterías vende, lleva y coloca baterías de auto a domicilio en Rosario y alrededores, todos los días de 8 a 23 h. Hice el proyecto completo para un cliente real: el estudio de palabras clave, el diseño, el desarrollo del tema y del plugin, la carga del contenido y la migración del sitio y del dominio.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"tpo-botones"} -->
		<div class="wp-block-buttons tpo-botones">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://urgenciasdebaterias.com/" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ver el sitio publicado', 'tpo' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="https://github.com/Juan-Pablo-NOB/urgencias-de-baterias" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ver el código en GitHub', 'tpo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
