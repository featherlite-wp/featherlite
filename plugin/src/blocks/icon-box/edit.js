import { __ } from '@wordpress/i18n';
import {
	AlignmentControl,
	BlockControls,
	InnerBlocks,
	InspectorControls,
	useBlockProps,
	useInnerBlocksProps,
	useSettings,
} from '@wordpress/block-editor';
import {
	BaseControl,
	ColorPalette,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';

import IconPicker, { SvgIcon, SHAPES } from '../../shared/icon-picker';

const TEMPLATE = [
	[ 'core/heading', { level: 3, placeholder: __( 'Feature title', 'featherlite-blocks' ) } ],
	[ 'core/paragraph', { placeholder: __( 'Describe the feature in a sentence or two.', 'featherlite-blocks' ) } ],
];

const ColorField = ( { label, value, onChange } ) => {
	const [ palette ] = useSettings( 'color.palette' );
	return (
		<BaseControl label={ label } __nextHasNoMarginBottom>
			<ColorPalette colors={ palette || [] } value={ value } onChange={ ( v ) => onChange( v || '' ) } clearable />
		</BaseControl>
	);
};

export default function Edit( { attributes, setAttributes } ) {
	const {
		icon,
		iconName,
		iconSize,
		iconShape,
		iconColor,
		iconBackground,
		layout,
		textAlign,
		verticalAlign,
		url,
		newTab,
		linkLabel,
		hover,
	} = attributes;

	const blockProps = useBlockProps( {
		className: [
			`is-layout-${ layout }`,
			layout !== 'top' && verticalAlign === 'center' && 'is-vertically-centered',
			textAlign && `has-text-align-${ textAlign }`,
			hover && `has-hover-${ hover }`,
		]
			.filter( Boolean )
			.join( ' ' ),
		style: { '--fl-icon-size': `${ iconSize }px` },
	} );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-featherlite-icon-box__content' },
		{ template: TEMPLATE, templateLock: false }
	);

	return (
		<>
			<BlockControls group="block">
				<AlignmentControl value={ textAlign } onChange={ ( v ) => setAttributes( { textAlign: v || '' } ) } />
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Icon', 'featherlite-blocks' ) }>
					<IconPicker
						svg={ icon }
						name={ iconName }
						allowNone
						onChange={ ( svg, name ) => setAttributes( { icon: svg, iconName: name } ) }
					/>
					<RangeControl
						label={ __( 'Size (px)', 'featherlite-blocks' ) }
						value={ iconSize }
						min={ 16 }
						max={ 160 }
						onChange={ ( v ) => setAttributes( { iconSize: v || 40 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Background shape', 'featherlite-blocks' ) }
						value={ iconShape }
						options={ SHAPES }
						onChange={ ( v ) => setAttributes( { iconShape: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ColorField
						label={ __( 'Icon colour', 'featherlite-blocks' ) }
						value={ iconColor }
						onChange={ ( v ) => setAttributes( { iconColor: v } ) }
					/>
					{ iconShape && (
						<ColorField
							label={ __( 'Shape colour', 'featherlite-blocks' ) }
							value={ iconBackground }
							onChange={ ( v ) => setAttributes( { iconBackground: v } ) }
						/>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Layout', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Icon position', 'featherlite-blocks' ) }
						value={ layout }
						options={ [
							{ label: __( 'Above the text', 'featherlite-blocks' ), value: 'top' },
							{ label: __( 'Before the text', 'featherlite-blocks' ), value: 'start' },
							{ label: __( 'After the text', 'featherlite-blocks' ), value: 'end' },
						] }
						onChange={ ( v ) => setAttributes( { layout: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ layout !== 'top' && (
						<ToggleControl
							label={ __( 'Centre the icon vertically', 'featherlite-blocks' ) }
							checked={ verticalAlign === 'center' }
							onChange={ ( v ) => setAttributes( { verticalAlign: v ? 'center' : 'top' } ) }
							__nextHasNoMarginBottom
						/>
					) }
					<SelectControl
						label={ __( 'Hover effect', 'featherlite-blocks' ) }
						value={ hover }
						options={ [
							{ label: __( 'None', 'featherlite-blocks' ), value: '' },
							{ label: __( 'Lift', 'featherlite-blocks' ), value: 'lift' },
							{ label: __( 'Shadow', 'featherlite-blocks' ), value: 'shadow' },
							{ label: __( 'Icon fills with colour', 'featherlite-blocks' ), value: 'fill' },
						] }
						onChange={ ( v ) => setAttributes( { hover: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
				<PanelBody title={ __( 'Link', 'featherlite-blocks' ) } initialOpen={ !! url }>
					<TextControl
						label={ __( 'Link the whole box to', 'featherlite-blocks' ) }
						type="url"
						placeholder="https://"
						value={ url }
						onChange={ ( v ) => setAttributes( { url: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ url && (
						<>
							<TextControl
								label={ __( 'Link text for screen readers', 'featherlite-blocks' ) }
								help={ __( 'Defaults to the box heading.', 'featherlite-blocks' ) }
								value={ linkLabel }
								onChange={ ( v ) => setAttributes( { linkLabel: v } ) }
								__next40pxDefaultSize
								__nextHasNoMarginBottom
							/>
							<ToggleControl
								label={ __( 'Open in a new tab', 'featherlite-blocks' ) }
								checked={ newTab }
								onChange={ ( v ) => setAttributes( { newTab: v } ) }
								__nextHasNoMarginBottom
							/>
						</>
					) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ icon && (
					<SvgIcon
						svg={ icon }
						className={ 'wp-block-featherlite-icon-box__icon' + ( iconShape ? ` is-shape-${ iconShape }` : '' ) }
						style={ { color: iconColor || undefined, backgroundColor: iconBackground || undefined } }
					/>
				) }
				<div { ...innerBlocksProps } />
			</div>
		</>
	);
}
