<?php
/**
 * Title: Contactos · Primer paso
 * Slug: tpo/contacto-primer-paso
 * Categories: tpo-secciones
 * Description: Dos columnas: hablemos de tu proyecto.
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
			<p class="tpo-etiqueta"><strong>01</strong> — <?php esc_html_e( 'Primer paso', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Hablemos de tu proyecto', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'No hace falta tener todo definido.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Podemos revisar tu idea, el estado actual de tu web o lo que necesitás resolver.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La idea es entender el contexto y ver cuál es la mejor forma de avanzar.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
