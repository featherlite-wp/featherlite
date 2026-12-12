import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, ToggleControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import ServerSideRender from '@wordpress/server-side-render';

const TAXONOMY = { post: 'category', fl_portfolio: 'fl_portfolio_category' };

export default function Edit( { attributes, setAttributes } ) {
	const { postType, category, count, orderBy, showNumber, meta, image } = attributes;
	const tax = TAXONOMY[ postType ];

	const { types, terms } = useSelect(
		( select ) => {
			const core = select( 'core' );
			return {
				types: ( core.getPostTypes( { per_page: -1 } ) || [] ).filter( ( t ) => [ 'post', 'page', 'fl_portfolio' ].includes( t.slug ) ),
				terms: tax ? core.getEntityRecords( 'taxonomy', tax, { per_page: -1, _fields: 'id,name' } ) || [] : [],
			};
		},
		[ tax ]
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Items', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Show', 'featherlite-blocks' ) }
						value={ postType }
						options={ types.map( ( t ) => ( { label: t.name, value: t.slug } ) ) }
						onChange={ ( v ) => setAttributes( { postType: v, category: 0, meta: v === 'page' && meta === 'category' ? 'none' : meta } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ tax && (
						<SelectControl
							label={ __( 'Category', 'featherlite-blocks' ) }
							value={ String( category ) }
							options={ [ { label: __( 'All', 'featherlite-blocks' ), value: '0' }, ...terms.map( ( t ) => ( { label: t.name, value: String( t.id ) } ) ) ] }
							onChange={ ( v ) => setAttributes( { category: Number( v ) } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
					<RangeControl label={ __( 'How many', 'featherlite-blocks' ) } value={ count } min={ 1 } max={ 20 } onChange={ ( v ) => setAttributes( { count: v || 1 } ) } __next40pxDefaultSize __nextHasNoMarginBottom />
					<SelectControl
						label={ __( 'Order', 'featherlite-blocks' ) }
						value={ orderBy }
						options={ [
							{ label: __( 'Newest first', 'featherlite-blocks' ), value: 'date' },
							{ label: __( 'Custom order (Order field)', 'featherlite-blocks' ), value: 'menu_order' },
							{ label: __( 'Title A–Z', 'featherlite-blocks' ), value: 'title' },
							{ label: __( 'Random', 'featherlite-blocks' ), value: 'rand' },
						] }
						onChange={ ( v ) => setAttributes( { orderBy: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
				<PanelBody title={ __( 'Display', 'featherlite-blocks' ) }>
					<ToggleControl label={ __( 'Numbers', 'featherlite-blocks' ) } checked={ showNumber } onChange={ ( v ) => setAttributes( { showNumber: v } ) } __nextHasNoMarginBottom />
					<SelectControl
						label={ __( 'Beside the title', 'featherlite-blocks' ) }
						value={ meta }
						options={ [
							{ label: __( 'Nothing', 'featherlite-blocks' ), value: 'none' },
							{ label: __( 'Category', 'featherlite-blocks' ), value: 'category' },
							{ label: __( 'Date', 'featherlite-blocks' ), value: 'date' },
						] }
						onChange={ ( v ) => setAttributes( { meta: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Image on hover', 'featherlite-blocks' ) }
						value={ image }
						options={ [
							{ label: __( 'Follows the cursor', 'featherlite-blocks' ), value: 'follow' },
							{ label: __( 'Beside the list', 'featherlite-blocks' ), value: 'side' },
							{ label: __( 'No image', 'featherlite-blocks' ), value: 'none' },
						] }
						help={ __( 'Uses the featured image. Not shown on touch screens.', 'featherlite-blocks' ) }
						onChange={ ( v ) => setAttributes( { image: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender block="featherlite/list-title" attributes={ attributes } skipBlockSupportAttributes />
			</div>
		</>
	);
}
