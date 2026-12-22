/**
 * Caja SEO: contadores de caracteres y vista previa del resultado en Google.
 */
( () => {
	const iniciar = () => {
		const caja = document.querySelector( '.tpo-seo-caja' );
		if ( ! caja ) {
			return;
		}
		const titulo = caja.querySelector( '#tpo-seo-titulo' );
		const desc = caja.querySelector( '#tpo-seo-descripcion' );
		const vistaTitulo = caja.querySelector( '.tpo-seo-vista__titulo' );
		const vistaDesc = caja.querySelector( '.tpo-seo-vista__desc' );
		const sitio = caja.dataset.sitio || '';
		const sep = caja.dataset.sep || '-';

		// Reemplaza las variables más comunes para la vista previa.
		const variables = ( texto ) =>
			texto
				.replaceAll( '%title%', titulo.placeholder )
				.replaceAll( '%sitename%', sitio )
				.replaceAll( '%sep%', sep )
				.replace( /%[a-z_]+%/g, '' )
				.replace( /\s{2,}/g, ' ' )
				.trim();

		const contar = ( campo ) => {
			const salida = caja.querySelector( `.tpo-seo-contador[data-para="${ campo.id }"]` );
			const limite = Number( campo.dataset.limite );
			const largo = variables( campo.value ).length;
			salida.textContent = `${ largo } / ${ limite }`;
			salida.classList.toggle( 'es-largo', largo > limite );
			salida.classList.toggle( 'es-ok', largo > 0 && largo <= limite );
		};

		const actualizar = () => {
			contar( titulo );
			contar( desc );
			vistaTitulo.textContent = variables( titulo.value ) || titulo.placeholder;
			vistaDesc.textContent = variables( desc.value ) || '…';
		};

		titulo.addEventListener( 'input', actualizar );
		desc.addEventListener( 'input', actualizar );
		actualizar();
	};

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', iniciar );
	} else {
		iniciar();
	}
} )();
