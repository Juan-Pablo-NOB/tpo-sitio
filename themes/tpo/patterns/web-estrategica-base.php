<?php
/**
 * Title: Web estratégica · Bien construida desde el inicio
 * Slug: tpo/web-estrategica-base
 * Categories: tpo-secciones
 * Description: Dos columnas con texto y lista con flechas de lo que busca el servicio.
 *
 * @package TPO
 */

$tpo_lista = array(
	__( 'Tenga una estructura lógica y fácil de navegar', 'tpo' ),
	__( 'Funcione de forma rápida y estable', 'tpo' ),
	__( 'Transmita confianza a quien lo visita', 'tpo' ),
	__( 'Sea simple de entender y utilizar', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>03</strong> — <?php esc_html_e( 'Base', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Una web bien construida desde el inicio', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Este servicio no se centra solo en “hacer una página”.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'El objetivo es crear una base web funcional y preparada para acompañar el crecimiento de tu proyecto.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-texto-fuerte"} -->
			<p class="tpo-texto-fuerte"><?php esc_html_e( 'El foco está en construir un sitio que realmente funcione para tu proyecto:', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-flechas"} -->
			<ul class="wp-block-list tpo-flechas">
				<?php foreach ( $tpo_lista as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Funciona igual como página web para autónomos o para un emprendimiento: la idea es que te ayude desde el primer momento, sin complicaciones técnicas y con una base sólida para crecer.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
