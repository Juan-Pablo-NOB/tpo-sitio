/**
 * Vista en el editor: la misma salida que el sitio (generada por el servidor)
 * y un selector de estilo en la barra lateral.
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, SelectControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const { estilo } = attributes;

	return (
		<div { ...useBlockProps() }>
			<InspectorControls>
				<PanelBody title={ __( 'Estilo', 'tpo-core' ) }>
					<SelectControl
						label={ __( 'Cómo mostrar los proyectos', 'tpo-core' ) }
						value={ estilo }
						options={ [
							{ label: __( 'Lista con filtro por sector', 'tpo-core' ), value: 'lista' },
							{ label: __( 'Carrusel de logos', 'tpo-core' ), value: 'logos' },
							{ label: __( 'Carrusel de sitios (captura + descripción)', 'tpo-core' ), value: 'carrusel' },
						] }
						onChange={ ( valor ) => setAttributes( { estilo: valor } ) }
						__nextHasNoMarginBottom
						__next40pxDefaultSize
					/>
				</PanelBody>
			</InspectorControls>
			<ServerSideRender
				block="tpo/proyectos"
				attributes={ attributes }
				EmptyResponsePlaceholder={ () => (
					<p>{ __( 'Todavía no hay proyectos publicados. Cargalos en Proyectos → Añadir proyecto.', 'tpo-core' ) }</p>
				) }
			/>
		</div>
	);
}
