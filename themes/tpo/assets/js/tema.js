/**
 * Interacciones del tema: botón de modo claro/oscuro y header al hacer scroll.
 * Se carga diferido en el pie, sin dependencias.
 */
( function () {
	const raiz = document.documentElement;
	const CLAVE = 'tpo-modo';

	/** Actualiza el texto accesible de los botones según el modo actual. */
	function actualizarBotones() {
		const oscuro = raiz.dataset.theme !== 'light';
		document.querySelectorAll( '.tpo-modo' ).forEach( ( boton ) => {
			boton.setAttribute( 'aria-label', oscuro ? boton.dataset.labelClaro : boton.dataset.labelOscuro );
		} );
	}

	document.addEventListener( 'click', ( evento ) => {
		const boton = evento.target.closest( '.tpo-modo' );
		if ( ! boton ) {
			return;
		}
		const nuevo = raiz.dataset.theme === 'light' ? 'dark' : 'light';
		raiz.dataset.theme = nuevo;
		try {
			localStorage.setItem( CLAVE, nuevo );
		} catch ( e ) {
			// Sin almacenamiento disponible: el cambio vale solo para esta página.
		}
		actualizarBotones();
	} );

	actualizarBotones();

	/* Header: fondo con desenfoque cuando la página baja. */
	const header = document.querySelector( '.tpo-header' );
	if ( header ) {
		const marcar = () => header.classList.toggle( 'is-scrolled', window.scrollY > 10 );
		marcar();
		window.addEventListener( 'scroll', marcar, { passive: true } );
	}
	/* Aparición de secciones y pasos del proceso al entrar en pantalla. */
	const aRevelar = document.querySelectorAll( '.tpo-revelar, .tpo-paso' );
	const sinMovimiento = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	if ( sinMovimiento || ! ( 'IntersectionObserver' in window ) ) {
		aRevelar.forEach( ( el ) => el.classList.add( 'is-visible' ) );
	} else {
		const observador = new IntersectionObserver(
			( entradas ) => {
				entradas.forEach( ( entrada ) => {
					if ( entrada.isIntersecting ) {
						entrada.target.classList.add( 'is-visible' );
						observador.unobserve( entrada.target );
					}
				} );
			},
			{ threshold: 0.15, rootMargin: '0px 0px -8% 0px' }
		);
		aRevelar.forEach( ( el ) => observador.observe( el ) );
	}

	/* Entradas: barra de progreso de lectura e índice que marca la sección actual. */
	const progreso = document.querySelector( '.tpo-progreso i' );
	const texto = document.querySelector( '.tpo-entrada__texto' );
	if ( progreso && texto ) {
		const medir = () => {
			const caja = texto.getBoundingClientRect();
			const recorrido = caja.height - window.innerHeight;
			const avance = recorrido > 0 ? Math.min( 1, Math.max( 0, -caja.top / recorrido ) ) : 1;
			progreso.style.transform = `scaleX(${ avance })`;
		};
		medir();
		window.addEventListener( 'scroll', medir, { passive: true } );
		window.addEventListener( 'resize', medir );
	}

	const enlacesIndice = [ ...document.querySelectorAll( '.tpo-indice a' ) ];
	if ( enlacesIndice.length && 'IntersectionObserver' in window ) {
		const marcarIndice = ( id ) =>
			enlacesIndice.forEach( ( a ) => {
				const activo = a.getAttribute( 'href' ) === `#${ id }`;
				a.classList.toggle( 'is-activo', activo );
				if ( activo ) {
					a.setAttribute( 'aria-current', 'location' );
				} else {
					a.removeAttribute( 'aria-current' );
				}
			} );
		const vigia = new IntersectionObserver(
			( entradas ) => {
				entradas.forEach( ( e ) => {
					if ( e.isIntersecting ) {
						marcarIndice( e.target.id );
					}
				} );
			},
			{ rootMargin: '-20% 0px -70% 0px' }
		);
		enlacesIndice.forEach( ( a ) => {
			const destino = document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) );
			if ( destino ) {
				vigia.observe( destino );
			}
		} );
	}

	/* Botón "copiar correo": copia la dirección y avisa con el texto del botón. */
	document.addEventListener( 'click', async ( evento ) => {
		const boton = evento.target.closest( '.tpo-copiar' );
		if ( ! boton ) {
			return;
		}
		const texto = boton.dataset.copiar;
		const original = boton.querySelector( '.tpo-copiar__texto' );
		try {
			await navigator.clipboard.writeText( texto );
			original.textContent = boton.dataset.copiado;
		} catch ( e ) {
			window.location.href = `mailto:${ texto }`;
			return;
		}
		window.setTimeout( () => ( original.textContent = texto ), 2000 );
	} );

	/* Terminal de Sobre mí: vuelve a escribir el código letra por letra cuando aparece en pantalla.
	   El texto es un SVG (<text>/<tspan>): se vacía cada tspan y se va rellenando en orden. */
	document.querySelectorAll( '.tpo-terminal__codigo' ).forEach( ( svg ) => {
		if ( sinMovimiento ) {
			return;
		}
		const cursor = svg.querySelector( '.tpo-terminal__cursor' );
		const trozos = [ ...svg.querySelectorAll( 'tspan' ) ].filter( ( t ) => t !== cursor );
		const textos = trozos.map( ( t ) => t.textContent );
		trozos.forEach( ( t ) => ( t.textContent = '' ) );
		cursor.remove();

		const escribir = () => {
			let i = 0;
			let j = 0;
			const paso = () => {
				if ( i >= trozos.length ) {
					trozos[ trozos.length - 1 ].after( cursor );
					return;
				}
				// El cursor acompaña al trozo que se está escribiendo.
				trozos[ i ].after( cursor );
				trozos[ i ].textContent += textos[ i ][ j++ ];
				if ( j >= textos[ i ].length ) {
					i++;
					j = 0;
				}
				window.setTimeout( paso, 28 );
			};
			paso();
		};

		const obs = new IntersectionObserver( ( entradas ) => {
			if ( entradas[ 0 ].isIntersecting ) {
				obs.disconnect();
				escribir();
			}
		} );
		obs.observe( svg );
	} );

	/* Globo del hero: se mueve apenas siguiendo el mouse (solo escritorio). */
	const globo = document.querySelector( '.tpo-globo__svg' );
	if ( globo && ! sinMovimiento && window.matchMedia( '(hover: hover)' ).matches ) {
		window.addEventListener(
			'mousemove',
			( e ) => {
				const x = ( e.clientX / window.innerWidth - 0.5 ) * 16;
				const y = ( e.clientY / window.innerHeight - 0.5 ) * 16;
				globo.style.transform = `translate(${ x }px, ${ y }px)`;
			},
			{ passive: true }
		);
	}
} )();
