/**
 * Bloque "Proyectos": registro en el editor.
 * Es dinámico: el HTML lo genera render.php, así que no guarda nada (save = null).
 */
import { registerBlockType } from '@wordpress/blocks';
import Edit from './edit';
import metadata from './block.json';
import './style.scss';

registerBlockType( metadata.name, {
	edit: Edit,
	save: () => null,
} );
