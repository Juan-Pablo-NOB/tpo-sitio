<?php
/**
 * Title: Web estratégica · Situaciones comunes
 * Slug: tpo/web-estrategica-situaciones
 * Categories: tpo-secciones
 * Description: Cuatro situaciones numeradas al iniciar un proyecto y una nota final.
 *
 * @package TPO
 */

$tpo_caracts = array(
	array( __( 'Todavía no tenés tu primera web profesional', 'tpo' ), __( 'Muchos proyectos comienzan sin una web que los represente, perdiendo oportunidades desde el inicio.', 'tpo' ) ),
	array( __( 'Web que no representa tu proyecto', 'tpo' ), __( 'A veces la web existe, pero no transmite confianza ni refleja lo que hacés.', 'tpo' ) ),
	array( __( 'No saber por dónde empezar', 'tpo' ), __( 'Lo técnico puede generar confusión y frenar decisiones importantes.', 'tpo' ) ),
	/* translators: %s: dirección del enlace. */
	array( __( 'Web que no aporta al proyecto', 'tpo' ), sprintf( __( '<a href="%s">Un sitio mal planteado</a> no acompaña el crecimiento del proyecto.', 'tpo' ), esc_url( home_url( '/mejorar-tu-pagina-web/' ) ) ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>02</strong> — <?php esc_html_e( 'Situaciones', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Situaciones comunes al iniciar un proyecto', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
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
			<p><?php echo wp_kses_post( $tpo_c[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-nota tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-nota tpo-revelar">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Este servicio está pensado justamente para resolver estas situaciones y ayudarte a empezar con una base web sólida y bien armada.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
