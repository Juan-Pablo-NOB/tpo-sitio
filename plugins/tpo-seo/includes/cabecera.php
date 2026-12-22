<?php
/**
 * Salida en el <head>: título del documento, robots, descripción, canónica,
 * Open Graph y Twitter. También la vista previa para comparar con Rank Math.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Datos de una imagen de la biblioteca para las etiquetas sociales.
 *
 * @param int|string $id  ID del adjunto o dirección de la imagen.
 * @param string     $alt Texto alternativo de respaldo.
 * @return array url, width, height, alt, type (vacío si no existe).
 */
function tpo_seo_datos_imagen( $id, $alt = '' ) {
	// Imagen fuera de la biblioteca (solo dirección): sin medidas.
	if ( is_string( $id ) && ! is_numeric( $id ) ) {
		return array(
			'url'    => $id,
			'width'  => '',
			'height' => '',
			'alt'    => $alt,
			'pie'    => '',
			'type'   => tpo_seo_tipo_imagen( $id, '' ),
		);
	}

	$id  = absint( $id );
	$src = $id ? wp_get_attachment_image_src( $id, 'full' ) : false;
	if ( ! $src ) {
		return array();
	}

	$alt_propio = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );

	return array(
		'url'    => $src[0],
		'width'  => (int) $src[1],
		'height' => (int) $src[2],
		'alt'    => '' !== $alt_propio ? $alt_propio : $alt,
		'pie'    => '' !== $alt_propio ? $alt_propio : trim( (string) wp_get_attachment_caption( $id ) ),
		'type'   => tpo_seo_tipo_imagen( $src[0], (string) get_post_mime_type( $id ) ),
	);
}

/**
 * Tipo MIME según la extensión del archivo (la biblioteca a veces guarda uno equivocado, p. ej. WebP como PNG).
 *
 * @param string $url     Dirección de la imagen.
 * @param string $defecto Tipo guardado en la biblioteca.
 * @return string
 */
function tpo_seo_tipo_imagen( $url, $defecto ) {
	$tipos = array(
		'webp' => 'image/webp',
		'avif' => 'image/avif',
		'png'  => 'image/png',
		'jpg'  => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'gif'  => 'image/gif',
	);
	$ext   = strtolower( (string) pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );

	return $tipos[ $ext ] ?? $defecto;
}

/**
 * Etiquetas meta de la vista actual, como lista de pares atributo => valor.
 *
 * @return array Lista de etiquetas: array( 'tag' => 'meta'|'link', 'attrs' => array ).
 */
function tpo_seo_etiquetas() {
	$c       = tpo_seo_contexto();
	$id      = tpo_seo_id_actual();
	$lista   = array();
	$agregar = static function ( $tag, $attrs ) use ( &$lista ) {
		$attrs = array_filter( $attrs, static fn( $v ) => '' !== (string) $v );
		if ( count( $attrs ) > 1 ) {
			$lista[] = array(
				'tag'   => $tag,
				'attrs' => $attrs,
			);
		}
	};

	$agregar(
		'meta',
		array(
			'name'    => 'description',
			'content' => $c['description'],
		)
	);
	if ( $c['canonical'] && ! $c['noindex'] ) {
		$agregar(
			'link',
			array(
				'rel'  => 'canonical',
				'href' => $c['canonical'],
			)
		);
	}

	// Open Graph.
	$og = array(
		'og:locale'      => get_locale(),
		'og:type'        => $c['type'],
		'og:title'       => '' !== $c['red_titulo'] ? $c['red_titulo'] : $c['title'],
		'og:description' => '' !== $c['red_desc'] ? $c['red_desc'] : $c['description'],
		'og:url'         => $c['canonical'],
		'og:site_name'   => get_bloginfo( 'name' ),
	);
	if ( $id && ! is_home() ) {
		$og['og:updated_time'] = get_post_modified_time( 'c', true, $id );
	}
	$imagen = tpo_seo_datos_imagen( $c['image'], (string) $c['image_alt'] );
	if ( $imagen ) {
		$og['og:image']            = $imagen['url'];
		$og['og:image:secure_url'] = $imagen['url'];
		$og['og:image:width']      = $imagen['width'];
		$og['og:image:height']     = $imagen['height'];
		$og['og:image:alt']        = $imagen['alt'];
		$og['og:image:type']       = $imagen['type'];
	}
	foreach ( $og as $propiedad => $valor ) {
		$agregar(
			'meta',
			array(
				'property' => $propiedad,
				'content'  => $valor,
			)
		);
	}

	// Datos de artículo: entradas del blog y páginas marcadas como artículo.
	if ( $id && ! is_home() && tpo_seo_es_articulo( $id ) ) {
		foreach ( (array) get_the_tags( $id ) as $etiqueta ) {
			if ( $etiqueta instanceof WP_Term ) {
				$agregar(
					'meta',
					array(
						'property' => 'article:tag',
						'content'  => $etiqueta->name,
					)
				);
			}
		}
		$categorias = get_the_category( $id );
		if ( $categorias ) {
			$agregar(
				'meta',
				array(
					'property' => 'article:section',
					'content'  => $categorias[0]->name,
				)
			);
		}
		$agregar(
			'meta',
			array(
				'property' => 'article:published_time',
				'content'  => get_post_time( 'c', true, $id ),
			)
		);
		$agregar(
			'meta',
			array(
				'property' => 'article:modified_time',
				'content'  => get_post_modified_time( 'c', true, $id ),
			)
		);
	}

	// Twitter (X).
	$tw = array(
		'twitter:card'        => 'summary_large_image',
		'twitter:title'       => $og['og:title'],
		'twitter:description' => $og['og:description'],
		'twitter:image'       => $imagen['url'] ?? '',
	);
	if ( $id && is_singular( 'post' ) ) {
		$autor = get_userdata( (int) get_post_field( 'post_author', $id ) );
		$texto = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) );
		$min   = max( 1, (int) ceil( count( preg_split( '/\s+/u', $texto, -1, PREG_SPLIT_NO_EMPTY ) ) / 200 ) );

		$tw['twitter:label1'] = __( 'Escrito por', 'tpo-seo' );
		$tw['twitter:data1']  = $autor ? $autor->display_name : '';
		$tw['twitter:label2'] = __( 'Tiempo de lectura', 'tpo-seo' );
		/* translators: %d: minutos de lectura. */
		$tw['twitter:data2'] = sprintf( _n( '%d minuto', '%d minutos', $min, 'tpo-seo' ), $min );
	}
	foreach ( $tw as $nombre => $valor ) {
		$agregar(
			'meta',
			array(
				'name'    => $nombre,
				'content' => $valor,
			)
		);
	}

	/**
	 * Permite agregar o quitar etiquetas.
	 *
	 * @param array $lista Etiquetas a imprimir.
	 */
	return (array) apply_filters( 'tpo_seo_etiquetas', $lista );
}

/**
 * Título del documento (<title>).
 *
 * @param string $titulo Título que calculó WordPress.
 * @return string
 */
function tpo_seo_titulo_documento( $titulo ) {
	$propio = tpo_seo_contexto()['title'];
	return '' !== $propio ? $propio : $titulo;
}

/**
 * Directivas de robots, con la API de WordPress (wp_robots).
 *
 * @param array $robots Directivas actuales.
 * @return array
 */
function tpo_seo_robots( $robots ) {
	if ( tpo_seo_contexto()['noindex'] ) {
		return array_merge(
			$robots,
			array(
				'noindex' => true,
				'follow'  => true,
			)
		);
	}

	unset( $robots['noindex'] );

	return array_merge(
		$robots,
		array(
			'index'             => true,
			'follow'            => true,
			'max-snippet'       => '-1',
			'max-video-preview' => '-1',
			'max-image-preview' => 'large',
		)
	);
}

/**
 * Imprime las etiquetas en el <head>.
 */
function tpo_seo_imprimir() {
	echo "\n<!-- TPO SEO -->\n";
	foreach ( tpo_seo_etiquetas() as $etiqueta ) {
		$html   = '';
		$es_url = in_array( $etiqueta['attrs']['property'] ?? $etiqueta['attrs']['name'] ?? '', array( 'og:url', 'og:image', 'og:image:secure_url', 'twitter:image' ), true );
		foreach ( $etiqueta['attrs'] as $atributo => $valor ) {
			$valor = ( 'href' === $atributo || ( 'content' === $atributo && $es_url ) ) ? esc_url( (string) $valor ) : esc_attr( (string) $valor );
			$html .= sprintf( ' %s="%s"', esc_attr( $atributo ), $valor );
		}
		printf( "<%s%s>\n", tag_escape( $etiqueta['tag'] ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributos escapados arriba.
	}
	echo "<!-- /TPO SEO -->\n";
}

/**
 * Engancha la salida solo cuando corresponde (sin Rank Math).
 */
function tpo_seo_enganchar_front() {
	if ( is_admin() || ! tpo_seo_activo_en_front() ) {
		return;
	}

	add_filter( 'pre_get_document_title', 'tpo_seo_titulo_documento', 20 );
	add_filter( 'wp_robots', 'tpo_seo_robots', 20 );
	// La canónica la imprime este plugin (con la URL propia si se cargó una).
	remove_action( 'wp_head', 'rel_canonical' );
	add_action( 'wp_head', 'tpo_seo_imprimir', 1 );
}
add_action( 'wp', 'tpo_seo_enganchar_front' );

/**
 * Vista previa para administradores: ?tpo_seo_vista=1 en cualquier página devuelve en JSON
 * lo que imprimiría este plugin, aunque Rank Math siga activo. Sirve para comparar antes del cambio.
 */
function tpo_seo_vista_previa() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo lectura, restringido a administradores.
	if ( ! isset( $_GET['tpo_seo_vista'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$c = tpo_seo_contexto();
	wp_send_json(
		array(
			'title'     => $c['title'],
			'robots'    => $c['noindex'] ? 'noindex, follow' : 'index, follow',
			'etiquetas' => tpo_seo_etiquetas(),
			'json_ld'   => tpo_seo_grafo(),
		)
	);
}
add_action( 'template_redirect', 'tpo_seo_vista_previa', 1 );
