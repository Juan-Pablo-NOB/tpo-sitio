<?php
/**
 * Title: Web estratégica · Preguntas frecuentes
 * Slug: tpo/web-estrategica-faq
 * Categories: tpo-secciones
 * Description: Preguntas frecuentes desplegables de la página web para emprendedores.
 *
 * @package TPO
 */

tpo_patron_faq(
	array(
		'numero'    => '08',
		'titulo'    => __( 'Preguntas frecuentes sobre la página web para emprendedores', 'tpo' ),
		'alt'       => true,
		'preguntas' => tpo_preguntas( 'web-estrategica' ),
	)
);
