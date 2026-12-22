/**
 * Caja SEO: controles en vivo mientras se escribe (mismos criterios que la pantalla Salud SEO).
 * Lee el contenido del editor de bloques con wp.data.
 */
( () => {
	const caja = document.querySelector( '.tpo-seo-caja' );
	const lista = caja?.querySelector( '.tpo-seo-controles' );
	if ( ! caja || ! lista || ! window.wp?.data ) {
		return;
	}

	const editor = () => window.wp.data.select( 'core/editor' );
	const norm = ( t ) =>
		String( t || '' )
			.normalize( 'NFD' )
			.replace( /[\u0300-\u036f]/g, '' )
			.toLowerCase();
	const largo = ( t ) => String( t || '' ).trim().length;
	const sitio = caja.dataset.sitio || '';
	const sep = caja.dataset.sep || '-';
	const esEntrada = caja.dataset.tipo === 'post';
	const host = window.location.host;

	const variables = ( texto, titulo ) =>
		String( texto || '' )
			.replaceAll( '%title%', titulo )
			.replaceAll( '%sitename%', sitio )
			.replaceAll( '%sep%', sep )
			.replace( /%[a-z_]+%/g, '' )
			.replace( /\s{2,}/g, ' ' )
			.trim();

	const controles = () => {
		const c = [];
		const add = ( estado, texto ) => c.push( { estado, texto } );
		const e = editor();
		if ( ! e ) {
			return c;
		}
		const tituloPagina = e.getEditedPostAttribute( 'title' ) || '';
		const slug = e.getEditedPostAttribute( 'slug' ) || '';
		const propio = caja.querySelector( '#tpo-seo-titulo' ).value;
		const titulo = variables( propio || caja.dataset.plantilla, tituloPagina );
		const desc = variables( caja.querySelector( '#tpo-seo-descripcion' ).value, tituloPagina );
		const palabra = norm( caja.querySelector( '#tpo-seo-palabra' ).value.trim() );
		const doc = new DOMParser().parseFromString( e.getEditedPostContent() || '', 'text/html' );
		const texto = ( doc.body.textContent || '' ).replace( /\s+/g, ' ' ).trim();
		const palabras = texto ? texto.split( ' ' ).length : 0;

		if ( caja.querySelector( 'input[name="tpo_seo[noindex]"]' )?.checked ) {
			add( 'info', 'Marcada como noindex: no aparece en Google, así que no se analiza.' );
			return c;
		}

		if ( ! propio ) {
			add( 'aviso', 'Sin título SEO propio: se usa la plantilla.' );
		} else if ( largo( titulo ) > 60 ) {
			add( 'aviso', `Título largo (${ largo( titulo ) } caracteres): Google lo corta después de unos 60.` );
		} else {
			add( 'ok', 'Título SEO con buen largo.' );
		}

		if ( ! largo( desc ) ) {
			add( 'error', 'Falta la descripción: Google inventa una con el texto de la página.' );
		} else if ( largo( desc ) > 160 ) {
			add( 'aviso', `Descripción larga (${ largo( desc ) } caracteres): conviene dejarla en 155.` );
		} else if ( largo( desc ) < 70 ) {
			add( 'aviso', `Descripción corta (${ largo( desc ) } caracteres): aprovechá hasta 155.` );
		} else {
			add( 'ok', 'Descripción con buen largo.' );
		}

		if ( ! palabra ) {
			add( 'aviso', 'Sin palabra clave principal: definí la búsqueda a la que apunta la página.' );
		} else {
			// Título SEO y descripción: error si falta. URL, H1 y primer párrafo: aviso.
			const lugares = [
				[ 'el título SEO', norm( titulo ), 'error' ],
				[ 'la descripción', norm( desc ), 'error' ],
			];
			if ( caja.dataset.portada !== '1' ) {
				lugares.push( [ 'la dirección (URL)', norm( decodeURIComponent( slug ) ).replaceAll( '-', ' ' ), 'aviso' ] );
			}
			const h1 = doc.querySelector( 'h1' )?.textContent || ( esEntrada ? tituloPagina : null );
			if ( h1 !== null ) {
				lugares.push( [ 'el título de la página (H1)', norm( h1 ), 'aviso' ] );
			}
			if ( palabras ) {
				const p = [ ...doc.querySelectorAll( 'p' ) ].find( ( x ) => x.textContent.trim() );
				lugares.push( [ 'el primer párrafo', norm( p ? p.textContent : texto.slice( 0, 300 ) ), 'aviso' ] );
			}
			lugares.forEach( ( [ lugar, donde, nivel ] ) => {
				const esta = donde.includes( palabra );
				add( esta ? 'ok' : nivel, `La palabra clave ${ esta ? 'está' : 'no está' } en ${ lugar }.` );
			} );
		}

		if ( ! palabras ) {
			add( 'info', 'El contenido sale de una plantilla del tema: no se analiza el texto.' );
			return c;
		}

		if ( esEntrada && palabras < 300 ) {
			add( 'error', `Texto muy corto (${ palabras } palabras): apuntá a 600 o más.` );
		} else if ( esEntrada && palabras < 600 ) {
			add( 'aviso', `Texto algo corto (${ palabras } palabras): 600 o más suele posicionar mejor.` );
		} else {
			add( 'ok', `Largo del texto: ${ palabras } palabras.` );
		}

		const h2 = doc.querySelectorAll( 'h2' ).length;
		if ( esEntrada && ! h2 ) {
			add( 'aviso', 'Sin subtítulos H2: ordenan el texto para el lector y para Google.' );
		} else if ( h2 ) {
			add( 'ok', `${ h2 } subtítulo${ h2 > 1 ? 's' : '' } H2.` );
		}

		let internos = 0;
		let externos = 0;
		doc.querySelectorAll( 'a[href]' ).forEach( ( a ) => {
			const href = a.getAttribute( 'href' );
			if ( /^(#|mailto:|tel:)/.test( href ) ) {
				return;
			}
			try {
				const url = new URL( href, window.location.origin );
				if ( url.host === host ) {
					internos++;
				} else {
					externos++;
				}
			} catch ( error ) {
				// Dirección inválida: no cuenta.
			}
		} );
		add( internos ? 'ok' : 'aviso', internos ? `${ internos } enlace${ internos > 1 ? 's' : '' } interno${ internos > 1 ? 's' : '' }.` : 'Sin enlaces internos: enlazá a tus servicios o a otras entradas.' );
		add( externos ? 'ok' : 'info', externos ? `${ externos } enlace${ externos > 1 ? 's' : '' } externo${ externos > 1 ? 's' : '' }.` : 'Sin enlaces externos (opcional: una fuente confiable suma).' );

		const imgs = [ ...doc.querySelectorAll( 'img' ) ];
		const sinAlt = imgs.filter( ( img ) => ! ( img.getAttribute( 'alt' ) || '' ).trim() ).length;
		if ( sinAlt ) {
			add( 'error', `${ sinAlt } imagen${ sinAlt > 1 ? 'es' : '' } sin texto alternativo.` );
		} else if ( imgs.length ) {
			add( 'ok', 'Todas las imágenes tienen texto alternativo.' );
		}

		if ( esEntrada && ! e.getEditedPostAttribute( 'featured_media' ) && caja.querySelector( '.tpo-seo-imagen__id' ).value === '0' ) {
			add( 'aviso', 'Sin imagen destacada: se usa la imagen por defecto al compartir.' );
		}

		return c;
	};

	const orden = { error: 0, aviso: 1, info: 2, ok: 3 };
	const pintar = () => {
		const c = controles().sort( ( a, b ) => orden[ a.estado ] - orden[ b.estado ] );
		lista.replaceChildren(
			...c.map( ( x ) => {
				const li = document.createElement( 'li' );
				li.className = `tpo-seo-control tpo-seo-control--${ x.estado }`;
				li.textContent = x.texto;
				return li;
			} )
		);
	};

	// Repinta al escribir en la caja y cuando cambia el contenido del editor (como máximo cada 800 ms).
	let espera;
	const programar = () => {
		clearTimeout( espera );
		espera = setTimeout( pintar, 800 );
	};
	caja.addEventListener( 'input', programar );
	caja.addEventListener( 'change', programar );
	window.wp.data.subscribe( programar );
	pintar();
} )();
