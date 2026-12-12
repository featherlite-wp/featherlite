import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import './editor.scss';
import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	// The slider wrapper is rendered on the server; only the slides are saved.
	save: () => <InnerBlocks.Content />,
} );
