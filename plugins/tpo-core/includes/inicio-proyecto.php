<?php
/**
 * Formulario «Inicio de proyecto» para cada cliente.
 *
 * Forma de trabajo: 1) charla con el cliente, 2) estudio de palabras clave y competencia,
 * 3) formulario personalizado. Juan Pablo carga en la ficha del cliente (Consultas → Formularios
 * de clientes) lo que le contó y la propuesta (páginas, funciones y material); el plugin genera
 * un enlace único. El cliente ve la propuesta y completa solo lo que falta, una sola vez.
 *
 * El formulario se muestra con el shortcode [tpo_inicio_proyecto] y solo con un enlace válido.
 *
 * Seguridad: enlace con token aleatorio, nonce, campo trampa, tiempo mínimo de llenado,
 * validación y sanitización campo por campo. No acepta contraseñas.
 *
 * @package TPO_Core
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Preguntas fijas del formulario (las que no se resuelven en la charla ni en el estudio).
 *
 * Cada campo: tipo, etiqueta, ayuda, obligatorio y, si corresponde, opciones.
 *
 * @param int $post_id ID de la ficha (para sumar la sección de diseño si corresponde).
 * @return array
 */
function tpo_core_inicio_secciones( $post_id = 0 ) {
	$secciones = array(
		array(
			'titulo' => __( 'Tus servicios, en detalle', 'tpo-core' ),
			'campos' => array(
				'servicios_detalle' => array( 'textarea', __( 'Contame más de cada servicio o producto', 'tpo-core' ), __( 'Qué incluye, cómo trabajás, cuánto tarda, precios si querés mostrarlos. Con esto escribo los textos de la web.', 'tpo-core' ), false ),
			),
		),
		array(
			'titulo' => __( 'Opiniones de clientes', 'tpo-core' ),
			'campos' => array(
				'opiniones'         => array( 'textarea', __( 'Pegá opiniones o comentarios de tus clientes', 'tpo-core' ), __( 'Con el nombre de la persona, si lo tenés.', 'tpo-core' ), false ),
				'opiniones_donde'   => array( 'textarea', __( '¿Dónde tenés tus opiniones? Pegá el enlace', 'tpo-core' ), __( 'Si son reseñas de Google: buscá tu negocio en Google Maps, tocá «Compartir», copiá el enlace y pegalo acá. Si están en Instagram, Facebook u otro sitio, pegá ese enlace. Uno por línea.', 'tpo-core' ), false ),
				'opiniones_permiso' => array( 'checkbox', __( 'Permiso para publicarlas', 'tpo-core' ), __( 'Para mostrar el nombre de alguien en la web hace falta su consentimiento.', 'tpo-core' ), false, array( __( 'Tengo permiso de esas personas para publicar su opinión con su nombre', 'tpo-core' ) ) ),
			),
		),
		array(
			'titulo' => __( 'Estilo', 'tpo-core' ),
			'campos' => array(
				'referencias' => array( 'textarea', __( 'Webs que te gustan', 'tpo-core' ), __( 'Pegá los enlaces, uno por línea.', 'tpo-core' ), false ),
				'que_gusta'   => array( 'textarea', __( '¿Qué te gusta de esas webs?', 'tpo-core' ), __( 'Diseño, colores, estructura, textos…', 'tpo-core' ), false ),
				'no_gusta'    => array( 'textarea', __( 'Webs o estilos que NO te gustan', 'tpo-core' ), __( 'Ayuda tanto como lo que sí te gusta.', 'tpo-core' ), false ),
				'colores'     => array( 'text', __( 'Colores o estilo que preferís', 'tpo-core' ), __( 'Solo si todavía no tenés identidad visual.', 'tpo-core' ), false ),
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
			'titulo' => __( 'Plazos y comentarios', 'tpo-core' ),
			'campos' => array(
				'fecha'        => array( 'date', __( '¿Para cuándo necesitás la web?', 'tpo-core' ), __( 'Si no hay apuro, dejalo vacío.', 'tpo-core' ), false ),
				'fecha_motivo' => array( 'text', __( '¿Hay algún motivo para esa fecha?', 'tpo-core' ), __( 'Un lanzamiento, una campaña, una temporada…', 'tpo-core' ), false ),
				'comentarios'  => array( 'textarea', __( '¿Algo más que quieras contarme?', 'tpo-core' ), '', false ),
			),
		),
	);

	// Opcionales contratados (casillas de la ficha): sus secciones van después de «Estilo».
	if ( $post_id ) {
		$diseno    = (bool) get_post_meta( $post_id, 'tpo_diseno', true );
		$identidad = (bool) get_post_meta( $post_id, 'tpo_identidad', true );
		$copy      = (bool) get_post_meta( $post_id, 'tpo_copy', true );
		$extra     = array();
		if ( $diseno || $identidad ) {
			$extra[] = tpo_core_inicio_seccion_estilo_marca();
		}
		if ( $diseno ) {
			$extra[] = tpo_core_inicio_seccion_diseno();
		}
		if ( $identidad ) {
			$extra[] = tpo_core_inicio_seccion_identidad();
			// Los colores se piden en «Marca personal»: no se repiten en «Estilo».
			unset( $secciones[2]['campos']['colores'] );
		}
		if ( $copy ) {
			$extra[] = tpo_core_inicio_seccion_textos();
		}
		array_splice( $secciones, 3, 0, $extra );
	}
	return $secciones;
}

/**
 * Sección común al diseño visual y a la identidad de marca (se muestra una sola vez).
 *
 * @return array
 */
function tpo_core_inicio_seccion_estilo_marca() {
	return array(
		'titulo' => __( 'Estilo de tu marca', 'tpo-core' ),
		'aviso'  => __( 'Estas respuestas me orientan para el diseño. En cada escala marcá dónde te ubicarías: el punto del medio significa «ni una cosa ni la otra».', 'tpo-core' ),
		'campos' => array(
			'd_epoca'           => array( 'escala', __( '¿Clásica o moderna?', 'tpo-core' ), '', true, array( __( 'Clásica', 'tpo-core' ), __( 'Moderna', 'tpo-core' ) ) ),
			'd_tono'            => array( 'escala', __( '¿Sobria o llamativa?', 'tpo-core' ), '', true, array( __( 'Sobria', 'tpo-core' ), __( 'Llamativa', 'tpo-core' ) ) ),
			'd_trato'           => array( 'escala', __( '¿Seria o cercana?', 'tpo-core' ), '', true, array( __( 'Seria', 'tpo-core' ), __( 'Cercana', 'tpo-core' ) ) ),
			'd_densidad'        => array( 'escala', __( '¿Despojada o con mucho contenido visual?', 'tpo-core' ), '', true, array( __( 'Despojada', 'tpo-core' ), __( 'Con mucho contenido visual', 'tpo-core' ) ) ),
			'd_transmitir'      => array(
				'checkbox',
				__( '¿Qué querés transmitir?', 'tpo-core' ),
				__( 'Elegí hasta 3.', 'tpo-core' ),
				false,
				array(
					__( 'Confianza', 'tpo-core' ),
					__( 'Profesionalismo', 'tpo-core' ),
					__( 'Cercanía', 'tpo-core' ),
					__( 'Experiencia', 'tpo-core' ),
					__( 'Modernidad', 'tpo-core' ),
					__( 'Exclusividad', 'tpo-core' ),
					__( 'Rapidez', 'tpo-core' ),
					__( 'Tranquilidad', 'tpo-core' ),
					__( 'Innovación', 'tpo-core' ),
				),
				3,
			),
			'd_transmitir_otro' => array( 'text', __( 'Otra sensación que quieras transmitir', 'tpo-core' ), '', false ),
			'd_colores_no'      => array( 'text', __( 'Colores que NO querés usar', 'tpo-core' ), '', false ),
		),
	);
}

/**
 * Sección de identidad de marca (logo, colores y tipografías).
 *
 * @return array
 */
function tpo_core_inicio_seccion_identidad() {
	return array(
		'titulo' => __( 'Marca personal', 'tpo-core' ),
		'aviso'  => __( 'Contrataste tu marca personal. Con estas respuestas diseño tu logo, tu paleta de colores y tus tipografías. No hace falta que tengas todo definido.', 'tpo-core' ),
		'campos' => array(
			'i_nombre'     => array( 'text', __( 'Nombre de la marca, tal como debe aparecer en el logo', 'tpo-core' ), __( 'Respetá mayúsculas, tildes y espacios.', 'tpo-core' ), true ),
			'i_eslogan'    => array( 'text', __( 'Eslogan o frase de la marca', 'tpo-core' ), __( 'Si tenés uno.', 'tpo-core' ), false ),
			'i_persona'    => array( 'textarea', __( 'Si tu marca fuera una persona, ¿cómo sería?', 'tpo-core' ), __( 'Su carácter, cómo habla, cómo se viste, qué transmite.', 'tpo-core' ), true ),
			'i_tipo_logo'  => array(
				'radio',
				__( '¿Qué tipo de logo preferís?', 'tpo-core' ),
				'',
				false,
				array(
					__( 'Solo el nombre, con una tipografía especial', 'tpo-core' ),
					__( 'Un símbolo junto al nombre', 'tpo-core' ),
					__( 'No tengo preferencia', 'tpo-core' ),
				),
			),
			'i_simbolo'    => array( 'textarea', __( '¿Hay algún símbolo, objeto o idea que quieras que aparezca?', 'tpo-core' ), '', false ),
			'i_colores'    => array( 'text', __( 'Colores que te representan o te gustan', 'tpo-core' ), '', false ),
			'i_logos'      => array( 'textarea', __( 'Logos o marcas que te gustan visualmente', 'tpo-core' ), __( 'Pegá los enlaces o escribí los nombres, y contame qué te gusta de cada uno.', 'tpo-core' ), false ),
			'i_aplicacion' => array(
				'checkbox',
				__( '¿Dónde vas a usar tu marca?', 'tpo-core' ),
				'',
				false,
				array(
					__( 'Web', 'tpo-core' ),
					__( 'Redes sociales', 'tpo-core' ),
					__( 'Tarjetas y papelería', 'tpo-core' ),
					__( 'Cartel o local', 'tpo-core' ),
					__( 'Vehículo o uniformes', 'tpo-core' ),
					__( 'Presentaciones', 'tpo-core' ),
				),
			),
			'i_especial'   => array( 'textarea', __( '¿Hay algo que sí o sí quieras que tenga tu marca?', 'tpo-core' ), '', false ),
		),
	);
}

/**
 * Sección de textos de venta (copywriting): solo lo que no se pregunta en la charla ni en el resto del formulario.
 *
 * @return array
 */
function tpo_core_inicio_seccion_textos() {
	return array(
		'titulo' => __( 'Textos de venta', 'tpo-core' ),
		'aviso'  => __( 'Contrataste los textos de venta. Con estas respuestas escribo textos que generen confianza y lleven a la consulta. No hace falta que escribas perfecto: respondé con tus palabras y yo me encargo del resto.', 'tpo-core' ),
		'campos' => array(
			'c_tratamiento'    => array(
				'radio',
				__( '¿Cómo querés que los textos se dirijan a tus clientes?', 'tpo-core' ),
				'',
				true,
				array(
					__( 'De vos (ej.: «contactanos»)', 'tpo-core' ),
					__( 'De tú (ej.: «contáctanos»)', 'tpo-core' ),
					__( 'De usted (ej.: «contáctenos»)', 'tpo-core' ),
				),
			),
			'c_formalidad'     => array( 'escala', __( '¿Formal o cercano?', 'tpo-core' ), '', true, array( __( 'Formal', 'tpo-core' ), __( 'Cercano', 'tpo-core' ) ) ),
			'c_tecnico'        => array( 'escala', __( '¿Técnico o simple?', 'tpo-core' ), '', true, array( __( 'Técnico', 'tpo-core' ), __( 'Simple', 'tpo-core' ) ) ),
			'c_trayectoria'    => array( 'text', __( '¿Hace cuánto te dedicás a esto?', 'tpo-core' ), '', false ),
			'c_equipo'         => array( 'text', __( '¿Trabajás solo o con equipo?', 'tpo-core' ), __( 'Si tenés equipo, contame cuántas personas son y qué hace cada una.', 'tpo-core' ), false ),
			'c_confianza'      => array( 'textarea', __( 'Datos que generan confianza', 'tpo-core' ), __( 'Títulos, certificaciones, años de experiencia, cantidad de clientes o casos, premios.', 'tpo-core' ), false ),
			'c_frenos'         => array( 'textarea', __( '¿Qué dudas o temores tiene tu cliente antes de contratarte?', 'tpo-core' ), __( 'Por ejemplo: el precio, no saber si su caso tiene solución o haber tenido una mala experiencia.', 'tpo-core' ), true ),
			'c_resultado'      => array( 'textarea', __( '¿Qué cambia para tu cliente después de trabajar con vos?', 'tpo-core' ), '', true ),
			'c_preguntas'      => array( 'textarea', __( '¿Qué preguntas te hacen siempre tus clientes?', 'tpo-core' ), __( 'Con esto armo las preguntas frecuentes de la web.', 'tpo-core' ), false ),
			'c_caso'           => array( 'textarea', __( 'Contame un caso real, sin nombres', 'tpo-core' ), __( 'Cómo llegó el cliente, qué hiciste y cómo terminó.', 'tpo-core' ), false ),
			'c_palabras'       => array( 'textarea', __( 'Palabras o frases que querés usar, o que preferís evitar', 'tpo-core' ), '', false ),
			'c_imprescindible' => array( 'textarea', __( '¿Hay algo que sí o sí tenga que aparecer en los textos?', 'tpo-core' ), '', false ),
		),
	);
}

/**
 * Sección extra para quien contrató el diseño visual personalizado.
 *
 * Las escalas guardan un texto legible («Más bien moderna»), no un número.
 *
 * @return array
 */
function tpo_core_inicio_seccion_diseno() {
	return array(
		'titulo' => __( 'Diseño de la web', 'tpo-core' ),
		'aviso'  => __( 'Contrataste el diseño a medida. Con estas respuestas preparo una propuesta visual pensada para tu negocio.', 'tpo-core' ),
		'campos' => array(
			'd_contenido'   => array(
				'radio',
				__( '¿Preferís una web más visual o más textual?', 'tpo-core' ),
				'',
				true,
				array(
					__( 'Más visual: las imágenes son protagonistas', 'tpo-core' ),
					__( 'Equilibrada', 'tpo-core' ),
					__( 'Más textual: el texto explica y las imágenes acompañan', 'tpo-core' ),
				),
			),
			'd_fondo'       => array( 'radio', __( '¿Fondo claro u oscuro?', 'tpo-core' ), '', false, array( __( 'Claro', 'tpo-core' ), __( 'Oscuro', 'tpo-core' ), __( 'Me da igual', 'tpo-core' ) ) ),
			'd_publico'     => array( 'text', __( '¿Cómo es tu público?', 'tpo-core' ), __( 'Edad aproximada y si son particulares o empresas. Cambia el tamaño de letra, el contraste y el tono.', 'tpo-core' ), false ),
			'd_competencia' => array( 'textarea', __( 'Webs de tu competencia de las que te querés diferenciar', 'tpo-core' ), __( 'Pegá los enlaces y contame qué no te gusta de ellas.', 'tpo-core' ), false ),
			'd_movimiento'  => array(
				'radio',
				__( '¿Movimiento y animaciones?', 'tpo-core' ),
				'',
				false,
				array(
					__( 'Web estática, sin efectos', 'tpo-core' ),
					__( 'Algunos efectos suaves al bajar', 'tpo-core' ),
					__( 'Bastante movimiento', 'tpo-core' ),
				),
			),
			'd_especial'    => array( 'textarea', __( '¿Hay algo específico que te gustaría que tenga el diseño?', 'tpo-core' ), '', false ),
		),
	);
}

/**
 * Texto legible de una respuesta de escala (1 a 5).
 *
 * @param int   $n        Valor elegido.
 * @param array $extremos Etiquetas [izquierda, derecha].
 * @return string
 */
function tpo_core_inicio_texto_escala( $n, $extremos ) {
	$izq = mb_strtolower( $extremos[0] );
	$der = mb_strtolower( $extremos[1] );
	switch ( $n ) {
		case 1:
			/* translators: %s: extremo de la escala. */
			return sprintf( __( 'Muy %s', 'tpo-core' ), $izq );
		case 2:
			/* translators: %s: extremo de la escala. */
			return sprintf( __( 'Más bien %s', 'tpo-core' ), $izq );
		case 4:
			/* translators: %s: extremo de la escala. */
			return sprintf( __( 'Más bien %s', 'tpo-core' ), $der );
		case 5:
			/* translators: %s: extremo de la escala. */
			return sprintf( __( 'Muy %s', 'tpo-core' ), $der );
		default:
			return __( 'Punto medio', 'tpo-core' );
	}
}

/**
 * Campos que responde el cliente sobre la propuesta (además de las secciones fijas).
 *
 * @return array
 */
function tpo_core_inicio_campos_propuesta() {
	return array(
		'propuesta_comentarios' => array( 'textarea', __( '¿Querés comentar algo de la propuesta?', 'tpo-core' ), __( 'Si algo no te cierra o te falta, contamelo acá.', 'tpo-core' ), false ),
		'charla_correcciones'   => array( 'textarea', __( '¿Hay algo que corregir o agregar?', 'tpo-core' ), '', false ),
		'material_enlace'       => array( 'url', __( 'Si algún archivo supera el tamaño máximo, pegá un enlace', 'tpo-core' ), __( 'Google Drive, Dropbox o WeTransfer, con el enlace compartido.', 'tpo-core' ), false ),
	);
}

/**
 * Todos los campos que responde el cliente (clave => definición).
 *
 * @param int $post_id ID de la ficha (para sumar la sección de diseño si corresponde).
 * @return array
 */
function tpo_core_inicio_campos( $post_id = 0 ) {
	$campos = tpo_core_inicio_campos_propuesta();
	foreach ( tpo_core_inicio_secciones( $post_id ) as $seccion ) {
		$campos += $seccion['campos'];
	}
	return $campos;
}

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
	$permitir = array(
		'span' => array(
			'class'       => true,
			'aria-hidden' => true,
		),
	);
	$describe = trim( $ayuda_id . ' ' . $id . '-error' );

	if ( 'escala' === $tipo ) {
		printf( '<fieldset class="tpo-form__campo tpo-inicio__grupo tpo-inicio__escala" aria-describedby="%s">', esc_attr( $id . '-error' ) );
		printf( '<legend>%s%s</legend>', esc_html( $etiqueta ), wp_kses( $marca, $permitir ) );
		printf( '<div class="tpo-inicio__escala-fila"><span class="tpo-inicio__extremo" aria-hidden="true">%s</span>', esc_html( $opciones[0] ) );
		for ( $v = 1; $v <= 5; $v++ ) {
			printf(
				'<label class="tpo-inicio__punto"><input type="radio" name="tpo_inicio[%1$s]" value="%2$d"%3$s><span class="screen-reader-text">%4$s</span></label>',
				esc_attr( $clave ),
				(int) $v,
				( $obligatorio && 1 === $v ) ? ' required' : '',
				esc_html( tpo_core_inicio_texto_escala( $v, $opciones ) )
			);
		}
		printf( '<span class="tpo-inicio__extremo" aria-hidden="true">%s</span></div>', esc_html( $opciones[1] ) );
		printf( '<em class="tpo-form__error" id="%s-error">%s</em></fieldset>', esc_attr( $id ), esc_html__( 'Elegí un punto de la escala.', 'tpo-core' ) );
		return;
	}

	if ( in_array( $tipo, array( 'radio', 'checkbox' ), true ) ) {
		$maximo = (int) ( $def[5] ?? 0 );
		printf( '<fieldset class="tpo-form__campo tpo-inicio__grupo" aria-describedby="%1$s"%2$s>', esc_attr( $describe ), $maximo ? ' data-max="' . (int) $maximo . '"' : '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- número entero.
		printf( '<legend>%s%s</legend>', esc_html( $etiqueta ), wp_kses( $marca, $permitir ) );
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
				( $obligatorio && 'radio' === $tipo && 0 === $i ) ? ' required' : '',
				esc_html( $opcion )
			);
		}
		printf( '<em class="tpo-form__error" id="%s-error">%s</em></fieldset>', esc_attr( $id ), esc_html__( 'Elegí una opción.', 'tpo-core' ) );
		return;
	}

	echo '<p class="tpo-form__campo">';
	printf( '<label for="%1$s">%2$s%3$s</label>', esc_attr( $id ), esc_html( $etiqueta ), wp_kses( $marca, $permitir ) );
	if ( $ayuda ) {
		printf( '<small id="%s">%s</small>', esc_attr( $ayuda_id ), esc_html( $ayuda ) );
	}

	$comun = sprintf( 'id="%1$s" name="tpo_inicio[%2$s]" aria-describedby="%3$s"%4$s', esc_attr( $id ), esc_attr( $clave ), esc_attr( $describe ), $obligatorio ? ' required' : '' );

	if ( 'textarea' === $tipo ) {
		printf( '<textarea %s rows="3" maxlength="3000"></textarea>', $comun ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributos escapados arriba.
	} else {
		printf( '<input type="%1$s" %2$s maxlength="%3$d">', esc_attr( $tipo ), $comun, 'url' === $tipo ? 500 : 200 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- atributos escapados arriba.
	}
	printf( '<em class="tpo-form__error" id="%s-error">%s</em></p>', esc_attr( $id ), esc_html__( 'Revisá este dato.', 'tpo-core' ) );
}

/**
 * Zona para subir archivos de una fila de material.
 *
 * @param string $slot    Identificador de la fila (m0, m1… u «otros»).
 * @param string $titulo  Qué se pide.
 * @param string $detalle Cantidad, formato y página.
 */
function tpo_core_inicio_zona( $slot, $titulo, $detalle ) {
	$id = 'tpo-inicio-archivos-' . $slot;
	printf( '<div class="tpo-form__campo tpo-inicio__archivos" data-slot="%s">', esc_attr( $slot ) );
	printf( '<span class="tpo-inicio__etiqueta">%s</span>', esc_html( $titulo ) );
	if ( $detalle ) {
		printf( '<small>%s</small>', esc_html( $detalle ) );
	}
	printf(
		'<input class="tpo-inicio__input" type="file" id="%1$s" multiple accept="%2$s">',
		esc_attr( $id ),
		esc_attr( implode( ',', array_map( static fn( $ext ) => '.' . $ext, array_keys( tpo_core_inicio_extensiones() ) ) ) )
	);
	printf(
		'<label class="tpo-inicio__zona" for="%1$s"><span class="tpo-inicio__boton">%2$s</span> <span class="tpo-inicio__arrastrar">%3$s</span></label>',
		esc_attr( $id ),
		esc_html__( 'Elegir archivos', 'tpo-core' ),
		esc_html__( 'o arrastralos acá', 'tpo-core' )
	);
	echo '<ul class="tpo-inicio__lista" aria-live="polite"></ul></div>';
}

/**
 * Bloque de solo lectura con una lista (páginas, funciones o respuestas de la charla).
 *
 * @param string $titulo Título (vacío para no mostrarlo).
 * @param array  $filas  Filas [etiqueta, texto].
 */
function tpo_core_inicio_lista_lectura( $titulo, $filas ) {
	if ( ! $filas ) {
		return;
	}
	echo '<div class="tpo-inicio__lectura">';
	if ( $titulo ) {
		printf( '<h3>%s</h3>', esc_html( $titulo ) );
	}
	echo '<dl>';
	foreach ( $filas as $fila ) {
		printf( '<dt>%s</dt><dd>%s</dd>', esc_html( $fila[0] ), nl2br( esc_html( $fila[1] ) ) );
	}
	echo '</dl></div>';
}

/**
 * HTML del formulario. Lo devuelve el shortcode [tpo_inicio_proyecto].
 *
 * @return string
 */
function tpo_core_inicio_html() {
	tpo_core_no_cachear_pagina();
	wp_enqueue_style( 'tpo-inicio', TPO_CORE_URL . 'assets/inicio-proyecto.css', array(), TPO_CORE_VERSION );

	$token = isset( $_GET['f'] ) ? sanitize_key( wp_unslash( $_GET['f'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- el token del enlace es la llave de acceso.
	$ficha = tpo_core_inicio_ficha_por_token( $token );

	if ( ! $ficha ) {
		return '<div class="tpo-inicio"><p class="tpo-inicio__aviso">' . esc_html__( 'Este formulario es personal y se abre con el enlace que te envié. Si no lo tenés o no funciona, escribime por WhatsApp.', 'tpo-core' ) . '</p></div>';
	}

	if ( 'respondido' === get_post_meta( $ficha->ID, 'tpo_estado', true ) ) {
		$respondido = '<div class="tpo-inicio"><div class="tpo-form__ok" role="status"><div><p class="tpo-form__ok-titulo">' . esc_html__( 'Ya recibí tu formulario', 'tpo-core' ) . '</p><p>' . esc_html__( 'Gracias. Si querés cambiar o sumar algo, escribime por WhatsApp.', 'tpo-core' ) . '</p></div></div></div>';
		return tpo_core_inicio_es_tu( $ficha->ID ) ? tpo_core_inicio_tutear( $respondido ) : $respondido;
	}

	wp_enqueue_script( 'tpo-inicio', TPO_CORE_URL . 'assets/inicio-proyecto.js', array(), TPO_CORE_VERSION, array( 'strategy' => 'defer' ) );

	$datos              = tpo_core_inicio_ficha_datos( $ficha->ID );
	$datos['propuesta'] = tpo_core_inicio_hay_propuesta( $ficha->ID );
	$lote               = tpo_core_inicio_nuevo_lote( $ficha->ID );
	$responsable        = tpo_core_ajuste( 'fundador' ) ? tpo_core_ajuste( 'fundador' ) : get_bloginfo( 'name' );
	$tipos              = tpo_core_inicio_tipos();
	$propuesta          = tpo_core_inicio_campos_propuesta();
	$n                  = 0;
	$numero             = static function () use ( &$n ) {
		++$n;
		return str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
	};

	ob_start();
	?>
<div class="tpo-inicio">
	<form class="tpo-form tpo-inicio__form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-borrador="<?php echo esc_attr( 'tpo-inicio-' . substr( $token, 0, 12 ) ); ?>" data-max-archivos="<?php echo (int) TPO_CORE_INICIO_MAX_ARCHIVOS; ?>" data-max-bytes="<?php echo (int) tpo_core_inicio_max_bytes(); ?>"<?php echo tpo_core_inicio_es_tu( $ficha->ID ) ? ' data-tu="' . esc_attr( tpo_core_inicio_mapa_tu_js() ) . '"' : ''; ?>>
		<input type="hidden" name="action" value="tpo_inicio">
		<input type="hidden" name="tpo_t" value="<?php echo esc_attr( time() ); ?>">
		<input type="hidden" name="tpo_f" value="<?php echo esc_attr( $token ); ?>">
		<input type="hidden" name="tpo_lote" value="<?php echo esc_attr( $lote['lote'] ); ?>">
		<input type="hidden" name="tpo_lote_firma" value="<?php echo esc_attr( $lote['firma'] ); ?>">
		<?php wp_nonce_field( 'tpo_inicio', 'tpo_inicio_nonce' ); ?>

		<div class="tpo-inicio__saludo">
			<p class="tpo-inicio__hola">
				<?php
				/* translators: %s: nombre del cliente. */
				echo esc_html( sprintf( __( '¡Hola, %s!', 'tpo-core' ), $datos['nombre'] ) );
				?>
			</p>
			<p><?php echo wp_kses( tpo_core_inicio_texto_saludo( $datos ), array( 'strong' => array() ) ); ?></p>
			<p class="tpo-inicio__nota"><?php esc_html_e( 'Los campos con * son obligatorios. Lo que escribís se guarda en este navegador, así que podés cerrar y seguir después con el mismo enlace (los archivos sin enviar se vuelven a elegir).', 'tpo-core' ); ?></p>
		</div>

		<?php if ( tpo_core_inicio_hay_propuesta( $ficha->ID ) ) : ?>
		<section class="tpo-inicio__seccion" aria-labelledby="tpo-inicio-propuesta">
			<h2 id="tpo-inicio-propuesta"><span class="tpo-inicio__num"><?php echo esc_html( $numero() ); ?></span> <?php esc_html_e( 'Así va a ser la estructura de tu web', 'tpo-core' ); ?></h2>
			<?php if ( tpo_core_inicio_estudio( $ficha->ID ) ) : ?>
				<p class="tpo-inicio__estudio">
					<a class="tpo-inicio__boton" href="<?php echo esc_url( tpo_core_inicio_url_estudio( $token ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ver el estudio completo (PDF)', 'tpo-core' ); ?></a>
					<small><?php esc_html_e( 'Palabras clave, competencia y cómo va a ser tu web.', 'tpo-core' ); ?></small>
				</p>
			<?php endif; ?>
			<?php if ( $datos['mensaje'] ) : ?>
				<p class="tpo-inicio__mensaje"><?php echo nl2br( esc_html( $datos['mensaje'] ) ); ?></p>
			<?php endif; ?>
			<?php
			tpo_core_inicio_lista_lectura( __( 'Páginas', 'tpo-core' ), $datos['paginas'] );
			tpo_core_inicio_lista_lectura( __( 'Funciones', 'tpo-core' ), $datos['funciones'] );
			tpo_core_inicio_campo( 'propuesta_comentarios', $propuesta['propuesta_comentarios'] );
			?>
		</section>
		<?php endif; ?>

		<?php if ( $datos['charla'] ) : ?>
			<section class="tpo-inicio__seccion" aria-labelledby="tpo-inicio-charla">
				<h2 id="tpo-inicio-charla"><span class="tpo-inicio__num"><?php echo esc_html( $numero() ); ?></span> <?php esc_html_e( 'Lo que me contaste', 'tpo-core' ); ?></h2>
				<p class="tpo-inicio__nota"><?php esc_html_e( 'Esto lo usé para preparar la propuesta. No hace falta repetirlo: solo avisame si algo cambió.', 'tpo-core' ); ?></p>
				<?php
				tpo_core_inicio_lista_lectura( '', $datos['charla'] );
				tpo_core_inicio_campo( 'charla_correcciones', $propuesta['charla_correcciones'] );
				?>
			</section>
		<?php endif; ?>

		<section class="tpo-inicio__seccion" aria-labelledby="tpo-inicio-material">
			<h2 id="tpo-inicio-material"><span class="tpo-inicio__num"><?php echo esc_html( $numero() ); ?></span> <?php esc_html_e( 'Material que necesito', 'tpo-core' ); ?></h2>
			<p class="tpo-inicio__nota">
				<?php
				$tpo_texto = $datos['material']
					/* translators: %s: tamaño máximo por archivo. */
					? __( 'Esta es la lista de lo que necesito. Cada cosa tiene su propio botón para subir los archivos. Cuando subas uno, escribí al lado qué muestra (por ejemplo: «mi equipo en el local»). Tamaño máximo por archivo: %s.', 'tpo-core' )
					/* translators: %s: tamaño máximo por archivo. */
					: __( 'Subí tu logo, fotos, textos o lo que quieras que use en la web. Cuando subas un archivo, escribí al lado qué muestra (por ejemplo: «mi equipo en el local»). Tamaño máximo por archivo: %s.', 'tpo-core' );
				echo esc_html( sprintf( $tpo_texto, size_format( tpo_core_inicio_max_bytes() ) ) );
				?>
			</p>
			<div class="tpo-inicio__aviso tpo-inicio__fotos">
				<?php
				$tpo_permitido = array(
					'strong' => array(),
					'a'      => array(
						'href'   => true,
						'target' => true,
						'rel'    => true,
					),
				);
				$tpo_enlace    = static function ( $url, $texto ) {
					return '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $texto ) . '</a>';
				};
				echo '<p>' . wp_kses( __( '<strong>Cómo enviar las fotos.</strong> Te recomiendo subirlas desde este formulario, con el botón correspondiente a cada una, para que conserven su calidad original. Si te resulta más práctico enviarlas por otro medio, podés hacerlo; tené en cuenta que WhatsApp reduce la calidad de las imágenes.', 'tpo-core' ), $tpo_permitido ) . '</p>';
				echo '<p>' . wp_kses( __( '<strong>Recomendaciones para un mejor resultado:</strong> fotos con buena iluminación (preferentemente con luz natural), nítidas, sin filtros ni textos superpuestos y en el formato indicado en cada caso (horizontal o vertical). Para la imagen principal de la portada, elegí la de mayor calidad que tengas.', 'tpo-core' ), $tpo_permitido ) . '</p>';
				echo '<p>' . wp_kses(
					sprintf(
						/* translators: 1, 2, 3: enlaces a Unsplash, Pexels y Pixabay. */
						__( '<strong>Si te falta alguna imagen,</strong> podés obtenerla de forma gratuita en %1$s, %2$s o %3$s. Descargala en el tamaño más grande disponible y subila en el apartado correspondiente.', 'tpo-core' ),
						$tpo_enlace( 'https://unsplash.com/es', 'Unsplash' ),
						$tpo_enlace( 'https://www.pexels.com/es-es/', 'Pexels' ),
						$tpo_enlace( 'https://pixabay.com/es/', 'Pixabay' )
					),
					$tpo_permitido
				) . '</p>';
				?>
			</div>
			<noscript><p class="tpo-inicio__aviso"><?php esc_html_e( 'Para subir archivos hace falta tener JavaScript activado. Si no, pegá un enlace en el último campo de esta sección.', 'tpo-core' ); ?></p></noscript>
			<?php
			foreach ( $datos['material'] as $i => $fila ) {
				tpo_core_inicio_zona( 'm' . $i, $fila['que'], tpo_core_inicio_detalle_fila( $fila ) );
			}
			if ( $datos['material'] ) {
				tpo_core_inicio_zona( 'otros', __( '¿Algo más que quieras sumar? (opcional)', 'tpo-core' ), __( 'Cualquier otro archivo que te parezca útil.', 'tpo-core' ) );
			} else {
				tpo_core_inicio_zona( 'otros', __( 'Tu material', 'tpo-core' ), '' );
			}
			tpo_core_inicio_campo( 'material_enlace', $propuesta['material_enlace'] );
			?>
		</section>

		<?php foreach ( tpo_core_inicio_secciones( $ficha->ID ) as $s => $seccion ) : ?>
			<section class="tpo-inicio__seccion" aria-labelledby="tpo-inicio-s<?php echo (int) $s; ?>">
				<h2 id="tpo-inicio-s<?php echo (int) $s; ?>"><span class="tpo-inicio__num"><?php echo esc_html( $numero() ); ?></span> <?php echo esc_html( $seccion['titulo'] ); ?></h2>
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

		<p class="tpo-form__aviso" role="alert" data-faltan="<?php esc_attr_e( 'Faltan completar algunos datos obligatorios. Están marcados en rojo.', 'tpo-core' ); ?>" hidden></p>
	</form>

	<div class="tpo-form__ok" role="status" tabindex="-1" hidden>
		<svg viewBox="0 0 52 52" aria-hidden="true" focusable="false"><circle cx="26" cy="26" r="24"/><path d="M15 27l7 7 15-15"/></svg>
		<div>
			<p class="tpo-form__ok-titulo"><?php esc_html_e( '¡Formulario recibido!', 'tpo-core' ); ?></p>
			<p><?php esc_html_e( 'Gracias. Reviso todo y te escribo con los próximos pasos.', 'tpo-core' ); ?></p>
		</div>
	</div>
</div>
	<?php
	$html = (string) ob_get_clean();
	return tpo_core_inicio_es_tu( $ficha->ID ) ? tpo_core_inicio_tutear( $html ) : $html;
}
add_shortcode( 'tpo_inicio_proyecto', 'tpo_core_inicio_html' );

/**
 * ¿La ficha tiene propuesta para mostrar (mensaje, páginas, funciones o PDF del estudio)?
 *
 * @param int $post_id ID de la ficha.
 * @return bool
 */
function tpo_core_inicio_hay_propuesta( $post_id ) {
	$datos = tpo_core_inicio_ficha_datos( $post_id );
	return (bool) ( $datos['mensaje'] || $datos['paginas'] || $datos['funciones'] || tpo_core_inicio_estudio( $post_id ) );
}

/**
 * Texto del saludo, armado según haya negocio cargado y propuesta.
 *
 * @param array $datos Datos de la ficha.
 * @return string HTML con <strong>, ya escapado.
 */
function tpo_core_inicio_texto_saludo( $datos ) {
	$tipo    = '<strong>' . esc_html( mb_strtolower( tpo_core_inicio_tipos()[ $datos['tipo'] ] ?? '' ) ) . '</strong>';
	$negocio = trim( $datos['negocio'] ) !== trim( $datos['nombre'] ) && '' !== trim( $datos['negocio'] )
		/* translators: %s: nombre del negocio. */
		? ' ' . sprintf( esc_html__( 'para %s', 'tpo-core' ), '<strong>' . esc_html( $datos['negocio'] ) . '</strong>' )
		: '';
	return empty( $datos['propuesta'] )
		/* translators: 1: tipo de web, 2: «para negocio» (puede estar vacío). */
		? sprintf( esc_html__( 'Para empezar tu %1$s%2$s necesito algunos datos y tu material. Se completa una sola vez.', 'tpo-core' ), $tipo, $negocio )
		/* translators: 1: tipo de web, 2: «para negocio» (puede estar vacío). */
		: sprintf( esc_html__( 'Acá tenés la propuesta de tu %1$s%2$s. Revisala y completá lo que necesito para empezar. Se completa una sola vez.', 'tpo-core' ), $tipo, $negocio );
}

/**
 * Texto con la página, la cantidad y el formato de una fila de material.
 *
 * @param array $fila Fila de material.
 * @return string
 */
function tpo_core_inicio_detalle_fila( $fila ) {
	$partes = array();
	if ( $fila['pagina'] ) {
		/* translators: %s: página de la web. */
		$partes[] = sprintf( __( 'Página: %s', 'tpo-core' ), $fila['pagina'] );
	}
	if ( $fila['cantidad'] ) {
		/* translators: %s: cantidad. */
		$partes[] = sprintf( __( 'Cantidad: %s', 'tpo-core' ), $fila['cantidad'] );
	}
	if ( $fila['formato'] ) {
		/* translators: %s: formato (horizontal, vertical…). */
		$partes[] = sprintf( __( 'Formato: %s', 'tpo-core' ), $fila['formato'] );
	}
	return implode( ' · ', $partes );
}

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
			$valor  = is_array( $valor ) ? array_map( 'sanitize_text_field', $valor ) : array();
			$valor  = array_values( array_intersect( $opciones, $valor ) );
			$maximo = (int) ( $def[5] ?? 0 );
			return ( $maximo && count( $valor ) > $maximo ) ? null : $valor;
		case 'escala':
			$valor = (string) $valor;
			if ( '' === $valor ) {
				return '';
			}
			return in_array( $valor, array( '1', '2', '3', '4', '5' ), true ) ? tpo_core_inicio_texto_escala( (int) $valor, $opciones ) : null;
		case 'radio':
			$valor = sanitize_text_field( (string) $valor );
			return ( '' === $valor || in_array( $valor, $opciones, true ) ) ? $valor : null;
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
 * Procesa el envío: valida, guarda las respuestas en la ficha del cliente y avisa por correo.
 */
function tpo_core_procesar_inicio() {
	$responder = static function ( $estado, $errores = array() ) {
		wp_send_json(
			array(
				'estado'  => $estado,
				'errores' => $errores,
			),
			'ok' === $estado ? 200 : 400
		);
	};

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- el nonce se verifica en la primera validación.
	if ( ! isset( $_POST['tpo_inicio_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_inicio_nonce'] ) ), 'tpo_inicio' ) ) {
		$responder( 'error' );
	}
	$ficha = tpo_core_inicio_ficha_por_token( isset( $_POST['tpo_f'] ) ? sanitize_key( wp_unslash( $_POST['tpo_f'] ) ) : '' );
	if ( ! $ficha || 'respondido' === get_post_meta( $ficha->ID, 'tpo_estado', true ) ) {
		$responder( 'error' );
	}
	$lote = tpo_core_inicio_lote_valido(
		isset( $_POST['tpo_lote'] ) ? sanitize_text_field( wp_unslash( $_POST['tpo_lote'] ) ) : '',
		isset( $_POST['tpo_lote_firma'] ) ? sanitize_text_field( wp_unslash( $_POST['tpo_lote_firma'] ) ) : '',
		$ficha->ID
	);

	// Robots: campo trampa completo o envío en menos de 20 segundos.
	$trampa = isset( $_POST['sitio_web'] ) ? sanitize_text_field( wp_unslash( $_POST['sitio_web'] ) ) : '';
	$tiempo = isset( $_POST['tpo_t'] ) ? absint( $_POST['tpo_t'] ) : 0;
	if ( '' !== $trampa || ( time() - $tiempo ) < 20 ) {
		$responder( 'ok' );
	}

	$entrada     = isset( $_POST['tpo_inicio'] ) && is_array( $_POST['tpo_inicio'] ) ? wp_unslash( $_POST['tpo_inicio'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- se limpia campo por campo abajo.
	$descripcion = isset( $_POST['tpo_desc'] ) && is_array( $_POST['tpo_desc'] ) ? array_map( 'sanitize_text_field', wp_unslash( $_POST['tpo_desc'] ) ) : array();
	// phpcs:enable

	$respuestas = array();
	$errores    = array();
	$tu         = tpo_core_inicio_es_tu( $ficha->ID );
	foreach ( tpo_core_inicio_campos( $ficha->ID ) as $campo => $def ) {
		// Con tratamiento de tú, las opciones se muestran tuteadas: se comparan igual.
		if ( $tu && ! empty( $def[4] ) && 'escala' !== $def[0] ) {
			$def[4] = array_map( 'tpo_core_inicio_tutear', $def[4] );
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

	$archivos = $lote ? tpo_core_inicio_cerrar_lote( $lote, $descripcion ) : array();

	update_post_meta( $ficha->ID, 'tpo_respuestas', $respuestas );
	update_post_meta( $ficha->ID, 'tpo_archivos', $archivos );
	update_post_meta( $ficha->ID, 'tpo_lote', $lote );
	update_post_meta( $ficha->ID, 'tpo_consentido', current_time( 'mysql' ) );
	update_post_meta( $ficha->ID, 'tpo_estado', 'respondido' );
	update_post_meta( $ficha->ID, 'tpo_sin_leer', 1 );

	$datos   = tpo_core_inicio_ficha_datos( $ficha->ID );
	$destino = apply_filters( 'tpo_core_correo_consultas', tpo_core_ajuste( 'correo' ) );
	/* translators: %s: nombre del negocio. */
	$asunto = sprintf( __( 'Formulario completado: %s', 'tpo-core' ), $datos['negocio'] );
	// Adjunta los archivos solo si en total pesan poco (los correos grandes rebotan).
	$adjuntos = array();
	if ( $archivos && array_sum( wp_list_pluck( $archivos, 'bytes' ) ) <= 15 * MB_IN_BYTES ) {
		foreach ( $archivos as $archivo ) {
			$adjuntos[ $archivo['nombre'] ] = tpo_core_inicio_dir_base() . '/' . $archivo['archivo'];
		}
	}
	$cabeceras = array();
	if ( is_email( $datos['email'] ) ) {
		$nombre      = trim( str_replace( array( ',', ';', '<', '>', '"', '\\' ), '', $datos['nombre'] ) );
		$cabeceras[] = 'Reply-To: "' . $nombre . '" <' . $datos['email'] . '>';
	}
	$enviado = wp_mail( $destino, $asunto, tpo_core_inicio_texto( $ficha->ID ), $cabeceras, $adjuntos );
	update_post_meta( $ficha->ID, 'tpo_correo_ok', $enviado ? 1 : 0 );

	$responder( 'ok' );
}
add_action( 'admin_post_nopriv_tpo_inicio', 'tpo_core_procesar_inicio' );
add_action( 'admin_post_tpo_inicio', 'tpo_core_procesar_inicio' );

/**
 * Respuestas en texto plano (para el correo).
 *
 * @param int $post_id Ficha del cliente.
 * @return string
 */
function tpo_core_inicio_texto( $post_id ) {
	$datos      = tpo_core_inicio_ficha_datos( $post_id );
	$respuestas = (array) get_post_meta( $post_id, 'tpo_respuestas', true );
	$valor      = static function ( $campo ) use ( $respuestas ) {
		$v = $respuestas[ $campo ] ?? '';
		$v = is_array( $v ) ? implode( ', ', $v ) : (string) $v;
		return '' === $v ? '—' : $v;
	};
	$propuesta  = tpo_core_inicio_campos_propuesta();

	/* translators: 1: negocio, 2: nombre. */
	$texto  = sprintf( __( 'Cliente: %1$s (%2$s)', 'tpo-core' ), $datos['negocio'], $datos['nombre'] ) . "\n\n";
	$texto .= '== ' . mb_strtoupper( __( 'Propuesta', 'tpo-core' ) ) . " ==\n";
	$texto .= $propuesta['propuesta_comentarios'][1] . ":\n" . $valor( 'propuesta_comentarios' ) . "\n\n";
	$texto .= $propuesta['charla_correcciones'][1] . ":\n" . $valor( 'charla_correcciones' ) . "\n\n";

	$texto .= '== ' . mb_strtoupper( __( 'Material', 'tpo-core' ) ) . " ==\n";
	foreach ( tpo_core_inicio_archivos_por_slot( $post_id ) as $grupo ) {
		$texto .= $grupo['titulo'] . ":\n";
		foreach ( $grupo['archivos'] as $archivo ) {
			$texto .= '- ' . $archivo['nombre'] . ' (' . size_format( $archivo['bytes'] ) . ')' . ( $archivo['descripcion'] ? ' — ' . $archivo['descripcion'] : '' ) . "\n";
		}
		$texto .= $grupo['archivos'] ? "\n" : "—\n\n";
	}
	$texto .= $propuesta['material_enlace'][1] . ":\n" . $valor( 'material_enlace' ) . "\n\n";

	foreach ( tpo_core_inicio_secciones( $post_id ) as $seccion ) {
		$texto .= '== ' . mb_strtoupper( $seccion['titulo'] ) . " ==\n";
		foreach ( $seccion['campos'] as $campo => $def ) {
			$texto .= $def[1] . ":\n" . $valor( $campo ) . "\n\n";
		}
	}

	$pie = __( 'Aceptó la política de privacidad.', 'tpo-core' ) . "\n";
	/* translators: %s: enlace a la ficha en el escritorio. */
	$pie .= sprintf( __( 'Ficha completa con los archivos: %s', 'tpo-core' ), admin_url( 'post.php?post=' . $post_id . '&action=edit' ) );
	return trim( $texto ) . "\n\n—\n" . $pie;
}
