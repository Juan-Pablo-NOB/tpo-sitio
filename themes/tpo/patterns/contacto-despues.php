<?php
/**
 * Title: Contactos · Después
 * Slug: tpo/contacto-despues
 * Categories: tpo-secciones
 * Description: Título fijo y tres pasos: qué pasa después de escribir.
 *
 * @package TPO
 */

$tpo_pasos = array(
	array( __( 'Primer contacto', 'tpo' ), __( 'Leo tu mensaje, analizo tu caso específico y me pongo en contacto con vos en el menor tiempo posible. En esta etapa no necesitás tener nada definido: alcanza con contarme la idea general de tu proyecto.', 'tpo' ) ),
	array( __( 'Charla inicial', 'tpo' ), __( 'Si el proyecto lo requiere, coordinamos una llamada para ordenar ideas y objetivos. Hablamos de plazos, del estado actual de tu web (si ya tenés una) y de qué resultado esperás lograr.', 'tpo' ) ),
	array( __( 'Definición del camino', 'tpo' ), __( 'Vemos qué tipo de servicio se adapta mejor a tu proyecto y cómo avanzar. Con esa información te armo una propuesta concreta con el presupuesto web, sin vueltas, para que sepas exactamente qué vas a recibir y cuánto cuesta.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-proceso","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-proceso">
		<!-- wp:group {"className":"tpo-proceso__fijo tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-proceso__fijo tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>03</strong> — <?php esc_html_e( 'Después', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Qué pasa después de escribir', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Así sabés qué esperar en cada etapa. Mientras tanto, podés revisar', 'tpo' ); ?> <a class="tpo-tlink" href="<?php echo esc_url( home_url( '/servicios-de-diseno-web/' ) ); ?>"><?php esc_html_e( 'mis servicios', 'tpo' ); ?></a>.</p>
			<!-- /wp:paragraph -->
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
					<p><?php echo esc_html( $tpo_paso[1] ); ?></p>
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
