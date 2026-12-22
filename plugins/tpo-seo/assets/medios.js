/**
 * Selector de imagen de la biblioteca de medios (ajustes y caja SEO).
 */
( () => {
	document.addEventListener( 'click', ( evento ) => {
		const caja = evento.target.closest( '.tpo-seo-imagen' );
		if ( ! caja ) {
			return;
		}
		const campo = caja.querySelector( '.tpo-seo-imagen__id' );
		const vista = caja.querySelector( '.tpo-seo-imagen__vista' );

		if ( evento.target.closest( '.tpo-seo-imagen__quitar' ) ) {
			campo.value = '0';
			vista.replaceChildren();
			return;
		}
		if ( ! evento.target.closest( '.tpo-seo-imagen__elegir' ) || ! window.wp?.media ) {
			return;
		}

		const marco = window.wp.media( { library: { type: 'image' }, multiple: false } );
		marco.on( 'select', () => {
			const adjunto = marco.state().get( 'selection' ).first().toJSON();
			const tam = adjunto.sizes?.medium || adjunto.sizes?.full || adjunto;
			const img = document.createElement( 'img' );
			img.src = tam.url;
			img.alt = '';
			img.style.maxWidth = '300px';
			img.style.height = 'auto';
			campo.value = String( adjunto.id );
			vista.replaceChildren( img );
		} );
		marco.open();
	} );
} )();
