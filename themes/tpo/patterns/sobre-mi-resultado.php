<?php
/**
 * Title: Sobre mí · Resultado
 * Slug: tpo/sobre-mi-resultado
 * Categories: tpo-secciones
 * Description: Cuatro tarjetas: qué te llevás al finalizar el proyecto.
 *
 * @package TPO
 */

$tpo_items = array(
	array( __( 'Un sitio que cumple una función', 'tpo' ), __( 'No una web “para estar”, sino un sitio pensado para representar tu proyecto y trabajar de forma activa.', 'tpo' ) ),
	array( __( 'Una base técnica confiable', 'tpo' ), __( 'Una web bien armada desde el inicio, estable y preparada para sostenerse en el tiempo.', 'tpo' ) ),
	array( __( 'Independencia', 'tpo' ), __( 'Un sitio que podés seguir usando, actualizando o ampliando sin depender de nadie.', 'tpo' ) ),
	array( __( 'Tranquilidad', 'tpo' ), __( 'Saber que tu web está bien construida, funciona correctamente y no se convierte en un problema.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Resultado', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Qué te llevás al finalizar el proyecto', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caracts tpo-caracts--4","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caracts tpo-caracts--4">
		<?php foreach ( $tpo_items as $tpo_i => $tpo_c ) : ?>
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
