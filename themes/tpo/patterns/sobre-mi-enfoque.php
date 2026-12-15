<?php
/**
 * Title: Sobre mí · Enfoque
 * Slug: tpo/sobre-mi-enfoque
 * Categories: tpo-secciones
 * Description: Foto de Juan Pablo trabajando a un lado y, al otro, cómo trabajo como desarrollador web freelance.
 *
 * @package TPO
 */

$tpo_base = array(
	__( 'Una estructura bien pensada', 'tpo' ),
	/* translators: %s: dirección del enlace. */
	sprintf( __( '<a href="%s">Buen rendimiento</a>', 'tpo' ), esc_url( home_url( '/velocidad-web-pierde-clientes/' ) ) ),
	__( 'Seguridad', 'tpo' ),
	__( 'Claridad para quien la usa', 'tpo' ),
);

// Busca la foto en la biblioteca de medios por su nombre de archivo (slug del adjunto).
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
		<figure class="wp-block-image size-large tpo-retrato tpo-retrato--sin-pie tpo-revelar"><img src="<?php echo esc_url( $tpo_foto_url ); ?>" alt="<?php esc_attr_e( 'Juan Pablo Righi, desarrollador web freelance, trabajando en un proyecto con su portátil', 'tpo' ); ?>" class="wp-image-<?php echo (int) $tpo_foto_id; ?>"/></figure>
		<!-- /wp:image -->
		<?php endif; ?>

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>01</strong> — <?php esc_html_e( 'Enfoque', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"tpo-yo__titulo"} -->
			<h2 class="wp-block-heading tpo-yo__titulo"><?php esc_html_e( 'Cómo trabajo como desarrollador web freelance', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Como desarrollador WordPress, para mí un sitio web es una herramienta clave.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Representa un negocio, comunica valor y puede generar oportunidades todos los días.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-texto-fuerte"} -->
			<p class="tpo-texto-fuerte"><?php esc_html_e( 'Por eso mi trabajo se centra en lo que sostiene a una web en el tiempo:', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-flechas"} -->
			<ul class="wp-block-list tpo-flechas">
				<?php foreach ( $tpo_base as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo wp_kses_post( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Esa es la base sobre la que después se puede sumar diseño, contenido o nuevas funcionalidades.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
