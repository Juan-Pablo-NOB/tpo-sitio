<?php
/**
 * Title: Web con estructura · Cierre
 * Slug: tpo/web-con-estructura-cierre
 * Categories: tpo-secciones, call-to-action
 * Description: Cierre negro de Web con estructura con nota debajo del botón.
 *
 * @package TPO
 */

tpo_patron_cierre(
	array(
		'titulo'  => __( 'Tu web profesional lista para recibir consultas', 'tpo' ),
		'texto'   => __( 'Si necesitás una web profesional y bien organizada para tu actividad, escribime y vemos tu proyecto.', 'tpo' ),
		/* translators: %s: dirección del enlace. */
		'texto_2' => sprintf( __( '¿Cuánto lleva? Te lo cuento en <a href="%s">cuánto tarda hacer una página web</a>.', 'tpo' ), esc_url( home_url( '/cuanto-tarda-hacer-una-pagina-web/' ) ) ),
		'boton'   => __( 'Quiero mi web profesional', 'tpo' ),
		'nota'    => __( 'Respondo personalmente y vemos tu caso.', 'tpo' ),
	)
);
