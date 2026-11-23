/**
 * Registro en el editor de los bloques del tema (sin compilación).
 * Son bloques de presentación: en el editor se muestra una vista previa simple.
 */
( function ( blocks, element, blockEditor ) {
	const el = element.createElement;

	const vistaPrevia = ( clase, texto ) =>
		function Edit() {
			return el( 'div', blockEditor.useBlockProps( { className: clase } ), texto );
		};

	blocks.registerBlockType( 'tpo/modo-color', {
		edit: vistaPrevia( 'tpo-modo tpo-modo--editor', '☀/☾' ),
		save: () => null,
	} );

	blocks.registerBlockType( 'tpo/globo', {
		edit: vistaPrevia( 'tpo-bloque-editor', 'Globo animado (se ve en el sitio)' ),
		save: () => null,
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );
