<?php
/**
 * Datos estructurados (JSON-LD): un solo bloque @graph por página.
 *
 * Nodos base: Organization, WebSite, imagen principal, página (WebPage y variantes),
 * migas de pan, artículo del blog con su autor y los esquemas cargados en Rank Math
 * (rank_math_schema_*), que se leen tal cual. Otros códigos suman nodos con el filtro
 * tpo_seo_json_ld (mismas claves que usaba Rank Math: publisher, WebSite, WebPage, etc.).
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de página que se pueden elegir en la caja SEO.
 *
 * @return array Valor => etiqueta.
 */
function tpo_seo_tipos_pagina() {
	return array(
		''               => __( 'Automático', 'tpo-seo' ),
		'article'        => __( 'Artículo (caso de estudio, nota)', 'tpo-seo' ),
		'AboutPage'      => __( 'Página «Sobre mí»', 'tpo-seo' ),
		'ContactPage'    => __( 'Página de contacto', 'tpo-seo' ),
		'CollectionPage' => __( 'Listado (colección de contenidos)', 'tpo-seo' ),
	);
}

/**
 * Reemplaza las variables de los esquemas de Rank Math (%seo_title%, %date(...)%, etc.).
 *
 * @param mixed $valor   Valor del esquema (texto, lista u objeto).
 * @param int   $post_id ID de la entrada.
 * @return mixed
 */
function tpo_seo_variables_esquema( $valor, $post_id ) {
	if ( is_array( $valor ) ) {
		foreach ( $valor as $clave => $sub ) {
			$valor[ $clave ] = tpo_seo_variables_esquema( $sub, $post_id );
		}
		return $valor;
	}
	if ( ! is_string( $valor ) || false === strpos( $valor, '%' ) ) {
		return $valor;
	}

	$c     = tpo_seo_contexto();
	$autor = get_userdata( (int) get_post_field( 'post_author', $post_id ) );
	$cats  = get_the_category( $post_id );
	$tags  = wp_list_pluck( (array) get_the_tags( $post_id ), 'name' );

	// Fechas con formato propio: %date(Y-m-d)% y %modified(Y-m-d)%.
	$valor = preg_replace_callback(
		'/%(date|modified)\(([^)]+)\)%/',
		static function ( $m ) use ( $post_id ) {
			$formato = str_replace( 'T', '\T', $m[2] );
			return 'date' === $m[1] ? get_post_time( $formato, true, $post_id ) : get_post_modified_time( $formato, true, $post_id );
		},
		$valor
	);

	$valor = strtr(
		$valor,
		array(
			'%seo_title%'              => $c['title'],
			'%seo_description%'        => $c['description'],
			'%title%'                  => get_the_title( $post_id ),
			'%excerpt%'                => tpo_seo_resumen( $post_id ),
			'%url%'                    => (string) get_permalink( $post_id ),
			'%name%'                   => $autor ? $autor->display_name : '',
			'%keywords%'               => (string) tpo_seo_dato( $post_id, 'palabra' ),
			'%focuskw%'                => (string) tpo_seo_dato( $post_id, 'palabra' ),
			'%primary_taxonomy_terms%' => $cats ? $cats[0]->name : '',
			'%categories%'             => implode( ', ', wp_list_pluck( $cats, 'name' ) ),
			'%tags%'                   => implode( ', ', array_filter( $tags ) ),
			'%sitename%'               => get_bloginfo( 'name' ),
			'%post_thumbnail%'         => (string) get_the_post_thumbnail_url( $post_id, 'full' ),
		)
	);

	return trim( preg_replace( '/%[a-z_]+%/', '', $valor ) );
}

/**
 * Quita los valores vacíos de un nodo (recursivo), para no publicar propiedades sin datos.
 *
 * @param array $nodo Nodo.
 * @return array
 */
function tpo_seo_limpiar_nodo( $nodo ) {
	foreach ( $nodo as $clave => $valor ) {
		if ( is_array( $valor ) ) {
			$valor          = tpo_seo_limpiar_nodo( $valor );
			$nodo[ $clave ] = $valor;
			// Un objeto que solo conserva su @type no aporta nada.
			if ( array() === $valor || ( 1 === count( $valor ) && isset( $valor['@type'] ) ) ) {
				unset( $nodo[ $clave ] );
			}
		} elseif ( '' === $valor || null === $valor ) {
			unset( $nodo[ $clave ] );
		}
	}

	return $nodo;
}

/**
 * Esquemas cargados a mano (propios o, si no se copiaron, los de Rank Math), ya convertidos.
 *
 * @param int    $post_id ID de la entrada.
 * @param string $pagina  @id del nodo de la página.
 * @param string $imagen  @id de la imagen principal (vacío si no hay).
 * @return array Nodos con su clave (schema-ID).
 */
function tpo_seo_esquemas_cargados( $post_id, $pagina, $imagen ) {
	global $wpdb;

	$nodos = array();
	$filas = array();

	// Primero los esquemas propios (copiados de Rank Math); si no hay, los de Rank Math.
	$propios = get_post_meta( $post_id, '_tpo_seo_esquemas', true );
	if ( is_array( $propios ) && $propios ) {
		foreach ( $propios as $esquema ) {
			$filas[] = (object) array(
				'clave' => (string) ( $esquema['tpo_id'] ?? '' ),
				'valor' => $esquema,
			);
		}
	} else {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- lectura puntual por página; los campos son de Rank Math.
		$rm = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s",
				$post_id,
				$wpdb->esc_like( 'rank_math_schema_' ) . '%'
			)
		);
		foreach ( (array) $rm as $fila ) {
			$filas[] = (object) array(
				'clave' => 'schema-' . (int) $fila->meta_id,
				'valor' => $fila->meta_value,
			);
		}
	}

	foreach ( (array) $filas as $fila ) {
		$esquema = maybe_unserialize( $fila->valor );
		if ( ! is_array( $esquema ) || empty( $esquema['@type'] ) ) {
			continue;
		}
		unset( $esquema['metadata'], $esquema['tpo_id'] );

		$esquema = tpo_seo_variables_esquema( $esquema, $post_id );

		// La imagen de la entrada se referencia por su @id, como el resto del grafo.
		if ( isset( $esquema['image'] ) && is_array( $esquema['image'] ) ) {
			$esquema['image'] = $imagen ? array( '@id' => $imagen ) : null;
		}

		$tipos = (array) $esquema['@type'];
		if ( ! isset( $esquema['image'] ) && $imagen ) {
			$esquema['image'] = array( '@id' => $imagen );
		}
		if ( array_intersect( $tipos, array( 'Article', 'BlogPosting', 'NewsArticle' ) ) ) {
			$esquema['name']       = $esquema['headline'] ?? '';
			$esquema['isPartOf']   = array( '@id' => $pagina );
			$esquema['publisher']  = array( '@id' => home_url( '/' ) . '#organization' );
			$esquema['inLanguage'] = get_bloginfo( 'language' );
			if ( isset( $esquema['author'] ) && is_array( $esquema['author'] ) ) {
				$esquema['author'] = tpo_seo_referencia_autor( (int) get_post_field( 'post_author', $post_id ) );
			}
		}

		$clave                       = '' !== $fila->clave ? $fila->clave : 'schema-' . count( $nodos );
		$esquema['@id']              = get_permalink( $post_id ) . '#' . $clave;
		$esquema['mainEntityOfPage'] = array( '@id' => $pagina );

		$nodos[ $clave ] = tpo_seo_limpiar_nodo( $esquema );
	}

	return $nodos;
}

/**
 * Referencia al autor (persona) para usar dentro de otro nodo.
 *
 * @param int $user_id ID del usuario.
 * @return array Referencia con @id y nombre.
 */
function tpo_seo_referencia_autor( $user_id ) {
	$autor = get_userdata( $user_id );

	return array(
		'@id'  => tpo_seo_id_autor( $user_id ),
		'name' => $autor ? $autor->display_name : '',
	);
}

/**
 * Nodo Person del autor.
 *
 * @param int $user_id ID del usuario.
 * @return array|null
 */
function tpo_seo_nodo_autor( $user_id ) {
	$autor = get_userdata( $user_id );
	if ( ! $autor ) {
		return null;
	}

	return array(
		'@type'    => 'Person',
		'@id'      => tpo_seo_id_autor( $user_id ),
		'name'     => $autor->display_name,
		'url'      => $autor->user_url ? $autor->user_url : home_url( '/' ),
		'worksFor' => array( '@id' => home_url( '/' ) . '#organization' ),
	);
}

/**
 * Identificador (@id) del nodo Person de un autor.
 *
 * @param int $user_id ID del usuario.
 * @return string
 */
function tpo_seo_id_autor( $user_id ) {
	/**
	 * Permite unificar el autor con otro nodo Person (por ejemplo, el fundador).
	 *
	 * @param string $id      @id por defecto.
	 * @param int    $user_id ID del usuario.
	 */
	return (string) apply_filters( 'tpo_seo_id_autor', home_url( '/' ) . '#autor-' . $user_id, $user_id );
}

/**
 * Arma el grafo de la vista actual.
 *
 * @return array Nodos con clave (publisher, WebSite, primaryImage, WebPage, BreadcrumbList, richSnippet...).
 */
function tpo_seo_grafo() {
	$inicio = home_url( '/' );
	$idioma = get_bloginfo( 'language' );
	$c      = tpo_seo_contexto();
	$id     = tpo_seo_id_actual();
	$datos  = array();

	// Organización.
	$logo               = absint( tpo_seo_ajuste( 'logo' ) );
	$logo_src           = $logo ? wp_get_attachment_image_src( $logo, 'full' ) : false;
	$datos['publisher'] = array(
		'@type'  => 'Organization',
		'@id'    => $inicio . '#organization',
		'name'   => (string) tpo_seo_ajuste( 'organizacion' ),
		'url'    => $inicio,
		'sameAs' => array_values( array_filter( array_map( 'trim', explode( "\n", (string) tpo_seo_ajuste( 'perfiles' ) ) ) ) ),
		'logo'   => $logo_src ? array(
			'@type'      => 'ImageObject',
			'@id'        => $inicio . '#logo',
			'url'        => $logo_src[0],
			'contentUrl' => $logo_src[0],
			'caption'    => (string) tpo_seo_ajuste( 'organizacion' ),
			'inLanguage' => $idioma,
			'width'      => (string) $logo_src[1],
			'height'     => (string) $logo_src[2],
		) : null,
	);

	// Sitio.
	$datos['WebSite'] = array(
		'@type'      => 'WebSite',
		'@id'        => $inicio . '#website',
		'url'        => $inicio,
		'name'       => get_bloginfo( 'name' ),
		'publisher'  => array( '@id' => $inicio . '#organization' ),
		'inLanguage' => $idioma,
	);

	// Los archivos noindex, las búsquedas y el 404 solo llevan los nodos del sitio.
	if ( ! $id ) {
		return tpo_seo_filtrar_grafo( $datos );
	}

	$url    = $c['canonical'] ? $c['canonical'] : ( $id ? get_permalink( $id ) : $inicio );
	$pagina = $url . '#webpage';

	// Imagen principal.
	$imagen_id = '';
	$imagen    = tpo_seo_datos_imagen( tpo_seo_imagen_principal( $id, $c['image'] ), '' );
	if ( $imagen && ! is_home() ) {
		$imagen_id             = $imagen['url'];
		$datos['primaryImage'] = array(
			'@type'      => 'ImageObject',
			'@id'        => $imagen['url'],
			'url'        => $imagen['url'],
			'width'      => (string) $imagen['width'],
			'height'     => (string) $imagen['height'],
			'caption'    => $imagen['pie'],
			'inLanguage' => $idioma,
		);
	}

	// Tipo de página.
	$tipo = 'WebPage';
	if ( is_home() ) {
		$tipo = 'CollectionPage';
	} elseif ( $id ) {
		$elegido = (string) tpo_seo_dato( $id, 'esquema' );
		if ( in_array( $elegido, array( 'AboutPage', 'ContactPage', 'CollectionPage' ), true ) ) {
			$tipo = $elegido;
		}
	}

	$datos['WebPage'] = array(
		'@type'              => $tipo,
		'@id'                => $pagina,
		'url'                => $url,
		'name'               => $c['title'],
		'datePublished'      => $id && ! is_home() ? get_post_time( 'c', true, $id ) : '',
		'dateModified'       => $id && ! is_home() ? get_post_modified_time( 'c', true, $id ) : '',
		'about'              => is_front_page() ? array( '@id' => $inicio . '#organization' ) : null,
		'isPartOf'           => array( '@id' => $inicio . '#website' ),
		'primaryImageOfPage' => $imagen_id ? array( '@id' => $imagen_id ) : null,
		'inLanguage'         => $idioma,
	);

	// Migas de pan (no en la portada).
	if ( ! is_front_page() ) {
		$migas = tpo_seo_migas();
		if ( count( $migas ) > 1 ) {
			$items = array();
			foreach ( $migas as $posicion => $miga ) {
				$items[] = array(
					'@type'    => 'ListItem',
					'position' => $posicion + 1,
					'item'     => array(
						'@id'  => $miga['url'],
						'name' => $miga['nombre'],
					),
				);
			}
			$datos['BreadcrumbList']        = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => $items,
			);
			$datos['WebPage']['breadcrumb'] = array( '@id' => $url . '#breadcrumb' );
		}
	}

	if ( $id && ! is_home() ) {
		$cargados = tpo_seo_esquemas_cargados( $id, $pagina, $imagen_id );

		$tiene_articulo = false;
		foreach ( $cargados as $nodo ) {
			if ( array_intersect( (array) $nodo['@type'], array( 'Article', 'BlogPosting', 'NewsArticle' ) ) ) {
				$tiene_articulo = true;
			}
		}

		if ( ! $tiene_articulo && ( is_singular( 'post' ) || 'article' === (string) tpo_seo_dato( $id, 'esquema' ) ) ) {
			$cats                 = get_the_category( $id );
			$datos['richSnippet'] = array(
				'@type'            => is_singular( 'post' ) ? 'BlogPosting' : 'Article',
				'@id'              => $url . '#richSnippet',
				'headline'         => $c['title'],
				'keywords'         => (string) tpo_seo_dato( $id, 'palabra' ),
				'datePublished'    => get_post_time( 'c', true, $id ),
				'dateModified'     => get_post_modified_time( 'c', true, $id ),
				'articleSection'   => $cats ? implode( ', ', wp_list_pluck( $cats, 'name' ) ) : '',
				'author'           => tpo_seo_referencia_autor( (int) get_post_field( 'post_author', $id ) ),
				'publisher'        => array( '@id' => $inicio . '#organization' ),
				'description'      => $c['description'],
				'name'             => $c['title'],
				'isPartOf'         => array( '@id' => $pagina ),
				'image'            => $imagen_id ? array( '@id' => $imagen_id ) : null,
				'inLanguage'       => $idioma,
				'mainEntityOfPage' => array( '@id' => $pagina ),
			);
		}

		if ( $tiene_articulo || isset( $datos['richSnippet'] ) ) {
			$datos['autor'] = tpo_seo_nodo_autor( (int) get_post_field( 'post_author', $id ) );
		}

		$datos = array_merge( $datos, $cargados );
	}

	return tpo_seo_filtrar_grafo( $datos );
}

/**
 * Imagen principal de la página para los datos estructurados:
 * destacada, primera del contenido o, por último, la imagen para redes.
 *
 * @param int        $id    ID de la entrada (0 en archivos).
 * @param int|string $redes Imagen para redes ya calculada.
 * @return int|string
 */
function tpo_seo_imagen_principal( $id, $redes ) {
	if ( $id && ! is_home() ) {
		$destacada = (int) get_post_thumbnail_id( $id );
		if ( $destacada ) {
			return $destacada;
		}
		$contenido = tpo_seo_primera_imagen( $id );
		if ( $contenido ) {
			return $contenido;
		}
	}

	return $redes;
}

/**
 * Une un nodo FAQPage suelto con el de la página (un solo nodo WebPage + FAQPage, como antes).
 *
 * @param array $datos Nodos con clave.
 * @return array
 */
function tpo_seo_unir_preguntas( $datos ) {
	if ( empty( $datos['WebPage'] ) ) {
		return $datos;
	}
	foreach ( $datos as $clave => $nodo ) {
		if ( 'WebPage' === $clave || ! is_array( $nodo ) || 'FAQPage' !== ( $nodo['@type'] ?? '' ) || empty( $nodo['mainEntity'] ) ) {
			continue;
		}
		$tipos                          = array_values( array_unique( array_merge( (array) $datos['WebPage']['@type'], array( 'FAQPage' ) ) ) );
		$datos['WebPage']['@type']      = 1 === count( $tipos ) ? $tipos[0] : $tipos;
		$datos['WebPage']['mainEntity'] = $nodo['mainEntity'];
		unset( $datos[ $clave ] );
	}

	return $datos;
}

/**
 * Aplica el filtro público y limpia los nodos vacíos.
 *
 * @param array $datos Nodos.
 * @return array
 */
function tpo_seo_filtrar_grafo( $datos ) {
	/**
	 * Nodos del grafo antes de imprimirlo. Mismas claves que usaba Rank Math
	 * (publisher, WebSite, WebPage, richSnippet...), para que el código existente siga sirviendo.
	 *
	 * @param array $datos Nodos con clave.
	 */
	$datos = tpo_seo_unir_preguntas( (array) apply_filters( 'tpo_seo_json_ld', $datos ) );

	return array_values( array_filter( array_map( static fn( $n ) => is_array( $n ) ? tpo_seo_limpiar_nodo( $n ) : null, $datos ) ) );
}

/**
 * Migas de pan de la vista actual: Inicio › (Blog) › (páginas madre) › página.
 *
 * @return array Lista de array( 'nombre' => ..., 'url' => ... ).
 */
function tpo_seo_migas() {
	$migas = array(
		array(
			'nombre' => __( 'Inicio', 'tpo-seo' ),
			'url'    => home_url( '/' ),
		),
	);
	$id    = tpo_seo_id_actual();
	$blog  = (int) get_option( 'page_for_posts' );

	if ( is_singular( 'post' ) && $blog ) {
		$migas[] = array(
			'nombre' => get_the_title( $blog ),
			'url'    => get_permalink( $blog ),
		);
	}
	if ( $id && ! is_front_page() ) {
		foreach ( array_reverse( get_post_ancestors( $id ) ) as $madre ) {
			$migas[] = array(
				'nombre' => get_the_title( $madre ),
				'url'    => get_permalink( $madre ),
			);
		}
		$migas[] = array(
			'nombre' => get_the_title( $id ),
			'url'    => get_permalink( $id ),
		);
	}

	/**
	 * Permite ajustar las migas de pan.
	 *
	 * @param array $migas Lista de migas.
	 */
	return (array) apply_filters( 'tpo_seo_migas', $migas );
}

/**
 * Imprime el bloque JSON-LD.
 */
function tpo_seo_imprimir_esquema() {
	$grafo = tpo_seo_grafo();
	if ( ! $grafo ) {
		return;
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $grafo,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
		)
	);
}

/**
 * Engancha la salida cuando corresponde (sin Rank Math).
 */
function tpo_seo_enganchar_esquema() {
	if ( is_admin() || ! tpo_seo_activo_en_front() ) {
		return;
	}
	add_action( 'wp_head', 'tpo_seo_imprimir_esquema', 2 );
}
add_action( 'wp', 'tpo_seo_enganchar_esquema' );
