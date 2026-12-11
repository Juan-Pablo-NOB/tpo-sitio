<?php
/**
 * Title: Inicio · Preguntas frecuentes
 * Slug: tpo/inicio-faq
 * Categories: tpo-secciones
 * Description: Título a la izquierda y preguntas desplegables (bloque Detalles) a la derecha.
 *
 * @package TPO
 */

$tpo_preguntas = tpo_preguntas( 'inicio' );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-faq","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-faq">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>09</strong> — <?php esc_html_e( 'Preguntas', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Preguntas frecuentes', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-faq__lista tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-faq__lista tpo-revelar">
			<?php foreach ( $tpo_preguntas as $tpo_p ) : ?>
			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php echo esc_html( $tpo_p[0] ); ?></summary>
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $tpo_p[1] ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<?php endforeach; ?>

			<!-- wp:paragraph {"className":"tpo-faq__cierre"} -->
			<p class="tpo-faq__cierre"><?php esc_html_e( 'Si todavía tenés dudas sobre tu proyecto o querés ver cuál servicio se adapta mejor, podemos conversarlo.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
