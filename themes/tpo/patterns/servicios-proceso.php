<?php
/**
 * Title: Servicios · Proceso
 * Slug: tpo/servicios-proceso
 * Categories: tpo-secciones
 * Description: "El proceso es simple": título fijo y cuatro pasos con descripción.
 *
 * @package TPO
 */

$tpo_pasos = array(
	array( __( 'Entiendo tu negocio', 'tpo' ), __( 'Qué ofrecés y qué necesitás conseguir', 'tpo' ) ),
	array( __( 'Definimos la estructura', 'tpo' ), __( 'Qué páginas necesitás y cómo organizar la información', 'tpo' ) ),
	array( __( 'Diseño estructural y desarrollo', 'tpo' ), __( 'Web prolija, funcional y optimizada', 'tpo' ) ),
	array( __( 'Entrega y acompañamiento', 'tpo' ), __( 'Todo listo para usar, con explicación incluida', 'tpo' ) ),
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
			<h2 class="wp-block-heading"><?php esc_html_e( 'El proceso es simple', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-nota-enlace"} -->
			<p class="tpo-nota-enlace"><?php /* translators: %s: dirección del enlace. */ printf( wp_kses_post( __( 'Si querés saber plazos reales, te cuento <a href="%s">cuánto tarda hacer una página web</a>.', 'tpo' ) ), esc_url( home_url( '/cuanto-tarda-hacer-una-pagina-web/' ) ) ); ?></p>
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
