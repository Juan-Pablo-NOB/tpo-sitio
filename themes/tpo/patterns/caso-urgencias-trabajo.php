<?php
/**
 * Title: Caso Urgencias de Baterías · Qué hice
 * Slug: tpo/caso-urgencias-trabajo
 * Categories: tpo-secciones
 * Description: Seis bloques: páginas por búsqueda, localidades, contacto, datos para Google, tema y plugin, migración.
 *
 * @package TPO
 */

$tpo_bloques = array(
	array(
		__( 'Una página para cada búsqueda', 'tpo' ),
		array(
			__( 'El sitio pasó de una página a una estructura pensada para el buscador: Inicio, Cambio de batería a domicilio, Auxilio de batería, ocho páginas de localidad, Contacto y las páginas legales. Cada una apunta a una búsqueda principal, y esa frase se repite en la dirección, el título, el encabezado principal y la descripción para Google: /cambio-de-bateria-a-domicilio/, /auxilio-de-bateria-rosario/, /baterias-a-domicilio-funes/.', 'tpo' ),
			__( 'El Search Console del sitio viejo mostró casi 700 apariciones en búsquedas de «baterías Moura Rosario», la marca que el negocio representa. Para esa búsqueda sumé una página propia, enlazada desde el inicio, los servicios y las localidades.', 'tpo' ),
		),
	),
	array(
		__( 'Ocho localidades sin contenido duplicado', 'tpo' ),
		array(
			__( 'Las páginas de zona son un riesgo conocido: si son casi iguales, Google las ignora. Cada una tiene su propio enfoque (cuánto se tarda en llegar, la situación típica del lugar) y el contenido que sí se repite, como la garantía o cómo se trabaja, vive en patrones sincronizados de WordPress con el nombre de la localidad como excepción. Se edita una vez y cambia en las ocho.', 'tpo' ),
		),
	),
	array(
		__( 'Contacto en un toque', 'tpo' ),
		array(
			__( 'En un servicio de urgencias, el objetivo es que la persona escriba o llame en el momento. WhatsApp es el botón principal y el único elemento en rojo de todo el sitio; en el celular, una barra fija deja a mano WhatsApp y la llamada. El formulario no manda correos: arma el mensaje con el auto, la ubicación y el problema, y abre WhatsApp con todo listo. No guarda datos personales en el servidor.', 'tpo' ),
		),
	),
	array(
		__( 'Datos claros para Google', 'tpo' ),
		array(
			__( 'Los datos estructurados describen el negocio como servicio automotor, con su zona de cobertura y su horario, y suman las migas de pan y las preguntas frecuentes de cada página, generadas a partir de las mismas preguntas que se ven en pantalla. El nombre, la dirección y el teléfono coinciden en la web y en la ficha de Google, algo que pesa en las búsquedas locales.', 'tpo' ),
		),
	),
	array(
		__( 'Tema y plugin propios, sin plugins de terceros', 'tpo' ),
		array(
			__( 'Tema de bloques con theme.json y fuentes propias recortadas al mínimo. El texto de las páginas está escrito como código y se carga con WP-CLI, así que todo el sitio se puede reconstruir desde Git; después se edita normalmente desde WordPress, con un manual de uso para el dueño.', 'tpo' ),
			__( 'El plugin reúne lo que suele resolverse con varios plugins: medición con Google Tag Manager y un aviso de cookies propio con Consent Mode v2, datos estructurados, redirecciones, caché del servidor que se vacía sola al guardar, límite de intentos de inicio de sesión, imágenes en WebP y cabeceras de seguridad. El código sigue los WordPress Coding Standards y el sitio apunta al nivel WCAG 2.1 AA.', 'tpo' ),
		),
	),
	array(
		__( 'Migración sin perder nada', 'tpo' ),
		array(
			__( 'El sitio se armó y se revisó en una dirección temporal de Hostinger. Para publicarlo pasé el DNS a Cloudflare con una copia exacta de la configuración anterior, para no cortar el correo, activé el certificado SSL y las redirecciones a la versión segura, y recuperé el Search Console del sitio viejo para conservar su historial. La transferencia del dominio desde DonWeb quedó en marcha.', 'tpo' ),
		),
		array( 'https://github.com/Juan-Pablo-NOB/urgencias-de-baterias/blob/main/docs/decisiones.md', __( 'Ver el registro de decisiones en GitHub', 'tpo' ) ),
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
