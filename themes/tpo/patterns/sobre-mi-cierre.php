<?php
/**
 * Title: Sobre mí · Cierre
 * Slug: tpo/sobre-mi-cierre
 * Categories: tpo-secciones, call-to-action
 * Description: Cierre negro de Sobre mí con botón a WhatsApp y otro a Servicios.
 *
 * @package TPO
 */

tpo_patron_cierre(
	array(
		'titulo'  => __( 'Trabajemos en una web bien hecha', 'tpo' ),
		'texto'   => __( 'Conocé mis servicios y, si necesitás un desarrollador WordPress para un sitio sólido, funcional y confiable, escribime y vemos tu proyecto.', 'tpo' ),
		'texto_2' => sprintf(
			/* translators: %s: URL del caso de estudio. */
			__( 'Si querés ver cómo trabajo por dentro, el <a href="%s">caso de estudio de mi web</a> lo cuenta paso a paso.', 'tpo' ),
			esc_url( home_url( '/caso-de-estudio-wordpress/' ) )
		),
		'boton'   => __( 'Hablemos de tu proyecto', 'tpo' ),
		'boton_2' => __( 'Conocé mis servicios', 'tpo' ),
		'url_2'   => '/servicios-de-diseno-web/',
	)
);
