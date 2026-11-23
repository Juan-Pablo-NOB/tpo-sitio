<?php
/**
 * Title: Página no encontrada
 * Slug: tpo/404
 * Inserter: no
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"header","className":"tpo-hero tpo-hero--interior","layout":{"type":"constrained","contentSize":"1320px"}} -->
<header class="wp-block-group tpo-hero tpo-hero--interior">
	<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
	<p class="tpo-etiqueta"><?php esc_html_e( 'Error 404', 'tpo' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php esc_html_e( 'Esta página no existe', 'tpo' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p><?php esc_html_e( 'Puede que la dirección haya cambiado. Probá buscar lo que necesitás o volvé al inicio.', 'tpo' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:search {"label":"<?php echo esc_attr__( 'Buscar en el sitio', 'tpo' ); ?>","showLabel":false,"buttonText":"<?php echo esc_attr__( 'Buscar', 'tpo' ); ?>","className":"tpo-buscador"} /-->

	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Volver al inicio', 'tpo' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</header>
<!-- /wp:group -->
