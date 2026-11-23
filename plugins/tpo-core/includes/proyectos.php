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
	);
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
			'supports'            => array( 'title', 'thumbnail', 'page-attributes', 'custom-fields' ),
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

	foreach ( array_keys( tpo_core_campos_proyecto() ) as $clave ) {
		register_post_meta(
			'tpo_proyecto',
			$clave,
			array(
				'type'              => 'string',
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'tpo_url' === $clave ? 'esc_url_raw' : 'sanitize_text_field',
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
			'tpo_url' === $clave ? 'url' : 'text',
			esc_attr( $valor )
		);
	}

	echo '<p class="description">' . esc_html__( 'La imagen destacada es la captura del sitio (16:10). El sector se elige en el panel lateral y el orden en "Atributos".', 'tpo-core' ) . '</p>';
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
		$valor = 'tpo_url' === $clave ? esc_url_raw( $valor ) : sanitize_text_field( $valor );

		update_post_meta( $post_id, $clave, $valor );
	}
}
add_action( 'save_post_tpo_proyecto', 'tpo_core_guardar_proyecto' );
