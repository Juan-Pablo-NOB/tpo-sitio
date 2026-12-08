<?php
/**
 * Title: Caso de estudio · Resultados
 * Slug: tpo/caso-resultados
 * Categories: tpo-secciones
 * Description: Resultados medidos del rediseño: PageSpeed antes y después y fecha de publicación.
 *
 * @package TPO
 */

$tpo_cifras = array(
	array( '94 → 100', __( 'Rendimiento en el celular (PageSpeed Insights, página de inicio)', 'tpo' ) ),
	array( '100', __( 'Accesibilidad, prácticas recomendadas y SEO, en celular y en computadora', 'tpo' ) ),
	array( '25/11/2026', __( 'Publicación del sitio nuevo', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Resultados', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Resultados', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:group {"className":"tpo-caso-cifras","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-caso-cifras">
				<?php foreach ( $tpo_cifras as $tpo_c ) : ?>
				<!-- wp:group {"className":"tpo-caso-cifra","layout":{"type":"default"}} -->
				<div class="wp-block-group tpo-caso-cifra">
					<!-- wp:paragraph {"className":"tpo-caso-cifra__valor"} -->
					<p class="tpo-caso-cifra__valor"><?php echo esc_html( $tpo_c[0] ); ?></p>
					<!-- /wp:paragraph -->

					<!-- wp:paragraph {"className":"tpo-caso-cifra__texto"} -->
					<p class="tpo-caso-cifra__texto"><?php echo esc_html( $tpo_c[1] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
				<?php endforeach; ?>
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'El sitio anterior había llegado a 94 en rendimiento en el celular después de una optimización completa, a fuerza de parches sobre el constructor. Con código propio, la página de inicio llega a 100 en las cuatro categorías de PageSpeed Insights, en celular y en computadora.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'El posicionamiento en Google se mide en meses. Esa parte del resultado la voy a ir sumando acá a medida que llegue.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
