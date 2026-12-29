<?php
/**
 * Formulario «Inicio de proyecto»: el cuestionario que completa el cliente antes de empezar su web.
 *
 * Se inserta con el shortcode [tpo_inicio_proyecto] en una página (por ejemplo /inicio-de-proyecto/).
 * Cada respuesta se guarda como entrada privada (Consultas → Inicios de proyecto) y llega por correo.
 *
 * Seguridad: nonce, campo trampa, tiempo mínimo de llenado, límite de envíos por conexión,
 * validación y sanitización campo por campo. No acepta archivos ni contraseñas.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Secciones y campos del formulario. Una sola definición sirve para mostrar, validar, guardar y enviar.
 *
 * Cada campo: tipo, etiqueta, ayuda, obligatorio y, si corresponde, opciones.
 *
 * @return array
 */
function tpo_core_inicio_secciones() {
	$si_no = array( __( 'Sí', 'tpo-core' ), __( 'No', 'tpo-core' ) );

	return array(
		array(
			'titulo' => __( 'Datos de contacto', 'tpo-core' ),
			'campos' => array(
				'negocio'      => array( 'text', __( 'Nombre del negocio o marca', 'tpo-core' ), '', true ),
				'nombre'       => array( 'text', __( 'Tu nombre', 'tpo-core' ), '', true ),
				'email'        => array( 'email', __( 'Correo electrónico', 'tpo-core' ), '', true ),
				'telefono'     => array( 'tel', __( 'Teléfono o WhatsApp', 'tpo-core' ), __( 'Con el código de país. Ej: +34 600 000 000', 'tpo-core' ), true ),
				'ubicacion'    => array( 'text', __( 'Ciudad y país donde trabajás', 'tpo-core' ), '', true ),
				'comunicacion' => array( 'radio', __( '¿Cómo preferís que me comunique con vos?', 'tpo-core' ), '', false, array( 'WhatsApp', __( 'Correo electrónico', 'tpo-core' ), __( 'Llamada', 'tpo-core' ) ) ),
			),
		),
		array(
			'titulo' => __( 'Tu web actual', 'tpo-core' ),
			'campos' => array(
				'tiene_web'  => array( 'radio', __( '¿Ya tenés una página web?', 'tpo-core' ), '', true, $si_no ),
				'web_actual' => array( 'url', __( 'Si la tenés, pegá la dirección', 'tpo-core' ), __( 'Así reviso qué conviene conservar y cuido el posicionamiento que ya tiene en Google.', 'tpo-core' ), false ),
			),
		),
		array(
			'titulo' => __( 'Objetivo del sitio', 'tpo-core' ),
			'campos' => array(
				'objetivo'      => array(
					'radio',
					__( '¿Cuál es el objetivo principal de la web?', 'tpo-core' ),
					'',
					true,
					array(
						__( 'Conseguir consultas o contactos', 'tpo-core' ),
						__( 'Vender productos o servicios online', 'tpo-core' ),
						__( 'Mostrar mis servicios de forma profesional', 'tpo-core' ),
						__( 'Posicionarme como referente en mi sector', 'tpo-core' ),
						__( 'Tener presencia en internet', 'tpo-core' ),
						__( 'Otro', 'tpo-core' ),
					),
				),
				'objetivo_otro' => array( 'text', __( 'Si elegiste «Otro», contame cuál', 'tpo-core' ), '', false ),
				'exito'         => array( 'textarea', __( '¿Qué tendría que pasar para que sientas que la web funciona?', 'tpo-core' ), __( 'Ej: recibir 5 consultas por mes, vender más, que dejen de preguntarte lo mismo por WhatsApp.', 'tpo-core' ), false ),
			),
		),
		array(
			'titulo' => __( 'Tu actividad', 'tpo-core' ),
			'campos' => array(
				'actividad' => array( 'textarea', __( 'Contá qué hacés como si se lo explicaras a alguien que no te conoce', 'tpo-core' ), __( 'Qué servicios o productos ofrecés, a quién ayudás y cómo trabajás.', 'tpo-core' ), true ),
			),
		),
		array(
			'titulo' => __( 'Tu cliente', 'tpo-core' ),
			'campos' => array(
				'cliente'   => array( 'textarea', __( '¿Qué tipo de cliente querés atraer?', 'tpo-core' ), __( 'Edad, situación, necesidad, si es particular o empresa.', 'tpo-core' ), true ),
				'problema'  => array( 'textarea', __( '¿Qué problema tiene ese cliente antes de contratarte?', 'tpo-core' ), '', false ),
				'frenos'    => array( 'textarea', __( '¿Qué le suele hacer dudar antes de contratarte?', 'tpo-core' ), __( 'Precio, confianza, tiempos… Lo usamos para responder esas dudas en la web.', 'tpo-core' ), false ),
				'zona'      => array( 'text', __( '¿En qué zona querés conseguir clientes?', 'tpo-core' ), __( 'Ciudad, provincia, país o «todo el mundo».', 'tpo-core' ), true ),
				'busquedas' => array( 'textarea', __( '¿Qué escribiría en Google alguien que necesita lo que ofrecés?', 'tpo-core' ), __( 'Ej: «abogado laboralista en Almería», «reformas de cocina en Coslada».', 'tpo-core' ), false ),
			),
		),
		array(
			'titulo' => __( 'Páginas y funciones', 'tpo-core' ),
			'campos' => array(
				'paginas'         => array(
					'checkbox',
					__( '¿Qué páginas necesitás?', 'tpo-core' ),
					__( 'Marcá las que creas. Si no sabés, lo definimos juntos.', 'tpo-core' ),
					false,
					array(
						__( 'Inicio', 'tpo-core' ),
						__( 'Servicios', 'tpo-core' ),
						__( 'Sobre mí / Nosotros', 'tpo-core' ),
						__( 'Contacto', 'tpo-core' ),
						__( 'Blog', 'tpo-core' ),
						__( 'Preguntas frecuentes', 'tpo-core' ),
						__( 'Portfolio o trabajos', 'tpo-core' ),
						__( 'Tienda online', 'tpo-core' ),
					),
				),
				'funciones'       => array(
					'checkbox',
					__( '¿Qué funciones te gustaría que tenga la web?', 'tpo-core' ),
					'',
					false,
					array(
						__( 'Formulario de contacto', 'tpo-core' ),
						__( 'Botón de WhatsApp', 'tpo-core' ),
						__( 'Enlaces a redes sociales', 'tpo-core' ),
						__( 'Reserva de turnos o citas', 'tpo-core' ),
						__( 'Venta online con pago', 'tpo-core' ),
						__( 'Galería de imágenes', 'tpo-core' ),
						__( 'Opiniones de clientes', 'tpo-core' ),
						__( 'Mapa con la ubicación', 'tpo-core' ),
						__( 'Varios idiomas', 'tpo-core' ),
						__( 'Suscripción a novedades', 'tpo-core' ),
					),
				),
				'funciones_otras' => array( 'text', __( '¿Alguna otra función?', 'tpo-core' ), '', false ),
			),
		),
		array(
			'titulo' => __( 'Material', 'tpo-core' ),
			'campos' => array(
				'material'        => array(
					'checkbox',
					__( '¿Qué material ya tenés?', 'tpo-core' ),
					'',
					false,
					array(
						__( 'Textos de la web', 'tpo-core' ),
						__( 'Logo o identidad visual', 'tpo-core' ),
						__( 'Fotos o imágenes propias', 'tpo-core' ),
						__( 'Todavía no tengo material', 'tpo-core' ),
					),
				),
				'archivos'        => array( 'file', __( 'Subí tu material', 'tpo-core' ), __( 'Logo, fotos, videos, textos o documentos. Se suben de a uno mientras seguís completando.', 'tpo-core' ), false ),
				'material_enlace' => array( 'url', __( 'Si algún archivo supera el tamaño máximo, pegá un enlace', 'tpo-core' ), __( 'Google Drive, Dropbox o WeTransfer, con el enlace compartido.', 'tpo-core' ), false ),
				'complementarios' => array(
					'checkbox',
					__( 'Si te falta material, puedo crearlo como servicio adicional', 'tpo-core' ),
					__( 'Marcá lo que te interesa y te paso el presupuesto aparte.', 'tpo-core' ),
					false,
					array(
						__( 'Textos para la web', 'tpo-core' ),
						__( 'Diseño visual', 'tpo-core' ),
						__( 'Identidad de marca (logo y colores)', 'tpo-core' ),
					),
				),
			),
		),
		array(
			'titulo' => __( 'Estilo', 'tpo-core' ),
			'campos' => array(
				'referencias' => array( 'textarea', __( 'Webs que te gustan', 'tpo-core' ), __( 'Pegá los enlaces, uno por línea.', 'tpo-core' ), false ),
				'que_gusta'   => array( 'textarea', __( '¿Qué te gusta de esas webs?', 'tpo-core' ), __( 'Diseño, colores, estructura, textos…', 'tpo-core' ), false ),
				'no_gusta'    => array( 'textarea', __( 'Webs o estilos que NO te gustan', 'tpo-core' ), __( 'Ayuda tanto como lo que sí te gusta.', 'tpo-core' ), false ),
				'colores'     => array( 'text', __( 'Colores o estilo que preferís', 'tpo-core' ), __( 'Solo si todavía no tenés identidad visual.', 'tpo-core' ), false ),
				'redes'       => array( 'textarea', __( 'Tus redes sociales', 'tpo-core' ), __( 'Pegá los enlaces, uno por línea.', 'tpo-core' ), false ),
			),
		),
		array(
			'titulo' => __( 'Dominio y hosting', 'tpo-core' ),
			'aviso'  => __( 'No escribas contraseñas en este formulario. Si hacen falta accesos, te explico cómo compartirlos de forma segura.', 'tpo-core' ),
			'campos' => array(
				'dominio_hosting' => array(
					'radio',
					__( '¿Tenés dominio y hosting?', 'tpo-core' ),
					__( 'El dominio es la dirección (tunegocio.com); el hosting, el lugar donde se guarda la web.', 'tpo-core' ),
					true,
					array(
						__( 'Tengo los dos', 'tpo-core' ),
						__( 'Tengo dominio, pero no hosting', 'tpo-core' ),
						__( 'Tengo hosting, pero no dominio', 'tpo-core' ),
						__( 'No tengo ninguno', 'tpo-core' ),
						__( 'No sé', 'tpo-core' ),
					),
				),
				'proveedor'       => array( 'text', __( '¿Con qué empresa los tenés?', 'tpo-core' ), __( 'Ej: Hostinger, Dinahosting, GoDaddy.', 'tpo-core' ), false ),
				'dominio'         => array( 'text', __( 'Tu dominio, o el que te gustaría', 'tpo-core' ), '', false ),
			),
		),
		array(
			'titulo' => __( 'Datos para el aviso legal', 'tpo-core' ),
			'aviso'  => __( 'En España toda web de un negocio tiene que mostrar quién es el titular. Si trabajás desde otro país, completá lo que corresponda.', 'tpo-core' ),
			'campos' => array(
				'titular'   => array( 'text', __( 'Titular (nombre y apellidos o razón social)', 'tpo-core' ), '', false ),
				'nif'       => array( 'text', __( 'NIF, CIF o identificación fiscal', 'tpo-core' ), '', false ),
				'domicilio' => array( 'text', __( 'Domicilio fiscal', 'tpo-core' ), '', false ),
			),
		),
		array(
			'titulo' => __( 'Plazos y pago', 'tpo-core' ),
			'campos' => array(
				'fecha'        => array( 'date', __( '¿Para cuándo necesitás la web?', 'tpo-core' ), __( 'Si no hay apuro, dejalo vacío.', 'tpo-core' ), false ),
				'fecha_motivo' => array( 'text', __( '¿Hay algún motivo para esa fecha?', 'tpo-core' ), __( 'Un lanzamiento, una campaña, una temporada…', 'tpo-core' ), false ),
				'pago'         => array( 'radio', __( '¿Ya hiciste el pago inicial del 50 %?', 'tpo-core' ), __( 'Si ya pagaste, mandame el comprobante por WhatsApp o por correo.', 'tpo-core' ), true, array( __( 'Sí', 'tpo-core' ), __( 'No, lo hago en breve', 'tpo-core' ) ) ),
				'comentarios'  => array( 'textarea', __( '¿Algo más que quieras contarme?', 'tpo-core' ), '', false ),
			),
		),
	);
}

/**
 * Todos los campos en una sola lista (clave => definición).
 *
 * @return array
 */
function tpo_core_inicio_campos() {
	$campos = array();
	foreach ( tpo_core_inicio_secciones() as $seccion ) {
		$campos += $seccion['campos'];
	}
	return $campos;
}

/**
 * Registra el tipo de contenido privado «Inicios de proyecto», dentro del menú Consultas.
 */
function tpo_core_registrar_inicios() {
	register_post_type(
		'tpo_inicio',
		array(
			'labels'              => array(
				'name'          => __( 'Inicios de proyecto', 'tpo-core' ),
				'singular_name' => __( 'Inicio de proyecto', 'tpo-core' ),
				'menu_name'     => __( 'Inicios de proyecto', 'tpo-core' ),
				'all_items'     => __( 'Inicios de proyecto', 'tpo-core' ),
				'edit_item'     => __( 'Ver inicio de proyecto', 'tpo-core' ),
				'search_items'  => __( 'Buscar', 'tpo-core' ),
				'not_found'     => __( 'Todavía no llegó ningún formulario.', 'tpo-core' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'edit.php?post_type=tpo_consulta',
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			// Solo llegan desde el formulario.
			'capabilities'        => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'        => true,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);
}
add_action( 'init', 'tpo_core_registrar_inicios' );

/**
 * Muestra un campo del formulario.
 *
 * @param string $clave Nombre del campo.
 * @param array  $def   Definición del campo.
 */
function tpo_core_inicio_campo( $clave, $def ) {
	list( $tipo, $etiqueta, $ayuda, $obligatorio ) = $def;
	$opciones                                      = $def[4] ?? array();
	$id       = 'tpo-inicio-' . $clave;
	$ayuda_id = $ayuda ? $id . '-ayuda' : '';
	$marca    = $obligatorio ? ' <span class="tpo-inicio__obligatorio" aria-hidden="true">*</span>' : '';
	$req      = $obligatorio ? ' required' : '';
	$describe = trim( $ayuda_id . ' ' . $id . '-error' );

	if ( in_array( $tipo, array( 'radio', 'checkbox' ), true ) ) {
		printf( '<fieldset class="tpo-form__campo tpo-inicio__grupo" aria-describedby="%s">', esc_attr( $describe ) );
		printf(
			'<legend>%s%s</legend>',
			esc_html( $etiqueta ),
			wp_kses(
				$marca,
				array(
					'span' => array(
						'class'       => true,
						'aria-hidden' => true,
					),
				)
			)
		);
		if ( $ayuda ) {
			printf( '<small id="%s">%s</small>', esc_attr( $ayuda_id ), esc_html( $ayuda ) );
		}
		$nombre = 'checkbox' === $tipo ? 'tpo_inicio[' . $clave . '][]' : 'tpo_inicio[' . $clave . ']';
		foreach ( $opciones as $i => $opcion ) {
			printf(
				'<label class="tpo-inicio__opcion"><input type="%1$s" name="%2$s" value="%3$s"%4$s> %5$s</label>',
				esc_attr( $tipo ),
				esc_attr( $nombre ),
				esc_attr( $opcion ),
				( 'radio' === $tipo && 0 === $i ) ? esc_attr( $req ) : '',
				esc_html( $opcion )
			);
		}
		printf( '<em class="tpo-form__error" id="%s-error">%s</em></fieldset>', esc_attr( $id ), esc_html__( 'Elegí una opción.', 'tpo-core' ) );
		return;
	}

	if ( 'file' === $tipo ) {
		echo '<div class="tpo-form__campo tpo-inicio__archivos">';
		printf( '<span class="tpo-inicio__etiqueta">%s</span>', esc_html( $etiqueta ) );
		printf( '<small id="%s">%s</small>', esc_attr( $ayuda_id ), esc_html( $ayuda ) );
		printf(
			'<label class="tpo-inicio__zona" for="%1$s"><span class="tpo-inicio__boton">%2$s</span> <span class="tpo-inicio__arrastrar">%3$s</span></label>',
			esc_attr( $id ),
			esc_html__( 'Elegir archivos', 'tpo-core' ),
			esc_html__( 'o arrastralos acá', 'tpo-core' )
		);
		printf(
			'<input class="tpo-inicio__input" type="file" id="%1$s" multiple accept="%2$s" aria-describedby="%3$s">',
			esc_attr( $id ),
			esc_attr( implode( ',', array_map( static fn( $ext ) => '.' . $ext, array_keys( tpo_core_inicio_extensiones() ) ) ) ),
			esc_attr( $describe )
		);
		printf(
			'<small class="tpo-inicio__maximo">%s</small>',
			/* translators: %s: tamaño máximo por archivo, por ejemplo 128 MB. */
			esc_html( sprintf( __( 'Tamaño máximo por archivo: %s.', 'tpo-core' ), size_format( tpo_core_inicio_max_bytes() ) ) )
		);
		printf( '<noscript><small>%s</small></noscript>', esc_html__( 'Para subir archivos hace falta tener JavaScript activado. Si no, pegá un enlace en el campo de abajo.', 'tpo-core' ) );
		echo '<ul class="tpo-inicio__lista" aria-live="polite"></ul>';
		printf( '<em class="tpo-form__error" id="%s-error">%s</em></div>', esc_attr( $id ), esc_html__( 'Algún archivo no es válido: revisá el tipo y el tamaño.', 'tpo-core' ) );
		return;
	}

	echo '<p class="tpo-form__campo">';
	printf(
		'<label for="%1$s">%2$s%3$s</label>',
		esc_attr( $id ),
		esc_html( $etiqueta ),
		wp_kses(
			$marca,
			array(
				'span' => array(
					'class'       => true,
					'aria-hidden' => true,
				),
			)
		)
	);
	if ( $ayuda ) {
		printf( '<small id="%s">%s</small>', esc_attr( $ayuda_id ), esc_html( $ayuda ) );
	}

	$comun = sprintf( 'id="%1$s" name="tpo_inicio[%2$s]" aria-describedby="%3$s"%4$s', esc_attr( $id ), esc_attr( $clave ), esc_attr( $describe ), $obligatorio ? ' required' : '' );

	if ( 'textarea' === $tipo ) {
		printf( '<textarea %s rows="3" maxlength="3000"></textarea>', $comun ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributos escapados arriba.
	} else {
		$autocompletar = array(
			'nombre'   => 'name',
			'email'    => 'email',
			'telefono' => 'tel',
			'negocio'  => 'organization',
		);
		printf(
			'<input type="%1$s" %2$s maxlength="%3$d"%4$s>',
			esc_attr( $tipo ),
			$comun, // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributos escapados arriba.
			'url' === $tipo ? 500 : 200,
			isset( $autocompletar[ $clave ] ) ? ' autocomplete="' . esc_attr( $autocompletar[ $clave ] ) . '"' : ''
		);
	}
	printf( '<em class="tpo-form__error" id="%s-error">%s</em></p>', esc_attr( $id ), esc_html__( 'Revisá este dato.', 'tpo-core' ) );
}

/**
 * HTML del formulario completo. Lo devuelve el shortcode [tpo_inicio_proyecto].
 *
 * @return string
 */
function tpo_core_inicio_html() {
	tpo_core_no_cachear_pagina();
	wp_enqueue_style( 'tpo-inicio', TPO_CORE_URL . 'assets/inicio-proyecto.css', array(), TPO_CORE_VERSION );
	wp_enqueue_script( 'tpo-inicio', TPO_CORE_URL . 'assets/inicio-proyecto.js', array(), TPO_CORE_VERSION, array( 'strategy' => 'defer' ) );

	$estado      = isset( $_GET['tpo_inicio'] ) ? sanitize_key( wp_unslash( $_GET['tpo_inicio'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- solo muestra un aviso.
	$responsable = tpo_core_ajuste( 'fundador' ) ? tpo_core_ajuste( 'fundador' ) : get_bloginfo( 'name' );

	ob_start();
	?>
<div class="tpo-inicio">
	<form class="tpo-form tpo-inicio__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-borrador="tpo-inicio-borrador" data-max-archivos="<?php echo (int) TPO_CORE_INICIO_MAX_ARCHIVOS; ?>" data-max-bytes="<?php echo (int) tpo_core_inicio_max_bytes(); ?>" data-subir="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"<?php echo 'ok' === $estado ? ' hidden' : ''; ?>>
		<input type="hidden" name="action" value="tpo_inicio">
		<input type="hidden" name="tpo_t" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="tpo_volver" value="<?php echo esc_url( get_permalink() ); ?>">
		<input type="hidden" name="tpo_pagina" value="<?php echo (int) get_the_ID(); ?>">
		<?php $tpo_lote = tpo_core_inicio_nuevo_lote(); ?>
		<input type="hidden" name="tpo_lote" value="<?php echo esc_attr( $tpo_lote['lote'] ); ?>">
		<input type="hidden" name="tpo_lote_firma" value="<?php echo esc_attr( $tpo_lote['firma'] ); ?>">
		<?php wp_nonce_field( 'tpo_inicio', 'tpo_inicio_nonce' ); ?>

		<p class="tpo-inicio__nota"><?php esc_html_e( 'Los campos con * son obligatorios. Lo que escribís se guarda en este navegador mientras completás, así que podés cerrar y seguir después (si cerrás la página, los archivos se vuelven a elegir).', 'tpo-core' ); ?></p>

		<?php foreach ( tpo_core_inicio_secciones() as $n => $seccion ) : ?>
			<section class="tpo-inicio__seccion" aria-labelledby="tpo-inicio-s<?php echo (int) $n; ?>">
				<h2 id="tpo-inicio-s<?php echo (int) $n; ?>"><span class="tpo-inicio__num"><?php echo esc_html( str_pad( (string) ( $n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span> <?php echo esc_html( $seccion['titulo'] ); ?></h2>
				<?php if ( ! empty( $seccion['aviso'] ) ) : ?>
					<p class="tpo-inicio__aviso"><?php echo esc_html( $seccion['aviso'] ); ?></p>
				<?php endif; ?>
				<?php
				foreach ( $seccion['campos'] as $clave => $def ) {
					tpo_core_inicio_campo( $clave, $def );
				}
				?>
			</section>
		<?php endforeach; ?>

		<?php /* Campo trampa: invisible para personas, los robots lo completan. */ ?>
		<p class="tpo-form__trampa" aria-hidden="true">
			<label for="tpo-inicio-sitio"><?php esc_html_e( 'No completes este campo', 'tpo-core' ); ?></label>
			<input id="tpo-inicio-sitio" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
		</p>

		<section class="tpo-inicio__seccion tpo-inicio__privacidad" aria-labelledby="tpo-inicio-priv">
			<h2 id="tpo-inicio-priv"><?php esc_html_e( 'Protección de datos', 'tpo-core' ); ?></h2>
			<p>
				<?php
				printf(
					/* translators: 1: responsable del tratamiento, 2: correo de contacto. */
					esc_html__( 'Responsable: %1$s. Finalidad: preparar y desarrollar tu web y comunicarme con vos durante el proyecto. Legitimación: tu consentimiento y el encargo que me hacés. No cedo tus datos a terceros salvo obligación legal. Conservación: mientras dure el proyecto y los plazos que marca la ley. Podés acceder, corregir o borrar tus datos escribiendo a %2$s.', 'tpo-core' ),
					esc_html( $responsable ),
					esc_html( (string) tpo_core_ajuste( 'correo' ) )
				);
				?>
			</p>
			<p class="tpo-form__campo tpo-form__campo--check">
				<input id="tpo-inicio-acepto" name="tpo_inicio[acepto]" type="checkbox" value="1" required aria-describedby="tpo-inicio-acepto-error">
				<label for="tpo-inicio-acepto">
					<?php
					printf(
						/* translators: %s: enlace a la política de privacidad. */
						esc_html__( 'Leí y acepto la %s', 'tpo-core' ),
						'<a href="' . esc_url( tpo_core_url_privacidad() ) . '" target="_blank" rel="noopener">' . esc_html__( 'política de privacidad', 'tpo-core' ) . '</a>'
					);
					?>
				</label>
				<em class="tpo-form__error" id="tpo-inicio-acepto-error"><?php esc_html_e( 'Necesito tu consentimiento para usar estos datos.', 'tpo-core' ); ?></em>
			</p>
		</section>

		<div class="wp-block-buttons">
			<div class="wp-block-button"><button class="wp-block-button__link wp-element-button" type="submit" data-enviando="<?php esc_attr_e( 'Enviando…', 'tpo-core' ); ?>"><?php esc_html_e( 'Enviar formulario', 'tpo-core' ); ?></button></div>
		</div>

		<p class="tpo-form__aviso" role="alert" data-faltan="<?php esc_attr_e( 'Faltan completar algunos datos obligatorios. Están marcados en rojo.', 'tpo-core' ); ?>" data-limite="<?php esc_attr_e( 'Recibí varios envíos seguidos desde tu conexión. Probá de nuevo en un rato o escribime por WhatsApp.', 'tpo-core' ); ?>"<?php echo in_array( $estado, array( 'error', 'limite' ), true ) ? '' : ' hidden'; ?>>
			<?php
			echo 'limite' === $estado
				? esc_html__( 'Recibí varios envíos seguidos desde tu conexión. Probá de nuevo en un rato o escribime por WhatsApp.', 'tpo-core' )
				: esc_html__( 'No se pudo enviar el formulario. Revisá los datos marcados o escribime por WhatsApp.', 'tpo-core' );
			?>
		</p>
	</form>

	<div class="tpo-form__ok" role="status" tabindex="-1"<?php echo 'ok' === $estado ? '' : ' hidden'; ?>>
		<svg viewBox="0 0 52 52" aria-hidden="true" focusable="false"><circle cx="26" cy="26" r="24"/><path d="M15 27l7 7 15-15"/></svg>
		<div>
			<p class="tpo-form__ok-titulo"><?php esc_html_e( '¡Formulario recibido!', 'tpo-core' ); ?></p>
			<p><?php esc_html_e( 'Gracias. Reviso todo y te escribo con los próximos pasos. Si falta algún dato o material, te aviso antes de empezar.', 'tpo-core' ); ?></p>
		</div>
	</div>
</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'tpo_inicio_proyecto', 'tpo_core_inicio_html' );

/**
 * Valida y limpia un valor según el tipo de campo. Devuelve null si el valor no es válido.
 *
 * @param array $def   Definición del campo.
 * @param mixed $valor Valor recibido (ya sin barras).
 * @return string|array|null
 */
function tpo_core_inicio_limpiar( $def, $valor ) {
	$tipo     = $def[0];
	$opciones = $def[4] ?? array();

	switch ( $tipo ) {
		case 'checkbox':
			$valor = is_array( $valor ) ? array_map( 'sanitize_text_field', $valor ) : array();
			return array_values( array_intersect( $opciones, $valor ) );
		case 'radio':
			$valor = sanitize_text_field( (string) $valor );
			return ( '' === $valor || in_array( $valor, $opciones, true ) ) ? $valor : null;
		case 'email':
			$valor = sanitize_email( (string) $valor );
			return ( '' === $valor || is_email( $valor ) ) ? $valor : null;
		case 'url':
			$valor = trim( (string) $valor );
			if ( '' === $valor ) {
				return '';
			}
			if ( ! preg_match( '#^https?://#i', $valor ) ) {
				$valor = 'https://' . $valor;
			}
			$valor = esc_url_raw( $valor, array( 'http', 'https' ) );
			return ( $valor && mb_strlen( $valor ) <= 500 ) ? $valor : null;
		case 'tel':
			$valor = sanitize_text_field( (string) $valor );
			return ( '' === $valor || preg_match( '/^[0-9+()\s.\-]{6,25}$/', $valor ) ) ? $valor : null;
		case 'date':
			$valor = sanitize_text_field( (string) $valor );
			return ( '' === $valor || preg_match( '/^\d{4}-\d{2}-\d{2}$/', $valor ) ) ? $valor : null;
		case 'textarea':
			$valor = sanitize_textarea_field( (string) $valor );
			return mb_strlen( $valor ) <= 3000 ? $valor : null;
		default:
			$valor = sanitize_text_field( (string) $valor );
			return mb_strlen( $valor ) <= 200 ? $valor : null;
	}
}

/**
 * Procesa el envío (con y sin JavaScript): valida, guarda la entrada privada y avisa por correo.
 */
function tpo_core_procesar_inicio() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- el nonce se verifica en la primera validación.
	$es_ajax = isset( $_POST['tpo_ajax'] );
	$volver  = isset( $_POST['tpo_volver'] ) ? esc_url_raw( wp_unslash( $_POST['tpo_volver'] ) ) : home_url( '/' );
	$volver  = wp_validate_redirect( $volver, home_url( '/' ) );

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
		wp_safe_redirect( add_query_arg( 'tpo_inicio', $estado, $volver ) );
		exit;
	};

	if ( ! isset( $_POST['tpo_inicio_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_inicio_nonce'] ) ), 'tpo_inicio' ) ) {
		$responder( 'error' );
	}

	$pagina = isset( $_POST['tpo_pagina'] ) ? absint( $_POST['tpo_pagina'] ) : 0;
	if ( ! tpo_core_inicio_acceso_ok( $pagina ) ) {
		$responder( 'error' );
	}
	$lote = tpo_core_inicio_lote_valido(
		isset( $_POST['tpo_lote'] ) ? sanitize_text_field( wp_unslash( $_POST['tpo_lote'] ) ) : '',
		isset( $_POST['tpo_lote_firma'] ) ? sanitize_text_field( wp_unslash( $_POST['tpo_lote_firma'] ) ) : ''
	);

	// Robots: campo trampa completo o envío en menos de 20 segundos. Se finge éxito para no darles pistas.
	$trampa = isset( $_POST['sitio_web'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_web'] ) ) : '';
	$tiempo = isset( $_POST['tpo_t'] ) ? absint( $_POST['tpo_t'] ) : 0;
	if ( '' !== $trampa || ( time() - $tiempo ) < 20 ) {
		$responder( 'ok' );
	}

	// Límite: 3 envíos por conexión cada hora (hash de la IP; la IP no se guarda).
	$clave  = 'tpo_inicio_' . substr( wp_hash( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '' ), 0, 20 );
	$envios = (int) get_transient( $clave );
	if ( $envios >= 3 ) {
		$responder( 'limite' );
	}

	$entrada = isset( $_POST['tpo_inicio'] ) && is_array( $_POST['tpo_inicio'] ) ? wp_unslash( $_POST['tpo_inicio'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- se limpia campo por campo abajo.
	// phpcs:enable

	$respuestas = array();
	$errores    = array();
	foreach ( tpo_core_inicio_campos() as $campo => $def ) {
		if ( 'file' === $def[0] ) {
			continue;
		}
		$valor = tpo_core_inicio_limpiar( $def, $entrada[ $campo ] ?? '' );
		$vacio = ( null === $valor || '' === $valor || array() === $valor );
		if ( null === $valor || ( $def[3] && $vacio ) ) {
			$errores[] = 'checkbox' === $def[0] ? 'tpo_inicio[' . $campo . '][]' : 'tpo_inicio[' . $campo . ']';
			continue;
		}
		$respuestas[ $campo ] = $valor;
	}
	if ( empty( $entrada['acepto'] ) ) {
		$errores[] = 'tpo_inicio[acepto]';
	}
	if ( $errores ) {
		$responder( 'error', $errores );
	}

	set_transient( $clave, $envios + 1, HOUR_IN_SECONDS );
	$archivos = $lote ? tpo_core_inicio_cerrar_lote( $lote ) : array();

	// Copia en el escritorio: si el correo falla, el formulario no se pierde.
	$id = wp_insert_post(
		array(
			'post_type'   => 'tpo_inicio',
			'post_status' => 'private',
			'post_title'  => $respuestas['negocio'] . ' — ' . $respuestas['nombre'],
			'meta_input'  => array(
				'tpo_respuestas' => $respuestas,
				'tpo_consentido' => current_time( 'mysql' ),
				'tpo_correo_ok'  => 0,
				'tpo_sin_leer'   => 1,
				'tpo_archivos'   => $archivos,
				'tpo_lote'       => $lote,
			),
		),
		true
	);

	$destino = apply_filters( 'tpo_core_correo_consultas', tpo_core_ajuste( 'correo' ) );
	/* translators: %s: nombre del negocio. */
	$asunto = sprintf( __( 'Nuevo inicio de proyecto: %s', 'tpo-core' ), $respuestas['negocio'] );
	$cuerpo = tpo_core_inicio_texto( $respuestas, $archivos, is_wp_error( $id ) ? 0 : $id );
	// Adjunta los archivos solo si en total pesan poco (los correos grandes rebotan); si no, quedan en el escritorio.
	$adjuntos = array();
	if ( $archivos && array_sum( wp_list_pluck( $archivos, 'bytes' ) ) <= 15 * MB_IN_BYTES ) {
		foreach ( $archivos as $archivo ) {
			$adjuntos[ $archivo['nombre'] ] = tpo_core_inicio_dir_base() . '/' . $archivo['archivo'];
		}
	}
	$nombre  = trim( str_replace( array( ',', ';', '<', '>', '"', '\\' ), '', $respuestas['nombre'] ) );
	$enviado = wp_mail( $destino, $asunto, $cuerpo, array( 'Reply-To: "' . $nombre . '" <' . $respuestas['email'] . '>' ), $adjuntos );

	if ( ! is_wp_error( $id ) ) {
		update_post_meta( $id, 'tpo_correo_ok', $enviado ? 1 : 0 );
	}
	if ( is_wp_error( $id ) && ! $enviado ) {
		$responder( 'error' );
	}

	$responder( 'ok' );
}
add_action( 'admin_post_nopriv_tpo_inicio', 'tpo_core_procesar_inicio' );
add_action( 'admin_post_tpo_inicio', 'tpo_core_procesar_inicio' );

/**
 * Respuestas en texto plano, por sección (para el correo).
 *
 * @param array $respuestas Respuestas limpias.
 * @param array $archivos   Archivos subidos.
 * @param int   $post_id    ID de la copia en el escritorio.
 * @return string
 */
function tpo_core_inicio_texto( $respuestas, $archivos = array(), $post_id = 0 ) {
	$texto = '';
	foreach ( tpo_core_inicio_secciones() as $seccion ) {
		$texto .= "\n== " . mb_strtoupper( $seccion['titulo'] ) . " ==\n";
		foreach ( $seccion['campos'] as $campo => $def ) {
			if ( 'file' === $def[0] ) {
				$nombres = array_map( static fn( $a ) => $a['nombre'] . ' (' . size_format( $a['bytes'] ) . ')', $archivos );
				$texto  .= $def[1] . ":\n" . ( $nombres ? implode( "\n", $nombres ) : '—' ) . "\n\n";
				continue;
			}
			$valor  = $respuestas[ $campo ] ?? '';
			$valor  = is_array( $valor ) ? implode( ', ', $valor ) : (string) $valor;
			$texto .= $def[1] . ":\n" . ( '' === $valor ? '—' : $valor ) . "\n\n";
		}
	}
	$pie = __( 'Aceptó la política de privacidad.', 'tpo-core' );
	if ( $archivos && $post_id ) {
		/* translators: %s: enlace al escritorio. */
		$pie .= "\n" . sprintf( __( 'Archivos y respuestas en el escritorio: %s', 'tpo-core' ), admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
	}
	return trim( $texto ) . "\n\n—\n" . $pie;
}

/**
 * Caja de solo lectura con todas las respuestas al abrir un inicio de proyecto.
 */
function tpo_core_caja_inicio() {
	add_meta_box(
		'tpo-inicio',
		__( 'Respuestas', 'tpo-core' ),
		static function ( $post ) {
			$respuestas = (array) get_post_meta( $post->ID, 'tpo_respuestas', true );
			foreach ( tpo_core_inicio_secciones() as $seccion ) {
				printf( '<h3>%s</h3><table class="widefat striped" style="margin-bottom:16px"><tbody>', esc_html( $seccion['titulo'] ) );
				foreach ( $seccion['campos'] as $campo => $def ) {
					if ( 'file' === $def[0] ) {
						$enlaces = array();
						foreach ( (array) get_post_meta( $post->ID, 'tpo_archivos', true ) as $n => $archivo ) {
							if ( ! empty( $archivo['nombre'] ) ) {
								$enlaces[] = '<a href="' . esc_url( tpo_core_inicio_url_archivo( $post->ID, $n ) ) . '">' . esc_html( $archivo['nombre'] ) . '</a> (' . esc_html( size_format( $archivo['bytes'] ) ) . ')';
							}
						}
						printf( '<tr><th style="width:35%%">%s</th><td>%s</td></tr>', esc_html( $def[1] ), $enlaces ? implode( '<br>', $enlaces ) : '—' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado al armarlo.
						continue;
					}
					$valor = $respuestas[ $campo ] ?? '';
					$valor = is_array( $valor ) ? implode( ', ', $valor ) : (string) $valor;
					$html  = ( 'url' === $def[0] && '' !== $valor )
						? '<a href="' . esc_url( $valor ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $valor ) . '</a>'
						: nl2br( esc_html( '' === $valor ? '—' : $valor ) );
					printf( '<tr><th style="width:35%%">%s</th><td>%s</td></tr>', esc_html( $def[1] ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado al armarlo.
				}
				echo '</tbody></table>';
			}
			printf(
				'<p><em>%s %s</em></p>',
				esc_html__( 'Aceptó la política de privacidad el', 'tpo-core' ),
				esc_html( (string) get_post_meta( $post->ID, 'tpo_consentido', true ) )
			);
		},
		'tpo_inicio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_tpo_inicio', 'tpo_core_caja_inicio' );

/**
 * Al abrir un inicio de proyecto, deja de contarse como «sin leer».
 *
 * @param WP_Post $post Entrada abierta.
 */
function tpo_core_inicio_leido( $post ) {
	if ( 'tpo_inicio' === $post->post_type ) {
		delete_post_meta( $post->ID, 'tpo_sin_leer' );
	}
}
add_action( 'edit_form_top', 'tpo_core_inicio_leido' );

/**
 * Columnas del listado.
 *
 * @param array $columnas Columnas por defecto.
 * @return array
 */
function tpo_core_columnas_inicios( $columnas ) {
	return array(
		'cb'         => $columnas['cb'],
		'title'      => __( 'Negocio y contacto', 'tpo-core' ),
		'tpo_email'  => __( 'Correo', 'tpo-core' ),
		'tpo_pago'   => __( 'Pago inicial', 'tpo-core' ),
		'tpo_correo' => __( 'Aviso por correo', 'tpo-core' ),
		'date'       => __( 'Fecha', 'tpo-core' ),
	);
}
add_filter( 'manage_tpo_inicio_posts_columns', 'tpo_core_columnas_inicios' );

/**
 * Contenido de las columnas propias.
 *
 * @param string $columna Columna.
 * @param int    $post_id ID.
 */
function tpo_core_columna_inicio( $columna, $post_id ) {
	$respuestas = (array) get_post_meta( $post_id, 'tpo_respuestas', true );
	if ( 'tpo_email' === $columna ) {
		$email = (string) ( $respuestas['email'] ?? '' );
		printf( '<a href="%s">%s</a>', esc_url( 'mailto:' . $email ), esc_html( $email ) );
	}
	if ( 'tpo_pago' === $columna ) {
		echo esc_html( (string) ( $respuestas['pago'] ?? '—' ) );
	}
	if ( 'tpo_correo' === $columna ) {
		echo get_post_meta( $post_id, 'tpo_correo_ok', true ) ? esc_html__( 'Enviado', 'tpo-core' ) : '<strong>' . esc_html__( 'Falló', 'tpo-core' ) . '</strong>';
	}
}
add_action( 'manage_tpo_inicio_posts_custom_column', 'tpo_core_columna_inicio', 10, 2 );
