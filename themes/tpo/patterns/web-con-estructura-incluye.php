<?php
/**
 * Title: Web con estructura · Qué incluye
 * Slug: tpo/web-con-estructura-incluye
 * Categories: tpo-secciones
 * Description: Etiquetas grandes con lo que incluye el servicio, sobre fondo animado.
 *
 * @package TPO
 */

$tpo_etiquetas = array(
	__( 'Estructura planteada según lo que necesitás mostrar', 'tpo' ),
	__( 'Múltiples secciones organizadas con lógica', 'tpo' ),
	__( 'Jerarquía clara de la información', 'tpo' ),
	__( 'Enfocada en contacto', 'tpo' ),
	__( 'Optimización de rendimiento', 'tpo' ),
	__( 'Acompañamiento directo', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt tpo-fondo-anim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt tpo-fondo-anim">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Incluye', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Una base bien definida para desarrollar tu web con criterio', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:list {"className":"tpo-etiquetas tpo-revelar"} -->
	<ul class="wp-block-list tpo-etiquetas tpo-revelar">
		<?php foreach ( $tpo_etiquetas as $tpo_e ) : ?>
		<!-- wp:list-item --><li><?php echo esc_html( $tpo_e ); ?></li><!-- /wp:list-item -->
		<?php endforeach; ?>
	</ul>
	<!-- /wp:list -->
</section>
<!-- /wp:group -->
