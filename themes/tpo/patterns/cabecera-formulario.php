<?php
/**
 * Title: Cabecera de formulario
 * Slug: tpo/cabecera-formulario
 * Categories: tpo
 * Inserter: no
 *
 * Banda negra con la marca y el título de la página, para páginas de formulario
 * que no llevan el menú ni el pie del sitio (plantilla «Formulario»).
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"header","className":"tpo-cabecera-form","layout":{"type":"constrained"}} -->
<header class="wp-block-group tpo-cabecera-form">
	<!-- wp:paragraph {"className":"tpo-cabecera-form__marca"} -->
	<p class="tpo-cabecera-form__marca"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-tpo.webp' ) ); ?>" alt="" width="56" height="56"><span><span class="tpo-cabecera-form__nombre"><?php echo wp_kses( __( 'Tu Profesión <strong>OnLine</strong>', 'tpo' ), array( 'strong' => array() ) ); ?></span><span class="tpo-cabecera-form__lema"><?php esc_html_e( 'Sitios web que trabajan para vos', 'tpo' ); ?></span></span></p>
	<!-- /wp:paragraph -->

	<!-- wp:post-title {"level":1,"className":"tpo-cabecera-form__titulo"} /-->

	<!-- wp:paragraph {"className":"tpo-cabecera-form__intro"} -->
	<p class="tpo-cabecera-form__intro"><?php esc_html_e( 'Este formulario es el primer paso para crear tu web. Te lleva unos 10 minutos y, cuanto más detalle me des, mejor va a quedar.', 'tpo' ); ?></p>
	<!-- /wp:paragraph -->
</header>
<!-- /wp:group -->
