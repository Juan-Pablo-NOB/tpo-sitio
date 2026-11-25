# Rediseño de tuprofesiononline.com — Fase 1: diagnóstico y plan

Fecha: 23/11/2026 · Estado: **borrador, pendiente de tu confirmación** · No se modificó nada del sitio en vivo.

Fuentes: exportación `Referencias/tuprofesinonline.WordPress.2026-11-23.xml`, maqueta `Referencias/tpo-rediseno-v3.html`, `Referencias/Tipografia y colores.txt`, y lectura (solo GET) del sitio en vivo y de su escritorio: HTML público, sitemap de Rank Math, lista de plugins y lista de fragmentos de WPCode.

---

## Resumen

- El sitio tiene **10 páginas, 19 entradas, 9 categorías (6 en uso) y 47 etiquetas**, sobre WordPress 7.1.5 + Blocksy + Spectra Legacy 2.20.7, con 12 plugins activos.
- **Spectra está en 9 de las 10 páginas y en 11 de las 19 entradas.** Las páginas se reconstruyen desde cero con patrones; las entradas solo usan títulos, listas, botones e imágenes de Spectra y se pueden convertir a bloques nativos con un script.
- **No hace falta cambiar ninguna URL.** Propongo mantenerlas todas; hay tres cambios opcionales (al final, con su redirección).
- La maqueta coincide casi por completo con el contenido real. Lo nuevo es la sección **Proyectos** (con filtro por sector), el **modo oscuro por defecto con interruptor**, el **índice (TOC) en las entradas**, el **filtro de categorías del blog** y las animaciones del hero de Inicio y de Contacto.
- Encontré tres problemas en el sitio actual que conviene corregir con el rediseño: **meta description y Open Graph duplicados en las páginas**, **dos ID de Google Analytics 4** y **el formulario de contacto sin casilla de consentimiento** (la maqueta sí la tiene).

---

## 1. Inventario del sitio actual

### 1.1 Páginas

Permalinks: `/%postname%/`. Las páginas de servicio cuelgan de `/servicios/`.

| URL | Título SEO (Rank Math) | Meta description | Bloques Spectra |
|---|---|---|---|
| `/` (Inicio, ID 32) | Desarrollo de Sitios Web Profesionales \| Tu Profesión OnLine | Ofrezco desarrollo de sitios web profesionales, rápidos y seguros, pensados para generar oportunidades para tu negocio las 24 horas del día. | **203** (container 132, advanced-heading 31, icon 21, buttons 5, image 3, content-timeline 1+5) |
| `/servicios/` (34) | Servicios de Desarrollo Web: 2 Opciones Exclusivas \| … | Ofrezco servicios de desarrollo web pensados según el tipo de negocio y el objetivo de tu proyecto: sitios claros, rápidos y con una base sólida. | **105** (container 52, heading 25, icon 12, image 10, buttons 3) |
| `/servicios/web-estrategica/` (181) | Web Estratégica: el Proceso Completo en 4 Pasos \| … | Una web estratégica muestra tus servicios de forma clara y ordenada, genera confianza y facilita el contacto con tus clientes. | **73** (container 34, heading 24, icon-list 2+9, buttons 2) |
| `/servicios/web-con-estructura/` (183) | Web con Estructura: el Proceso Completo en 4 Pasos \| … | Una web con estructura te permite organizar todo tu contenido, dar una imagen más sólida a tu negocio y generar más contactos. | **90** (container 47, heading 23, icon 6, icon-list 2+8, buttons 2) |
| `/sobre-mi/` (36) | Desarrollador Web Freelance con Experiencia Comprobada (2026) \| … | Soy desarrollador web freelance: creo sitios bien construidos desde la base, que funcionan correctamente y acompañan los objetivos de cada proyecto. | **81** (container 41, heading 25, image 8, icon-list 1+4, buttons 1) |
| `/contactos/` (38) | Contacto Desarrollador Web Freelance: Respuesta Garantizada (2026) \| … | Contacta a un desarrollador web freelance y comparte tu proyecto. Obtén respuestas rápidas y efectivas para avanzar en tu idea. | **56** (container 35, heading 12, icon 3, buttons 3) + Fluent Form 3 |
| `/blog/` (1525, página de entradas) | Blog de Desarrollo Web: Guía Completa y Actualizada (2026) \| … | En este blog de desarrollo web encontrás artículos sobre velocidad, estructura, seguridad y presencia online para emprendedores, profesionales y pymes. | 0 (la genera Blocksy) |
| `/politica-de-privacidad/` (8) | (por defecto) | — | 2 (container + heading) |
| `/politica-de-cookie/` (947) | (por defecto) | — | 2 |
| `/aviso-legal/` (949) | (por defecto) | — | 2 |

Observaciones: la descripción de Contactos está en español neutro ("Contacta", "comparte", "Obtén") y el resto del sitio usa voseo; las tres páginas legales no tienen título ni descripción propios. Varios títulos superan los 60 caracteres y Google los corta.

### 1.2 Entradas (19, todas publicadas)

| Fecha | URL | Categoría | Spectra |
|---|---|---|---|
| 12/11/2026 | `/tu-web-en-el-celular/` | Estrategia Web | image 1 |
| 29/10/2026 | `/que-necesito-para-hacer-una-pagina-web/` | Estrategia Web | image 1 |
| 09/10/2026 | `/contratar-un-disenador-web/` | Estrategia Web | heading 4 |
| 29/09/2026 | `/cuanto-cuesta-no-tener-web-profesional/` | Captación de Clientes | heading 10 |
| 08/09/2026 | `/por-que-mostrar-tu-foto-en-tu-web/` | Páginas Web Profesionales | heading 11 |
| 27/08/2026 | `/que-piensan-tus-clientes-cuando-no-tenes-web/` | Presencia Digital | — |
| 30/07/2026 | `/hacer-tu-web-vos-mismo-vs-profesional/` | Estrategia Web | heading 5 |
| 29/06/2026 | `/seguridad-web-wordpress/` | Seguridad Web | — |
| 22/06/2026 | `/velocidad-web-pierde-clientes/` | Presencia Digital, Velocidad y Rendimiento | — |
| 15/06/2026 | `/que-cambia-cuando-tenes-web-profesional/` | Páginas Web Profesionales | — |
| 04/06/2026 | `/redes-sociales-no-es-presencia-digital/` | Presencia Digital | — |
| 13/05/2026 | `/por-que-no-te-encuentran-online/` | Presencia Digital | — (sin etiquetas) |
| 28/04/2026 | `/como-hacer-que-tu-pagina-web-trabaje-por-vos/` | Captación de Clientes | — |
| 21/04/2026 | `/senales-de-que-tu-pagina-web-necesita-mejoras/` | Páginas Web Profesionales | — |
| 14/04/2026 | `/landing-page-vs-web-estructurada/` | Estrategia Web | heading 1 |
| 10/04/2026 | `/por-que-tu-pagina-web-no-genera-clientes/` | Captación de Clientes | icon-list 8 (+31 ítems), heading 10 |
| 05/03/2026 | `/pagina-web-profesional-2/` | Presencia Digital | heading 13, container 1, buttons 1 |
| 04/03/2026 | `/redes-sociales-vs-pagina-web-clientes/` | Presencia Digital | heading 6 |
| 16/01/2026 | `/que-debe-tener-una-pagina-web-profesional/` | Páginas Web Profesionales | container 1, heading 1, buttons 1 |

Todas tienen título SEO, palabra clave e imagen destacada en Rank Math. **Les falta meta description a dos:** `/que-debe-tener-una-pagina-web-profesional/` y `/redes-sociales-vs-pagina-web-clientes/`. La entrada `/pagina-web-profesional-2/` tiene un slug heredado que no coincide con su título ("Tener página web aunque uses redes sociales").

### 1.3 Taxonomías y otros archivos

- **Categorías con entradas** (están en el sitemap): `/category/presencia-digital/`, `/category/captacion-de-clientes/`, `/category/paginas-web-profesionales/`, `/category/estrategia-web/`, `/category/velocidad-y-rendimiento/`, `/category/seguridad-web/`.
- **Categorías vacías:** `landing-pages`, `seo-posicionamiento`, `wordpress-mantenimiento`.
- **47 etiquetas**, fuera del sitemap. Hay una mal escrita (`pagina-web-profesiona`) junto a la correcta (`pagina-web-profesional`).
- **Archivo de autor:** `/author/juanpablo/`.
- **Menús:** `menuinicial` (Inicio, Servicios › Web estratégica / Web con estructura, Sobre mí, Contactos, Blog) y `menuwebfo` (pie: servicios). Hay además un `wp_navigation` mínimo (page-list) que no se usa.
- **3 bloques reutilizables de Spectra** ("Hme Base", "Home Basica", "Interno"): son plantillas de trabajo y no se migran.
- **Restos de otros temas:** estilos globales de Twenty Twenty-Three y Hello Elementor (vacíos) y CSS adicional de Blocksy (sticky y márgenes del blog). No se migran.
- **47 adjuntos** en `/wp-content/uploads/2026/01…11/`, la mayoría en WebP.

### 1.4 Formularios

- Uno solo, **Fluent Forms #3** en `/contactos/`, con los campos nombre (`names[first_name]`), email y un campo de texto de **una línea** para el mensaje (`input_text`). Tiene nonce, pero **no tiene captcha, honeypot visible ni casilla de aceptación de la política de privacidad**.
- El correo sale por **FluentSMTP**.
- En la página figura `info@tuprofesiononline.com`. La maqueta usa `info@` en un enlace y `juanpablo@` en otros dos: hay que elegir uno.

### 1.5 Integraciones

| Integración | Dónde está hoy | Detalle |
|---|---|---|
| WhatsApp | Icono del header (Blocksy), botones de Spectra en las páginas, botón flotante en móvil (WPCode "BotondeWhatsApp", `.whatsapp-mobile`) | `wa.me/34605518874`; aparece en dos formatos (`+34…` y `34…`) |
| Google Analytics 4 | Site Kit (`gtag/js?id=GT-TWZS2BQJ`) | En el HTML aparecen **dos ID de medición, G-47HFQ9NKXG y G-EQDN3BWDSD**. Revisá en Analytics si son dos propiedades o un resto viejo: hoy podrías estar contando cada visita dos veces. |
| Search Console | Site Kit | — |
| Píxeles | Ninguno | Sin Meta, TikTok, LinkedIn, Clarity ni Hotjar |
| Cookies | Complianz 7.5.7 | Banner activo; páginas legales generadas/escaneadas por Complianz |
| Datos estructurados | Rank Math (Person/Organization) + WPCode "MetaDescrpcion" (Organization) + WPCode "SchemaServiciosWeb" (ProfessionalService) | Hay **tres bloques JSON-LD con Organization repetido** |
| Meta/OG | Rank Math + WPCode "MetaDescrpcion" | **En las páginas sale todo dos veces** (2 meta description, 2 og:title); en las entradas, una vez |
| Fuentes | OMGF (Google Fonts en local) | El fragmento "PreConexionDNS" hace preconnect a fonts.googleapis.com, lo que contradice tener las fuentes en local |
| Redes | Pie y schema | Instagram `tuprofesiononline_ok`, LinkedIn `juan-pablo-righi-9bb3583b7` |

### 1.6 Plugins activos (12) y su función

| Plugin | Versión | Función |
|---|---|---|
| Blocksy Companion | 2.1.62 | Extensiones del tema Blocksy (header, redes, ajustes) |
| Spectra Legacy (ultimate-addons-for-gutenberg) | 2.20.7 | Bloques de maquetación de todas las páginas |
| Complianz GDPR/CCPA | 7.5.7 | Banner de cookies, consentimiento y documentos legales |
| Fluent Forms | 6.2.17 | Formulario de contacto |
| FluentSMTP | 2.4.5 | Envío de correo por SMTP |
| Hostinger Tools | 3.0.83 | Utilidades del hosting (modo mantenimiento, ajustes rápidos) |
| Kadence Security Basic | 10.0.6.1 | Seguridad: bloqueo por fuerza bruta, baneos, avisos de vulnerabilidades (antes Solid/iThemes; de ahí los CPT `itsec-*` del XML) |
| LiteSpeed Cache | 7.9.3 | Caché y optimización en el servidor LiteSpeed de Hostinger |
| OMGF | 6.4.1 | Aloja Google Fonts en local |
| Rank Math SEO | 1.0.282 | Títulos, descripciones, sitemap y schema. **El módulo de redirecciones está desactivado.** |
| Site Kit by Google | 1.192.0 | Analytics y Search Console |
| WPCode Lite | 2.4.2 | 8 fragmentos activos (ver abajo) |

Fragmentos activos de WPCode. Leí solo qué hooks usan; el código completo se revisa en la fase 4, antes de pasarlo al plugin propio:

| Fragmento | Hook | Qué hace | Destino |
|---|---|---|---|
| BotondeWhatsApp | `wp_footer` | Botón flotante de WhatsApp en móvil | plugin `tpo-core` |
| MetaDescrpcion | `wp_head` | Meta description, OG y schema Organization manuales | **eliminar** (lo hace Rank Math; hoy duplica) |
| SchemaServiciosWeb | `wp_head` | JSON-LD ProfessionalService | `tpo-core`, coordinado con el grafo de Rank Math |
| PreConexionDNS | `wp_resource_hints` | Preconnect a GTM y Google Fonts | tema, solo el de GTM si sigue haciendo falta |
| ImgHero | `wp_head` | Preload + fetchpriority de la imagen del hero en la portada | tema |
| ImgWebp | `wp_handle_upload` | Convierte las subidas a WebP | `tpo-core` (o LiteSpeed Image Optimization; decidir uno) |
| LinkContenedor | JS en el pie | Contenedores enteros clicables | se elimina: se resuelve con HTML/CSS en los patrones |
| SVG | `template_redirect` | Algo relacionado con SVG; no pude ver el detalle | revisar en la fase 4 |

Hay dos inactivos (desactivar comentarios y un mensaje tras el primer párrafo).

### 1.7 Qué pasa al quitar Spectra

Los bloques de Spectra son estáticos, así que **el texto seguiría viéndose**, pero se pierden los estilos (Spectra genera un CSS por página), los iconos quedan sin formato y el editor marca cada bloque como "no compatible". En la práctica, las 9 páginas quedan rotas visualmente y las 11 entradas pierden el formato de algunos títulos, listas y botones. Afectados:

- **Páginas (9):** Inicio, Servicios, Web estratégica, Web con estructura, Sobre mí, Contactos y las tres legales. Solo Blog se salva.
- **Entradas (11):** las marcadas con Spectra en la tabla 1.2. La más compleja es `/por-que-tu-pagina-web-no-genera-clientes/` (8 listas con iconos).

---

## 2. Comparación con la maqueta (tpo-rediseno-v3.html)

La maqueta tiene 11 vistas (las 10 páginas más la plantilla de entrada) y reproduce los textos reales: de 155 títulos H2/H3, solo una decena no está en el XML, sobre todo los de la sección nueva de proyectos.

### 2.1 Lo nuevo

1. **Sección "Proyectos" en Inicio:** 8 sitios con filtro por sector (Jurídico 2, Reformas 3, Servicios 2, Gastronomía 1), ciudad, tipo de web y enlace. → CPT de proyectos en el plugin.
2. **Carrusel de sitios realizados en Sobre mí:** 10 diapositivas (las 8 anteriores más Tu Profesión Online y Abogada Marketinera), con flechas, puntos, arrastre y barra de progreso. Usa la misma fuente de datos que la sección Proyectos.
3. **Modo oscuro por defecto** con botón ☀/☾ en el header. Decisión (23/11/2026): **el sitio siempre carga en oscuro**; solo cambia a claro si el visitante toca el botón, y esa elección se guarda en `localStorage`.
4. **Hero de Inicio con código que se escribe solo** (`typeCode`) y **hero de Contacto con una conversación animada en bucle** (`runChat`), ambos con `prefers-reduced-motion`.
5. **Blog:** botones de categoría con contador y paginación de 9. La maqueta filtra con JS; en WordPress conviene que cada botón lleve a la URL real de la categoría (`/category/…/`), que es mejor para SEO y sigue funcionando con más de 9 entradas.
6. **Plantilla de entrada:** índice lateral (TOC), categoría, fecha, tiempo de lectura (vacío en la maqueta), caja de autor ("JP · Juan Pablo Righi") y navegación anterior/siguiente.
7. **Páginas legales** con navegación lateral por secciones.
8. **Menú:** desplegable de Servicios con una descripción por servicio y menú móvil a pantalla completa numerado.
9. **Formulario de contacto:** nombre, email, **mensaje en textarea** y **casilla de consentimiento obligatoria**. En la maqueta envía con `mailto:`; en el sitio real lo procesa el plugin.
10. **Sección final ("end")** en negro en todas las páginas, con CTA, y FAQ de Inicio con `<details>` (5 preguntas).

### 2.2 Lo que cambia o hay que decidir

- **Colores en conflicto.** Tu archivo dice `#db2629 / #000000 / #ffffff`; la maqueta usa **bordó `#801C16`** (acento y CTA en claro) y **rojo `#E02030`** (acento en oscuro), más grises: `#FAFBFC #FFFFFF #F2F5F7 #E1E8ED #C9D2DA #192A3D #3A4F66 #93A3B3` en claro y `#0B1117 #06090D #1C2733 #2B3A49` en oscuro. `#db2629` no aparece en la maqueta. **Hay que elegir una paleta.** Mi sugerencia: tomar la de la maqueta, que ya está pensada para los dos modos (blanco sobre `#801C16` da un contraste de ~9:1).
- **Tipografía:** Roboto 600/700 para títulos y **Fira Code 400 para todo el texto**. En párrafos largos del blog una fuente monoespaciada se lee peor; te propongo mantener Fira Code en la interfaz y valorar una sans para el cuerpo de las entradas. Lo decidís vos. En cualquier caso, la maqueta carga las fuentes desde el CDN de Google: en el tema irán en local (woff2 en `assets/fonts`, `fontFace` en theme.json), lo que además permite quitar OMGF.
- **Botón flotante de WhatsApp:** hoy existe en móvil y en la maqueta no. ¿Se mantiene?
- **Faltan materiales:** las capturas 16:10 de los proyectos (la maqueta muestra "[Captura 16:10]"; en `/Referencias/IMG` hay solo algunos logos), la bajada del blog (está marcada como pendiente en la maqueta) y el correo definitivo (info@ o juanpablo@).
- **Animaciones** (`bg-anim`, seguimiento del mouse, scroll): se mantienen en un único JS del tema, diferido, con `prefers-reduced-motion` y sin afectar el INP.
- **FAQ:** se arma con el bloque nativo Detalles. No sumo schema FAQPage porque Google dejó de mostrar ese resultado enriquecido para sitios como este.

---

## 3. Plan por fases

Criterio general: **tema `tpo`** = presentación; **plugin `tpo-core`** = todo lo que tiene que sobrevivir a un cambio de tema. Prefijo `tpo_`, text domains `tpo` y `tpo-core`.

### Fase 0 — Preparación (sin tocar producción)

- Repo Git `tpo-sitio` en `C:\Users\nania\proyectos\tpo-sitio` con `themes/tpo/`, `plugins/tpo-core/` y `docs/`. Lo conectás al sitio **TuPorfesiónOnline de Local (LocalWP)** con uniones de carpeta: `mklink /J` en CMD no pide permisos de administrador y evita copiar archivos a mano. Local guarda los sitios en `C:\Users\nania\Local Sites\<carpeta-del-sitio>\app\public\wp-content\`; confirmá el nombre exacto de la carpeta en Local (botón "Go to site folder"), porque Local la crea a partir del nombre del sitio. Para WP-CLI (lo usa el comando de migración de la fase 4) se abre desde Local con "Open site shell".
- `.gitignore` con `node_modules/`, `build/` (si no se versiona), `.env` y cualquier archivo con credenciales. En la carpeta del proyecto hay un `LocalAdm/Admin.txt` (no lo abrí): si tiene contraseñas, que nunca entre al repo.
- Importar el XML en el sitio de Local **con adjuntos** (Herramientas → Importar → WordPress), para trabajar con contenido real. Opcional: Local tiene Live Links para mostrarle el avance a alguien sin publicar.
- Decisiones pendientes (sección 5).
- Commit: `chore: estructura inicial del repositorio`.

### Fase 1 — theme.json (base del diseño)

- `version: 3`; paleta con slugs semánticos (`base`, `base-2`, `alt`, `line`, `line-2`, `head`, `ink`, `muted`, `accent`, `cta`, `cta-hover`, `end`, `end-ink`). Para que el modo oscuro funcione, cada slug apunta a una variable CSS propia (`--tpo-*`) que cambia con `[data-theme="dark"]`. theme.json no tiene un interruptor de modo en vivo, así que esta es la forma de combinarlo sin duplicar estilos.
- `fontFamilies` con `fontFace` locales (Roboto 600/700, Fira Code 400).
- Tamaños fluidos (`fluid: true`) tomados de los `clamp()` de la maqueta; escala de espaciado basada en `--pad: clamp(20px,4vw,56px)`.
- `layout`: `contentSize` para texto (~720px) y `wideSize: 1320px` (`--maxw`).
- Estilos por bloque: botones (CTA bordó, hover negro/rojo), títulos (Roboto), detalles (FAQ), navegación, cita, código.
- `style.css` solo con la cabecera; `assets/css/` para lo que theme.json no cubre (fondo de puntos, animaciones, modo oscuro).
- Commit: `feat(tema): theme.json con paleta, tipografías y espaciados`.

### Fase 2 — Plantillas y partes

- **Partes:** `header.html` (logo, navegación con submenú de servicios, WhatsApp, botón de tema, menú móvil en overlay) y `footer.html` (sección "end" + columnas Servicios/Sitio/Redes + legales).
- **Plantillas:** `front-page.html`, `page.html`, `page-legal.html` (plantilla personalizada con navegación lateral), `home.html` (blog), `archive.html`/`category.html`, `single.html`, `search.html`, `404.html`.
- Botón de tema: un bloque pequeño `tpo/theme-toggle` en el tema (es presentación), con script inline mínimo en `<head>` para aplicar el modo antes del primer pintado y que no parpadee.
- Preload + `fetchpriority` del hero (reemplaza "ImgHero").
- Commit: `feat(tema): plantillas y partes del sitio`.

### Fase 3 — Patrones

En `/patterns`, con cabecera PHP y textos traducibles, uno por sección de la maqueta para que las páginas se armen sin bloques de terceros:

hero (variantes Inicio / interior / legal), problemas (grilla de tarjetas), solución (4 claves), tarjetas de servicios, proyectos (consulta del CPT), "para vos si buscás", proceso por pasos (reemplaza el content-timeline de Spectra), sobre mí, servicios con IA, FAQ, CTA de cierre ("end"), "base que siempre está" (8 ítems) y contacto (texto + formulario).

Bloques propios: **solo donde un patrón no alcanza.**
- `tpo/code-typer` (hero de Inicio) y `tpo/chat-demo` (hero de Contacto): son presentación, van en el tema como patrón + script con `viewScriptModule`.
- `tpo/proyectos` (grilla con filtro) y `tpo/carrusel` (Sobre mí): bloques dinámicos con `render.php` que leen el CPT; van en el plugin porque dependen de datos.
- Índice de la entrada (`tpo/toc`) y tiempo de lectura: dinámicos, en el plugin.

Commit por patrón o grupo: `feat(patrones): hero y secciones de Inicio`.

### Fase 4 — Plugin `tpo-core`

| Funcionalidad | Implementación |
|---|---|
| CPT `tpo_proyecto` + taxonomía `tpo_sector` | `register_post_type`/`register_taxonomy` en `init`, `show_in_rest`; metas (URL, ciudad, tipo de web) con `register_post_meta` y Block Bindings para mostrarlas sin código extra; `flush_rewrite_rules` al activar/desactivar; `uninstall.php` |
| Bloques `tpo/proyectos`, `tpo/carrusel`, `tpo/toc` | `block.json` apiVersion 3, `@wordpress/scripts`, `render.php`, JS sin jQuery |
| Formulario de contacto (`tpo/contacto`) | nonce, honeypot + tiempo mínimo de envío, sanitización (`sanitize_text_field`, `sanitize_email`, `sanitize_textarea_field`), consentimiento obligatorio, límite de envíos por IP con transients, `wp_mail()` (sale por FluentSMTP), copia en un CPT privado `tpo_consulta` para no perder mensajes, y mensajes de éxito/error accesibles (`aria-live`) |
| Botón flotante de WhatsApp | Si se mantiene: ajustes en el plugin, sin JS |
| Schema ProfessionalService | Se suma al grafo de Rank Math con su filtro `rank_math/json_ld`, sin otro bloque aparte |
| Conversión a WebP | Filtro `image_editor_output_format`, o lo delegamos en LiteSpeed (uno de los dos) |
| Analytics | Ver la sección 4 |
| Comando WP-CLI de migración | `wp tpo migrar-spectra --dry-run` para convertir los bloques de Spectra de las entradas a nativos (detalle en la fase 5) |

Commits: `feat(core): CPT de proyectos`, `feat(core): formulario de contacto seguro`, etc.

### Fase 5 — Migración del contenido

1. **Copia de trabajo:** crear el staging de Hostinger (hPanel → WordPress → Staging) recién ahora, con el tema y el plugin terminados en Local. Desde ese momento y hasta publicar, no se publican entradas ni se cambian ajustes en el sitio en vivo: al pasar el staging a producción se reemplazan los archivos y la base de datos, y lo que se haya hecho en vivo mientras tanto se pierde. Antes de publicar, respaldo completo del sitio en vivo. Así se conservan la base de datos real, la configuración de Rank Math (títulos y descripciones están en postmeta) y la de Complianz, que con una importación XML se perderían.
2. Instalar el tema `tpo` y `tpo-core` en la copia.
3. **Páginas (9):** rehacerlas con los patrones, copiando los textos de la maqueta y respetando los H1 actuales. Se mantienen ID y slug de cada página, así no se tocan las URL ni el SEO.
4. **Entradas (11 con Spectra):** correr el comando en `--dry-run`, revisar el informe y aplicarlo. Equivalencias: `uagb/advanced-heading` → `core/heading` (mismo nivel), `uagb/icon-list` → `core/list`, `uagb/image` → `core/image`, `uagb/buttons` → `core/buttons`, `uagb/container` → `core/group`. Revisar a mano `/por-que-tu-pagina-web-no-genera-clientes/` y `/pagina-web-profesional-2/`.
5. **Proyectos:** cargar los 8 (o 10) en el CPT con sus capturas.
6. **Formulario:** cambiar Fluent Forms por `tpo/contacto` y probar el envío real.
7. Completar las dos meta description que faltan, unificar el voseo en Contactos y dar título y descripción a las páginas legales.
8. Limpieza: borrar los bloques reutilizables de Spectra, los estilos globales huérfanos y la etiqueta mal escrita (fusionándola con la correcta).
9. **Desactivar** Spectra, Blocksy Companion, WPCode, OMGF y Fluent Forms; recorrer el sitio entero; recién entonces eliminarlos.
10. Commit: `feat(migracion): contenido convertido a bloques nativos`.

### Fase 6 — Pruebas y publicación

- **Rastreo comparativo** de todas las URL de la sección 1 (29 del sitemap + 6 categorías + etiquetas + autor): todas responden 200, con el mismo título y descripción. Sin enlaces rotos ni imágenes 404.
- **Core Web Vitals** en móvil (PageSpeed / Lighthouse): LCP < 2,5 s, INP < 200 ms, CLS < 0,1. Sin jQuery en el front.
- **Accesibilidad WCAG 2.2 AA:** contraste en los dos modos (ojo con el bordó `#801C16` sobre fondo oscuro, que no llega: en oscuro el acento tiene que ser `#E02030`), foco visible, menú y carrusel usables con teclado, formulario con etiquetas y errores anunciados.
- Probar el formulario (envío, spam, correo recibido), el banner de cookies y que Analytics solo cargue con consentimiento.
- WPCS con PHPCS sobre el tema y el plugin.
- **Publicación:** respaldo completo previo → pasar de staging a producción → purgar la caché de LiteSpeed → reenviar el sitemap en Search Console → controlar errores de rastreo durante 2 semanas.
- Tag `v1.0.0`; commit: `chore(release): publicación del rediseño`.

---

## 4. Plugins de terceros

| Plugin | Decisión | Motivo |
|---|---|---|
| Rank Math SEO | **Se mantiene** | Guarda los títulos y descripciones de todo el sitio, el sitemap y el schema. Activar su módulo de redirecciones para los cambios opcionales. |
| Complianz | **Se mantiene** | Cumplimiento RGPD/LSSI: banner, registro de consentimiento y documentos legales. Rehacerlo a mano no compensa el riesgo legal. |
| LiteSpeed Cache | **Se mantiene** | Hostinger corre sobre LiteSpeed; la caché del servidor es lo que más rendimiento da. |
| FluentSMTP | **Se mantiene** | Hace que el formulario propio llegue y no caiga en spam, con registro de envíos. |
| Kadence Security Basic | **Se mantiene** | Bloqueo de fuerza bruta y avisos de vulnerabilidades: seguridad que no conviene escribir a mano. |
| Hostinger Tools | Opcional | No suma al front; podés dejarlo para el modo mantenimiento durante la publicación. |
| Site Kit | **A decidir** | Opción A: quitarlo y cargar GA4 con Consent Mode v2 desde Complianz (más liviano y una sola fuente de verdad del consentimiento), verificando Search Console por DNS. Opción B: mantenerlo por el panel dentro de WordPress, a costa de más scripts en el admin. Recomiendo la A. |
| Spectra Legacy, Blocksy (tema + Companion) | **Se quitan** | Los reemplazan el tema y los patrones propios. |
| WPCode Lite | **Se quita** | Sus fragmentos pasan al tema o al plugin, versionados en Git. |
| OMGF | **Se quita** | Las fuentes van en local dentro del tema. |
| Fluent Forms | **Se quita** | Es un solo formulario de 4 campos; el propio es más liviano y no carga jQuery. Si preferís no mantener código de formularios, es el único de esta lista que tiene sentido conservar. |

---

## 5. Decisiones

Tomadas el 23/11/2026:

1. Paleta: **la de la maqueta** (bordó `#801C16`, rojo `#E02030` y sus grises, en modo claro y oscuro).
2. Cuerpo de las entradas: **una sans** para la lectura larga; Fira Code queda para la interfaz y los detalles. Fuente elegida en la fase 1: **Roboto 400** (la misma familia variable de los títulos, sin archivos extra). En modo oscuro el acento de texto pasa a `#EC3E48` para cumplir 4.5:1.
3. Correo de contacto: **juanpablo@tuprofesiononline.com** (también como destino del formulario).
4. Botón flotante de WhatsApp: **se mantiene** (en `tpo-core`).

Pendientes:

5. Staging en Hostinger: **el plan lo incluye** (comprobado el 23/11/2026). Se crea al empezar la fase 5, no antes.
6. Analytics: **se quita Site Kit; GA4 lo carga Complianz con consentimiento.** ID bueno: **G-47HFQ9NKXG** (propiedad 525753436, la que usa Site Kit). El origen de G-EQDN3BWDSD se revisa en la fase 5.
7. Formulario: **propio en `tpo-core`**; Fluent Forms se quita.
8. Los tres cambios opcionales de URL de la sección 6.
9. Materiales: capturas de los proyectos (ver la sección 7) y la bajada del blog.

---

## 6. Mapa de redirecciones

**Con el plan propuesto no cambia ninguna URL:** se conservan los permalinks `/%postname%/`, los slugs de páginas y entradas, `/category/…/`, `/tag/…/`, `/author/juanpablo/` y las rutas de las imágenes en `/wp-content/uploads/`.

Cambios **opcionales**, solo si los aprobás (301 desde el módulo de redirecciones de Rank Math):

| Origen | Destino | Motivo | Recomendación |
|---|---|---|---|
| `/pagina-web-profesional-2/` | `/tener-pagina-web-aunque-uses-redes-sociales/` | El slug "-2" no describe la entrada | Sí, conviene |
| `/politica-de-cookie/` | `/politica-de-cookies/` | Corrección de plural | Indiferente; si se cambia, actualizar la URL en Complianz |
| `/contactos/` | `/contacto/` | Convención habitual | No: poco beneficio y es la página con más enlaces internos |

Las 3 categorías vacías no tienen URL indexadas (no están en el sitemap); se pueden borrar sin redirección.

Además, después de publicar: redirigir las URL de adjuntos (`/?attachment_id=…` y páginas de adjunto) al archivo (Rank Math lo hace con "Redirect attachments") y revisar en Search Console cualquier 404 que aparezca.

---

## 7. Capturas de los proyectos

Las piden la sección Proyectos de Inicio y el carrusel de Sobre mí. Cada una es la **primera pantalla del sitio del cliente en escritorio (header + hero)**, tal como se ve al entrar.

- Tamaño: **1600 × 1000 px** (16:10), capturado a 1440 × 900 en Chrome y escalado.
- Formato: **WebP**, calidad ~80, menos de 150 KB.
- Carpeta: `Referencias/IMG/proyectos/`
- Nombre: `proyecto-<slug>.webp`

| Proyecto | Slug | Sitio |
|---|---|---|
| Urgencias de Baterías | `urgencias-de-baterias` | urgenciasdebaterias.com |
| Luengo Ambroggio Szechenyi | `luengo-ambroggio-szechenyi` | luengoambroggio.com.ar |
| Personae Legal | `personae-legal` | personaelegal.es |
| Claudio Reformas Home | `claudio-reformas-home` | claudioreformashome.es |
| Reformas Integrales NA | `reformas-integrales-na` | reformasintegralesna.com |
| Larry Reformas | `larry-reformas` | larryreformas.es |
| Seba's Carrocería y Pintura | `sebas-carroceria-y-pintura` | sebascarroceriaypintura.com |
| Bar Restaurante El Mirador | `bar-restaurante-el-mirador` | elmiradordeantequera.com |
| Abogada Marketinera (solo carrusel) | `abogada-marketinera` | falta la URL |
| Tu Profesión Online (solo carrusel) | `tu-profesion-online` | se captura al terminar el rediseño |

Texto alternativo: "Página de inicio de <cliente>, sitio web realizado por Tu Profesión Online".

**Estado (23/11/2026):** listas 6 capturas en WebP (`Referencias/IMG/proyectos/proyecto-*.webp`): Urgencias de Baterías, Luengo Ambroggio Szechenyi, Personae Legal, Reformas Integrales NA, Larry Reformas y Bar Restaurante El Mirador. Se lanza con esas 6. Claudio Reformas Home y Seba's Carrocería y Pintura no cargaban al capturarlas; Abogada Marketinera queda fuera hasta que su web esté terminada. Como los proyectos son un CPT, se suman después sin tocar código.

## 8. Avance (24/11/2026)

**Fases 0 a 4 terminadas en Local.**

- Páginas armadas con patrones: Inicio, Servicios, Web estratégica, Web con estructura, Sobre mí (terminal animada, foto, carrusel de proyectos) y Contactos.
- Formulario propio en `tpo-core` (bloque `tpo/formulario`): nonce, campo trampa, tiempo mínimo, límite de 3 envíos cada 10 minutos por conexión, copia en el CPT privado `tpo_consulta` y aviso a juanpablo@.
- Páginas legales con la plantilla "Página legal" y el menú `tpo/documentos-legales`. Contenido limpio de Spectra; el punto 7 de Privacidad se redactó con un texto estándar del RGPD **pendiente de revisión con el gestor**.
- Blog: bajada propuesta, tiempo de lectura (`tpo/tiempo-lectura`), índice lateral (`tpo/indice`, anclas automáticas en los h2) y barra de progreso.
- `tpo-core`: botón flotante de WhatsApp (solo menos de 1000 px), ProfessionalService sumado al grafo de Rank Math (`rank_math/json_ld`, solo portada; sin Rank Math se imprime aparte) y tamaños generados en WebP con el filtro nativo `image_editor_output_format` (se descarta LiteSpeed para esto).

**Pendientes para la fase 5:**

1. Excluir `/contactos/` de la caché de LiteSpeed (el nonce del formulario vence si la página queda cacheada).
2. SMTP con la casilla de Hostinger para que los avisos salgan con tu nombre y no caigan en spam.
3. Convertir a bloques nativos el contenido de Spectra de las entradas (títulos `uagb/advanced-heading`, imágenes `uagb/image`).
4. Verificar en staging que el grafo de Rank Math tenga un solo Organization/Person y el ProfessionalService (Prueba de resultados enriquecidos de Google), y desactivar los fragmentos de WPCode MetaDescrpcion, SchemaServiciosWeb, BotondeWhatsApp e ImgWebp.
5. Sumar a la Política de privacidad el guardado de consultas del formulario y revisar la de cookies con Complianz.
6. Decidir el cambio de URL de `/pagina-web-profesional-2/` (sección 6).

### Auditoría de calidad (objetivo: 100 en Accesibilidad, Prácticas y SEO; 95+ en Rendimiento móvil)

**Hecho en Local (24/11):** axe-core (WCAG 2.2 AA) sin errores en las 9 plantillas, modo oscuro y claro: pasos del proceso sin opacidad parcial, números de los filtros con contraste, puntos del carrusel con área táctil de 24 px, WhatsApp dentro de una región, navegación de entradas sin landmark duplicado. Rendimiento: hero visible desde el primer pintado (LCP), fuentes precargadas, CSS en línea (cero hojas que bloqueen), sin emojis de WordPress.

**Se mide de verdad recién en staging/producción** (Local no sirve para Rendimiento: sin caché, sin HTTPS, servidor lento en Windows, sesión iniciada y extensiones):

1. Lighthouse móvil en ventana de incógnito (sin extensiones ni sesión) en Inicio, Servicios, Sobre mí, Contactos, Blog y una entrada.
2. HTTPS forzado y sin contenido mixto (Prácticas recomendadas).
3. LiteSpeed Cache: caché de página, CSS/JS sin combinar (ya va en línea), sin "lazy load" de LiteSpeed sobre imágenes del primer pantallazo; excluir `/contactos/`.
4. Rank Math: meta description en todas las páginas (en Local falta porque no está instalado: SEO 92).
5. Foto de Inicio (`Juan-Pablo-Disenador-web-freelance…webp`, 412 px de ancho): subir una versión de al menos 840 px para que no la marque como baja resolución.
6. Search Console y PageSpeed Insights (datos de campo) a las 4 semanas de publicar.

### Fase 5 en curso (24/11)

- Staging creado en `staging.tuprofesiononline.com`. El DNS del dominio está en **Cloudflare**: se agregó a mano el registro A `staging` apuntando al servidor de Hostinger (solo DNS, nube gris; ya borrado). Al publicar hay **dos cachés** (Cloudflare y LiteSpeed): excluir `/contactos/` en ambas.
- En staging: tema `tpo` y plugin `tpo-core` instalados; 6 proyectos cargados; páginas legales limpias con plantilla legal; las 11 entradas con bloques de Spectra pasadas a bloques nativos (mismo texto, verificado por largo; los dos contenedores de llamada pasaron a `tpo-cta-interna` y el botón con `#` apunta a `/contactos/`).
- **Antes de publicar:** desmarcar Ajustes → Lectura → "Disuadir a los motores de búsqueda" (se marcó en staging).
- Si se cambia la contraseña de WordPress en staging, al publicar pasa a ser la del sitio en vivo.

### Publicado (25/11/2026)

- Staging publicado. Verificado en vivo: indexable, canonical en todas las páginas, tema nuevo sin restos de Spectra/Blocksy, un solo grafo de Rank Math con ProfessionalService en la portada, GA4 G-47HFQ9NKXG bloqueado hasta el consentimiento, 404 correcto y 301 de `/pagina-web-profesional-2/` a `/tener-pagina-web-aunque-uses-redes-sociales/`.
- `tpo-core` 0.2.0: la página con el formulario no se cachea (API de LiteSpeed + DONOTCACHEPAGE). Cloudflare no cachea HTML (DYNAMIC).
- Pendiente: `robots.txt` apunta a `wp-sitemap.xml`; cambiar a `sitemap_index.xml` de Rank Math. Enviar el sitemap en Search Console. Borrar el staging y el registro DNS `staging` en Cloudflare. Revisar la política de privacidad con el gestor.

### Después de publicar (25/11/2026)

- Menú de celular: se recortaba al alto del header después de hacer scroll. El `backdrop-filter` del header convertía el overlay fijo del menú en relativo al header. Se pasó el desenfoque a `.tpo-header::before`.
- Samsung: el navegador oscurecía el modo claro por su cuenta. Se resolvió con `html { color-scheme: only light }`; el modo oscuro declara `color-scheme: dark`.
- Paginación del blog en fila, con espacio entre botones.
- `screenshot.png` (1200×900) para la vista previa del tema en Apariencia → Temas.
- `tpo-core` 0.3.0:
  - página **Ajustes → TPO Core** (Settings API) con correo de consultas, límite de envíos, WhatsApp (número y botón flotante) y datos del negocio para el schema;
  - los valores por defecto son genéricos, así que el plugin se puede reutilizar en otros sitios;
  - `uninstall.php` borra solo los ajustes y conserva consultas y proyectos;
  - `readme.txt` con descripción y historial.
- Pendiente y opcional:
  - el número de WhatsApp sigue fijo en el header, el footer y algunos patrones del tema; se puede leer de `tpo_core_url_whatsapp()` con el número actual de respaldo;
  - un sitio multilingüe con TranslatePress (ES/EN) y selector en el header;
  - activar la caché de objetos de Hostinger;
  - revisar Search Console en unos días.

