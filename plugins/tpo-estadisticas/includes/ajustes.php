<?php
/**
 * Ajustes del plugin: valores por defecto, lectura y pantalla en Ajustes → TPO Estadísticas.
 *
 * @package TPO_Estadisticas
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Métricas que se pueden activar o desactivar, agrupadas como se muestran en los ajustes.
 *
 * @return array<string, array<string, string>> Grupo → (clave → etiqueta).
 */
function tpoe_metricas() {
	return array(
		__( 'Contactos', 'tpo-estadisticas' ) => array(
			'llamar'      => __( 'Clics en llamar (enlaces de teléfono)', 'tpo-estadisticas' ),
			'whatsapp'    => __( 'Clics en WhatsApp (botón flotante y enlaces)', 'tpo-estadisticas' ),
			'email'       => __( 'Clics en email', 'tpo-estadisticas' ),
			'formularios' => __( 'Formularios enviados y abandonados', 'tpo-estadisticas' ),
			'botones'     => __( 'Botones elegidos (ver «Botones a medir»)', 'tpo-estadisticas' ),
			'copias'      => __( 'Copian tu teléfono o tu correo (sin hacer clic)', 'tpo-estadisticas' ),
			'redes'       => __( 'Clics en redes sociales', 'tpo-estadisticas' ),
			'mapas'       => __( 'Clics en «Cómo llegar» / mapas', 'tpo-estadisticas' ),
			'descargas'   => __( 'Descargas de archivos (PDF, documentos…)', 'tpo-estadisticas' ),
		),
		__( 'Visitas', 'tpo-estadisticas' )   => array(
			'vistas'    => __( 'Páginas vistas', 'tpo-estadisticas' ),
			'origen'    => __( 'De dónde llegan (Google, redes, IA, otras webs)', 'tpo-estadisticas' ),
			'campanias' => __( 'Campañas (enlaces con etiquetas utm)', 'tpo-estadisticas' ),
			'pais'      => __( 'País (solo si el sitio usa Cloudflare)', 'tpo-estadisticas' ),
			'error404'  => __( 'Páginas no encontradas (404)', 'tpo-estadisticas' ),
			'salidas'   => __( 'Clics en enlaces a otras webs', 'tpo-estadisticas' ),
		),
		__( 'Lectura', 'tpo-estadisticas' )   => array(
			'lectura' => __( 'Hasta dónde leen (mitad y final de la página)', 'tpo-estadisticas' ),
			'tiempo'  => __( 'Cuánto tiempo se quedan en cada página', 'tpo-estadisticas' ),
		),
	);
}

/**
 * Lista plana de las claves de métricas.
 *
 * @return string[]
 */
function tpoe_claves_metricas() {
	$claves = array();
	foreach ( tpoe_metricas() as $grupo ) {
		$claves = array_merge( $claves, array_keys( $grupo ) );
	}

	return $claves;
}

/**
 * Valores por defecto: todo activo, sin contar administradores ni editores,
 * datos por 24 meses y panel visible solo para administradores.
 *
 * @return array
 */
function tpoe_ajustes_defecto() {
	return array(
		'metricas'         => tpoe_claves_metricas(),
		'roles_excluidos'  => array( 'administrator', 'editor' ),
		'selector_flot'    => '',
		'botones'          => '',
		'botones_activos'  => null,
		'botones_listados' => array(),
		'meses'            => 24,
		'roles_ver'        => array( 'administrator' ),
		'informe_activo'   => false,
		'informe_correos'  => '',
		'informe_logo'     => '',
		'informe_logo_id'  => 0,
	);
}

/**
 * Devuelve un ajuste (o todos), completando con los valores por defecto.
 *
 * @param string $clave Clave del ajuste; vacío para todos.
 * @return mixed
 */
function tpoe_ajuste( $clave = '' ) {
	$guardados = get_option( 'tpoe_ajustes', array() );
	$ajustes   = wp_parse_args( is_array( $guardados ) ? $guardados : array(), tpoe_ajustes_defecto() );

	if ( '' === $clave ) {
		return $ajustes;
	}

	return $ajustes[ $clave ] ?? null;
}

/**
 * ¿Está activa una métrica?
 *
 * @param string $metrica Clave de la métrica.
 * @return bool
 */
function tpoe_metrica_activa( $metrica ) {
	return in_array( $metrica, (array) tpoe_ajuste( 'metricas' ), true );
}

/**
 * Lee las líneas de «Botones a medir»: «selector CSS | nombre que se muestra».
 *
 * @return array<int, array{selector: string, nombre: string}>
 */
function tpoe_botones() {
	$botones = array();
	$lineas  = preg_split( '/\r\n|\r|\n/', (string) tpoe_ajuste( 'botones' ) );

	foreach ( $lineas as $linea ) {
		$partes   = array_map( 'trim', explode( '|', $linea, 2 ) );
		$selector = $partes[0] ?? '';
		$nombre   = $partes[1] ?? '';

		if ( '' === $selector ) {
			continue;
		}

		$botones[] = array(
			'selector' => $selector,
			'nombre'   => '' !== $nombre ? $nombre : $selector,
		);
	}

	return $botones;
}

/**
 * Limpia lo que llega del formulario de ajustes.
 *
 * @param mixed $entrada Valores enviados.
 * @return array
 */
function tpoe_sanear_ajustes( $entrada ) {
	$entrada = is_array( $entrada ) ? $entrada : array();
	$roles   = array_keys( wp_roles()->get_names() );

	$metricas = array_values( array_intersect( (array) ( $entrada['metricas'] ?? array() ), tpoe_claves_metricas() ) );
	$excluir  = array_values( array_intersect( (array) ( $entrada['roles_excluidos'] ?? array() ), $roles ) );
	$ver      = array_values( array_intersect( (array) ( $entrada['roles_ver'] ?? array() ), $roles ) );
	$meses    = absint( $entrada['meses'] ?? 24 );

	// El administrador siempre puede ver el panel.
	if ( ! in_array( 'administrator', $ver, true ) ) {
		$ver[] = 'administrator';
	}

	// Botones: una línea por botón; se quitan etiquetas y caracteres de control.
	$botones = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) ( $entrada['botones'] ?? '' ) ) as $linea ) {
		$linea = trim( wp_strip_all_tags( $linea ) );
		if ( '' !== $linea ) {
			$botones[] = mb_substr( $linea, 0, 200 );
		}
	}

	$flotante = (string) ( $entrada['selector_flot'] ?? '' );

	// Logo del informe: una imagen PNG, JPG o GIF de la biblioteca de medios.
	$logo_id = absint( $entrada['informe_logo_id'] ?? 0 );
	if ( $logo_id && ! in_array( get_post_mime_type( $logo_id ), array( 'image/png', 'image/jpeg', 'image/gif' ), true ) ) {
		$logo_id = 0;
	}
	$logo_url = $logo_id ? '' : trim( (string) ( $entrada['informe_logo'] ?? '' ) );

	// Botones elegidos: solo si el formulario trajo la lista; si no, se conserva lo guardado.
	$solo_ids = static function ( $lista ) {
		return array_values(
			array_unique(
				array_filter(
					array_map( 'sanitize_key', (array) $lista ),
					static function ( $id ) {
						return (bool) preg_match( '/^[a-f0-9]{12}$/', $id );
					}
				)
			)
		);
	};
	$activos  = tpoe_ajuste( 'botones_activos' );
	$listados = (array) tpoe_ajuste( 'botones_listados' );
	if ( ! empty( $entrada['botones_lista'] ) ) {
		$activos  = $solo_ids( $entrada['botones_activos'] ?? array() );
		$listados = $solo_ids( $entrada['botones_listados'] ?? array() );
	}

	return array(
		'metricas'         => array_map( 'sanitize_key', $metricas ),
		'roles_excluidos'  => array_map( 'sanitize_key', $excluir ),
		'selector_flot'    => mb_substr( trim( wp_strip_all_tags( $flotante ) ), 0, 200 ),
		'botones'          => implode( "\n", array_slice( $botones, 0, 30 ) ),
		'botones_activos'  => $activos,
		'botones_listados' => $listados,
		'meses'            => in_array( $meses, array( 6, 12, 24, 36 ), true ) ? $meses : 24,
		'roles_ver'        => array_map( 'sanitize_key', $ver ),
		'informe_activo'   => ! empty( $entrada['informe_activo'] ),
		'informe_correos'  => tpoe_sanear_correos( (string) ( $entrada['informe_correos'] ?? '' ) ),
		'informe_logo'     => '' === $logo_url ? '' : esc_url_raw( $logo_url, array( 'https', 'http' ) ),
		'informe_logo_id'  => $logo_id,
	);
}

/**
 * Deja solo correos válidos, separados por coma.
 *
 * @param string $texto Correos escritos en el campo.
 * @return string
 */
function tpoe_sanear_correos( $texto ) {
	$correos = array();
	foreach ( preg_split( '/[\s,;]+/', $texto ) as $correo ) {
		$correo = sanitize_email( $correo );
		if ( is_email( $correo ) ) {
			$correos[] = strtolower( $correo );
		}
	}

	return implode( ', ', array_slice( array_unique( $correos ), 0, 10 ) );
}

/**
 * Registra el ajuste para la API de ajustes de WordPress.
 */
function tpoe_registrar_ajustes() {
	register_setting(
		'tpoe_ajustes',
		'tpoe_ajustes',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'tpoe_sanear_ajustes',
			'default'           => tpoe_ajustes_defecto(),
		)
	);
}
add_action( 'admin_init', 'tpoe_registrar_ajustes' );

/**
 * Agrega la página Ajustes → TPO Estadísticas.
 */
function tpoe_menu_ajustes() {
	add_options_page(
		__( 'TPO Estadísticas', 'tpo-estadisticas' ),
		__( 'TPO Estadísticas', 'tpo-estadisticas' ),
		'manage_options',
		'tpo-estadisticas',
		'tpoe_pagina_ajustes'
	);
}
add_action( 'admin_menu', 'tpoe_menu_ajustes' );

/**
 * Casillas de roles.
 *
 * @param string   $campo   Nombre del campo dentro de tpoe_ajustes.
 * @param string[] $marcados Roles marcados.
 * @param string[] $fijos    Roles marcados y bloqueados.
 */
function tpoe_casillas_roles( $campo, $marcados, $fijos = array() ) {
	foreach ( wp_roles()->get_names() as $rol => $nombre ) {
		$fijo = in_array( $rol, $fijos, true );
		printf(
			'<label class="tpoe-casilla"><input type="checkbox" name="tpoe_ajustes[%1$s][]" value="%2$s"%3$s%4$s> %5$s</label>',
			esc_attr( $campo ),
			esc_attr( $rol ),
			checked( $fijo || in_array( $rol, $marcados, true ), true, false ),
			$fijo ? ' disabled' : '',
			esc_html( translate_user_role( $nombre ) )
		);
		if ( $fijo ) {
			// Las casillas deshabilitadas no se envían: se manda el valor oculto.
			printf( '<input type="hidden" name="tpoe_ajustes[%1$s][]" value="%2$s">', esc_attr( $campo ), esc_attr( $rol ) );
		}
	}
}

/**
 * Pantalla de ajustes.
 */
function tpoe_pagina_ajustes() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$ajustes = tpoe_ajuste();
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo muestra el resultado de la prueba.
	$prueba = isset( $_GET['tpoe_prueba'] ) ? sanitize_key( wp_unslash( $_GET['tpoe_prueba'] ) ) : '';
	?>
	<div class="wrap tpoe-ajustes">
		<h1><?php esc_html_e( 'TPO Estadísticas', 'tpo-estadisticas' ); ?></h1>

		<?php if ( 'ok' === $prueba ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Informe de prueba enviado. Revisá la bandeja de entrada (y la de spam).', 'tpo-estadisticas' ); ?></p></div>
		<?php elseif ( 'error' === $prueba ) : ?>
			<div class="notice notice-error is-dismissible"><p><?php esc_html_e( 'No se pudo enviar el informe. Revisá que el sitio pueda enviar correos (por ejemplo, con un plugin SMTP).', 'tpo-estadisticas' ); ?></p></div>
		<?php endif; ?>
		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Solo muestra el resultado de la búsqueda.
		if ( isset( $_GET['tpoe_botones'] ) ) :
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Ídem.
			$tpoe_cantidad = absint( wp_unslash( $_GET['tpoe_botones'] ) );
			?>
			<div class="notice notice-success is-dismissible"><p>
				<?php
				/* translators: %s: cantidad de botones. */
				echo esc_html( sprintf( _n( 'Búsqueda terminada: se encontró %s botón.', 'Búsqueda terminada: se encontraron %s botones.', $tpoe_cantidad, 'tpo-estadisticas' ), number_format_i18n( $tpoe_cantidad ) ) );
				?>
			</p></div>
		<?php endif; ?>
		<p><?php esc_html_e( 'Elegí qué se mide en este sitio. No se usan cookies ni se guarda ningún dato de quien visita: solo totales por día.', 'tpo-estadisticas' ); ?></p>

		<form action="options.php" method="post">
			<?php settings_fields( 'tpoe_ajustes' ); ?>

			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Qué medir', 'tpo-estadisticas' ); ?></th>
					<td>
						<?php foreach ( tpoe_metricas() as $grupo => $metricas ) : ?>
							<fieldset class="tpoe-grupo">
								<legend><strong><?php echo esc_html( $grupo ); ?></strong></legend>
								<?php foreach ( $metricas as $clave => $etiqueta ) : ?>
									<label class="tpoe-casilla">
										<input type="checkbox" name="tpoe_ajustes[metricas][]" value="<?php echo esc_attr( $clave ); ?>" <?php checked( in_array( $clave, (array) $ajustes['metricas'], true ) ); ?>>
										<?php echo esc_html( $etiqueta ); ?>
									</label>
								<?php endforeach; ?>
							</fieldset>
						<?php endforeach; ?>
					</td>
				</tr>
				<tr id="tpoe-botones">
					<th scope="row"><?php esc_html_e( 'Botones a medir', 'tpo-estadisticas' ); ?></th>
					<td>
						<?php tpoe_campo_botones(); ?>

						<details class="tpoe-avanzado">
							<summary><?php esc_html_e( 'Avanzado: medir botones por selector CSS', 'tpo-estadisticas' ); ?></summary>
							<label for="tpoe-botones-css" class="screen-reader-text"><?php esc_html_e( 'Botones por selector CSS', 'tpo-estadisticas' ); ?></label>
							<textarea id="tpoe-botones-css" name="tpoe_ajustes[botones]" rows="3" class="large-text code" aria-describedby="tpoe-botones-ayuda"><?php echo esc_textarea( (string) $ajustes['botones'] ); ?></textarea>
							<p class="description" id="tpoe-botones-ayuda">
								<?php esc_html_e( 'Para botones que no aparecen en la lista (por ejemplo, los que se agregan con JavaScript). Una línea por botón: selector CSS | nombre que se muestra. Ejemplo: .boton-presupuesto | Pedir presupuesto. También se mide cualquier elemento con el atributo data-tpoe="Nombre".', 'tpo-estadisticas' ); ?>
							</p>
							<p>
								<label for="tpoe-flotante"><strong><?php esc_html_e( 'Botón flotante de WhatsApp', 'tpo-estadisticas' ); ?></strong></label><br>
								<input type="text" id="tpoe-flotante" name="tpoe_ajustes[selector_flot]" value="<?php echo esc_attr( (string) $ajustes['selector_flot'] ); ?>" class="regular-text code" placeholder=".mi-boton-whatsapp" aria-describedby="tpoe-flotante-ayuda">
							</p>
							<p class="description" id="tpoe-flotante-ayuda"><?php esc_html_e( 'Los clics en WhatsApp se separan solos según dónde está el botón: cabecera, pie, contenido o botón flotante (el que queda fijo en la pantalla). Completá esto solo si el flotante no se reconoce bien.', 'tpo-estadisticas' ); ?></p>
						</details>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'No contar las visitas de', 'tpo-estadisticas' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Roles que no se cuentan', 'tpo-estadisticas' ); ?></legend>
							<?php tpoe_casillas_roles( 'roles_excluidos', (array) $ajustes['roles_excluidos'] ); ?>
						</fieldset>
						<p class="description"><?php esc_html_e( 'Las visitas de estos usuarios, con la sesión iniciada, no se cuentan. Los robots conocidos nunca se cuentan.', 'tpo-estadisticas' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Pueden ver las estadísticas', 'tpo-estadisticas' ); ?></th>
					<td>
						<fieldset>
							<legend class="screen-reader-text"><?php esc_html_e( 'Roles que ven las estadísticas', 'tpo-estadisticas' ); ?></legend>
							<?php tpoe_casillas_roles( 'roles_ver', (array) $ajustes['roles_ver'], array( 'administrator' ) ); ?>
						</fieldset>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="tpoe-meses"><?php esc_html_e( 'Guardar los datos durante', 'tpo-estadisticas' ); ?></label></th>
					<td>
						<select id="tpoe-meses" name="tpoe_ajustes[meses]">
							<?php foreach ( array( 6, 12, 24, 36 ) as $meses ) : ?>
								<option value="<?php echo esc_attr( (string) $meses ); ?>" <?php selected( (int) $ajustes['meses'], $meses ); ?>>
									<?php
									/* translators: %d: cantidad de meses. */
									echo esc_html( sprintf( _n( '%d mes', '%d meses', $meses, 'tpo-estadisticas' ), $meses ) );
									?>
								</option>
							<?php endforeach; ?>
						</select>
						<p class="description"><?php esc_html_e( 'Los datos más viejos se borran solos una vez por día.', 'tpo-estadisticas' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Informe mensual por email', 'tpo-estadisticas' ); ?></th>
					<td>
						<label class="tpoe-casilla">
							<input type="checkbox" name="tpoe_ajustes[informe_activo]" value="1" <?php checked( ! empty( $ajustes['informe_activo'] ) ); ?>>
							<?php esc_html_e( 'Enviar el resumen del mes anterior el día 1 de cada mes', 'tpo-estadisticas' ); ?>
						</label>
						<label for="tpoe-correos"><?php esc_html_e( 'Correos que lo reciben (separados por coma)', 'tpo-estadisticas' ); ?></label><br>
						<input type="text" id="tpoe-correos" name="tpoe_ajustes[informe_correos]" value="<?php echo esc_attr( (string) $ajustes['informe_correos'] ); ?>" class="large-text" autocomplete="off">
						<?php tpoe_campo_logo( $ajustes ); ?>
					</td>
				</tr>
			</table>

			<?php submit_button(); ?>
		</form>

		<h2><?php esc_html_e( 'Probar el informe', 'tpo-estadisticas' ); ?></h2>
		<p><?php esc_html_e( 'Envía ahora un informe con lo que va del mes, a los correos de arriba (o al tuyo si no hay ninguno). Guardá los cambios antes de probar.', 'tpo-estadisticas' ); ?></p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<input type="hidden" name="action" value="tpoe_informe_prueba">
			<?php wp_nonce_field( 'tpoe_informe_prueba' ); ?>
			<?php submit_button( __( 'Enviar un informe de prueba', 'tpo-estadisticas' ), 'secondary', 'submit', false ); ?>
			<a class="button" href="<?php echo esc_url( tpoe_url_informe_pdf( current_datetime()->format( 'Y-m' ) ) ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Ver el informe de este mes en PDF', 'tpo-estadisticas' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(se abre en una pestaña nueva)', 'tpo-estadisticas' ); ?></span>
			</a>
		</form>
	</div>
	<?php
}

/**
 * Logo del informe: vista previa y botones para elegirlo desde la biblioteca de medios.
 *
 * @param array $ajustes Ajustes guardados.
 */
function tpoe_campo_logo( $ajustes ) {
	$id     = (int) $ajustes['informe_logo_id'];
	$imagen = $id ? (string) wp_get_attachment_image_url( $id, 'thumbnail' ) : (string) $ajustes['informe_logo'];
	$icono  = (string) get_site_icon_url( 128 );
	?>
	<div class="tpoe-logo">
		<p class="tpoe-logo__titulo"><strong><?php esc_html_e( 'Logo del informe', 'tpo-estadisticas' ); ?></strong></p>
		<p class="description" id="tpoe-logo-ayuda">
			<?php esc_html_e( 'Aparece arriba a la izquierda del informe, al lado del nombre del sitio. Usá una imagen cuadrada (el ícono de tu marca) en PNG o JPG, de al menos 96 × 96 píxeles. WebP y SVG no sirven: muchos programas de correo no los muestran.', 'tpo-estadisticas' ); ?>
		</p>

		<div class="tpoe-logo__fila">
			<div class="tpoe-logo__vista" data-icono="<?php echo esc_url( $icono ); ?>">
				<?php if ( '' !== $imagen ) : ?>
					<img src="<?php echo esc_url( $imagen ); ?>" alt="<?php esc_attr_e( 'Logo elegido', 'tpo-estadisticas' ); ?>">
				<?php elseif ( '' !== $icono ) : ?>
					<img src="<?php echo esc_url( $icono ); ?>" alt="<?php esc_attr_e( 'Ícono del sitio', 'tpo-estadisticas' ); ?>">
				<?php else : ?>
					<span><?php esc_html_e( 'Sin logo', 'tpo-estadisticas' ); ?></span>
				<?php endif; ?>
			</div>
			<div>
				<button type="button" class="button button-primary tpoe-logo__elegir" aria-describedby="tpoe-logo-ayuda">
					<?php echo '' !== $imagen ? esc_html__( 'Cambiar logo', 'tpo-estadisticas' ) : esc_html__( 'Elegir logo de Medios', 'tpo-estadisticas' ); ?>
				</button>
				<button type="button" class="button tpoe-logo__quitar"<?php echo '' === $imagen ? ' hidden' : ''; ?>><?php esc_html_e( 'Quitar', 'tpo-estadisticas' ); ?></button>
				<p class="description tpoe-logo__estado" aria-live="polite">
					<?php
					if ( '' !== $imagen ) {
						esc_html_e( 'Se usa el logo elegido.', 'tpo-estadisticas' );
					} elseif ( '' !== $icono ) {
						esc_html_e( 'No elegiste ninguno: se usa el ícono del sitio.', 'tpo-estadisticas' );
					} else {
						esc_html_e( 'No elegiste ninguno y el sitio no tiene ícono: el informe muestra solo el nombre.', 'tpo-estadisticas' );
					}
					?>
				</p>
			</div>
		</div>

		<input type="hidden" name="tpoe_ajustes[informe_logo_id]" class="tpoe-logo__id" value="<?php echo esc_attr( (string) $id ); ?>">
		<input type="hidden" name="tpoe_ajustes[informe_logo]" class="tpoe-logo__url" value="<?php echo esc_attr( $id ? '' : (string) $ajustes['informe_logo'] ); ?>">
		<p class="description"><?php esc_html_e( 'Recordá tocar «Guardar cambios» después de elegirlo.', 'tpo-estadisticas' ); ?></p>
	</div>
	<?php
}

/**
 * Estilos mínimos de la pantalla de ajustes (en línea: son pocas reglas y solo aquí).
 *
 * @param string $pantalla Identificador de la pantalla del escritorio.
 */
function tpoe_estilos_ajustes( $pantalla ) {
	if ( 'settings_page_tpo-estadisticas' !== $pantalla ) {
		return;
	}

	// Biblioteca de medios para elegir el logo del informe.
	wp_enqueue_media();
	wp_register_script( 'tpoe-ajustes', false, array( 'media-editor' ), TPOE_VERSION, true );
	wp_enqueue_script( 'tpoe-ajustes' );
	wp_add_inline_script(
		'tpoe-ajustes',
		'(function(){var c=document.querySelector(".tpoe-logo");if(!c||!window.wp||!wp.media){return;}'
		. 'var vista=c.querySelector(".tpoe-logo__vista"),id=c.querySelector(".tpoe-logo__id"),url=c.querySelector(".tpoe-logo__url"),elegir=c.querySelector(".tpoe-logo__elegir"),quitar=c.querySelector(".tpoe-logo__quitar"),estado=c.querySelector(".tpoe-logo__estado"),marco;'
		. 'var mostrar=function(src,alt){vista.textContent="";if(src){var i=document.createElement("img");i.src=src;i.alt=alt;vista.appendChild(i);}else{var s=document.createElement("span");s.textContent=' . wp_json_encode( __( 'Sin logo', 'tpo-estadisticas' ) ) . ';vista.appendChild(s);}};'
		. 'elegir.addEventListener("click",function(){if(!marco){marco=wp.media({title:' . wp_json_encode( __( 'Elegí el logo del informe', 'tpo-estadisticas' ) ) . ',button:{text:' . wp_json_encode( __( 'Usar este logo', 'tpo-estadisticas' ) ) . '},library:{type:["image/png","image/jpeg","image/gif"]},multiple:false});'
		. 'marco.on("select",function(){var a=marco.state().get("selection").first().toJSON();var t=a.sizes&&a.sizes.thumbnail?a.sizes.thumbnail.url:a.url;id.value=a.id;url.value="";mostrar(t,a.alt||a.title||"");quitar.hidden=false;elegir.textContent=' . wp_json_encode( __( 'Cambiar logo', 'tpo-estadisticas' ) ) . ';estado.textContent=' . wp_json_encode( __( 'Logo elegido. Guardá los cambios para usarlo.', 'tpo-estadisticas' ) ) . ';});}marco.open();});'
		. 'quitar.addEventListener("click",function(){id.value="0";url.value="";mostrar(vista.getAttribute("data-icono"),"");quitar.hidden=true;elegir.textContent=' . wp_json_encode( __( 'Elegir logo de Medios', 'tpo-estadisticas' ) ) . ';estado.textContent=' . wp_json_encode( __( 'Sin logo propio: se usará el ícono del sitio. Guardá los cambios.', 'tpo-estadisticas' ) ) . ';});})();'
	);

	wp_register_style( 'tpoe-ajustes', false, array(), TPOE_VERSION );
	wp_enqueue_style( 'tpoe-ajustes' );
	wp_add_inline_style(
		'tpoe-ajustes',
		'.tpoe-ajustes .form-table td fieldset.tpoe-grupo{margin:0 0 16px}.tpoe-ajustes .form-table td .tpoe-grupo legend{margin-bottom:6px}.tpoe-ajustes .form-table td label.tpoe-casilla{display:block;margin:0 0 6px!important}'
		. '.tpoe-ajustes .tpoe-grupo--botones{max-width:760px;padding:10px 14px 6px;border:1px solid #dcdcde;border-left:4px solid #801c16;background:#fff}'
		. '.tpoe-ajustes .tpoe-grupo--botones legend{padding:0 6px}.tpoe-boton__ver{margin-left:6px;font-weight:400}'
		. '.tpoe-boton__destino{color:#646970;font-family:"Fira Code",Consolas,monospace;font-size:12px;word-break:break-all}'
		. '.tpoe-avanzado{max-width:760px;margin-top:8px}.tpoe-avanzado summary{cursor:pointer;color:#2271b1}.tpoe-avanzado textarea{margin-top:8px}'
		. '.tpoe-etiqueta{display:inline-block;margin-left:6px;padding:0 8px;border-radius:999px;background:#801c16;color:#fff;font-size:11px;line-height:18px}'
		. '.tpoe-etiqueta--telefono,.tpoe-etiqueta--email{background:#3a4f66}.tpoe-etiqueta--whatsapp{background:#1e7d45}'
		. '.tpoe-logo{max-width:760px;margin-top:20px;padding:14px 16px;border:1px solid #dcdcde;border-left:4px solid #801c16;background:#fff}.tpoe-logo__titulo{margin:0 0 4px}'
		. '.tpoe-logo__fila{display:flex;gap:16px;align-items:center;margin:12px 0 8px}.tpoe-logo__fila .button{margin-right:6px}'
		. '.tpoe-logo__vista{display:flex;flex:0 0 72px;width:72px;height:72px;align-items:center;justify-content:center;border:1px dashed #c3c4c7;border-radius:8px;background:#f6f7f7;overflow:hidden;color:#646970;font-size:12px;text-align:center}'
		. '.tpoe-logo__vista img{max-width:100%;max-height:100%;display:block}'
	);
}
add_action( 'admin_enqueue_scripts', 'tpoe_estilos_ajustes' );
