<?php
/**
 * Página de ajustes del plugin (Ajustes → TPO Core).
 *
 * Usa la Settings API: WordPress se encarga del nonce, del permiso (manage_options) y de guardar.
 * Todo vive en una sola opción, tpo_core_ajustes, para no llenar la tabla wp_options.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Nombre de la opción en la base de datos. */
const TPO_CORE_OPCION = 'tpo_core_ajustes';

/**
 * Valores por defecto: genéricos, para que el plugin sirva en cualquier sitio.
 *
 * @return array
 */
function tpo_core_ajustes_predeterminados() {
	return array(
		// Formulario de contacto.
		'correo'            => get_option( 'admin_email' ),
		'limite_envios'     => 3,
		'ventana_minutos'   => 10,
		// WhatsApp.
		'whatsapp'          => '',
		'whatsapp_flotante' => true,
		// Datos del negocio para Google (schema ProfessionalService en la portada).
		'schema_activo'     => true,
		'nombre'            => get_bloginfo( 'name' ),
		'descripcion'       => get_bloginfo( 'description' ),
		'tipo_servicio'     => '',
		'fundador'          => '',
		'fundador_url'      => '',
		'calle'             => '',
		'codigo_postal'     => '',
		'localidad'         => '',
		'region'            => '',
		'pais'              => '',
		'areas'             => '',
		'redes'             => '',
		'servicios'         => '',
	);
}

/**
 * Devuelve un ajuste (o todos), completando lo que falte con los valores por defecto.
 *
 * @param string|null $clave Nombre del ajuste; null devuelve el array completo.
 * @return mixed
 */
function tpo_core_ajuste( $clave = null ) {
	$guardados = get_option( TPO_CORE_OPCION, array() );
	$ajustes   = wp_parse_args( is_array( $guardados ) ? $guardados : array(), tpo_core_ajustes_predeterminados() );

	if ( null === $clave ) {
		return $ajustes;
	}
	return $ajustes[ $clave ] ?? null;
}

/**
 * Convierte un texto de varias líneas en un array sin líneas vacías.
 *
 * @param string $texto Texto con un elemento por línea.
 * @return string[]
 */
function tpo_core_lineas( $texto ) {
	return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $texto ) ) ) );
}

/**
 * URL de WhatsApp lista para usar, o cadena vacía si no hay número cargado.
 * El tema la puede usar con function_exists( 'tpo_core_url_whatsapp' ).
 *
 * @return string
 */
function tpo_core_url_whatsapp() {
	$numero = tpo_core_ajuste( 'whatsapp' );
	return $numero ? 'https://wa.me/' . $numero : '';
}

/**
 * Registra la opción y sus campos.
 */
function tpo_core_registrar_ajustes() {
	register_setting(
		'tpo_core',
		TPO_CORE_OPCION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'tpo_core_sanitizar_ajustes',
			'default'           => array(),
			'show_in_rest'      => false,
		)
	);

	$secciones = array(
		'tpo_core_contacto' => array(
			__( 'Formulario de contacto', 'tpo-core' ),
			__( 'Adónde llegan las consultas y cuántos envíos se permiten para frenar el spam.', 'tpo-core' ),
		),
		'tpo_core_whatsapp' => array(
			__( 'WhatsApp', 'tpo-core' ),
			__( 'Número para el botón flotante en celulares y para los datos del negocio.', 'tpo-core' ),
		),
		'tpo_core_negocio'  => array(
			__( 'Datos del negocio para Google', 'tpo-core' ),
			__( 'Se publican como datos estructurados (ProfessionalService) en la portada. Los campos vacíos no se publican.', 'tpo-core' ),
		),
	);

	foreach ( $secciones as $id => $datos ) {
		add_settings_section(
			$id,
			$datos[0],
			static function () use ( $datos ) {
				echo '<p>' . esc_html( $datos[1] ) . '</p>';
			},
			'tpo-core'
		);
	}

	$campos = array(
		'correo'            => array( 'tpo_core_contacto', __( 'Correo que recibe las consultas', 'tpo-core' ), 'email', '' ),
		'limite_envios'     => array( 'tpo_core_contacto', __( 'Envíos permitidos por persona', 'tpo-core' ), 'number', __( 'Entre 1 y 20.', 'tpo-core' ), 1, 20 ),
		'ventana_minutos'   => array( 'tpo_core_contacto', __( 'En cuántos minutos', 'tpo-core' ), 'number', __( 'Pasado ese tiempo, el contador vuelve a cero (1 a 1440).', 'tpo-core' ), 1, 1440 ),
		'whatsapp'          => array( 'tpo_core_whatsapp', __( 'Número de WhatsApp', 'tpo-core' ), 'text', __( 'Con código de país, sin "+" ni espacios. Ej.: 34600111222. Vacío oculta el botón.', 'tpo-core' ) ),
		'whatsapp_flotante' => array( 'tpo_core_whatsapp', __( 'Botón flotante', 'tpo-core' ), 'checkbox', __( 'Mostrar el botón de WhatsApp en pantallas chicas', 'tpo-core' ) ),
		'schema_activo'     => array( 'tpo_core_negocio', __( 'Publicar datos', 'tpo-core' ), 'checkbox', __( 'Agregar los datos del negocio a la portada', 'tpo-core' ) ),
		'nombre'            => array( 'tpo_core_negocio', __( 'Nombre del negocio', 'tpo-core' ), 'text', '' ),
		'descripcion'       => array( 'tpo_core_negocio', __( 'Descripción', 'tpo-core' ), 'textarea', __( 'Una o dos frases sobre qué hacés.', 'tpo-core' ) ),
		'tipo_servicio'     => array( 'tpo_core_negocio', __( 'Tipo de servicio', 'tpo-core' ), 'text', __( 'Ej.: Desarrollo de sitios web.', 'tpo-core' ) ),
		'fundador'          => array( 'tpo_core_negocio', __( 'Nombre del fundador', 'tpo-core' ), 'text', __( 'Persona detrás del negocio. Ej.: Juan Pablo Righi.', 'tpo-core' ) ),
		'fundador_url'      => array( 'tpo_core_negocio', __( 'Página del fundador', 'tpo-core' ), 'url', __( 'Dirección completa de la página «Sobre mí».', 'tpo-core' ) ),
		'calle'             => array( 'tpo_core_negocio', __( 'Calle y número', 'tpo-core' ), 'text', __( 'Solo si atendés en un local. Vacío: se publica como empresa sin dirección física (lo correcto si trabajás desde casa).', 'tpo-core' ) ),
		'codigo_postal'     => array( 'tpo_core_negocio', __( 'Código postal', 'tpo-core' ), 'text', '' ),
		'localidad'         => array( 'tpo_core_negocio', __( 'Localidad', 'tpo-core' ), 'text', '' ),
		'region'            => array( 'tpo_core_negocio', __( 'Provincia o región', 'tpo-core' ), 'text', '' ),
		'pais'              => array( 'tpo_core_negocio', __( 'País', 'tpo-core' ), 'text', __( 'Código de dos letras: ES, AR, MX…', 'tpo-core' ) ),
		'areas'             => array( 'tpo_core_negocio', __( 'Países donde trabajás', 'tpo-core' ), 'textarea', __( 'Uno por línea.', 'tpo-core' ) ),
		'redes'             => array( 'tpo_core_negocio', __( 'Perfiles en redes', 'tpo-core' ), 'textarea', __( 'Una dirección completa por línea (Instagram, LinkedIn…).', 'tpo-core' ) ),
		'servicios'         => array( 'tpo_core_negocio', __( 'Servicios', 'tpo-core' ), 'textarea', __( 'Uno por línea con el formato: Nombre | Descripción | Dirección de la página.', 'tpo-core' ) ),
	);

	foreach ( $campos as $clave => $campo ) {
		add_settings_field(
			'tpo_core_' . $clave,
			$campo[1],
			'tpo_core_campo',
			'tpo-core',
			$campo[0],
			array(
				'clave'     => $clave,
				'tipo'      => $campo[2],
				'ayuda'     => $campo[3],
				'min'       => $campo[4] ?? null,
				'max'       => $campo[5] ?? null,
				// label_for enlaza el título de la fila con el campo (accesibilidad).
				'label_for' => 'checkbox' === $campo[2] ? null : 'tpo_core_' . $clave,
			)
		);
	}
}
add_action( 'admin_init', 'tpo_core_registrar_ajustes' );

/**
 * Imprime un campo según su tipo.
 *
 * @param array $args Datos del campo.
 */
function tpo_core_campo( $args ) {
	$clave  = $args['clave'];
	$id     = 'tpo_core_' . $clave;
	$nombre = TPO_CORE_OPCION . '[' . $clave . ']';
	$valor  = tpo_core_ajuste( $clave );
	$ayuda  = $args['ayuda'];

	switch ( $args['tipo'] ) {
		case 'checkbox':
			printf(
				'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
				esc_attr( $id ),
				esc_attr( $nombre ),
				checked( (bool) $valor, true, false ),
				esc_html( $ayuda )
			);
			return;

		case 'textarea':
			printf(
				'<textarea id="%1$s" name="%2$s" rows="4" class="large-text"%4$s>%3$s</textarea>',
				esc_attr( $id ),
				esc_attr( $nombre ),
				esc_textarea( (string) $valor ),
				$ayuda ? ' aria-describedby="' . esc_attr( $id . '-ayuda' ) . '"' : ''
			);
			break;

		case 'number':
			printf(
				'<input type="number" id="%1$s" name="%2$s" value="%3$s" min="%4$d" max="%5$d" class="small-text" aria-describedby="%1$s-ayuda">',
				esc_attr( $id ),
				esc_attr( $nombre ),
				esc_attr( (string) $valor ),
				(int) $args['min'],
				(int) $args['max']
			);
			break;

		default: // text y email.
			printf(
				'<input type="%1$s" id="%2$s" name="%3$s" value="%4$s" class="regular-text"%5$s>',
				esc_attr( $args['tipo'] ),
				esc_attr( $id ),
				esc_attr( $nombre ),
				esc_attr( (string) $valor ),
				$ayuda ? ' aria-describedby="' . esc_attr( $id . '-ayuda' ) . '"' : ''
			);
	}

	if ( $ayuda ) {
		printf( '<p class="description" id="%s">%s</p>', esc_attr( $id . '-ayuda' ), esc_html( $ayuda ) );
	}
}

/**
 * Limpia y valida todo lo que llega del formulario antes de guardarlo.
 *
 * @param mixed $entrada Datos enviados.
 * @return array
 */
function tpo_core_sanitizar_ajustes( $entrada ) {
	$entrada = is_array( $entrada ) ? $entrada : array();
	$actual  = tpo_core_ajuste();
	$salida  = array();

	// Correo: si no es válido se conserva el anterior y se avisa.
	$correo = sanitize_email( $entrada['correo'] ?? '' );
	if ( is_email( $correo ) ) {
		$salida['correo'] = $correo;
	} else {
		$salida['correo'] = $actual['correo'];
		add_settings_error( TPO_CORE_OPCION, 'correo', __( 'El correo no es válido. Se mantuvo el anterior.', 'tpo-core' ) );
	}

	$salida['limite_envios']   = min( 20, max( 1, absint( $entrada['limite_envios'] ?? 3 ) ) );
	$salida['ventana_minutos'] = min( 1440, max( 1, absint( $entrada['ventana_minutos'] ?? 10 ) ) );

	// WhatsApp: solo dígitos; entre 8 y 15 (formato internacional E.164) o vacío.
	$numero = preg_replace( '/\D+/', '', (string) ( $entrada['whatsapp'] ?? '' ) );
	if ( '' === $numero || ( strlen( $numero ) >= 8 && strlen( $numero ) <= 15 ) ) {
		$salida['whatsapp'] = $numero;
	} else {
		$salida['whatsapp'] = $actual['whatsapp'];
		add_settings_error( TPO_CORE_OPCION, 'whatsapp', __( 'El número de WhatsApp debe tener entre 8 y 15 dígitos. Se mantuvo el anterior.', 'tpo-core' ) );
	}

	// Casillas: si no vienen marcadas, el navegador no las envía.
	$salida['whatsapp_flotante'] = ! empty( $entrada['whatsapp_flotante'] );
	$salida['schema_activo']     = ! empty( $entrada['schema_activo'] );

	foreach ( array( 'nombre', 'tipo_servicio', 'fundador', 'calle', 'codigo_postal', 'localidad', 'region' ) as $clave ) {
		$salida[ $clave ] = sanitize_text_field( $entrada[ $clave ] ?? '' );
	}
	$salida['descripcion']  = sanitize_textarea_field( $entrada['descripcion'] ?? '' );
	$salida['fundador_url'] = esc_url_raw( $entrada['fundador_url'] ?? '', array( 'http', 'https' ) );

	$pais           = strtoupper( sanitize_text_field( $entrada['pais'] ?? '' ) );
	$salida['pais'] = preg_match( '/^[A-Z]{2}$/', $pais ) ? $pais : '';

	$salida['areas'] = implode( "\n", array_map( 'sanitize_text_field', tpo_core_lineas( $entrada['areas'] ?? '' ) ) );

	// Redes: solo direcciones http(s) válidas.
	$redes = array();
	foreach ( tpo_core_lineas( $entrada['redes'] ?? '' ) as $linea ) {
		$url = esc_url_raw( $linea, array( 'http', 'https' ) );
		if ( $url ) {
			$redes[] = $url;
		}
	}
	$salida['redes'] = implode( "\n", $redes );

	// Servicios: "Nombre | Descripción | URL"; el nombre es obligatorio, lo demás opcional.
	$servicios = array();
	foreach ( tpo_core_lineas( $entrada['servicios'] ?? '' ) as $linea ) {
		$partes = array_map( 'trim', explode( '|', $linea ) );
		$nombre = sanitize_text_field( $partes[0] ?? '' );
		if ( '' === $nombre ) {
			continue;
		}
		// rtrim quita los separadores sobrantes si faltan descripción o URL.
		$servicios[] = rtrim(
			implode(
				' | ',
				array(
					$nombre,
					sanitize_text_field( $partes[1] ?? '' ),
					esc_url_raw( $partes[2] ?? '', array( 'http', 'https' ) ),
				)
			),
			' |'
		);
	}
	$salida['servicios'] = implode( "\n", $servicios );

	return $salida;
}

/**
 * Agrega la página en Ajustes → TPO Core.
 */
function tpo_core_menu_ajustes() {
	add_options_page(
		__( 'Ajustes de TPO Core', 'tpo-core' ),
		__( 'TPO Core', 'tpo-core' ),
		'manage_options',
		'tpo-core',
		'tpo_core_pagina_ajustes'
	);
}
add_action( 'admin_menu', 'tpo_core_menu_ajustes' );

/**
 * Pinta la página de ajustes.
 */
function tpo_core_pagina_ajustes() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			// Campos ocultos con el nonce y el grupo de opciones.
			settings_fields( 'tpo_core' );
			do_settings_sections( 'tpo-core' );
			submit_button( __( 'Guardar cambios', 'tpo-core' ) );
			?>
		</form>
	</div>
	<?php
}

/**
 * Enlace "Ajustes" en la lista de plugins.
 *
 * @param string[] $enlaces Enlaces actuales.
 * @return string[]
 */
function tpo_core_enlace_ajustes( $enlaces ) {
	$enlace = sprintf(
		'<a href="%s">%s</a>',
		esc_url( admin_url( 'options-general.php?page=tpo-core' ) ),
		esc_html__( 'Ajustes', 'tpo-core' )
	);
	array_unshift( $enlaces, $enlace );
	return $enlaces;
}
add_filter( 'plugin_action_links_' . plugin_basename( TPO_CORE_FILE ), 'tpo_core_enlace_ajustes' );
