<?php
/**
 * Proyectos: tipo de contenido, sector y datos del sitio (URL, ubicación y tipo de web).
 *
 * Los proyectos no tienen página propia: se muestran con el bloque "Proyectos".
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Campos del proyecto: clave => etiqueta.
 *
 * @return array<string,string>
 */
function tpo_core_campos_proyecto() {
	return array(
		'tpo_url'       => __( 'Dirección del sitio (URL)', 'tpo-core' ),
		'tpo_ubicacion' => __( 'Ubicación (ej. Sevilla, ES)', 'tpo-core' ),
		'tpo_tipo'      => __( 'Tipo de web (ej. Tres páginas · WhatsApp directo)', 'tpo-core' ),
		'tpo_caso'      => __( 'Caso de estudio (opcional: dirección de una página de este sitio)', 'tpo-core' ),
	);
}

/**
 * Campos del proyecto que guardan una dirección.
 *
 * @param string $clave Clave del campo.
 * @return bool
 */
function tpo_core_campo_es_url( $clave ) {
	return in_array( $clave, array( 'tpo_url', 'tpo_caso' ), true );
}

/**
 * Adónde lleva la tarjeta de un proyecto: al caso de estudio si lo tiene, si no al sitio.
 * El carrusel de logos sigue usando la dirección del sitio.
 *
 * @param int $proyecto_id ID del proyecto.
 * @return string
 */
function tpo_core_enlace_proyecto( $proyecto_id ) {
	$caso = (string) get_post_meta( $proyecto_id, 'tpo_caso', true );

	return '' !== $caso ? $caso : (string) get_post_meta( $proyecto_id, 'tpo_url', true );
}

/**
 * Registra el tipo de contenido "Proyecto", la taxonomía "Sector" y los campos.
 */
function tpo_core_registrar_proyectos() {
	register_post_type(
		'tpo_proyecto',
		array(
			'labels'              => array(
				'name'          => __( 'Proyectos', 'tpo-core' ),
				'singular_name' => __( 'Proyecto', 'tpo-core' ),
				'add_new_item'  => __( 'Añadir proyecto', 'tpo-core' ),
				'edit_item'     => __( 'Editar proyecto', 'tpo-core' ),
				'all_items'     => __( 'Todos los proyectos', 'tpo-core' ),
				'menu_name'     => __( 'Proyectos', 'tpo-core' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-portfolio',
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes', 'custom-fields' ),
			'has_archive'         => false,
			'rewrite'             => false,
			'exclude_from_search' => true,
		)
	);

	register_taxonomy(
		'tpo_sector',
		'tpo_proyecto',
		array(
			'labels'            => array(
				'name'          => __( 'Sectores', 'tpo-core' ),
				'singular_name' => __( 'Sector', 'tpo-core' ),
				'add_new_item'  => __( 'Añadir sector', 'tpo-core' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_in_rest'      => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'rewrite'           => false,
		)
	);

	register_post_meta(
		'tpo_proyecto',
		'tpo_logo',
		array(
			'type'              => 'integer',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'absint',
			'auth_callback'     => static function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);

	foreach ( array_keys( tpo_core_campos_proyecto() ) as $clave ) {
		register_post_meta(
			'tpo_proyecto',
			$clave,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => tpo_core_campo_es_url( $clave ) ? 'esc_url_raw' : 'sanitize_text_field',
				'auth_callback'     => static function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
}
add_action( 'init', 'tpo_core_registrar_proyectos' );

/**
 * Caja "Datos del proyecto" en el editor.
 */
function tpo_core_caja_proyecto() {
	add_meta_box( 'tpo-datos-proyecto', __( 'Datos del proyecto', 'tpo-core' ), 'tpo_core_caja_proyecto_html', 'tpo_proyecto', 'normal', 'high' );
}
add_action( 'add_meta_boxes', 'tpo_core_caja_proyecto' );

/**
 * Contenido de la caja de datos.
 *
 * @param WP_Post $post Proyecto que se está editando.
 */
function tpo_core_caja_proyecto_html( $post ) {
	wp_nonce_field( 'tpo_guardar_proyecto', 'tpo_proyecto_nonce' );

	foreach ( tpo_core_campos_proyecto() as $clave => $etiqueta ) {
		$valor = get_post_meta( $post->ID, $clave, true );
		printf(
			'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="%3$s" id="%1$s" name="%1$s" value="%4$s" class="widefat"></p>',
			esc_attr( $clave ),
			esc_html( $etiqueta ),
			tpo_core_campo_es_url( $clave ) ? 'url' : 'text',
			esc_attr( $valor )
		);
	}

	// Logo del cliente (se usa en el carrusel de logos).
	$logo_id  = (int) get_post_meta( $post->ID, 'tpo_logo', true );
	$logo_url = $logo_id ? wp_get_attachment_image_url( $logo_id, 'medium' ) : '';
	?>
	<div class="tpo-logo-campo">
		<p><strong><?php esc_html_e( 'Logo del cliente', 'tpo-core' ); ?></strong></p>
		<p><img class="tpo-logo-campo__vista" src="<?php echo esc_url( $logo_url ); ?>" alt="" style="max-width:200px;height:auto;<?php echo $logo_url ? '' : 'display:none;'; ?>"></p>
		<input type="hidden" name="tpo_logo" class="tpo-logo-campo__id" value="<?php echo esc_attr( $logo_id ? $logo_id : '' ); ?>">
		<button type="button" class="button tpo-logo-campo__elegir"><?php esc_html_e( 'Elegir logo', 'tpo-core' ); ?></button>
		<button type="button" class="button-link tpo-logo-campo__quitar" <?php echo $logo_id ? '' : 'hidden'; ?>><?php esc_html_e( 'Quitar', 'tpo-core' ); ?></button>
	</div>
	<?php
	echo '<p class="description">' . esc_html__( 'La imagen destacada es la captura del sitio (16:10) y el extracto, la descripción del carrusel de Sobre mí. Si el proyecto tiene caso de estudio, la tarjeta lleva a esa página; si no, al sitio. El sector se elige en el panel lateral y el orden en "Atributos".', 'tpo-core' ) . '</p>';
}

/**
 * Guarda los datos de la caja con las comprobaciones de seguridad.
 *
 * @param int $post_id ID del proyecto.
 */
function tpo_core_guardar_proyecto( $post_id ) {
	if ( ! isset( $_POST['tpo_proyecto_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tpo_proyecto_nonce'] ) ), 'tpo_guardar_proyecto' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( array_keys( tpo_core_campos_proyecto() ) as $clave ) {
		if ( ! isset( $_POST[ $clave ] ) ) {
			continue;
		}

		$valor = wp_unslash( $_POST[ $clave ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- se sanitiza en la línea siguiente.
		$valor = tpo_core_campo_es_url( $clave ) ? esc_url_raw( $valor ) : sanitize_text_field( $valor );

		update_post_meta( $post_id, $clave, $valor );
	}
}
add_action( 'save_post_tpo_proyecto', 'tpo_core_guardar_proyecto' );

/**
 * Guarda el logo (ID de imagen de la biblioteca de medios).
 *
 * @param int $post_id ID del proyecto.
 */
function tpo_core_guardar_logo( $post_id ) {
	if ( ! isset( $_POST['tpo_proyecto_nonce'], $_POST['tpo_logo'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tpo_proyecto_nonce'] ) ), 'tpo_guardar_proyecto' ) ) {
		return;
	}

	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$logo = absint( $_POST['tpo_logo'] );

	if ( $logo && wp_attachment_is_image( $logo ) ) {
		update_post_meta( $post_id, 'tpo_logo', $logo );
	} else {
		delete_post_meta( $post_id, 'tpo_logo' );
	}
}
add_action( 'save_post_tpo_proyecto', 'tpo_core_guardar_logo' );

/**
 * Selector de la biblioteca de medios para el logo, solo en el editor de proyectos.
 *
 * @param string $pantalla Pantalla actual del escritorio.
 */
function tpo_core_scripts_admin( $pantalla ) {
	$actual = get_current_screen();

	if ( ! in_array( $pantalla, array( 'post.php', 'post-new.php' ), true ) || ! $actual || 'tpo_proyecto' !== $actual->post_type ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'tpo-core-admin-proyecto',
		TPO_CORE_URL . 'assets/admin-proyecto.js',
		array(),
		(string) filemtime( TPO_CORE_DIR . 'assets/admin-proyecto.js' ),
		array( 'in_footer' => true )
	);
	wp_localize_script(
		'tpo-core-admin-proyecto',
		'tpoProyecto',
		array(
			'titulo' => __( 'Elegí el logo del cliente', 'tpo-core' ),
			'boton'  => __( 'Usar este logo', 'tpo-core' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'tpo_core_scripts_admin' );

/**
 * Texto alternativo de la captura de un proyecto: el cargado en Medios.
 * Si está vacío devuelve cadena vacía (imagen decorativa: el nombre del proyecto ya está al lado).
 *
 * @param WP_Post|int $proyecto Proyecto.
 * @return string
 */
function tpo_core_alt_captura( $proyecto ) {
	$id = get_post_thumbnail_id( $proyecto );
	return $id ? trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) : '';
}

/**
 * Indica si la dirección de un proyecto es del propio sitio (por ejemplo, un caso de estudio):
 * esos enlaces se abren en la misma pestaña.
 *
 * @param string $url Dirección del proyecto.
 * @return bool
 */
function tpo_core_es_interna( $url ) {
	$host = wp_parse_url( (string) $url, PHP_URL_HOST );
	if ( ! $host ) {
		return '' !== (string) $url; // Ruta relativa: es del sitio.
	}
	$propio = wp_parse_url( home_url(), PHP_URL_HOST );
	return preg_replace( '#^www\.#', '', strtolower( $host ) ) === preg_replace( '#^www\.#', '', strtolower( (string) $propio ) );
}
