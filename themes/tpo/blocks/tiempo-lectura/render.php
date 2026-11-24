<?php
/**
 * Render del tiempo de lectura: "5 min de lectura".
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
$tpo_minutos = tpo_minutos_lectura( $tpo_id );
?>
<p <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-lectura' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?>>
	<?php
	/* translators: %d: minutos de lectura. */
	echo esc_html( sprintf( _n( '%d min de lectura', '%d min de lectura', $tpo_minutos, 'tpo' ), $tpo_minutos ) );
	?>
</p>
