<?php
/**
 * Title: Inicio · Servicios con IA
 * Slug: tpo/inicio-ia
 * Categories: tpo-secciones
 * Description: Dos columnas: título y texto con etiquetas de servicios adicionales.
 *
 * @package TPO
 */

$tpo_etiquetas = array( __( 'Redacción', 'tpo' ), __( 'Diseño visual', 'tpo' ), __( 'Identidad de marca', 'tpo' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>08</strong> — <?php esc_html_e( 'Extras', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Textos, diseño visual e identidad de marca para tu web', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Además del desarrollo técnico, también puedo sumar redacción, diseño visual o identidad de marca utilizando herramientas de inteligencia artificial cuando el proyecto lo requiere.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Esto permite ampliar el alcance del proyecto sin perder el foco en una base web sólida.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-etiquetas"} -->
			<ul class="wp-block-list tpo-etiquetas">
				<?php foreach ( $tpo_etiquetas as $tpo_e ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_e ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
