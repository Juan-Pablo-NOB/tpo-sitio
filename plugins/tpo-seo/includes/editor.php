<?php
/**
 * Caja «SEO» en el editor de entradas y páginas: título, descripción, palabra clave,
 * imagen para redes, canónica y noindex, con contadores y vista previa de Google.
 *
 * @package TPO_SEO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tipos de contenido públicos que llevan la caja SEO.
 *
 * @return string[]
 */
function tpo_seo_tipos() {
	return array_values( array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment' ) ) );
}

/**
 * Agrega la caja SEO.
 */
function tpo_seo_agregar_caja() {
	// Con Rank Math activo no se muestra: dos cajas a la vez podrían pisarse al guardar.
	if ( tpo_seo_rank_math_activo() ) {
		return;
	}
	foreach ( tpo_seo_tipos() as $tipo ) {
		add_meta_box( 'tpo-seo', __( 'SEO', 'tpo-seo' ), 'tpo_seo_pintar_caja', $tipo, 'normal', 'high' );
	}
}
add_action( 'add_meta_boxes', 'tpo_seo_agregar_caja' );

/**
 * Pinta la caja SEO.
 *
 * @param WP_Post $post Entrada que se edita.
 */
function tpo_seo_pintar_caja( $post ) {
	wp_nonce_field( 'tpo_seo_guardar', 'tpo_seo_nonce' );

	$titulo      = (string) tpo_seo_dato( $post->ID, 'titulo' );
	$descripcion = (string) tpo_seo_dato( $post->ID, 'descripcion' );
	$palabra     = (string) tpo_seo_dato( $post->ID, 'palabra' );
	$canonica    = (string) tpo_seo_dato( $post->ID, 'canonica' );
	$imagen      = tpo_seo_dato( $post->ID, 'imagen' );
	$imagen      = is_numeric( $imagen ) ? absint( $imagen ) : 0;
	$noindex     = (bool) tpo_seo_dato( $post->ID, 'noindex' );
	$red_titulo  = (string) tpo_seo_dato( $post->ID, 'red_titulo' );
	$red_desc    = (string) tpo_seo_dato( $post->ID, 'red_desc' );
	$esquema     = (string) tpo_seo_dato( $post->ID, 'esquema' );
	$permalink   = (string) get_permalink( $post );
	?>
	<div class="tpo-seo-caja" data-sitio="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" data-sep="<?php echo esc_attr( (string) tpo_seo_ajuste( 'separador' ) ); ?>" data-tipo="<?php echo esc_attr( $post->post_type ); ?>" data-portada="<?php echo (int) get_option( 'page_on_front' ) === $post->ID ? '1' : '0'; ?>" data-plantilla="<?php echo esc_attr( (string) ( 'post' === $post->post_type ? tpo_seo_ajuste( 'titulo_entrada' ) : tpo_seo_ajuste( 'titulo_pagina' ) ) ); ?>">
		<div class="tpo-seo-vista" aria-hidden="true">
			<span class="tpo-seo-vista__url"><?php echo esc_html( $permalink ); ?></span>
			<span class="tpo-seo-vista__titulo"></span>
			<span class="tpo-seo-vista__desc"></span>
		</div>

		<p><strong><?php esc_html_e( 'Análisis', 'tpo-seo' ); ?></strong></p>
		<ul class="tpo-seo-controles" aria-live="polite"></ul>

		<p>
			<label for="tpo-seo-titulo"><strong><?php esc_html_e( 'Título SEO', 'tpo-seo' ); ?></strong></label>
			<input type="text" id="tpo-seo-titulo" name="tpo_seo[titulo]" value="<?php echo esc_attr( $titulo ); ?>" class="widefat" data-limite="60" placeholder="<?php echo esc_attr( get_the_title( $post ) ); ?>">
			<span class="tpo-seo-contador" data-para="tpo-seo-titulo"></span>
		</p>
		<p>
			<label for="tpo-seo-descripcion"><strong><?php esc_html_e( 'Descripción', 'tpo-seo' ); ?></strong></label>
			<textarea id="tpo-seo-descripcion" name="tpo_seo[descripcion]" rows="3" class="widefat" data-limite="155"><?php echo esc_textarea( $descripcion ); ?></textarea>
			<span class="tpo-seo-contador" data-para="tpo-seo-descripcion"></span>
		</p>
		<p>
			<label for="tpo-seo-palabra"><strong><?php esc_html_e( 'Palabra clave principal', 'tpo-seo' ); ?></strong></label>
			<input type="text" id="tpo-seo-palabra" name="tpo_seo[palabra]" value="<?php echo esc_attr( $palabra ); ?>" class="widefat">
		</p>

		<details class="tpo-seo-avanzado">
			<summary><?php esc_html_e( 'Redes y opciones avanzadas', 'tpo-seo' ); ?></summary>
			<p>
				<label for="tpo-seo-red-titulo"><strong><?php esc_html_e( 'Título para redes', 'tpo-seo' ); ?></strong></label>
				<input type="text" id="tpo-seo-red-titulo" name="tpo_seo[red_titulo]" value="<?php echo esc_attr( $red_titulo ); ?>" class="widefat">
				<span class="description"><?php esc_html_e( 'Opcional. Vacío usa el título SEO.', 'tpo-seo' ); ?></span>
			</p>
			<p>
				<label for="tpo-seo-red-desc"><strong><?php esc_html_e( 'Descripción para redes', 'tpo-seo' ); ?></strong></label>
				<textarea id="tpo-seo-red-desc" name="tpo_seo[red_desc]" rows="2" class="widefat"><?php echo esc_textarea( $red_desc ); ?></textarea>
				<span class="description"><?php esc_html_e( 'Opcional. Vacía usa la descripción.', 'tpo-seo' ); ?></span>
			</p>
			<div class="tpo-seo-imagen">
				<p><strong><?php esc_html_e( 'Imagen para redes', 'tpo-seo' ); ?></strong><br>
				<span class="description"><?php esc_html_e( 'Si no elegís una, se usa la imagen destacada o la imagen por defecto.', 'tpo-seo' ); ?></span></p>
				<input type="hidden" name="tpo_seo[imagen]" value="<?php echo (int) $imagen; ?>" class="tpo-seo-imagen__id">
				<span class="tpo-seo-imagen__vista"><?php echo $imagen ? wp_get_attachment_image( $imagen, 'medium' ) : ''; ?></span><br>
				<button type="button" class="button tpo-seo-imagen__elegir"><?php esc_html_e( 'Elegir imagen', 'tpo-seo' ); ?></button>
				<button type="button" class="button-link tpo-seo-imagen__quitar"><?php esc_html_e( 'Quitar', 'tpo-seo' ); ?></button>
			</div>
			<p>
				<label for="tpo-seo-canonica"><strong><?php esc_html_e( 'URL canónica', 'tpo-seo' ); ?></strong></label>
				<input type="url" id="tpo-seo-canonica" name="tpo_seo[canonica]" value="<?php echo esc_attr( $canonica ); ?>" class="widefat" placeholder="<?php echo esc_attr( $permalink ); ?>">
				<span class="description"><?php esc_html_e( 'Dejala vacía salvo que esta página copie el contenido de otra.', 'tpo-seo' ); ?></span>
			</p>
			<p>
				<label for="tpo-seo-esquema"><strong><?php esc_html_e( 'Tipo de página (datos estructurados)', 'tpo-seo' ); ?></strong></label><br>
				<select id="tpo-seo-esquema" name="tpo_seo[esquema]">
					<?php foreach ( tpo_seo_tipos_pagina() as $valor => $etiqueta ) : ?>
						<option value="<?php echo esc_attr( $valor ); ?>" <?php selected( $esquema, $valor ); ?>><?php echo esc_html( $etiqueta ); ?></option>
					<?php endforeach; ?>
				</select>
			</p>
			<p>
				<label><input type="checkbox" name="tpo_seo[noindex]" value="1" <?php checked( $noindex ); ?>> <?php esc_html_e( 'No mostrar esta página en Google (noindex)', 'tpo-seo' ); ?></label>
			</p>
		</details>
	</div>
	<?php
}

/**
 * Guarda los campos de la caja SEO.
 *
 * Se guardan siempre (también vacíos): así el valor propio reemplaza al de Rank Math.
 *
 * @param int $post_id ID de la entrada.
 */
function tpo_seo_guardar_caja( $post_id ) {
	if ( ! isset( $_POST['tpo_seo_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['tpo_seo_nonce'] ) ), 'tpo_seo_guardar' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$datos = isset( $_POST['tpo_seo'] ) && is_array( $_POST['tpo_seo'] ) ? wp_unslash( $_POST['tpo_seo'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- se sanitiza campo por campo abajo.

	$limpio = array(
		'titulo'      => sanitize_text_field( $datos['titulo'] ?? '' ),
		'descripcion' => sanitize_textarea_field( $datos['descripcion'] ?? '' ),
		'palabra'     => sanitize_text_field( $datos['palabra'] ?? '' ),
		'canonica'    => esc_url_raw( $datos['canonica'] ?? '' ),
		'imagen'      => absint( $datos['imagen'] ?? 0 ),
		'noindex'     => empty( $datos['noindex'] ) ? 0 : 1,
		'red_titulo'  => sanitize_text_field( $datos['red_titulo'] ?? '' ),
		'red_desc'    => sanitize_textarea_field( $datos['red_desc'] ?? '' ),
		'esquema'     => array_key_exists( (string) ( $datos['esquema'] ?? '' ), tpo_seo_tipos_pagina() ) ? (string) $datos['esquema'] : '',
	);

	$campos = tpo_seo_campos();
	foreach ( $limpio as $corta => $valor ) {
		update_post_meta( $post_id, $campos[ $corta ][0], $valor );
	}
}
add_action( 'save_post', 'tpo_seo_guardar_caja' );

/**
 * Estilos y scripts de la caja SEO (solo en el editor).
 *
 * @param string $pantalla Pantalla actual.
 */
function tpo_seo_scripts_editor( $pantalla ) {
	if ( ! in_array( $pantalla, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'tpo-seo-editor', TPO_SEO_URL . 'assets/editor.css', array(), TPO_SEO_VERSION );
	wp_enqueue_script( 'tpo-seo-medios', TPO_SEO_URL . 'assets/medios.js', array(), TPO_SEO_VERSION, array( 'strategy' => 'defer' ) );
	wp_enqueue_script( 'tpo-seo-editor', TPO_SEO_URL . 'assets/editor.js', array(), TPO_SEO_VERSION, array( 'strategy' => 'defer' ) );
	wp_enqueue_script( 'tpo-seo-analisis', TPO_SEO_URL . 'assets/analisis.js', array( 'wp-data', 'wp-editor' ), TPO_SEO_VERSION, array( 'in_footer' => true ) );
}
add_action( 'admin_enqueue_scripts', 'tpo_seo_scripts_editor' );
