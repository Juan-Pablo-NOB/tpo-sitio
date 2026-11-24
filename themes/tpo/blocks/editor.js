/**
 * Registro en el editor de los bloques del tema (sin compilación).
 * Son bloques de presentación: en el editor se muestra una vista previa simple.
 */
( function ( blocks, element, blockEditor, components ) {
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

	blocks.registerBlockType( 'tpo/documentos-legales', {
		edit: vistaPrevia( 'tpo-bloque-editor', 'Documentos legales (menú lateral, se ve en el sitio)' ),
		save: () => null,
	} );

	blocks.registerBlockType( 'tpo/indice', {
		edit: vistaPrevia( 'tpo-bloque-editor', 'Índice de la entrada (se arma con los títulos h2)' ),
		save: () => null,
	} );

	blocks.registerBlockType( 'tpo/tiempo-lectura', {
		edit: vistaPrevia( 'tpo-lectura', 'X min de lectura' ),
		save: () => null,
	} );

	blocks.registerBlockType( 'tpo/ilustracion', {
		edit( { attributes, setAttributes } ) {
			return el(
				element.Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: 'Ilustración' },
						el( components.SelectControl, {
							label: 'Variante',
							value: attributes.variante,
							options: [
								{ label: 'Órbitas (Servicios)', value: 'orbitas' },
								{ label: 'Página que se arma (Web estratégica)', value: 'pagina' },
								{ label: 'Mapa del sitio (Web con estructura)', value: 'mapa' },
								{ label: 'Terminal que escribe (Sobre mí)', value: 'terminal' },
								{ label: 'Conversación (Contactos)', value: 'chat' },
							],
							onChange: ( variante ) => setAttributes( { variante } ),
						} )
					)
				),
				el( 'div', blockEditor.useBlockProps( { className: 'tpo-bloque-editor' } ), 'Ilustración animada: ' + attributes.variante + ' (se ve en el sitio)' )
			);
		},
		save: () => null,
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components );
