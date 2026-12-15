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

	return mb_substr( $texto, 0, 100 );
}

/**
 * Destino de un botón en forma comparable: la ruta si es del sitio, «dominio/ruta» si es externo,
 * sin parámetros y con el ancla (#seccion) si la tiene. Vacío para botones sin enlace.
 *
 * @param string $href Atributo href.
 * @param string $base Dirección de la página donde está el botón.
 * @return string|null Null si es un enlace que ya se mide solo (teléfono, correo, WhatsApp) o no es web.
 */
function tpoe_normalizar_enlace( $href, $base ) {
	$href = trim( (string) $href );
	if ( '' === $href || '#' === $href ) {
		return '';
	}

	if ( preg_match( '/^(tel|mailto|whatsapp|sms|javascript):/i', $href ) ) {
		return null;
	}

	$absoluta = WP_Http::make_absolute_url( $href, $base );
	$partes   = wp_parse_url( $absoluta );
	if ( empty( $partes['host'] ) || ! in_array( strtolower( $partes['scheme'] ?? '' ), array( 'http', 'https' ), true ) ) {
		return null;
	}

	$host = (string) preg_replace( '/^www\./', '', strtolower( $partes['host'] ) );
	if ( preg_match( '/^(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com|chat\.whatsapp\.com)$/', $host ) ) {
		return null;
	}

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
 * Selector CSS corto para un elemento: su id, una clase propia (no las genéricas de WordPress)
 * o la de un contenedor cercano seguida de « a».
 *
 * @param DOMElement $nodo Elemento.
 * @return string Vacío si no hay nada estable para identificarlo.
 */
function tpoe_selector_css( $nodo ) {
	$genericas = '/^(wp-block-|wp-element-|has-|is-|alignwide|alignfull|aligncenter|screen-reader)/';
	$sufijo    = '';

	// phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Propiedad de DOMDocument.
	for ( $paso = 0; $nodo instanceof DOMElement && $paso < 4; $paso++, $nodo = $nodo->parentNode ) {
		$id = trim( $nodo->getAttribute( 'id' ) );
		if ( '' !== $id && preg_match( '/^[A-Za-z][\w-]*$/', $id ) ) {
			return '#' . $id . $sufijo;
		}

		foreach ( preg_split( '/\s+/', trim( $nodo->getAttribute( 'class' ) ) ) as $clase ) {
			if ( '' !== $clase && preg_match( '/^[A-Za-z_][\w-]*$/', $clase ) && ! preg_match( $genericas, $clase ) ) {
				return '.' . $clase . $sufijo;
			}
		}

		$sufijo = ' a';
	}

	return '';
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
		'pagina'   => array(),
		'global'   => array(),
		'whatsapp' => array(),
	);

	if ( '' === trim( (string) $html ) || ! class_exists( 'DOMDocument' ) ) {
		return $resultado;
	}

	$previo = libxml_use_internal_errors( true );
	$dom    = new DOMDocument();
	$dom->loadHTML( '<?xml encoding="UTF-8">' . $html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
	libxml_clear_errors();
	libxml_use_internal_errors( $previo );

	$xpath = new DOMXPath( $dom );
	$clase = "contains(translate(@class, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), '%s')";
	$tiene = sprintf( $clase, 'button' ) . ' or ' . sprintf( $clase, 'boton' ) . ' or ' . sprintf( $clase, 'btn' );
	// Fuera los avisos de cookies (Complianz, CookieYes, Cookiebot y otros): aparecen en todas las páginas y no son botones del sitio.
	$minus   = "translate(%s, 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz')";
	$cookies = array();
	foreach ( array( 'cookie', 'cmplz', 'consent', 'cky-', 'gdpr' ) as $palabra ) {
		$cookies[] = 'contains(' . sprintf( $minus, '@class' ) . ", '{$palabra}')";
		$cookies[] = 'contains(' . sprintf( $minus, '@id' ) . ", '{$palabra}')";
	}
	$sin_cookies = 'not(ancestor-or-self::*[' . implode( ' or ', $cookies ) . '])';

	$nodos = $xpath->query( "//a[{$tiene}][not(ancestor::form)][{$sin_cookies}] | //button[{$tiene}][not(ancestor::form)][{$sin_cookies}]" );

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
		if ( '' === $texto ) {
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
		);
	}

	// Enlaces de WhatsApp: candidatos para elegir cuál es el botón flotante.
	$wa = $xpath->query( "//a[contains(@href, 'wa.me') or contains(@href, 'whatsapp.com') or starts-with(@href, 'whatsapp:')][{$sin_cookies}]" );
	foreach ( $wa ? $wa : array() as $nodo ) {
		if ( ! $nodo instanceof DOMElement ) {
			continue;
		}

		$selector = tpoe_selector_css( $nodo );
		if ( '' === $selector ) {
			continue;
		}

		$texto = tpoe_normalizar_texto( $nodo->textContent );
		if ( '' === $texto ) {
			$texto = tpoe_normalizar_texto( $nodo->getAttribute( 'aria-label' ) );
		}
		// Sin el aviso de «pestaña nueva» que agregan los lectores de pantalla.
		$texto = trim( (string) preg_replace( '/\s*\(se abre[^)]*\)\s*$/iu', '', $texto ) );

		$marcas = strtolower( $selector . ' ' . $nodo->getAttribute( 'class' ) );
		$lugar  = $xpath->evaluate( 'boolean(ancestor::header)', $nodo ) ? 'cabecera' : ( $xpath->evaluate( 'boolean(ancestor::footer)', $nodo ) ? 'pie' : 'pagina' );

		$resultado['whatsapp'][ $selector ] = array(
			'selector' => $selector,
			'texto'    => '' !== $texto ? mb_substr( $texto, 0, 60 ) : 'WhatsApp',
			'lugar'    => $lugar,
			// Pista: los flotantes suelen llamarse así y no estar en la cabecera ni en el pie.
			'flotante' => 'pagina' === $lugar && (bool) preg_match( '/flot|float|fixed|sticky|fijo|-wa\b|wa-/', $marcas ),
		);
	}
	// phpcs:enable

	$resultado['whatsapp'] = array_values( $resultado['whatsapp'] );
	$resultado['pagina']   = array_values( $resultado['pagina'] );
	$resultado['global']   = array_values( $resultado['global'] );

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
	$whatsapp  = array();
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

		foreach ( $encontrados['whatsapp'] as $candidato ) {
			$previo                             = $whatsapp[ $candidato['selector'] ] ?? array( 'paginas' => 0 );
			$candidato['paginas']               = $previo['paginas'] + 1;
			$whatsapp[ $candidato['selector'] ] = $candidato;
		}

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

	// WhatsApp: primero los que parecen flotantes y los que están en más páginas.
	uasort(
		$whatsapp,
		static function ( $a, $b ) {
			return array( $b['flotante'], $b['paginas'] ) <=> array( $a['flotante'], $a['paginas'] );
		}
	);
	foreach ( $whatsapp as $selector => $candidato ) {
		$whatsapp[ $selector ]['todas'] = $revisadas > 1 && $candidato['paginas'] >= $revisadas;
	}

	$datos = array(
		'fecha'    => time(),
		'global'   => array_values( $global ),
		'paginas'  => $paginas,
		'errores'  => $errores,
		'whatsapp' => array_values( array_slice( $whatsapp, 0, 8 ) ),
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
			'fecha'    => 0,
			'global'   => array(),
			'paginas'  => array(),
			'errores'  => array(),
			'whatsapp' => array(),
		)
	);
}

/**
 * ¿Está elegido el botón? Mientras no se guarden los ajustes de botones, se miden todos.
 *
 * @param string $id Identificador del botón.
 * @return bool
 */
function tpoe_boton_activo( $id ) {
	$activos = tpoe_ajuste( 'botones_activos' );

	return null === $activos || in_array( $id, (array) $activos, true );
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

	$casilla = static function ( $boton ) {
		$destino = '' === $boton['enlace'] ? '' : '→ ' . $boton['enlace'];
		printf(
			'<label class="tpoe-casilla tpoe-boton"><input type="checkbox" name="tpoe_ajustes[botones_activos][]" value="%1$s"%2$s> <span class="tpoe-boton__texto">%3$s</span> <span class="tpoe-boton__destino">%4$s</span></label>',
			esc_attr( $boton['id'] ),
			checked( tpoe_boton_activo( $boton['id'] ), true, false ),
			esc_html( $boton['texto'] ),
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

	echo '<p class="description">' . esc_html__( 'Marcá los botones que querés medir. Las llamadas, los correos y WhatsApp se miden solos y no aparecen aquí.', 'tpo-estadisticas' ) . '</p>';

	if ( ! $datos['global'] && ! $datos['paginas'] ) {
		echo '<p class="tpoe-vacio">' . esc_html__( 'No se encontraron botones en las páginas publicadas.', 'tpo-estadisticas' ) . '</p>';
	}

	if ( $datos['global'] ) {
		echo '<fieldset class="tpoe-grupo tpoe-grupo--botones"><legend><strong>' . esc_html__( 'En todas las páginas (cabecera y pie)', 'tpo-estadisticas' ) . '</strong></legend>';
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

/**
 * Opciones para el botón flotante de WhatsApp: detección automática o uno de los
 * enlaces de WhatsApp encontrados al buscar los botones.
 */
function tpoe_campo_flotante() {
	$datos      = tpoe_botones_detectados();
	$actual     = (string) tpoe_ajuste( 'selector_flot' );
	$candidatos = $datos['whatsapp'];
	$conocido   = '' === $actual || in_array( $actual, array_column( $candidatos, 'selector' ), true );

	$lugares = array(
		'cabecera' => __( 'en la cabecera', 'tpo-estadisticas' ),
		'pie'      => __( 'en el pie', 'tpo-estadisticas' ),
		'pagina'   => __( 'en el contenido', 'tpo-estadisticas' ),
	);
	?>
	<p class="description"><?php esc_html_e( 'Los clics en WhatsApp se separan en «botón flotante» y «enlaces en el texto». Elegí cuál de los botones de WhatsApp de tu sitio es el flotante (el que queda fijo en la pantalla).', 'tpo-estadisticas' ); ?></p>
	<fieldset class="tpoe-grupo tpoe-grupo--botones">
		<legend class="screen-reader-text"><?php esc_html_e( 'Botón flotante de WhatsApp', 'tpo-estadisticas' ); ?></legend>

		<label class="tpoe-casilla tpoe-boton">
			<input type="radio" name="tpoe_ajustes[selector_flot]" value="" <?php checked( '', $actual ); ?>>
			<span class="tpoe-boton__texto"><?php esc_html_e( 'Detectarlo solo (recomendado)', 'tpo-estadisticas' ); ?></span>
			<span class="tpoe-boton__destino"><?php esc_html_e( 'cuenta como flotante el que está fijo en la pantalla', 'tpo-estadisticas' ); ?></span>
		</label>

		<?php foreach ( $candidatos as $candidato ) : ?>
			<label class="tpoe-casilla tpoe-boton">
				<input type="radio" name="tpoe_ajustes[selector_flot]" value="<?php echo esc_attr( $candidato['selector'] ); ?>" <?php checked( $candidato['selector'], $actual ); ?>>
				<span class="tpoe-boton__texto">«<?php echo esc_html( $candidato['texto'] ); ?>»</span>
				<span class="tpoe-boton__destino">
					<?php
					echo esc_html(
						( ! empty( $candidato['todas'] ) ? __( 'en todas las páginas', 'tpo-estadisticas' ) : $lugares[ $candidato['lugar'] ] ?? '' )
						. ' · ' . $candidato['selector']
					);
					?>
				</span>
				<?php if ( ! empty( $candidato['flotante'] ) ) : ?>
					<span class="tpoe-etiqueta"><?php esc_html_e( 'parece el flotante', 'tpo-estadisticas' ); ?></span>
				<?php endif; ?>
			</label>
		<?php endforeach; ?>

		<label class="tpoe-casilla tpoe-boton">
			<input type="radio" name="tpoe_ajustes[selector_flot]" value="__otro" <?php checked( ! $conocido ); ?>>
			<span class="tpoe-boton__texto"><?php esc_html_e( 'Otro (escribir el selector CSS)', 'tpo-estadisticas' ); ?></span>
		</label>
		<label for="tpoe-flotante-otro" class="screen-reader-text"><?php esc_html_e( 'Selector CSS del botón flotante', 'tpo-estadisticas' ); ?></label>
		<input type="text" id="tpoe-flotante-otro" name="tpoe_ajustes[selector_flot_otro]" value="<?php echo esc_attr( $conocido ? '' : $actual ); ?>" class="regular-text code tpoe-otro" placeholder=".mi-boton-whatsapp">
	</fieldset>
	<?php if ( ! $datos['fecha'] ) : ?>
		<p class="description"><?php esc_html_e( 'Buscá los botones del sitio (arriba) para ver aquí los botones de WhatsApp encontrados.', 'tpo-estadisticas' ); ?></p>
	<?php elseif ( ! $candidatos ) : ?>
		<p class="description"><?php esc_html_e( 'No se encontraron botones de WhatsApp en las páginas revisadas.', 'tpo-estadisticas' ); ?></p>
	<?php endif; ?>
	<?php
}
