<?php
/**
 * Variante "terminal" (hero de Sobre mí): una ventana de código que se escribe sola.
 * El código completo sale en el HTML; tema.js lo borra y lo vuelve a "tipear" si hay movimiento.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="tpo-terminal">
	<div class="tpo-terminal__barra"><i></i><i></i><i></i><span>tu-web.js</span></div>
	<pre class="tpo-terminal__codigo"><span class="k">const </span>tuWeb = {
  estructura: <span class="s">"bien pensada"</span>,
  rendimiento: <span class="k">true</span>,
  seguridad: <span class="k">true</span>,
  claridad: <span class="s">"para quien la usa"</span>,
  objetivo: <span class="s">"que funcione"</span>
};

<span class="k">export default </span>tuWeb;<span class="tpo-terminal__cursor"></span></pre>
</div>
