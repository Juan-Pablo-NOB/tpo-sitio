<?php
/**
 * Title: Cabecera del blog
 * Slug: tpo/blog-cabecera
 * Inserter: no
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"header","className":"tpo-hero tpo-hero--interior","layout":{"type":"constrained","contentSize":"1320px"}} -->
<header class="wp-block-group tpo-hero tpo-hero--interior">
	<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
	<p class="tpo-etiqueta"><?php esc_html_e( 'Blog', 'tpo' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php esc_html_e( 'Blog de', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'desarrollo web', 'tpo' ); ?></mark></h1>
	<!-- /wp:heading -->
</header>
<!-- /wp:group -->
