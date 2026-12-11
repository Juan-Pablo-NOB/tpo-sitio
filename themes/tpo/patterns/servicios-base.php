<?php
/**
 * Title: Servicios · Base técnica
 * Slug: tpo/servicios-base
 * Categories: tpo-secciones
 * Description: Ocho puntos de la base técnica que incluye cualquier web, con fondo animado.
 *
 * @package TPO
 */

$tpo_base = array(
	__( 'Estructura organizada del sitio', 'tpo' ),
	__( 'Buen rendimiento y velocidad', 'tpo' ),
	__( 'Sitio seguro y protegido', 'tpo' ),
	__( 'Navegación simple e intuitiva', 'tpo' ),
	__( 'Adaptación a todos los dispositivos móviles', 'tpo' ),
	__( 'Enfoque en facilitar el contacto', 'tpo' ),
	__( 'Panel fácil de gestionar', 'tpo' ),
	__( 'Acompañamiento directo en todo momento', 'tpo' ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt tpo-fondo-anim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt tpo-fondo-anim">
	<!-- wp:group {"className":"tpo-cabecera tpo-cabecera--split tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-cabecera--split tpo-revelar">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>05</strong> — <?php esc_html_e( 'Base técnica', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Todos mis servicios de diseño web incluyen la misma base', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-cabecera__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-cabecera__intro">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Estos servicios de desarrollo web incluyen una base técnica sólida: velocidad de carga optimizada, compatibilidad con dispositivos móviles y buenas prácticas de SEO técnico desde el primer día.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'El diseño que incluyo es el de la estructura del sitio: cómo se ordena la información, cómo se recorre y qué se ve primero, respetando el logo y los colores que me envíes. Si todavía no tenés logo, colores o tipografías, o necesitás un diseño visual a medida, lo presupuesto aparte.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caracts tpo-caracts--4","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caracts tpo-caracts--4">
		<?php foreach ( $tpo_base as $tpo_i => $tpo_b ) : ?>
		<!-- wp:group {"className":"tpo-caract tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-caract tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento"><?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $tpo_b ); ?></h3>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
