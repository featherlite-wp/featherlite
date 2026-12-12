import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks } from '@wordpress/block-editor';

import './style.scss';
import metadata from './block.json';
import Edit from './edit';

registerBlockType( metadata.name, {
	edit: Edit,
	// The wrapper and icon are rendered on the server; only the inner blocks are saved.
	save: () => <InnerBlocks.Content />,
} );
