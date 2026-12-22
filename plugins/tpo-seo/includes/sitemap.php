<?php
/**
 * Mapa del sitio (el de WordPress, ajustado) y llms.txt.
 *
 * - Sin usuarios ni archivos noindex; sin las páginas marcadas como noindex.
 * - Fecha de última modificación en cada dirección.
 * - /sitemap_index.xml (la dirección de Rank Math, ya enviada a Search Console) redirige al de WordPress.
 * - /llms.txt con las páginas y entradas indexables, para los buscadores con IA.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * IDs de entradas marcadas como noindex (propio o de Rank Math). Se guarda en caché.
 *
 * @return int[]
 */
function tpo_seo_ids_noindex() {
	$ids = get_transient( 'tpo_seo_ids_noindex' );
	if ( is_array( $ids ) ) {
		return $ids;
	}

	$ids      = array();
	$posibles = get_posts(
		array(
			'post_type'      => tpo_seo_tipos(),
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- se calcula una vez y queda en caché.
			'meta_query'     => array(
				'relation' => 'OR',
				array(
					'key'     => '_tpo_seo_noindex',
					'compare' => 'EXISTS',
				),
				array(
					'key'     => 'rank_math_robots',
					'value'   => 'noindex',
					'compare' => 'LIKE',
				),
			),
		)
	);
	foreach ( $posibles as $id ) {
		if ( tpo_seo_dato( (int) $id, 'noindex' ) ) {
			$ids[] = (int) $id;
		}
	}

	set_transient( 'tpo_seo_ids_noindex', $ids, DAY_IN_SECONDS );

	return $ids;
}

/**
 * Borra las cachés (noindex y llms.txt) al guardar o borrar contenido.
 */
function tpo_seo_borrar_caches() {
	delete_transient( 'tpo_seo_ids_noindex' );
	delete_transient( 'tpo_seo_llms' );
}
add_action( 'save_post', 'tpo_seo_borrar_caches' );
add_action( 'deleted_post', 'tpo_seo_borrar_caches' );
add_action( 'update_option_tpo_seo_ajustes', 'tpo_seo_borrar_caches' );

/**
 * Sin el listado de usuarios en el mapa del sitio.
 *
 * @param WP_Sitemaps_Provider|false $proveedor Proveedor.
 * @param string                     $nombre    Nombre del proveedor.
 * @return WP_Sitemaps_Provider|false
 */
function tpo_seo_sitemap_proveedores( $proveedor, $nombre ) {
	return 'users' === $nombre ? false : $proveedor;
}
add_filter( 'wp_sitemaps_add_provider', 'tpo_seo_sitemap_proveedores', 10, 2 );

/**
 * Sin categorías ni etiquetas si están marcadas como noindex.
 *
 * @param array $taxonomias Taxonomías incluidas.
 * @return array
 */
function tpo_seo_sitemap_taxonomias( $taxonomias ) {
	return tpo_seo_ajuste( 'noindex_archivos' ) ? array() : $taxonomias;
}
add_filter( 'wp_sitemaps_taxonomies', 'tpo_seo_sitemap_taxonomias' );

/**
 * Sin las entradas marcadas como noindex.
 *
 * @param array $args Argumentos de la consulta.
 * @return array
 */
function tpo_seo_sitemap_consulta( $args ) {
	$args['post__not_in'] = array_merge( (array) ( $args['post__not_in'] ?? array() ), tpo_seo_ids_noindex() ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- lista corta y en caché.
	return $args;
}
add_filter( 'wp_sitemaps_posts_query_args', 'tpo_seo_sitemap_consulta' );

/**
 * Fecha de última modificación en cada dirección.
 *
 * @param array   $entrada Datos de la dirección.
 * @param WP_Post $post    Entrada.
 * @return array
 */
function tpo_seo_sitemap_fecha( $entrada, $post ) {
	$entrada['lastmod'] = get_post_modified_time( 'c', true, $post );
	return $entrada;
}
add_filter( 'wp_sitemaps_posts_entry', 'tpo_seo_sitemap_fecha', 10, 2 );

/**
 * Contenido de llms.txt: nombre, descripción, mapa del sitio, páginas y entradas indexables.
 *
 * @return string
 */
function tpo_seo_llms_texto() {
	$texto = get_transient( 'tpo_seo_llms' );
	if ( is_string( $texto ) ) {
		return $texto;
	}

	$lineas = array( '# ' . get_bloginfo( 'name' ), '' );
	$lema   = get_bloginfo( 'description' );
	if ( '' !== $lema ) {
		$lineas[] = '> ' . $lema;
		$lineas[] = '';
	}
	$lineas[] = '## ' . __( 'Mapa del sitio', 'tpo-seo' );
	$lineas[] = '- [' . __( 'Mapa del sitio XML', 'tpo-seo' ) . '](' . home_url( '/wp-sitemap.xml' ) . ')';

	$secciones = array(
		'page' => __( 'Páginas', 'tpo-seo' ),
		'post' => __( 'Entradas', 'tpo-seo' ),
	);
	foreach ( $secciones as $tipo => $titulo ) {
		$ids = get_posts(
			array(
				'post_type'      => $tipo,
				'post_status'    => 'publish',
				'posts_per_page' => 100,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'orderby'        => 'page' === $tipo ? 'menu_order title' : 'date',
				'order'          => 'page' === $tipo ? 'ASC' : 'DESC',
				'post__not_in'   => tpo_seo_ids_noindex(), // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- lista corta y en caché.
			)
		);
		if ( ! $ids ) {
			continue;
		}
		$lineas[] = '';
		$lineas[] = '## ' . $titulo;
		foreach ( $ids as $id ) {
			$descripcion = (string) tpo_seo_dato( (int) $id, 'descripcion' );
			$descripcion = tpo_seo_variables( '' !== $descripcion ? $descripcion : tpo_seo_resumen( (int) $id ), array( '%title%' => get_the_title( $id ) ) );
			$lineas[]    = sprintf( '- [%1$s](%2$s)%3$s', wp_strip_all_tags( get_the_title( $id ) ), get_permalink( $id ), '' !== $descripcion ? ': ' . $descripcion : '' );
		}
	}

	$texto = implode( "\n", $lineas ) . "\n";
	set_transient( 'tpo_seo_llms', $texto, DAY_IN_SECONDS );

	return $texto;
}

/**
 * Responde /llms.txt y redirige /sitemap_index.xml al mapa de WordPress (sin Rank Math).
 */
function tpo_seo_rutas_propias() {
	if ( ! tpo_seo_activo_en_front() || is_admin() ) {
		return;
	}

	$ruta = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ), '/' );
	$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( '' !== $base && 0 === strpos( $ruta, $base . '/' ) ) {
		$ruta = substr( $ruta, strlen( $base ) + 1 );
	}

	if ( 'llms.txt' === $ruta ) {
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo tpo_seo_llms_texto(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- texto plano.
		exit;
	}

	if ( in_array( $ruta, array( 'sitemap_index.xml', 'sitemap.xml', 'page-sitemap.xml', 'post-sitemap.xml' ), true ) ) {
		wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301, 'TPO SEO' );
		exit;
	}
}
add_action( 'init', 'tpo_seo_rutas_propias', 1 );
