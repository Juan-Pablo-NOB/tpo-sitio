<?php
/**
 * Title: Sobre mí · Sitios realizados
 * Slug: tpo/sobre-mi-portfolio
 * Categories: tpo-secciones
 * Description: Carrusel de sitios realizados (bloque Proyectos, estilo carrusel).
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--carrusel","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--carrusel">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>05</strong> — <?php esc_html_e( 'Portfolio', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Sitios realizados como desarrollador web freelance', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:tpo/proyectos {"estilo":"carrusel","align":"full"} /-->
</section>
<!-- /wp:group -->
