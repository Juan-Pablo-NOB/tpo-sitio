=== TPO SEO ===
Contributors: juanpablorighi
Requires at least: 6.7
Tested up to: 6.9
Requires PHP: 8.1
Stable tag: 0.4.4
License: GPL-2.0-or-later

SEO propio de Tu Profesión Online, pensado para reemplazar a Rank Math.

== Description ==

* Título, descripción, canónica y robots de cada página, con plantillas por tipo.
* Etiquetas Open Graph y Twitter (X), con imagen por página, destacada o por defecto.
* Caja SEO en el editor con contadores y vista previa del resultado en Google.
* Lee los datos ya cargados en Rank Math: no hay que volver a cargar nada.
* Modo convivencia: con Rank Math activo no imprime nada. La vista previa
  `?tpo_seo_vista=1` (solo administradores) muestra en JSON lo que imprimiría.

== Changelog ==

= 0.4.4 =
* Seguridad: los campos SEO solo se leen por la API REST con permiso de edición.

= 0.4.3 =
* Las páginas con noindex no se analizan (no aparecen en Google).

= 0.4.2 =
* Schema FAQPage a partir de las preguntas del contenido: el bloque de preguntas que dejó Rank Math y los bloques Detalles.

= 0.4.1 =
* Análisis: el H1 se lee del contenido (en páginas armadas con plantillas no se evalúa), el primer párrafo es el primer <p>, la portada no revisa la URL y la palabra clave fuera de URL, H1 o primer párrafo pasa a aviso.

= 0.4.0 =
* Fase 4: controles SEO en vivo en el editor, columna SEO en los listados, pantalla Salud SEO con aviso en el Escritorio, copia de los datos de Rank Math a campos propios e IndexNow.

= 0.3.0 =
* Fase 3: mapa del sitio de WordPress ajustado (sin usuarios ni noindex, con fechas), /sitemap_index.xml redirigido, llms.txt, redirecciones con importación desde Rank Math, redirección automática al cambiar una dirección y monitor de errores 404.

= 0.2.1 =
* Imagen del contenido fuera de la biblioteca, imagen principal del esquema (destacada o del contenido), pie de imagen, imagen en esquemas cargados, preguntas frecuentes dentro del nodo de la página y sin SearchAction.

= 0.2.0 =
* Fase 2: datos estructurados propios (Organization, WebSite, página, migas de pan, artículo y autor), lectura de los esquemas cargados en Rank Math, filtro tpo_seo_json_ld y tipo de página en la caja SEO.

= 0.1.3 =
* Imagen para redes que no está en la biblioteca (por ejemplo, del tema): se usa su dirección.

= 0.1.2 =
* Corrige la paginación («- Página 2 de 3»), suma la primera imagen del contenido como respaldo de la imagen social y reconoce el esquema de artículo guardado por Rank Math.

= 0.1.1 =
* Título y descripción para redes, imagen social guardada como dirección, paginación «Página N de M», tipo de imagen por extensión y fechas de artículo en páginas marcadas como artículo.

= 0.1.0 =
* Fase 1: metadatos, robots, canónicas, Open Graph, Twitter y caja SEO.
