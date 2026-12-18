<?php
/**
 * Render del bloque "Proyectos".
 *
 * @package TPO_Core
 *
 * @var array    $attributes Atributos del bloque.
 * @var WP_Block $block      Instancia del bloque.
 */

// Evita el acceso directo al archivo.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$tpo_proyectos = get_posts(
	array(
		'post_type'      => 'tpo_proyecto',
		'post_status'    => 'publish',
		'posts_per_page' => 50,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);

if ( ! $tpo_proyectos ) {
	return;
}

/*
 * Estilo "carrusel": una diapositiva por proyecto con captura, descripción (extracto) y enlace.
 * Se desliza con el dedo o la rueda (scroll-snap); las flechas, los puntos y la barra los maneja view.js.
 */
if ( 'carrusel' === ( $attributes['estilo'] ?? 'lista' ) ) :
	$tpo_total = count( $tpo_proyectos );
	?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-carrusel' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?>>
	<div class="tpo-carrusel__controles">
		<span class="tpo-carrusel__contador" aria-live="polite">01 / <?php echo esc_html( sprintf( '%02d', $tpo_total ) ); ?></span>
		<button type="button" class="tpo-carrusel__boton" data-dir="-1" aria-label="<?php esc_attr_e( 'Proyecto anterior', 'tpo-core' ); ?>">←</button>
		<button type="button" class="tpo-carrusel__boton" data-dir="1" aria-label="<?php esc_attr_e( 'Proyecto siguiente', 'tpo-core' ); ?>">→</button>
	</div>

	<ul class="tpo-carrusel__pista" tabindex="0" aria-label="<?php esc_attr_e( 'Sitios realizados', 'tpo-core' ); ?>">
		<?php
		foreach ( $tpo_proyectos as $tpo_i => $tpo_p ) :
			$tpo_sitio   = get_post_meta( $tpo_p->ID, 'tpo_url', true );
			$tpo_url     = tpo_core_enlace_proyecto( $tpo_p->ID );
			$tpo_dominio = $tpo_sitio ? preg_replace( '#^www\.#', '', (string) wp_parse_url( $tpo_sitio, PHP_URL_HOST ) ) : '';
			$tpo_tag     = $tpo_url ? 'a' : 'div';
			?>
		<li class="tpo-diapo">
			<<?php echo esc_html( $tpo_tag ); ?> class="tpo-diapo__enlace"
				<?php if ( $tpo_url ) : ?>
				href="<?php echo esc_url( $tpo_url ); ?>"<?php echo tpo_core_es_interna( $tpo_url ) ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>
				<?php endif; ?>
			>
				<span class="tpo-diapo__captura">
					<span class="tpo-diapo__barra" aria-hidden="true"><i></i><i></i><i></i><em><?php echo esc_html( $tpo_dominio ); ?></em></span>
					<?php if ( has_post_thumbnail( $tpo_p ) ) : ?>
						<?php
						echo get_the_post_thumbnail(
							$tpo_p,
							'large',
							array(
								'alt'     => tpo_core_alt_captura( $tpo_p ),
								'loading' => 'lazy',
							)
						);
						?>
					<?php endif; ?>
				</span>
				<span class="tpo-diapo__info">
					<span class="tpo-diapo__num"><?php echo esc_html( sprintf( '%02d / %02d', $tpo_i + 1, $tpo_total ) ); ?></span>
					<h3 class="tpo-diapo__titulo"><?php echo esc_html( get_the_title( $tpo_p ) ); ?></h3>
					<?php if ( has_excerpt( $tpo_p ) ) : ?>
					<span class="tpo-diapo__texto"><?php echo esc_html( get_the_excerpt( $tpo_p ) ); ?></span>
					<?php endif; ?>
					<?php if ( $tpo_url ) : ?>
						<?php if ( tpo_core_es_interna( $tpo_url ) ) : ?>
					<span class="tpo-diapo__ver"><?php esc_html_e( 'Ver caso de estudio', 'tpo-core' ); ?> →</span>
					<?php else : ?>
					<span class="tpo-diapo__ver"><?php esc_html_e( 'Ver sitio', 'tpo-core' ); ?> ↗<span class="screen-reader-text"> <?php esc_html_e( '(se abre en una pestaña nueva)', 'tpo-core' ); ?></span></span>
					<?php endif; ?>
					<?php endif; ?>
				</span>
			</<?php echo esc_html( $tpo_tag ); ?>>
		</li>
		<?php endforeach; ?>
	</ul>

	<div class="tpo-carrusel__pie">
		<div class="tpo-carrusel__progreso" aria-hidden="true"><i></i></div>
		<div class="tpo-carrusel__puntos">
			<?php for ( $tpo_n = 1; $tpo_n <= $tpo_total; $tpo_n++ ) : ?>
			<button type="button" data-indice="<?php echo esc_attr( $tpo_n - 1 ); ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: número de proyecto. */ __( 'Ir al proyecto %d', 'tpo-core' ), $tpo_n ) ); ?>"></button>
			<?php endfor; ?>
		</div>
	</div>
</div>
	<?php
	return;
endif;

/*
 * Estilo "logos": carrusel infinito de logos de clientes, con enlace a cada sitio.
 * La lista se repite una vez (oculta para lectores de pantalla) para que el movimiento no tenga cortes.
 */
if ( 'logos' === ( $attributes['estilo'] ?? 'lista' ) ) :
	?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-logos' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?>>
	<div class="tpo-logos__pista">
		<?php for ( $tpo_vuelta = 0; $tpo_vuelta < 2; $tpo_vuelta++ ) : ?>
		<ul class="tpo-logos__grupo"<?php echo $tpo_vuelta ? ' aria-hidden="true"' : ''; ?>>
			<?php
			foreach ( $tpo_proyectos as $tpo_p ) :
				$tpo_url  = get_post_meta( $tpo_p->ID, 'tpo_url', true );
				$tpo_logo = (int) get_post_meta( $tpo_p->ID, 'tpo_logo', true );

				// Los proyectos propios (casos de estudio) no son clientes: no van en el carrusel de logos.
				if ( $tpo_url && tpo_core_es_interna( $tpo_url ) ) {
					continue;
				}
				$tpo_tag = $tpo_url ? 'a' : 'span';
				?>
			<li>
				<<?php echo esc_html( $tpo_tag ); ?> class="tpo-logos__item"
					<?php if ( $tpo_url ) : ?>
					href="<?php echo esc_url( $tpo_url ); ?>"<?php echo tpo_core_es_interna( $tpo_url ) ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>
						<?php if ( $tpo_vuelta ) : ?>
					tabindex="-1"
						<?php endif; ?>
					<?php endif; ?>
				>
					<?php if ( $tpo_logo ) : ?>
						<?php
						// Texto alternativo: el cargado en Medios; si está vacío, el nombre del proyecto.
						$tpo_alt = trim( (string) get_post_meta( $tpo_logo, '_wp_attachment_image_alt', true ) );
						echo wp_get_attachment_image(
							$tpo_logo,
							'medium',
							false,
							array(
								'alt'     => $tpo_alt ? $tpo_alt : get_the_title( $tpo_p ),
								'loading' => 'lazy',
							)
						);
						?>
					<?php else : ?>
					<strong><?php echo esc_html( get_the_title( $tpo_p ) ); ?></strong>
					<?php endif; ?>
				</<?php echo esc_html( $tpo_tag ); ?>>
			</li>
			<?php endforeach; ?>
		</ul>
		<?php endfor; ?>
	</div>
</div>
	<?php
	return;
endif;

// Sectores con cantidad de proyectos, para los botones de filtro.
$tpo_sectores = array();
foreach ( $tpo_proyectos as $tpo_p ) {
	foreach ( (array) get_the_terms( $tpo_p, 'tpo_sector' ) as $tpo_t ) {
		if ( $tpo_t instanceof WP_Term ) {
			$tpo_sectores[ $tpo_t->slug ]['nombre'] = $tpo_t->name;
			$tpo_sectores[ $tpo_t->slug ]['total']  = ( $tpo_sectores[ $tpo_t->slug ]['total'] ?? 0 ) + 1;
		}
	}
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'tpo-proyectos' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_block_wrapper_attributes() ya escapa. ?>>
	<?php if ( count( $tpo_sectores ) > 1 ) : ?>
	<div class="tpo-proyectos__filtros" role="group" aria-label="<?php esc_attr_e( 'Filtrar proyectos por sector', 'tpo-core' ); ?>">
		<button type="button" aria-pressed="true" data-filtro="todos"><?php esc_html_e( 'Todos', 'tpo-core' ); ?><sup><?php echo esc_html( sprintf( '%02d', count( $tpo_proyectos ) ) ); ?></sup></button>
		<?php foreach ( $tpo_sectores as $tpo_slug => $tpo_s ) : ?>
		<button type="button" aria-pressed="false" data-filtro="<?php echo esc_attr( $tpo_slug ); ?>"><?php echo esc_html( $tpo_s['nombre'] ); ?><sup><?php echo esc_html( sprintf( '%02d', $tpo_s['total'] ) ); ?></sup></button>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>

	<ul class="tpo-proyectos__lista">
		<?php
		foreach ( $tpo_proyectos as $tpo_i => $tpo_p ) :
			$tpo_url       = tpo_core_enlace_proyecto( $tpo_p->ID );
			$tpo_ubicacion = get_post_meta( $tpo_p->ID, 'tpo_ubicacion', true );
			$tpo_tipo      = get_post_meta( $tpo_p->ID, 'tpo_tipo', true );
			$tpo_terms     = get_the_terms( $tpo_p, 'tpo_sector' );
			$tpo_terms     = is_array( $tpo_terms ) ? $tpo_terms : array();
			$tpo_slugs     = implode( ' ', wp_list_pluck( $tpo_terms, 'slug' ) );
			$tpo_nombres   = implode( ', ', wp_list_pluck( $tpo_terms, 'name' ) );
			$tpo_donde     = implode( ' · ', array_filter( array( $tpo_nombres, $tpo_ubicacion ) ) );
			$tpo_img       = get_the_post_thumbnail_url( $tpo_p, 'large' );
			$tpo_etiqueta  = $tpo_url ? 'a' : 'div';
			?>
		<li class="tpo-proyecto" data-sector="<?php echo esc_attr( $tpo_slugs ); ?>">
			<<?php echo esc_html( $tpo_etiqueta ); ?> class="tpo-proyecto__enlace"
				<?php if ( $tpo_url ) : ?>
				href="<?php echo esc_url( $tpo_url ); ?>"<?php echo tpo_core_es_interna( $tpo_url ) ? '' : ' target="_blank" rel="noopener noreferrer"'; ?>
				<?php endif; ?>
				<?php if ( $tpo_img ) : ?>
				data-captura="<?php echo esc_url( $tpo_img ); ?>"
				<?php endif; ?>
			>
				<span class="tpo-proyecto__num"><?php echo esc_html( sprintf( '%02d', $tpo_i + 1 ) ); ?></span>
				<h3 class="tpo-proyecto__titulo"><?php echo esc_html( get_the_title( $tpo_p ) ); ?></h3>
				<?php if ( $tpo_donde ) : ?>
				<span class="tpo-proyecto__donde"><?php echo esc_html( $tpo_donde ); ?></span>
				<?php endif; ?>
				<?php if ( $tpo_tipo ) : ?>
				<span class="tpo-proyecto__tipo"><?php echo esc_html( $tpo_tipo ); ?></span>
				<?php endif; ?>
				<?php if ( $tpo_url ) : ?>
					<?php if ( tpo_core_es_interna( $tpo_url ) ) : ?>
				<span class="tpo-proyecto__flecha" aria-hidden="true">→</span>
				<?php else : ?>
				<span class="tpo-proyecto__flecha" aria-hidden="true">↗</span>
				<span class="screen-reader-text"><?php esc_html_e( '(se abre en una pestaña nueva)', 'tpo-core' ); ?></span>
				<?php endif; ?>
				<?php endif; ?>
				<?php if ( $tpo_img ) : ?>
				<span class="tpo-proyecto__captura">
					<?php
					echo get_the_post_thumbnail(
						$tpo_p,
						'large',
						array(
							'alt'     => tpo_core_alt_captura( $tpo_p ),
							'loading' => 'lazy',
						)
					);
					?>
													</span>
				<?php endif; ?>
			</<?php echo esc_html( $tpo_etiqueta ); ?>>
		</li>
		<?php endforeach; ?>
	</ul>

	<?php
	// Vista previa al pasar el mouse: arranca con la primera captura (nunca src vacío),
	// diferida y sin prioridad, porque solo se ve en escritorio y después de interactuar.
	$tpo_vista = '';
	foreach ( $tpo_proyectos as $tpo_p ) {
		$tpo_vista = (string) get_the_post_thumbnail_url( $tpo_p, 'large' );
		if ( $tpo_vista ) {
			break;
		}
	}
	if ( $tpo_vista ) :
		?>
	<div class="tpo-proyectos__vista" aria-hidden="true"><img src="<?php echo esc_url( $tpo_vista ); ?>" alt="" width="360" height="225" loading="lazy" decoding="async" fetchpriority="low"></div>
	<?php endif; ?>
</div>
