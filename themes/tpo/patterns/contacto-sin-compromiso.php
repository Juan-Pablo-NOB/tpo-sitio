<?php
/**
 * Title: Contactos · Sin compromiso
 * Slug: tpo/contacto-sin-compromiso
 * Categories: tpo-secciones
 * Description: Dos columnas: un primer contacto simple.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Sin compromiso', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Un presupuesto a medida y sin compromiso', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Pedir un presupuesto de diseño web no implica ningún compromiso.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La idea es conversar, entender el proyecto y ver si soy la persona indicada para ayudarte.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No hace falta que tengas el proyecto definido al 100%: podemos partir de una idea general e ir ordenando los detalles juntos a medida que avanzamos.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php /* translators: %s: dirección del enlace. */ printf( wp_kses_post( __( 'Cada presupuesto de página web es a medida: depende de <a href="%s">cuántas secciones necesitás</a>, del contenido que ya tenés y de funciones extra, como reservas o formularios. Por eso primero escucho el proyecto y después te paso el número.', 'tpo' ) ), esc_url( home_url( '/servicios-de-diseno-web/' ) ) ); ?></p>
			<!-- /wp:paragraph -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
