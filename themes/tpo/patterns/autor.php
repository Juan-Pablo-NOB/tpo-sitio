<?php
/**
 * Title: Autor
 * Slug: tpo/autor
 * Inserter: no
 *
 * Firma de Juan Pablo debajo del título de cada entrada.
 *
 * @package TPO
 */

?>
<!-- wp:group {"className":"tpo-autor","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group tpo-autor">
	<!-- wp:paragraph {"className":"tpo-autor__avatar"} -->
	<p class="tpo-autor__avatar" aria-hidden="true">JP</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"className":"tpo-autor__datos"} -->
	<p class="tpo-autor__datos"><strong>Juan Pablo Righi</strong><br><?php esc_html_e( 'Desarrollador web freelance · Tu Profesión OnLine', 'tpo' ); ?></p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
