<?php
/**
 * Title: Web con estructura · Preguntas frecuentes
 * Slug: tpo/web-con-estructura-faq
 * Categories: tpo-secciones
 * Description: Preguntas frecuentes desplegables de la página web para empresas.
 *
 * @package TPO
 */

tpo_patron_faq(
	array(
		'numero'    => '08',
		'titulo'    => __( 'Preguntas frecuentes sobre la página web para empresas', 'tpo' ),
		'alt'       => false,
		'preguntas' => tpo_preguntas( 'web-con-estructura' ),
	)
);
