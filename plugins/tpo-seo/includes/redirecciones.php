<?php
/**
 * Redirecciones 301 y monitor de errores 404.
 *
 * - Lista propia de redirecciones (Herramientas → Redirecciones), con importación desde Rank Math.
 * - Redirección automática cuando cambia la dirección (slug) de una página o entrada publicada.
 * - Registro de las direcciones que dan 404, para crear la redirección que falta.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normaliza una dirección a su ruta: sin dominio, sin parámetros, sin barras al inicio y al final, en minúsculas.
 *
 * @param string $url Dirección completa o ruta.
 * @return string
 */
function tpo_seo_ruta( $url ) {
	$ruta = (string) wp_parse_url( (string) $url, PHP_URL_PATH );
	$base = trim( (string) wp_parse_url( home_url(), PHP_URL_PATH ), '/' );
	$ruta = trim( rawurldecode( $ruta ), '/' );

	if ( '' !== $base && 0 === strpos( $ruta, $base . '/' ) ) {
		$ruta = substr( $ruta, strlen( $base ) + 1 );
	}

	return mb_strtolower( $ruta );
}

/**
 * Lista de redirecciones guardadas.
 *
 * @return array Ruta de origen => array( 'destino' => URL, 'tipo' => 301|302, 'creada' => fecha ).
 */
function tpo_seo_redirecciones() {
	$lista = get_option( 'tpo_seo_redirecciones', array() );
	return is_array( $lista ) ? $lista : array();
}

/**
 * Agrega (o reemplaza) una redirección. Evita bucles: borra la que tenga como origen el destino nuevo.
 *
 * @param string $origen  Dirección o ruta de origen.
 * @param string $destino Dirección de destino.
 * @param int    $tipo    301 o 302.
 * @return bool Verdadero si se guardó.
 */
function tpo_seo_agregar_redireccion( $origen, $destino, $tipo = 301 ) {
	$origen  = tpo_seo_ruta( $origen );
	$destino = esc_url_raw( (string) $destino );
	$interna = false !== strpos( $destino, (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	if ( '' === $origen || '' === $destino || ( $interna && tpo_seo_ruta( $destino ) === $origen ) ) {
		return false;
	}

	$lista = tpo_seo_redirecciones();
	unset( $lista[ tpo_seo_ruta( $destino ) ] );
	$lista[ $origen ] = array(
		'destino' => $destino,
		'tipo'    => 302 === (int) $tipo ? 302 : 301,
		'creada'  => current_time( 'mysql' ),
	);

	return update_option( 'tpo_seo_redirecciones', $lista, true );
}

/**
 * Aplica las redirecciones y registra los 404 (sin Rank Math).
 */
function tpo_seo_aplicar_redirecciones() {
	if ( ! tpo_seo_activo_en_front() || is_admin() ) {
		return;
	}

	$pedido = isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '';
	$ruta   = tpo_seo_ruta( $pedido );
	$lista  = tpo_seo_redirecciones();

	if ( '' !== $ruta && isset( $lista[ $ruta ] ) ) {
		$impactos          = (array) get_option( 'tpo_seo_impactos', array() );
		$impactos[ $ruta ] = array(
			'n'      => (int) ( $impactos[ $ruta ]['n'] ?? 0 ) + 1,
			'ultimo' => current_time( 'mysql' ),
		);
		update_option( 'tpo_seo_impactos', $impactos, false );

		// wp_redirect (no wp_safe_redirect): el destino lo cargó un administrador y puede ser externo.
		wp_redirect( $lista[ $ruta ]['destino'], (int) $lista[ $ruta ]['tipo'], 'TPO SEO' ); // phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect
		exit;
	}

	if ( is_404() && '' !== $ruta && ! preg_match( '/\.(php|env|sql|bak|zip|ini|log)$|^(wp-|xmlrpc|\.well-known)/i', $ruta ) ) {
		$errores = (array) get_option( 'tpo_seo_404', array() );
		$previo  = $errores[ $ruta ] ?? array( 'n' => 0 );
		unset( $errores[ $ruta ] );
		$errores[ $ruta ] = array(
			'n'      => (int) $previo['n'] + 1,
			'ultimo' => current_time( 'mysql' ),
		);
		// Se conservan las 200 más recientes.
		if ( count( $errores ) > 200 ) {
			$errores = array_slice( $errores, -200, null, true );
		}
		update_option( 'tpo_seo_404', $errores, false );
	}
}
add_action( 'template_redirect', 'tpo_seo_aplicar_redirecciones', 0 );

/**
 * Redirección automática cuando cambia la dirección de una página o entrada publicada.
 *
 * @param int     $post_id ID de la entrada.
 * @param WP_Post $despues Entrada después de guardar.
 * @param WP_Post $antes   Entrada antes de guardar.
 */
function tpo_seo_redireccion_por_cambio( $post_id, $despues, $antes ) {
	if ( 'publish' !== $antes->post_status || 'publish' !== $despues->post_status || ! in_array( $despues->post_type, tpo_seo_tipos(), true ) ) {
		return;
	}
	if ( $antes->post_name === $despues->post_name && $antes->post_parent === $despues->post_parent ) {
		return;
	}

	$anterior = get_permalink( $antes );
	$nueva    = get_permalink( $post_id );
	if ( $anterior && $nueva && tpo_seo_ruta( $anterior ) !== tpo_seo_ruta( $nueva ) ) {
		tpo_seo_agregar_redireccion( $anterior, $nueva );
	}
}
add_action( 'post_updated', 'tpo_seo_redireccion_por_cambio', 10, 3 );

/**
 * Importa las redirecciones activas de Rank Math (tabla wp_rank_math_redirections).
 *
 * @return int Cantidad importada.
 */
function tpo_seo_importar_rank_math() {
	global $wpdb;

	$tabla = $wpdb->prefix . 'rank_math_redirections';
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- importación puntual.
	if ( $tabla !== $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $tabla ) ) ) {
		return 0;
	}

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- tabla con prefijo propio, sin datos externos.
	$filas = $wpdb->get_results( "SELECT sources, url_to, header_code FROM {$tabla} WHERE status = 'active'" );
	$total = 0;

	foreach ( (array) $filas as $fila ) {
		$origenes = maybe_unserialize( $fila->sources );
		foreach ( (array) $origenes as $origen ) {
			// Solo coincidencias exactas: las de tipo «contiene» o expresión regular no se importan.
			if ( is_array( $origen ) && 'exact' === ( $origen['comparison'] ?? '' ) && tpo_seo_agregar_redireccion( (string) $origen['pattern'], (string) $fila->url_to, (int) $fila->header_code ) ) {
				++$total;
			}
		}
	}

	return $total;
}

/**
 * Página Herramientas → Redirecciones.
 */
function tpo_seo_menu_redirecciones() {
	add_management_page( __( 'Redirecciones', 'tpo-seo' ), __( 'Redirecciones', 'tpo-seo' ), 'manage_options', 'tpo-seo-redirecciones', 'tpo_seo_pagina_redirecciones' );
}
add_action( 'admin_menu', 'tpo_seo_menu_redirecciones' );

/**
 * Pinta la página de redirecciones y errores 404.
 */
function tpo_seo_pagina_redirecciones() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$lista    = tpo_seo_redirecciones();
	$impactos = (array) get_option( 'tpo_seo_impactos', array() );
	$errores  = array_reverse( (array) get_option( 'tpo_seo_404', array() ), true );
	$accion   = admin_url( 'admin-post.php' );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo muestra un aviso y un valor de formulario.
	$aviso = isset( $_GET['tpo_aviso'] ) ? sanitize_text_field( wp_unslash( $_GET['tpo_aviso'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- valor sugerido para el formulario.
	$sugerido = isset( $_GET['origen'] ) ? sanitize_text_field( wp_unslash( $_GET['origen'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Redirecciones', 'tpo-seo' ); ?></h1>
		<?php if ( '' !== $aviso ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $aviso ); ?></p></div>
		<?php endif; ?>
		<?php if ( tpo_seo_rank_math_activo() ) : ?>
			<div class="notice notice-info inline"><p><?php esc_html_e( 'Rank Math está activo: estas redirecciones se aplican recién cuando lo desactives. Mientras tanto funcionan las de Rank Math.', 'tpo-seo' ); ?></p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Agregar redirección', 'tpo-seo' ); ?></h2>
		<form method="post" action="<?php echo esc_url( $accion ); ?>">
			<?php wp_nonce_field( 'tpo_seo_redireccion' ); ?>
			<input type="hidden" name="action" value="tpo_seo_redireccion_agregar">
			<p>
				<label><?php esc_html_e( 'Desde (ruta)', 'tpo-seo' ); ?><br>
				<input type="text" name="origen" class="regular-text" value="<?php echo esc_attr( $sugerido ); ?>" placeholder="pagina-vieja/" required></label>
			</p>
			<p>
				<label><?php esc_html_e( 'Hacia (dirección completa)', 'tpo-seo' ); ?><br>
				<input type="url" name="destino" class="regular-text" placeholder="<?php echo esc_attr( home_url( '/pagina-nueva/' ) ); ?>" required></label>
			</p>
			<p>
				<label><input type="radio" name="tipo" value="301" checked> <?php esc_html_e( '301 permanente', 'tpo-seo' ); ?></label>
				<label><input type="radio" name="tipo" value="302"> <?php esc_html_e( '302 temporal', 'tpo-seo' ); ?></label>
			</p>
			<?php submit_button( __( 'Agregar', 'tpo-seo' ), 'primary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Redirecciones activas', 'tpo-seo' ); ?> (<?php echo (int) count( $lista ); ?>)</h2>
		<form method="post" action="<?php echo esc_url( $accion ); ?>" style="margin-bottom:12px">
			<?php wp_nonce_field( 'tpo_seo_redireccion' ); ?>
			<input type="hidden" name="action" value="tpo_seo_redireccion_importar">
			<?php submit_button( __( 'Importar desde Rank Math', 'tpo-seo' ), 'secondary', 'submit', false ); ?>
		</form>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Desde', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Hacia', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Tipo', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Visitas', 'tpo-seo' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php if ( ! $lista ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'Todavía no hay redirecciones.', 'tpo-seo' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( $lista as $origen => $datos ) : ?>
				<tr>
					<td><code>/<?php echo esc_html( $origen ); ?></code></td>
					<td><a href="<?php echo esc_url( $datos['destino'] ); ?>"><?php echo esc_html( $datos['destino'] ); ?></a></td>
					<td><?php echo (int) $datos['tipo']; ?></td>
					<td><?php echo (int) ( $impactos[ $origen ]['n'] ?? 0 ); ?></td>
					<td><a class="button-link-delete" href="
					<?php
					echo esc_url(
						wp_nonce_url(
							add_query_arg(
								array(
									'action' => 'tpo_seo_redireccion_borrar',
									'origen' => rawurlencode( $origen ),
								),
								$accion
							),
							'tpo_seo_redireccion'
						)
					);
					?>
															"><?php esc_html_e( 'Borrar', 'tpo-seo' ); ?></a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<h2><?php esc_html_e( 'Errores 404 recientes', 'tpo-seo' ); ?></h2>
		<p class="description"><?php esc_html_e( 'Direcciones de tu sitio que alguien pidió y no existen. Si una tiene visitas, creale una redirección.', 'tpo-seo' ); ?></p>
		<table class="widefat striped">
			<thead><tr><th><?php esc_html_e( 'Dirección', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Veces', 'tpo-seo' ); ?></th><th><?php esc_html_e( 'Última vez', 'tpo-seo' ); ?></th><th></th></tr></thead>
			<tbody>
			<?php if ( ! $errores ) : ?>
				<tr><td colspan="4"><?php esc_html_e( 'Sin errores registrados.', 'tpo-seo' ); ?></td></tr>
			<?php endif; ?>
			<?php foreach ( array_slice( $errores, 0, 100, true ) as $ruta => $datos ) : ?>
				<tr>
					<td><code>/<?php echo esc_html( $ruta ); ?></code></td>
					<td><?php echo (int) $datos['n']; ?></td>
					<td><?php echo esc_html( (string) $datos['ultimo'] ); ?></td>
					<td><a href="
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
									"><?php esc_html_e( 'Crear redirección', 'tpo-seo' ); ?></a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
		<?php if ( $errores ) : ?>
			<form method="post" action="<?php echo esc_url( $accion ); ?>" style="margin-top:12px">
				<?php wp_nonce_field( 'tpo_seo_redireccion' ); ?>
				<input type="hidden" name="action" value="tpo_seo_404_limpiar">
				<?php submit_button( __( 'Vaciar la lista de errores', 'tpo-seo' ), 'secondary', 'submit', false ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Comprueba permisos de las acciones de esta página (el nonce se verifica en cada acción).
 */
function tpo_seo_verificar_accion() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'No tenés permiso para hacer esto.', 'tpo-seo' ) );
	}
}

/**
 * Vuelve a la página de redirecciones con un aviso.
 *
 * @param string $aviso Texto del aviso.
 */
function tpo_seo_volver( $aviso ) {
	wp_safe_redirect(
		add_query_arg(
			array(
				'page'      => 'tpo-seo-redirecciones',
				'tpo_aviso' => rawurlencode( $aviso ),
			),
			admin_url( 'tools.php' )
		)
	);
	exit;
}

/**
 * Acción: agregar redirección.
 */
function tpo_seo_accion_agregar() {
	tpo_seo_verificar_accion();
	check_admin_referer( 'tpo_seo_redireccion' );
	$origen  = isset( $_POST['origen'] ) ? sanitize_text_field( wp_unslash( $_POST['origen'] ) ) : '';
	$destino = isset( $_POST['destino'] ) ? esc_url_raw( wp_unslash( $_POST['destino'] ) ) : '';
	$tipo    = isset( $_POST['tipo'] ) ? absint( $_POST['tipo'] ) : 301;

	if ( tpo_seo_agregar_redireccion( $origen, $destino, $tipo ) ) {
		$errores = (array) get_option( 'tpo_seo_404', array() );
		unset( $errores[ tpo_seo_ruta( $origen ) ] );
		update_option( 'tpo_seo_404', $errores, false );
		tpo_seo_volver( __( 'Redirección agregada.', 'tpo-seo' ) );
	}
	tpo_seo_volver( __( 'No se pudo agregar: revisá el origen y el destino.', 'tpo-seo' ) );
}
add_action( 'admin_post_tpo_seo_redireccion_agregar', 'tpo_seo_accion_agregar' );

/**
 * Acción: borrar redirección.
 */
function tpo_seo_accion_borrar() {
	tpo_seo_verificar_accion();
	check_admin_referer( 'tpo_seo_redireccion' );
	$origen = isset( $_GET['origen'] ) ? tpo_seo_ruta( sanitize_text_field( wp_unslash( $_GET['origen'] ) ) ) : '';
	$lista  = tpo_seo_redirecciones();
	unset( $lista[ $origen ] );
	update_option( 'tpo_seo_redirecciones', $lista, true );
	tpo_seo_volver( __( 'Redirección borrada.', 'tpo-seo' ) );
}
add_action( 'admin_post_tpo_seo_redireccion_borrar', 'tpo_seo_accion_borrar' );

/**
 * Acción: importar desde Rank Math.
 */
function tpo_seo_accion_importar() {
	tpo_seo_verificar_accion();
	check_admin_referer( 'tpo_seo_redireccion' );
	/* translators: %d: cantidad de redirecciones importadas. */
	tpo_seo_volver( sprintf( __( 'Se importaron %d redirecciones de Rank Math.', 'tpo-seo' ), tpo_seo_importar_rank_math() ) );
}
add_action( 'admin_post_tpo_seo_redireccion_importar', 'tpo_seo_accion_importar' );

/**
 * Acción: vaciar la lista de 404.
 */
function tpo_seo_accion_limpiar_404() {
	tpo_seo_verificar_accion();
	check_admin_referer( 'tpo_seo_redireccion' );
	delete_option( 'tpo_seo_404' );
	tpo_seo_volver( __( 'Lista de errores vaciada.', 'tpo-seo' ) );
}
add_action( 'admin_post_tpo_seo_404_limpiar', 'tpo_seo_accion_limpiar_404' );
