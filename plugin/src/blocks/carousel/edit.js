import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
	ButtonBlockAppender,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, TextControl, ToggleControl } from '@wordpress/components';

const card = ( title ) => [
	'core/group',
	{ className: 'is-style-card', style: { spacing: { padding: { top: 'var:preset|spacing|40', bottom: 'var:preset|spacing|40', left: 'var:preset|spacing|40', right: 'var:preset|spacing|40' } } } },
	[
		[ 'core/heading', { level: 3, content: title } ],
		[ 'core/paragraph', { placeholder: __( 'Slide content…', 'featherlite-blocks' ) } ],
	],
];

const TEMPLATE = [
	card( __( 'Slide one', 'featherlite-blocks' ) ),
	card( __( 'Slide two', 'featherlite-blocks' ) ),
	card( __( 'Slide three', 'featherlite-blocks' ) ),
	card( __( 'Slide four', 'featherlite-blocks' ) ),
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { perView, perViewTablet, perViewMobile, gap, effect, arrows, arrowsOutside, dots, loop, autoplay, interval, label } = attributes;
	const canFade = perView === 1;

	const blockProps = useBlockProps( {
		style: { '--fl-pv': perView, '--fl-gap': `${ gap }px` },
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-featherlite-carousel__track' },
		{
			template: TEMPLATE,
			orientation: 'horizontal',
			renderAppender: () => <ButtonBlockAppender rootClientId={ clientId } />,
		}
	);

	const range = ( key, text, min, max ) => (
		<RangeControl
			label={ text }
			value={ attributes[ key ] }
			min={ min }
			max={ max }
			onChange={ ( v ) => setAttributes( { [ key ]: v ?? min } ) }
			__next40pxDefaultSize
			__nextHasNoMarginBottom
		/>
	);
	const toggle = ( key, text, help ) => (
		<ToggleControl
			label={ text }
			help={ help }
			checked={ attributes[ key ] }
			onChange={ ( v ) => setAttributes( { [ key ]: v } ) }
			__nextHasNoMarginBottom
		/>
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Slides', 'featherlite-blocks' ) }>
					{ range( 'perView', __( 'Slides visible on desktop', 'featherlite-blocks' ), 1, 8 ) }
					{ effect !== 'fade' || ! canFade ? (
						<>
							{ range( 'perViewTablet', __( 'On tablet', 'featherlite-blocks' ), 1, 6 ) }
							{ range( 'perViewMobile', __( 'On mobile', 'featherlite-blocks' ), 1, 4 ) }
						</>
					) : null }
					{ range( 'gap', __( 'Space between slides (px)', 'featherlite-blocks' ), 0, 80 ) }
					{ canFade && (
						<SelectControl
							label={ __( 'Transition', 'featherlite-blocks' ) }
							value={ effect }
							options={ [
								{ label: __( 'Slide', 'featherlite-blocks' ), value: 'slide' },
								{ label: __( 'Fade', 'featherlite-blocks' ), value: 'fade' },
							] }
							onChange={ ( v ) => setAttributes( { effect: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
					<p className="components-base-control__help">
						{ __( 'Each block inside is one slide. Add a Group to put several blocks on one slide.', 'featherlite-blocks' ) }
					</p>
				</PanelBody>
				<PanelBody title={ __( 'Navigation', 'featherlite-blocks' ) }>
					{ toggle( 'arrows', __( 'Arrows', 'featherlite-blocks' ) ) }
					{ arrows && toggle( 'arrowsOutside', __( 'Arrows outside the slides', 'featherlite-blocks' ) ) }
					{ toggle( 'dots', __( 'Dots', 'featherlite-blocks' ) ) }
					{ toggle( 'loop', __( 'Loop back to the start', 'featherlite-blocks' ) ) }
					{ toggle(
						'autoplay',
						__( 'Autoplay', 'featherlite-blocks' ),
						autoplay ? __( 'Pauses on hover and focus, adds a pause button, and stays off for visitors who prefer reduced motion.', 'featherlite-blocks' ) : undefined
					) }
					{ autoplay && range( 'interval', __( 'Seconds per slide', 'featherlite-blocks' ), 2, 30 ) }
					<TextControl
						label={ __( 'Name for screen readers', 'featherlite-blocks' ) }
						placeholder={ __( 'Carousel', 'featherlite-blocks' ) }
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
