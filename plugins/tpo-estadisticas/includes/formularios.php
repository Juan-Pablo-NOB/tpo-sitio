<?php
/**
 * Formularios enviados: se cuentan en el servidor, cuando el plugin de formularios
 * confirma el envío. Así no cuentan los intentos con errores ni se pueden falsear desde el navegador.
 *
 * Compatibles: TPO Core, Fluent Forms, Contact Form 7, WPForms, Gravity Forms,
 * Elementor Pro, Formidable Forms y Ninja Forms.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Suma un formulario enviado.
 *
 * @param string $nombre Nombre del formulario.
 * @param string $url    Página desde la que se envió (si el plugin la informa).
 */
function tpoe_formulario_enviado( $nombre, $url = '' ) {
	if ( tpoe_es_robot() || tpoe_usuario_excluido() ) {
		return;
	}

	$url    = '' !== $url ? $url : (string) wp_get_referer();
	$id     = '' !== $url ? url_to_postid( $url ) : 0;
	$objeto = '' !== $url ? tpoe_objeto( (int) $id, $url ) : '';
	$nombre = sanitize_text_field( (string) $nombre );

	tpoe_registrar( 'form_envio', '' !== $nombre ? $nombre : __( 'Formulario', 'tpo-estadisticas' ), $objeto, wp_is_mobile() ? 1 : 0 );
}

/**
 * TPO Core: cada consulta recibida crea una entrada privada del tipo «tpo_consulta».
 *
 * @param int     $post_id ID de la consulta.
 * @param WP_Post $post    Consulta.
 * @param bool    $update  Si es una edición.
 */
function tpoe_form_tpo_core( $post_id, $post, $update ) {
	// Solo la creación desde el formulario público (entra como privada), no los borradores
	// automáticos ni las ediciones del escritorio. Ojo: admin-post.php cuenta como escritorio,
	// por eso no se usa is_admin() aquí.
	if ( $update || wp_is_post_revision( $post_id ) || 'private' !== $post->post_status ) {
		return;
	}

	$volver = isset( $_POST['tpo_volver'] ) ? esc_url_raw( wp_unslash( $_POST['tpo_volver'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing -- TPO Core ya verificó el envío; aquí solo se lee la página de origen.

	tpoe_formulario_enviado( __( 'Formulario de contacto', 'tpo-estadisticas' ), $volver );
}
add_action( 'save_post_tpo_consulta', 'tpoe_form_tpo_core', 10, 3 );

/**
 * Fluent Forms.
 *
 * @param int    $entrada_id ID de la entrada.
 * @param array  $datos      Datos enviados.
 * @param object $formulario Formulario.
 */
function tpoe_form_fluent( $entrada_id, $datos, $formulario ) {
	tpoe_formulario_enviado( is_object( $formulario ) && isset( $formulario->title ) ? $formulario->title : '' );
}
add_action( 'fluentform/submission_inserted', 'tpoe_form_fluent', 10, 3 );

/**
 * Contact Form 7.
 *
 * @param object $formulario Formulario (WPCF7_ContactForm).
 */
function tpoe_form_cf7( $formulario ) {
	tpoe_formulario_enviado( is_object( $formulario ) && method_exists( $formulario, 'title' ) ? $formulario->title() : '' );
}
add_action( 'wpcf7_mail_sent', 'tpoe_form_cf7' );

/**
 * WPForms.
 *
 * @param array $campos    Campos.
 * @param array $entrada   Entrada.
 * @param array $ajustes   Datos del formulario.
 */
function tpoe_form_wpforms( $campos, $entrada, $ajustes ) {
	tpoe_formulario_enviado( $ajustes['settings']['form_title'] ?? '' );
}
add_action( 'wpforms_process_complete', 'tpoe_form_wpforms', 10, 3 );

/**
 * Gravity Forms.
 *
 * @param array $entrada    Entrada.
 * @param array $formulario Formulario.
 */
function tpoe_form_gravity( $entrada, $formulario ) {
	tpoe_formulario_enviado( $formulario['title'] ?? '', (string) ( $entrada['source_url'] ?? '' ) );
}
add_action( 'gform_after_submission', 'tpoe_form_gravity', 10, 2 );

/**
 * Elementor Pro.
 *
 * @param object $registro Registro del formulario.
 */
function tpoe_form_elementor( $registro ) {
	$nombre = is_object( $registro ) && method_exists( $registro, 'get_form_settings' ) ? (string) $registro->get_form_settings( 'form_name' ) : '';
	tpoe_formulario_enviado( $nombre );
}
add_action( 'elementor_pro/forms/new_record', 'tpoe_form_elementor' );

/**
 * Formidable Forms.
 *
 * @param int $entrada_id    ID de la entrada.
 * @param int $formulario_id ID del formulario.
 */
function tpoe_form_formidable( $entrada_id, $formulario_id ) {
	$nombre = '';
	if ( class_exists( 'FrmForm' ) ) {
		$formulario = FrmForm::getOne( $formulario_id );
		$nombre     = is_object( $formulario ) && isset( $formulario->name ) ? $formulario->name : '';
	}
	tpoe_formulario_enviado( $nombre );
}
add_action( 'frm_after_create_entry', 'tpoe_form_formidable', 30, 2 );

/**
 * Ninja Forms.
 *
 * @param array $datos Datos del envío.
 */
function tpoe_form_ninja( $datos ) {
	tpoe_formulario_enviado( $datos['settings']['title'] ?? '' );
}
add_action( 'ninja_forms_after_submission', 'tpoe_form_ninja' );
