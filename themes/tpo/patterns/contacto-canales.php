<?php
/**
 * Title: Contactos · Canales
 * Slug: tpo/contacto-canales
 * Categories: tpo-secciones
 * Description: Tres columnas: WhatsApp, e-mail (con botón para copiar) y el formulario propio.
 *
 * @package TPO
 */

$tpo_correo = 'juanpablo@tuprofesiononline.com';
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt tpo-fondo-anim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt tpo-fondo-anim">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>02</strong> — <?php esc_html_e( 'Canales', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Cómo pedir tu presupuesto de página web', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-canales","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-canales">
		<!-- wp:group {"className":"tpo-canal tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-canal tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento">(01)</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'WhatsApp', 'tpo' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La forma más directa de pedir tu presupuesto web. Escribime y charlamos enseguida sobre tu proyecto; si hace falta, coordinamos una llamada para resolver dudas puntuales o mostrarte ejemplos de trabajos anteriores.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="https://wa.me/34605518874" target="_blank" rel="noreferrer noopener"><?php esc_html_e( 'Escribime al WhatsApp', 'tpo' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:html -->
			<?php echo tpo_redes_iconos(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML escapado en tpo_redes_iconos(). ?>
			<!-- /wp:html -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-canal tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-canal tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento">(02)</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'E-mail', 'tpo' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Si preferís escribir con más detalle, también podés contactarme por mail. Contame el contexto de tu proyecto, qué tipo de web necesitás y cualquier referencia que tengas en mente; te respondo a la brevedad con los próximos pasos.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"className":"tpo-fila-correo","layout":{"type":"default"}} -->
			<div class="wp-block-group tpo-fila-correo">
				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( 'mailto:' . $tpo_correo . '?subject=' . rawurlencode( __( 'Consulta desde la web', 'tpo' ) ) ); ?>"><?php esc_html_e( 'Enviame un e-mail', 'tpo' ); ?></a></div>
					<!-- /wp:button -->
				</div>
				<!-- /wp:buttons -->

				<!-- wp:html -->
				<button class="tpo-copiar" type="button" data-copiar="<?php echo esc_attr( $tpo_correo ); ?>" data-copiado="<?php esc_attr_e( '¡Copiado!', 'tpo' ); ?>" aria-label="<?php esc_attr_e( 'Copiar la dirección de correo', 'tpo' ); ?>"><span class="tpo-copiar__texto"><?php echo esc_html( $tpo_correo ); ?></span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true" focusable="false"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h10"/></svg></button>
				<!-- /wp:html -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"anchor":"formulario","className":"tpo-canal tpo-revelar","layout":{"type":"default"}} -->
		<div id="formulario" class="wp-block-group tpo-canal tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento">(03)</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php esc_html_e( 'Formulario de contacto', 'tpo' ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Completá el formulario con los datos básicos de tu proyecto. Es la vía más simple si todavía no sabés bien por dónde empezar, y me permite entender tu caso antes de la primera charla.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:tpo/formulario /-->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
