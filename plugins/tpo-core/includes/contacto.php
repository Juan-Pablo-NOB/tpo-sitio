<?php
/**
 * Formulario de contacto propio: guarda cada consulta como entrada privada y avisa por correo.
 *
 * Seguridad: nonce, campo trampa (honeypot), tiempo mínimo de llenado, límite de envíos por IP
 * y validación/sanitización de cada campo. No guarda la IP: solo un hash temporal para el límite.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registra el tipo de contenido privado "Consultas" (solo lectura en el escritorio).
 */
function tpo_core_registrar_consultas() {
	register_post_type(
		'tpo_consulta',
		array(
			'labels'              => array(
				'name'          => __( 'Consultas', 'tpo-core' ),
				'singular_name' => __( 'Consulta', 'tpo-core' ),
				'menu_name'     => __( 'Consultas', 'tpo-core' ),
				'all_items'     => __( 'Todas las consultas', 'tpo-core' ),
				'edit_item'     => __( 'Ver consulta', 'tpo-core' ),
				'search_items'  => __( 'Buscar consultas', 'tpo-core' ),
				'not_found'     => __( 'Todavía no llegó ninguna consulta.', 'tpo-core' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'menu_position'       => 26,
			'menu_icon'           => 'dashicons-email-alt',
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			// Nadie las crea a mano: solo llegan desde el formulario.
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);
}
add_action( 'init', 'tpo_core_registrar_consultas' );

/**
 * URL de la política de privacidad (la que está marcada en Ajustes → Privacidad).
 *
 * @return string
 */
function tpo_core_url_privacidad() {
	$url = get_privacy_policy_url();
	return $url ? $url : home_url( '/politica-de-privacidad/' );
}

/**
 * La página que muestra el formulario no se guarda en caché: el nonce vence a las 12-24 h
 * y una copia vieja haría fallar los envíos. Avisa a LiteSpeed (su API) y a cualquier
 * otro plugin de caché que respete DONOTCACHEPAGE.
 */
function tpo_core_no_cachear_pagina() {
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound -- Constante estándar que leen los plugins de caché.
	}
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Acción propia de LiteSpeed Cache.
	do_action( 'litespeed_control_set_nocache', 'tpo-core: formulario de contacto con nonce' );
	if ( ! headers_sent() ) {
		nocache_headers();
	}
}

/**
 * Devuelve el HTML del formulario. Lo usa el bloque tpo/formulario.
 *
 * @param string $atributos_envoltorio Atributos HTML ya escapados del contenedor del bloque.
 * @return string
 */
function tpo_core_formulario_html( $atributos_envoltorio = '' ) {
	tpo_core_no_cachear_pagina();

	// Estado que llega por la URL cuando el envío se hizo sin JavaScript.
	$estado = isset( $_GET['tpo_consulta'] ) ? sanitize_key( wp_unslash( $_GET['tpo_consulta'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo muestra un aviso.

	ob_start();
	?>
<div <?php echo $atributos_envoltorio; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- llega escapado desde get_block_wrapper_attributes(). ?>>
	<form class="tpo-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate<?php echo 'ok' === $estado ? ' hidden' : ''; ?>>
		<input type="hidden" name="action" value="tpo_contacto">
		<input type="hidden" name="tpo_t" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="tpo_volver" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'tpo_contacto', 'tpo_contacto_nonce' ); ?>

		<p class="tpo-form__campo">
			<label for="tpo-nombre"><?php esc_html_e( 'Nombre', 'tpo-core' ); ?></label>
			<input id="tpo-nombre" name="nombre" type="text" autocomplete="name" required maxlength="100" aria-describedby="tpo-nombre-error">
			<em class="tpo-form__error" id="tpo-nombre-error"><?php esc_html_e( 'Contame tu nombre.', 'tpo-core' ); ?></em>
		</p>

		<p class="tpo-form__campo">
			<label for="tpo-email"><?php esc_html_e( 'Correo electrónico', 'tpo-core' ); ?></label>
			<input id="tpo-email" name="email" type="email" autocomplete="email" required maxlength="120" aria-describedby="tpo-email-error">
			<em class="tpo-form__error" id="tpo-email-error"><?php esc_html_e( 'Revisá el correo electrónico.', 'tpo-core' ); ?></em>
		</p>

		<p class="tpo-form__campo">
			<label for="tpo-mensaje"><?php esc_html_e( 'Contame brevemente sobre tu proyecto o consulta', 'tpo-core' ); ?></label>
			<textarea id="tpo-mensaje" name="mensaje" rows="3" required minlength="10" maxlength="3000" aria-describedby="tpo-mensaje-error"></textarea>
			<em class="tpo-form__error" id="tpo-mensaje-error"><?php esc_html_e( 'Escribí unas líneas sobre tu proyecto.', 'tpo-core' ); ?></em>
		</p>

		<?php /* Campo trampa: invisible para personas, los robots lo completan. */ ?>
		<p class="tpo-form__trampa" aria-hidden="true">
			<label for="tpo-sitio"><?php esc_html_e( 'No completes este campo', 'tpo-core' ); ?></label>
			<input id="tpo-sitio" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
		</p>

		<p class="tpo-form__campo tpo-form__campo--check">
			<input id="tpo-acepto" name="acepto" type="checkbox" value="1" required aria-describedby="tpo-acepto-error">
			<label for="tpo-acepto">
				<?php
				printf(
					/* translators: %s: enlace a la política de privacidad. */
					esc_html__( 'Acepto la %s', 'tpo-core' ),
					'<a href="' . esc_url( tpo_core_url_privacidad() ) . '">' . esc_html__( 'política de privacidad', 'tpo-core' ) . '</a>'
				);
				?>
			</label>
			<em class="tpo-form__error" id="tpo-acepto-error"><?php esc_html_e( 'Necesito tu consentimiento para responderte.', 'tpo-core' ); ?></em>
		</p>

		<p class="tpo-form__legal"><?php esc_html_e( 'Uso tus datos solo para responder tu consulta. No los comparto con nadie.', 'tpo-core' ); ?></p>

		<div class="wp-block-buttons">
			<div class="wp-block-button"><button class="wp-block-button__link wp-element-button" type="submit" data-enviando="<?php esc_attr_e( 'Enviando…', 'tpo-core' ); ?>"><?php esc_html_e( 'Enviar consulta', 'tpo-core' ); ?></button></div>
		</div>

		<p class="tpo-form__aviso" role="alert" data-limite="<?php esc_attr_e( 'Recibí varias consultas seguidas desde tu conexión. Probá de nuevo en unos minutos o escribime por WhatsApp.', 'tpo-core' ); ?>"<?php echo in_array( $estado, array( 'error', 'limite' ), true ) ? '' : ' hidden'; ?>>
			<?php
			echo 'limite' === $estado
				? esc_html__( 'Recibí varias consultas seguidas desde tu conexión. Probá de nuevo en unos minutos o escribime por WhatsApp.', 'tpo-core' )
				: esc_html__( 'No se pudo enviar la consulta. Revisá los datos o escribime por WhatsApp.', 'tpo-core' );
			?>
		</p>
	</form>

	<div class="tpo-form__ok" role="status" tabindex="-1"<?php echo 'ok' === $estado ? '' : ' hidden'; ?>>
		<svg viewBox="0 0 52 52" aria-hidden="true" focusable="false"><circle cx="26" cy="26" r="24"/><path d="M15 27l7 7 15-15"/></svg>
		<div>
			<p class="tpo-form__ok-titulo"><?php esc_html_e( '¡Consulta enviada!', 'tpo-core' ); ?></p>
			<p><?php esc_html_e( 'Gracias por escribirme. Te respondo a la brevedad al correo que dejaste. Si es urgente, escribime por WhatsApp.', 'tpo-core' ); ?></p>
		</div>
	</div>
</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Clave temporal para el límite de envíos (hash de la IP con la sal del sitio; la IP no se guarda).
 *
 * @return string
 */
function tpo_core_clave_limite() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return 'tpo_contacto_' . substr( wp_hash( $ip ), 0, 20 );
}

/**
 * Procesa el envío (con y sin JavaScript). Con JS responde JSON; sin JS redirige con el estado.
 */
function tpo_core_procesar_contacto() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- el nonce se verifica en la primera validación.
	$es_ajax = isset( $_POST['tpo_ajax'] );
	$volver  = isset( $_POST['tpo_volver'] ) ? esc_url_raw( wp_unslash( $_POST['tpo_volver'] ) ) : home_url( '/presupuesto-de-pagina-web/' );
	$volver  = wp_validate_redirect( $volver, home_url( '/presupuesto-de-pagina-web/' ) );

	$responder = static function ( $estado, $errores = array() ) use ( $es_ajax, $volver ) {
		if ( $es_ajax ) {
			wp_send_json(
				array(
					'estado'  => $estado,
					'errores' => $errores,
				),
				'ok' === $estado ? 200 : 400
			);
		}
		wp_safe_redirect( add_query_arg( 'tpo_consulta', $estado, $volver ) . '#formulario' );
		exit;
	};

	if ( ! isset( $_POST['tpo_contacto_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_contacto_nonce'] ) ), 'tpo_contacto' ) ) {
		$responder( 'error' );
	}

	// Robots: campo trampa completo o envío en menos de 3 segundos. Se finge éxito para no darles pistas.
	$trampa = isset( $_POST['sitio_web'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_web'] ) ) : '';
	$tiempo = isset( $_POST['tpo_t'] ) ? absint( $_POST['tpo_t'] ) : 0;
	if ( '' !== $trampa || ( time() - $tiempo ) < 3 ) {
		$responder( 'ok' );
	}

	$clave  = tpo_core_clave_limite();
	$envios = (int) get_transient( $clave );
	if ( $envios >= (int) tpo_core_ajuste( 'limite_envios' ) ) {
		$responder( 'limite' );
	}

	$nombre  = isset( $_POST['nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['nombre'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$mensaje = isset( $_POST['mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mensaje'] ) ) : '';
	$acepto  = ! empty( $_POST['acepto'] );
	// phpcs:enable

	$errores = array();
	if ( mb_strlen( $nombre ) < 2 || mb_strlen( $nombre ) > 100 ) {
		$errores[] = 'nombre';
	}
	if ( ! is_email( $email ) ) {
		$errores[] = 'email';
	}
	if ( mb_strlen( $mensaje ) < 10 || mb_strlen( $mensaje ) > 3000 ) {
		$errores[] = 'mensaje';
	}
	if ( ! $acepto ) {
		$errores[] = 'acepto';
	}
	if ( $errores ) {
		$responder( 'error', $errores );
	}

	set_transient( $clave, $envios + 1, (int) tpo_core_ajuste( 'ventana_minutos' ) * MINUTE_IN_SECONDS );

	// Copia en el escritorio: si el correo falla, la consulta no se pierde.
	$id = wp_insert_post(
		array(
			'post_type'    => 'tpo_consulta',
			'post_status'  => 'private',
			'post_title'   => $nombre,
			'post_content' => $mensaje,
			'meta_input'   => array(
				'tpo_email'      => $email,
				'tpo_consentido' => current_time( 'mysql' ),
				'tpo_correo_ok'  => 0,
				// Se cuenta como «sin leer» hasta que alguien la abre (ver consultas-aviso.php).
				'tpo_sin_leer'   => 1,
			),
		),
		true
	);

	// El correo sale de Ajustes → TPO Core; el filtro permite cambiarlo desde código.
	$destino = apply_filters( 'tpo_core_correo_consultas', tpo_core_ajuste( 'correo' ) );
	$asunto  = sprintf(
		/* translators: %s: nombre de quien consulta. */
		__( 'Nueva consulta desde la web: %s', 'tpo-core' ),
		$nombre
	);
	$cuerpo = sprintf(
		/* translators: 1: nombre, 2: correo, 3: mensaje. */
		__( "Nombre: %1\$s\nCorreo: %2\$s\n\nMensaje:\n%3\$s\n\n—\nAceptó la política de privacidad.", 'tpo-core' ),
		$nombre,
		$email,
		$mensaje
	);
	// Responder al correo contesta directamente a quien escribió.
	// Sin comas, punto y coma, comillas ni <>: el nombre no puede sumar otra dirección a la cabecera.
	$nombre_cabecera = trim( str_replace( array( ',', ';', '<', '>', '"', '\\' ), '', $nombre ) );
	$cabeceras       = array( 'Reply-To: "' . $nombre_cabecera . '" <' . $email . '>' );

	$enviado = wp_mail( $destino, $asunto, $cuerpo, $cabeceras );

	if ( ! is_wp_error( $id ) ) {
		update_post_meta( $id, 'tpo_correo_ok', $enviado ? 1 : 0 );
	}

	// Aunque el correo falle, la consulta quedó guardada: para quien escribe, el envío fue correcto.
	if ( is_wp_error( $id ) && ! $enviado ) {
		$responder( 'error' );
	}

	$responder( 'ok' );
}
add_action( 'admin_post_nopriv_tpo_contacto', 'tpo_core_procesar_contacto' );
add_action( 'admin_post_tpo_contacto', 'tpo_core_procesar_contacto' );

/**
 * Columnas del listado de consultas en el escritorio.
 *
 * @param array $columnas Columnas por defecto.
 * @return array
 */
function tpo_core_columnas_consultas( $columnas ) {
	return array(
		'cb'         => $columnas['cb'],
		'title'      => __( 'Nombre', 'tpo-core' ),
		'tpo_email'  => __( 'Correo', 'tpo-core' ),
		'tpo_correo' => __( 'Aviso por correo', 'tpo-core' ),
		'date'       => __( 'Fecha', 'tpo-core' ),
	);
}
add_filter( 'manage_tpo_consulta_posts_columns', 'tpo_core_columnas_consultas' );

/**
 * Contenido de las columnas propias.
 *
 * @param string $columna Nombre de la columna.
 * @param int    $post_id ID de la consulta.
 */
function tpo_core_columna_consulta( $columna, $post_id ) {
	if ( 'tpo_email' === $columna ) {
		$email = get_post_meta( $post_id, 'tpo_email', true );
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	}
	if ( 'tpo_correo' === $columna ) {
		echo get_post_meta( $post_id, 'tpo_correo_ok', true ) ? esc_html__( 'Enviado', 'tpo-core' ) : '<strong>' . esc_html__( 'Falló', 'tpo-core' ) . '</strong>';
	}
}
add_action( 'manage_tpo_consulta_posts_custom_column', 'tpo_core_columna_consulta', 10, 2 );

/**
 * Caja de solo lectura con el mensaje al abrir una consulta.
 */
function tpo_core_caja_consulta() {
	add_meta_box(
		'tpo-consulta',
		__( 'Mensaje', 'tpo-core' ),
		static function ( $post ) {
			$email = get_post_meta( $post->ID, 'tpo_email', true );
			printf(
				'<p><strong>%1$s</strong> <a href="%2$s">%3$s</a></p><div style="white-space:pre-wrap">%4$s</div><p><em>%5$s %6$s</em></p>',
				esc_html__( 'Correo:', 'tpo-core' ),
				esc_url( 'mailto:' . $email ),
				esc_html( $email ),
				esc_html( $post->post_content ),
				esc_html__( 'Aceptó la política de privacidad el', 'tpo-core' ),
				esc_html( (string) get_post_meta( $post->ID, 'tpo_consentido', true ) )
			);
		},
		'tpo_consulta',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_tpo_consulta', 'tpo_core_caja_consulta' );
