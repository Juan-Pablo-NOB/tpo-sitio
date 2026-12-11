<?php
/**
 * Title: Inicio · La realidad digital
 * Slug: tpo/inicio-realidad
 * Categories: tpo-secciones
 * Description: Encabezado en dos columnas y lista numerada de seis problemas.
 *
 * @package TPO
 */

$tpo_dolores = array(
	array( __( 'No tenés una web o no refleja lo que hacés', 'tpo' ), __( 'No dejes pasar oportunidades.', 'tpo' ) ),
	array( __( 'No se entiende a quién ayudás ni cómo', 'tpo' ), __( 'Tu mensaje no es efectivo.', 'tpo' ) ),
	array( __( 'Terminás dependiendo del boca a boca', 'tpo' ), __( 'Tu alcance se ve limitado.', 'tpo' ) ),
	array( __( 'No transmite profesionalidad', 'tpo' ), __( 'No genera confianza en tu negocio.', 'tpo' ) ),
	array( __( 'No genera contactos ni oportunidades', 'tpo' ), __( 'Perdés potenciales clientes.', 'tpo' ) ),
	array( __( 'Y peor: mucho de esto no lo ves', 'tpo' ), __( 'No sos consciente de lo que perdés.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-cabecera tpo-cabecera--split tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-cabecera--split tpo-revelar">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>01</strong> — <?php esc_html_e( 'La realidad digital', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Cuando alguien busca en internet, ¿qué se encuentra?', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-cabecera__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-cabecera__intro">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Hoy en día, cuando alguien necesita un servicio, lo primero que hace es buscar en internet.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-destacado"} -->
			<p class="tpo-destacado"><?php esc_html_e( 'Y en ese momento, tu presencia online puede jugar a tu favor… o hacer que pierdas esa oportunidad.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-dolores","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dolores">
		<?php foreach ( $tpo_dolores as $tpo_i => $tpo_dolor ) : ?>
			<?php $tpo_clase = 5 === $tpo_i ? 'tpo-dolor tpo-dolor--peor tpo-revelar' : 'tpo-dolor tpo-revelar'; ?>
		<!-- wp:group {"className":"<?php echo esc_attr( $tpo_clase ); ?>","layout":{"type":"default"}} -->
		<div class="wp-block-group <?php echo esc_attr( $tpo_clase ); ?>">
			<!-- wp:paragraph {"className":"tpo-num"} -->
			<p class="tpo-num">(<?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?>)</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $tpo_dolor[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $tpo_dolor[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
