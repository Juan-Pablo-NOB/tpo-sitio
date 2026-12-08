<?php
/**
 * Title: Caso de estudio · Qué decidí
 * Slug: tpo/caso-decision
 * Categories: tpo-secciones
 * Description: Código propio y separación entre diseño y funcionalidad.
 *
 * @package TPO
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion tpo-seccion--alt","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion tpo-seccion--alt">
	<!-- wp:group {"className":"tpo-dos","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-dos">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>02</strong> — <?php esc_html_e( 'Decisión', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Qué decidí y por qué', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-pila tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-pila tpo-revelar">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Decidí rehacerlo con código propio y separar dos cosas que el constructor juntaba: el diseño y la funcionalidad. El tema solo presenta. El plugin guarda los datos y la lógica. Si mañana cambio el tema, los proyectos, las consultas y los ajustes siguen ahí, porque no dependen de él.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'La otra decisión fue trabajar como en un equipo: el código está en GitHub, con un historial de cambios escrito en Conventional Commits, para que se pueda seguir qué se hizo, cuándo y por qué.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
