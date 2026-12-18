<?php
/**
 * Title: Servicios · Clientes (carrusel de logos)
 * Slug: tpo/servicios-clientes
 * Categories: tpo-secciones
 * Description: "Negocios reales que ya tienen su lugar online" con el carrusel de logos de los proyectos (plugin TPO Core).
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-cabecera--split tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-cabecera--split tpo-revelar">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Clientes', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Negocios reales que ya tienen su lugar online', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-cabecera__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-cabecera__intro">
			<!-- wp:paragraph -->
			<p>
			<?php
			echo wp_kses_post(
				sprintf(
					/* translators: 1: URL del caso de estudio de Urgencias de Baterías, 2: URL del caso de estudio de tuprofesiononline.com. */
					__( 'Desarrollé webs para estudios jurídicos, empresas de servicios, reformas y gastronomía de Argentina y España. Rubros distintos, objetivos distintos y en cada caso una web construida para que funcione de verdad. Y si querés ver proyectos completos, de punta a punta, mirá el <a href="%1$s">caso de estudio de Urgencias de Baterías</a> y el <a href="%2$s">de mi propia web</a>.', 'tpo' ),
					esc_url( home_url( '/caso-de-estudio-urgencias-de-baterias/' ) ),
					esc_url( home_url( '/caso-de-estudio-wordpress/' ) )
				)
			);
			?>
			</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:tpo/proyectos {"estilo":"logos","align":"full"} /-->
</section>
<!-- /wp:group -->
