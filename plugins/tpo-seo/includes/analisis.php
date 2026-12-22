<?php
/**
 * Análisis SEO: controles por página, columna en los listados, pantalla «Salud SEO»
 * (Herramientas) y aviso en el Escritorio.
 *
 * Los mismos controles se ven en vivo en la caja SEO del editor (assets/analisis.js).
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pasa un texto a minúsculas y sin acentos, para comparar palabras clave.
 *
 * @param string $texto Texto.
 * @return string
 */
function tpo_seo_normalizar( $texto ) {
	return mb_strtolower( remove_accents( wp_strip_all_tags( (string) $texto ) ) );
}

/**
 * H1 real: el del contenido si lo hay; en las entradas, el título (lo imprime la plantilla).
 * En las páginas sin H1 en el contenido, el H1 sale de la plantilla del tema y no se puede leer: devuelve null.
 *
 * @param WP_Post $post Entrada.
 * @return string|null
 */
function tpo_seo_h1( $post ) {
	if ( preg_match( '/<h1[^>]*>(.*?)<\/h1>/is', (string) $post->post_content, $m ) ) {
		return wp_strip_all_tags( $m[1] );
	}

	return 'post' === $post->post_type ? get_the_title( $post ) : null;
}

/**
 * Texto del primer párrafo (sin contar títulos).
 *
 * @param string $html  Contenido.
 * @param string $texto Texto plano de respaldo.
 * @return string
 */
function tpo_seo_primer_parrafo( $html, $texto ) {
	if ( preg_match( '/<p[^>]*>(.*?)<\/p>/is', $html, $m ) ) {
		$parrafo = trim( wp_strip_all_tags( $m[1] ) );
		if ( '' !== $parrafo ) {
			return $parrafo;
		}
	}

	return mb_substr( $texto, 0, 300 );
}

/**
 * Controles SEO de una entrada o página.
 *
 * @param int $post_id ID de la entrada.
 * @return array Lista de array( 'estado' => ok|aviso|error|info, 'texto' => ... ).
 */
function tpo_seo_analizar( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return array();
	}

	$c         = array();
	$agregar   = static function ( $estado, $texto ) use ( &$c ) {
		$c[] = array(
			'estado' => $estado,
			'texto'  => $texto,
		);
	};
	$sitio     = get_bloginfo( 'name' );
	$sep       = (string) tpo_seo_ajuste( 'separador' );
	$extra     = array(
		'%title%'    => get_the_title( $post ),
		'%sitename%' => $sitio,
		'%sep%'      => $sep,
	);
	$propio    = (string) tpo_seo_dato( $post_id, 'titulo' );
	$plantilla = 'post' === $post->post_type ? tpo_seo_ajuste( 'titulo_entrada' ) : tpo_seo_ajuste( 'titulo_pagina' );
	$titulo    = tpo_seo_variables( '' !== $propio ? $propio : (string) $plantilla, $extra );
	$desc      = tpo_seo_variables( (string) tpo_seo_dato( $post_id, 'descripcion' ), $extra );
	$palabra   = trim( (string) tpo_seo_dato( $post_id, 'palabra' ) );
	$html      = (string) $post->post_content;
	$texto     = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( excerpt_remove_blocks( strip_shortcodes( $html ) ) ) ) );
	$palabras  = '' === $texto ? 0 : count( preg_split( '/\s+/u', $texto ) );
	$es_post   = 'post' === $post->post_type;

	if ( tpo_seo_dato( $post_id, 'noindex' ) ) {
		// Fuera de Google: no tiene sentido pedirle título, descripción ni palabra clave.
		$agregar( 'info', __( 'Está marcada como noindex: no aparece en Google, así que no se analiza.', 'tpo-seo' ) );
		return $c;
	}

	// Título.
	$largo = mb_strlen( $titulo );
	if ( '' === $propio ) {
		$agregar( 'aviso', __( 'Sin título SEO propio: se usa la plantilla.', 'tpo-seo' ) );
	} elseif ( $largo > 60 ) {
		/* translators: %d: caracteres. */
		$agregar( 'aviso', sprintf( __( 'Título largo (%d caracteres): Google lo corta después de unos 60.', 'tpo-seo' ), $largo ) );
	} else {
		$agregar( 'ok', __( 'Título SEO con buen largo.', 'tpo-seo' ) );
	}

	// Descripción.
	$largo = mb_strlen( $desc );
	if ( 0 === $largo ) {
		$agregar( 'error', __( 'Falta la descripción: Google inventa una con el texto de la página.', 'tpo-seo' ) );
	} elseif ( $largo > 160 ) {
		/* translators: %d: caracteres. */
		$agregar( 'aviso', sprintf( __( 'Descripción larga (%d caracteres): conviene dejarla en 155.', 'tpo-seo' ), $largo ) );
	} elseif ( $largo < 70 ) {
		/* translators: %d: caracteres. */
		$agregar( 'aviso', sprintf( __( 'Descripción corta (%d caracteres): aprovechá hasta 155.', 'tpo-seo' ), $largo ) );
	} else {
		$agregar( 'ok', __( 'Descripción con buen largo.', 'tpo-seo' ) );
	}

	// Palabra clave.
	if ( '' === $palabra ) {
		$agregar( 'aviso', __( 'Sin palabra clave principal: definí la búsqueda a la que apunta la página.', 'tpo-seo' ) );
	} else {
		$clave = tpo_seo_normalizar( $palabra );
		// El título SEO y la descripción son lo que muestra Google: si falta la palabra, es un error.
		// La URL, el H1 y el primer párrafo suman, pero son un aviso.
		$lugares = array(
			__( 'el título SEO', 'tpo-seo' )  => array( tpo_seo_normalizar( $titulo ), 'error' ),
			__( 'la descripción', 'tpo-seo' ) => array( tpo_seo_normalizar( $desc ), 'error' ),
		);
		if ( (int) get_option( 'page_on_front' ) !== $post_id ) {
			$lugares[ __( 'la dirección (URL)', 'tpo-seo' ) ] = array( str_replace( '-', ' ', tpo_seo_normalizar( urldecode( $post->post_name ) ) ), 'aviso' );
		}
		$h1 = tpo_seo_h1( $post );
		if ( null !== $h1 ) {
			$lugares[ __( 'el título de la página (H1)', 'tpo-seo' ) ] = array( tpo_seo_normalizar( $h1 ), 'aviso' );
		}
		if ( $palabras ) {
			$lugares[ __( 'el primer párrafo', 'tpo-seo' ) ] = array( tpo_seo_normalizar( tpo_seo_primer_parrafo( $html, $texto ) ), 'aviso' );
		}
		foreach ( $lugares as $lugar => $dato ) {
			$esta = false !== strpos( $dato[0], $clave );
			/* translators: %s: lugar de la página. */
			$agregar( $esta ? 'ok' : $dato[1], sprintf( $esta ? __( 'La palabra clave está en %s.', 'tpo-seo' ) : __( 'La palabra clave no está en %s.', 'tpo-seo' ), $lugar ) );
		}
	}

	// Contenido (las páginas armadas con plantillas del tema no tienen texto en el editor).
	if ( ! $palabras ) {
		$agregar( 'info', __( 'El contenido sale de una plantilla del tema: no se analiza el texto.', 'tpo-seo' ) );
		return $c;
	}

	if ( $es_post && $palabras < 300 ) {
		/* translators: %d: palabras. */
		$agregar( 'error', sprintf( __( 'Texto muy corto (%d palabras): apuntá a 600 o más.', 'tpo-seo' ), $palabras ) );
	} elseif ( $es_post && $palabras < 600 ) {
		/* translators: %d: palabras. */
		$agregar( 'aviso', sprintf( __( 'Texto algo corto (%d palabras): 600 o más suele posicionar mejor.', 'tpo-seo' ), $palabras ) );
	} else {
		/* translators: %d: palabras. */
		$agregar( 'ok', sprintf( __( 'Largo del texto: %d palabras.', 'tpo-seo' ), $palabras ) );
	}

	$h2 = preg_match_all( '/<h2[\s>]/i', $html );
	if ( $es_post && ! $h2 ) {
		$agregar( 'aviso', __( 'Sin subtítulos H2: ordenan el texto para el lector y para Google.', 'tpo-seo' ) );
	} elseif ( $h2 ) {
		/* translators: %d: cantidad. */
		$agregar( 'ok', sprintf( _n( '%d subtítulo H2.', '%d subtítulos H2.', $h2, 'tpo-seo' ), $h2 ) );
	}

	$host     = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	$internos = 0;
	$externos = 0;
	preg_match_all( '/<a\s[^>]*href=["\']([^"\']+)["\']/i', $html, $enlaces );
	foreach ( $enlaces[1] as $href ) {
		if ( 0 === strpos( $href, '#' ) || 0 === strpos( $href, 'mailto:' ) || 0 === strpos( $href, 'tel:' ) ) {
			continue;
		}
		$destino = wp_parse_url( $href, PHP_URL_HOST );
		if ( ! $destino || $destino === $host ) {
			++$internos;
		} else {
			++$externos;
		}
	}
	/* translators: %d: cantidad. */
	$agregar( $internos ? 'ok' : 'aviso', $internos ? sprintf( _n( '%d enlace interno.', '%d enlaces internos.', $internos, 'tpo-seo' ), $internos ) : __( 'Sin enlaces internos: enlazá a tus servicios o a otras entradas.', 'tpo-seo' ) );
	/* translators: %d: cantidad. */
	$agregar( $externos ? 'ok' : 'info', $externos ? sprintf( _n( '%d enlace externo.', '%d enlaces externos.', $externos, 'tpo-seo' ), $externos ) : __( 'Sin enlaces externos (opcional: una fuente confiable suma).', 'tpo-seo' ) );

	preg_match_all( '/<img\s[^>]*>/i', $html, $imagenes );
	$sin_alt = 0;
	foreach ( $imagenes[0] as $img ) {
		if ( ! preg_match( '/\salt=["\'][^"\']+["\']/i', $img ) ) {
			++$sin_alt;
		}
	}
	if ( $sin_alt ) {
		/* translators: %d: cantidad. */
		$agregar( 'error', sprintf( _n( '%d imagen sin texto alternativo.', '%d imágenes sin texto alternativo.', $sin_alt, 'tpo-seo' ), $sin_alt ) );
	} elseif ( $imagenes[0] ) {
		$agregar( 'ok', __( 'Todas las imágenes tienen texto alternativo.', 'tpo-seo' ) );
	}

	if ( $es_post && ! has_post_thumbnail( $post ) && ! tpo_seo_dato( $post_id, 'imagen' ) ) {
		$agregar( 'aviso', __( 'Sin imagen destacada: se usa la imagen por defecto al compartir.', 'tpo-seo' ) );
	}

	return $c;
}

/**
 * Estado general de una lista de controles: el peor que aparezca.
 *
 * @param array $controles Controles.
 * @return string error|aviso|ok
 */
function tpo_seo_estado_general( $controles ) {
	$estados = wp_list_pluck( $controles, 'estado' );
	if ( in_array( 'error', $estados, true ) ) {
		return 'error';
	}
	return in_array( 'aviso', $estados, true ) ? 'aviso' : 'ok';
}

/**
 * Columna «SEO» en los listados de entradas y páginas.
 *
 * @param array $columnas Columnas.
 * @return array
 */
function tpo_seo_columna( $columnas ) {
	$columnas['tpo_seo'] = __( 'SEO', 'tpo-seo' );
	return $columnas;
}

/**
 * Contenido de la columna «SEO».
 *
 * @param string $columna Columna actual.
 * @param int    $post_id ID de la entrada.
 */
function tpo_seo_columna_contenido( $columna, $post_id ) {
	if ( 'tpo_seo' !== $columna ) {
		return;
	}

	$controles = tpo_seo_analizar( $post_id );
	$estado    = tpo_seo_estado_general( $controles );
	$problemas = array_filter( $controles, static fn( $x ) => in_array( $x['estado'], array( 'error', 'aviso' ), true ) );
	$textos    = array(
		'ok'    => __( 'Bien', 'tpo-seo' ),
		'aviso' => __( 'Mejorable', 'tpo-seo' ),
		'error' => __( 'Revisar', 'tpo-seo' ),
	);

	printf(
		'<span class="tpo-seo-punto tpo-seo-punto--%1$s" title="%2$s">%3$s</span>',
		esc_attr( $estado ),
		esc_attr( implode( "\n", wp_list_pluck( $problemas, 'texto' ) ) ),
		esc_html( $textos[ $estado ] )
	);
	if ( tpo_seo_dato( $post_id, 'noindex' ) ) {
		echo '<br><small>' . esc_html__( 'noindex', 'tpo-seo' ) . '</small>';
	}
}

/**
 * Registra la columna en los tipos de contenido públicos.
 */
function tpo_seo_registrar_columnas() {
	foreach ( tpo_seo_tipos() as $tipo ) {
		add_filter( "manage_{$tipo}_posts_columns", 'tpo_seo_columna' );
		add_action( "manage_{$tipo}_posts_custom_column", 'tpo_seo_columna_contenido', 10, 2 );
	}
}
add_action( 'admin_init', 'tpo_seo_registrar_columnas' );

/**
 * Estilos de la columna, la pantalla de salud y el aviso del Escritorio.
 */
function tpo_seo_estilos_admin() {
	wp_add_inline_style(
		'common',
		'.tpo-seo-punto{display:inline-flex;align-items:center;gap:6px;font-weight:600}' .
		'.tpo-seo-punto::before{content:"";width:10px;height:10px;border-radius:50%;background:currentColor}' .
		'.tpo-seo-punto--ok{color:#00733a}.tpo-seo-punto--aviso{color:#996800}.tpo-seo-punto--error{color:#b32d2e}' .
		'.column-tpo_seo{width:110px}'
	);
}
add_action( 'admin_enqueue_scripts', 'tpo_seo_estilos_admin' );

/**
 * Resumen de todo el sitio (en caché 12 horas; se borra al guardar contenido).
 *
 * @return array errores, avisos, filas, titulos_repetidos, descripciones_repetidas.
 */
function tpo_seo_resumen_sitio() {
	$resumen = get_transient( 'tpo_seo_salud' );
	// Si el plugin se actualizó, se vuelve a calcular con los criterios nuevos.
	if ( is_array( $resumen ) && TPO_SEO_VERSION === ( $resumen['version'] ?? '' ) ) {
		return $resumen;
	}

	$resumen = array(
		'errores'                 => 0,
		'avisos'                  => 0,
		'filas'                   => array(),
		'titulos_repetidos'       => array(),
		'descripciones_repetidas' => array(),
	);
	$titulos = array();
	$descs   = array();

	$ids = get_posts(
		array(
			'post_type'      => tpo_seo_tipos(),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);
	foreach ( $ids as $id ) {
		$id        = (int) $id;
		$controles = tpo_seo_analizar( $id );
		$problemas = array_values( array_filter( $controles, static fn( $x ) => in_array( $x['estado'], array( 'error', 'aviso' ), true ) ) );
		$estado    = tpo_seo_estado_general( $controles );

		if ( 'error' === $estado ) {
			++$resumen['errores'];
		} elseif ( 'aviso' === $estado ) {
			++$resumen['avisos'];
		}
		if ( $problemas ) {
			$resumen['filas'][] = array(
				'id'        => $id,
				'estado'    => $estado,
				'problemas' => wp_list_pluck( $problemas, 'texto' ),
			);
		}

		if ( ! tpo_seo_dato( $id, 'noindex' ) ) {
			$t               = tpo_seo_normalizar( (string) tpo_seo_dato( $id, 'titulo' ) );
			$d               = tpo_seo_normalizar( (string) tpo_seo_dato( $id, 'descripcion' ) );
			$titulos[ $t ][] = $id;
			$descs[ $d ][]   = $id;
		}
	}

	foreach ( array(
		'titulos_repetidos'       => $titulos,
		'descripciones_repetidas' => $descs,
	) as $clave => $grupo ) {
		foreach ( $grupo as $valor => $lista ) {
			if ( '' !== $valor && count( $lista ) > 1 ) {
				$resumen[ $clave ][] = $lista;
			}
		}
	}

	// Primero los errores.
	usort( $resumen['filas'], static fn( $a, $b ) => ( 'error' === $b['estado'] ) <=> ( 'error' === $a['estado'] ) );

	$resumen['version'] = TPO_SEO_VERSION;
	set_transient( 'tpo_seo_salud', $resumen, 12 * HOUR_IN_SECONDS );

	return $resumen;
}

/**
 * Borra el resumen al guardar o borrar contenido.
 */
function tpo_seo_borrar_salud() {
	delete_transient( 'tpo_seo_salud' );
}
add_action( 'save_post', 'tpo_seo_borrar_salud' );
add_action( 'deleted_post', 'tpo_seo_borrar_salud' );

/**
 * Página Herramientas → Salud SEO.
 */
function tpo_seo_menu_salud() {
	add_management_page( __( 'Salud SEO', 'tpo-seo' ), __( 'Salud SEO', 'tpo-seo' ), 'manage_options', 'tpo-seo-salud', 'tpo_seo_pagina_salud' );
}
add_action( 'admin_menu', 'tpo_seo_menu_salud' );

/**
 * Pinta la pantalla «Salud SEO».
 */
function tpo_seo_pagina_salud() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$r       = tpo_seo_resumen_sitio();
	$errores = array_reverse( (array) get_option( 'tpo_seo_404', array() ), true );
	uasort( $errores, static fn( $a, $b ) => (int) $b['n'] <=> (int) $a['n'] );
	$textos = array(
		'aviso' => __( 'Mejorable', 'tpo-seo' ),
		'error' => __( 'Revisar', 'tpo-seo' ),
	);
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Salud SEO', 'tpo-seo' ); ?></h1>
		<p>
			<span class="tpo-seo-punto tpo-seo-punto--error"><?php /* translators: %d: cantidad. */ echo esc_html( sprintf( __( '%d para revisar', 'tpo-seo' ), $r['errores'] ) ); ?></span>
			&nbsp;&nbsp;
			<span class="tpo-seo-punto tpo-seo-punto--aviso"><?php /* translators: %d: cantidad. */ echo esc_html( sprintf( __( '%d mejorables', 'tpo-seo' ), $r['avisos'] ) ); ?></span>
		</p>

		<h2><?php esc_html_e( 'Páginas y entradas con algo para mejorar', 'tpo-seo' ); ?></h2>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Contenido', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Estado', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Qué hacer', 'tpo-seo' ); ?></th></tr></thead>
			<tbody>
			<?php if ( ! $r['filas'] ) : ?>
				<tr><td colspan="3"><?php esc_html_e( 'Todo en orden.', 'tpo-seo' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $r['filas'] as $fila ) : ?>
				<tr>
					<td><a href="<?php echo esc_url( (string) get_edit_post_link( $fila['id'] ) ); ?>"><strong><?php echo esc_html( get_the_title( $fila['id'] ) ); ?></strong></a><br><small><?php echo esc_html( (string) get_post_type_object( (string) get_post_type( $fila['id'] ) )->labels->singular_name ); ?></small></td>
					<td><span class="tpo-seo-punto tpo-seo-punto--<?php echo esc_attr( $fila['estado'] ); ?>"><?php echo esc_html( $textos[ $fila['estado'] ] ); ?></span></td>
					<td><ul style="margin:0">
					<?php
					foreach ( $fila['problemas'] as $texto ) :
						?>
						<li><?php echo esc_html( $texto ); ?></li><?php endforeach; ?></ul></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<?php
		foreach ( array(
			'titulos_repetidos'       => __( 'Títulos SEO repetidos', 'tpo-seo' ),
			'descripciones_repetidas' => __( 'Descripciones repetidas', 'tpo-seo' ),
		) as $clave => $titulo ) :
			?>
			<?php if ( $r[ $clave ] ) : ?>
				<h2><?php echo esc_html( $titulo ); ?></h2>
				<p class="description"><?php esc_html_e( 'Cada página debería tener el suyo: si se repiten, Google no sabe cuál mostrar.', 'tpo-seo' ); ?></p>
				<ul>
					<?php foreach ( $r[ $clave ] as $grupo ) : ?>
						<li><?php echo wp_kses_post( implode( ' · ', array_map( static fn( $id ) => '<a href="' . esc_url( (string) get_edit_post_link( $id ) ) . '">' . esc_html( get_the_title( $id ) ) . '</a>', $grupo ) ) ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		<?php endforeach; ?>

		<h2><?php esc_html_e( 'Errores 404 más pedidos', 'tpo-seo' ); ?></h2>
		<?php if ( ! $errores ) : ?>
			<p><?php esc_html_e( 'Sin errores registrados.', 'tpo-seo' ); ?></p>
		<?php else : ?>
			<ul>
				<?php foreach ( array_slice( $errores, 0, 10, true ) as $ruta => $datos ) : ?>
					<li><code>/<?php echo esc_html( $ruta ); ?></code> — <?php echo (int) $datos['n']; ?> · <a href="
					<?php
					echo esc_url(
						add_query_arg(
							array(
								'page'   => 'tpo-seo-redirecciones',
								'origen' => $ruta,
							),
							admin_url( 'tools.php' )
						)
					);
					?>
								"><?php esc_html_e( 'Crear redirección', 'tpo-seo' ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Aviso en el Escritorio cuando hay contenido para revisar.
 */
function tpo_seo_widget_escritorio() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	wp_add_dashboard_widget( 'tpo_seo_salud', __( 'Salud SEO', 'tpo-seo' ), 'tpo_seo_pintar_widget' );
}
add_action( 'wp_dashboard_setup', 'tpo_seo_widget_escritorio' );

/**
 * Contenido del widget del Escritorio.
 */
function tpo_seo_pintar_widget() {
	$r   = tpo_seo_resumen_sitio();
	$url = admin_url( 'tools.php?page=tpo-seo-salud' );

	if ( ! $r['errores'] && ! $r['avisos'] ) {
		echo '<p><span class="tpo-seo-punto tpo-seo-punto--ok">' . esc_html__( 'Todo en orden.', 'tpo-seo' ) . '</span></p>';
		return;
	}
	/* translators: %d: cantidad. */
	echo '<p><span class="tpo-seo-punto tpo-seo-punto--error">' . esc_html( sprintf( __( '%d para revisar', 'tpo-seo' ), $r['errores'] ) ) . '</span></p>';
	/* translators: %d: cantidad. */
	echo '<p><span class="tpo-seo-punto tpo-seo-punto--aviso">' . esc_html( sprintf( __( '%d mejorables', 'tpo-seo' ), $r['avisos'] ) ) . '</span></p>';
	echo '<p><a class="button" href="' . esc_url( $url ) . '">' . esc_html__( 'Ver qué hacer', 'tpo-seo' ) . '</a></p>';
}
