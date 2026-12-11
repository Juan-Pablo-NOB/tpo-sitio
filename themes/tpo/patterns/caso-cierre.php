<?php
/**
 * Title: Caso de estudio · Cierre
 * Slug: tpo/caso-cierre
 * Categories: tpo-secciones
 * Description: Qué significa para un proyecto, con los botones a GitHub y al presupuesto.
 *
 * @package TPO
 */

tpo_patron_cierre(
	array(
		'etiqueta' => __( 'Para tu proyecto', 'tpo' ),
		'titulo'   => __( 'Lo que significa para un proyecto', 'tpo' ),
		'texto'    => __( 'Para quien contrata, una web hecha así es más rápida, más segura y más fácil de mantener, y no queda atada a un constructor. Para quien busca un desarrollador WordPress, el código está a la vista: es la forma más directa de ver cómo trabajo.', 'tpo' ),
		'texto_2'  => sprintf(
			/* translators: %s: URL de la página web para empresas. */
			__( 'Si tu negocio necesita una web con varias secciones como esta, mirá la <a href="%s">página web para empresas</a>.', 'tpo' ),
			esc_url( home_url( '/pagina-web-para-empresas/' ) )
		),
		'boton'    => __( 'Ver el código en GitHub', 'tpo' ),
		'url'      => 'https://github.com/Juan-Pablo-NOB/tpo-sitio',
		'boton_2'  => __( 'Pedir un presupuesto de página web', 'tpo' ),
		'url_2'    => '/presupuesto-de-pagina-web/',
	)
);
