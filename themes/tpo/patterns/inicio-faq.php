<?php
/**
 * Title: Inicio · Preguntas frecuentes
 * Slug: tpo/inicio-faq
 * Categories: tpo-secciones
 * Description: Título a la izquierda y preguntas desplegables (bloque Detalles) a la derecha.
 *
 * @package TPO
 */

$tpo_preguntas = array(
	array( __( '¿Qué necesito para empezar el proyecto?', 'tpo' ), __( 'Una vez confirmado el proyecto, te envío por correo la información necesaria para comenzar: contenidos, imágenes y datos básicos del sitio. El desarrollo empieza cuando recibo ese material y el pago inicial.', 'tpo' ) ),
	array( __( '¿Cuánto tiempo tarda el desarrollo?', 'tpo' ), __( 'Depende del tipo de proyecto y de que el material esté disponible a tiempo, pero una web profesional suele estar lista entre 4 y 6 semanas.', 'tpo' ) ),
	array( __( '¿Incluye posicionamiento en Google?', 'tpo' ), __( 'La web se entrega con una estructura técnica preparada para SEO. El posicionamiento luego depende del contenido y de la estrategia digital.', 'tpo' ) ),
	array( __( '¿Voy a poder editar mi sitio?', 'tpo' ), __( 'Sí. Trabajo con WordPress para que puedas gestionar tu contenido. Al finalizar el proyecto recibís un manual de uso para editar tu sitio fácilmente cuando lo necesites.', 'tpo' ) ),
	array( __( '¿Ofrecés mantenimiento?', 'tpo' ), __( 'Sí. Podés contratar mantenimiento para asegurar rendimiento, seguridad y actualizaciones del sitio.', 'tpo' ) ),
);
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
