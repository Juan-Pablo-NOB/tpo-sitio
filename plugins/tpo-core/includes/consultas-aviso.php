<?php
/**
 * Aviso de consultas sin leer: burbuja con el número en el menú «Consultas»,
 * etiqueta «Nueva» en el listado, vista «Sin leer» y acciones para marcarlas.
 *
 * Una consulta nueva llega con el dato tpo_sin_leer = 1 (lo agrega contacto.php)
 * y deja de contarse cuando alguien la abre.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cantidad de consultas sin leer (sin contar las de la papelera).
 *
 * @return int
 */
function tpo_core_consultas_sin_leer() {
	$consulta = new WP_Query(
		array(
			'post_type'              => 'tpo_consulta',
			'post_status'            => array( 'private', 'publish' ),
			'meta_key'               => 'tpo_sin_leer', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Pocas consultas; solo en el escritorio.
			'meta_value'             => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Ídem.
			'fields'                 => 'ids',
			'posts_per_page'         => 1,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		)
	);

	return (int) $consulta->found_posts;
}

/**
 * Agrega la burbuja al menú «Consultas», como hacen WordPress con los comentarios
 * o Complianz con sus avisos.
 */
function tpo_core_burbuja_menu() {
	global $menu;

	if ( ! current_user_can( 'edit_posts' ) || ! is_array( $menu ) ) {
		return;
	}

	$cantidad = tpo_core_consultas_sin_leer();
	if ( $cantidad < 1 ) {
		return;
	}

	foreach ( $menu as $posicion => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=tpo_consulta' === $item[2] ) {
			$menu[ $posicion ][0] .= sprintf( // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Así se agregan las burbujas al menú del escritorio.
				' <span class="awaiting-mod tpo-burbuja count-%1$d"><span class="pending-count" aria-hidden="true">%2$s</span></span><span class="screen-reader-text">%3$s</span>',
				$cantidad,
				esc_html( number_format_i18n( $cantidad ) ),
				esc_html(
					sprintf(
						/* translators: %s: cantidad de consultas. */
						_n( '%s consulta sin leer', '%s consultas sin leer', $cantidad, 'tpo-core' ),
						number_format_i18n( $cantidad )
					)
				)
			);
			break;
		}
	}
}
add_action( 'admin_menu', 'tpo_core_burbuja_menu', 99 );

/**
 * Al abrir una consulta, deja de contarse como sin leer.
 */
function tpo_core_marcar_leida_al_abrir() {
	$pantalla = get_current_screen();
	if ( ! $pantalla || 'tpo_consulta' !== $pantalla->post_type || 'post' !== $pantalla->base ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo lee el ID de la consulta que se está abriendo.
	$id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	if ( $id && current_user_can( 'edit_post', $id ) ) {
		delete_post_meta( $id, 'tpo_sin_leer' );
	}
}
add_action( 'current_screen', 'tpo_core_marcar_leida_al_abrir' );

/**
 * Clase en la fila de las consultas sin leer, para resaltarlas.
 *
 * @param string[] $clases  Clases de la fila.
 * @param string[] $extra   Clases extra pedidas.
 * @param int      $post_id ID del contenido.
 * @return string[]
 */
function tpo_core_clase_sin_leer( $clases, $extra, $post_id ) {
	if ( is_admin() && 'tpo_consulta' === get_post_type( $post_id ) && get_post_meta( $post_id, 'tpo_sin_leer', true ) ) {
		$clases[] = 'tpo-sin-leer';
	}

	return $clases;
}
add_filter( 'post_class', 'tpo_core_clase_sin_leer', 10, 3 );

/**
 * Etiqueta «Nueva» junto al nombre.
 *
 * @param string[] $estados Estados que se muestran junto al título (por ejemplo «Privada»).
 * @param WP_Post  $post    Consulta.
 * @return string[]
 */
function tpo_core_estado_nueva( $estados, $post ) {
	if ( 'tpo_consulta' === $post->post_type && get_post_meta( $post->ID, 'tpo_sin_leer', true ) ) {
		$estados = array( 'tpo_nueva' => '<span class="tpo-etiqueta-nueva">' . esc_html__( 'Nueva', 'tpo-core' ) . '</span>' ) + $estados;
	}

	return $estados;
}
add_filter( 'display_post_states', 'tpo_core_estado_nueva', 10, 2 );

/**
 * Vista «Sin leer (N)» arriba del listado.
 *
 * @param array<string, string> $vistas Vistas del listado.
 * @return array<string, string>
 */
function tpo_core_vista_sin_leer( $vistas ) {
	$cantidad = tpo_core_consultas_sin_leer();
	if ( $cantidad < 1 ) {
		return $vistas;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo marca la vista activa.
	$activa = isset( $_GET['tpo_sin_leer'] );

	$vistas['tpo_sin_leer'] = sprintf(
		'<a href="%1$s"%2$s>%3$s <span class="count">(%4$s)</span></a>',
		esc_url( admin_url( 'edit.php?post_type=tpo_consulta&tpo_sin_leer=1' ) ),
		$activa ? ' class="current" aria-current="page"' : '',
		esc_html__( 'Sin leer', 'tpo-core' ),
		esc_html( number_format_i18n( $cantidad ) )
	);

	return $vistas;
}
add_filter( 'views_edit-tpo_consulta', 'tpo_core_vista_sin_leer' );

/**
 * Filtra el listado cuando se elige la vista «Sin leer».
 *
 * @param WP_Query $consulta Consulta del listado.
 */
function tpo_core_filtrar_sin_leer( $consulta ) {
	if ( ! is_admin() || ! $consulta->is_main_query() || 'tpo_consulta' !== $consulta->get( 'post_type' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Filtro de lectura del listado.
	if ( isset( $_GET['tpo_sin_leer'] ) ) {
		$consulta->set( 'meta_key', 'tpo_sin_leer' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Pocas consultas.
		$consulta->set( 'meta_value', '1' ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Ídem.
	}
}
add_action( 'pre_get_posts', 'tpo_core_filtrar_sin_leer' );

/**
 * Acciones en lote: marcar como leída o como no leída.
 *
 * @param array<string, string> $acciones Acciones del listado.
 * @return array<string, string>
 */
function tpo_core_acciones_lectura( $acciones ) {
	$acciones['tpo_leida']    = __( 'Marcar como leída', 'tpo-core' );
	$acciones['tpo_no_leida'] = __( 'Marcar como no leída', 'tpo-core' );

	return $acciones;
}
add_filter( 'bulk_actions-edit-tpo_consulta', 'tpo_core_acciones_lectura' );

/**
 * Aplica la acción en lote (WordPress ya verificó el nonce del listado).
 *
 * @param string $volver  Dirección a la que se vuelve.
 * @param string $accion  Acción elegida.
 * @param int[]  $ids     Consultas marcadas.
 * @return string
 */
function tpo_core_aplicar_lectura( $volver, $accion, $ids ) {
	if ( ! in_array( $accion, array( 'tpo_leida', 'tpo_no_leida' ), true ) ) {
		return $volver;
	}

	$cambiadas = 0;
	foreach ( array_map( 'absint', (array) $ids ) as $id ) {
		if ( ! current_user_can( 'edit_post', $id ) || 'tpo_consulta' !== get_post_type( $id ) ) {
			continue;
		}

		if ( 'tpo_leida' === $accion ) {
			delete_post_meta( $id, 'tpo_sin_leer' );
		} else {
			update_post_meta( $id, 'tpo_sin_leer', 1 );
		}
		++$cambiadas;
	}

	return add_query_arg( 'tpo_marcadas', $cambiadas, remove_query_arg( 'tpo_marcadas', $volver ) );
}
add_filter( 'handle_bulk_actions-edit-tpo_consulta', 'tpo_core_aplicar_lectura', 10, 3 );

/**
 * Estilos: burbuja y etiqueta con el color de la marca, fila sin leer resaltada.
 * Se cargan en todo el escritorio porque el menú se ve en todas las pantallas.
 */
function tpo_core_estilos_consultas() {
	wp_register_style( 'tpo-core-consultas', false, array(), TPO_CORE_VERSION );
	wp_enqueue_style( 'tpo-core-consultas' );
	wp_add_inline_style(
		'tpo-core-consultas',
		'#adminmenu .awaiting-mod.tpo-burbuja{background:#801c16;color:#fff}'
		. '#adminmenu li.current .awaiting-mod.tpo-burbuja,#adminmenu li:hover .awaiting-mod.tpo-burbuja{background:#e0574f;color:#fff}'
		. '.tpo-etiqueta-nueva{display:inline-block;padding:1px 8px;border-radius:999px;background:#801c16;color:#fff;font-size:11px;font-weight:600;line-height:18px;vertical-align:1px}'
		. '.post-type-tpo_consulta .wp-list-table tr.tpo-sin-leer>th,.post-type-tpo_consulta .wp-list-table tr.tpo-sin-leer>td{background:#fbf1f0}'
		. '.post-type-tpo_consulta .wp-list-table tr.tpo-sin-leer>th:first-child{box-shadow:inset 4px 0 0 #801c16}'
		. '.post-type-tpo_consulta tr.tpo-sin-leer .row-title{font-weight:700;color:#192a3d}'
	);
}
add_action( 'admin_enqueue_scripts', 'tpo_core_estilos_consultas' );
