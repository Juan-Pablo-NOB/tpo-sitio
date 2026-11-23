/**
 * Registro del bloque en el editor (sin compilación).
 * En el editor se muestra una vista previa estática del botón.
 */
( function ( blocks, element, blockEditor ) {
	const el = element.createElement;

	blocks.registerBlockType( 'tpo/modo-color', {
		edit() {
			return el(
				'span',
				blockEditor.useBlockProps( { className: 'tpo-modo tpo-modo--editor' } ),
				'☀/☾'
			);
		},
		save() {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor );
