<?php
/**
 * Íconos de redes sociales (LinkedIn e Instagram).
 *
 * Los usan el pie y la página de contacto, así los enlaces se cambian en un solo lugar.
 *
 * @package TPO
 */

defined( 'ABSPATH' ) || exit;

/**
 * Devuelve la fila de íconos con los enlaces a las redes.
 *
 * @param string $clase Clase extra para el contenedor (cambia colores según la zona).
 * @return string HTML ya escapado.
 */
function tpo_redes_iconos( $clase = '' ) {
	$redes = array(
		array(
			'url'   => 'https://www.linkedin.com/in/juan-pablo-righi-9bb3583b7/',
			/* translators: aviso para lectores de pantalla. */
			'label' => __( 'LinkedIn de Juan Pablo Righi (se abre en una pestaña nueva)', 'tpo' ),
			'svg'   => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle>',
		),
		array(
			'url'   => 'https://www.instagram.com/tuprofesiononline_ok/',
			/* translators: aviso para lectores de pantalla. */
			'label' => __( 'Instagram de Tu Profesión Online (se abre en una pestaña nueva)', 'tpo' ),
			'svg'   => '<rect x="2" y="2" width="20" height="20" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><path d="M17.5 6.5h.01"></path>',
		),
	);

	// Etiquetas con cierre explícito: wp_kses quita la barra de cierre de los elementos vacíos.
	$svg_permitido = array(
		'path'   => array( 'd' => true ),
		'rect'   => array(
			'x'      => true,
			'y'      => true,
			'width'  => true,
			'height' => true,
			'rx'     => true,
		),
		'circle' => array(
			'cx' => true,
			'cy' => true,
			'r'  => true,
		),
	);

	$html = '<div class="' . esc_attr( trim( 'tpo-redes ' . $clase ) ) . '">';
	foreach ( $redes as $red ) {
		$html .= sprintf(
			'<a href="%1$s" target="_blank" rel="noreferrer noopener" aria-label="%2$s"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">%3$s</svg></a>',
			esc_url( $red['url'] ),
			esc_attr( $red['label'] ),
			wp_kses( $red['svg'], $svg_permitido )
		);
	}
	$html .= '</div>';

	return $html;
}
