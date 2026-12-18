<?php
/**
 * Title: Caso Urgencias de Baterías · Cierre
 * Slug: tpo/caso-urgencias-cierre
 * Categories: tpo-secciones
 * Description: Qué significa para un negocio local, con los botones al sitio y al presupuesto.
 *
 * @package TPO
 */

tpo_patron_cierre(
	array(
		'etiqueta' => __( 'Para tu negocio', 'tpo' ),
		'titulo'   => __( 'Lo que significa para un negocio local', 'tpo' ),
		'texto'    => __( 'Un negocio de servicios no necesita una web enorme: necesita que lo encuentren cuando alguien lo busca en su zona y que contactarlo sea fácil. Eso se logra con un estudio de palabras clave antes de diseñar, una página para cada búsqueda importante y un sitio rápido, que el dueño puede seguir editando sin depender de un constructor.', 'tpo' ),
		'texto_2'  => sprintf(
			/* translators: %s: URL del caso de estudio de tuprofesiononline.com. */
			__( 'Si te interesa la parte técnica, mirá también el <a href="%s">caso de estudio de mi propia web</a>.', 'tpo' ),
			esc_url( home_url( '/caso-de-estudio-wordpress/' ) )
		),
		'boton'    => __( 'Ver el código en GitHub', 'tpo' ),
		'url'      => 'https://github.com/Juan-Pablo-NOB/urgencias-de-baterias',
		'boton_2'  => __( 'Pedir un presupuesto de página web', 'tpo' ),
		'url_2'    => '/presupuesto-de-pagina-web/',
	)
);
