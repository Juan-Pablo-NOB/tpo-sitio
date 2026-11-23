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
