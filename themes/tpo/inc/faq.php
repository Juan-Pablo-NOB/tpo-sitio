<?php
/**
 * Preguntas frecuentes: un solo lugar para el texto que se ve en la página
 * y para el schema FAQPage que lee Google (y los buscadores con IA).
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preguntas y respuestas de cada página.
 *
 * @param string $clave inicio | web-estrategica | web-con-estructura.
 * @return array<int, array{0: string, 1: string}>
 */
function tpo_preguntas( $clave ) {
	$preguntas = array(
		'inicio'             => array(
			array( __( '¿Qué necesito para empezar el proyecto?', 'tpo' ), __( 'Una vez confirmado el proyecto, te envío por correo la información necesaria para comenzar: contenidos, imágenes y datos básicos del sitio. El desarrollo empieza cuando recibo ese material y el pago inicial.', 'tpo' ) ),
			array( __( '¿Cuánto tiempo tarda el desarrollo?', 'tpo' ), __( 'Depende del servicio. Las páginas web profesionales que hago tienen dos plazos: la web estratégica está lista en 7 a 10 días hábiles y la web con estructura, en 20 a 24, contados desde que recibo todo el material.', 'tpo' ) ),
			array( __( '¿El diseño visual está incluido?', 'tpo' ), __( 'Incluyo el diseño estructural: el orden de la información y el recorrido del sitio, respetando el logo y los colores que me envíes. Si no tenés logo, colores o tipografías definidos, o querés un diseño visual a medida, se presupuesta aparte.', 'tpo' ) ),
			array( __( '¿Incluye posicionamiento en Google?', 'tpo' ), __( 'Los sitios web profesionales que entrego tienen una estructura técnica preparada para SEO. El posicionamiento luego depende del contenido y de la estrategia digital.', 'tpo' ) ),
			array( __( '¿Voy a poder editar mi sitio?', 'tpo' ), __( 'Sí. Trabajo con WordPress para que puedas gestionar tu contenido. Al finalizar el proyecto recibís un manual de uso para editar tu sitio fácilmente cuando lo necesites.', 'tpo' ) ),
			array( __( '¿Ofrecés mantenimiento?', 'tpo' ), __( 'Sí. Podés contratar mantenimiento para asegurar rendimiento, seguridad y actualizaciones del sitio.', 'tpo' ) ),
		),
		'web-estrategica'    => array(
			array( __( '¿Cuánto tarda la web estratégica?', 'tpo' ), __( 'Entre 7 y 10 días hábiles, contados desde que recibo todo el material: textos, imágenes y datos de contacto.', 'tpo' ) ),
			array( __( '¿Qué tengo que enviarte para empezar?', 'tpo' ), __( 'Cuando confirmamos el proyecto te mando por correo la lista de lo que necesito: los textos, las imágenes y los datos básicos del negocio. El desarrollo arranca cuando recibo ese material y el pago inicial.', 'tpo' ) ),
			array( __( '¿Voy a poder actualizar mi página web yo?', 'tpo' ), __( 'Sí. Te entrego tu página web para emprendedores funcionando y te explico cómo cambiar textos e imágenes, para que no dependas de nadie en lo básico.', 'tpo' ) ),
		),
		'web-con-estructura' => array(
			array( __( '¿Cuánto tarda la web con estructura?', 'tpo' ), __( 'Entre 20 y 24 días hábiles, contados desde que recibo todo el material. Lleva más tiempo que una web de una página porque hay más secciones para ordenar y conectar entre sí.', 'tpo' ) ),
			array( __( '¿Qué tengo que enviarte para empezar?', 'tpo' ), __( 'Cuando confirmamos el proyecto te mando por correo la lista de lo que necesito: los textos de cada sección, las imágenes y los datos básicos de la empresa. El desarrollo arranca cuando recibo ese material y el pago inicial.', 'tpo' ) ),
			array( __( '¿Vamos a poder actualizar la página web de la empresa nosotros?', 'tpo' ), __( 'Sí. Te entrego la página web para empresas funcionando y te explico cómo actualizar textos, imágenes y servicios, para que tu equipo la gestione sin depender de nadie en lo básico.', 'tpo' ) ),
		),
	);

	return $preguntas[ $clave ] ?? array();
}

/**
 * Página actual → clave de preguntas (por la dirección, que es fija).
 *
 * @return string Clave o vacío.
 */
function tpo_preguntas_pagina_actual() {
	if ( is_front_page() ) {
		return 'inicio';
	}
	if ( is_page( 'pagina-web-para-emprendedores' ) ) {
		return 'web-estrategica';
	}
	if ( is_page( 'pagina-web-para-empresas' ) ) {
		return 'web-con-estructura';
	}
	return '';
}

/**
 * Suma el nodo FAQPage al grafo de Rank Math en las páginas con preguntas frecuentes.
 *
 * @param array $datos Nodos del grafo de Rank Math.
 * @return array
 */
function tpo_schema_preguntas( $datos ) {
	$clave = tpo_preguntas_pagina_actual();
	if ( '' === $clave ) {
		return $datos;
	}

	$items = array();
	foreach ( tpo_preguntas( $clave ) as $par ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $par[0],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $par[1],
			),
		);
	}

	if ( $items ) {
		$datos['TPOPreguntas'] = array(
			'@type'      => 'FAQPage',
			'@id'        => get_permalink() . '#preguntas',
			'mainEntity' => $items,
		);
	}

	return $datos;
}
add_filter( 'rank_math/json_ld', 'tpo_schema_preguntas', 20 );
add_filter( 'tpo_seo_json_ld', 'tpo_schema_preguntas', 20 );
