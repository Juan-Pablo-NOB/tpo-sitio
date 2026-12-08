<?php
/**
 * Title: Inicio · Proceso
 * Slug: tpo/inicio-proceso
 * Categories: tpo-secciones
 * Description: Título fijo a la izquierda y cinco pasos que se iluminan al bajar.
 *
 * @package TPO
 */

$tpo_pasos = array(
	__( 'Analizo tu proyecto y el objetivo del sitio', 'tpo' ),
	__( 'Defino una estructura clara y funcional para el sitio', 'tpo' ),
	__( 'Optimizo velocidad y seguridad para un funcionamiento estable', 'tpo' ),
	__( 'Implemento y configuro el sitio', 'tpo' ),
	__( 'Entrego la web funcionando y explicada para que puedas gestionarla', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-proceso","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-proceso">
		<!-- wp:group {"className":"tpo-proceso__fijo tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-proceso__fijo tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>06</strong> — <?php esc_html_e( 'Proceso', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Un proceso claro, sin complicaciones', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Para que no tengas que preocuparte por nada técnico, el diseño de páginas web está pensado para que el proceso sea sencillo y acompañado en cada paso.', 'tpo' ); ?></p>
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

				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $tpo_paso ); ?></h3>
				<!-- /wp:heading -->
			</div>
			<!-- /wp:group -->
			<?php endforeach; ?>

			<!-- wp:paragraph {"className":"tpo-pasos__cierre tpo-revelar"} -->
			<p class="tpo-pasos__cierre tpo-revelar"><?php esc_html_e( 'La prioridad es que tu web funcione bien, represente correctamente tu proyecto y sea una herramienta útil para tu negocio.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
