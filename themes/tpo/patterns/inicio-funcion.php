<?php
/**
 * Title: Inicio · Función real
 * Slug: tpo/inicio-funcion
 * Categories: tpo-secciones
 * Description: Dos columnas con fondo animado: título a la izquierda y texto con etiquetas a la derecha.
 *
 * @package TPO
 */

$tpo_etiquetas = array( __( 'Carga rápida', 'tpo' ), __( 'Seguridad', 'tpo' ), __( 'Adaptada a móviles', 'tpo' ), __( 'Enfocada en contacto', 'tpo' ), __( 'Fácil de gestionar', 'tpo' ), __( 'Acompañamiento directo', 'tpo' ) );
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-fondo-anim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-fondo-anim">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Función', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Una web que cumple una función real dentro de tu negocio', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No se trata solo de tener presencia online.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Se trata de que tu sitio esté pensado para acompañar cómo toma decisiones tu cliente y facilitar que te contacten.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Cada elemento cumple un propósito: que se entienda lo que hacés, que genere confianza y que funcione sin fricción.', 'tpo' ); ?></p>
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
