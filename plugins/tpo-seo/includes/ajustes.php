<?php
/**
 * Ajustes generales (Ajustes → TPO SEO) con la Settings API.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Valores por defecto de los ajustes.
 *
 * @return array
 */
function tpo_seo_ajustes_defecto() {
	return array(
		'separador'        => '-',
		'titulo_inicio'    => '%sitename% %sep% %sitedesc%',
		'titulo_entrada'   => '%title%',
		'titulo_pagina'    => '%title% %sep% %sitename%',
		'titulo_categoria' => '%term% %sep% %sitename%',
		'imagen_defecto'   => 0,
		'noindex_archivos' => 1,
		'organizacion'     => get_bloginfo( 'name' ),
		'logo'             => 0,
		'perfiles'         => '',
	);
}

/**
 * Ajustes iniciales: los de Rank Math si existen, para que nada cambie al migrar.
 *
 * @return array
 */
function tpo_seo_ajustes_iniciales() {
	$ajustes = tpo_seo_ajustes_defecto();
	$rm      = get_option( 'rank-math-options-titles', array() );

	if ( is_array( $rm ) ) {
		$mapa = array(
			'separador'        => 'title_separator',
			'titulo_inicio'    => 'homepage_title',
			'titulo_entrada'   => 'pt_post_title',
			'titulo_pagina'    => 'pt_page_title',
			'titulo_categoria' => 'tax_category_title',
		);
		foreach ( $mapa as $propia => $ajena ) {
			if ( ! empty( $rm[ $ajena ] ) && is_string( $rm[ $ajena ] ) ) {
				$ajustes[ $propia ] = $rm[ $ajena ];
			}
		}
		if ( ! empty( $rm['open_graph_image_id'] ) ) {
			$ajustes['imagen_defecto'] = absint( $rm['open_graph_image_id'] );
		}
		if ( ! empty( $rm['knowledgegraph_name'] ) ) {
			$ajustes['organizacion'] = sanitize_text_field( $rm['knowledgegraph_name'] );
		}
		if ( ! empty( $rm['knowledgegraph_logo_id'] ) ) {
			$ajustes['logo'] = absint( $rm['knowledgegraph_logo_id'] );
		}
		$perfiles = array();
		foreach ( array( 'social_url_facebook', 'social_additional_profiles' ) as $clave ) {
			if ( ! empty( $rm[ $clave ] ) ) {
				foreach ( preg_split( '/\s+/', (string) $rm[ $clave ] ) as $url ) {
					$url = trim( $url );
					if ( '' !== $url ) {
						$perfiles[] = esc_url_raw( preg_match( '#^https?://#', $url ) ? $url : 'https://' . $url );
					}
				}
			}
		}
		$ajustes['perfiles'] = implode( "\n", array_unique( array_filter( $perfiles ) ) );
	}

	return $ajustes;
}

/**
 * Lee un ajuste o todos.
 *
 * @param string $clave Clave del ajuste; vacío devuelve todos.
 * @return mixed
 */
function tpo_seo_ajuste( $clave = '' ) {
	$ajustes = wp_parse_args( (array) get_option( 'tpo_seo_ajustes', array() ), tpo_seo_ajustes_defecto() );

	return '' === $clave ? $ajustes : ( $ajustes[ $clave ] ?? null );
}

/**
 * Limpia los ajustes antes de guardarlos.
 *
 * @param array $entrada Valores enviados por el formulario.
 * @return array
 */
function tpo_seo_sanitizar_ajustes( $entrada ) {
	$entrada = is_array( $entrada ) ? $entrada : array();
	$limpio  = tpo_seo_ajustes_defecto();

	foreach ( array( 'separador', 'titulo_inicio', 'titulo_entrada', 'titulo_pagina', 'titulo_categoria' ) as $clave ) {
		if ( isset( $entrada[ $clave ] ) ) {
			$limpio[ $clave ] = sanitize_text_field( wp_unslash( $entrada[ $clave ] ) );
		}
	}
	$limpio['imagen_defecto']   = isset( $entrada['imagen_defecto'] ) ? absint( $entrada['imagen_defecto'] ) : 0;
	$limpio['logo']             = isset( $entrada['logo'] ) ? absint( $entrada['logo'] ) : 0;
	$limpio['organizacion']     = isset( $entrada['organizacion'] ) ? sanitize_text_field( wp_unslash( $entrada['organizacion'] ) ) : '';
	$perfiles                   = isset( $entrada['perfiles'] ) ? explode( "\n", (string) wp_unslash( $entrada['perfiles'] ) ) : array();
	$limpio['perfiles']         = implode( "\n", array_filter( array_map( 'esc_url_raw', array_map( 'trim', $perfiles ) ) ) );
	$limpio['noindex_archivos'] = empty( $entrada['noindex_archivos'] ) ? 0 : 1;

	return $limpio;
}

/**
 * Registra la opción y los campos.
 */
function tpo_seo_registrar_ajustes() {
	register_setting(
		'tpo_seo',
		'tpo_seo_ajustes',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'tpo_seo_sanitizar_ajustes',
			'default'           => tpo_seo_ajustes_defecto(),
		)
	);

	add_settings_section( 'tpo_seo_titulos', __( 'Títulos por defecto', 'tpo-seo' ), 'tpo_seo_texto_seccion_titulos', 'tpo-seo' );
	add_settings_section( 'tpo_seo_general', __( 'General', 'tpo-seo' ), '__return_null', 'tpo-seo' );
	add_settings_section( 'tpo_seo_negocio', __( 'Negocio (datos estructurados)', 'tpo-seo' ), '__return_null', 'tpo-seo' );

	$campos = array(
		'separador'        => array( __( 'Separador', 'tpo-seo' ), 'tpo_seo_titulos' ),
		'titulo_inicio'    => array( __( 'Portada', 'tpo-seo' ), 'tpo_seo_titulos' ),
		'titulo_entrada'   => array( __( 'Entradas', 'tpo-seo' ), 'tpo_seo_titulos' ),
		'titulo_pagina'    => array( __( 'Páginas', 'tpo-seo' ), 'tpo_seo_titulos' ),
		'titulo_categoria' => array( __( 'Categorías', 'tpo-seo' ), 'tpo_seo_titulos' ),
	);
	foreach ( $campos as $clave => $datos ) {
		add_settings_field( $clave, $datos[0], 'tpo_seo_campo_texto', 'tpo-seo', $datos[1], array( 'clave' => $clave ) );
	}

	add_settings_field( 'imagen_defecto', __( 'Imagen para redes por defecto', 'tpo-seo' ), 'tpo_seo_campo_imagen', 'tpo-seo', 'tpo_seo_general', array( 'clave' => 'imagen_defecto' ) );
	add_settings_field( 'noindex_archivos', __( 'Archivos', 'tpo-seo' ), 'tpo_seo_campo_noindex', 'tpo-seo', 'tpo_seo_general' );
	add_settings_field( 'organizacion', __( 'Nombre del negocio', 'tpo-seo' ), 'tpo_seo_campo_texto', 'tpo-seo', 'tpo_seo_negocio', array( 'clave' => 'organizacion' ) );
	add_settings_field( 'logo', __( 'Logo', 'tpo-seo' ), 'tpo_seo_campo_imagen', 'tpo-seo', 'tpo_seo_negocio', array( 'clave' => 'logo' ) );
	add_settings_field( 'perfiles', __( 'Perfiles en redes', 'tpo-seo' ), 'tpo_seo_campo_perfiles', 'tpo-seo', 'tpo_seo_negocio' );
}
add_action( 'admin_init', 'tpo_seo_registrar_ajustes' );

/**
 * Texto de ayuda de la sección de títulos.
 */
function tpo_seo_texto_seccion_titulos() {
	echo '<p>' . esc_html__( 'Se usan cuando una página no tiene título SEO propio. Variables disponibles:', 'tpo-seo' ) . ' <code>' . esc_html( '%title% %sitename% %sitedesc% %sep% %page% %term% %currentyear%' ) . '</code></p>';
}

/**
 * Campo de texto genérico.
 *
 * @param array $args Argumentos del campo (clave).
 */
function tpo_seo_campo_texto( $args ) {
	$clave = $args['clave'];
	printf(
		'<input type="text" class="regular-text" name="tpo_seo_ajustes[%1$s]" value="%2$s">',
		esc_attr( $clave ),
		esc_attr( (string) tpo_seo_ajuste( $clave ) )
	);
}

/**
 * Campo de imagen (ID de la biblioteca de medios) con vista previa.
 *
 * @param array $args Argumentos del campo (clave).
 */
function tpo_seo_campo_imagen( $args = array() ) {
	$clave = $args['clave'] ?? 'imagen_defecto';
	$id    = absint( tpo_seo_ajuste( $clave ) );
	echo '<div class="tpo-seo-imagen">';
	printf( '<input type="hidden" name="tpo_seo_ajustes[%1$s]" value="%2$d" class="tpo-seo-imagen__id">', esc_attr( $clave ), (int) $id );
	echo '<span class="tpo-seo-imagen__vista">' . ( $id ? wp_get_attachment_image( $id, 'medium' ) : '' ) . '</span><br>';
	echo '<button type="button" class="button tpo-seo-imagen__elegir">' . esc_html__( 'Elegir imagen', 'tpo-seo' ) . '</button> ';
	echo '<button type="button" class="button-link tpo-seo-imagen__quitar">' . esc_html__( 'Quitar', 'tpo-seo' ) . '</button>';
	if ( 'imagen_defecto' === $clave ) {
		echo '<p class="description">' . esc_html__( 'Se usa cuando la página no tiene imagen para redes ni imagen destacada. Ideal: 1200 × 630 px.', 'tpo-seo' ) . '</p>';
	}
	echo '</div>';
}

/**
 * Perfiles en redes (una dirección por línea), para sameAs de la organización.
 */
function tpo_seo_campo_perfiles() {
	printf(
		'<textarea name="tpo_seo_ajustes[perfiles]" rows="4" class="large-text code">%s</textarea><p class="description">%s</p>',
		esc_textarea( (string) tpo_seo_ajuste( 'perfiles' ) ),
		esc_html__( 'Una dirección por línea: Instagram, LinkedIn, etc.', 'tpo-seo' )
	);
}

/**
 * Casilla de noindex para categorías, etiquetas y autor.
 */
function tpo_seo_campo_noindex() {
	printf(
		'<label><input type="checkbox" name="tpo_seo_ajustes[noindex_archivos]" value="1" %s> %s</label>',
		checked( (int) tpo_seo_ajuste( 'noindex_archivos' ), 1, false ),
		esc_html__( 'No indexar categorías, etiquetas, autor ni fechas (evita contenido duplicado).', 'tpo-seo' )
	);
}

/**
 * Agrega la página Ajustes → TPO SEO.
 */
function tpo_seo_menu() {
	add_options_page( __( 'TPO SEO', 'tpo-seo' ), __( 'TPO SEO', 'tpo-seo' ), 'manage_options', 'tpo-seo', 'tpo_seo_pagina_ajustes' );
}
add_action( 'admin_menu', 'tpo_seo_menu' );

/**
 * Pinta la página de ajustes.
 */
function tpo_seo_pagina_ajustes() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'TPO SEO', 'tpo-seo' ) . '</h1>';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo muestra un aviso.
	$aviso = isset( $_GET['tpo_aviso'] ) ? sanitize_text_field( wp_unslash( $_GET['tpo_aviso'] ) ) : '';
	if ( '' !== $aviso ) {
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( $aviso ) . '</p></div>';
	}
	if ( tpo_seo_rank_math_activo() ) {
		echo '<div class="notice notice-info inline"><p>' . esc_html__( 'Rank Math está activo: TPO SEO no imprime nada en el sitio hasta que lo desactives (modo convivencia).', 'tpo-seo' ) . '</p></div>';
	}
	echo '<form method="post" action="options.php">';
	settings_fields( 'tpo_seo' );
	do_settings_sections( 'tpo-seo' );
	submit_button();
	echo '</form>';
	tpo_seo_caja_migracion();
	echo '</div>';
}

/**
 * Carga el selector de medios en la página de ajustes.
 *
 * @param string $pantalla Sufijo de la pantalla actual.
 */
function tpo_seo_scripts_ajustes( $pantalla ) {
	if ( 'settings_page_tpo-seo' !== $pantalla ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script( 'tpo-seo-medios', TPO_SEO_URL . 'assets/medios.js', array(), TPO_SEO_VERSION, array( 'strategy' => 'defer' ) );
}
add_action( 'admin_enqueue_scripts', 'tpo_seo_scripts_ajustes' );
