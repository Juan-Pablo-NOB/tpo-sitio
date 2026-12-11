<?php
/**
 * Funciones del tema TPO.
 *
 * El tema solo se ocupa de la presentación. La funcionalidad va en el plugin tpo-core.
 *
 * @package TPO
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Índice de contenidos y tiempo de lectura de las entradas.
require_once get_theme_file_path( 'inc/entradas.php' );
require_once get_theme_file_path( 'inc/faq.php' );
require_once get_theme_file_path( 'inc/schema-paginas.php' );

/**
 * Versión de un archivo del tema según su fecha de modificación.
 * Así el navegador descarga la versión nueva cada vez que cambia el archivo.
 *
 * @param string $ruta Ruta relativa al tema.
 * @return string
 */
function tpo_version_archivo( $ruta ) {
	$archivo = get_theme_file_path( $ruta );
	return file_exists( $archivo ) ? (string) filemtime( $archivo ) : wp_get_theme()->get( 'Version' );
}

/**
 * Carga los estilos globales en el sitio.
 */
function tpo_cargar_estilos() {
	wp_enqueue_style(
		'tpo-tema',
		get_theme_file_uri( 'assets/css/tema.css' ),
		array( 'global-styles' ),
		tpo_version_archivo( 'assets/css/tema.css' )
	);

	wp_enqueue_style(
		'tpo-secciones',
		get_theme_file_uri( 'assets/css/secciones.css' ),
		array( 'tpo-tema' ),
		tpo_version_archivo( 'assets/css/secciones.css' )
	);

	wp_enqueue_style(
		'tpo-modo-oscuro',
		get_theme_file_uri( 'assets/css/modo-oscuro.css' ),
		array( 'tpo-secciones' ),
		tpo_version_archivo( 'assets/css/modo-oscuro.css' )
	);

	// Con la ruta declarada, WordPress puede imprimir estas hojas en línea (ver tpo_limite_css_en_linea).
	foreach ( array(
		'tpo-tema'        => 'assets/css/tema.css',
		'tpo-secciones'   => 'assets/css/secciones.css',
		'tpo-modo-oscuro' => 'assets/css/modo-oscuro.css',
	) as $tpo_handle => $tpo_ruta ) {
		wp_style_add_data( $tpo_handle, 'path', get_theme_file_path( $tpo_ruta ) );
	}
}
add_action( 'wp_enqueue_scripts', 'tpo_cargar_estilos' );

/**
 * Sube el límite de CSS que WordPress imprime en línea: el CSS del sitio es chico (unos 110 KB sin comprimir entre núcleo y tema; ~20 KB comprimido)
 * y así la página se pinta sin esperar archivos aparte.
 *
 * @return int Bytes.
 */
function tpo_limite_css_en_linea() {
	return 150000;
}
add_filter( 'styles_inline_size_limit', 'tpo_limite_css_en_linea' );

/**
 * Precarga las dos fuentes que se ven al cargar (texto y títulos), para que el hero no espere.
 */
function tpo_precargar_fuentes() {
	foreach ( array( 'fira-code-latin-wght-normal.woff2', 'roboto-latin-wght-normal.woff2' ) as $tpo_fuente ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $tpo_fuente ) )
		);
	}
}
add_action( 'wp_head', 'tpo_precargar_fuentes', 2 );

/**
 * Usa los mismos estilos dentro del editor de bloques.
 */
function tpo_estilos_editor() {
	add_editor_style( array( 'assets/css/tema.css', 'assets/css/secciones.css', 'assets/css/modo-oscuro.css' ) );
}
add_action( 'after_setup_theme', 'tpo_estilos_editor' );

/**
 * Aplica el modo de color antes de pintar la página, para que no parpadee.
 * Por defecto el sitio se ve en oscuro; si el visitante eligió claro, se respeta.
 */
function tpo_modo_inicial() {
	$script = "(function(){var m='dark';try{if(localStorage.getItem('tpo-modo')==='light'){m='light';}}catch(e){}var r=document.documentElement;r.dataset.theme=m;r.classList.add('tpo-js');})();";
	// data-no-defer / data-no-optimize: LiteSpeed no lo difiere ni lo mueve. Si se difiere, la página
	// se pinta primero en claro y después salta a oscuro (parpadeo).
	wp_print_inline_script_tag(
		$script,
		array(
			'data-no-defer'    => '1',
			'data-no-optimize' => '1',
			'data-cfasync'     => 'false',
		)
	);
}
add_action( 'wp_head', 'tpo_modo_inicial', 1 );

/**
 * Script del tema (modo de color y header), diferido en el pie.
 */
function tpo_cargar_scripts() {
	wp_enqueue_script(
		'tpo-tema',
		get_theme_file_uri( 'assets/js/tema.js' ),
		array(),
		tpo_version_archivo( 'assets/js/tema.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'tpo_cargar_scripts' );

/**
 * Registra los bloques propios del tema (solo presentación) y su script de editor.
 */
function tpo_registrar_bloques() {
	wp_register_script(
		'tpo-bloques-editor',
		get_theme_file_uri( 'blocks/editor.js' ),
		array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components' ),
		tpo_version_archivo( 'blocks/editor.js' ),
		true
	);

	register_block_type( get_theme_file_path( 'blocks/modo-color' ) );
	register_block_type( get_theme_file_path( 'blocks/globo' ) );
	register_block_type( get_theme_file_path( 'blocks/ilustracion' ) );
	register_block_type( get_theme_file_path( 'blocks/documentos-legales' ) );
	register_block_type( get_theme_file_path( 'blocks/indice' ) );
	register_block_type( get_theme_file_path( 'blocks/tiempo-lectura' ) );
}
add_action( 'init', 'tpo_registrar_bloques' );

/**
 * Categoría propia para encontrar las secciones del tema en el insertor de patrones.
 */
function tpo_categoria_patrones() {
	register_block_pattern_category(
		'tpo-secciones',
		array( 'label' => __( 'Tu Profesión Online', 'tpo' ) )
	);
}
add_action( 'init', 'tpo_categoria_patrones' );

/**
 * Imprime la sección de cierre (negra) con los textos de cada página.
 * La usan los patrones tpo/cierre y los cierres propios de cada página.
 *
 * @param array $args {
 *     @type string $etiqueta Texto chico de arriba.
 *     @type string $titulo   Título.
 *     @type string $texto    Párrafo.
 *     @type string $boton    Texto del botón (abre WhatsApp, salvo que se indique $url).
 *     @type string $url      Dirección completa opcional para el primer botón (se abre en pestaña nueva).
 *     @type string $nota     Texto chico opcional debajo del botón (admite enlaces).
 * }
 */
function tpo_patron_cierre( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'etiqueta' => __( 'Contacto', 'tpo' ),
			'titulo'   => __( '¿Hablamos sobre tu proyecto web?', 'tpo' ),
			'texto'    => __( 'Si necesitás una web que se entienda de un vistazo, bien construida y pensada para cumplir un objetivo, escribime y lo vemos juntos.', 'tpo' ),
			'boton'    => __( 'Hablemos sobre tu proyecto', 'tpo' ),
			'url'      => '',
			'nota'     => '',
			'texto_2'  => '',
			'boton_2'  => '',
			'url_2'    => '',
		)
	);
	?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-cierre","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-cierre">
	<!-- wp:group {"className":"tpo-cierre__texto tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cierre__texto tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><?php echo esc_html( $args['etiqueta'] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php echo esc_html( $args['titulo'] ); ?></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph -->
		<p><?php echo wp_kses_post( $args['texto'] ); ?></p>
		<!-- /wp:paragraph -->
		<?php if ( $args['texto_2'] ) : ?>

		<!-- wp:paragraph {"className":"tpo-cierre__texto-2"} -->
		<p class="tpo-cierre__texto-2"><?php echo wp_kses_post( $args['texto_2'] ); ?></p>
		<!-- /wp:paragraph -->
		<?php endif; ?>

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $args['url'] ? $args['url'] : 'https://wa.me/34605518874' ); ?>" target="_blank" rel="noreferrer noopener"><?php echo esc_html( $args['boton'] ); ?></a></div>
			<!-- /wp:button -->
			<?php if ( $args['boton_2'] && $args['url_2'] ) : ?>

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( $args['url_2'] ) ); ?>"><?php echo esc_html( $args['boton_2'] ); ?></a></div>
			<!-- /wp:button -->
			<?php endif; ?>
		</div>
		<!-- /wp:buttons -->
		<?php if ( $args['nota'] ) : ?>

		<!-- wp:paragraph {"className":"tpo-cierre__nota"} -->
		<p class="tpo-cierre__nota"><?php echo wp_kses_post( $args['nota'] ); ?></p>
		<!-- /wp:paragraph -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
	<?php
}

/**
 * Imprime una sección de preguntas frecuentes desplegables (mismo formato que la de Inicio).
 * La usan las preguntas frecuentes de las páginas de servicio.
 *
 * @param array $args {
 *     @type string $numero    Número de la etiqueta (ej. 08).
 *     @type string $titulo    Título H2.
 *     @type array  $preguntas Lista de pares [ pregunta, respuesta ].
 *     @type bool   $alt       Fondo alternativo (gris) o no.
 * }
 */
function tpo_patron_faq( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'numero'    => '',
			'titulo'    => __( 'Preguntas frecuentes', 'tpo' ),
			'preguntas' => array(),
			'alt'       => false,
		)
	);
	$clase = 'tpo-seccion' . ( $args['alt'] ? ' tpo-seccion--alt' : '' );
	?>
<!-- wp:group {"tagName":"section","align":"full","className":"<?php echo esc_attr( $clase ); ?>","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull <?php echo esc_attr( $clase ); ?>">
	<!-- wp:group {"className":"tpo-faq","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-faq">
		<!-- wp:group {"className":"tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong><?php echo esc_html( $args['numero'] ); ?></strong> — <?php esc_html_e( 'Preguntas', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php echo esc_html( $args['titulo'] ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-faq__lista tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-faq__lista tpo-revelar">
			<?php foreach ( $args['preguntas'] as $tpo_p ) : ?>
			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php echo esc_html( $tpo_p[0] ); ?></summary>
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $tpo_p[1] ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
	<?php
}
