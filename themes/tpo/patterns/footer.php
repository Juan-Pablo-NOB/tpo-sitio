<?php
/**
 * Title: Pie
 * Slug: tpo/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * Logo, columnas de enlaces (Servicios, Sitio, Redes) y fila legal.
 *
 * @package TPO
 */

?>
<!-- wp:group {"className":"tpo-footer__contenido","layout":{"type":"default"}} -->
<div class="wp-block-group tpo-footer__contenido">
	<!-- wp:group {"className":"tpo-footer__columnas","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-footer__columnas">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-logo"} -->
			<p class="tpo-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-tpo.webp' ) ); ?>" alt="" width="40" height="40" loading="lazy"><span>Tu Profesión <strong>OnLine</strong></span></a></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-footer__lema"} -->
			<p class="tpo-footer__lema"><?php esc_html_e( 'Sitios web que trabajan para vos.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:html -->
			<?php echo tpo_redes_iconos( 'tpo-redes--pie' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML escapado en tpo_redes_iconos(). ?>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-footer__titulo"} -->
			<p class="tpo-footer__titulo"><?php esc_html_e( 'Servicios', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-footer__lista"} -->
			<ul class="wp-block-list tpo-footer__lista">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/servicios-de-diseno-web/' ) ); ?>"><?php esc_html_e( 'Servicios', 'tpo' ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/pagina-web-para-emprendedores/' ) ); ?>"><?php esc_html_e( 'Web estratégica', 'tpo' ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/pagina-web-para-empresas/' ) ); ?>"><?php esc_html_e( 'Web con estructura', 'tpo' ); ?></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-footer__titulo"} -->
			<p class="tpo-footer__titulo"><?php esc_html_e( 'Sitio', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-footer__lista"} -->
			<ul class="wp-block-list tpo-footer__lista">
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/desarrollador-web-freelance/' ) ); ?>"><?php esc_html_e( 'Sobre mí', 'tpo' ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/presupuesto-de-pagina-web/' ) ); ?>"><?php esc_html_e( 'Contactos', 'tpo' ); ?></a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="<?php echo esc_url( home_url( '/blog-de-diseno-web/' ) ); ?>"><?php esc_html_e( 'Blog', 'tpo' ); ?></a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-footer__titulo"} -->
			<p class="tpo-footer__titulo"><?php esc_html_e( 'Redes', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:list {"className":"tpo-footer__lista"} -->
			<ul class="wp-block-list tpo-footer__lista">
				<!-- wp:list-item --><li><a href="https://www.instagram.com/tuprofesiononline_ok/" target="_blank" rel="noreferrer noopener">Instagram</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="https://www.linkedin.com/in/juan-pablo-righi-9bb3583b7/" target="_blank" rel="noreferrer noopener">LinkedIn</a></li><!-- /wp:list-item -->
				<!-- wp:list-item --><li><a href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener">WhatsApp</a></li><!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-footer__legal","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group tpo-footer__legal">
		<!-- wp:paragraph -->
		<p>
		<?php
		/* translators: %s: año actual. */
		echo esc_html( sprintf( __( 'Copyright © %s Tu Profesión Online', 'tpo' ), wp_date( 'Y' ) ) );
		?>
		</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"tpo-footer__legales"} -->
		<p class="tpo-footer__legales"><a href="<?php echo esc_url( home_url( '/politica-de-privacidad/' ) ); ?>"><?php esc_html_e( 'Política de privacidad', 'tpo' ); ?></a><a href="<?php echo esc_url( home_url( '/politica-de-cookie/' ) ); ?>"><?php esc_html_e( 'Política de cookies', 'tpo' ); ?></a><a href="<?php echo esc_url( home_url( '/aviso-legal/' ) ); ?>"><?php esc_html_e( 'Aviso legal', 'tpo' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
