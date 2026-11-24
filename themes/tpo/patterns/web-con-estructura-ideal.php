<?php
/**
 * Title: Web con estructura · Ideal / no ideal
 * Slug: tpo/web-con-estructura-ideal
 * Categories: tpo-secciones
 * Description: Dos columnas: para quién es ideal el servicio y para quién no, con enlace a Web estratégica.
 *
 * @package TPO
 */

$tpo_si = array(
	__( 'Tenés varios servicios o líneas de trabajo', 'tpo' ),
	__( 'Necesitás una estructura más clara y organizada', 'tpo' ),
	__( 'Querés transmitir orden y confianza', 'tpo' ),
	__( 'Necesitás un sitio fácil de usar', 'tpo' ),
	__( 'Buscás una base preparada para crecer', 'tpo' ),
);
$tpo_no = array(
	__( 'Necesitás algo más simple y directo', 'tpo' ),
	__( 'Todavía no tenés claro qué comunicar', 'tpo' ),
	__( 'Buscás una solución mínima para empezar', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>05</strong> — <?php esc_html_e( 'Ideal', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"tpo-h2-medio"} -->
			<h2 class="wp-block-heading tpo-h2-medio"><?php esc_html_e( 'Este servicio es ideal para vos si:', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"tpo-flechas"} -->
			<ul class="wp-block-list tpo-flechas">
				<?php foreach ( $tpo_si as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>06</strong> — <?php esc_html_e( 'No ideal', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"tpo-h2-medio"} -->
			<h2 class="wp-block-heading tpo-h2-medio"><?php esc_html_e( 'No es la mejor opción si:', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"tpo-flechas tpo-flechas--no"} -->
			<ul class="wp-block-list tpo-flechas tpo-flechas--no">
				<?php foreach ( $tpo_no as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'En ese caso, una', 'tpo' ); ?> <a href="<?php echo esc_url( home_url( '/servicios/web-estrategica/' ) ); ?>"><?php esc_html_e( 'Web estratégica', 'tpo' ); ?></a> <?php esc_html_e( 'es más adecuada.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
