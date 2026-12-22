<?php
/**
 * Title: Caso de estudio · Qué hice
 * Slug: tpo/caso-trabajo
 * Categories: tpo-secciones
 * Description: Siete bloques: tema, plugin, formulario, seguridad, SEO, accesibilidad y plugin de estadísticas.
 *
 * @package TPO
 */

$tpo_bloques = array(
	array(
		__( 'El tema: un sistema de diseño en un solo lugar', 'tpo' ),
		array(
			__( 'Es un tema de bloques de WordPress (Full Site Editing). El archivo theme.json es la fuente única de colores, tipografías, tamaños fluidos y espaciados: si cambio un valor, cambia en todo el sitio. Cada sección es un patrón, más de 50 en total, con los textos preparados para traducirse. Las fuentes (Roboto y Fira Code en WOFF2) se sirven desde el propio servidor, con precarga y sin Google Fonts. Tiene modo oscuro con selector y sin parpadeo al cargar.', 'tpo' ),
			__( 'Para el blog sumé un bloque propio de índice, y el tiempo de lectura y las anclas de los títulos se generan por código. El CSS crítico va dentro de la página y el JavaScript se carga diferido, sin jQuery.', 'tpo' ),
		),
	),
	array(
		__( 'El plugin: la funcionalidad, aparte', 'tpo' ),
		array(
			__( 'Los proyectos del portfolio son un tipo de contenido propio, con sector, dirección, ubicación, tipo y logo. Se muestran con un bloque dinámico de Gutenberg, hecho en React y PHP, que filtra por sector y muestra una vista previa al pasar el mouse. Desde el escritorio se editan el correo, el WhatsApp, los límites del formulario y los datos del negocio sin tocar código. El plugin también convierte las imágenes a WebP de forma automática, quita del código los emojis y la versión de WordPress, agrega el botón de WhatsApp y, si se desinstala, no deja restos.', 'tpo' ),
		),
	),
	array(
		__( 'El formulario de contacto', 'tpo' ),
		array(
			__( 'No usa ningún plugin de formularios. Cada consulta se guarda como un registro privado en el escritorio y avisa por correo mediante FluentSMTP con el SMTP de Hostinger, que deja registro de cada envío. Está protegido con nonce, un campo trampa contra bots, un tiempo mínimo de llenado, un límite de envíos por persona y la validación y limpieza de cada campo. Por privacidad, no guarda la IP: solo un código temporal para controlar ese límite.', 'tpo' ),
		),
	),
	array(
		__( 'Seguridad y estándares', 'tpo' ),
		array(
			__( 'Todo el código sigue los WordPress Coding Standards y se revisa con PHPCS antes de cada versión: las entradas se limpian, las salidas se escapan y cada acción verifica nonce y permisos. El servidor envía cabeceras de seguridad configuradas en .htaccess.', 'tpo' ),
		),
	),
	array(
		__( 'SEO y migración', 'tpo' ),
		array(
			__( 'Páginas y artículos pasaron a direcciones con palabra clave, con redirecciones 301 y los enlaces internos actualizados en toda la base de datos. El SEO también es código propio: un plugin que hice, tpo-seo, genera los títulos, las descripciones, el mapa del sitio y los datos estructurados para Google (organización, fundador, servicios y preguntas frecuentes), y reemplazó a Rank Math. Y corregí lo que marcaron las auditorías de Semrush: enlaces internos, títulos principales, datos estructurados y títulos de página.', 'tpo' ),
		),
	),
	array(
		__( 'Accesibilidad', 'tpo' ),
		array(
			__( 'El sitio apunta al nivel WCAG 2.2 AA: foco visible al navegar con teclado, zonas de toque de 24 píxeles, contraste suficiente y textos alternativos en las imágenes.', 'tpo' ),
		),
	),
	array(
		__( 'Un plugin propio de estadísticas', 'tpo' ),
		array(
			__( 'Además del sitio, desarrollé TPO Estadísticas: un plugin de WordPress que muestra en el escritorio lo que la web le trae al negocio. Cuenta clics en WhatsApp y llamadas, formularios enviados y abandonados, de dónde llegan las visitas (Google, redes, asistentes de IA) y hasta dónde leen. Funciona sin cookies ni datos personales.', 'tpo' ),
			__( 'Tiene panel con gráficos, exportación a Excel y PDF e informe mensual por email. Por dentro usa un punto de entrada REST propio con validación y límite por minuto, una tabla propia en la base de datos y tareas programadas, y el código está revisado con los estándares de WordPress (WPCS).', 'tpo' ),
		),
		array( 'https://github.com/Juan-Pablo-NOB/tpo-sitio/tree/main/plugins/tpo-estadisticas', __( 'Ver el código del plugin en GitHub', 'tpo' ) ),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-cabecera tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-revelar">
		<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
		<p class="tpo-etiqueta"><strong>03</strong> — <?php esc_html_e( 'Desarrollo', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading"><?php esc_html_e( 'Qué hice', 'tpo' ); ?></h2>
		<!-- /wp:heading -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-caso-bloques","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-caso-bloques">
		<?php foreach ( $tpo_bloques as $tpo_i => $tpo_b ) : ?>
		<!-- wp:group {"className":"tpo-caso-bloque tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-caso-bloque tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num tpo-num--acento"} -->
			<p class="tpo-num tpo-num--acento"><?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $tpo_b[0] ); ?></h3>
			<!-- /wp:heading -->
			<?php foreach ( $tpo_b[1] as $tpo_texto ) : ?>

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $tpo_texto ); ?></p>
			<!-- /wp:paragraph -->
			<?php endforeach; ?>
			<?php if ( ! empty( $tpo_b[2] ) ) : ?>

			<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
			<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( $tpo_b[2][0] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $tpo_b[2][1] ); ?></a></p>
			<!-- /wp:paragraph -->
			<?php endif; ?>
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
