<?php
/**
 * Botón flotante de WhatsApp (solo en pantallas chicas: en escritorio ya está en el header).
 * Sin JavaScript: un enlace con posición fija y su hoja de estilos.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * El botón se muestra solo si hay número cargado y está activado en Ajustes → TPO Core.
 *
 * @return bool
 */
function tpo_core_mostrar_whatsapp() {
	return (bool) tpo_core_ajuste( 'whatsapp_flotante' ) && '' !== tpo_core_url_whatsapp();
}

/**
 * Carga la hoja de estilos del botón.
 */
function tpo_core_estilos_whatsapp() {
	if ( ! tpo_core_mostrar_whatsapp() ) {
		return;
	}

	wp_enqueue_style(
		'tpo-core-whatsapp',
		TPO_CORE_URL . 'assets/whatsapp.css',
		array(),
		(string) filemtime( TPO_CORE_DIR . 'assets/whatsapp.css' )
	);
	// Es chica: WordPress la imprime en línea en vez de pedir un archivo más.
	wp_style_add_data( 'tpo-core-whatsapp', 'path', TPO_CORE_DIR . 'assets/whatsapp.css' );
}
add_action( 'wp_enqueue_scripts', 'tpo_core_estilos_whatsapp' );

/**
 * Imprime el botón al final de la página.
 */
function tpo_core_boton_whatsapp() {
	if ( ! tpo_core_mostrar_whatsapp() ) {
		return;
	}
	$url = tpo_core_url_whatsapp();
	?>
<aside class="tpo-wa" aria-label="<?php esc_attr_e( 'Contacto rápido', 'tpo-core' ); ?>">
<a class="tpo-wa-flotante" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Escribime por WhatsApp (se abre en una pestaña nueva)', 'tpo-core' ); ?>">
	<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38a9.9 9.9 0 0 0 4.74 1.21h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0 0 12.04 2Zm0 18.15h-.01a8.23 8.23 0 0 1-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.2 8.2 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.18 8.18 0 0 1 2.41 5.83c0 4.54-3.7 8.23-8.23 8.23Zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.78.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-1.99-1.23-.74-.66-1.23-1.47-1.38-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.17-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.43.06-.66.31-.23.25-.86.85-.86 2.07 0 1.22.89 2.4 1.01 2.56.12.17 1.75 2.67 4.23 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.67-1.18.21-.58.21-1.07.14-1.18-.06-.1-.22-.16-.47-.28Z"/></svg>
</a>
</aside>
	<?php
}
add_action( 'wp_footer', 'tpo_core_boton_whatsapp' );
