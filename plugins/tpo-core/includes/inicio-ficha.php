<?php
/**
 * Ficha de cliente del formulario «Inicio de proyecto» (escritorio).
 *
 * Juan Pablo crea una ficha por cliente (Consultas → Formularios de clientes), carga lo que le
 * contó en la charla y la propuesta que sale del estudio, y copia el enlace único para mandárselo.
 * Cuando el cliente responde, las respuestas y los archivos quedan en la misma ficha.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de web.
 *
 * @return array<string, string>
 */
function tpo_core_inicio_tipos() {
	return array(
		'estrategica' => __( 'Web estratégica', 'tpo-core' ),
		'estructura'  => __( 'Web con estructura', 'tpo-core' ),
	);
}

/**
 * Preguntas de la charla (paso 1). Se cargan en la ficha y el cliente solo las ve.
 *
 * @return array<string, string>
 */
function tpo_core_inicio_preguntas_charla() {
	return array(
		'servicios'   => __( 'Servicios o productos', 'tpo-core' ),
		'zona'        => __( 'Zona donde busca clientes', 'tpo-core' ),
		'cliente'     => __( 'Cliente ideal y su problema', 'tpo-core' ),
		'accion'      => __( 'Qué tiene que hacer la visita', 'tpo-core' ),
		'diferencial' => __( 'Qué lo diferencia', 'tpo-core' ),
		'competencia' => __( 'Competencia y webs de referencia', 'tpo-core' ),
		'presencia'   => __( 'Web y redes actuales', 'tpo-core' ),
	);
}

/**
 * Formatos posibles para una fila de material.
 *
 * @return array
 */
function tpo_core_inicio_formatos() {
	return array( '', __( 'Horizontal', 'tpo-core' ), __( 'Vertical', 'tpo-core' ), __( 'Cuadrada', 'tpo-core' ), __( 'Indistinto', 'tpo-core' ) );
}

/**
 * Registra el tipo de contenido privado «Formularios de clientes», dentro del menú Consultas.
 */
function tpo_core_registrar_inicios() {
	register_post_type(
		'tpo_inicio',
		array(
			'labels'              => array(
				'name'          => __( 'Formularios de clientes', 'tpo-core' ),
				'singular_name' => __( 'Formulario de cliente', 'tpo-core' ),
				'menu_name'     => __( 'Formularios de clientes', 'tpo-core' ),
				'all_items'     => __( 'Formularios de clientes', 'tpo-core' ),
				'add_new'       => __( 'Nuevo formulario', 'tpo-core' ),
				'add_new_item'  => __( 'Nuevo formulario de cliente', 'tpo-core' ),
				'edit_item'     => __( 'Formulario de cliente', 'tpo-core' ),
				'search_items'  => __( 'Buscar', 'tpo-core' ),
				'not_found'     => __( 'Todavía no creaste ningún formulario.', 'tpo-core' ),
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'edit.php?post_type=tpo_consulta',
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'supports'            => array( 'title' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'rewrite'             => false,
			'query_var'           => false,
		)
	);
}
add_action( 'init', 'tpo_core_registrar_inicios' );

/**
 * Texto del campo de título: el negocio del cliente.
 *
 * @param string  $texto Texto por defecto.
 * @param WP_Post $post  Entrada.
 * @return string
 */
function tpo_core_inicio_placeholder_titulo( $texto, $post ) {
	return 'tpo_inicio' === $post->post_type ? __( 'Nombre del negocio del cliente', 'tpo-core' ) : $texto;
}
add_filter( 'enter_title_here', 'tpo_core_inicio_placeholder_titulo', 10, 2 );

/**
 * Datos de la ficha, listos para usar.
 *
 * @param int $post_id ID de la ficha.
 * @return array
 */
function tpo_core_inicio_ficha_datos( $post_id ) {
	$ficha = (array) get_post_meta( $post_id, 'tpo_ficha', true );
	$lista = static function ( $texto ) {
		$filas = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) $texto ) as $linea ) {
			$linea = trim( $linea );
			if ( '' === $linea ) {
				continue;
			}
			$partes  = array_map( 'trim', explode( ':', $linea, 2 ) );
			$filas[] = array( $partes[0], $partes[1] ?? '' );
		}
		return $filas;
	};

	$charla = array();
	foreach ( tpo_core_inicio_preguntas_charla() as $clave => $etiqueta ) {
		if ( ! empty( $ficha['charla'][ $clave ] ) ) {
			$charla[] = array( $etiqueta, $ficha['charla'][ $clave ] );
		}
	}

	return array(
		'negocio'   => (string) get_post_field( 'post_title', $post_id ),
		'nombre'    => (string) ( $ficha['nombre'] ?? '' ),
		'email'     => (string) ( $ficha['email'] ?? '' ),
		'tipo'      => (string) ( $ficha['tipo'] ?? 'estrategica' ),
		'mensaje'   => (string) ( $ficha['mensaje'] ?? '' ),
		'paginas'   => $lista( $ficha['paginas'] ?? '' ),
		'funciones' => $lista( $ficha['funciones'] ?? '' ),
		'material'  => array_values( (array) ( $ficha['material'] ?? array() ) ),
		'charla'    => $charla,
	);
}

/**
 * Ficha que corresponde a un token de enlace (o null si no existe).
 *
 * @param string $token Token del enlace.
 * @return WP_Post|null
 */
function tpo_core_inicio_ficha_por_token( $token ) {
	if ( ! preg_match( '/^[a-z0-9]{32}$/', (string) $token ) ) {
		return null;
	}
	$fichas = get_posts(
		array(
			'post_type'        => 'tpo_inicio',
			'post_status'      => array( 'publish', 'private' ),
			'posts_per_page'   => 1,
			'meta_key'         => 'tpo_token', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- pocas fichas.
			'meta_value'       => $token, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- ídem.
			'suppress_filters' => true,
		)
	);
	if ( ! $fichas || ! hash_equals( (string) get_post_meta( $fichas[0]->ID, 'tpo_token', true ), $token ) ) {
		return null;
	}
	return $fichas[0];
}

/**
 * Página donde está el formulario (la primera que tenga el shortcode).
 *
 * @return int ID de la página, o 0.
 */
function tpo_core_inicio_pagina() {
	$guardada = (int) get_option( 'tpo_core_inicio_pagina', 0 );
	if ( $guardada && has_shortcode( (string) get_post_field( 'post_content', $guardada ), 'tpo_inicio_proyecto' ) && 'publish' === get_post_status( $guardada ) ) {
		return $guardada;
	}
	$paginas = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			's'              => '[tpo_inicio_proyecto]',
			'fields'         => 'ids',
		)
	);
	$id      = $paginas ? (int) $paginas[0] : 0;
	update_option( 'tpo_core_inicio_pagina', $id, false );
	return $id;
}

/**
 * Enlace único del cliente.
 *
 * @param int $post_id ID de la ficha.
 * @return string Vacío si todavía no hay página con el formulario.
 */
function tpo_core_inicio_enlace( $post_id ) {
	$pagina = tpo_core_inicio_pagina();
	$token  = (string) get_post_meta( $post_id, 'tpo_token', true );
	return ( $pagina && $token ) ? add_query_arg( 'f', $token, get_permalink( $pagina ) ) : '';
}

/**
 * Archivos de la ficha agrupados por fila de material.
 *
 * @param int $post_id ID de la ficha.
 * @return array Lista de grupos [titulo, archivos[]] con el índice original de cada archivo.
 */
function tpo_core_inicio_archivos_por_slot( $post_id ) {
	$datos  = tpo_core_inicio_ficha_datos( $post_id );
	$grupos = array();
	foreach ( $datos['material'] as $i => $fila ) {
		$detalle            = tpo_core_inicio_detalle_fila( $fila );
		$grupos[ 'm' . $i ] = array(
			'titulo'   => $fila['que'] . ( $detalle ? ' (' . $detalle . ')' : '' ),
			'archivos' => array(),
		);
	}
	$grupos['otros'] = array(
		'titulo'   => __( 'Otro material', 'tpo-core' ),
		'archivos' => array(),
	);
	foreach ( (array) get_post_meta( $post_id, 'tpo_archivos', true ) as $n => $archivo ) {
		if ( empty( $archivo['nombre'] ) ) {
			continue;
		}
		$slot                          = isset( $grupos[ $archivo['slot'] ?? '' ] ) ? $archivo['slot'] : 'otros';
		$archivo['n']                  = $n;
		$archivo['descripcion']        = (string) ( $archivo['descripcion'] ?? '' );
		$grupos[ $slot ]['archivos'][] = $archivo;
	}
	return $grupos;
}

/**
 * Cajas de la ficha: propuesta (editable), enlace y respuestas.
 *
 * @param WP_Post $post Ficha.
 */
function tpo_core_inicio_cajas( $post ) {
	add_meta_box( 'tpo-inicio-enlace', __( 'Enlace para el cliente', 'tpo-core' ), 'tpo_core_inicio_caja_enlace', 'tpo_inicio', 'side', 'high' );
	if ( 'respondido' === get_post_meta( $post->ID, 'tpo_estado', true ) ) {
		add_meta_box( 'tpo-inicio-respuestas', __( 'Respuestas del cliente', 'tpo-core' ), 'tpo_core_inicio_caja_respuestas', 'tpo_inicio', 'normal', 'high' );
	}
	add_meta_box( 'tpo-inicio-ficha', __( 'Cliente y propuesta', 'tpo-core' ), 'tpo_core_inicio_caja_ficha', 'tpo_inicio', 'normal', 'high' );
}
add_action( 'add_meta_boxes_tpo_inicio', 'tpo_core_inicio_cajas' );

/**
 * Caja lateral con el enlace y el estado.
 *
 * @param WP_Post $post Ficha.
 */
function tpo_core_inicio_caja_enlace( $post ) {
	$estado = get_post_meta( $post->ID, 'tpo_estado', true );
	if ( 'publish' !== $post->post_status && 'private' !== $post->post_status ) {
		echo '<p>' . esc_html__( 'Guardá la ficha para generar el enlace.', 'tpo-core' ) . '</p>';
		return;
	}
	$enlace = tpo_core_inicio_enlace( $post->ID );
	if ( ! $enlace ) {
		echo '<p>' . esc_html__( 'Falta una página publicada con el código [tpo_inicio_proyecto].', 'tpo-core' ) . '</p>';
		return;
	}
	printf( '<p><input type="text" class="widefat" readonly value="%s" id="tpo-inicio-enlace-campo" onclick="this.select()"></p>', esc_attr( $enlace ) );
	printf( '<p><button type="button" class="button" data-copiar="tpo-inicio-enlace-campo">%s</button> <a class="button" href="%s" target="_blank" rel="noopener">%s</a></p>', esc_html__( 'Copiar enlace', 'tpo-core' ), esc_url( $enlace ), esc_html__( 'Ver', 'tpo-core' ) );
	echo '<p>' . ( 'respondido' === $estado ? '<strong>' . esc_html__( 'Respondido', 'tpo-core' ) . '</strong> · ' . esc_html( (string) get_post_meta( $post->ID, 'tpo_consentido', true ) ) : esc_html__( 'Esperando respuesta del cliente.', 'tpo-core' ) ) . '</p>';
	if ( 'respondido' === $estado ) {
		printf( '<p><label><input type="checkbox" name="tpo_ficha[reabrir]" value="1"> %s</label></p>', esc_html__( 'Permitir que lo vuelva a completar (se borran sus respuestas y archivos)', 'tpo-core' ) );
	}
}

/**
 * Caja editable: datos del cliente, charla y propuesta.
 *
 * @param WP_Post $post Ficha.
 */
function tpo_core_inicio_caja_ficha( $post ) {
	wp_nonce_field( 'tpo_inicio_ficha', 'tpo_inicio_ficha_nonce' );
	$ficha    = (array) get_post_meta( $post->ID, 'tpo_ficha', true );
	$material = array_values( (array) ( $ficha['material'] ?? array() ) );
	if ( ! $material ) {
		$material = array(
			array(
				'pagina'   => '',
				'que'      => '',
				'cantidad' => '',
				'formato'  => '',
			),
		);
	}
	$campo = static function ( $nombre, $etiqueta, $valor, $tipo = 'text', $ayuda = '' ) {
		$id = 'tpo-ficha-' . str_replace( array( '[', ']' ), array( '-', '' ), $nombre );
		printf( '<p><label for="%1$s"><strong>%2$s</strong></label><br>', esc_attr( $id ), esc_html( $etiqueta ) );
		if ( 'textarea' === $tipo ) {
			printf( '<textarea class="widefat" rows="4" id="%1$s" name="tpo_ficha[%2$s]">%3$s</textarea>', esc_attr( $id ), esc_attr( $nombre ), esc_textarea( (string) $valor ) );
		} else {
			printf( '<input class="widefat" type="%4$s" id="%1$s" name="tpo_ficha[%2$s]" value="%3$s">', esc_attr( $id ), esc_attr( $nombre ), esc_attr( (string) $valor ), esc_attr( $tipo ) );
		}
		if ( $ayuda ) {
			printf( '<span class="description">%s</span>', esc_html( $ayuda ) );
		}
		echo '</p>';
	};
	?>
	<h3><?php esc_html_e( '1. Cliente', 'tpo-core' ); ?></h3>
	<?php
	$campo( 'nombre', __( 'Nombre de la persona', 'tpo-core' ), $ficha['nombre'] ?? '' );
	$campo( 'email', __( 'Correo', 'tpo-core' ), $ficha['email'] ?? '', 'email' );
	?>
	<p><strong><?php esc_html_e( 'Tipo de web', 'tpo-core' ); ?></strong><br>
	<?php foreach ( tpo_core_inicio_tipos() as $clave => $nombre ) : ?>
		<label style="margin-right:16px"><input type="radio" name="tpo_ficha[tipo]" value="<?php echo esc_attr( $clave ); ?>" <?php checked( $ficha['tipo'] ?? 'estrategica', $clave ); ?>> <?php echo esc_html( $nombre ); ?></label>
	<?php endforeach; ?>
	</p>
	<p><strong><?php esc_html_e( 'País del cliente', 'tpo-core' ); ?></strong><br>
	<?php $tpo_pais = get_post_meta( $post->ID, 'tpo_pais', true ) ? get_post_meta( $post->ID, 'tpo_pais', true ) : 'latam'; ?>
		<label style="margin-right:16px"><input type="radio" name="tpo_ficha[pais]" value="es" <?php checked( $tpo_pais, 'es' ); ?>> <?php esc_html_e( 'España (el formulario le habla de tú)', 'tpo-core' ); ?></label>
		<label><input type="radio" name="tpo_ficha[pais]" value="latam" <?php checked( $tpo_pais, 'latam' ); ?>> <?php esc_html_e( 'Latinoamérica (le habla de vos)', 'tpo-core' ); ?></label>
	</p>
	<p><strong><?php esc_html_e( 'Opcionales contratados', 'tpo-core' ); ?></strong><br>
		<label style="margin-right:16px"><input type="checkbox" name="tpo_ficha[diseno]" value="1" <?php checked( (bool) get_post_meta( $post->ID, 'tpo_diseno', true ) ); ?>> <?php esc_html_e( 'Diseño a medida', 'tpo-core' ); ?></label>
		<label style="margin-right:16px"><input type="checkbox" name="tpo_ficha[copy]" value="1" <?php checked( (bool) get_post_meta( $post->ID, 'tpo_copy', true ) ); ?>> <?php esc_html_e( 'Textos de venta', 'tpo-core' ); ?></label>
		<label><input type="checkbox" name="tpo_ficha[identidad]" value="1" <?php checked( (bool) get_post_meta( $post->ID, 'tpo_identidad', true ) ); ?>> <?php esc_html_e( 'Marca personal', 'tpo-core' ); ?></label><br>
		<span class="description"><?php esc_html_e( 'Landing o Web Completa = Diseño a medida + Textos de venta: marcá los dos. Cada opcional suma sus preguntas al formulario. Para verlo como el cliente, guardá y tocá «Ver» en el recuadro del enlace.', 'tpo-core' ); ?></span>
	</p>

	<h3><?php esc_html_e( '2. Lo que te contó en la charla', 'tpo-core' ); ?></h3>
	<p class="description"><?php esc_html_e( 'El cliente lo ve resumido y solo te avisa si algo cambió. Lo que dejes vacío no se muestra.', 'tpo-core' ); ?></p>
	<?php
	foreach ( tpo_core_inicio_preguntas_charla() as $clave => $etiqueta ) {
		$campo( 'charla][' . $clave, $etiqueta, $ficha['charla'][ $clave ] ?? '', 'textarea' );
	}
	?>

	<h3><?php esc_html_e( '3. Propuesta (después del estudio)', 'tpo-core' ); ?></h3>
	<?php
	$estudio = tpo_core_inicio_estudio( $post->ID );
	?>
	<p><label for="tpo-ficha-estudio"><strong><?php esc_html_e( 'PDF del estudio', 'tpo-core' ); ?></strong></label><br>
	<?php if ( $estudio ) : ?>
		<?php
		/* translators: %s: nombre del archivo. */
		printf( esc_html__( 'Cargado: %s', 'tpo-core' ), '<strong>' . esc_html( $estudio['nombre'] ) . '</strong>' );
		?>
		<label style="margin-left:12px"><input type="checkbox" name="tpo_ficha[quitar_estudio]" value="1"> <?php esc_html_e( 'Quitar', 'tpo-core' ); ?></label><br>
	<?php endif; ?>
	<input type="file" id="tpo-ficha-estudio" name="tpo_estudio" accept=".pdf,application/pdf"><br>
	<span class="description"><?php esc_html_e( 'Palabras clave, competencia y estructura. El cliente lo abre con un botón en «Así va a ser la estructura de tu web».', 'tpo-core' ); ?></span></p>
	<?php
	$campo( 'mensaje', __( 'Mensaje para el cliente', 'tpo-core' ), $ficha['mensaje'] ?? '', 'textarea', __( 'Opcional: explicale la propuesta con tus palabras.', 'tpo-core' ) );
	$campo( 'paginas', __( 'Páginas', 'tpo-core' ), $ficha['paginas'] ?? '', 'textarea', __( 'Una por línea, con dos puntos para explicar: «Servicios: una página por cada servicio, para aparecer en Google».', 'tpo-core' ) );
	$campo( 'funciones', __( 'Funciones', 'tpo-core' ), $ficha['funciones'] ?? '', 'textarea', __( 'Una por línea: «Botón de WhatsApp: en todas las páginas».', 'tpo-core' ) );
	?>
	<p><strong><?php esc_html_e( 'Material que necesitás', 'tpo-core' ); ?></strong><br><span class="description"><?php esc_html_e( 'Una fila por cosa. El cliente ve cada fila con su propio botón para subir.', 'tpo-core' ); ?></span></p>
	<table class="widefat tpo-inicio-material" style="max-width:900px">
		<thead><tr><th><?php esc_html_e( 'Página', 'tpo-core' ); ?></th><th><?php esc_html_e( 'Qué necesitás', 'tpo-core' ); ?></th><th style="width:90px"><?php esc_html_e( 'Cantidad', 'tpo-core' ); ?></th><th style="width:130px"><?php esc_html_e( 'Formato', 'tpo-core' ); ?></th><th style="width:40px"></th></tr></thead>
		<tbody>
		<?php foreach ( $material as $i => $fila ) : ?>
			<tr>
				<td><input class="widefat" type="text" name="tpo_ficha[material][<?php echo (int) $i; ?>][pagina]" value="<?php echo esc_attr( $fila['pagina'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Inicio', 'tpo-core' ); ?>"></td>
				<td><input class="widefat" type="text" name="tpo_ficha[material][<?php echo (int) $i; ?>][que]" value="<?php echo esc_attr( $fila['que'] ?? '' ); ?>" placeholder="<?php esc_attr_e( 'Foto del local por fuera', 'tpo-core' ); ?>"></td>
				<td><input class="widefat" type="text" name="tpo_ficha[material][<?php echo (int) $i; ?>][cantidad]" value="<?php echo esc_attr( $fila['cantidad'] ?? '' ); ?>" placeholder="1"></td>
				<td><select class="widefat" name="tpo_ficha[material][<?php echo (int) $i; ?>][formato]">
					<?php foreach ( tpo_core_inicio_formatos() as $formato ) : ?>
						<option value="<?php echo esc_attr( $formato ); ?>" <?php selected( $fila['formato'] ?? '', $formato ); ?>><?php echo esc_html( '' === $formato ? '—' : $formato ); ?></option>
					<?php endforeach; ?>
				</select></td>
				<td><button type="button" class="button-link tpo-quitar-fila" aria-label="<?php esc_attr_e( 'Quitar fila', 'tpo-core' ); ?>">✕</button></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	<p><button type="button" class="button tpo-agregar-fila"><?php esc_html_e( 'Agregar fila', 'tpo-core' ); ?></button></p>
	<?php
}

/**
 * Caja de solo lectura con las respuestas y los archivos del cliente.
 *
 * @param WP_Post $post Ficha.
 */
function tpo_core_inicio_caja_respuestas( $post ) {
	$respuestas = (array) get_post_meta( $post->ID, 'tpo_respuestas', true );
	$valor      = static function ( $campo ) use ( $respuestas ) {
		$v = $respuestas[ $campo ] ?? '';
		$v = is_array( $v ) ? implode( ', ', $v ) : (string) $v;
		return '' === $v ? '—' : $v;
	};
	$fila       = static function ( $etiqueta, $html ) {
		printf( '<tr><th style="width:35%%">%s</th><td>%s</td></tr>', esc_html( $etiqueta ), $html ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escapado al armarlo.
	};
	$propuesta  = tpo_core_inicio_campos_propuesta();

	printf( '<h3>%s</h3><table class="widefat striped" style="margin-bottom:16px"><tbody>', esc_html__( 'Propuesta', 'tpo-core' ) );
	foreach ( array( 'propuesta_comentarios', 'charla_correcciones' ) as $campo ) {
		$fila( $propuesta[ $campo ][1], nl2br( esc_html( $valor( $campo ) ) ) );
	}
	echo '</tbody></table>';

	printf( '<h3>%s</h3><table class="widefat striped" style="margin-bottom:16px"><tbody>', esc_html__( 'Material', 'tpo-core' ) );
	foreach ( tpo_core_inicio_archivos_por_slot( $post->ID ) as $grupo ) {
		$enlaces = array();
		foreach ( $grupo['archivos'] as $archivo ) {
			$enlaces[] = '<a href="' . esc_url( tpo_core_inicio_url_archivo( $post->ID, $archivo['n'] ) ) . '">' . esc_html( $archivo['nombre'] ) . '</a> (' . esc_html( size_format( $archivo['bytes'] ) ) . ')' . ( $archivo['descripcion'] ? ' — <em>' . esc_html( $archivo['descripcion'] ) . '</em>' : '' );
		}
		$fila( $grupo['titulo'], $enlaces ? implode( '<br>', $enlaces ) : '—' );
	}
	$enlace = $respuestas['material_enlace'] ?? '';
	$fila( $propuesta['material_enlace'][1], $enlace ? '<a href="' . esc_url( $enlace ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $enlace ) . '</a>' : '—' );
	echo '</tbody></table>';

	foreach ( tpo_core_inicio_secciones( $post->ID ) as $seccion ) {
		printf( '<h3>%s</h3><table class="widefat striped" style="margin-bottom:16px"><tbody>', esc_html( $seccion['titulo'] ) );
		foreach ( $seccion['campos'] as $campo => $def ) {
			$fila( $def[1], nl2br( esc_html( $valor( $campo ) ) ) );
		}
		echo '</tbody></table>';
	}
	printf( '<p><em>%s %s</em></p>', esc_html__( 'Aceptó la política de privacidad el', 'tpo-core' ), esc_html( (string) get_post_meta( $post->ID, 'tpo_consentido', true ) ) );
}

/**
 * Guarda la ficha (solo desde el escritorio, con nonce y permiso) y crea el token la primera vez.
 *
 * @param int $post_id ID de la ficha.
 */
function tpo_core_inicio_guardar_ficha( $post_id ) {
	if ( ! isset( $_POST['tpo_inicio_ficha_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_inicio_ficha_nonce'] ) ), 'tpo_inicio_ficha' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$entrada = isset( $_POST['tpo_ficha'] ) && is_array( $_POST['tpo_ficha'] ) ? wp_unslash( $_POST['tpo_ficha'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- se limpia campo por campo abajo.
	$tipo    = sanitize_key( $entrada['tipo'] ?? '' );
	$ficha   = array(
		'nombre'    => sanitize_text_field( $entrada['nombre'] ?? '' ),
		'email'     => sanitize_email( $entrada['email'] ?? '' ),
		'tipo'      => array_key_exists( $tipo, tpo_core_inicio_tipos() ) ? $tipo : 'estrategica',
		'mensaje'   => sanitize_textarea_field( $entrada['mensaje'] ?? '' ),
		'paginas'   => sanitize_textarea_field( $entrada['paginas'] ?? '' ),
		'funciones' => sanitize_textarea_field( $entrada['funciones'] ?? '' ),
		'charla'    => array(),
		'material'  => array(),
	);
	foreach ( array_keys( tpo_core_inicio_preguntas_charla() ) as $clave ) {
		$ficha['charla'][ $clave ] = sanitize_textarea_field( $entrada['charla'][ $clave ] ?? '' );
	}
	foreach ( (array) ( $entrada['material'] ?? array() ) as $fila ) {
		$que = sanitize_text_field( $fila['que'] ?? '' );
		if ( '' === $que ) {
			continue;
		}
		$formato             = sanitize_text_field( $fila['formato'] ?? '' );
		$ficha['material'][] = array(
			'pagina'   => sanitize_text_field( $fila['pagina'] ?? '' ),
			'que'      => $que,
			'cantidad' => sanitize_text_field( $fila['cantidad'] ?? '' ),
			'formato'  => in_array( $formato, tpo_core_inicio_formatos(), true ) ? $formato : '',
		);
	}
	update_post_meta( $post_id, 'tpo_ficha', $ficha );
	update_post_meta( $post_id, 'tpo_pais', ( isset( $entrada['pais'] ) && 'es' === $entrada['pais'] ) ? 'es' : 'latam' );
	foreach ( array( 'diseno', 'copy', 'identidad' ) as $opcional ) {
		if ( ! empty( $entrada[ $opcional ] ) ) {
			update_post_meta( $post_id, 'tpo_' . $opcional, 1 );
		} else {
			delete_post_meta( $post_id, 'tpo_' . $opcional );
		}
	}

	// Sin nombre de negocio, el título toma el nombre de la persona (para no tener fichas «sin título»).
	if ( '' === trim( (string) get_post_field( 'post_title', $post_id ) ) && '' !== $ficha['nombre'] ) {
		remove_action( 'save_post_tpo_inicio', 'tpo_core_inicio_guardar_ficha' );
		wp_update_post(
			array(
				'ID'         => $post_id,
				'post_title' => $ficha['nombre'],
			)
		);
		add_action( 'save_post_tpo_inicio', 'tpo_core_inicio_guardar_ficha' );
	}

	if ( ! get_post_meta( $post_id, 'tpo_token', true ) ) {
		update_post_meta( $post_id, 'tpo_token', strtolower( wp_generate_password( 32, false, false ) ) );
		update_post_meta( $post_id, 'tpo_estado', 'pendiente' );
	}

	tpo_core_inicio_guardar_estudio( $post_id, ! empty( $entrada['quitar_estudio'] ) );

	// Reabrir: borra respuestas y archivos para que el cliente lo complete de nuevo.
	if ( ! empty( $entrada['reabrir'] ) && 'respondido' === get_post_meta( $post_id, 'tpo_estado', true ) ) {
		tpo_core_inicio_borrar_carpeta( (string) get_post_meta( $post_id, 'tpo_lote', true ) );
		foreach ( array( 'tpo_respuestas', 'tpo_archivos', 'tpo_lote', 'tpo_consentido', 'tpo_correo_ok', 'tpo_sin_leer' ) as $meta ) {
			delete_post_meta( $post_id, $meta );
		}
		update_post_meta( $post_id, 'tpo_estado', 'pendiente' );
	}
}
add_action( 'save_post_tpo_inicio', 'tpo_core_inicio_guardar_ficha' );

/**
 * Las fichas se guardan siempre como privadas (nunca son públicas).
 *
 * @param array $datos Datos de la entrada.
 * @return array
 */
function tpo_core_inicio_privada( $datos ) {
	if ( 'tpo_inicio' === $datos['post_type'] && 'publish' === $datos['post_status'] ) {
		$datos['post_status'] = 'private';
	}
	return $datos;
}
add_filter( 'wp_insert_post_data', 'tpo_core_inicio_privada' );

/**
 * Script de la ficha: agregar y quitar filas de material, copiar el enlace.
 *
 * @param string $pantalla Pantalla actual.
 */
function tpo_core_inicio_script_ficha( $pantalla ) {
	if ( ! in_array( $pantalla, array( 'post.php', 'post-new.php' ), true ) || 'tpo_inicio' !== get_post_type() ) {
		return;
	}
	wp_enqueue_script( 'tpo-inicio-ficha', TPO_CORE_URL . 'assets/inicio-ficha.js', array(), TPO_CORE_VERSION, array( 'in_footer' => true ) );
}
add_action( 'admin_enqueue_scripts', 'tpo_core_inicio_script_ficha' );

/**
 * Al abrir una ficha respondida, deja de contarse como «sin leer».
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
		'title'      => __( 'Negocio', 'tpo-core' ),
		'tpo_tipo'   => __( 'Tipo', 'tpo-core' ),
		'tpo_estado' => __( 'Estado', 'tpo-core' ),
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
	$datos = tpo_core_inicio_ficha_datos( $post_id );
	if ( 'tpo_tipo' === $columna ) {
		echo esc_html( tpo_core_inicio_tipos()[ $datos['tipo'] ] ?? '—' );
	}
	if ( 'tpo_estado' === $columna ) {
		$respondido = 'respondido' === get_post_meta( $post_id, 'tpo_estado', true );
		echo $respondido ? '<strong>' . esc_html__( 'Respondido', 'tpo-core' ) . '</strong>' : esc_html__( 'Esperando', 'tpo-core' );
	}
}
add_action( 'manage_tpo_inicio_posts_custom_column', 'tpo_core_columna_inicio', 10, 2 );

/**
 * El formulario de la ficha acepta archivos (para el PDF del estudio).
 *
 * @param WP_Post $post Entrada que se edita.
 */
function tpo_core_inicio_form_archivos( $post ) {
	if ( 'tpo_inicio' === $post->post_type ) {
		echo ' enctype="multipart/form-data"';
	}
}
add_action( 'post_edit_form_tag', 'tpo_core_inicio_form_archivos' );

/**
 * PDF del estudio de la ficha, si existe.
 *
 * @param int $post_id ID de la ficha.
 * @return array{nombre: string, archivo: string}|null
 */
function tpo_core_inicio_estudio( $post_id ) {
	$estudio = get_post_meta( $post_id, 'tpo_estudio', true );
	if ( ! is_array( $estudio ) || empty( $estudio['archivo'] ) || ! is_file( tpo_core_inicio_dir_base() . '/' . $estudio['archivo'] ) ) {
		return null;
	}
	return $estudio;
}

/**
 * Guarda (o quita) el PDF del estudio subido desde la ficha. Solo PDF, en la carpeta privada.
 *
 * @param int  $post_id ID de la ficha.
 * @param bool $quitar  Quitar el PDF actual.
 */
function tpo_core_inicio_guardar_estudio( $post_id, $quitar ) {
	$actual = tpo_core_inicio_estudio( $post_id );
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.Security.NonceVerification.Missing -- nonce verificado en tpo_core_inicio_guardar_ficha(); el archivo se valida abajo.
	$archivo = isset( $_FILES['tpo_estudio'] ) && is_array( $_FILES['tpo_estudio'] ) ? $_FILES['tpo_estudio'] : array();
	$nuevo   = ! empty( $archivo['tmp_name'] ) && UPLOAD_ERR_OK === (int) ( $archivo['error'] ?? 1 ) && is_uploaded_file( $archivo['tmp_name'] );

	if ( ( $quitar || $nuevo ) && $actual ) {
		wp_delete_file( tpo_core_inicio_dir_base() . '/' . $actual['archivo'] );
		delete_post_meta( $post_id, 'tpo_estudio' );
	}
	if ( ! $nuevo ) {
		return;
	}

	$nombre   = sanitize_file_name( wp_basename( (string) $archivo['name'] ) );
	$revision = wp_check_filetype_and_ext( $archivo['tmp_name'], $nombre, array( 'pdf' => 'application/pdf' ) );
	if ( 'pdf' !== $revision['ext'] || (int) $archivo['size'] > tpo_core_inicio_max_bytes() ) {
		return;
	}
	$carpeta = tpo_core_inicio_dir_base() . '/estudios';
	if ( ! is_dir( $carpeta ) ) {
		wp_mkdir_p( $carpeta );
	}
	$destino = 'estudios/' . wp_generate_password( 20, false, false ) . '.pdf';
	if ( move_uploaded_file( $archivo['tmp_name'], tpo_core_inicio_dir_base() . '/' . $destino ) ) {
		update_post_meta(
			$post_id,
			'tpo_estudio',
			array(
				'nombre'  => $nombre,
				'archivo' => $destino,
			)
		);
	}
}

/**
 * Enlace para que el cliente abra el PDF del estudio (con el token de su formulario).
 *
 * @param string $token Token del enlace del cliente.
 * @return string
 */
function tpo_core_inicio_url_estudio( $token ) {
	return add_query_arg(
		array(
			'action' => 'tpo_inicio_estudio',
			'f'      => $token,
		),
		admin_url( 'admin-post.php' )
	);
}

/**
 * Muestra el PDF del estudio a quien tiene el enlace del cliente (o a un usuario que puede editar la ficha).
 */
function tpo_core_inicio_ver_estudio() {
	$ficha   = tpo_core_inicio_ficha_por_token( isset( $_GET['f'] ) ? sanitize_key( wp_unslash( $_GET['f'] ) ) : '' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- el token del enlace es la llave de acceso.
	$estudio = $ficha ? tpo_core_inicio_estudio( $ficha->ID ) : null;
	if ( ! $estudio ) {
		wp_die( esc_html__( 'El estudio no está disponible.', 'tpo-core' ), '', array( 'response' => 404 ) );
	}
	$ruta = tpo_core_inicio_dir_base() . '/' . $estudio['archivo'];
	nocache_headers();
	header( 'Content-Type: application/pdf' );
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Content-Disposition: inline; filename="' . str_replace( array( '"', "\r", "\n" ), '', $estudio['nombre'] ) . '"' );
	header( 'Content-Length: ' . filesize( $ruta ) );
	readfile( $ruta ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- entrega directa del PDF.
	exit;
}
add_action( 'admin_post_nopriv_tpo_inicio_estudio', 'tpo_core_inicio_ver_estudio' );
add_action( 'admin_post_tpo_inicio_estudio', 'tpo_core_inicio_ver_estudio' );

/**
 * Al borrar definitivamente una ficha, borra también el PDF del estudio.
 *
 * @param int $post_id ID.
 */
function tpo_core_inicio_borrar_estudio( $post_id ) {
	if ( 'tpo_inicio' === get_post_type( $post_id ) && tpo_core_inicio_estudio( $post_id ) ) {
		wp_delete_file( tpo_core_inicio_dir_base() . '/' . tpo_core_inicio_estudio( $post_id )['archivo'] );
	}
}
add_action( 'before_delete_post', 'tpo_core_inicio_borrar_estudio' );
