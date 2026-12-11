<?php
/**
 * Title: Encabezado
 * Slug: tpo/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * Logo, menú principal (con desplegable de servicios), botón de modo claro/oscuro y WhatsApp.
 *
 * @package TPO
 */

?>
<!-- wp:group {"className":"tpo-header__barra","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group tpo-header__barra">
	<!-- wp:paragraph {"className":"tpo-logo"} -->
	<p class="tpo-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-tpo.webp' ) ); ?>" alt="" width="40" height="40"><span>Tu Profesión <strong>OnLine</strong></span></a></p>
	<!-- /wp:paragraph -->

	<!-- wp:navigation {"overlayMenu":"mobile","hasIcon":false,"overlayBackgroundColor":"end","overlayTextColor":"end-ink","className":"tpo-nav","layout":{"type":"flex","justifyContent":"center"}} -->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Inicio', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-submenu {"label":"<?php echo esc_attr__( 'Servicios', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/servicios-de-diseno-web/' ) ); ?>","kind":"custom"} -->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Web estratégica', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/pagina-web-para-emprendedores/' ) ); ?>","kind":"custom","description":"<?php echo esc_attr__( 'Una base web simple y funcional para empezar bien.', 'tpo' ); ?>"} /-->
			<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Web con estructura', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/pagina-web-para-empresas/' ) ); ?>","kind":"custom","description":"<?php echo esc_attr__( 'Orden, confianza y profesionalismo para comunicar más.', 'tpo' ); ?>"} /-->
		<!-- /wp:navigation-submenu -->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Sobre mí', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/desarrollador-web-freelance/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Contactos', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/presupuesto-de-pagina-web/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
		<!-- wp:navigation-link {"label":"<?php echo esc_attr__( 'Blog', 'tpo' ); ?>","url":"<?php echo esc_url( home_url( '/blog-de-diseno-web/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
	<!-- /wp:navigation -->

	<!-- wp:group {"className":"tpo-header__acciones","layout":{"type":"flex","flexWrap":"nowrap"}} -->
	<div class="wp-block-group tpo-header__acciones">
		<!-- wp:tpo/modo-color /-->

		<!-- wp:paragraph {"className":"tpo-tlink tpo-header__wa"} -->
		<p class="tpo-tlink tpo-header__wa"><a href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'WhatsApp', 'tpo' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
