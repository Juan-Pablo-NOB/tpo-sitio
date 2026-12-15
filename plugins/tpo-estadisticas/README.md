# TPO Estadísticas

Plugin de WordPress que muestra en el escritorio lo que una web le trae a un negocio: contactos, visitas y lectura. **Sin cookies y sin datos personales**: solo se guardan totales por día.

Lo desarrollé para [tuprofesiononline.com](https://tuprofesiononline.com) y para los sitios de mis clientes, profesionales que necesitan ver de forma simple si su web genera consultas, sin entrar en Google Analytics.

## Qué mide

| Grupo | Métricas |
|---|---|
| Contactos | Clics en WhatsApp (botón flotante y enlaces del texto, por separado), llamadas, email, formularios enviados y abandonados, botones elegidos, personas que copian el teléfono o el correo, redes sociales, «Cómo llegar» y descargas |
| Visitas | Páginas vistas, visitas, de dónde llegan (buscadores, redes, asistentes de IA, otras webs), campañas con `utm`, celular o computadora, país (con Cloudflare), enlaces a otras webs y páginas 404 |
| Lectura | Qué porcentaje llega a la mitad y al final de cada página, y cuánto tiempo se quedan (por tramos, con la pestaña a la vista) |
| Estado del sitio | Actualizaciones pendientes, versión de PHP, HTTPS, visibilidad en buscadores, última copia de seguridad y entradas publicadas |

De cada contacto se registra en qué página ocurrió, el día, la hora y el dispositivo. Así se ve qué páginas generan consultas y en qué momentos llegan.

## Qué ve el cliente

- **Recuadro en el Escritorio** con el mes en curso comparado con los mismos días del mes anterior.
- **Menú «Estadísticas»** con cinco pestañas (Resumen, Contactos, Visitas, Lectura y Estado del sitio), filtro de fechas y comparación con el período anterior.
- **Gráficos de barras hechos con HTML y CSS**, accesibles y sin librerías.
- **Exportación** a Excel (CSV) y a PDF (informe A4 listo para imprimir).
- **Informe mensual por email** automático, con el logo y los colores de la marca, tortas y barras, y botón de prueba.

Cada sitio se configura en Ajustes → TPO Estadísticas: qué medir, qué botones seguir (el plugin los busca en cada página y se eligen con casillas), qué roles no se cuentan, quién ve el panel y cuántos meses se guardan los datos.

## Cómo está hecho

| Parte | Tecnología | Archivo |
|---|---|---|
| Medición en el navegador | JavaScript sin dependencias (`sendBeacon`, delegación de eventos) | `assets/tpoe.js` |
| Recepción de eventos | Ruta REST propia `POST /wp-json/tpoe/v1/evento` | `includes/rest.php` |
| Almacenamiento | Tabla propia agregada, creada con `dbDelta` y versionada | `includes/instalacion.php`, `includes/registro.php` |
| Formularios enviados | Hooks del servidor de 8 plugins de formularios | `includes/formularios.php` |
| Panel y recuadro | Páginas del escritorio con PHP y CSS | `includes/panel.php`, `assets/panel.css` |
| Exportaciones | CSV con `fputcsv` e informe imprimible | `includes/panel.php`, `includes/imprimir.php` |
| Tareas programadas | WP-Cron: limpieza diaria e informe mensual | `includes/limpieza.php`, `includes/informe.php` |
| Ajustes | Settings API | `includes/ajustes.php` |
| Botones por página | Revisión de las páginas publicadas con `wp_remote_get` y `DOMDocument` | `includes/botones.php` |
| Gráficos del informe | Barras con tablas HTML y tortas PNG dibujadas con GD | `includes/graficos.php`, `includes/informe.php` |

### Decisiones de diseño

- **Totales, no visitas sueltas.** Cada evento suma 1 a una fila por combinación de día, hora, tipo, detalle, página, dispositivo y país, con `INSERT … ON DUPLICATE KEY UPDATE`. La tabla crece poco y las consultas del panel son rápidas.
- **Medición en el navegador.** Así funciona aunque las páginas estén en caché (LiteSpeed, Cloudflare). El script queda fuera de los optimizadores que retrasan el JavaScript, para no perder visitas.
- **Gráficos que se ven en cualquier correo.** Los programas de correo no ejecutan JavaScript ni muestran SVG: las barras son tablas HTML y las tortas, imágenes PNG con nombre imposible de adivinar.
- **Formularios en el servidor.** Se cuentan cuando el plugin de formularios confirma el envío: no cuentan los intentos con errores y no se pueden falsear desde el navegador.

## Seguridad y privacidad

- La ruta REST es pública a propósito (la usan visitantes sin sesión), pero su `permission_callback` exige que la petición venga del propio sitio, descarta robots y aplica un límite por minuto. Cada dato se valida contra una lista cerrada.
- Sin cookies ni almacenamiento en el dispositivo. No se guarda la IP: el límite por minuto usa un resumen cifrado que se descarta al minuto.
- Todas las consultas propias usan `$wpdb->prepare()`, las entradas se limpian y las salidas se escapan.
- Las acciones del escritorio verifican nonce y permisos.
- El CSV está protegido contra inyección de fórmulas.
- `uninstall.php` borra la tabla, los ajustes y las tareas programadas.

## Requisitos

- WordPress 6.4 o superior
- PHP 8.0 o superior

## Calidad del código

El código cumple los **WordPress Coding Standards** y la compatibilidad con PHP, revisados con PHPCS. Las reglas están en `phpcs.xml.dist`, en la raíz del repositorio:

```bash
composer install
composer run revisar
```

## Instalación

1. Comprimir la carpeta `tpo-estadisticas` en un zip.
2. En WordPress: Plugins → Añadir nuevo → Subir plugin, y activarlo.
3. Revisar Ajustes → TPO Estadísticas.

## Autor

Juan Pablo Righi · [Tu Profesión Online](https://tuprofesiononline.com)

Licencia GPL-2.0 o posterior.
