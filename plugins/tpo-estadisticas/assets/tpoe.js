/**
 * TPO Estadísticas: medición en el navegador.
 *
 * Sin cookies ni almacenamiento en el dispositivo: cada evento se envía al servidor
 * y allí solo se suma a un total del día. No se envía nada que identifique a la persona.
 */
( function () {
	'use strict';

	var datos = window.tpoeDatos;

	// Sin datos, sin envío posible o en navegadores automatizados: no se mide.
	if ( ! datos || ! datos.url || ! window.URLSearchParams || navigator.webdriver ) {
		return;
	}

	var activa = function ( metrica ) {
		return datos.metricas.indexOf( metrica ) !== -1;
	};

	// 1 = celular o tablet en vertical, 0 = computadora.
	var movil = window.matchMedia && window.matchMedia( '(max-width: 820px), (pointer: coarse) and (max-width: 1024px)' ).matches ? 1 : 0;

	/**
	 * Envía un evento. sendBeacon llega aunque la persona se vaya de la página.
	 *
	 * @param {string} tipo    Tipo de evento.
	 * @param {string} detalle Detalle opcional.
	 * @param {Object} extra   Campos adicionales.
	 */
	var enviar = function ( tipo, detalle, extra ) {
		try {
			var cuerpo = new URLSearchParams( {
				t: tipo,
				d: detalle || '',
				p: String( datos.id || 0 ),
				r: window.location.pathname,
				m: String( movil )
			} );

			if ( extra ) {
				Object.keys( extra ).forEach( function ( clave ) {
					cuerpo.set( clave, extra[ clave ] );
				} );
			}

			if ( navigator.sendBeacon && navigator.sendBeacon( datos.url, cuerpo ) ) {
				return;
			}

			window.fetch( datos.url, { method: 'POST', body: cuerpo, keepalive: true, credentials: 'omit' } );
		} catch ( e ) {
			// La medición nunca debe romper la página.
		}
	};

	/* ---------- Visita, origen, campaña y 404 ---------- */

	if ( datos.es404 ) {
		if ( activa( 'error404' ) ) {
			enviar( '404' );
		}
	} else {
		if ( activa( 'vistas' ) ) {
			enviar( 'vista' );
		}

		// Es una entrada al sitio si llega desde otra web o sin página anterior.
		var anterior = '';
		try {
			anterior = document.referrer ? new URL( document.referrer ).hostname : '';
		} catch ( e ) {
			anterior = '';
		}

		if ( anterior !== window.location.hostname ) {
			if ( activa( 'origen' ) ) {
				enviar( 'entrada', '', { o: anterior } );
			}

			if ( activa( 'campanias' ) ) {
				var parametros = new URLSearchParams( window.location.search );
				var campania = [ 'utm_source', 'utm_medium', 'utm_campaign' ]
					.map( function ( p ) {
						return ( parametros.get( p ) || '' ).trim();
					} )
					.filter( Boolean )
					.join( ' / ' );

				if ( campania ) {
					enviar( 'campania', campania );
				}
			}
		}
	}

	/* ---------- Clics ---------- */

	var redes = [
		[ 'instagram', /(^|\.)instagram\.com$/ ],
		[ 'facebook', /(^|\.)(facebook\.com|fb\.com|fb\.me)$/ ],
		[ 'linkedin', /(^|\.)(linkedin\.com|lnkd\.in)$/ ],
		[ 'tiktok', /(^|\.)tiktok\.com$/ ],
		[ 'youtube', /(^|\.)(youtube\.com|youtu\.be)$/ ],
		[ 'x', /(^|\.)(x\.com|twitter\.com)$/ ],
		[ 'threads', /(^|\.)threads\.net$/ ],
		[ 'pinterest', /(^|\.)pinterest\.[a-z.]+$/ ]
	];

	var descargas = /\.(pdf|docx?|xlsx?|pptx?|odt|ods|zip|rar|7z|epub|csv|txt|mp3|mp4)$/i;

	var sitio = window.location.hostname.replace( /^www\./, '' );

	/**
	 * Decodifica sin romperse con caracteres mal codificados.
	 *
	 * @param {string} texto Texto codificado.
	 * @return {string}
	 */
	var decodificar = function ( texto ) {
		try {
			return decodeURIComponent( texto );
		} catch ( e ) {
			return texto;
		}
	};

	/**
	 * Texto de un botón como lo guarda el servidor al buscarlos (tpoe_normalizar_texto).
	 *
	 * @param {Element} elemento Botón.
	 * @return {string}
	 */
	var textoBoton = function ( elemento ) {
		var limpiar = function ( valor ) {
			// Igual que en el servidor: sin espacios de más ni el aviso de «pestaña nueva».
			return ( valor || '' ).replace( /\s+/g, ' ' ).trim().replace( /\s*\(se abre[^)]*\)$/i, '' ).trim();
		};
		var texto = limpiar( elemento.textContent );
		if ( ! texto ) {
			texto = limpiar( elemento.getAttribute( 'aria-label' ) );
		}
		return texto.slice( 0, 100 );
	};

	/**
	 * Destino de un botón como lo guarda el servidor (tpoe_normalizar_enlace).
	 *
	 * @param {Element} elemento Botón.
	 * @return {string}
	 */
	var destinoBoton = function ( elemento ) {
		var href = elemento.tagName === 'A' ? ( elemento.getAttribute( 'href' ) || '' ).trim() : '';
		if ( ! href || href === '#' ) {
			return '';
		}

		var tel = /^tel:(.*)$/i.exec( href );
		if ( tel ) {
			return 'tel:' + decodificar( tel[ 1 ] ).replace( /[^0-9+]/g, '' );
		}
		var correo = /^mailto:([^?]*)/i.exec( href );
		if ( correo ) {
			return 'mailto:' + decodificar( correo[ 1 ] ).trim().toLowerCase();
		}
		if ( /^whatsapp:/i.test( href ) ) {
			return 'whatsapp';
		}

		var url;
		try {
			url = new URL( elemento.href );
		} catch ( e ) {
			return '';
		}

		var host = url.hostname.replace( /^www\./, '' );
		var ruta = decodificar( url.pathname ) || '/';
		if ( ruta.length > 1 ) {
			ruta = ruta.replace( /\/+$/, '' ) || '/';
		}

		return ( ( host === sitio ? '' : host ) + ruta + ( url.hash ? decodificar( url.hash ) : '' ) ).slice( 0, 200 );
	};

	/**
	 * ¿Está el elemento dentro de algo fijo en la pantalla (un botón flotante)?
	 *
	 * @param {Element} elemento Elemento clicado.
	 * @return {boolean}
	 */
	var esFlotante = function ( elemento ) {
		if ( datos.flotante ) {
			try {
				return !! elemento.closest( datos.flotante );
			} catch ( e ) {
				// Selector inválido en los ajustes: se usa la detección automática.
			}
		}

		for ( var nodo = elemento; nodo && nodo !== document.body; nodo = nodo.parentElement ) {
			if ( window.getComputedStyle( nodo ).position === 'fixed' ) {
				return true;
			}
		}

		return false;
	};

	/**
	 * Tipo de mapa según el enlace, o cadena vacía si no es un mapa.
	 *
	 * @param {URL} url Enlace.
	 * @return {string}
	 */
	var tipoMapa = function ( url ) {
		var host = url.hostname.replace( /^www\./, '' );

		if ( /^maps\.app\.goo\.gl$|^maps\.google\./.test( host ) || ( /(^|\.)google\.[a-z.]+$/.test( host ) && url.pathname.indexOf( '/maps' ) === 0 ) || ( host === 'goo.gl' && url.pathname.indexOf( '/maps' ) === 0 ) ) {
			return 'google';
		}
		if ( host === 'maps.apple.com' ) {
			return 'apple';
		}
		if ( /(^|\.)waze\.com$/.test( host ) ) {
			return 'waze';
		}

		return '';
	};

	/**
	 * Dónde está el botón de WhatsApp: flotante, cabecera, pie o contenido.
	 *
	 * @param {Element} enlace Enlace.
	 * @return {string}
	 */
	var lugarWhatsapp = function ( enlace ) {
		if ( esFlotante( enlace ) ) {
			return 'flotante';
		}
		if ( enlace.closest( 'header' ) ) {
			return 'cabecera';
		}
		return enlace.closest( 'footer' ) ? 'pie' : 'contenido';
	};

	var alHacerClic = function ( evento ) {
		// Solo clic principal o rueda (abrir en pestaña nueva).
		if ( evento.type === 'auxclick' && evento.button !== 1 ) {
			return;
		}

		var objetivo = evento.target instanceof Element ? evento.target : null;
		if ( ! objetivo ) {
			return;
		}

		// Botones elegidos: atributo data-tpoe, botones marcados en los ajustes o selectores CSS.
		if ( activa( 'botones' ) ) {
			var marcado = objetivo.closest( '[data-tpoe]' );
			var boton = objetivo.closest( 'a, button' );
			var elegido = null;

			if ( ! marcado && boton && datos.elegidos && datos.elegidos.length ) {
				var texto = textoBoton( boton );
				var destino = destinoBoton( boton );
				datos.elegidos.some( function ( item ) {
					if ( item.t === texto && item.e === destino ) {
						elegido = item;
						return true;
					}
					return false;
				} );
			}

			if ( marcado ) {
				enviar( 'boton', marcado.getAttribute( 'data-tpoe' ) );
			} else if ( elegido ) {
				enviar( 'boton', elegido.t );
			} else {
				( datos.botones || [] ).some( function ( boton ) {
					try {
						if ( objetivo.closest( boton.selector ) ) {
							enviar( 'boton', boton.nombre );
							return true;
						}
					} catch ( e ) {
						// Selector inválido: se ignora esa línea.
					}
					return false;
				} );
			}
		}

		var enlace = objetivo.closest( 'a[href]' );
		if ( ! enlace ) {
			return;
		}

		var href = enlace.getAttribute( 'href' ) || '';
		var protocolo = href.split( ':' )[ 0 ].toLowerCase();

		if ( protocolo === 'tel' ) {
			if ( activa( 'llamar' ) ) {
				enviar( 'llamar', decodeURIComponent( href.slice( 4 ) ) );
			}
			return;
		}

		if ( protocolo === 'mailto' ) {
			if ( activa( 'email' ) ) {
				enviar( 'email', decodeURIComponent( href.slice( 7 ).split( '?' )[ 0 ] ) );
			}
			return;
		}

		if ( protocolo === 'whatsapp' ) {
			if ( activa( 'whatsapp' ) ) {
				enviar( 'whatsapp', lugarWhatsapp( enlace ) );
			}
			return;
		}

		var url;
		try {
			url = new URL( enlace.href );
		} catch ( e ) {
			return;
		}

		var host = url.hostname.replace( /^www\./, '' );

		if ( /^(wa\.me|api\.whatsapp\.com|web\.whatsapp\.com|chat\.whatsapp\.com)$/.test( host ) ) {
			if ( activa( 'whatsapp' ) ) {
				enviar( 'whatsapp', lugarWhatsapp( enlace ) );
			}
			return;
		}

		var mapa = tipoMapa( url );
		if ( mapa ) {
			if ( activa( 'mapas' ) ) {
				enviar( 'mapa', mapa );
			}
			return;
		}

		for ( var i = 0; i < redes.length; i++ ) {
			if ( redes[ i ][ 1 ].test( host ) ) {
				if ( activa( 'redes' ) ) {
					enviar( 'red', redes[ i ][ 0 ] );
				}
				return;
			}
		}

		if ( activa( 'descargas' ) && ( enlace.hasAttribute( 'download' ) || descargas.test( url.pathname ) ) ) {
			enviar( 'descarga', decodeURIComponent( url.pathname.split( '/' ).pop() || '' ) );
			return;
		}

		// Enlaces a otras webs: solo el dominio de destino.
		if ( activa( 'salidas' ) && /^https?:$/.test( url.protocol ) && host !== sitio && host.slice( -sitio.length - 1 ) !== '.' + sitio ) {
			enviar( 'salida', host );
		}
	};

	document.addEventListener( 'click', alHacerClic, true );
	document.addEventListener( 'auxclick', alHacerClic, true );

	/* ---------- Copian el teléfono o el correo ---------- */

	if ( activa( 'copias' ) ) {
		var copiado = { telefono: false, email: false };

		document.addEventListener( 'copy', function () {
			var texto = '';
			try {
				texto = String( window.getSelection() ).trim();
			} catch ( e ) {
				return;
			}

			// Solo se mira qué tipo de dato es; el texto copiado no se envía.
			var tipo = '';
			if ( /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test( texto ) ) {
				tipo = 'email';
			} else if ( texto.length <= 30 && /^[+()\d\s.\-]+$/.test( texto ) && texto.replace( /\D/g, '' ).length >= 7 ) {
				tipo = 'telefono';
			}

			// Una vez por página y tipo: copiar varias veces seguidas no suma de más.
			if ( tipo && ! copiado[ tipo ] ) {
				copiado[ tipo ] = true;
				enviar( 'copia', tipo );
			}
		} );
	}

	/* ---------- Formularios abandonados ---------- */

	if ( activa( 'formularios' ) ) {
		var empezados = [];
		var enviados = [];

		// Los buscadores no son formularios de contacto.
		var esBuscador = function ( formulario ) {
			return formulario.getAttribute( 'role' ) === 'search' || !! formulario.querySelector( 'input[type="search"], input[name="s"]' );
		};

		var nombreFormulario = function ( formulario ) {
			return formulario.getAttribute( 'data-tpoe-form' ) || formulario.id || formulario.getAttribute( 'name' ) || formulario.getAttribute( 'aria-label' ) || 'formulario';
		};

		document.addEventListener( 'focusin', function ( evento ) {
			var campo = evento.target;
			if ( ! ( campo instanceof Element ) || ! campo.matches( 'input, textarea, select' ) || campo.matches( '[type="hidden"], [type="submit"], [type="button"]' ) ) {
				return;
			}

			var formulario = campo.form;
			if ( formulario && ! esBuscador( formulario ) && empezados.indexOf( formulario ) === -1 ) {
				empezados.push( formulario );
			}
		} );

		document.addEventListener( 'submit', function ( evento ) {
			if ( enviados.indexOf( evento.target ) === -1 ) {
				enviados.push( evento.target );
			}
		}, true );

		window.addEventListener( 'pagehide', function () {
			empezados.forEach( function ( formulario ) {
				if ( enviados.indexOf( formulario ) === -1 ) {
					enviar( 'form_abandono', nombreFormulario( formulario ) );
				}
			} );
			// Si la página vuelve desde la caché del navegador, no se cuenta dos veces.
			empezados = [];
		} );
	}

	/* ---------- Tiempo en la página ---------- */

	if ( activa( 'tiempo' ) && ! datos.es404 ) {
		var visible = 0;
		var desde = document.visibilityState === 'visible' ? Date.now() : 0;
		var tiempoEnviado = false;

		var tramo = function ( segundos ) {
			if ( segundos < 10 ) {
				return '0-10';
			}
			if ( segundos < 30 ) {
				return '10-30';
			}
			if ( segundos < 60 ) {
				return '30-60';
			}
			if ( segundos < 180 ) {
				return '60-180';
			}
			return segundos < 600 ? '180-600' : '600+';
		};

		// Se cuenta solo el tiempo con la pestaña a la vista. Se envía al ocultarla por primera vez
		// (cambiar de pestaña, cerrar o irse): es el momento más fiable, también en el celular.
		var alOcultar = function () {
			if ( desde ) {
				visible += Date.now() - desde;
				desde = 0;
			}
			if ( ! tiempoEnviado ) {
				tiempoEnviado = true;
				enviar( 'tiempo', tramo( Math.round( visible / 1000 ) ) );
			}
		};

		document.addEventListener( 'visibilitychange', function () {
			if ( document.visibilityState === 'hidden' ) {
				alOcultar();
			} else if ( ! desde ) {
				desde = Date.now();
			}
		} );
		window.addEventListener( 'pagehide', alOcultar );
	}

	/* ---------- Lectura ---------- */

	if ( activa( 'lectura' ) && ! datos.es404 ) {
		var marcas = { 50: false, 100: false };
		var pendiente = false;

		var medir = function () {
			pendiente = false;

			var alto = document.documentElement.scrollHeight;
			var visto = window.scrollY + window.innerHeight;

			// En páginas muy cortas no tiene sentido medir hasta dónde leen.
			if ( alto <= window.innerHeight * 1.5 ) {
				return;
			}

			if ( ! marcas[ 50 ] && visto >= alto * 0.5 ) {
				marcas[ 50 ] = true;
				enviar( 'lectura', '50' );
			}

			if ( ! marcas[ 100 ] && visto >= alto * 0.9 ) {
				marcas[ 100 ] = true;
				enviar( 'lectura', '100' );
				window.removeEventListener( 'scroll', alDesplazar );
			}
		};

		var alDesplazar = function () {
			if ( ! pendiente ) {
				pendiente = true;
				window.requestAnimationFrame( medir );
			}
		};

		window.addEventListener( 'scroll', alDesplazar, { passive: true } );
	}
}() );
