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

/**
 * Estilo "carrusel": flechas, contador, puntos, barra de progreso, arrastre con mouse y teclado.
 */
document.querySelectorAll( '.tpo-carrusel' ).forEach( ( carrusel ) => {
	const pista = carrusel.querySelector( '.tpo-carrusel__pista' );
	const diapos = [ ...pista.querySelectorAll( '.tpo-diapo' ) ];
	const contador = carrusel.querySelector( '.tpo-carrusel__contador' );
	const barra = carrusel.querySelector( '.tpo-carrusel__progreso i' );
	const puntos = [ ...carrusel.querySelectorAll( '.tpo-carrusel__puntos button' ) ];
	const [ anterior, siguiente ] = carrusel.querySelectorAll( '.tpo-carrusel__boton' );
	const total = diapos.length;
	const dos = ( n ) => String( n ).padStart( 2, '0' );

	const margen = () => parseFloat( getComputedStyle( pista ).paddingLeft ) || 0;

	/** Índice de la diapositiva más cercana al borde izquierdo. */
	const actual = () => {
		let mejor = 0;
		let distancia = Infinity;
		diapos.forEach( ( d, i ) => {
			const x = Math.abs( d.offsetLeft - margen() - pista.scrollLeft );
			if ( x < distancia ) {
				distancia = x;
				mejor = i;
			}
		} );
		return mejor;
	};

	const ir = ( i ) => {
		const destino = diapos[ Math.max( 0, Math.min( total - 1, i ) ) ];
		pista.scrollTo( { left: destino.offsetLeft - margen(), behavior: 'smooth' } );
	};

	const actualizar = () => {
		const i = actual();
		const maximo = pista.scrollWidth - pista.clientWidth;
		const avance = maximo > 0 ? pista.scrollLeft / maximo : 0;
		contador.textContent = `${ dos( i + 1 ) } / ${ dos( total ) }`;
		barra.style.width = `${ 10 + avance * 90 }%`;
		puntos.forEach( ( p, k ) => p.setAttribute( 'aria-current', String( k === i ) ) );
		anterior.disabled = pista.scrollLeft < 4;
		siguiente.disabled = pista.scrollLeft > maximo - 4;
	};

	anterior.addEventListener( 'click', () => ir( actual() - 1 ) );
	siguiente.addEventListener( 'click', () => ir( actual() + 1 ) );
	puntos.forEach( ( p ) => p.addEventListener( 'click', () => ir( Number( p.dataset.indice ) ) ) );
	pista.addEventListener( 'scroll', actualizar, { passive: true } );
	window.addEventListener( 'resize', actualizar );
	pista.addEventListener( 'keydown', ( e ) => {
		if ( 'ArrowRight' === e.key ) {
			e.preventDefault();
			ir( actual() + 1 );
		}
		if ( 'ArrowLeft' === e.key ) {
			e.preventDefault();
			ir( actual() - 1 );
		}
	} );

	/* Arrastre con mouse (en táctil desliza el navegador solo). */
	let presionado = false;
	let movido = false;
	let inicioX = 0;
	let inicioScroll = 0;

	pista.addEventListener( 'pointerdown', ( e ) => {
		if ( 'mouse' !== e.pointerType ) {
			return;
		}
		presionado = true;
		movido = false;
		inicioX = e.clientX;
		inicioScroll = pista.scrollLeft;
	} );
	window.addEventListener( 'pointermove', ( e ) => {
		if ( ! presionado ) {
			return;
		}
		const dx = e.clientX - inicioX;
		if ( Math.abs( dx ) > 5 ) {
			movido = true;
			pista.classList.add( 'is-arrastrando' );
		}
		pista.scrollLeft = inicioScroll - dx;
	} );
	window.addEventListener( 'pointerup', () => {
		if ( ! presionado ) {
			return;
		}
		presionado = false;
		if ( pista.classList.contains( 'is-arrastrando' ) ) {
			pista.classList.remove( 'is-arrastrando' );
			ir( actual() );
		}
	} );
	/* Si se arrastró, no abrir el enlace al soltar. */
	pista.addEventListener(
		'click',
		( e ) => {
			if ( movido ) {
				e.preventDefault();
				movido = false;
			}
		},
		true
	);

	actualizar();
} );
