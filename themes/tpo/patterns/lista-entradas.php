<?php
/**
 * Title: Lista de entradas
 * Slug: tpo/lista-entradas
 * Inserter: no
 *
 * Consulta principal (blog, categorías, etiquetas, búsqueda). En la página 1 la primera entrada se destaca.
 *
 * @package TPO
 */

?>
<!-- wp:query {"queryId":10,"query":{"inherit":true},"className":"tpo-query","layout":{"type":"default"}} -->
<div class="wp-block-query tpo-query">
	<!-- wp:post-template {"className":"tpo-lista"} -->
		<!-- wp:group {"className":"tpo-item","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-item">
			<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"tpo-item__img"} /-->

			<!-- wp:group {"className":"tpo-item__texto","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-item__texto">
				<!-- wp:group {"className":"tpo-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
				<div class="wp-block-group tpo-meta">
					<!-- wp:post-terms {"term":"category","className":"tpo-meta__cat"} /-->
					<!-- wp:post-date /-->
				</div>
				<!-- /wp:group -->

				<!-- wp:post-title {"level":2,"isLink":true,"className":"tpo-item__titulo"} /-->

				<!-- wp:post-excerpt {"excerptLength":28,"className":"tpo-item__resumen"} /-->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->

	<!-- wp:query-pagination {"paginationArrow":"arrow","className":"tpo-paginador","layout":{"type":"flex","flexWrap":"wrap"}} -->
		<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Anterior', 'tpo' ); ?>"} /-->
		<!-- wp:query-pagination-numbers /-->
		<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Siguiente', 'tpo' ); ?>"} /-->
	<!-- /wp:query-pagination -->

	<!-- wp:query-no-results -->
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'No encontré entradas para mostrar.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->
	<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
