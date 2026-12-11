<?php
/**
 * Title: Servicios · Los dos servicios en detalle
 * Slug: tpo/servicios-planes
 * Categories: tpo-secciones
 * Description: Fichas de Web estratégica y Web con estructura: qué resuelve, cómo está planteada y qué obtenés.
 *
 * @package TPO
 */

$tpo_planes = array(
	array(
		'num'      => '(01)',
		'titulo'   => __( 'Web estratégica', 'tpo' ),
		'sub'      => __( 'Una web clara, ordenada y enfocada en lo importante', 'tpo' ),
		'intro'    => __( 'Pensada para presentar tu servicio de forma profesional, organizar la información clave y facilitar el contacto.', 'tpo' ),
		'resuelve' => array( __( 'Falta de claridad al comunicar lo que hacés', 'tpo' ), __( 'Información desordenada o poco enfocada', 'tpo' ), __( 'Dificultad para generar consultas', 'tpo' ) ),
		'como'     => array( __( 'Estructura enfocada en lo esencial', 'tpo' ), __( 'Información organizada por prioridad', 'tpo' ), __( 'Mensajes claros y directos', 'tpo' ), __( 'Recorrido simple para el usuario', 'tpo' ), __( 'Preparada para facilitar el contacto', 'tpo' ) ),
		'obtenes'  => __( 'Una web profesional, clara y funcional, donde lo importante se entiende rápido y donde el usuario sabe qué hacer: contactarte.', 'tpo' ),
		'url'      => '/pagina-web-para-emprendedores/',
	),
	array(
		'num'      => '(02)',
		'titulo'   => __( 'Web con estructura', 'tpo' ),
		'sub'      => __( 'Una presencia online más desarrollada y sólida', 'tpo' ),
		'intro'    => __( 'Pensada para negocios que necesitan comunicar más, trabajar mejor su posicionamiento y tener una base más completa.', 'tpo' ),
		'resuelve' => array( __( 'Necesidad de mostrar más contenido', 'tpo' ), __( 'Falta de estructura en webs más grandes', 'tpo' ), __( 'Dificultad para transmitir confianza y profesionalidad', 'tpo' ) ),
		'como'     => array( __( 'Múltiples secciones bien organizadas', 'tpo' ), __( 'Desarrollo más profundo del contenido', 'tpo' ), __( 'Mejor jerarquía de la información', 'tpo' ), __( 'Estructura pensada para escalar', 'tpo' ), __( 'Preparada para facilitar el contacto', 'tpo' ) ),
		'obtenes'  => __( 'Una web más completa a nivel estratégico, preparada para acompañar el crecimiento de tu negocio y mejorar cómo te perciben.', 'tpo' ),
		'url'      => '/pagina-web-para-empresas/',
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"tpo-seccion","layout":{"type":"constrained","contentSize":"1320px"}} -->
<section class="wp-block-group alignfull tpo-seccion">
	<!-- wp:group {"className":"tpo-cabecera tpo-cabecera--split tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-cabecera tpo-cabecera--split tpo-revelar">
		<!-- wp:group {"layout":{"type":"default"}} -->
		<div class="wp-block-group">
			<!-- wp:paragraph {"className":"tpo-etiqueta"} -->
			<p class="tpo-etiqueta"><strong>03</strong> — <?php esc_html_e( 'Servicios', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading"><?php esc_html_e( 'Elegí entre mis servicios de diseño web según tu proyecto', 'tpo' ); ?></h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:group -->

		<!-- wp:group {"className":"tpo-cabecera__intro","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-cabecera__intro">
			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Cada proyecto necesita un enfoque distinto.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Elegí el servicio que mejor se adapte a tu situación.', 'tpo' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-planes","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-planes">
		<?php foreach ( $tpo_planes as $tpo_plan ) : ?>
		<!-- wp:group {"className":"tpo-plan tpo-revelar","layout":{"type":"default"}} -->
		<div class="wp-block-group tpo-plan tpo-revelar">
			<!-- wp:paragraph {"className":"tpo-num"} -->
			<p class="tpo-num"><?php echo esc_html( $tpo_plan['num'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":3} -->
			<h3 class="wp-block-heading"><?php echo esc_html( $tpo_plan['titulo'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-plan__sub"} -->
			<p class="tpo-plan__sub"><?php echo esc_html( $tpo_plan['sub'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html( $tpo_plan['intro'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":4} -->
			<h4 class="wp-block-heading"><?php esc_html_e( 'Qué resuelve', 'tpo' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"tpo-flechas"} -->
			<ul class="wp-block-list tpo-flechas">
				<?php foreach ( $tpo_plan['resuelve'] as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:heading {"level":4} -->
			<h4 class="wp-block-heading"><?php esc_html_e( 'Cómo está planteada', 'tpo' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"tpo-flechas"} -->
			<ul class="wp-block-list tpo-flechas">
				<?php foreach ( $tpo_plan['como'] as $tpo_item ) : ?>
				<!-- wp:list-item --><li><?php echo esc_html( $tpo_item ); ?></li><!-- /wp:list-item -->
				<?php endforeach; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:heading {"level":4} -->
			<h4 class="wp-block-heading"><?php esc_html_e( 'Qué obtenés', 'tpo' ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"tpo-texto-fuerte"} -->
			<p class="tpo-texto-fuerte"><?php echo esc_html( $tpo_plan['obtenes'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
			<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( home_url( $tpo_plan['url'] ) ); ?>"><?php esc_html_e( 'Ver servicio', 'tpo' ); ?></a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"className":"tpo-nota tpo-revelar","layout":{"type":"default"}} -->
	<div class="wp-block-group tpo-nota tpo-revelar">
		<!-- wp:paragraph -->
		<p><?php esc_html_e( 'Cada presupuesto se arma a medida, según lo que necesita tu proyecto, y sin compromiso. Si no estás seguro de cuál elegir, contame tu caso y te ayudo a definirlo.', 'tpo' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"tpo-tlink tpo-tlink--flecha"} -->
		<p class="tpo-tlink tpo-tlink--flecha"><a href="<?php echo esc_url( home_url( '/presupuesto-de-pagina-web/' ) ); ?>"><?php esc_html_e( 'Pedir presupuesto sin compromiso', 'tpo' ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
