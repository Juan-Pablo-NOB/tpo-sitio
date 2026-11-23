<?php
/**
 * Title: Categorías del blog
 * Slug: tpo/blog-categorias
 * Inserter: no
 *
 * Botones de categoría: "Todas" lleva al blog y el resto a cada archivo de categoría.
 *
 * @package TPO
 */

$tpo_blog = get_option( 'page_for_posts' ) ? get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' );
?>
<!-- wp:group {"className":"tpo-chips","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group tpo-chips">
	<!-- wp:paragraph {"className":"tpo-chips__todas"} -->
	<p class="tpo-chips__todas"><a href="<?php echo esc_url( $tpo_blog ); ?>"><?php esc_html_e( 'Todas', 'tpo' ); ?></a></p>
	<!-- /wp:paragraph -->

	<!-- wp:categories {"showPostCounts":true,"className":"tpo-chips__lista"} /-->
</div>
<!-- /wp:group -->
