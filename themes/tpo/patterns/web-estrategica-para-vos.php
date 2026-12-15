<?php
/**
 * Title: Web estratégica · Ideal para vos si
 * Slug: tpo/web-estrategica-para-vos
 * Categories: tpo-secciones
 * Description: Dos columnas con lista de perfiles y enlace al servicio Web con estructura.
 *
 * @package TPO
 */

$tpo_lista = array(
	__( 'Estás lanzando tu emprendimiento', 'tpo' ),
	/* translators: %s: dirección del enlace. */
	sprintf( __( 'Necesitás tu <a href="%s">primera web profesional</a>', 'tpo' ), esc_url( home_url( '/que-se-necesita-para-hacer-una-pagina-web/' ) ) ),
	__( 'Querés un sitio simple y fácil de entender', 'tpo' ),
	__( 'Preferís no ocuparte de lo técnico', 'tpo' ),
	__( 'Buscás una base sólida para crecer', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>05</strong> — <?php esc_html_e( 'Para vos', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Para quién es la web estratégica', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:list {"className":"tpo-flechas tpo-flechas--grande"} -->
			<ul class="wp-block-list tpo-flechas tpo-flechas--grande">
				<?php foreach ( $tpo_lista as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo wp_kses_post( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph {"className":"tpo-nota-enlace"} -->
			<p class="tpo-nota-enlace"><?php /* translators: %s: dirección del enlace. */ printf( wp_kses_post( __( 'Si todavía dudás entre una sola página y una web con varias secciones, te lo explico en <a href="%s">landing page o página web</a>.', 'tpo' ) ), esc_url( home_url( '/landing-page-o-pagina-web/' ) ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Si te sentís identificado con estas situaciones, este servicio puede ser un buen punto de partida para tu proyecto.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Si tu proyecto necesita más secciones o contenido,', 'tpo' ); ?> <a href="<?php echo esc_url( home_url( '/pagina-web-para-empresas/' ) ); ?>"><?php esc_html_e( 'conocé el servicio de Web con estructura', 'tpo' ); ?></a>.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
