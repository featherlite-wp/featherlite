import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { Button, PanelBody, SelectControl, TextControl, Flex, FlexBlock, FlexItem } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes, context } ) {
	const { display, source, items, side, label } = attributes;
	const postId = useSelect( ( select ) => context.postId || select( 'core/editor' )?.getCurrentPostId(), [ context.postId ] );

	const setItem = ( i, patch ) => setAttributes( { items: items.map( ( it, n ) => ( n === i ? { ...it, ...patch } : it ) ) } );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Section navigation', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Shows as', 'featherlite-blocks' ) }
						value={ display }
						options={ [
							{ label: __( 'Sticky bar of links', 'featherlite-blocks' ), value: 'bar' },
							{ label: __( 'Dots at the side (one-page sites)', 'featherlite-blocks' ), value: 'dots' },
						] }
						onChange={ ( v ) => setAttributes( { display: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ display === 'dots' && (
						<SelectControl
							label={ __( 'Side', 'featherlite-blocks' ) }
							value={ side }
							options={ [
								{ label: __( 'Right', 'featherlite-blocks' ), value: 'right' },
								{ label: __( 'Left', 'featherlite-blocks' ), value: 'left' },
							] }
							onChange={ ( v ) => setAttributes( { side: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
					<SelectControl
						label={ __( 'Links', 'featherlite-blocks' ) }
						value={ source }
						options={ [
							{ label: __( 'Automatic: sections with an anchor', 'featherlite-blocks' ), value: 'auto' },
							{ label: __( 'Chosen by hand', 'featherlite-blocks' ), value: 'manual' },
						] }
						help={
							source === 'auto'
								? __( 'Lists every Group, Cover or Columns section of this page that has an HTML anchor (block settings › Advanced). The label is the block’s name in List View, or its first heading. Save the page to update the preview.', 'featherlite-blocks' )
								: undefined
						}
						onChange={ ( v ) => setAttributes( { source: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Name for screen readers', 'featherlite-blocks' ) }
						placeholder={ __( 'On this page', 'featherlite-blocks' ) }
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
				{ source === 'manual' && (
					<PanelBody title={ __( 'Links', 'featherlite-blocks' ) }>
						{ items.map( ( item, i ) => (
							<Flex key={ i } align="flex-end" style={ { marginBottom: 8 } }>
								<FlexBlock>
									<TextControl label={ __( 'Label', 'featherlite-blocks' ) } value={ item.label || '' } onChange={ ( v ) => setItem( i, { label: v } ) } __next40pxDefaultSize __nextHasNoMarginBottom />
								</FlexBlock>
								<FlexBlock>
									<TextControl label={ __( 'Anchor', 'featherlite-blocks' ) } prefix="#" value={ item.anchor || '' } onChange={ ( v ) => setItem( i, { anchor: v.replace( /^#/, '' ) } ) } __next40pxDefaultSize __nextHasNoMarginBottom />
								</FlexBlock>
								<FlexItem>
									<Button icon="no-alt" label={ __( 'Remove', 'featherlite-blocks' ) } onClick={ () => setAttributes( { items: items.filter( ( _, n ) => n !== i ) } ) } />
								</FlexItem>
							</Flex>
						) ) }
						<Button variant="secondary" onClick={ () => setAttributes( { items: [ ...items, { label: '', anchor: '' } ] } ) }>
							{ __( 'Add link', 'featherlite-blocks' ) }
						</Button>
					</PanelBody>
				) }
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender
					block="featherlite/section-nav"
					attributes={ { ...attributes, display: 'bar' } }
					urlQueryArgs={ postId ? { post_id: postId } : {} }
					skipBlockSupportAttributes
					EmptyResponsePlaceholder={ () => (
						<p className="fl-section-nav__empty">
							{ source === 'auto'
								? __( 'Section navigation: give your sections an HTML anchor (Advanced) and save to see the links here.', 'featherlite-blocks' )
								: __( 'Section navigation: add links in the block settings.', 'featherlite-blocks' ) }
						</p>
					) }
				/>
			</div>
		</>
	);
}
