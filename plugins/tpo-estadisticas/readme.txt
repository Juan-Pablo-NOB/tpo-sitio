=== TPO Estadísticas ===
Contributors: juanpablorighi
Tags: estadísticas, analítica, contactos, whatsapp, sin cookies
Requires at least: 6.4
Tested up to: 6.9
Requires PHP: 8.0
Stable tag: 0.3.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Estadísticas simples en el escritorio de WordPress: llamadas, WhatsApp, formularios, visitas y más. Sin cookies.

== Description ==

Muestra en el escritorio de WordPress lo que la web le trae al negocio:

* Contactos: clics en llamar, WhatsApp (botón flotante y enlaces), email, formularios enviados y abandonados, botones elegidos, redes sociales, «Cómo llegar» y descargas.
* Visitas: páginas vistas, de dónde llegan (buscadores, redes, asistentes de IA, otras webs), campañas con etiquetas utm, celular o computadora, país (con Cloudflare) y páginas no encontradas.
* Lectura: qué porcentaje llega a la mitad y al final de cada página.
* Estado del sitio: actualizaciones, PHP, HTTPS, visibilidad en buscadores, copias de seguridad y entradas publicadas.
* Recuadro en el Escritorio, panel con gráficos y filtro de fechas, exportación a CSV y a PDF, e informe mensual por email.

= Privacidad =

No usa cookies ni guarda nada en el dispositivo de quien visita. No guarda direcciones IP ni datos personales: cada evento se suma a un total por día. Para limitar abusos se usa un resumen cifrado de la conexión que se descarta al minuto.

= Formularios compatibles =

TPO Core, Fluent Forms, Contact Form 7, WPForms, Gravity Forms, Elementor Pro, Formidable Forms y Ninja Forms.

== Installation ==

1. Subí el zip desde Plugins → Añadir nuevo → Subir plugin y activalo.
2. Revisá Ajustes → TPO Estadísticas.
3. Las estadísticas aparecen en el menú «Estadísticas» y en el Escritorio.

== Changelog ==

= 0.3.1 =
* El script de medición queda fuera de las optimizaciones de LiteSpeed Cache, Cloudflare Rocket Loader y similares: si se retrasa hasta que la persona interactúa, las visitas que no tocan la página no se cuentan.

= 0.3.0 =
* Botón «Descargar PDF»: informe del período listo para guardar como PDF o imprimir (hoja A4, con los colores de la marca, sin menús del escritorio).

= 0.2.0 =
* Gráficos nuevos: eje vertical con escala y líneas guía, nombre de lo que se mide, valor sobre cada barra y resumen (total, promedio por día y punto más alto). El texto ya no se agranda ni se deforma con el ancho de la pantalla.
* Panel con los colores de Tu Profesión Online: pestañas, tarjetas, rankings, botones y recuadro del Escritorio.
* Aviso claro cuando un gráfico todavía no tiene datos.

= 0.1.1 =
* La dirección de envío es relativa: mide aunque la página se abra por https y el sitio esté configurado en http (o al revés).
* Las casillas de los ajustes se muestran una debajo de otra.

= 0.1.0 =
* Primera versión: registro de contactos, visitas y lectura; panel, recuadro del Escritorio, exportación CSV, estado del sitio e informe mensual.
