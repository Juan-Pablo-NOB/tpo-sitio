<?php
/**
 * Title: Cierre · ¿Hablamos?
 * Slug: tpo/cierre
 * Categories: tpo-secciones, call-to-action
 * Description: Sección final en negro con llamado a escribir por WhatsApp. Va al final de cada página.
 *
 * @package TPO
 */

tpo_patron_cierre(
	array(
		'nota' => sprintf(
			/* translators: %s: URL de la página de presupuesto. */
			__( 'Si preferís contarme tu proyecto por escrito, también podés <a href="%s">pedir un presupuesto de página web</a>.', 'tpo' ),
			esc_url( home_url( '/presupuesto-de-pagina-web/' ) )
		),
	)
);
