<?php
/**
 * Title: Web con estructura · Proceso
 * Slug: tpo/web-con-estructura-proceso
 * Categories: tpo-secciones
 * Description: Título fijo y cuatro pasos con descripción detallada, sobre fondo alternativo.
 *
 * @package TPO
 */

$tpo_pasos = array(
	array( __( 'Diagnóstico', 'tpo' ), __( 'Antes de tocar una sola línea de código, conversamos sobre tu negocio: qué información necesitás mostrar, cómo está organizada hoy y qué objetivo tiene que cumplir tu web con estructura. Con esa información armo una propuesta concreta de secciones, jerarquía de contenido y prioridades, para que cada parte del sitio tenga un propósito definido. Si querés arrancar con esta etapa, agendamos una charla inicial.', 'tpo' ) ),
	array( __( 'Diseño', 'tpo' ), __( 'Traduzco esa estructura en un diseño pensado para la navegación: cada sección se entiende de un vistazo y guía al visitante hacia el contacto. Cuido la jerarquía de los textos, los espacios en blanco y la coherencia con tu logo y tus colores, sin sumar elementos que no aporten. El resultado es un sitio ordenado, coherente y fácil de recorrer.', 'tpo' ) ),
	/* translators: %s: dirección del enlace. */
	array( __( 'Desarrollo', 'tpo' ), sprintf( __( 'Construyo el sitio con código personalizado sobre WordPress, priorizando <a href="%s">velocidad de carga</a>, seguridad y buenas prácticas técnicas desde la base. Cada sección queda maquetada para que la navegación funcione igual de bien en computadora, tablet y celular. También configuro lo básico de SEO técnico para que Google pueda leer e indexar correctamente cada página.', 'tpo' ), esc_url( home_url( '/velocidad-web-pierde-clientes/' ) ) ) ),
	array( __( 'Publicación y soporte', 'tpo' ), __( 'Publico el sitio en un hosting confiable —trabajo con Hostinger— y reviso que todo funcione correctamente antes de la entrega: enlaces, formularios y velocidad de carga. Después del lanzamiento te acompaño para resolver dudas, hacer ajustes y asegurarnos de que la web siga funcionando como corresponde con el tiempo.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-proceso","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-proceso">
		<!-- wp:group {"className":"tpo-proceso__fijo tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-proceso__fijo tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>07</strong> — <?php esc_html_e( 'Proceso', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( '¿Cómo es el proceso para tener tu web con estructura?', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pasos","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pasos">
			<?php foreach ( $tpo_pasos as $tpo_i => $tpo_paso ) : ?>
			<!-- wp:group {"className":"tpo-paso","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-paso">
				<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
				<p class="tpo-num tpo-num--acento"><?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:group {"layout":{"type":"default"}} -->
				<div class="wp-block-group">
					<!-- wp:heading {"level":3} -->
					<h3 class="wp-block-heading"><?php echo esc_html( $tpo_paso[0] ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p><?php echo wp_kses_post( $tpo_paso[1] ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
