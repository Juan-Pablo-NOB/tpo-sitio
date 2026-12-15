<?php
/**
 * Title: Inicio · Sobre mí
 * Slug: tpo/inicio-sobre-mi
 * Categories: tpo-secciones
 * Description: Retrato con marco desplazado, presentación, enlace a Sobre mí y cifra destacada.
 *
 * @package TPO
 */

// Busca el retrato en la biblioteca de medios por su nombre de archivo (slug del adjunto).
$tpo_foto     = get_posts(
	array(
		'post_type'      => 'attachment',
		'name'           => 'juan-pablo-disenador-web-freelance-en-tu-profesion-online',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);
$tpo_foto_id  = $tpo_foto ? (int) $tpo_foto[0] : 0;
$tpo_foto_url = $tpo_foto_id ? wp_get_attachment_image_url( $tpo_foto_id, 'large' ) : '';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-yo","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-yo">
		<?php if ( $tpo_foto_url ) : ?>
		<!-- wp:image {"id":<?php echo (int) $tpo_foto_id; ?>,"sizeSlug":"large","linkDestination":"none","className":"tpo-retrato tpo-revelar"} -->
		<figure class="wp-block-image size-large tpo-retrato tpo-revelar"><img src="<?php echo esc_url( $tpo_foto_url ); ?>" loading="lazy" decoding="async" fetchpriority="low" alt="<?php esc_attr_e( 'Juan Pablo Righi, desarrollador web freelance', 'tpo' ); ?>" class="wp-image-<?php echo (int) $tpo_foto_id; ?>"/><figcaption class="wp-element-caption"><?php esc_html_e( 'Detrás de cada sitio hay una persona que entiende tu negocio.', 'tpo' ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endif; ?>

		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>07</strong> — <?php esc_html_e( 'Sobre mí', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"tpo-yo__titulo"} -->
			<h2 class="wp-block-heading tpo-yo__titulo"><?php esc_html_e( 'Soy Juan Pablo, desarrollador web freelance', 'tpo' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Mi forma de trabajar en diseño web profesional se basa en el orden, la sencillez y el acompañamiento.', 'tpo' ); ?> <?php esc_html_e( 'Trabajo como desarrollador web freelance desde 2024, con clientes en España y Argentina.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
			<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( home_url( '/desarrollador-web-freelance/' ) ); ?>"><?php esc_html_e( 'Conocé más sobre mí como desarrollador web freelance', 'tpo' ); ?></a></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"tpo-cifra","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-cifra">
				<!-- wp:paragraph {"className":"tpo-cifra__numero"} -->
				<p class="tpo-cifra__numero">100<sup>%</sup></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph -->
				<p><?php esc_html_e( 'Compromiso con la calidad del trabajo y los tiempos acordados.', 'tpo' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
