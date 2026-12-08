<?php
/**
 * Title: Caso de estudio · Punto de partida
 * Slug: tpo/caso-partida
 * Categories: tpo-secciones
 * Description: El sitio anterior en Blocksy + Spectra y sus problemas.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>01</strong> — <?php esc_html_e( 'Punto de partida', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'El punto de partida', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'El sitio anterior estaba hecho con Blocksy y Spectra, un tema comercial y un constructor de bloques. Funcionaba, pero para que funcionara bien hubo que corregirlo desde afuera: quitar contenedores duplicados en la primera pantalla, desactivar bloques del constructor que no se usaban y aun así se cargaban, bajar de 47 a 4 las variantes de fuentes que se descargaban y arreglar errores de accesibilidad con fragmentos de código agregados aparte.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Cada mejora era un parche sobre algo que no controlaba. El diseño y los datos vivían mezclados dentro del constructor, así que cambiar de tema habría significado rehacer el contenido.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
