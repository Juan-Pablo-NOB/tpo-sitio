<?php
/**
 * Archivos del formulario «Inicio de proyecto».
 *
 * Cada archivo se sube por separado (con barra de progreso), así el total no queda limitado
 * por el tamaño máximo de un solo envío. Los archivos de un mismo formulario forman un «lote»
 * con un identificador aleatorio firmado. Se guardan en una carpeta privada dentro de uploads
 * (sin acceso web) y solo los descarga un usuario con permiso desde el escritorio.
 * Los lotes que nunca se enviaron se borran solos a las 48 h.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Máximo de archivos por formulario. */
const TPO_CORE_INICIO_MAX_ARCHIVOS = 40;

/**
 * Extensiones permitidas y su tipo MIME.
 *
 * @return array<string, string>
 */
function tpo_core_inicio_extensiones() {
	return array(
		// Imágenes.
		'jpg'  => 'image/jpeg',
		'jpeg' => 'image/jpeg',
		'png'  => 'image/png',
		'gif'  => 'image/gif',
		'webp' => 'image/webp',
		'avif' => 'image/avif',
		'heic' => 'image/heic',
		'heif' => 'image/heif',
		'svg'  => 'image/svg+xml',
		// Diseño.
		'ai'   => 'application/postscript',
		'eps'  => 'application/postscript',
		'psd'  => 'image/vnd.adobe.photoshop',
		// Video y audio.
		'mp4'  => 'video/mp4',
		'mov'  => 'video/quicktime',
		'webm' => 'video/webm',
		'mp3'  => 'audio/mpeg',
		'm4a'  => 'audio/mp4',
		// Documentos.
		'pdf'  => 'application/pdf',
		'txt'  => 'text/plain',
		'rtf'  => 'application/rtf',
		'doc'  => 'application/msword',
		'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		'odt'  => 'application/vnd.oasis.opendocument.text',
		'xls'  => 'application/vnd.ms-excel',
		'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
		'ppt'  => 'application/vnd.ms-powerpoint',
		'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
		// Comprimidos.
		'zip'  => 'application/zip',
		'rar'  => 'application/vnd.rar',
	);
}

/**
 * Tamaño máximo por archivo que acepta el servidor (el menor entre upload_max_filesize y post_max_size).
 *
 * @return int Bytes.
 */
function tpo_core_inicio_max_bytes() {
	return (int) wp_max_upload_size();
}

/**
 * Carpeta privada base (dentro de uploads) y su protección contra el acceso web.
 *
 * @return string Ruta absoluta, sin barra final.
 */
function tpo_core_inicio_dir_base() {
	$base = trailingslashit( wp_upload_dir( null, false )['basedir'] ) . 'tpo-inicios';
	if ( ! is_dir( $base ) ) {
		wp_mkdir_p( $base );
	}
	// Sin acceso web (Apache y LiteSpeed leen .htaccess) y sin listado de carpetas.
	if ( ! file_exists( $base . '/.htaccess' ) ) {
		file_put_contents( $base . '/.htaccess', "Require all denied\nDeny from all\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- archivo de protección propio.
	}
	if ( ! file_exists( $base . '/index.php' ) ) {
		file_put_contents( $base . '/index.php', "<?php\n// Silencio.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- archivo de protección propio.
	}
	return $base;
}

/**
 * Crea un lote nuevo para la ficha de un cliente: identificador aleatorio y firma.
 *
 * @param int $post_id ID de la ficha.
 * @return array{lote: string, firma: string}
 */
function tpo_core_inicio_nuevo_lote( $post_id ) {
	$lote = wp_generate_password( 24, false, false );
	return array(
		'lote'  => $lote,
		'firma' => wp_hash( 'tpo_inicio_lote|' . $lote . '|' . (int) $post_id ),
	);
}

/**
 * Valida el lote recibido (formato y firma de esa ficha). Devuelve el lote o una cadena vacía.
 *
 * @param string $lote    Identificador.
 * @param string $firma   Firma.
 * @param int    $post_id ID de la ficha.
 * @return string
 */
function tpo_core_inicio_lote_valido( $lote, $firma, $post_id ) {
	if ( ! preg_match( '/^[A-Za-z0-9]{24}$/', $lote ) ) {
		return '';
	}
	return hash_equals( wp_hash( 'tpo_inicio_lote|' . $lote . '|' . (int) $post_id ), (string) $firma ) ? $lote : '';
}

/**
 * Lista de archivos de un lote (guardada en un transitorio de 48 h hasta que se envía el formulario).
 *
 * @param string $lote Lote.
 * @return array<string, array{nombre: string, archivo: string, bytes: int, tipo: string}>
 */
function tpo_core_inicio_archivos_lote( $lote ) {
	$lista = get_transient( 'tpo_inicio_lote_' . $lote );
	return is_array( $lista ) ? $lista : array();
}

/**
 * Ficha y lote de una petición de archivos (token del enlace + lote firmado). Null si no son válidos.
 *
 * @return array{0: WP_Post, 1: string}|null
 */
function tpo_core_inicio_peticion_archivos() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- el nonce se verifica antes de llamar a esta función.
	$ficha = tpo_core_inicio_ficha_por_token( isset( $_POST['tpo_f'] ) ? sanitize_key( wp_unslash( $_POST['tpo_f'] ) ) : '' );
	if ( ! $ficha || 'respondido' === get_post_meta( $ficha->ID, 'tpo_estado', true ) ) {
		return null;
	}
	$lote = tpo_core_inicio_lote_valido(
		isset( $_POST['tpo_lote'] ) ? sanitize_text_field( wp_unslash( $_POST['tpo_lote'] ) ) : '',
		isset( $_POST['tpo_lote_firma'] ) ? sanitize_text_field( wp_unslash( $_POST['tpo_lote_firma'] ) ) : '',
		$ficha->ID
	);
	// phpcs:enable
	return $lote ? array( $ficha, $lote ) : null;
}

/**
 * Respuesta JSON de las acciones de archivos.
 *
 * @param bool   $ok    Resultado.
 * @param array  $datos Datos extra.
 * @param string $error Mensaje de error.
 */
function tpo_core_inicio_json( $ok, $datos = array(), $error = '' ) {
	wp_send_json( array_merge( array( 'ok' => $ok ), $datos, $error ? array( 'error' => $error ) : array() ), $ok ? 200 : 400 );
}

/**
 * Recibe un archivo (uno por petición), lo valida y lo guarda en la carpeta privada del lote.
 */
function tpo_core_inicio_subir() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- el nonce se verifica en la primera línea útil.
	if ( ! isset( $_POST['tpo_inicio_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_inicio_nonce'] ) ), 'tpo_inicio' ) ) {
		tpo_core_inicio_json( false, array(), __( 'La página venció. Recargala y volvé a elegir el archivo.', 'tpo-core' ) );
	}
	$slot = isset( $_POST['slot'] ) ? sanitize_key( wp_unslash( $_POST['slot'] ) ) : 'otros';
	// phpcs:enable
	$peticion = tpo_core_inicio_peticion_archivos();
	if ( ! $peticion || ! preg_match( '/^(m\d{1,2}|otros)$/', $slot ) ) {
		tpo_core_inicio_json( false, array(), __( 'No se pudo subir el archivo. Recargá la página.', 'tpo-core' ) );
	}
	$lote = $peticion[1];

	// Límite por conexión: 80 archivos por hora (hash de la IP; la IP no se guarda).
	$clave   = 'tpo_inicio_sub_' . substr( wp_hash( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ), 0, 20 );
	$subidas = (int) get_transient( $clave );
	if ( $subidas >= 80 ) {
		tpo_core_inicio_json( false, array(), __( 'Subiste muchos archivos seguidos. Esperá un rato o pegá un enlace de Drive.', 'tpo-core' ) );
	}

	$lista = tpo_core_inicio_archivos_lote( $lote );
	if ( count( $lista ) >= TPO_CORE_INICIO_MAX_ARCHIVOS ) {
		tpo_core_inicio_json( false, array(), __( 'Llegaste al máximo de archivos. Para el resto, pegá un enlace de Drive.', 'tpo-core' ) );
	}

	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- se valida abajo: error, tamaño, extensión y contenido.
	$archivo = isset( $_FILES['archivo'] ) && is_array( $_FILES['archivo'] ) ? $_FILES['archivo'] : array();
	if ( empty( $archivo['tmp_name'] ) || UPLOAD_ERR_OK !== (int) ( $archivo['error'] ?? 1 ) || ! is_uploaded_file( $archivo['tmp_name'] ) ) {
		tpo_core_inicio_json( false, array(), __( 'El archivo no llegó completo. Probá de nuevo.', 'tpo-core' ) );
	}
	if ( (int) $archivo['size'] > tpo_core_inicio_max_bytes() ) {
		tpo_core_inicio_json( false, array(), __( 'El archivo supera el tamaño máximo. Pegá un enlace de Drive para ese archivo.', 'tpo-core' ) );
	}

	$nombre    = sanitize_file_name( wp_basename( (string) $archivo['name'] ) );
	$permitido = tpo_core_inicio_extensiones();
	$revision  = wp_check_filetype_and_ext( $archivo['tmp_name'], $nombre, $permitido );
	$extension = strtolower( (string) pathinfo( $nombre, PATHINFO_EXTENSION ) );
	// wp_check_filetype_and_ext confirma el contenido real en imágenes; para el resto vale la extensión permitida.
	if ( ! isset( $permitido[ $extension ] ) || ( empty( $revision['ext'] ) && 0 === strpos( $permitido[ $extension ], 'image/' ) && ! in_array( $extension, array( 'svg', 'heic', 'heif', 'avif', 'psd' ), true ) ) ) {
		tpo_core_inicio_json( false, array(), __( 'Ese tipo de archivo no está permitido.', 'tpo-core' ) );
	}

	$carpeta = tpo_core_inicio_dir_base() . '/' . $lote;
	if ( ! is_dir( $carpeta ) ) {
		wp_mkdir_p( $carpeta );
	}
	// Nombre aleatorio en el servidor: el original solo se guarda como dato.
	$destino = wp_generate_password( 16, false, false ) . '.' . $extension;
	if ( ! move_uploaded_file( $archivo['tmp_name'], $carpeta . '/' . $destino ) ) {
		tpo_core_inicio_json( false, array(), __( 'No se pudo guardar el archivo. Probá de nuevo.', 'tpo-core' ) );
	}

	$id           = wp_generate_password( 10, false, false );
	$lista[ $id ] = array(
		'nombre'  => $nombre,
		'archivo' => $lote . '/' . $destino,
		'bytes'   => (int) $archivo['size'],
		'tipo'    => $permitido[ $extension ],
		'slot'    => $slot,
	);
	set_transient( 'tpo_inicio_lote_' . $lote, $lista, 2 * DAY_IN_SECONDS );
	set_transient( $clave, $subidas + 1, HOUR_IN_SECONDS );

	tpo_core_inicio_json( true, array( 'id' => $id ) );
}
add_action( 'admin_post_nopriv_tpo_inicio_subir', 'tpo_core_inicio_subir' );
add_action( 'admin_post_tpo_inicio_subir', 'tpo_core_inicio_subir' );

/**
 * Quita un archivo del lote antes de enviar el formulario.
 */
function tpo_core_inicio_quitar() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- el nonce se verifica en la primera línea útil.
	if ( ! isset( $_POST['tpo_inicio_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_inicio_nonce'] ) ), 'tpo_inicio' ) ) {
		tpo_core_inicio_json( false );
	}
	$id = isset( $_POST['id'] ) ? sanitize_key( wp_unslash( $_POST['id'] ) ) : '';
	// phpcs:enable
	$peticion = tpo_core_inicio_peticion_archivos();
	$lote     = $peticion ? $peticion[1] : '';
	$lista    = $lote ? tpo_core_inicio_archivos_lote( $lote ) : array();
	if ( ! isset( $lista[ $id ] ) ) {
		tpo_core_inicio_json( false );
	}
	wp_delete_file( tpo_core_inicio_dir_base() . '/' . $lista[ $id ]['archivo'] );
	unset( $lista[ $id ] );
	set_transient( 'tpo_inicio_lote_' . $lote, $lista, 2 * DAY_IN_SECONDS );
	tpo_core_inicio_json( true );
}
add_action( 'admin_post_nopriv_tpo_inicio_quitar', 'tpo_core_inicio_quitar' );
add_action( 'admin_post_tpo_inicio_quitar', 'tpo_core_inicio_quitar' );

/**
 * Cierra el lote al enviar el formulario: suma las descripciones, devuelve los archivos
 * y marca la carpeta como definitiva.
 *
 * @param string $lote        Lote.
 * @param array  $descripcion Descripción de cada archivo (id => texto).
 * @return array Lista de archivos.
 */
function tpo_core_inicio_cerrar_lote( $lote, $descripcion = array() ) {
	$lista = tpo_core_inicio_archivos_lote( $lote );
	foreach ( $lista as $id => $archivo ) {
		$lista[ $id ]['descripcion'] = mb_substr( (string) ( $descripcion[ $id ] ?? '' ), 0, 200 );
	}
	delete_transient( 'tpo_inicio_lote_' . $lote );
	$carpeta = tpo_core_inicio_dir_base() . '/' . $lote;
	if ( $lista && is_dir( $carpeta ) ) {
		file_put_contents( $carpeta . '/.enviado', '1' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- marca propia para la limpieza.
	}
	return array_values( $lista );
}

/**
 * Descarga un archivo desde el escritorio (solo usuarios que pueden ver ese inicio de proyecto).
 */
function tpo_core_inicio_descargar() {
	$post_id = isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0;
	$n       = isset( $_GET['n'] ) ? absint( $_GET['n'] ) : 0;
	check_admin_referer( 'tpo_inicio_archivo_' . $post_id );
	if ( 'tpo_inicio' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_die( esc_html__( 'No tenés permiso para ver este archivo.', 'tpo-core' ), '', array( 'response' => 403 ) );
	}
	$lista = (array) get_post_meta( $post_id, 'tpo_archivos', true );
	if ( empty( $lista[ $n ]['archivo'] ) ) {
		wp_die( esc_html__( 'El archivo no existe.', 'tpo-core' ), '', array( 'response' => 404 ) );
	}
	$ruta = realpath( tpo_core_inicio_dir_base() . '/' . $lista[ $n ]['archivo'] );
	if ( ! $ruta || 0 !== strpos( $ruta, realpath( tpo_core_inicio_dir_base() ) ) || ! is_file( $ruta ) ) {
		wp_die( esc_html__( 'El archivo no existe.', 'tpo-core' ), '', array( 'response' => 404 ) );
	}

	nocache_headers();
	header( 'Content-Type: application/octet-stream' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Content-Disposition: attachment; filename="' . str_replace( array( '"', "\r", "\n" ), '', $lista[ $n ]['nombre'] ) . '"' );
	header( 'Content-Length: ' . filesize( $ruta ) );
	readfile( $ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- descarga directa del archivo.
	exit;
}
add_action( 'admin_post_tpo_inicio_archivo', 'tpo_core_inicio_descargar' );

/**
 * Enlace de descarga (con nonce) para el escritorio.
 *
 * @param int $post_id ID del inicio de proyecto.
 * @param int $n       Posición del archivo.
 * @return string
 */
function tpo_core_inicio_url_archivo( $post_id, $n ) {
	return wp_nonce_url(
		add_query_arg(
			array(
				'action' => 'tpo_inicio_archivo',
				'id'     => $post_id,
				'n'      => $n,
			),
			admin_url( 'admin-post.php' )
		),
		'tpo_inicio_archivo_' . $post_id
	);
}

/**
 * Borra la carpeta de un lote con todos sus archivos.
 *
 * @param string $lote Lote.
 */
function tpo_core_inicio_borrar_carpeta( $lote ) {
	if ( ! preg_match( '/^[A-Za-z0-9]{24}$/', (string) $lote ) ) {
		return;
	}
	$carpeta = tpo_core_inicio_dir_base() . '/' . $lote;
	if ( ! is_dir( $carpeta ) ) {
		return;
	}
	foreach ( (array) glob( $carpeta . '/{,.}*', GLOB_BRACE ) as $archivo ) {
		if ( is_file( $archivo ) ) {
			wp_delete_file( $archivo );
		}
	}
	rmdir( $carpeta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir -- carpeta propia, ya vacía.
}

/**
 * Al borrar definitivamente un inicio de proyecto, borra también sus archivos.
 *
 * @param int $post_id ID.
 */
function tpo_core_inicio_al_borrar( $post_id ) {
	if ( 'tpo_inicio' === get_post_type( $post_id ) ) {
		tpo_core_inicio_borrar_carpeta( (string) get_post_meta( $post_id, 'tpo_lote', true ) );
	}
}
add_action( 'before_delete_post', 'tpo_core_inicio_al_borrar' );

/**
 * Limpieza diaria: borra los lotes que nunca se enviaron y tienen más de 48 h.
 */
function tpo_core_inicio_limpiar_lotes() {
	foreach ( (array) glob( tpo_core_inicio_dir_base() . '/*', GLOB_ONLYDIR ) as $carpeta ) {
		if ( ! file_exists( $carpeta . '/.enviado' ) && filemtime( $carpeta ) < time() - 2 * DAY_IN_SECONDS ) {
			tpo_core_inicio_borrar_carpeta( basename( $carpeta ) );
		}
	}
}
add_action( 'tpo_core_inicio_limpieza', 'tpo_core_inicio_limpiar_lotes' );

/**
 * Programa la limpieza diaria si no está programada.
 */
function tpo_core_inicio_programar_limpieza() {
	if ( ! wp_next_scheduled( 'tpo_core_inicio_limpieza' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'tpo_core_inicio_limpieza' );
	}
}
add_action( 'init', 'tpo_core_inicio_programar_limpieza' );
