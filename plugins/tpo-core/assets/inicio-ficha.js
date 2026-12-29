/**
 * Ficha de cliente en el escritorio: filas de material y botón para copiar el enlace.
 */
( () => {
	const tabla = document.querySelector( '.tpo-inicio-material tbody' );
	const agregar = document.querySelector( '.tpo-agregar-fila' );

	if ( tabla && agregar ) {
		// Renumera los name="tpo_ficha[material][N][…]" para que no se pisen.
		const renumerar = () =>
			tabla.querySelectorAll( 'tr' ).forEach( ( tr, i ) =>
				tr.querySelectorAll( '[name]' ).forEach( ( campo ) => {
					campo.name = campo.name.replace( /\[material\]\[\d+\]/, `[material][${ i }]` );
				} )
			);

		agregar.addEventListener( 'click', () => {
			const nueva = tabla.querySelector( 'tr' ).cloneNode( true );
			nueva.querySelectorAll( 'input' ).forEach( ( campo ) => ( campo.value = '' ) );
			nueva.querySelectorAll( 'select' ).forEach( ( campo ) => ( campo.selectedIndex = 0 ) );
			tabla.append( nueva );
			renumerar();
			nueva.querySelector( 'input' ).focus();
		} );

		tabla.addEventListener( 'click', ( e ) => {
			if ( ! e.target.closest( '.tpo-quitar-fila' ) ) {
				return;
			}
			const fila = e.target.closest( 'tr' );
			if ( tabla.querySelectorAll( 'tr' ).length > 1 ) {
				fila.remove();
				renumerar();
			} else {
				fila.querySelectorAll( 'input' ).forEach( ( campo ) => ( campo.value = '' ) );
			}
		} );
	}

	document.querySelectorAll( '[data-copiar]' ).forEach( ( boton ) =>
		boton.addEventListener( 'click', async () => {
			const campo = document.getElementById( boton.dataset.copiar );
			try {
				await navigator.clipboard.writeText( campo.value );
			} catch ( error ) {
				campo.select();
				document.execCommand( 'copy' );
			}
			const texto = boton.textContent;
			boton.textContent = '¡Copiado!';
			setTimeout( () => ( boton.textContent = texto ), 1500 );
		} )
	);
} )();
