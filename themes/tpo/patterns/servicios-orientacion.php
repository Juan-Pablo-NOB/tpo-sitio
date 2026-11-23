<?php
/**
 * Title: Servicios · Orientación
 * Slug: tpo/servicios-orientacion
 * Categories: tpo-secciones
 * Description: "Elegir bien desde el inicio": dos filas clicables que llevan a cada servicio.
 *
 * @package TPO
 */

$tpo_rutas = array(
	array( __( 'Si necesitás empezar a mostrar tu servicio de forma clara y generar consultas', 'tpo' ), __( 'Web estratégica', 'tpo' ), '/servicios/web-estrategica/' ),
	array( __( 'Si necesitás una presencia más desarrollada, con más contenido y mejor posicionamiento', 'tpo' ), __( 'Web con estructura', 'tpo' ), '/servicios/web-con-estructura/' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>02</strong> — <?php esc_html_e( 'Orientación', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Elegir bien desde el inicio hace toda la diferencia', 'tpo' ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Podés orientarte rápido:', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-rutas","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-rutas">
		<?php foreach ( $tpo_rutas as $tpo_r ) : ?>
		<!-- wp:group {"className":"tpo-ruta tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-ruta tpo-revelar">
			<!-- wp:paragraph -->
			<p><?php echo esc_html( $tpo_r[0] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-ruta__destino"} -->
			<p class="tpo-ruta__destino"><a href="<?php echo esc_url( home_url( $tpo_r[2] ) ); ?>">→ <?php echo esc_html( $tpo_r[1] ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
