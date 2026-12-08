<?php
/**
 * Title: Contactos · Primer paso
 * Slug: tpo/contacto-primer-paso
 * Categories: tpo-secciones
 * Description: Foto de Juan Pablo y texto: hablemos de tu proyecto.
 *
 * @package TPO
 */

// Misma foto que en Sobre mí: se busca en la biblioteca de medios por su nombre de archivo.
$tpo_foto     = get_posts(
	array(
		'post_type'      => 'attachment',
		'name'           => 'juan-pablo-trabajando-un-proyecto',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);
$tpo_foto_id  = $tpo_foto ? (int) $tpo_foto[0] : 0;
$tpo_foto_url = $tpo_foto_id ? wp_get_attachment_image_url( $tpo_foto_id, 'large' ) : '';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-yo","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-yo">
		<?php if ( $tpo_foto_url ) : ?>
		<!-- wp:image {"id":<?php echo (int) $tpo_foto_id; ?>,"sizeSlug":"large","linkDestination":"none","className":"tpo-retrato tpo-retrato--sin-pie tpo-revelar"} -->
		<figure class="wp-block-image size-large tpo-retrato tpo-retrato--sin-pie tpo-revelar"><img src="<?php echo esc_url( $tpo_foto_url ); ?>" alt="<?php esc_attr_e( 'Juan Pablo Righi responde tu pedido de presupuesto de página web', 'tpo' ); ?>" class="wp-image-<?php echo (int) $tpo_foto_id; ?>" loading="lazy"/></figure>
		<!-- /wp:image -->
		<?php endif; ?>

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>01</strong> — <?php esc_html_e( 'Primer paso', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"tpo-yo__titulo"} -->
			<h2 class="wp-block-heading tpo-yo__titulo"><?php esc_html_e( 'Hablemos de tu proyecto', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'No hace falta tener todo definido.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Podemos revisar tu idea, el estado actual de tu web o lo que necesitás resolver.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La idea es entender el contexto y ver cuál es la mejor forma de avanzar.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
