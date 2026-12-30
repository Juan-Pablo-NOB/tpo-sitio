=== TPO Core ===
Contributors: juanpablorighi
Tags: portfolio, contact form, whatsapp, schema, blocks
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 0.12.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Funcionalidad de un sitio profesional separada del tema: proyectos, formulario de contacto, WhatsApp y datos estructurados.

== Description ==

TPO Core reúne todo lo que debe seguir funcionando aunque se cambie de tema.

* **Proyectos**: tipo de contenido con sectores y un bloque dinámico con tres estilos (lista, logos y carrusel).
* **Formulario de contacto**: bloque propio, sin plugins de terceros. Guarda cada consulta como entrada privada y avisa por correo. Protección con nonce, campo trampa, tiempo mínimo de llenado y límite de envíos por persona.
* **WhatsApp**: botón flotante accesible para pantallas chicas.
* **Datos estructurados**: nodo ProfessionalService en la portada, integrado en el grafo de Rank Math si está activo.
* **Rendimiento**: subidas JPEG/PNG convertidas a WebP y sin los scripts de emojis.

Todo lo que cambia de un sitio a otro se configura en **Ajustes → TPO Core**.

== Installation ==

1. Subí el zip desde Plugins → Añadir plugin → Subir plugin, o copiá la carpeta a `wp-content/plugins/`.
2. Activá el plugin.
3. Completá Ajustes → TPO Core.

Para desarrollo: `npm install` y `npm run build` en la carpeta del plugin compilan los bloques en `build/`.

== Frequently Asked Questions ==

= ¿Qué pasa con las consultas si borro el plugin? =

Se borran solo los ajustes. Las consultas y los proyectos quedan en la base de datos.

== Changelog ==

= 0.12.0 =
* Ficha: «País del cliente». Si es España, el formulario (y la cabecera de la página) le habla de tú; si es Latinoamérica, de vos.
* Los opcionales usan los mismos nombres que las propuestas: Diseño a medida, Textos de venta y Marca personal.

= 0.11.0 =
* Formulario de clientes: casillas de opcionales en la ficha (Diseño visual personalizado, Copywriting, Identidad de marca). Cada una suma sus preguntas: «Estilo de tu marca» (común a diseño e identidad, sin repetir), «Diseño de la web», «Identidad de marca» y «Textos de venta».
* «Material que necesito»: guía para mandar las fotos (calidad, luz, formato) y enlaces a bancos de imágenes gratuitos.
* Texto más formal en la guía de fotos.

= 0.10.0 =
* Primera versión de la sección «Diseño visual» (reemplazada en 0.11.0).

= 0.9.1 =
* Aviso en el menú «Consultas» y en «Formularios de clientes» cuando un cliente responde su formulario; etiqueta «Respondido: sin ver» en el listado hasta abrirlo.
* El campo de opiniones pide el enlace a las reseñas (con instrucciones para Google Maps).

= 0.9.0 =
* Formularios de clientes: PDF del estudio en la ficha (el cliente lo abre con un botón), sección «Así va a ser la estructura de tu web», textos más claros en el material y en el saludo, y sin la pregunta del pago inicial (se cobra antes del estudio).

= 0.8.1 =
* El botón «Copiar enlace» copia el enlace (antes copiaba «undefined»). Si la ficha no tiene nombre de negocio, toma el de la persona. Sin propuesta cargada, el formulario no muestra la sección «Así va a ser tu web».

= 0.8.0 =
* Formularios por cliente: ficha en Consultas → Formularios de clientes con lo que contó en la charla y la propuesta (páginas, funciones y material fila por fila). Cada ficha genera un enlace único que se completa una sola vez; el cliente ve la propuesta, sube cada material en su lugar y describe cada archivo. Sin enlace válido la página no muestra el formulario. Nueva sección de opiniones de clientes con permiso de publicación.

= 0.7.0 =
* Formulario «Inicio de proyecto» (shortcode [tpo_inicio_proyecto]): cuestionario completo para clientes, subida de archivos de a uno con barra de progreso a una carpeta privada, borrador automático, aviso de privacidad, copia en Consultas → Inicios de proyecto y aviso por correo. Limpieza diaria de archivos de formularios no enviados.

= 0.6.3 =
* Seguridad: el nombre del formulario de contacto ya no puede agregar direcciones a la cabecera «Responder a».


= 0.6.2 =
* Datos estructurados también con TPO SEO (filtro tpo_seo_json_ld); el autor de las entradas se unifica con el fundador.
= 0.6.1 =
* Proyectos: campo «Caso de estudio». Si está completo, la tarjeta del proyecto lleva a esa página del sitio; el carrusel de logos sigue enlazando al sitio del cliente.

= 0.6.0 =
* Consultas sin leer: burbuja con el número en el menú, etiqueta «Nueva», vista «Sin leer» y acciones para marcarlas como leídas o no leídas.

= 0.5.5 =
* El tipo de la imagen social (og:image:type) también se calcula con la imagen destacada o la imagen OpenGraph por defecto de Rank Math.

= 0.5.4 =
* og:image:type correcto cuando la imagen social es WebP.

= 0.5.3 =
* Si Rank Math ya publica un Service en la página, se completa ese en lugar de duplicarlo.

= 0.5.2 =
* Los proyectos propios no aparecen en el carrusel de logos de clientes.

= 0.5.1 =
* Los proyectos con dirección del propio sitio (casos de estudio) se abren en la misma pestaña.

= 0.5.0 =
* Fundador como persona propia (nuevos campos en Ajustes → TPO Core).
* Si el negocio es Organization, sus datos completan la Organization de Rank Math en vez de repetirla.
* Datos de servicio (Service) en las páginas cargadas en Ajustes → Servicios.
* La vista previa del bloque Proyectos ya no tiene src vacío ni prioridad alta.
* Oculta la versión de WordPress.

= 0.4.0 =
* Bloque Proyectos: las capturas usan el texto alternativo cargado en Medios.
* Formulario: la página de vuelta pasa a /presupuesto-de-pagina-web/.

= 0.3.2 =
* Bloque Proyectos (estilo logos): el logo usa el texto alternativo cargado en Medios; si está vacío, el nombre del proyecto.

= 0.3.1 =
* Datos estructurados: sin calle cargada se publica como Organization (Google exige la calle a todo LocalBusiness). Nuevos campos Calle y Código postal.

= 0.3.0 =
* Página Ajustes → TPO Core: correo de consultas, límite de envíos, WhatsApp y datos del negocio.
* uninstall.php borra los ajustes al desinstalar.

= 0.2.0 =
* Formulario de contacto, botón de WhatsApp, datos estructurados, WebP y limpieza de emojis.

= 0.1.0 =
* Tipo de contenido Proyectos y bloque de proyectos.
