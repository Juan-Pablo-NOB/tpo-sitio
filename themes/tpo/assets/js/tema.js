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
} )();
