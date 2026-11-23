<?php
/**
 * Render de la ilustración animada: incluye la variante pedida desde la carpeta variantes/.
 *
 * @package TPO
 *
 * @var array $attributes Atributos del bloque.
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tpo_variante = sanitize_key( $attributes['variante'] ?? 'orbitas' );
$tpo_archivo  = __DIR__ . '/variantes/' . $tpo_variante . '.php';

if ( ! file_exists( $tpo_archivo ) ) {
	return;
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-ilustracion tpo-ilustracion--' . $tpo_variante ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?> aria-hidden="true">
	<?php require $tpo_archivo; ?>
</div>
