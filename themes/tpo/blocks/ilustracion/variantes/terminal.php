<?php
/**
 * Variante "terminal" (hero de Sobre mí): una ventana de código que se escribe sola.
 *
 * El código va en un SVG y no en texto HTML: es decorativo y así el navegador no lo toma
 * como "elemento más grande" de la carga (LCP) mientras se escribe letra por letra.
 * El código completo sale del servidor; tema.js lo borra y lo vuelve a tipear si hay movimiento.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Cada línea: lista de trozos [clase, texto]. Clase "k" = palabra clave, "s" = texto entre comillas.
$tpo_lineas = array(
	array( array( 'k', 'const ' ), array( '', 'tuWeb = {' ) ),
	array( array( '', '  estructura: ' ), array( 's', '"bien pensada"' ), array( '', ',' ) ),
	array( array( '', '  rendimiento: ' ), array( 'k', 'true' ), array( '', ',' ) ),
	array( array( '', '  seguridad: ' ), array( 'k', 'true' ), array( '', ',' ) ),
	array( array( '', '  claridad: ' ), array( 's', '"para quien la usa"' ), array( '', ',' ) ),
	array( array( '', '  objetivo: ' ), array( 's', '"que funcione"' ) ),
	array( array( '', '};' ) ),
	array(),
	array( array( 'k', 'export default ' ), array( '', 'tuWeb;' ) ),
);
?>
<div class="tpo-terminal">
	<div class="tpo-terminal__barra"><i></i><i></i><i></i><span>tu-web.js</span></div>
	<svg class="tpo-terminal__codigo" viewBox="0 0 330 250" focusable="false" xml:space="preserve">
		<?php foreach ( $tpo_lineas as $tpo_n => $tpo_linea ) : ?>
		<text x="20" y="<?php echo esc_attr( 32 + $tpo_n * 24 ); ?>">
			<?php
			foreach ( $tpo_linea as $tpo_trozo ) :
				?>
			<tspan<?php echo $tpo_trozo[0] ? ' class="' . esc_attr( $tpo_trozo[0] ) . '"' : ''; ?>><?php echo esc_html( $tpo_trozo[1] ); ?></tspan><?php endforeach; ?><?php echo ( count( $tpo_lineas ) - 1 === $tpo_n ) ? '<tspan class="tpo-terminal__cursor">▌</tspan>' : ''; ?></text>
		<?php endforeach; ?>
	</svg>
</div>
