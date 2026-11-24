/**
 * Formulario de contacto: valida en el navegador y envía sin recargar la página.
 * Sin JavaScript el formulario igual funciona (envío normal a admin-post.php).
 */
document.querySelectorAll( '.tpo-formulario' ).forEach( ( caja ) => {
	const form = caja.querySelector( '.tpo-form' );
	const ok = caja.querySelector( '.tpo-form__ok' );
	const aviso = form.querySelector( '.tpo-form__aviso' );
	const boton = form.querySelector( '[type="submit"]' );
	const textoBoton = boton.textContent;

	/** Marca o desmarca un campo como inválido. */
	const marcar = ( campo, malo ) => {
		campo.closest( '.tpo-form__campo' ).classList.toggle( 'is-error', malo );
		campo.setAttribute( 'aria-invalid', String( malo ) );
	};

	const valido = ( campo ) => {
		if ( 'checkbox' === campo.type ) {
			return campo.checked;
		}
		const valor = campo.value.trim();
		if ( 'email' === campo.type ) {
			return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test( valor );
		}
		return valor.length >= ( 'mensaje' === campo.name ? 10 : 2 );
	};

	const campos = [ ...form.querySelectorAll( '[required]' ) ];

	// Una vez marcado con error, se revisa en cada cambio para sacar el aviso enseguida.
	campos.forEach( ( campo ) =>
		campo.addEventListener( 'input', () => {
			if ( campo.closest( '.is-error' ) ) {
				marcar( campo, ! valido( campo ) );
			}
		} )
	);

	form.addEventListener( 'submit', async ( e ) => {
		e.preventDefault();
		aviso.hidden = true;

		const malos = campos.filter( ( c ) => ! valido( c ) );
		campos.forEach( ( c ) => marcar( c, malos.includes( c ) ) );
		if ( malos.length ) {
			malos[ 0 ].focus();
			return;
		}

		const datos = new FormData( form );
		datos.append( 'tpo_ajax', '1' );
		boton.disabled = true;
		boton.textContent = boton.dataset.enviando || 'Enviando…';

		try {
			// getAttribute: form.action devolvería el input oculto name="action".
			const respuesta = await fetch( form.getAttribute( 'action' ), {
				method: 'POST',
				body: datos,
				credentials: 'same-origin',
			} );
			const json = await respuesta.json();

			if ( 'ok' === json.estado ) {
				form.hidden = true;
				ok.hidden = false;
				ok.focus();
				return;
			}

			( json.errores || [] ).forEach( ( nombre ) => {
				const campo = form.elements[ nombre ];
				if ( campo ) {
					marcar( campo, true );
				}
			} );
			if ( 'limite' === json.estado ) {
				aviso.textContent = aviso.dataset.limite || aviso.textContent;
			}
			aviso.hidden = false;
		} catch ( error ) {
			aviso.hidden = false;
		} finally {
			boton.disabled = false;
			boton.textContent = textoBoton;
		}
	} );
} );
