<?php
/**
 * Title: Autor · Biografía
 * Slug: tpo/autor-bio
 * Inserter: no
 *
 * Biografía breve al pie de cada entrada: foto, nombre y enlace a Sobre mí (E-E-A-T).
 *
 * @package TPO
 */

// Retrato desde la biblioteca de medios, por el slug del adjunto (el mismo de la portada).
$tpo_foto     = get_posts(
	array(
		'post_type'      => 'attachment',
		'name'           => 'juan-pablo-disenador-web-freelance-en-tu-profesion-online',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);
$tpo_foto_url = $tpo_foto ? wp_get_attachment_image_url( (int) $tpo_foto[0], 'thumbnail' ) : '';
?>
<!-- wp:group {"tagName":"aside","className":"tpo-bio","layout":{"type":"default"}} -->
<aside class="wp-block-group tpo-bio" aria-label="<?php esc_attr_e( 'Sobre el autor', 'tpo' ); ?>">
	<?php if ( $tpo_foto_url ) : ?>
	<!-- wp:image {"sizeSlug":"thumbnail","linkDestination":"none","className":"tpo-bio__foto"} -->
	<figure class="wp-block-image size-thumbnail tpo-bio__foto"><img src="<?php echo esc_url( $tpo_foto_url ); ?>" alt="" width="96" height="96" loading="lazy" decoding="async"/></figure>
	<!-- /wp:image -->
	<?php endif; ?>

	<!-- wp:group {"className":"tpo-bio__texto","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-bio__texto">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><?php esc_html_e( 'Escrito por', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"tpo-bio__nombre"} -->
		<p class="tpo-bio__nombre"><strong>Juan Pablo Righi</strong></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Desarrollador web freelance. Hago páginas web profesionales en WordPress con código propio para negocios y profesionales de España y Latinoamérica.', 'tpo' ); ?> <a href="<?php echo esc_url( home_url( '/desarrollador-web-freelance/' ) ); ?>"><?php esc_html_e( 'Conocé más sobre mí', 'tpo' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</aside>
<!-- /wp:group -->
