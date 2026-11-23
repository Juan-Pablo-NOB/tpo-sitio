/**
 * Vista en el editor: muestra la misma lista que el sitio, generada por el servidor.
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit() {
	return (
		<div { ...useBlockProps() }>
			<ServerSideRender
				block="tpo/proyectos"
				EmptyResponsePlaceholder={ () => (
					<p>{ __( 'Todavía no hay proyectos publicados. Cargalos en Proyectos → Añadir proyecto.', 'tpo-core' ) }</p>
				) }
			/>
		</div>
	);
}
