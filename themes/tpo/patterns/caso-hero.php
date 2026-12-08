<?php
/**
 * Title: Caso de estudio · Hero
 * Slug: tpo/caso-hero
 * Categories: tpo-secciones
 * Description: Encabezado del caso de estudio con H1, bajada e introducción.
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
		<h1 class="wp-block-heading"><?php esc_html_e( 'Caso de estudio WordPress: el rediseño de', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'tuprofesiononline.com', 'tpo' ); ?></mark></h1>
		<!-- /wp:heading -->

		<!-- wp:group {"className":"tpo-hero__bajada","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-hero__bajada">
			<!-- wp:paragraph {"className":"tpo-texto-fuerte"} -->
			<p class="tpo-texto-fuerte"><?php esc_html_e( 'Tema de bloques y plugin propios, sin constructores: qué decidí, cómo lo construí y qué resultados dio.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Este es el único proyecto que hice de punta a punta, del primer boceto a la publicación, sin un brief ajeno de por medio. Por eso es el mejor caso de estudio WordPress que puedo mostrar: cada decisión técnica es mía y el código está publicado para que cualquiera lo revise.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:buttons {"className":"tpo-botones"} -->
		<div class="wp-block-buttons tpo-botones">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://github.com/Juan-Pablo-NOB/tpo-sitio" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Ver el código en GitHub', 'tpo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
