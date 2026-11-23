<?php
/**
 * Title: Inicio · Servicios
 * Slug: tpo/inicio-servicios
 * Categories: tpo-secciones
 * Description: Los dos servicios lado a lado, con enlace a cada página y nota para consultar.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-cabecera tpo-cabecera--split tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-cabecera--split tpo-revelar">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>03</strong> — <?php esc_html_e( 'Servicios', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Una web adaptada a tu momento', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-cabecera__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-cabecera__intro">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No todos necesitan lo mismo.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Por eso, te ofrezco dos formas de trabajar tu web según el nivel de desarrollo que necesitás.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-planes","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-planes">
		<!-- wp:group {"className":"tpo-plan tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-plan tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num"} -->
			<p class="tpo-num">(01)</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'Web estratégica', 'tpo' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-plan__sub"} -->
			<p class="tpo-plan__sub"><?php esc_html_e( 'Una base web clara y funcional para empezar bien.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Ideal si necesitás ordenar la información importante y facilitar el contacto.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
			<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( home_url( '/servicios/web-estrategica/' ) ); ?>"><?php esc_html_e( 'Ver detalles del servicio', 'tpo' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-plan tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-plan tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num"} -->
			<p class="tpo-num">(02)</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'Web con estructura', 'tpo' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-plan__sub"} -->
			<p class="tpo-plan__sub"><?php esc_html_e( 'Sitios pensados para transmitir orden, confianza y profesionalismo, con una estructura clara que facilite el contacto con nuevos clientes.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
			<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( home_url( '/servicios/web-con-estructura/' ) ); ?>"><?php esc_html_e( 'Ver detalles del servicio', 'tpo' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-nota tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-nota tpo-revelar">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Si no sabés cuál elegir, te ayudo a definirlo en un mensaje.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
		<p class="tpo-tlink tpo-tlink--flecha"><a href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Escribime', 'tpo' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
