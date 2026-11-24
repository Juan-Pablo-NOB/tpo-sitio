<?php
/**
 * Render del menú de documentos legales: enlaza las páginas que existan y marca la actual.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Ruta de cada página legal => texto del enlace.
$tpo_documentos = array(
	'aviso-legal'            => __( 'Aviso legal', 'tpo' ),
	'politica-de-privacidad' => __( 'Política de privacidad', 'tpo' ),
	'politica-de-cookie'     => __( 'Política de cookies', 'tpo' ),
);

$tpo_actual = get_queried_object_id();
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-legales' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?> aria-label="<?php esc_attr_e( 'Documentos legales', 'tpo' ); ?>">
	<p class="tpo-etiqueta"><?php esc_html_e( 'Documentos legales', 'tpo' ); ?></p>
	<ul>
		<?php
		foreach ( $tpo_documentos as $tpo_ruta => $tpo_texto ) :
			$tpo_pagina = get_page_by_path( $tpo_ruta );
			if ( ! $tpo_pagina || 'publish' !== $tpo_pagina->post_status ) {
				continue;
			}
			?>
		<li><a href="<?php echo esc_url( get_permalink( $tpo_pagina ) ); ?>"<?php echo $tpo_actual === $tpo_pagina->ID ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $tpo_texto ); ?></a></li>
		<?php endforeach; ?>
	</ul>
</nav>
