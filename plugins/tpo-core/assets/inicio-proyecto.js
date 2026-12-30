/**
 * Formulario «Inicio de proyecto»: borrador automático, subida de archivos de a uno
 * con barra de progreso, validación y envío sin recargar la página.
 */
document.querySelectorAll( '.tpo-inicio' ).forEach( ( caja ) => {
	const form = caja.querySelector( '.tpo-inicio__form' );
	if ( ! form ) {
		return;
	}
	const ok = caja.querySelector( '.tpo-form__ok' );
	const aviso = form.querySelector( '.tpo-form__aviso' );
	const boton = form.querySelector( '[type="submit"]' );
	const textoBoton = boton.textContent;
	const urlPost = form.getAttribute( 'action' );
	// Clientes de España: los mensajes también se pasan de vos a tú (mapa que manda el servidor).
	let mapaTu = null;
	try {
		mapaTu = form.dataset.tu ? JSON.parse( new TextDecoder().decode( Uint8Array.from( atob( form.dataset.tu ), ( c ) => c.charCodeAt( 0 ) ) ) ) : null;
	} catch ( error ) {
		mapaTu = null;
	}
	const claves = mapaTu ? Object.keys( mapaTu ).sort( ( a, b ) => b.length - a.length ) : [];
	const patronTu = claves.length ? new RegExp( `(?<![\\p{L}])(${ claves.map( ( c ) => c.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' ) ).join( '|' ) })(?![\\p{L}])`, 'gu' ) : null;
	const t = ( texto ) => ( patronTu ? String( texto ).replace( patronTu, ( m ) => mapaTu[ m ] ) : texto );

	const claveBorrador = form.dataset.borrador;
	const maxBytes = Number( form.dataset.maxBytes ) || 0;
	const maxArchivos = Number( form.dataset.maxArchivos ) || 40;

	/* ---------- Borrador en este navegador ---------- */
	const leerBorrador = () => {
		try {
			return JSON.parse( window.localStorage.getItem( claveBorrador ) || '{}' );
		} catch ( error ) {
			return {};
		}
	};
	const guardarBorrador = () => {
		const datos = {};
		form.querySelectorAll( '[name^="tpo_inicio["]' ).forEach( ( campo ) => {
			if ( 'checkbox' === campo.type || 'radio' === campo.type ) {
				if ( campo.checked ) {
					( datos[ campo.name ] = datos[ campo.name ] || [] ).push( campo.value );
				}
			} else {
				datos[ campo.name ] = campo.value;
			}
		} );
		try {
			window.localStorage.setItem( claveBorrador, JSON.stringify( datos ) );
		} catch ( error ) {
			// Sin almacenamiento (modo privado): el formulario funciona igual.
		}
	};
	const borrador = leerBorrador();
	form.querySelectorAll( '[name^="tpo_inicio["]' ).forEach( ( campo ) => {
		const valor = borrador[ campo.name ];
		if ( undefined === valor || 'tpo_inicio[acepto]' === campo.name ) {
			return;
		}
		if ( 'checkbox' === campo.type || 'radio' === campo.type ) {
			campo.checked = Array.isArray( valor ) && valor.includes( campo.value );
		} else {
			campo.value = valor;
		}
	} );
	let pausa;
	form.addEventListener( 'input', () => {
		clearTimeout( pausa );
		pausa = setTimeout( guardarBorrador, 400 );
	} );

	/* ---------- Archivos (una zona por cada cosa que se pide) ---------- */
	const subidos = new Map(); // id del servidor => campo de descripción.
	let enCurso = 0;

	const tamano = ( bytes ) => {
		const unidades = [ 'B', 'KB', 'MB', 'GB' ];
		let i = 0;
		while ( bytes >= 1024 && i < unidades.length - 1 ) {
			bytes /= 1024;
			i++;
		}
		return `${ bytes.toFixed( i ? 1 : 0 ) } ${ unidades[ i ] }`;
	};

	const datosBase = () => {
		const datos = new FormData();
		[ 'tpo_inicio_nonce', 'tpo_f', 'tpo_lote', 'tpo_lote_firma' ].forEach( ( n ) => datos.append( n, form.elements[ n ].value ) );
		return datos;
	};

	const crearFila = ( lista, archivo ) => {
		const li = document.createElement( 'li' );
		li.className = 'tpo-inicio__archivo';
		const nombre = document.createElement( 'span' );
		nombre.className = 'tpo-inicio__archivo-nombre';
		nombre.textContent = `${ archivo.name } · ${ tamano( archivo.size ) }`;
		const quitar = document.createElement( 'button' );
		quitar.type = 'button';
		quitar.className = 'tpo-inicio__quitar';
		quitar.textContent = 'Quitar';
		quitar.setAttribute( 'aria-label', `Quitar ${ archivo.name }` );
		const barra = document.createElement( 'progress' );
		barra.max = 100;
		barra.value = 0;
		const estado = document.createElement( 'span' );
		estado.className = 'tpo-inicio__archivo-estado';
		estado.textContent = 'Subiendo…';
		const descripcion = document.createElement( 'input' );
		descripcion.type = 'text';
		descripcion.maxLength = 200;
		descripcion.className = 'tpo-inicio__archivo-desc';
		descripcion.placeholder = '¿Qué muestra? Ej: mi equipo en el local';
		descripcion.setAttribute( 'aria-label', `Qué muestra ${ archivo.name }` );
		li.append( nombre, quitar, barra, estado, descripcion );
		lista.append( li );
		return { li, barra, estado, quitar, descripcion };
	};

	const subir = ( zona, archivo ) => {
		const fila = crearFila( zona.querySelector( '.tpo-inicio__lista' ), archivo );
		const fallo = ( mensaje ) => {
			fila.li.classList.add( 'is-error' );
			fila.barra.remove();
			fila.descripcion.remove();
			fila.estado.textContent = t( mensaje );
		};

		fila.quitar.addEventListener( 'click', () => {
			const id = fila.li.dataset.id;
			fila.li.remove();
			if ( id ) {
				subidos.delete( id );
				const datos = datosBase();
				datos.append( 'action', 'tpo_inicio_quitar' );
				datos.append( 'id', id );
				fetch( urlPost, { method: 'POST', body: datos, credentials: 'same-origin' } ).catch( () => {} );
			}
		} );

		if ( subidos.size + enCurso >= maxArchivos ) {
			fallo( 'Llegaste al máximo de archivos. Para el resto, pegá un enlace de Drive.' );
			return;
		}
		if ( maxBytes && archivo.size > maxBytes ) {
			fallo( `Supera el máximo de ${ tamano( maxBytes ) }. Pegá un enlace de Drive para este archivo.` );
			return;
		}

		const datos = datosBase();
		datos.append( 'action', 'tpo_inicio_subir' );
		datos.append( 'slot', zona.dataset.slot );
		datos.append( 'archivo', archivo );
		const xhr = new XMLHttpRequest();
		enCurso++;
		xhr.open( 'POST', urlPost );
		xhr.upload.addEventListener( 'progress', ( e ) => {
			if ( e.lengthComputable ) {
				fila.barra.value = Math.round( ( e.loaded / e.total ) * 100 );
			}
		} );
		xhr.addEventListener( 'loadend', () => {
			enCurso--;
			let json = {};
			try {
				json = JSON.parse( xhr.responseText );
			} catch ( error ) {
				json = {};
			}
			if ( 200 === xhr.status && json.ok ) {
				fila.barra.remove();
				fila.estado.textContent = 'Subido';
				fila.li.dataset.id = json.id;
				subidos.set( json.id, fila.descripcion );
			} else if ( 413 === xhr.status ) {
				fallo( 'El archivo es demasiado grande para el servidor. Pegá un enlace de Drive.' );
			} else {
				fallo( json.error || 'No se pudo subir. Revisá tu conexión y probá de nuevo.' );
			}
		} );
		xhr.send( datos );
	};

	form.querySelectorAll( '.tpo-inicio__archivos' ).forEach( ( zona ) => {
		const input = zona.querySelector( '.tpo-inicio__input' );
		const area = zona.querySelector( '.tpo-inicio__zona' );
		input.addEventListener( 'change', () => {
			[ ...input.files ].forEach( ( archivo ) => subir( zona, archivo ) );
			input.value = '';
		} );
		[ 'dragenter', 'dragover' ].forEach( ( ev ) =>
			area.addEventListener( ev, ( e ) => {
				e.preventDefault();
				area.classList.add( 'is-encima' );
			} )
		);
		[ 'dragleave', 'drop' ].forEach( ( ev ) => area.addEventListener( ev, () => area.classList.remove( 'is-encima' ) ) );
		area.addEventListener( 'drop', ( e ) => {
			e.preventDefault();
			[ ...e.dataTransfer.files ].forEach( ( archivo ) => subir( zona, archivo ) );
		} );
	} );

	/* ---------- Grupos con máximo de opciones (ej. «Elegí hasta 3») ---------- */
	form.querySelectorAll( 'fieldset[data-max]' ).forEach( ( grupo ) => {
		const maximo = Number( grupo.dataset.max );
		grupo.addEventListener( 'change', ( e ) => {
			if ( e.target.checked && grupo.querySelectorAll( 'input:checked' ).length > maximo ) {
				e.target.checked = false;
			}
		} );
	} );

	/* ---------- Validación ---------- */
	const contenedor = ( campo ) => campo.closest( '.tpo-form__campo' );
	const valido = ( campo ) => {
		if ( 'checkbox' === campo.type ) {
			return campo.checked;
		}
		if ( 'radio' === campo.type ) {
			return !! form.querySelector( `[name="${ CSS.escape( campo.name ) }"]:checked` );
		}
		const valor = campo.value.trim();
		if ( 'email' === campo.type ) {
			return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( valor );
		}
		return valor.length >= 2;
	};
	const obligatorios = [ ...form.querySelectorAll( '[required]' ) ];
	const marcar = ( campo, malo ) => {
		contenedor( campo ).classList.toggle( 'is-error', malo );
		campo.setAttribute( 'aria-invalid', String( malo ) );
	};
	form.addEventListener( 'change', ( e ) => {
		const campo = obligatorios.find( ( c ) => c.name === e.target.name );
		if ( campo && contenedor( campo ).classList.contains( 'is-error' ) ) {
			marcar( campo, ! valido( campo ) );
		}
	} );

	/* ---------- Envío ---------- */
	form.addEventListener( 'submit', async ( e ) => {
		e.preventDefault();
		aviso.hidden = true;

		const malos = obligatorios.filter( ( c ) => ! valido( c ) );
		obligatorios.forEach( ( c ) => marcar( c, malos.includes( c ) ) );
		if ( malos.length ) {
			aviso.textContent = aviso.dataset.faltan;
			aviso.hidden = false;
			contenedor( malos[ 0 ] ).scrollIntoView( { behavior: 'smooth', block: 'center' } );
			malos[ 0 ].focus( { preventScroll: true } );
			return;
		}
		if ( enCurso ) {
			aviso.textContent = t( 'Esperá a que terminen de subir los archivos y volvé a tocar «Enviar».' );
			aviso.hidden = false;
			return;
		}

		const datos = new FormData( form );
		subidos.forEach( ( campo, id ) => datos.append( `tpo_desc[${ id }]`, campo.value ) );
		boton.disabled = true;
		boton.textContent = boton.dataset.enviando || 'Enviando…';

		try {
			const respuesta = await fetch( urlPost, { method: 'POST', body: datos, credentials: 'same-origin' } );
			const json = await respuesta.json();
			if ( 'ok' === json.estado ) {
				try {
					window.localStorage.removeItem( claveBorrador );
				} catch ( error ) {
					// Nada.
				}
				form.hidden = true;
				ok.hidden = false;
				ok.scrollIntoView( { behavior: 'smooth', block: 'center' } );
				ok.focus( { preventScroll: true } );
				return;
			}
			( json.errores || [] ).forEach( ( nombre ) => {
				const campo = form.querySelector( `[name="${ CSS.escape( nombre ) }"]` );
				if ( campo ) {
					marcar( campo, true );
				}
			} );
			aviso.textContent = json.errores && json.errores.length ? aviso.dataset.faltan : t( 'No se pudo enviar. Recargá la página y probá de nuevo; lo que escribiste quedó guardado.' );
			aviso.hidden = false;
		} catch ( error ) {
			aviso.textContent = t( 'No se pudo enviar. Revisá tu conexión: lo que escribiste quedó guardado, probá de nuevo.' );
			aviso.hidden = false;
		}
		boton.disabled = false;
		boton.textContent = textoBoton;
	} );
} );
