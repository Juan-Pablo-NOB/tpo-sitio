<?php
/**
 * Title: Web estratégica · Primer paso
 * Slug: tpo/web-estrategica-primer-paso
 * Categories: tpo-secciones
 * Description: Dos columnas: "Pensada para dar el primer paso con seguridad".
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
			<h2 class="wp-block-heading"><?php esc_html_e( 'Una página web para emprendedores que están dando el primer paso', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Cuando un proyecto está en sus primeras etapas, cada decisión cuenta. Y el sitio web no es la excepción.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Una web mal armada puede generar dudas.', 'tpo' ); ?><br><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color"><?php esc_html_e( 'Una web bien armada y confiable puede abrir oportunidades.', 'tpo' ); ?></mark></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Por eso este servicio está pensado para crear una base web funcional y preparada para crecer.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide","className":"tpo-placa tpo-revelar"} -->
	<figure class="wp-block-image alignwide size-full tpo-placa tpo-revelar"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pagina-web-para-emprendedores.webp' ) ); ?>" alt="<?php esc_attr_e( 'Página web para emprendedores: esquema de una sola página con mensaje, servicios, confianza y contacto', 'tpo' ); ?>" width="1600" height="1000" loading="lazy" decoding="async"/></figure>
	<!-- /wp:image -->
</section>
<!-- /wp:group -->
