<?php
/**
 * Title: Inicio · Que funcione
 * Slug: tpo/inicio-clave
 * Categories: tpo-secciones
 * Description: Encabezado en dos columnas, cuatro características numeradas y nota final.
 *
 * @package TPO
 */

$tpo_caracts = array(
	array( __( 'Claridad desde el primer momento', 'tpo' ), __( 'Tu web explica qué hacés, a quién ayudás y cómo podés aportar valor, para que cualquier persona lo entienda en pocos segundos sin esfuerzo.', 'tpo' ) ),
	array( __( 'Mensajes que conectan', 'tpo' ), __( 'El contenido está pensado para comunicar sin tecnicismos ni rodeos, facilitando que el visitante entienda tu propuesta y se sienta cómodo al avanzar.', 'tpo' ) ),
	array( __( 'Imagen profesional', 'tpo' ), __( 'Una web ordenada y bien presentada transmite confianza desde el primer momento, ayudando a que tu negocio se perciba serio y preparado.', 'tpo' ) ),
	array( __( 'Funciona desde el primer día', 'tpo' ), __( 'Tu web lista para usarse, bien optimizada y fácil de gestionar, incluso si no tenés experiencia previa con este tipo de herramientas.', 'tpo' ) ),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-cabecera tpo-cabecera--split tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-cabecera--split tpo-revelar">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>02</strong> — <?php esc_html_e( 'Desarrollo profesional', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Diseño web en WordPress pensado para conseguir clientes', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-cabecera__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-cabecera__intro">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'No se trata solo de estar en internet, sino de tener una web que realmente te represente y cumpla un objetivo.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Por eso, no hago webs “porque sí”.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-destacado tpo-destacado--chico"} -->
			<p class="tpo-destacado tpo-destacado--chico"><?php esc_html_e( 'Creo páginas web profesionales pensadas para ser fáciles de entender, rápidas y útiles desde el primer momento.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caracts tpo-caracts--4","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caracts tpo-caracts--4">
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
		<p><?php esc_html_e( 'Me encargo de toda la parte técnica y te explico el proceso de forma simple, sin tecnicismos. El objetivo es que tu web sea confiable, ordenada y preparada para crecer.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
