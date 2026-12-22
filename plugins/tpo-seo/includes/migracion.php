<?php
/**
 * Copia de los datos de Rank Math a los campos propios, para poder borrar Rank Math.
 *
 * Copia por entrada: título, descripción, palabra clave, canónica, imagen para redes, noindex,
 * título y descripción para redes, tipo de página y los esquemas cargados a mano.
 * Nunca pisa un dato propio que ya exista.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ¿Quedan datos de Rank Math sin copiar? (marca guardada al terminar la copia).
 *
 * @return bool
 */
function tpo_seo_migracion_hecha() {
	return (bool) get_option( 'tpo_seo_migracion_rm', false );
}

/**
 * Copia los datos de Rank Math de todas las entradas a los campos propios.
 *
 * @return array Cantidad de entradas revisadas y de datos copiados.
 */
function tpo_seo_copiar_rank_math() {
	global $wpdb;

	$ids = get_posts(
		array(
			'post_type'      => tpo_seo_tipos(),
			'post_status'    => array( 'publish', 'draft', 'pending', 'future', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	$copiados = 0;
	foreach ( $ids as $id ) {
		$id = (int) $id;

		foreach ( tpo_seo_campos() as $corta => $par ) {
			list( $propio, $ajeno ) = $par;
			if ( metadata_exists( 'post', $id, $propio ) ) {
				continue;
			}

			// tpo_seo_dato() ya resuelve el valor de Rank Math (lista de robots, imagen por dirección...).
			$valor = tpo_seo_dato( $id, $corta );
			if ( 'esquema' === $corta ) {
				$valor = tpo_seo_es_articulo( $id ) && 'post' !== get_post_type( $id ) ? 'article' : ( in_array( $valor, array( 'AboutPage', 'ContactPage', 'CollectionPage' ), true ) ? $valor : '' );
			}
			if ( '' === $valor || false === $valor || null === $valor || 0 === $valor ) {
				continue;
			}
			if ( ! metadata_exists( 'post', $id, $ajeno ) && ! in_array( $corta, array( 'imagen', 'esquema' ), true ) ) {
				continue;
			}

			update_post_meta( $id, $propio, is_bool( $valor ) ? (int) $valor : $valor );
			++$copiados;
		}

		// Esquemas cargados a mano: se copian conservando su identificador (schema-ID).
		if ( ! metadata_exists( 'post', $id, '_tpo_seo_esquemas' ) ) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- copia puntual.
			$filas    = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE post_id = %d AND meta_key LIKE %s", $id, $wpdb->esc_like( 'rank_math_schema_' ) . '%' ) );
			$esquemas = array();
			foreach ( (array) $filas as $fila ) {
				$esquema = maybe_unserialize( $fila->meta_value );
				if ( is_array( $esquema ) && ! empty( $esquema['@type'] ) ) {
					$esquema['tpo_id'] = 'schema-' . (int) $fila->meta_id;
					$esquemas[]        = $esquema;
				}
			}
			if ( $esquemas ) {
				update_post_meta( $id, '_tpo_seo_esquemas', $esquemas );
				++$copiados;
			}
		}
	}

	update_option( 'tpo_seo_migracion_rm', current_time( 'mysql' ), false );
	tpo_seo_borrar_caches();

	return array(
		'entradas' => count( $ids ),
		'datos'    => $copiados,
	);
}

/**
 * Acción del botón «Copiar datos de Rank Math» (Ajustes → TPO SEO).
 */
function tpo_seo_accion_copiar_rm() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tenés permiso para hacer esto.', 'tpo-seo' ) );
	}
	check_admin_referer( 'tpo_seo_copiar_rm' );

	$resultado = tpo_seo_copiar_rank_math();
	$aviso     = sprintf(
		/* translators: 1: datos copiados, 2: entradas revisadas. */
		__( 'Listo: se copiaron %1$d datos de %2$d entradas y páginas. Ya podés borrar Rank Math.', 'tpo-seo' ),
		$resultado['datos'],
		$resultado['entradas']
	);

	wp_safe_redirect(
		add_query_arg(
			array(
				'page'      => 'tpo-seo',
				'tpo_aviso' => rawurlencode( $aviso ),
			),
			admin_url( 'options-general.php' )
		)
	);
	exit;
}
add_action( 'admin_post_tpo_seo_copiar_rm', 'tpo_seo_accion_copiar_rm' );

/**
 * Caja de la copia en la página de ajustes.
 */
function tpo_seo_caja_migracion() {
	echo '<hr><h2>' . esc_html__( 'Datos de Rank Math', 'tpo-seo' ) . '</h2>';

	if ( tpo_seo_migracion_hecha() ) {
		/* translators: %s: fecha y hora de la copia. */
		echo '<p>' . esc_html( sprintf( __( 'Los datos ya se copiaron (%s). Si borrás Rank Math no se pierde nada.', 'tpo-seo' ), (string) get_option( 'tpo_seo_migracion_rm' ) ) ) . '</p>';
	} else {
		echo '<p>' . esc_html__( 'Copia a TPO SEO los títulos, descripciones, imágenes y esquemas que guardó Rank Math en cada página. No pisa lo que ya cargaste en TPO SEO. Hacelo antes de borrar Rank Math.', 'tpo-seo' ) . '</p>';
	}

	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'tpo_seo_copiar_rm' );
	echo '<input type="hidden" name="action" value="tpo_seo_copiar_rm">';
	submit_button( tpo_seo_migracion_hecha() ? __( 'Copiar de nuevo', 'tpo-seo' ) : __( 'Copiar datos de Rank Math', 'tpo-seo' ), 'secondary', 'submit', false );
	echo '</form>';
}
