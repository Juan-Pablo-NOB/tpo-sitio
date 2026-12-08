<?php
/**
 * Title: Inicio · Para vos
 * Slug: tpo/inicio-para-vos
 * Categories: tpo-secciones
 * Description: Para quién es el servicio, en tres ítems numerados, y llamado a conversar sin compromiso.
 *
 * @package TPO
 */

$tpo_caracts = array(
	array( __( 'Profesionales independientes', 'tpo' ), __( 'Abogados, consultores y especialistas que necesitan que su web transmita confianza y les traiga consultas.', 'tpo' ) ),
	array( __( 'Pymes y negocios con varios servicios', 'tpo' ), __( 'Empresas de reformas, gastronomía o servicios que necesitan páginas web profesionales para mostrar sus trabajos y ordenar mucha información.', 'tpo' ) ),
	array( __( 'En España, Argentina y México', 'tpo' ), __( 'Trabajo a distancia con clientes de los tres países, por WhatsApp, correo o llamada.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>05</strong> — <?php esc_html_e( 'Para vos', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Para quién es este servicio', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caracts tpo-caracts--3","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caracts tpo-caracts--3">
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
			<p><?php echo esc_html( $tpo_c[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-nota tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-nota tpo-revelar">
		<!-- wp:paragraph -->
		<p><strong><?php esc_html_e( '¿Tenés dudas?', 'tpo' ); ?></strong> <?php esc_html_e( 'Hablemos sin compromiso.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Hablemos sin compromiso', 'tpo' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
