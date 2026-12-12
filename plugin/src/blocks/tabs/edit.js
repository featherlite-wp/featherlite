import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	JustifyContentControl,
	RichText,
	store as blockEditorStore,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { createBlock } from '@wordpress/blocks';
import { Button, PanelBody, SelectControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect, useState } from '@wordpress/element';

const TEMPLATE = [
	[ 'featherlite/tab', { title: __( 'First tab', 'featherlite-blocks' ) } ],
	[ 'featherlite/tab', { title: __( 'Second tab', 'featherlite-blocks' ) } ],
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { orientation, tabStyle, justify } = attributes;
	const [ active, setActive ] = useState( 0 );

	const { tabs, selectedTab } = useSelect(
		( select ) => {
			const store = select( blockEditorStore );
			const list = store.getBlocks( clientId );
			const selected = store.getSelectedBlockClientId();
			const parents = selected ? [ selected, ...store.getBlockParents( selected ) ] : [];
			return {
				tabs: list,
				selectedTab: list.findIndex( ( t ) => parents.includes( t.clientId ) ),
			};
		},
		[ clientId ]
	);
	const { updateBlockAttributes, insertBlock, selectBlock } = useDispatch( blockEditorStore );

	// Follow the selection, e.g. after clicking a block in the list view.
	useEffect( () => {
		if ( selectedTab >= 0 ) {
			setActive( selectedTab );
		}
	}, [ selectedTab ] );

	const current = Math.min( active, Math.max( 0, tabs.length - 1 ) );

	const blockProps = useBlockProps( {
		className: [ `is-${ orientation }`, `is-style-tabs-${ tabStyle }`, `is-justify-${ justify }` ].join( ' ' ),
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-featherlite-tabs__panels' },
		{
			allowedBlocks: [ 'featherlite/tab' ],
			template: TEMPLATE,
			renderAppender: false,
		}
	);

	const addTab = () => {
		const block = createBlock( 'featherlite/tab', {
			title: __( 'New tab', 'featherlite-blocks' ),
		} );
		insertBlock( block, tabs.length, clientId, false );
		setActive( tabs.length );
		selectBlock( block.clientId );
	};

	return (
		<>
			<BlockControls group="block">
				<JustifyContentControl
					allowedControls={ [ 'left', 'center', 'right', 'space-between' ] }
					value={ justify }
					onChange={ ( v ) => setAttributes( { justify: v || 'left' } ) }
				/>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Tabs', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Tab position', 'featherlite-blocks' ) }
						value={ orientation }
						options={ [
							{ label: __( 'Above the content', 'featherlite-blocks' ), value: 'horizontal' },
							{ label: __( 'Beside the content', 'featherlite-blocks' ), value: 'vertical' },
						] }
						onChange={ ( v ) => setAttributes( { orientation: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Style', 'featherlite-blocks' ) }
						value={ tabStyle }
						options={ [
							{ label: __( 'Underline', 'featherlite-blocks' ), value: 'underline' },
							{ label: __( 'Pills', 'featherlite-blocks' ), value: 'pills' },
							{ label: __( 'Boxed', 'featherlite-blocks' ), value: 'boxed' },
						] }
						onChange={ ( v ) => setAttributes( { tabStyle: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="wp-block-featherlite-tabs__list" role="tablist">
					{ tabs.map( ( tab, i ) => (
						<div
							key={ tab.clientId }
							className="wp-block-featherlite-tabs__tab"
							aria-selected={ i === current }
							role="tab"
							tabIndex={ -1 }
							onClick={ () => setActive( i ) }
							onKeyDown={ () => {} }
						>
							<RichText
								tagName="span"
								value={ tab.attributes.title }
								onChange={ ( v ) => updateBlockAttributes( tab.clientId, { title: v } ) }
								placeholder={ __( 'Tab title', 'featherlite-blocks' ) }
								allowedFormats={ [] }
								withoutInteractiveFormatting
							/>
						</div>
					) ) }
					<Button
						className="wp-block-featherlite-tabs__add"
						icon="plus"
						label={ __( 'Add tab', 'featherlite-blocks' ) }
						onClick={ addTab }
						size="small"
					/>
				</div>
				<div { ...innerBlocksProps } />
				<style>
					{ tabs
						.filter( ( t, i ) => i !== current )
						.map( ( t ) => `#block-${ t.clientId }{display:none}` )
						.join( '' ) }
				</style>
			</div>
		</>
	);
}
