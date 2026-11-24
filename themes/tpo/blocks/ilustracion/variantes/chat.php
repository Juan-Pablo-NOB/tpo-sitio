<?php
/**
 * Variante "chat" (hero de Contactos): una conversación que se arma en bucle, solo con CSS.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="tpo-chat">
	<div class="tpo-chat__cabecera"><span class="tpo-chat__punto"></span><?php esc_html_e( 'Juan Pablo · Tu Profesión OnLine', 'tpo' ); ?></div>
	<p class="tpo-chat__burbuja tpo-chat__burbuja--cliente"><?php esc_html_e( 'Hola, quiero una web para mi negocio 👋', 'tpo' ); ?></p>
	<div class="tpo-chat__escribiendo"><i></i><i></i><i></i></div>
	<p class="tpo-chat__burbuja tpo-chat__burbuja--yo"><?php esc_html_e( '¡Hola! Contame tu proyecto y lo vemos juntos.', 'tpo' ); ?></p>
</div>
