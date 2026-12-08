<?php
/**
 * Title: Inicio · Proyectos
 * Slug: tpo/inicio-proyectos
 * Categories: tpo-secciones
 * Description: Título y lista de proyectos con filtro por sector (bloque del plugin TPO Core).
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>★</strong> — <?php esc_html_e( 'Proyectos', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Sitios web profesionales', 'tpo' ); ?><br><?php esc_html_e( 'que ya están trabajando', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:tpo/proyectos /-->

	<!-- wp:group {"className":"tpo-nota tpo-nota--chica","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-nota tpo-nota--chica">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Páginas web profesionales para estudios jurídicos, empresas de servicios y contratistas de Argentina y España.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
		<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( home_url( '/desarrollador-web-freelance/' ) ); ?>"><?php esc_html_e( 'Ver todos los sitios realizados', 'tpo' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
