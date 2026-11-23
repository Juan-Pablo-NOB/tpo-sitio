/**
 * Bloque "Proyectos" en el sitio: filtro por sector y captura que sigue al cursor.
 * JavaScript sin dependencias; se carga solo en las páginas que usan el bloque.
 */
document.querySelectorAll( '.tpo-proyectos' ).forEach( ( bloque ) => {
	const botones = bloque.querySelectorAll( '.tpo-proyectos__filtros button' );
	const items = bloque.querySelectorAll( '.tpo-proyecto' );

	/* Filtro: muestra solo los proyectos del sector elegido. */
	botones.forEach( ( boton ) => {
		boton.addEventListener( 'click', () => {
			const filtro = boton.dataset.filtro;
			botones.forEach( ( b ) => b.setAttribute( 'aria-pressed', String( b === boton ) ) );
			items.forEach( ( item ) => {
				const sectores = item.dataset.sector.split( ' ' );
				item.hidden = filtro !== 'todos' && ! sectores.includes( filtro );
			} );
		} );
	} );

	/* Vista previa: solo con mouse y si el visitante no pidió reducir movimiento. */
	const vista = bloque.querySelector( '.tpo-proyectos__vista' );
	const imagen = vista?.querySelector( 'img' );
	const conMouse = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	const sinMovimiento = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	if ( ! vista || ! conMouse || sinMovimiento ) {
		return;
	}

	let destinoX = 0;
	let destinoY = 0;
	let actualX = 0;
	let actualY = 0;
	let animando = false;

	const mover = () => {
		actualX += ( destinoX - actualX ) * 0.15;
		actualY += ( destinoY - actualY ) * 0.15;
		vista.style.translate = `${ actualX }px ${ actualY }px`;
		if ( vista.classList.contains( 'is-visible' ) ) {
			window.requestAnimationFrame( mover );
		} else {
			animando = false;
		}
	};

	bloque.querySelectorAll( '.tpo-proyecto__enlace[data-captura]' ).forEach( ( enlace ) => {
		enlace.addEventListener( 'mouseenter', ( e ) => {
			imagen.src = enlace.dataset.captura;
			destinoX = actualX = e.clientX;
			destinoY = actualY = e.clientY;
			vista.classList.add( 'is-visible' );
			if ( ! animando ) {
				animando = true;
				window.requestAnimationFrame( mover );
			}
		} );
		enlace.addEventListener( 'mouseleave', () => vista.classList.remove( 'is-visible' ) );
	} );

	window.addEventListener(
		'mousemove',
		( e ) => {
			destinoX = e.clientX;
			destinoY = e.clientY;
		},
		{ passive: true }
	);
} );
