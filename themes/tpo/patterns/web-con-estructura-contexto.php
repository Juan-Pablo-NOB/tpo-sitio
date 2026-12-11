<?php
/**
 * Title: Web con estructura · Contexto
 * Slug: tpo/web-con-estructura-contexto
 * Categories: tpo-secciones
 * Description: Dos columnas: cuando hay más información para mostrar, la estructura define el resultado.
 *
 * @package TPO
 */

$tpo_lista = array(
	__( 'Hay más servicios o propuestas para mostrar', 'tpo' ),
	__( 'Necesitás ordenar mejor el contenido', 'tpo' ),
	__( 'Comunicar mejor lo que hacés', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>01</strong> — <?php esc_html_e( 'Contexto', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"className":"tpo-h2-largo"} -->
			<h2 class="wp-block-heading tpo-h2-largo"><?php esc_html_e( 'Cuando necesitás organizar más información, la estructura de la web define el resultado', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-texto-fuerte"} -->
			<p class="tpo-texto-fuerte"><?php esc_html_e( 'A medida que tu negocio crece o se vuelve más completo:', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-flechas"} -->
			<ul class="wp-block-list tpo-flechas">
				<?php foreach ( $tpo_lista as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Sin una estructura adecuada, todo pierde impacto.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
	<!-- wp:image {"sizeSlug":"full","linkDestination":"none","align":"wide","className":"tpo-placa tpo-revelar"} -->
	<figure class="wp-block-image alignwide size-full tpo-placa tpo-revelar"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/pagina-web-para-empresas.webp' ) ); ?>" alt="<?php esc_attr_e( 'Página web para empresas: mapa del sitio con servicios, sobre mí, proyectos, blog y contacto', 'tpo' ); ?>" width="1600" height="1000" loading="lazy" decoding="async"/></figure>
	<!-- /wp:image -->
</section>
<!-- /wp:group -->
