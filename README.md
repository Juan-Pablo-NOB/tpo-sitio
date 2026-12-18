# tpo-sitio

Tema de bloques y plugin propios de [tuprofesiononline.com](https://tuprofesiononline.com), hechos con código y sin constructores visuales. Reemplazan al sitio anterior, armado con Blocksy y Spectra. En producción desde el 25/11/2026, en Hostinger.

| | Móvil | Escritorio |
|---|---|---|
| PageSpeed (Rendimiento / Accesibilidad / Prácticas / SEO) | 98 / 100 / 100 / 100 | 100 / 100 / 100 / 100 |

## Estructura

```
themes/tpo/          Tema de bloques (presentación)
  theme.json         Paleta, tipografías locales, tamaños fluidos, layout y estilos por bloque
  templates/ parts/  Plantillas HTML de bloques (portada, blog, entrada, legales, 404…)
  patterns/          Una sección por patrón, con textos traducibles
  blocks/            Bloques del tema sin compilación (block.json + render.php)
  inc/               Lógica de presentación (anclas del índice, tiempo de lectura)
  assets/            CSS, JS sin dependencias y fuentes woff2 locales
plugins/tpo-core/    Plugin de funcionalidad (sobrevive a un cambio de tema)
  includes/          Ajustes, proyectos, formulario, WhatsApp, schema, imágenes, rendimiento
  src/               Bloques dinámicos con @wordpress/scripts (proyectos, formulario)
plugins/tpo-estadisticas/  Plugin de estadísticas sin cookies para el escritorio (ver su README)
docs/plan.md         Diagnóstico del sitio anterior, plan por fases, decisiones y avance
dist/                Zips para subir (no se versionan)
```

**Regla de diseño:** el tema solo presenta y el plugin guarda la funcionalidad. Si se cambia de tema, el sitio se ve distinto pero no pierde proyectos, consultas ni formularios.

## Qué hace cada parte

**Tema `tpo`**
- Modo claro y oscuro sin parpadeo: un script en línea en el `<head>` aplica el modo antes del primer pintado.
- Header fijo con menú móvil en overlay. Índice de contenidos y barra de progreso en las entradas.
- Bloques propios: selector de modo, globo, ilustraciones SVG animadas, navegación legal, índice y tiempo de lectura.
- Animaciones solo con CSS y `transform`, que respetan `prefers-reduced-motion` y no retrasan el LCP.

**Plugin `tpo-core`** (ver `plugins/tpo-core/readme.txt`)
- CPT `tpo_proyecto` con taxonomía de sectores, y bloque dinámico en tres estilos: lista, logos y carrusel accesible. Cada proyecto enlaza a su sitio y, si lo tiene, a su caso de estudio.
- Formulario de contacto propio:
  - guarda cada consulta como entrada privada de solo lectura y avisa por correo;
  - se protege con nonce, campo trampa, tiempo mínimo y límite de envíos por persona;
  - la página que lo contiene queda fuera de la caché.
- Página **Ajustes → TPO Core** (Settings API) con correo, límite de envíos, WhatsApp y datos del negocio.
- Schema `ProfessionalService` integrado en el grafo de Rank Math.
- Imágenes subidas convertidas a WebP. Se quitan los scripts de emojis.

**Plugin `tpo-estadisticas`** (ver [`plugins/tpo-estadisticas/README.md`](plugins/tpo-estadisticas/README.md))
- Analítica sin cookies en el escritorio de WordPress: contactos por WhatsApp, llamadas y formularios, botones por página, origen de las visitas, lectura y tiempo en la página.
- Endpoint REST propio, tabla personalizada, panel con gráficos, exportación CSV y PDF e informe mensual por email.

## Otro proyecto completo

[**urgencias-de-baterias**](https://github.com/Juan-Pablo-NOB/urgencias-de-baterias): rediseño y migración de [urgenciasdebaterias.com](https://urgenciasdebaterias.com), un servicio de baterías a domicilio en Rosario. Estudio de palabras clave, arquitectura de SEO local con una página por servicio y por localidad, tema de bloques y plugin propios sin plugins de terceros, y PageSpeed 100 en celular y computadora. Caso de estudio: [tuprofesiononline.com/caso-de-estudio-urgencias-de-baterias](https://tuprofesiononline.com/caso-de-estudio-urgencias-de-baterias/).

## Estándares

- WordPress Coding Standards, prefijo `tpo_` y text domains `tpo` y `tpo-core`.
- Seguridad: entradas sanitizadas, salidas escapadas, nonces y `current_user_can`.
- Accesibilidad WCAG 2.2 AA, auditada con axe y Lighthouse.
- Requisitos: WordPress 6.7 o superior, PHP 8.1 o superior.

## Desarrollo local

1. Entorno en Local (LocalWP), sitio `tuprofesinonline`. El tema y el plugin se enlazan a `wp-content` con uniones de carpeta (`mklink /J`), así que se edita directamente en este repo.
2. Para compilar los bloques del plugin:
   ```bash
   cd plugins/tpo-core
   npm install
   npm run build
   ```
3. Los commits siguen Conventional Commits en español.

## Publicar

1. Generar `dist/tpo.zip` y `dist/tpo-core.zip`. El zip del plugin lleva `build/`, `includes/`, `assets/`, `languages/`, `readme.txt` y `uninstall.php`, sin `src/` ni `node_modules/`.
2. En WordPress, ir a **Apariencia → Temas → Subir tema** o **Plugins → Subir plugin**, y elegir **Reemplazar el actual**.
3. Purgar LiteSpeed y Cloudflare.

Los cambios grandes se prueban primero en el staging de Hostinger.
