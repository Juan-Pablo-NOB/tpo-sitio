/**
 * Editor de proyectos: elegir o quitar el logo con la biblioteca de medios de WordPress.
 */
( function () {
	const campo = document.querySelector( '.tpo-logo-campo' );
	if ( ! campo || ! window.wp?.media ) {
		return;
	}

	const id = campo.querySelector( '.tpo-logo-campo__id' );
	const vista = campo.querySelector( '.tpo-logo-campo__vista' );
	const quitar = campo.querySelector( '.tpo-logo-campo__quitar' );
	let marco;

	campo.querySelector( '.tpo-logo-campo__elegir' ).addEventListener( 'click', () => {
		if ( ! marco ) {
			marco = window.wp.media( {
				title: window.tpoProyecto.titulo,
				button: { text: window.tpoProyecto.boton },
				library: { type: 'image' },
				multiple: false,
			} );
			marco.on( 'select', () => {
				const imagen = marco.state().get( 'selection' ).first().toJSON();
				id.value = imagen.id;
				vista.src = imagen.sizes?.medium?.url || imagen.url;
				vista.style.display = '';
				quitar.hidden = false;
			} );
		}
		marco.open();
	} );

	quitar.addEventListener( 'click', () => {
		id.value = '';
		vista.style.display = 'none';
		quitar.hidden = true;
	} );
} )();
