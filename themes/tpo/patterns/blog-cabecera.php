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
	<h1 class="wp-block-heading"><?php esc_html_e( 'Blog de', 'tpo' ); ?> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'diseño web', 'tpo' ); ?></mark></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"className":"tpo-hero__bajada"} -->
	<p class="tpo-hero__bajada"><?php esc_html_e( 'En este blog de diseño web hay guías prácticas sobre páginas web, WordPress y presencia online, para profesionales y negocios que quieren entender qué necesita su web sin tecnicismos. Son consejos de diseño web pensados para conseguir clientes.', 'tpo' ); ?></p>
	<!-- /wp:paragraph -->
</header>
<!-- /wp:group -->
