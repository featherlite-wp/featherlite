import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, ToggleControl, Placeholder, Button } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import ServerSideRender from '@wordpress/server-side-render';

export default function Edit( { attributes, setAttributes } ) {
	const { category, count, orderBy, layout, columns, columnsTablet, columnsMobile, design, showImage, showRating, showRole, arrows, dots, loop, autoplay, interval } = attributes;

	const { terms, total } = useSelect( ( select ) => {
		const core = select( 'core' );
		const items = core.getEntityRecords( 'postType', 'fl_testimonial', { per_page: 1, _fields: 'id' } );
		return {
			terms: core.getEntityRecords( 'taxonomy', 'fl_testimonial_category', { per_page: -1, _fields: 'id,name' } ) || [],
			total: items === null ? null : items.length,
		};
	}, [] );

	const set = ( key ) => ( v ) => setAttributes( { [ key ]: v } );
	const range = ( key, label, min, max ) => (
		<RangeControl label={ label } value={ attributes[ key ] } min={ min } max={ max } onChange={ ( v ) => setAttributes( { [ key ]: v ?? min } ) } __next40pxDefaultSize __nextHasNoMarginBottom />
	);
	const toggle = ( key, label, help ) => (
		<ToggleControl label={ label } help={ help } checked={ attributes[ key ] } onChange={ set( key ) } __nextHasNoMarginBottom />
	);
	const select = ( key, label, options ) => (
		<SelectControl label={ label } value={ attributes[ key ] } options={ options } onChange={ set( key ) } __next40pxDefaultSize __nextHasNoMarginBottom />
	);

	const blockProps = useBlockProps();

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Testimonials', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Category', 'featherlite-blocks' ) }
						value={ String( category ) }
						options={ [ { label: __( 'All', 'featherlite-blocks' ), value: '0' }, ...terms.map( ( t ) => ( { label: t.name, value: String( t.id ) } ) ) ] }
						onChange={ ( v ) => setAttributes( { category: Number( v ) } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ range( 'count', __( 'How many', 'featherlite-blocks' ), 1, 30 ) }
					{ select( 'orderBy', __( 'Order', 'featherlite-blocks' ), [
						{ label: __( 'Custom order (Order field)', 'featherlite-blocks' ), value: 'menu_order' },
						{ label: __( 'Newest first', 'featherlite-blocks' ), value: 'date' },
						{ label: __( 'Random', 'featherlite-blocks' ), value: 'rand' },
					] ) }
				</PanelBody>
				<PanelBody title={ __( 'Layout', 'featherlite-blocks' ) }>
					{ select( 'layout', __( 'Layout', 'featherlite-blocks' ), [
						{ label: __( 'Grid', 'featherlite-blocks' ), value: 'grid' },
						{ label: __( 'Masonry', 'featherlite-blocks' ), value: 'masonry' },
						{ label: __( 'Carousel', 'featherlite-blocks' ), value: 'carousel' },
					] ) }
					{ range( 'columns', layout === 'carousel' ? __( 'Visible on desktop', 'featherlite-blocks' ) : __( 'Columns on desktop', 'featherlite-blocks' ), 1, 6 ) }
					{ range( 'columnsTablet', __( 'On tablet', 'featherlite-blocks' ), 1, 4 ) }
					{ range( 'columnsMobile', __( 'On mobile', 'featherlite-blocks' ), 1, 2 ) }
					{ select( 'design', __( 'Design', 'featherlite-blocks' ), [
						{ label: __( 'Card', 'featherlite-blocks' ), value: 'card' },
						{ label: __( 'Large quote mark', 'featherlite-blocks' ), value: 'quote' },
						{ label: __( 'Speech bubble', 'featherlite-blocks' ), value: 'bubble' },
						{ label: __( 'Centred', 'featherlite-blocks' ), value: 'centered' },
						{ label: __( 'Minimal', 'featherlite-blocks' ), value: 'minimal' },
					] ) }
					{ toggle( 'showImage', __( 'Photo', 'featherlite-blocks' ) ) }
					{ toggle( 'showRole', __( 'Role and company', 'featherlite-blocks' ) ) }
					{ toggle( 'showRating', __( 'Star rating', 'featherlite-blocks' ) ) }
				</PanelBody>
				{ layout === 'carousel' && (
					<PanelBody title={ __( 'Carousel', 'featherlite-blocks' ) }>
						{ toggle( 'arrows', __( 'Arrows', 'featherlite-blocks' ) ) }
						{ toggle( 'dots', __( 'Dots', 'featherlite-blocks' ) ) }
						{ toggle( 'loop', __( 'Loop back to the start', 'featherlite-blocks' ) ) }
						{ toggle( 'autoplay', __( 'Autoplay', 'featherlite-blocks' ), autoplay ? __( 'Pauses on hover and focus, adds a pause button, and stays off for visitors who prefer reduced motion.', 'featherlite-blocks' ) : undefined ) }
						{ autoplay && range( 'interval', __( 'Seconds per slide', 'featherlite-blocks' ), 2, 30 ) }
						<p className="components-base-control__help">{ __( 'The editor shows a grid; the carousel appears on the site.', 'featherlite-blocks' ) }</p>
					</PanelBody>
				) }
			</InspectorControls>
			<div { ...blockProps }>
				{ total === 0 ? (
					<Placeholder icon="format-quote" label={ __( 'Testimonials', 'featherlite-blocks' ) } instructions={ __( 'No testimonials yet. Add them under Testimonials in the admin menu.', 'featherlite-blocks' ) }>
						<Button variant="secondary" href="post-new.php?post_type=fl_testimonial" target="_blank">
							{ __( 'Add a testimonial', 'featherlite-blocks' ) }
						</Button>
					</Placeholder>
				) : (
					<ServerSideRender block="featherlite/testimonials" attributes={ { category, count, orderBy, layout, columns, columnsTablet, columnsMobile, design, showImage, showRating, showRole, arrows, dots, loop, autoplay, interval } } skipBlockSupportAttributes />
				) }
			</div>
		</>
	);
}
