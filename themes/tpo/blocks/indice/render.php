<?php
/**
 * Render del índice de la entrada: un enlace por cada h2 del contenido.
 * Con menos de dos títulos no se muestra (no aporta nada).
 *
 * @package TPO
 *
 * @var WP_Block $block Bloque actual (trae el postId por contexto).
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tpo_id      = isset( $block->context['postId'] ) ? (int) $block->context['postId'] : get_the_ID();
$tpo_titulos = tpo_titulos_h2( get_post_field( 'post_content', $tpo_id ) );

if ( count( $tpo_titulos ) < 2 ) {
	return;
}
?>
<nav <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-indice' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?> aria-labelledby="tpo-indice-titulo">
	<p class="tpo-etiqueta" id="tpo-indice-titulo"><?php esc_html_e( 'En este artículo', 'tpo' ); ?></p>
	<ol>
		<?php foreach ( $tpo_titulos as $tpo_t ) : ?>
		<li><a href="#<?php echo esc_attr( $tpo_t['id'] ); ?>"><?php echo esc_html( $tpo_t['texto'] ); ?></a></li>
		<?php endforeach; ?>
	</ol>
</nav>
