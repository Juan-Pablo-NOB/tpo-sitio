<?php
/**
 * Title: Web con estructura · Organización
 * Slug: tpo/web-con-estructura-organizacion
 * Categories: tpo-secciones
 * Description: Cuatro características numeradas de una web bien organizada.
 *
 * @package TPO
 */

$tpo_caracts = array(
	array( __( 'Estructura lógica', 'tpo' ), __( 'Ordenar el contenido con criterio', 'tpo' ) ),
	array( __( 'Claridad en cada sección', 'tpo' ), __( 'Que cada parte se entienda sin esfuerzo', 'tpo' ) ),
	array( __( 'Recorrido definido', 'tpo' ), __( 'Guiar al usuario de forma natural', 'tpo' ) ),
	array( __( 'Acción concreta', 'tpo' ), __( 'Facilitar que entienda qué hacer', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>03</strong> — <?php esc_html_e( 'Organización', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Una página web para empresas con la información en su lugar facilita decidir', 'tpo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Este tipo de web está pensada para tener:', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caracts tpo-caracts--4","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caracts tpo-caracts--4">
		<?php foreach ( $tpo_caracts as $tpo_i => $tpo_c ) : ?>
		<!-- wp:group {"className":"tpo-caract tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-caract tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento"><?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $tpo_c[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $tpo_c[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
