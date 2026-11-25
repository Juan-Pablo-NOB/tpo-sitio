=== TPO Core ===
Contributors: juanpablorighi
Tags: portfolio, contact form, whatsapp, schema, blocks
Requires at least: 6.7
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 0.3.0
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

= 0.3.0 =
* Página Ajustes → TPO Core: correo de consultas, límite de envíos, WhatsApp y datos del negocio.
* uninstall.php borra los ajustes al desinstalar.

= 0.2.0 =
* Formulario de contacto, botón de WhatsApp, datos estructurados, WebP y limpieza de emojis.

= 0.1.0 =
* Tipo de contenido Proyectos y bloque de proyectos.
