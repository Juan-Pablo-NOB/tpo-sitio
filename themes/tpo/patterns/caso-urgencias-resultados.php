<?php
/**
 * Title: Caso Urgencias de Baterías · Resultados
 * Slug: tpo/caso-urgencias-resultados
 * Categories: tpo-secciones
 * Description: Resultados medidos: PageSpeed, páginas creadas y fecha de publicación.
 *
 * @package TPO
 */

$tpo_cifras = array(
	array( '68 → 100', __( 'Rendimiento en el celular, de la primera medición del sitio nuevo a la publicación (PageSpeed Insights, página de inicio)', 'tpo' ) ),
	array( '100', __( 'En las cuatro categorías de PageSpeed Insights, en celular y en computadora', 'tpo' ) ),
	array( '1 → 12', __( 'Páginas pensadas para una búsqueda: de una sola página a doce, entre servicios, localidades y la marca Moura', 'tpo' ) ),
	array( '18/12/2026', __( 'Publicación del sitio nuevo', 'tpo' ) ),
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
			<p><?php esc_html_e( 'La primera medición del sitio nuevo, todavía en la dirección temporal, dio 68 en rendimiento en el celular. Medí cada sospechoso por separado: un efecto de desenfoque en la cabecera bloqueaba el navegador casi medio segundo, la portada esperaba al JavaScript para mostrarse y las fotos pesaban de más. Con esos tres arreglos, el CSS dentro de la página y las fuentes recortadas, la página de inicio llega a 100 en las cuatro categorías.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La seguridad también se midió: el sitio obtiene una A en securityheaders.com gracias a las cabeceras configuradas en el servidor.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'El posicionamiento en Google se mide en meses. Los datos de Search Console del sitio nuevo los voy a ir sumando acá a medida que lleguen.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
