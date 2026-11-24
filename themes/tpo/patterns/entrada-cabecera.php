<?php
/**
 * Title: Cabecera de entrada
 * Slug: tpo/entrada-cabecera
 * Inserter: no
 *
 * Volver al blog, categoría y fecha, título, bajada y autor. Se usa en la plantilla de entrada.
 *
 * @package TPO
 */

$tpo_blog = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
<!-- wp:group {"tagName":"header","className":"tpo-entrada__cabecera","layout":{"type":"constrained","contentSize":"900px"}} -->
<header class="wp-block-group tpo-entrada__cabecera">
	<!-- wp:paragraph {"className":"tpo-tlink tpo-volver"} -->
	<p class="tpo-tlink tpo-volver"><a href="<?php echo esc_url( $tpo_blog ); ?>"><?php esc_html_e( 'Volver al blog', 'tpo' ); ?></a></p>
	<!-- /wp:paragraph -->

	<!-- wp:group {"className":"tpo-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
	<div class="wp-block-group tpo-meta">
		<!-- wp:post-terms {"term":"category","className":"tpo-meta__cat"} /-->
		<!-- wp:post-date /-->

		<!-- wp:tpo/tiempo-lectura /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:post-title {"level":1,"className":"tpo-entrada__titulo"} /-->

	<!-- wp:post-excerpt {"className":"tpo-entrada__bajada"} /-->

	<!-- wp:pattern {"slug":"tpo/autor"} /-->
</header>
<!-- /wp:group -->
