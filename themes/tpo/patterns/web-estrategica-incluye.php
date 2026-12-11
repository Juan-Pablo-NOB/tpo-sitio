<?php
/**
 * Title: Web estratégica · Qué incluye
 * Slug: tpo/web-estrategica-incluye
 * Categories: tpo-secciones
 * Description: Seis puntos numerados de lo que incluye el servicio, con fondo animado y nota final.
 *
 * @package TPO
 */

$tpo_caracts = array(
	array( __( 'Estructura organizada', 'tpo' ), __( 'El contenido se organiza de forma lógica para que el sitio sea fácil de entender y recorrer.', 'tpo' ) ),
	array( __( 'Buen rendimiento', 'tpo' ), __( 'La web se optimiza para que cargue rápido y funcione correctamente en cualquier dispositivo.', 'tpo' ) ),
	array( __( 'Configuración segura', 'tpo' ), __( 'Se aplican medidas básicas de seguridad para proteger el sitio y asegurar su funcionamiento.', 'tpo' ) ),
	array( __( 'Escalable a futuro', 'tpo' ), __( 'La web queda lista para sumar nuevas secciones o funciones cuando tu proyecto lo necesite.', 'tpo' ) ),
	array( __( 'Navegación simple', 'tpo' ), __( 'La estructura del sitio permite que el usuario encuentre lo que busca rápido y sin vueltas.', 'tpo' ) ),
	array( __( 'Entrega explicada', 'tpo' ), __( 'Recibís el sitio funcionando, con accesos y manual de uso para que puedas gestionarlo.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt tpo-fondo-anim","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt tpo-fondo-anim">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>04</strong> — <?php esc_html_e( 'Incluye', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( '¿Qué incluye este servicio?', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caracts tpo-caracts--3","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caracts tpo-caracts--3">
		<?php foreach ( $tpo_caracts as $tpo_i => $tpo_c ) : ?>
		<!-- wp:group {"className":"tpo-caract tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-caract tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento"><?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $tpo_c[0] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $tpo_c[1] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-nota tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-nota tpo-revelar">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'El objetivo es que tengas una web prolija, bien construida y lista para acompañar el crecimiento de tu proyecto desde el inicio.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
