import { registerBlockType } from '@wordpress/blocks';
import { InnerBlocks, useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

import metadata from './block.json';

function Edit() {
	const blockProps = useBlockProps( { className: 'wp-block-featherlite-tab' } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		template: [ [ 'core/paragraph', { placeholder: __( 'Tab content…', 'featherlite-blocks' ) } ] ],
		templateLock: false,
	} );
	return <div { ...innerBlocksProps } />;
}

registerBlockType( metadata.name, {
	edit: Edit,
	// The panel wrapper is rendered on the server; only the content is saved.
	save: () => <InnerBlocks.Content />,
} );
