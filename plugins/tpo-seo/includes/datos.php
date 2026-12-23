<?php
/**
 * Datos SEO de cada página: campos propios (con respaldo en los de Rank Math),
 * variables de plantilla y cálculo de título, descripción, canónica, robots e imagen.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Campos propios y su equivalente en Rank Math (respaldo de lectura: lo ya cargado no se pierde).
 *
 * @return array Clave corta => array( campo propio, campo de Rank Math ).
 */
function tpo_seo_campos() {
	return array(
		'titulo'      => array( '_tpo_seo_titulo', 'rank_math_title' ),
		'descripcion' => array( '_tpo_seo_descripcion', 'rank_math_description' ),
		'palabra'     => array( '_tpo_seo_palabra', 'rank_math_focus_keyword' ),
		'canonica'    => array( '_tpo_seo_canonica', 'rank_math_canonical_url' ),
		'imagen'      => array( '_tpo_seo_imagen', 'rank_math_facebook_image_id' ),
		'noindex'     => array( '_tpo_seo_noindex', 'rank_math_robots' ),
		'red_titulo'  => array( '_tpo_seo_red_titulo', 'rank_math_facebook_title' ),
		'red_desc'    => array( '_tpo_seo_red_desc', 'rank_math_facebook_description' ),
		'esquema'     => array( '_tpo_seo_esquema', 'rank_math_rich_snippet' ),
	);
}

/**
 * Registra los campos propios para que existan en la API REST (editor de bloques).
 */
function tpo_seo_registrar_campos() {
	$tipos = array(
		'titulo'      => 'string',
		'descripcion' => 'string',
		'palabra'     => 'string',
		'canonica'    => 'string',
		'imagen'      => 'string',
		'noindex'     => 'boolean',
		'red_titulo'  => 'string',
		'red_desc'    => 'string',
		'esquema'     => 'string',
	);

	foreach ( tpo_seo_campos() as $corta => $par ) {
		register_post_meta(
			'',
			$par[0],
			array(
				'type'          => $tipos[ $corta ],
				'single'        => true,
				// En la API solo lo leen quienes pueden editar: la palabra clave no queda a la vista de cualquiera.
				'show_in_rest'  => array(
					'prepare_callback' => static function ( $valor ) {
						return current_user_can( 'edit_posts' ) ? $valor : null;
					},
				),
				'auth_callback' => static function ( $permitido, $clave, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
}
add_action( 'init', 'tpo_seo_registrar_campos' );

/**
 * Valor de un campo SEO de una entrada: el propio o, si está vacío, el de Rank Math.
 *
 * @param int    $post_id ID de la entrada.
 * @param string $corta   Clave corta (titulo, descripcion, palabra, canonica, imagen, noindex).
 * @return mixed
 */
function tpo_seo_dato( $post_id, $corta ) {
	$campos = tpo_seo_campos();
	if ( ! $post_id || ! isset( $campos[ $corta ] ) ) {
		return '';
	}

	list( $propio, $ajeno ) = $campos[ $corta ];

	if ( metadata_exists( 'post', $post_id, $propio ) ) {
		return get_post_meta( $post_id, $propio, true );
	}

	$valor = get_post_meta( $post_id, $ajeno, true );

	// Rank Math a veces guarda la imagen social solo como dirección: se busca su ID.
	if ( 'imagen' === $corta && ! $valor ) {
		$url = (string) get_post_meta( $post_id, 'rank_math_facebook_image', true );
		if ( '' === $url ) {
			return 0;
		}
		$adjunto = attachment_url_to_postid( $url );

		// Si la imagen no está en la biblioteca (por ejemplo, una del tema) se usa la dirección.
		return $adjunto ? $adjunto : esc_url_raw( $url );
	}
	// Rank Math guarda los robots como lista; solo interesa si incluye noindex.
	if ( 'noindex' === $corta ) {
		return is_array( $valor ) && in_array( 'noindex', $valor, true );
	}
	// Rank Math guarda varias palabras clave separadas por coma: la principal es la primera.
	if ( 'palabra' === $corta && is_string( $valor ) ) {
		return trim( explode( ',', $valor )[0] );
	}

	return $valor;
}

/**
 * Reemplaza las variables de plantilla (%title%, %sep%, etc.).
 *
 * @param string $texto Texto con variables.
 * @param array  $extra Valores propios del contexto (title, term, name, search_query, excerpt).
 * @return string
 */
function tpo_seo_variables( $texto, $extra = array() ) {
	if ( false === strpos( (string) $texto, '%' ) ) {
		return trim( (string) $texto );
	}

	$pagina = max( 1, (int) get_query_var( 'paged' ), (int) get_query_var( 'page' ) );

	$valores = array_merge(
		array(
			'%sitename%'     => get_bloginfo( 'name' ),
			'%sitedesc%'     => get_bloginfo( 'description' ),
			'%sep%'          => (string) tpo_seo_ajuste( 'separador' ),
			'%page%'         => tpo_seo_texto_pagina( $pagina ),
			'%currentyear%'  => wp_date( 'Y' ),
			'%title%'        => '',
			'%term%'         => '',
			'%name%'         => '',
			'%search_query%' => get_search_query(),
			'%excerpt%'      => '',
		),
		$extra
	);

	$texto = strtr( (string) $texto, $valores );
	// Quita variables desconocidas, espacios dobles y separadores sueltos.
	$texto = preg_replace( '/%[a-z_]+%/', '', $texto );
	$texto = preg_replace( '/\s{2,}/', ' ', $texto );
	$sep   = preg_quote( (string) tpo_seo_ajuste( 'separador' ), '/' );
	$texto = preg_replace( '/^\s*' . $sep . '\s*|\s*' . $sep . '\s*$/u', '', $texto );

	return trim( $texto );
}

/**
 * Texto de paginación: «- Página 2 de 3» (vacío en la primera página).
 *
 * @param int $pagina Número de página actual.
 * @return string
 */
function tpo_seo_texto_pagina( $pagina ) {
	if ( $pagina < 2 ) {
		return '';
	}

	global $wp_query;
	$total = isset( $wp_query->max_num_pages ) ? (int) $wp_query->max_num_pages : 0;
	$texto = $total > 1
		/* translators: 1: página actual, 2: total de páginas. */
		? sprintf( __( 'Página %1$d de %2$d', 'tpo-seo' ), $pagina, $total )
		/* translators: %d: página actual. */
		: sprintf( __( 'Página %d', 'tpo-seo' ), $pagina );

	return tpo_seo_ajuste( 'separador' ) . ' ' . $texto;
}

/**
 * Primera imagen de la biblioteca que aparece en el contenido (respaldo para la imagen social).
 *
 * @param int $post_id ID de la entrada.
 * @return int|string ID del adjunto, dirección de la imagen o 0.
 */
function tpo_seo_primera_imagen( $post_id ) {
	$contenido = (string) get_post_field( 'post_content', $post_id );

	if ( preg_match( '/wp-image-(\d+)/', $contenido, $coincide ) ) {
		return (int) $coincide[1];
	}
	if ( preg_match( '/<img[^>]+src=["\']([^"\']+)["\']/i', $contenido, $coincide ) ) {
		$url     = $coincide[1];
		$adjunto = attachment_url_to_postid( preg_replace( '/-\d+x\d+(?=\.[a-z]+$)/i', '', $url ) );

		// Imagen fuera de la biblioteca (por ejemplo, del tema): se usa su dirección.
		return $adjunto ? $adjunto : esc_url_raw( $url );
	}

	return 0;
}

/**
 * ¿La entrada se presenta como artículo (fechas de publicación en las etiquetas)?
 *
 * @param int $post_id ID de la entrada.
 * @return bool
 */
function tpo_seo_es_articulo( $post_id ) {
	if ( 'post' === get_post_type( $post_id ) || 'article' === (string) tpo_seo_dato( $post_id, 'esquema' ) ) {
		return true;
	}

	// Rank Math guarda el esquema elegido en un campo por tipo (rank_math_schema_Article, etc.).
	foreach ( array( 'Article', 'BlogPosting', 'NewsArticle' ) as $tipo ) {
		if ( ! metadata_exists( 'post', $post_id, '_tpo_seo_esquema' ) && get_post_meta( $post_id, 'rank_math_schema_' . $tipo, true ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Resumen automático: extracto manual o el comienzo del contenido (155 caracteres).
 *
 * @param int $post_id ID de la entrada.
 * @return string
 */
function tpo_seo_resumen( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return '';
	}

	$texto = '' !== $post->post_excerpt ? $post->post_excerpt : $post->post_content;
	$texto = wp_strip_all_tags( strip_shortcodes( excerpt_remove_blocks( $texto ) ) );
	$texto = trim( preg_replace( '/\s+/u', ' ', $texto ) );

	if ( mb_strlen( $texto ) > 155 ) {
		$texto = rtrim( mb_substr( $texto, 0, 152 ), ' ,.;:' ) . '…';
	}

	return $texto;
}

/**
 * ID de la entrada que representa la vista actual (también portada y página del blog).
 *
 * @return int
 */
function tpo_seo_id_actual() {
	if ( is_front_page() && 'page' === get_option( 'show_on_front' ) ) {
		return (int) get_option( 'page_on_front' );
	}
	if ( is_home() && ! is_front_page() ) {
		return (int) get_option( 'page_for_posts' );
	}
	if ( is_singular() ) {
		return (int) get_queried_object_id();
	}

	return 0;
}

/**
 * Datos SEO de la vista actual. Se calculan una sola vez por petición.
 *
 * @return array title, description, canonical, noindex, image (ID o dirección), image_alt, type.
 */
function tpo_seo_contexto() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}

	$id     = tpo_seo_id_actual();
	$pagina = max( 1, (int) get_query_var( 'paged' ) );
	$datos  = array(
		'title'       => '',
		'description' => '',
		'canonical'   => '',
		'noindex'     => false,
		'image'       => 0,
		'image_alt'   => '',
		'type'        => 'website',
		'red_titulo'  => '',
		'red_desc'    => '',
	);

	if ( $id ) {
		$extra = array(
			'%title%'   => get_the_title( $id ),
			'%excerpt%' => tpo_seo_resumen( $id ),
		);

		$propio = (string) tpo_seo_dato( $id, 'titulo' );
		if ( '' !== $propio ) {
			$plantilla = $propio;
		} elseif ( is_front_page() ) {
			$plantilla = (string) tpo_seo_ajuste( 'titulo_inicio' );
		} elseif ( 'post' === get_post_type( $id ) ) {
			$plantilla = (string) tpo_seo_ajuste( 'titulo_entrada' );
		} else {
			$plantilla = (string) tpo_seo_ajuste( 'titulo_pagina' );
		}
		$datos['title'] = tpo_seo_variables( $plantilla, $extra );

		$descripcion          = (string) tpo_seo_dato( $id, 'descripcion' );
		$datos['description'] = tpo_seo_variables( '' !== $descripcion ? $descripcion : '%excerpt%', $extra );

		$canonica           = (string) tpo_seo_dato( $id, 'canonica' );
		$base               = is_front_page() ? home_url( '/' ) : get_permalink( $id );
		$datos['canonical'] = '' !== $canonica ? $canonica : $base;
		if ( $pagina > 1 && is_home() ) {
			$datos['canonical'] = get_pagenum_link( $pagina, false );
		}

		$red_titulo          = (string) tpo_seo_dato( $id, 'red_titulo' );
		$red_desc            = (string) tpo_seo_dato( $id, 'red_desc' );
		$datos['red_titulo'] = '' !== $red_titulo ? tpo_seo_variables( $red_titulo, $extra ) : '';
		$datos['red_desc']   = '' !== $red_desc ? tpo_seo_variables( $red_desc, $extra ) : '';

		$datos['noindex'] = (bool) tpo_seo_dato( $id, 'noindex' );
		$datos['type']    = ( is_front_page() || is_home() ) ? 'website' : 'article';

		$imagen = tpo_seo_dato( $id, 'imagen' );
		$imagen = is_numeric( $imagen ) ? absint( $imagen ) : (string) $imagen;
		if ( ! $imagen && ! is_home() ) {
			$imagen = (int) get_post_thumbnail_id( $id );
		}
		if ( ! $imagen && ! is_home() ) {
			$imagen = tpo_seo_primera_imagen( $id );
		}
		$datos['image']     = $imagen;
		$datos['image_alt'] = is_home() ? '' : (string) tpo_seo_dato( $id, 'palabra' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$termino              = get_queried_object();
		$datos['title']       = tpo_seo_variables( (string) tpo_seo_ajuste( 'titulo_categoria' ), array( '%term%' => $termino->name ) );
		$datos['description'] = wp_strip_all_tags( term_description( $termino ) );
		$datos['canonical']   = get_pagenum_link( $pagina, false );
		$datos['noindex']     = (bool) tpo_seo_ajuste( 'noindex_archivos' );
	} elseif ( is_author() ) {
		$autor            = get_queried_object();
		$datos['title']   = tpo_seo_variables( '%name% %sep% %sitename%', array( '%name%' => $autor ? $autor->display_name : '' ) );
		$datos['noindex'] = (bool) tpo_seo_ajuste( 'noindex_archivos' );
	} elseif ( is_date() ) {
		$datos['title']   = tpo_seo_variables( get_the_archive_title() . ' %sep% %sitename%' );
		$datos['noindex'] = (bool) tpo_seo_ajuste( 'noindex_archivos' );
	} elseif ( is_search() ) {
		$datos['title']   = tpo_seo_variables( '%search_query% %page% %sep% %sitename%' );
		$datos['noindex'] = true;
	} elseif ( is_404() ) {
		$datos['title']   = tpo_seo_variables( __( 'Página no encontrada', 'tpo-seo' ) . ' %sep% %sitename%' );
		$datos['noindex'] = true;
	} elseif ( is_home() ) {
		$datos['title']     = tpo_seo_variables( (string) tpo_seo_ajuste( 'titulo_inicio' ) );
		$datos['canonical'] = get_pagenum_link( $pagina, false );
	}

	// Imagen por defecto si no hay ninguna.
	if ( empty( $datos['image'] ) ) {
		$datos['image'] = absint( tpo_seo_ajuste( 'imagen_defecto' ) );
	}

	/**
	 * Permite ajustar los datos SEO de la vista actual.
	 *
	 * @param array $datos Datos calculados.
	 * @param int   $id    ID de la entrada (0 si es un archivo).
	 */
	$cache = (array) apply_filters( 'tpo_seo_contexto', $datos, $id );

	return $cache;
}
