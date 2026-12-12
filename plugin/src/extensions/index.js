/**
 * Featherlite block extensions: editor controls.
 *
 * Settings are stored as block attributes only. The plugin adds classes and
 * markup on the server when the page renders (see includes/extensions.php).
 */
import { __ } from '@wordpress/i18n';
import { addFilter } from '@wordpress/hooks';
import { getBlockType } from '@wordpress/blocks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls, useSettings } from '@wordpress/block-editor';
import {
	BaseControl,
	ColorPalette,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	__experimentalNumberControl as NumberControl,
} from '@wordpress/components';

import './editor.scss';
import '../shared/icon-picker.scss';

const SECTION_BLOCKS = [ 'core/group', 'core/cover' ];

const EXTRA_ATTRIBUTES = {
	'*': { flHide: { type: 'object' }, flAnim: { type: 'object' } },
	'core/group': {
		flShapeTop: { type: 'object' },
		flShapeBottom: { type: 'object' },
		flAnimatedBg: { type: 'object' },
		flVideoBg: { type: 'object' },
	},
	'core/cover': {
		flShapeTop: { type: 'object' },
		flShapeBottom: { type: 'object' },
		flAnimatedBg: { type: 'object' },
		flParallax: { type: 'object' },
		flVideoBg: { type: 'object' },
	},
	'core/column': { flColumn: { type: 'object' } },
	'core/columns': { flReverseMobile: { type: 'boolean' } },
};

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
