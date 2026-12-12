/**
 * Featherlite block extensions: editor controls.
 *
 * Settings are stored as block attributes only. The plugin adds classes and
 * markup on the server when the page renders (see includes/extensions.php).
 */
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { useSelect } from '@wordpress/data';
import { getBlockType } from '@wordpress/blocks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls, MediaUpload, MediaUploadCheck, useSettings } from '@wordpress/block-editor';
import {
	BaseControl,
	Button,
	ColorPalette,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	__experimentalNumberControl as NumberControl,
} from '@wordpress/components';

import './content-types';
import './page-settings';
import './editor.scss';
import '../shared/icon-picker.scss';

const SECTION_BLOCKS = [ 'core/group', 'core/cover' ];

const EXTRA_ATTRIBUTES = {
	'*': { flHide: { type: 'object' }, flAnim: { type: 'object' } },
	'core/group': {
		flHeader: { type: 'object' },
		flHeaderSkin: { type: 'string' },
		flShapeTop: { type: 'object' },
		flShapeBottom: { type: 'object' },
		flAnimatedBg: { type: 'object' },
		flVideoBg: { type: 'object' },
	},
	'core/cover': {
		flHeaderSkin: { type: 'string' },
		flShapeTop: { type: 'object' },
		flShapeBottom: { type: 'object' },
		flAnimatedBg: { type: 'object' },
		flParallax: { type: 'object' },
		flVideoBg: { type: 'object' },
	},
	'core/column': { flColumn: { type: 'object' } },
	'core/columns': { flReverseMobile: { type: 'boolean' } },
	'core/gallery': { flGallery: { type: 'object' } },
	'core/query': { flCarousel: { type: 'object' }, flQuery: { type: 'object' } },
	'core/navigation': { flNav: { type: 'object' } },
};

// The Mega Menu can go inside Navigation.
addFilter( 'blocks.registerBlockType', 'featherlite/extensions/mega-menu', ( settings, name ) => {
	if ( name === 'core/navigation' && Array.isArray( settings.allowedBlocks ) && ! settings.allowedBlocks.includes( 'featherlite/mega-menu' ) ) {
		return { ...settings, allowedBlocks: [ ...settings.allowedBlocks, 'featherlite/mega-menu' ] };
	}
	return settings;
} );

const supportsExtensions = ( settings ) =>
	settings?.supports?.className !== false && ! settings?.parent?.includes?.( 'core/post-template' );

/* 1. Attributes */
addFilter( 'blocks.registerBlockType', 'featherlite/extensions/attributes', ( settings, name ) => {
	if ( ! supportsExtensions( settings ) ) {
		return settings;
	}
	return {
		...settings,
		attributes: {
			...settings.attributes,
			...EXTRA_ATTRIBUTES[ '*' ],
			...( EXTRA_ATTRIBUTES[ name ] || {} ),
		},
	};
} );

/* Helpers */
const useUpdater = ( attributes, setAttributes, key ) => {
	const value = attributes[ key ] || {};
	const update = ( patch ) => {
		const next = { ...value, ...patch };
		Object.keys( next ).forEach( ( k ) => {
			if ( next[ k ] === undefined || next[ k ] === '' || next[ k ] === false ) {
				delete next[ k ];
			}
		} );
		setAttributes( { [ key ]: Object.keys( next ).length ? next : undefined } );
	};
	return [ value, update ];
};

const ColorField = ( { label, value, onChange } ) => {
	const [ palette ] = useSettings( 'color.palette' );
	return (
		<BaseControl label={ label } __nextHasNoMarginBottom>
			<ColorPalette colors={ palette || [] } value={ value } onChange={ onChange } clearable />
		</BaseControl>
	);
};

const ANIMATIONS = [
	{ label: __( 'None', 'featherlite-blocks' ), value: '' },
	{ label: __( 'Fade in', 'featherlite-blocks' ), value: 'fade' },
	{ label: __( 'Fade in up', 'featherlite-blocks' ), value: 'fade-up' },
	{ label: __( 'Fade in down', 'featherlite-blocks' ), value: 'fade-down' },
	{ label: __( 'Fade in from right', 'featherlite-blocks' ), value: 'fade-left' },
	{ label: __( 'Fade in from left', 'featherlite-blocks' ), value: 'fade-right' },
	{ label: __( 'Zoom in', 'featherlite-blocks' ), value: 'zoom-in' },
	{ label: __( 'Zoom out', 'featherlite-blocks' ), value: 'zoom-out' },
];

const TEXT_BLOCKS = [ 'core/heading', 'core/paragraph' ];
const WORDS_OPTION = { label: __( 'Reveal word by word', 'featherlite-blocks' ), value: 'words' };

const SHAPES = [
	{ label: __( 'None', 'featherlite-blocks' ), value: '' },
	{ label: __( 'Wave', 'featherlite-blocks' ), value: 'wave' },
	{ label: __( 'Curve', 'featherlite-blocks' ), value: 'curve' },
	{ label: __( 'Curve (inward)', 'featherlite-blocks' ), value: 'curve-in' },
	{ label: __( 'Curve (asymmetric)', 'featherlite-blocks' ), value: 'curve-asym' },
	{ label: __( 'Tilt', 'featherlite-blocks' ), value: 'tilt' },
	{ label: __( 'Triangle', 'featherlite-blocks' ), value: 'triangle' },
	{ label: __( 'Arrow', 'featherlite-blocks' ), value: 'arrow' },
	{ label: __( 'Round split', 'featherlite-blocks' ), value: 'round-split' },
	{ label: __( 'Torn edge', 'featherlite-blocks' ), value: 'torn' },
];

/* Panels */
const VisibilityPanel = ( { attributes, setAttributes } ) => {
	const [ hide, update ] = useUpdater( attributes, setAttributes, 'flHide' );
	return (
		<PanelBody title={ __( 'Visibility', 'featherlite-blocks' ) } initialOpen={ false }>
			{ [
				[ 'mobile', __( 'Hide on mobile', 'featherlite-blocks' ) ],
				[ 'tablet', __( 'Hide on tablet', 'featherlite-blocks' ) ],
				[ 'desktop', __( 'Hide on desktop', 'featherlite-blocks' ) ],
			].map( ( [ key, label ] ) => (
				<ToggleControl
					key={ key }
					label={ label }
					checked={ !! hide[ key ] }
					onChange={ ( v ) => update( { [ key ]: v } ) }
					__nextHasNoMarginBottom
				/>
			) ) }
			<p className="components-base-control__help">
				{ __( 'Mobile is below 768px, tablet 768–1023px. Blocks stay visible in the editor.', 'featherlite-blocks' ) }
			</p>
		</PanelBody>
	);
};

const AnimationPanel = ( { name, attributes, setAttributes } ) => {
	const [ anim, update ] = useUpdater( attributes, setAttributes, 'flAnim' );
	const options = TEXT_BLOCKS.includes( name ) ? [ ...ANIMATIONS, WORDS_OPTION ] : ANIMATIONS;
	return (
		<PanelBody title={ __( 'Animation', 'featherlite-blocks' ) } initialOpen={ false }>
			<SelectControl
				label={ __( 'Animate on scroll', 'featherlite-blocks' ) }
				value={ anim.type || '' }
				options={ options }
				onChange={ ( v ) => update( { type: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			{ anim.type && (
				<>
					<ToggleControl
						label={ __( 'Longer distance', 'featherlite-blocks' ) }
						checked={ !! anim.far }
						onChange={ ( v ) => update( { far: v } ) }
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Delay (ms)', 'featherlite-blocks' ) }
						value={ anim.delay || 0 }
						min={ 0 }
						max={ 2000 }
						step={ 50 }
						onChange={ ( v ) => update( { delay: v || undefined } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Duration (ms)', 'featherlite-blocks' ) }
						value={ anim.duration || 700 }
						min={ 200 }
						max={ 2500 }
						step={ 50 }
						onChange={ ( v ) => update( { duration: v === 700 ? undefined : v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</>
			) }
		</PanelBody>
	);
};

const ShapeFields = ( { label, value, onChange } ) => (
	<>
		<SelectControl
			label={ label }
			value={ value.type || '' }
			options={ SHAPES }
			onChange={ ( v ) => onChange( { type: v } ) }
			__next40pxDefaultSize
			__nextHasNoMarginBottom
		/>
		{ value.type && (
			<>
				<ColorField
					label={ __( 'Colour (usually the next section’s background)', 'featherlite-blocks' ) }
					value={ value.color }
					onChange={ ( v ) => onChange( { color: v } ) }
				/>
				<RangeControl
					label={ __( 'Height (px)', 'featherlite-blocks' ) }
					value={ value.height || 80 }
					min={ 20 }
					max={ 300 }
					onChange={ ( v ) => onChange( { height: v } ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
				<ToggleControl
					label={ __( 'Flip horizontally', 'featherlite-blocks' ) }
					checked={ !! value.flip }
					onChange={ ( v ) => onChange( { flip: v } ) }
					__nextHasNoMarginBottom
				/>
			</>
		) }
	</>
);

const SectionPanels = ( { name, attributes, setAttributes } ) => {
	const [ top, updateTop ] = useUpdater( attributes, setAttributes, 'flShapeTop' );
	const [ bottom, updateBottom ] = useUpdater( attributes, setAttributes, 'flShapeBottom' );
	const [ bg, updateBg ] = useUpdater( attributes, setAttributes, 'flAnimatedBg' );
	const [ px, updatePx ] = useUpdater( attributes, setAttributes, 'flParallax' );
	const [ vbg, updateVbg ] = useUpdater( attributes, setAttributes, 'flVideoBg' );

	return (
		<>
			{ attributes.tagName !== 'header' && (
				<PanelBody title={ __( 'Header over this section', 'featherlite-blocks' ) } initialOpen={ false }>
					<SelectControl
						label={ __( 'Sticky header text', 'featherlite-blocks' ) }
						help={ __( 'While this section is under a sticky header, the header turns transparent with this text colour. Use it on dark or full-image sections.', 'featherlite-blocks' ) }
						value={ attributes.flHeaderSkin || '' }
						options={ [
							{ label: __( 'No change', 'featherlite-blocks' ), value: '' },
							{ label: __( 'Light text (dark section)', 'featherlite-blocks' ), value: 'light' },
							{ label: __( 'Dark text (light section)', 'featherlite-blocks' ), value: 'dark' },
						] }
						onChange={ ( v ) => setAttributes( { flHeaderSkin: v || undefined } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			) }

			<PanelBody title={ __( 'Shape dividers', 'featherlite-blocks' ) } initialOpen={ false }>
				<ShapeFields label={ __( 'Top', 'featherlite-blocks' ) } value={ top } onChange={ updateTop } />
				<hr />
				<ShapeFields label={ __( 'Bottom', 'featherlite-blocks' ) } value={ bottom } onChange={ updateBottom } />
			</PanelBody>

			{ name === 'core/cover' && (
				<PanelBody title={ __( 'Parallax', 'featherlite-blocks' ) } initialOpen={ false }>
					<SelectControl
						label={ __( 'Background movement on scroll', 'featherlite-blocks' ) }
						value={ px.type || '' }
						options={ [
							{ label: __( 'None', 'featherlite-blocks' ), value: '' },
							{ label: __( 'Vertical', 'featherlite-blocks' ), value: 'vertical' },
							{ label: __( 'Horizontal, to the left', 'featherlite-blocks' ), value: 'left' },
							{ label: __( 'Horizontal, to the right', 'featherlite-blocks' ), value: 'right' },
						] }
						onChange={ ( v ) => updatePx( { type: v } ) }
						help={ __( 'Turn off the block’s “Fixed background” option when using this.', 'featherlite-blocks' ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ px.type && (
						<RangeControl
							label={ __( 'Strength (px)', 'featherlite-blocks' ) }
							value={ px.strength || 80 }
							min={ 20 }
							max={ 250 }
							onChange={ ( v ) => updatePx( { strength: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
				</PanelBody>
			) }

			<PanelBody title={ __( 'Video background', 'featherlite-blocks' ) } initialOpen={ false }>
				<TextControl
					label={ __( 'YouTube, Vimeo or video file link', 'featherlite-blocks' ) }
					type="url"
					value={ vbg.url || '' }
					onChange={ ( v ) => updateVbg( { url: v } ) }
					placeholder="https://"
					help={ __( 'Plays muted and looped behind the content. Loads after the page, never for visitors who prefer reduced motion. YouTube and Vimeo are contacted when it loads.', 'featherlite-blocks' ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
				{ vbg.url && (
					<ToggleControl
						label={ __( 'Also play on phones', 'featherlite-blocks' ) }
						help={ __( 'Off saves mobile data; the block’s background image or colour shows instead.', 'featherlite-blocks' ) }
						checked={ !! vbg.mobile }
						onChange={ ( v ) => updateVbg( { mobile: v } ) }
						__nextHasNoMarginBottom
					/>
				) }
			</PanelBody>

			<PanelBody title={ __( 'Animated background', 'featherlite-blocks' ) } initialOpen={ false }>
				<ToggleControl
					label={ __( 'Shift between two colours', 'featherlite-blocks' ) }
					checked={ !! bg.enabled }
					onChange={ ( v ) => updateBg( { enabled: v } ) }
					__nextHasNoMarginBottom
				/>
				{ bg.enabled && (
					<>
						<ColorField label={ __( 'First colour', 'featherlite-blocks' ) } value={ bg.color1 } onChange={ ( v ) => updateBg( { color1: v } ) } />
						<ColorField label={ __( 'Second colour', 'featherlite-blocks' ) } value={ bg.color2 } onChange={ ( v ) => updateBg( { color2: v } ) } />
						<RangeControl
							label={ __( 'Cycle length (seconds)', 'featherlite-blocks' ) }
							value={ bg.speed || 12 }
							min={ 3 }
							max={ 60 }
							onChange={ ( v ) => updateBg( { speed: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					</>
				) }
			</PanelBody>
		</>
	);
};

const ColumnPanel = ( { attributes, setAttributes } ) => {
	const [ col, update ] = useUpdater( attributes, setAttributes, 'flColumn' );
	return (
		<PanelBody title={ __( 'Column options', 'featherlite-blocks' ) } initialOpen={ false }>
			<ToggleControl
				label={ __( 'Sticky while scrolling', 'featherlite-blocks' ) }
				help={ __( 'Desktop and tablet only.', 'featherlite-blocks' ) }
				checked={ !! col.sticky }
				onChange={ ( v ) => update( { sticky: v } ) }
				__nextHasNoMarginBottom
			/>
			{ col.sticky && (
				<RangeControl
					label={ __( 'Distance from top (px)', 'featherlite-blocks' ) }
					value={ col.stickyOffset ?? 24 }
					min={ 0 }
					max={ 300 }
					onChange={ ( v ) => update( { stickyOffset: v } ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
			) }
			<TextControl
				label={ __( 'Link the whole column to', 'featherlite-blocks' ) }
				type="url"
				value={ col.link || '' }
				onChange={ ( v ) => update( { link: v } ) }
				placeholder="https://"
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			{ col.link && (
				<>
					<TextControl
						label={ __( 'Link text for screen readers', 'featherlite-blocks' ) }
						value={ col.linkLabel || '' }
						onChange={ ( v ) => update( { linkLabel: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Open in a new tab', 'featherlite-blocks' ) }
						checked={ !! col.linkNewTab }
						onChange={ ( v ) => update( { linkNewTab: v } ) }
						__nextHasNoMarginBottom
					/>
				</>
			) }
			<NumberControl
				label={ __( 'Order on mobile', 'featherlite-blocks' ) }
				help={ __( 'Lower numbers come first when columns stack. Leave empty to keep the normal order.', 'featherlite-blocks' ) }
				value={ col.orderMobile ?? '' }
				min={ -10 }
				max={ 10 }
				onChange={ ( v ) => update( { orderMobile: v === '' || v === undefined ? undefined : parseInt( v, 10 ) } ) }
				__next40pxDefaultSize
			/>
			<SelectControl
				label={ __( 'Extend background to screen edge', 'featherlite-blocks' ) }
				value={ col.expandBg || '' }
				options={ [
					{ label: __( 'No', 'featherlite-blocks' ), value: '' },
					{ label: __( 'Towards the start (left)', 'featherlite-blocks' ), value: 'start' },
					{ label: __( 'Towards the end (right)', 'featherlite-blocks' ), value: 'end' },
				] }
				onChange={ ( v ) => update( { expandBg: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
		</PanelBody>
	);
};

const ColumnsPanel = ( { attributes, setAttributes } ) =>
	attributes.isStackedOnMobile !== false ? (
		<PanelBody title={ __( 'Mobile', 'featherlite-blocks' ) } initialOpen={ false }>
			<ToggleControl
				label={ __( 'Reverse order when stacked', 'featherlite-blocks' ) }
				checked={ !! attributes.flReverseMobile }
				onChange={ ( v ) => setAttributes( { flReverseMobile: v || undefined } ) }
				__nextHasNoMarginBottom
			/>
		</PanelBody>
	) : null;


/* Slider options shared by Gallery and Query Loop. */
const SliderFields = ( { value, update, showEffect } ) => (
	<>
		{ showEffect && (
			<SelectControl
				label={ __( 'Transition', 'featherlite-blocks' ) }
				value={ value.effect || 'slide' }
				options={ [
					{ label: __( 'Slide', 'featherlite-blocks' ), value: 'slide' },
					{ label: __( 'Fade', 'featherlite-blocks' ), value: 'fade' },
				] }
				onChange={ ( v ) => update( { effect: v === 'slide' ? undefined : v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
		) }
		<ToggleControl
			label={ __( 'Arrows', 'featherlite-blocks' ) }
			checked={ value.arrows !== false }
			onChange={ ( v ) => update( { arrows: v ? undefined : false } ) }
			__nextHasNoMarginBottom
		/>
		{ value.arrows !== false && (
			<ToggleControl
				label={ __( 'Arrows outside the slides', 'featherlite-blocks' ) }
				checked={ !! value.arrowsOutside }
				onChange={ ( v ) => update( { arrowsOutside: v } ) }
				__nextHasNoMarginBottom
			/>
		) }
		<ToggleControl
			label={ __( 'Dots', 'featherlite-blocks' ) }
			checked={ value.dots !== false }
			onChange={ ( v ) => update( { dots: v ? undefined : false } ) }
			__nextHasNoMarginBottom
		/>
		<ToggleControl
			label={ __( 'Loop back to the start', 'featherlite-blocks' ) }
			checked={ !! value.loop }
			onChange={ ( v ) => update( { loop: v } ) }
			__nextHasNoMarginBottom
		/>
		<ToggleControl
			label={ __( 'Autoplay', 'featherlite-blocks' ) }
			help={ value.autoplay ? __( 'Pauses on hover and focus, adds a pause button, and stays off for visitors who prefer reduced motion.', 'featherlite-blocks' ) : undefined }
			checked={ !! value.autoplay }
			onChange={ ( v ) => update( { autoplay: v } ) }
			__nextHasNoMarginBottom
		/>
		{ value.autoplay && (
			<RangeControl
				label={ __( 'Seconds per slide', 'featherlite-blocks' ) }
				value={ value.interval || 5 }
				min={ 2 }
				max={ 30 }
				onChange={ ( v ) => update( { interval: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
		) }
	</>
);

const RATIOS = [
	{ label: __( 'Original shape', 'featherlite-blocks' ), value: 'auto' },
	{ label: '1:1', value: '1/1' },
	{ label: '4:3', value: '4/3' },
	{ label: '3:2', value: '3/2' },
	{ label: '16:9', value: '16/9' },
	{ label: '21:9', value: '21/9' },
	{ label: '3:4', value: '3/4' },
	{ label: '2:3', value: '2/3' },
];

const GalleryPanel = ( { attributes, setAttributes } ) => {
	const [ g, update ] = useUpdater( attributes, setAttributes, 'flGallery' );
	const layout = g.layout || '';
	const isSlider = layout === 'slider';
	return (
		<PanelBody title={ __( 'Layout and lightbox', 'featherlite-blocks' ) } initialOpen>
			<SelectControl
				label={ __( 'Layout', 'featherlite-blocks' ) }
				value={ layout }
				options={ [
					{ label: __( 'Default', 'featherlite-blocks' ), value: '' },
					{ label: __( 'Grid, columns per device', 'featherlite-blocks' ), value: 'grid' },
					{ label: __( 'Masonry', 'featherlite-blocks' ), value: 'masonry' },
					{ label: __( 'Carousel', 'featherlite-blocks' ), value: 'carousel' },
					{ label: __( 'Slider (one image at a time)', 'featherlite-blocks' ), value: 'slider' },
				] }
				onChange={ ( v ) => update( { layout: v } ) }
				help={ layout && ! isSlider ? __( 'Desktop columns use the Columns setting above.', 'featherlite-blocks' ) : undefined }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			{ layout && ! isSlider && (
				<>
					<RangeControl
						label={ __( 'Columns on tablet', 'featherlite-blocks' ) }
						value={ g.colsTablet || Math.min( attributes.columns || 3, 2 ) }
						min={ 1 }
						max={ 6 }
						onChange={ ( v ) => update( { colsTablet: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Columns on mobile', 'featherlite-blocks' ) }
						value={ g.colsMobile || 1 }
						min={ 1 }
						max={ 4 }
						onChange={ ( v ) => update( { colsMobile: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</>
			) }
			{ ( layout === 'carousel' || isSlider ) && (
				<>
					<SelectControl
						label={ __( 'Image shape', 'featherlite-blocks' ) }
						value={ g.ratio || ( isSlider ? '16/9' : '4/3' ) }
						options={ RATIOS }
						onChange={ ( v ) => update( { ratio: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SliderFields value={ g } update={ update } showEffect={ isSlider } />
				</>
			) }
			<SelectControl
				label={ __( 'Hover effect', 'featherlite-blocks' ) }
				value={ g.hover || '' }
				options={ [
					{ label: __( 'None', 'featherlite-blocks' ), value: '' },
					{ label: __( 'Zoom', 'featherlite-blocks' ), value: 'zoom' },
					{ label: __( 'Grayscale to colour', 'featherlite-blocks' ), value: 'grayscale' },
					{ label: __( 'Lift', 'featherlite-blocks' ), value: 'lift' },
					{ label: __( 'Show captions on hover', 'featherlite-blocks' ), value: 'caption' },
				] }
				onChange={ ( v ) => update( { hover: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			<ToggleControl
				label={ __( 'Open images in a lightbox', 'featherlite-blocks' ) }
				help={ __( 'Full-size images with previous/next. Images linked to another page keep their link.', 'featherlite-blocks' ) }
				checked={ !! g.lightbox }
				onChange={ ( v ) => update( { lightbox: v } ) }
				__nextHasNoMarginBottom
			/>
			{ ( layout === 'carousel' || isSlider ) && (
				<p className="components-base-control__help">
					{ __( 'The editor shows the images as a grid; the carousel appears on the site.', 'featherlite-blocks' ) }
				</p>
			) }
		</PanelBody>
	);
};

const QueryCarouselPanel = ( { attributes, setAttributes } ) => {
	const [ c, update ] = useUpdater( attributes, setAttributes, 'flCarousel' );
	return (
		<PanelBody title={ __( 'Carousel', 'featherlite-blocks' ) } initialOpen={ !! c.enabled }>
			<ToggleControl
				label={ __( 'Show the posts as a carousel', 'featherlite-blocks' ) }
				help={ __( 'Set how many posts to load under the query settings. Pagination is best turned off.', 'featherlite-blocks' ) }
				checked={ !! c.enabled }
				onChange={ ( v ) => update( { enabled: v } ) }
				__nextHasNoMarginBottom
			/>
			{ c.enabled && (
				<>
					<RangeControl
						label={ __( 'Posts visible on desktop', 'featherlite-blocks' ) }
						value={ c.perView || 3 }
						min={ 1 }
						max={ 6 }
						onChange={ ( v ) => update( { perView: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'On tablet', 'featherlite-blocks' ) }
						value={ c.perViewTablet || Math.min( c.perView || 3, 2 ) }
						min={ 1 }
						max={ 4 }
						onChange={ ( v ) => update( { perViewTablet: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'On mobile', 'featherlite-blocks' ) }
						value={ c.perViewMobile || 1 }
						min={ 1 }
						max={ 3 }
						onChange={ ( v ) => update( { perViewMobile: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SliderFields value={ c } update={ update } showEffect={ ( c.perView || 3 ) === 1 } />
				</>
			) }
		</PanelBody>
	);
};


const QueryPanel = ( { attributes, setAttributes } ) => {
	const [ q, update ] = useUpdater( attributes, setAttributes, 'flQuery' );
	const postType = attributes.query?.postType || 'post';
	const inherit = !! attributes.query?.inherit;
	const carousel = !! attributes.flCarousel?.enabled;
	const taxonomies = useSelect(
		( select ) => ( select( 'core' ).getTaxonomies( { type: postType, per_page: -1 } ) || [] ).filter( ( t ) => t.visibility?.publicly_queryable !== false || t.slug.startsWith( 'fl_' ) ),
		[ postType ]
	);
	const taxOptions = [
		{ label: __( 'Automatic', 'featherlite-blocks' ), value: '' },
		...taxonomies.map( ( t ) => ( { label: t.name, value: t.slug } ) ),
	];
	return (
		<>
			<PanelBody title={ __( 'Card style and columns', 'featherlite-blocks' ) } initialOpen={ false }>
				<SelectControl
					label={ __( 'Card style', 'featherlite-blocks' ) }
					value={ q.card || '' }
					options={ [
						{ label: __( 'None (as designed)', 'featherlite-blocks' ), value: '' },
						{ label: __( 'Card with border', 'featherlite-blocks' ), value: 'card' },
						{ label: __( 'Text over image', 'featherlite-blocks' ), value: 'overlay' },
						{ label: __( 'Text over image on hover', 'featherlite-blocks' ), value: 'overlay-hover' },
						{ label: __( 'List, image beside text', 'featherlite-blocks' ), value: 'list' },
					] }
					help={ __( 'Works with the Featured Image, Title, Date, Excerpt and Terms blocks inside Post Template. With a card style the whole card links to the post.', 'featherlite-blocks' ) }
					onChange={ ( v ) => update( { card: v } ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
				<SelectControl
					label={ __( 'Hover effect', 'featherlite-blocks' ) }
					value={ q.hover || '' }
					options={ [
						{ label: __( 'None', 'featherlite-blocks' ), value: '' },
						{ label: __( 'Zoom image', 'featherlite-blocks' ), value: 'zoom' },
						{ label: __( 'Grayscale to colour', 'featherlite-blocks' ), value: 'grayscale' },
						{ label: __( 'Lift', 'featherlite-blocks' ), value: 'lift' },
					] }
					onChange={ ( v ) => update( { hover: v } ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
				{ ! carousel && (
					<>
						<p className="components-base-control__help">
							{ __( 'For a grid, choose the Grid layout on Post Template; its column count is used on desktop.', 'featherlite-blocks' ) }
						</p>
						<RangeControl
							label={ __( 'Columns on tablet', 'featherlite-blocks' ) }
							value={ q.colsTablet }
							allowReset
							min={ 1 }
							max={ 6 }
							onChange={ ( v ) => update( { colsTablet: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
						<RangeControl
							label={ __( 'Columns on mobile', 'featherlite-blocks' ) }
							value={ q.colsMobile }
							allowReset
							min={ 1 }
							max={ 4 }
							onChange={ ( v ) => update( { colsMobile: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
						<ToggleControl
							label={ __( 'Masonry', 'featherlite-blocks' ) }
							help={ __( 'Items keep their own height and stack in columns (read top to bottom).', 'featherlite-blocks' ) }
							checked={ !! q.masonry }
							onChange={ ( v ) => update( { masonry: v } ) }
							__nextHasNoMarginBottom
						/>
					</>
				) }
			</PanelBody>
			{ ! carousel && (
				<PanelBody title={ __( 'Filter and load more', 'featherlite-blocks' ) } initialOpen={ false }>
					{ ! inherit ? (
						<>
							<ToggleControl
								label={ __( 'Category filter', 'featherlite-blocks' ) }
								help={ __( 'Links above the posts; results change without reloading the page.', 'featherlite-blocks' ) }
								checked={ !! q.filter }
								onChange={ ( v ) => update( { filter: v } ) }
								__nextHasNoMarginBottom
							/>
							{ q.filter && (
								<>
									<SelectControl
										label={ __( 'Filter by', 'featherlite-blocks' ) }
										value={ q.filterTax || '' }
										options={ taxOptions }
										onChange={ ( v ) => update( { filterTax: v } ) }
										__next40pxDefaultSize
										__nextHasNoMarginBottom
									/>
									<SelectControl
										label={ __( 'Filter style', 'featherlite-blocks' ) }
										value={ q.filterStyle || 'buttons' }
										options={ [
											{ label: __( 'Buttons', 'featherlite-blocks' ), value: 'buttons' },
											{ label: __( 'Pills', 'featherlite-blocks' ), value: 'pills' },
											{ label: __( 'Underline', 'featherlite-blocks' ), value: 'underline' },
										] }
										onChange={ ( v ) => update( { filterStyle: v } ) }
										__next40pxDefaultSize
										__nextHasNoMarginBottom
									/>
									<TextControl
										label={ __( '"All" label', 'featherlite-blocks' ) }
										placeholder={ __( 'All', 'featherlite-blocks' ) }
										value={ q.filterAll || '' }
										onChange={ ( v ) => update( { filterAll: v } ) }
										__next40pxDefaultSize
										__nextHasNoMarginBottom
									/>
								</>
							) }
						</>
					) : (
						<p className="components-base-control__help">
							{ __( 'The filter is for custom queries. This one follows the page (archive, search), so visitors use category links instead.', 'featherlite-blocks' ) }
						</p>
					) }
					<SelectControl
						label={ __( 'More posts', 'featherlite-blocks' ) }
						value={ q.loadMore || '' }
						options={ [
							{ label: __( 'Pagination links', 'featherlite-blocks' ), value: '' },
							{ label: __( 'Load more button', 'featherlite-blocks' ), value: 'button' },
							{ label: __( 'Load on scroll (infinite)', 'featherlite-blocks' ), value: 'scroll' },
						] }
						help={ q.loadMore ? __( 'Keep a Pagination block inside the query: it supplies the next page and stays as the fallback.', 'featherlite-blocks' ) : undefined }
						onChange={ ( v ) => update( { loadMore: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ q.loadMore && (
						<TextControl
							label={ __( 'Button text', 'featherlite-blocks' ) }
							placeholder={ __( 'Load more', 'featherlite-blocks' ) }
							value={ q.loadMoreLabel || '' }
							onChange={ ( v ) => update( { loadMoreLabel: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
				</PanelBody>
			) }
			<PanelBody title={ __( 'Related posts', 'featherlite-blocks' ) } initialOpen={ !! q.related }>
				<ToggleControl
					label={ __( 'Show related posts', 'featherlite-blocks' ) }
					help={ __( 'On a single post or project: shows items that share a category with it, and leaves it out.', 'featherlite-blocks' ) }
					checked={ !! q.related }
					onChange={ ( v ) => update( { related: v } ) }
					__nextHasNoMarginBottom
				/>
			</PanelBody>
		</>
	);
};


const LogoPicker = ( { id, onChange, label, dark } ) => {
	const logo = useSelect( ( select ) => ( id ? select( 'core' ).getMedia( id ) : null ), [ id ] );
	return (
		<BaseControl label={ label } __nextHasNoMarginBottom>
			<MediaUploadCheck>
				<MediaUpload
					allowedTypes={ [ 'image' ] }
					value={ id }
					onSelect={ ( m ) => onChange( m.id ) }
					render={ ( { open } ) => (
						<div className="fl-light-logo">
							{ logo?.source_url && <img src={ logo.source_url } alt="" style={ { maxWidth: '100%', maxHeight: 60, background: dark ? '#333' : '#f3f4f6', padding: 8 } } /> }
							<Button variant="secondary" onClick={ open }>
								{ id ? __( 'Replace', 'featherlite-blocks' ) : __( 'Choose image', 'featherlite-blocks' ) }
							</Button>
							{ id && (
								<Button variant="link" isDestructive onClick={ () => onChange( undefined ) }>
									{ __( 'Remove', 'featherlite-blocks' ) }
								</Button>
							) }
						</div>
					) }
				/>
			</MediaUploadCheck>
		</BaseControl>
	);
};

const HeaderPanel = ( { attributes, setAttributes } ) => {
	const [ h, update ] = useUpdater( attributes, setAttributes, 'flHeader' );
	return (
		<PanelBody title={ __( 'Header behaviour', 'featherlite-blocks' ) } initialOpen>
			<SelectControl
				label={ __( 'While scrolling', 'featherlite-blocks' ) }
				value={ h.sticky || '' }
				options={ [
					{ label: __( 'Scrolls away', 'featherlite-blocks' ), value: '' },
					{ label: __( 'Sticky', 'featherlite-blocks' ), value: 'sticky' },
					{ label: __( 'Sticky and smaller', 'featherlite-blocks' ), value: 'shrink' },
					{ label: __( 'Hide on scroll down, show on scroll up', 'featherlite-blocks' ), value: 'reveal' },
				] }
				onChange={ ( v ) => update( { sticky: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			<p className="components-base-control__help">
				{ __( 'Pages using the "Transparent header" template show the header over their first section:', 'featherlite-blocks' ) }
			</p>
			<SelectControl
				label={ __( 'Text on transparent pages', 'featherlite-blocks' ) }
				value={ h.overlayText || 'light' }
				options={ [
					{ label: __( 'Light (for dark images)', 'featherlite-blocks' ), value: 'light' },
					{ label: __( 'Dark (for light images)', 'featherlite-blocks' ), value: 'dark' },
				] }
				onChange={ ( v ) => update( { overlayText: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			<SelectControl
				label={ __( 'Logo on transparent pages', 'featherlite-blocks' ) }
				value={ h.overlayLogo || '' }
				options={ [
					{ label: __( 'Same logo', 'featherlite-blocks' ), value: '' },
					{ label: __( 'Make it white', 'featherlite-blocks' ), value: 'white' },
					{ label: __( 'A different image', 'featherlite-blocks' ), value: 'custom' },
				] }
				onChange={ ( v ) => update( { overlayLogo: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			{ h.overlayLogo === 'custom' && (
				<LogoPicker id={ h.lightLogo } onChange={ ( v ) => update( { lightLogo: v } ) } label={ __( 'Light logo', 'featherlite-blocks' ) } dark />
			) }
			<hr />
			<LogoPicker id={ h.stickyLogo } onChange={ ( v ) => update( { stickyLogo: v } ) } label={ __( 'Logo once scrolled (optional)', 'featherlite-blocks' ) } />
			<LogoPicker id={ h.mobileLogo } onChange={ ( v ) => update( { mobileLogo: v } ) } label={ __( 'Logo on phones (optional)', 'featherlite-blocks' ) } />
			<TextControl
				label={ __( 'Logo link (optional)', 'featherlite-blocks' ) }
				help={ __( 'Defaults to the home page.', 'featherlite-blocks' ) }
				type="url"
				value={ h.logoLink || '' }
				onChange={ ( v ) => update( { logoLink: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			) }
		</PanelBody>
	);
};

const NavPanel = ( { attributes, setAttributes } ) => {
	const [ n, update ] = useUpdater( attributes, setAttributes, 'flNav' );
	if ( attributes.overlayMenu === 'never' ) {
		return null;
	}
	return (
		<PanelBody title={ __( 'Mobile menu panel', 'featherlite-blocks' ) } initialOpen={ false }>
			<SelectControl
				label={ __( 'Opens as', 'featherlite-blocks' ) }
				value={ n.panel || '' }
				options={ [
					{ label: __( 'Full screen (default)', 'featherlite-blocks' ), value: '' },
					{ label: __( 'Panel from the right', 'featherlite-blocks' ), value: 'right' },
					{ label: __( 'Panel from the left', 'featherlite-blocks' ), value: 'left' },
					{ label: __( 'Drop down from the top', 'featherlite-blocks' ), value: 'top' },
				] }
				onChange={ ( v ) => update( { panel: v } ) }
				__next40pxDefaultSize
				__nextHasNoMarginBottom
			/>
			{ ( n.panel === 'right' || n.panel === 'left' ) && (
				<RangeControl
					label={ __( 'Panel width (px)', 'featherlite-blocks' ) }
					value={ n.width || 380 }
					min={ 260 }
					max={ 720 }
					step={ 10 }
					onChange={ ( v ) => update( { width: v } ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
			) }
			<p className="components-base-control__help">
				{ __( 'Colours come from the Navigation block’s Submenu & overlay colours.', 'featherlite-blocks' ) }
			</p>
		</PanelBody>
	);
};

/* 2. Controls */
const withControls = createHigherOrderComponent(
	( BlockEdit ) => ( props ) => {
		const { name, isSelected } = props;
		if ( ! isSelected || ! getBlockType( name )?.attributes?.flHide ) {
			return <BlockEdit { ...props } />;
		}
		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls>
					{ SECTION_BLOCKS.includes( name ) && <SectionPanels { ...props } /> }
					{ name === 'core/column' && <ColumnPanel { ...props } /> }
					{ name === 'core/columns' && <ColumnsPanel { ...props } /> }
					{ name === 'core/gallery' && <GalleryPanel { ...props } /> }
					{ name === 'core/query' && <QueryCarouselPanel { ...props } /> }
					{ name === 'core/query' && <QueryPanel { ...props } /> }
					{ name === 'core/group' && props.attributes.tagName === 'header' && <HeaderPanel { ...props } /> }
					{ name === 'core/navigation' && <NavPanel { ...props } /> }
					<AnimationPanel { ...props } />
					<VisibilityPanel { ...props } />
				</InspectorControls>
			</>
		);
	},
	'withFeatherliteControls'
);
addFilter( 'editor.BlockEdit', 'featherlite/extensions/controls', withControls );

/* 3. Editor hints: outline blocks that are hidden on some device. */
const withHints = createHigherOrderComponent(
	( BlockListBlock ) => ( props ) => {
		const fq = props.name === 'core/query' ? props.attributes?.flQuery : null;
		if ( fq && ( fq.card || fq.hover ) ) {
			props = {
				...props,
				className: [ props.className, 'fl-query', fq.card && `fl-cards--${ fq.card }`, fq.hover && `fl-query-hover-${ fq.hover }` ].filter( Boolean ).join( ' ' ),
			};
		}
		const hide = props.attributes?.flHide;
		if ( ! hide ) {
			return <BlockListBlock { ...props } />;
		}
		const devices = [ 'mobile', 'tablet', 'desktop' ].filter( ( d ) => hide[ d ] );
		if ( ! devices.length ) {
			return <BlockListBlock { ...props } />;
		}
		const className = [ props.className, 'fl-editor-hidden' ].filter( Boolean ).join( ' ' );
		const wrapperProps = {
			...props.wrapperProps,
			'data-fl-hidden': devices.join( ', ' ),
		};
		return <BlockListBlock { ...props } className={ className } wrapperProps={ wrapperProps } />;
	},
	'withFeatherliteHints'
);
addFilter( 'editor.BlockListBlock', 'featherlite/extensions/hints', withHints );
