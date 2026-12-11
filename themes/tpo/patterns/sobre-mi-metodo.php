<?php
/**
 * Title: Sobre mí · Método
 * Slug: tpo/sobre-mi-metodo
 * Categories: tpo-secciones
 * Description: Cuatro tarjetas sobre fondo animado: mi forma de trabajar.
 *
 * @package TPO
 */

$tpo_items = array(
	array( __( 'Orden desde el inicio', 'tpo' ), __( 'Cada proyecto tiene un proceso ordenado, con pasos definidos y objetivos concretos.', 'tpo' ) ),
	array( __( 'Base técnica sólida', 'tpo' ), __( 'Como desarrollador web freelance, trabajo sobre la estructura, el rendimiento y la seguridad del sitio para que funcione correctamente.', 'tpo' ) ),
	array( __( 'Transparencia en todo el proceso', 'tpo' ), __( 'Explico lo necesario de forma simple, sin tecnicismos ni confusiones.', 'tpo' ) ),
	array( __( 'Acompañamiento real', 'tpo' ), __( 'Durante el desarrollo sabés qué se está haciendo y en qué etapa estamos.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt tpo-fondo-anim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt tpo-fondo-anim">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>02</strong> — <?php esc_html_e( 'Método', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Mi forma de trabajar', 'tpo' ); ?></h2>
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
