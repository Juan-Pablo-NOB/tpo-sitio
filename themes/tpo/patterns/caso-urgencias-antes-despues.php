<?php
/**
 * Title: Caso Urgencias de Baterías · Antes y después
 * Slug: tpo/caso-urgencias-antes-despues
 * Categories: tpo-secciones
 * Description: Capturas de la portada antes y después del rediseño (assets/images/caso-urgencias-antes.webp y caso-urgencias-despues.webp). Si falta un archivo, no se muestra.
 *
 * @package TPO
 */

$tpo_capturas = array(
	array( 'caso-urgencias-antes.webp', __( 'Caso de estudio: página de inicio de urgenciasdebaterias.com antes del rediseño, una sola página hecha con el constructor SitioSimple', 'tpo' ), __( 'Antes: una sola página en un constructor cerrado', 'tpo' ) ),
	array( 'caso-urgencias-despues.webp', __( 'Caso de estudio: página de inicio de urgenciasdebaterias.com después del rediseño, con el título Baterías a domicilio en Rosario y alrededores y los botones de WhatsApp y llamada', 'tpo' ), __( 'Después: la página de inicio actual', 'tpo' ) ),
);

// Solo las capturas que existen en el tema.
$tpo_capturas = array_filter( $tpo_capturas, static fn( $c ) => file_exists( get_theme_file_path( 'assets/images/' . $c[0] ) ) );
if ( ! $tpo_capturas ) {
	return;
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-caso-capturas","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caso-capturas">
		<?php foreach ( $tpo_capturas as $tpo_c ) : ?>
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"tpo-placa tpo-revelar"} -->
		<figure class="wp-block-image size-full tpo-placa tpo-revelar"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/' . $tpo_c[0] ) ); ?>" alt="<?php echo esc_attr( $tpo_c[1] ); ?>" width="1600" height="1000" loading="lazy" decoding="async"/><figcaption class="wp-element-caption"><?php echo esc_html( $tpo_c[2] ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
