/**
 * Registro del bloque Formulario de contacto en el editor.
 * Es dinámico: el HTML lo arma PHP (render.php), el editor solo muestra la vista previa.
 */
import { registerBlockType } from '@wordpress/blocks';
import { useBlockProps } from '@wordpress/block-editor';
import ServerSideRender from '@wordpress/server-side-render';
import metadata from './block.json';
import './style.scss';

registerBlockType( metadata.name, {
	edit: () => (
		<div { ...useBlockProps() }>
			<ServerSideRender block={ metadata.name } />
		</div>
	),
	save: () => null,
} );
