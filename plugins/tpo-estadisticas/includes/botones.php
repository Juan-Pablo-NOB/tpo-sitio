<?php
/**
 * Botones a medir: busca los botones de cada página publicada para elegirlos
 * con casillas en los ajustes, y le pasa al navegador los elegidos de la página que se ve.
 *
 * Un botón se reconoce por su texto y su destino. Los de la cabecera y el pie
 * aparecen en todas las páginas y se listan una sola vez.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Texto de un botón tal como lo compara el navegador: sin espacios de más y hasta 100 caracteres.
 *
 * @param string $texto Texto.
 * @return string
 */
function tpoe_normalizar_texto( $texto ) {
	$texto = html_entity_decode( (string) $texto, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
	$texto = trim( (string) preg_replace( '/\s+/u', ' ', $texto ) );
	// Sin el aviso de «pestaña nueva» que se agrega para los lectores de pantalla.
	$texto = trim( (string) preg_replace( '/\s*\(se abre[^)]*\)$/iu', '', $texto ) );

	return mb_substr( $texto, 0, 100 );
}

/**
 * Destino de un botón en forma comparable: la ruta si es del sitio, «dominio/ruta» si es externo,
 * sin parámetros y con el ancla (#seccion) si la tiene. Vacío para botones sin enlace.
 *
 * @param string $href Atributo href.
 * @param string $base Dirección de la página donde está el botón.
 * @return string|null Null si no es un enlace web ni de contacto (por ejemplo javascript:).
 */
function tpoe_normalizar_enlace( $href, $base ) {
	$href = trim( (string) $href );
	if ( '' === $href || '#' === $href ) {
		return '';
	}

	// Enlaces de contacto: se comparan por el número o la dirección.
	if ( preg_match( '/^tel:(.*)$/i', $href, $m ) ) {
		return 'tel:' . preg_replace( '/[^0-9+]/', '', rawurldecode( $m[1] ) );
	}
	if ( preg_match( '/^mailto:([^?]*)/i', $href, $m ) ) {
		return 'mailto:' . strtolower( trim( rawurldecode( $m[1] ) ) );
	}
	if ( preg_match( '/^whatsapp:/i', $href ) ) {
		return 'whatsapp';
	}
	if ( preg_match( '/^[a-z][a-z0-9+.-]*:/i', $href ) && ! preg_match( '/^https?:/i', $href ) ) {
		return null;
	}

	$absoluta = WP_Http::make_absolute_url( $href, $base );
	$partes   = wp_parse_url( $absoluta );
	if ( empty( $partes['host'] ) || ! in_array( strtolower( $partes['scheme'] ?? '' ), array( 'http', 'https' ), true ) ) {
		return null;
	}

	$host  = (string) preg_replace( '/^www\./', '', strtolower( $partes['host'] ) );
	$sitio = (string) preg_replace( '/^www\./', '', strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
	$ruta  = rawurldecode( $partes['path'] ?? '/' );
	$ruta  = '' === $ruta ? '/' : $ruta;
	if ( strlen( $ruta ) > 1 ) {
		$ruta = rtrim( $ruta, '/' );
		$ruta = '' === $ruta ? '/' : $ruta;
	}

	$clave = ( $host === $sitio ? '' : $host ) . $ruta;
	if ( ! empty( $partes['fragment'] ) ) {
		$clave .= '#' . rawurldecode( $partes['fragment'] );
	}

	return mb_substr( $clave, 0, 200 );
}

/**
 * Tipo de contacto de un destino ya normalizado.
 *
 * @param string $enlace Destino normalizado.
 * @return string whatsapp, telefono, email o vacío.
 */
function tpoe_tipo_enlace( $enlace ) {
	if ( 0 === strpos( $enlace, 'tel:' ) ) {
		return 'telefono';
	}
	if ( 0 === strpos( $enlace, 'mailto:' ) ) {
		return 'email';
	}
	if ( 'whatsapp' === $enlace || preg_match( '#^(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com|chat\.whatsapp\.com)(/|$)#', $enlace ) ) {
		return 'whatsapp';
	}

	return '';
}

/**
 * Identificador corto y estable de un botón.
 *
 * @param string $ambito «*» para cabecera y pie, «p:ID» para una página.
 * @param string $texto  Texto normalizado.
 * @param string $enlace Destino normalizado.
 * @return string
 */
function tpoe_id_boton( $ambito, $texto, $enlace ) {
	return substr( md5( $ambito . '|' . $texto . '|' . $enlace ), 0, 12 );
}

/**
 * Busca los botones en el HTML de una página.
 *
 * Cuenta como botón: enlaces o botones con clases de botón (wp-block-button__link,
 * wp-element-button y cualquier clase con «button», «boton» o «btn»), fuera de formularios.
 *
 * @param string $html HTML de la página.
 * @param string $url  Dirección de la página (para resolver enlaces relativos).
 * @return array{pagina: array, global: array}
 */
function tpoe_botones_en_html( $html, $url ) {
	$resultado = array(
		'pagina' => array(),
		'global' => array(),
	);

	if ( '' === trim( (string) $html ) || ! class_exists( 'DOMDocument' ) ) {
		return $resultado;
	}

	$previo = libxml_use_internal_errors( true );
	$dom    = new DOMDocument();
	$dom->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
	libxml_clear_errors();
	libxml_use_internal_errors( $previo );

	$xpath    = new DOMXPath( $dom );
	$minus    = "translate(%s, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz')";
	$clase    = 'contains(' . sprintf( $minus, '@class' ) . ", '%s')";
	$tiene    = sprintf( $clase, 'button' ) . ' or ' . sprintf( $clase, 'boton' ) . ' or ' . sprintf( $clase, 'btn' );
	$contacto = "starts-with(@href, 'tel:') or starts-with(@href, 'mailto:') or starts-with(@href, 'whatsapp:') or contains(@href, 'wa.me/') or contains(@href, 'whatsapp.com/')";

	// Fuera los avisos de cookies (Complianz, CookieYes, Cookiebot y otros): no son botones del sitio.
	$cookies = array();
	foreach ( array( 'cookie', 'cmplz', 'consent', 'cky-', 'gdpr' ) as $palabra ) {
		$cookies[] = 'contains(' . sprintf( $minus, '@class' ) . ", '{$palabra}')";
		$cookies[] = 'contains(' . sprintf( $minus, '@id' ) . ", '{$palabra}')";
	}
	$sin_cookies = 'not(ancestor-or-self::*[' . implode( ' or ', $cookies ) . '])';

	// Botones (por su clase) y todos los enlaces de WhatsApp, teléfono y correo.
	$nodos = $xpath->query( "//a[{$tiene} or {$contacto}][not(ancestor::form)][{$sin_cookies}] | //button[{$tiene}][not(ancestor::form)][{$sin_cookies}]" );

	if ( ! $nodos ) {
		return $resultado;
	}

	// phpcs:disable WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Propiedades de DOMDocument (PHP).
	foreach ( $nodos as $nodo ) {
		if ( ! $nodo instanceof DOMElement ) {
			continue;
		}

		// Un contenedor con clase «button» que envuelve al enlace real no es un botón aparte.
		if ( 'a' === $nodo->nodeName && ! $nodo->hasAttribute( 'href' ) ) {
			continue;
		}

		$texto = tpoe_normalizar_texto( $nodo->textContent );
		if ( '' === $texto ) {
			$texto = tpoe_normalizar_texto( $nodo->getAttribute( 'aria-label' ) );
		}
		// Sin letras ni números (flechas de un carrusel, por ejemplo) no es un botón para medir.
		if ( ! preg_match( '/[\p{L}\p{N}]/u', $texto ) ) {
			continue;
		}

		$enlace = 'a' === $nodo->nodeName ? tpoe_normalizar_enlace( $nodo->getAttribute( 'href' ), $url ) : '';
		if ( null === $enlace ) {
			continue;
		}

		$global = $xpath->evaluate( 'boolean(ancestor::header or ancestor::footer)', $nodo );
		$grupo  = $global ? 'global' : 'pagina';

		$resultado[ $grupo ][ $texto . '|' . $enlace ] = array(
			'texto'  => $texto,
			'enlace' => $enlace,
			'tipo'   => tpoe_tipo_enlace( $enlace ),
		);
	}
	// phpcs:enable

	$resultado['pagina'] = array_values( $resultado['pagina'] );
	$resultado['global'] = array_values( $resultado['global'] );

	return $resultado;
}

/**
 * Páginas que se revisan: la portada, la página del blog y las páginas publicadas (hasta 60).
 *
 * @return int[] IDs.
 */
function tpoe_paginas_a_revisar() {
	$ids = array();
	foreach ( array( 'page_on_front', 'page_for_posts' ) as $opcion ) {
		$id = (int) get_option( $opcion );
		if ( $id > 0 && 'publish' === get_post_status( $id ) ) {
			$ids[] = $id;
		}
	}

	$paginas = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 60,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'fields'         => 'ids',
			'has_password'   => false,
		)
	);

	$ids = array_values( array_unique( array_merge( $ids, array_map( 'intval', $paginas ) ) ) );

	/**
	 * Permite cambiar qué contenidos se revisan para buscar botones.
	 *
	 * @param int[] $ids IDs de los contenidos.
	 */
	return (array) apply_filters( 'tpoe_paginas_botones', $ids );
}

/**
 * Revisa las páginas y guarda los botones encontrados.
 *
 * @return array Lo guardado.
 */
function tpoe_buscar_botones() {
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 180 ); // phpcs:ignore Squiz.PHP.DiscouragedFunctions.Discouraged -- Revisar muchas páginas puede tardar.
	}

	$paginas   = array();
	$global    = array();
	$errores   = array();
	$revisadas = 0;
	$portada   = (int) get_option( 'page_on_front' );

	foreach ( tpoe_paginas_a_revisar() as $id ) {
		$url       = (string) get_permalink( $id );
		$respuesta = wp_remote_get(
			$url,
			array(
				'timeout'     => 15,
				'redirection' => 3,
				// Es el propio sitio: igual que las comprobaciones internas de WordPress.
				'sslverify'   => apply_filters( 'https_local_ssl_verify', false ), // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Filtro de WordPress.
			)
		);

		if ( is_wp_error( $respuesta ) || 200 !== (int) wp_remote_retrieve_response_code( $respuesta ) ) {
			$errores[] = get_the_title( $id );
			continue;
		}

		$encontrados = tpoe_botones_en_html( wp_remote_retrieve_body( $respuesta ), $url );
		$clave       = 'p:' . $id;
		++$revisadas;

		foreach ( $encontrados['global'] as $boton ) {
			$boton['id'] = tpoe_id_boton( '*', $boton['texto'], $boton['enlace'] );

			$global[ $boton['texto'] . '|' . $boton['enlace'] ] = $boton;
		}

		$paginas[] = array(
			'clave'   => $clave,
			'titulo'  => $id === $portada ? __( 'Inicio', 'tpo-estadisticas' ) : get_the_title( $id ),
			'url'     => $url,
			'botones' => $encontrados['pagina'],
		);
	}

	// Un botón que está en casi todas las páginas (fuera de cabecera y pie) se lista una sola vez.
	$veces = array();
	foreach ( $paginas as $pagina ) {
		foreach ( $pagina['botones'] as $boton ) {
			$llave           = $boton['texto'] . '|' . $boton['enlace'];
			$veces[ $llave ] = ( $veces[ $llave ] ?? 0 ) + 1;
		}
	}
	$repetidos = array();
	foreach ( $veces as $llave => $n ) {
		if ( $revisadas >= 3 && $n >= 0.8 * $revisadas ) {
			$repetidos[ $llave ] = true;
		}
	}

	foreach ( $paginas as $i => $pagina ) {
		$propios = array();
		foreach ( $pagina['botones'] as $boton ) {
			$llave = $boton['texto'] . '|' . $boton['enlace'];
			if ( isset( $repetidos[ $llave ] ) ) {
				$boton['id']      = tpoe_id_boton( '*', $boton['texto'], $boton['enlace'] );
				$global[ $llave ] = $boton;
				continue;
			}
			$boton['id'] = tpoe_id_boton( $pagina['clave'], $boton['texto'], $boton['enlace'] );
			$propios[]   = $boton;
		}
		$paginas[ $i ]['botones'] = $propios;
	}
	$paginas = array_values(
		array_filter(
			$paginas,
			static function ( $pagina ) {
				return (bool) $pagina['botones'];
			}
		)
	);

	$datos = array(
		'fecha'   => time(),
		'global'  => array_values( $global ),
		'paginas' => $paginas,
		'errores' => $errores,
	);

	update_option( 'tpoe_botones_detectados', $datos, false );

	return $datos;
}

/**
 * Botones encontrados en la última revisión.
 *
 * @return array{fecha: int, global: array, paginas: array, errores: array}
 */
function tpoe_botones_detectados() {
	$datos = get_option( 'tpoe_botones_detectados', array() );

	return wp_parse_args(
		is_array( $datos ) ? $datos : array(),
		array(
			'fecha'   => 0,
			'global'  => array(),
			'paginas' => array(),
			'errores' => array(),
		)
	);
}

/**
 * ¿Está elegido el botón? Se miden todos salvo los que se desmarcaron en los ajustes.
 *
 * @param string $id Identificador del botón.
 * @return bool
 */
function tpoe_boton_activo( $id ) {
	$activos = tpoe_ajuste( 'botones_activos' );
	if ( null === $activos || in_array( $id, (array) $activos, true ) ) {
		return true;
	}

	// Un botón nuevo (que no estaba en la lista cuando se guardaron los ajustes) se mide hasta que se desmarque.
	return ! in_array( $id, (array) tpoe_ajuste( 'botones_listados' ), true );
}

/**
 * Botones elegidos para la página que se está viendo (los de cabecera y pie, y los de la página).
 *
 * @param int $id ID del contenido que se ve (0 en listados).
 * @return array<int, array{t: string, e: string}>
 */
function tpoe_botones_elegidos( $id ) {
	if ( ! tpoe_metrica_activa( 'botones' ) ) {
		return array();
	}

	$datos   = tpoe_botones_detectados();
	$botones = $datos['global'];
	foreach ( $datos['paginas'] as $pagina ) {
		if ( 'p:' . $id === $pagina['clave'] ) {
			$botones = array_merge( $botones, $pagina['botones'] );
		}
	}

	$elegidos = array();
	foreach ( $botones as $boton ) {
		if ( tpoe_boton_activo( $boton['id'] ) ) {
			$elegidos[] = array(
				't' => $boton['texto'],
				'e' => $boton['enlace'],
			);
		}
	}

	return $elegidos;
}

/**
 * Botón «Buscar botones» de los ajustes.
 */
function tpoe_accion_buscar_botones() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tenés permiso para hacer esto.', 'tpo-estadisticas' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'tpoe_buscar_botones' );

	$datos    = tpoe_buscar_botones();
	$cantidad = count( $datos['global'] );
	foreach ( $datos['paginas'] as $pagina ) {
		$cantidad += count( $pagina['botones'] );
	}

	wp_safe_redirect(
		add_query_arg(
			array(
				'tpoe_botones' => $cantidad,
				'tpoe_errores' => count( $datos['errores'] ),
			),
			admin_url( 'options-general.php?page=tpo-estadisticas' )
		) . '#tpoe-botones'
	);
	exit;
}
add_action( 'admin_post_tpoe_buscar_botones', 'tpoe_accion_buscar_botones' );

/**
 * Una vez por semana se vuelven a buscar los botones, por si cambiaron las páginas.
 */
function tpoe_revisar_botones_semanal() {
	if ( ! tpoe_metrica_activa( 'botones' ) ) {
		return;
	}

	$datos = tpoe_botones_detectados();
	if ( time() - (int) $datos['fecha'] > WEEK_IN_SECONDS ) {
		tpoe_buscar_botones();
	}
}
add_action( 'tpoe_tarea_diaria', 'tpoe_revisar_botones_semanal', 30 );

/**
 * Casillas de los botones en los ajustes, agrupadas por página.
 */
function tpoe_campo_botones() {
	$datos  = tpoe_botones_detectados();
	$buscar = wp_nonce_url( admin_url( 'admin-post.php?action=tpoe_buscar_botones' ), 'tpoe_buscar_botones' );

	$tipos = array(
		'whatsapp' => __( 'WhatsApp', 'tpo-estadisticas' ),
		'telefono' => __( 'Teléfono', 'tpo-estadisticas' ),
		'email'    => __( 'Correo', 'tpo-estadisticas' ),
	);

	$casilla = static function ( $boton ) use ( $tipos ) {
		$tipo    = $boton['tipo'] ?? tpoe_tipo_enlace( $boton['enlace'] );
		$destino = '' === $boton['enlace'] ? '' : '→ ' . $boton['enlace'];
		printf(
			'<label class="tpoe-casilla tpoe-boton"><input type="hidden" name="tpoe_ajustes[botones_listados][]" value="%1$s"><input type="checkbox" name="tpoe_ajustes[botones_activos][]" value="%1$s"%2$s> <span class="tpoe-boton__texto">%3$s</span>%4$s <span class="tpoe-boton__destino">%5$s</span></label>',
			esc_attr( $boton['id'] ),
			checked( tpoe_boton_activo( $boton['id'] ), true, false ),
			esc_html( $boton['texto'] ),
			isset( $tipos[ $tipo ] ) ? ' <span class="tpoe-etiqueta tpoe-etiqueta--' . esc_attr( $tipo ) . '">' . esc_html( $tipos[ $tipo ] ) . '</span>' : '',
			esc_html( $destino )
		);
	};

	// Marca que el formulario trae la lista de botones (si no hay ninguno marcado, se guarda vacía).
	echo '<input type="hidden" name="tpoe_ajustes[botones_lista]" value="1">';

	if ( ! $datos['fecha'] ) {
		echo '<p>' . esc_html__( 'Todavía no se buscaron los botones del sitio.', 'tpo-estadisticas' ) . '</p>';
		printf( '<p><a class="button button-primary" href="%1$s">%2$s</a></p>', esc_url( $buscar ), esc_html__( 'Buscar botones en el sitio', 'tpo-estadisticas' ) );
		return;
	}

	echo '<p class="description">' . esc_html__( 'Estos son los botones de cada página, incluidos los de WhatsApp, teléfono y correo. Marcá los que querés ver uno por uno en las estadísticas. Los clics en WhatsApp, teléfono y correo se cuentan siempre como contacto, estén marcados o no: marcarlos suma el detalle de qué botón fue. Las páginas sin botones no aparecen, pero sus visitas se miden igual.', 'tpo-estadisticas' ) . '</p>';

	if ( ! $datos['global'] && ! $datos['paginas'] ) {
		echo '<p class="tpoe-vacio">' . esc_html__( 'No se encontraron botones en las páginas publicadas.', 'tpo-estadisticas' ) . '</p>';
	}

	if ( $datos['global'] ) {
		echo '<fieldset class="tpoe-grupo tpoe-grupo--botones"><legend><strong>' . esc_html__( 'En todas las páginas (cabecera, pie y botón flotante)', 'tpo-estadisticas' ) . '</strong></legend>';
		array_map( $casilla, $datos['global'] );
		echo '</fieldset>';
	}

	foreach ( $datos['paginas'] as $pagina ) {
		printf(
			'<fieldset class="tpoe-grupo tpoe-grupo--botones"><legend><strong>%1$s</strong> <a href="%2$s" target="_blank" rel="noopener noreferrer" class="tpoe-boton__ver">%3$s<span class="screen-reader-text"> %4$s</span></a></legend>',
			esc_html( $pagina['titulo'] ),
			esc_url( $pagina['url'] ),
			esc_html__( 'ver página', 'tpo-estadisticas' ),
			esc_html__( '(se abre en una pestaña nueva)', 'tpo-estadisticas' )
		);
		array_map( $casilla, $pagina['botones'] );
		echo '</fieldset>';
	}

	printf(
		'<p class="description">%1$s <a href="%2$s">%3$s</a></p>',
		esc_html(
			sprintf(
				/* translators: %s: fecha y hora. */
				__( 'Última búsqueda: %s. Se repite sola una vez por semana.', 'tpo-estadisticas' ),
				wp_date( get_option( 'date_format' ) . ' H:i', (int) $datos['fecha'] )
			)
		),
		esc_url( $buscar ),
		esc_html__( 'Buscar de nuevo ahora', 'tpo-estadisticas' )
	);

	if ( $datos['errores'] ) {
		printf(
			'<p class="description">%s</p>',
			esc_html(
				sprintf(
					/* translators: %s: títulos de páginas. */
					__( 'No se pudieron revisar: %s.', 'tpo-estadisticas' ),
					implode( ', ', $datos['errores'] )
				)
			)
		);
	}
}
