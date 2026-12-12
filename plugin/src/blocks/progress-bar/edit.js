import { __ } from '@wordpress/i18n';
import { InspectorControls, RichText, useBlockProps, useSettings } from '@wordpress/block-editor';
import { BaseControl, ColorPalette, PanelBody, RangeControl, ToggleControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { label, value, showValue, height, barColor, trackColor, rounded, striped } = attributes;
	const [ palette ] = useSettings( 'color.palette' );

	const blockProps = useBlockProps( {
		className: [ 'is-in', rounded && 'is-rounded', striped && 'is-striped' ].filter( Boolean ).join( ' ' ),
		style: {
			'--fl-value': `${ value }%`,
			'--fl-height': `${ height }px`,
			'--fl-bar': barColor || undefined,
			'--fl-track': trackColor || undefined,
		},
	} );

	const color = ( key, labelText ) => (
		<BaseControl label={ labelText } __nextHasNoMarginBottom>
			<ColorPalette
				colors={ palette || [] }
				value={ attributes[ key ] }
				onChange={ ( v ) => setAttributes( { [ key ]: v || '' } ) }
				clearable
			/>
		</BaseControl>
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Progress', 'featherlite-blocks' ) }>
					<RangeControl
						label={ __( 'Value (%)', 'featherlite-blocks' ) }
						value={ value }
						min={ 0 }
						max={ 100 }
						onChange={ ( v ) => setAttributes( { value: v ?? 0 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Show percentage', 'featherlite-blocks' ) }
						checked={ showValue }
						onChange={ ( v ) => setAttributes( { showValue: v } ) }
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Bar height (px)', 'featherlite-blocks' ) }
						value={ height }
						min={ 2 }
						max={ 40 }
						onChange={ ( v ) => setAttributes( { height: v || 8 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Rounded ends', 'featherlite-blocks' ) }
						checked={ rounded }
						onChange={ ( v ) => setAttributes( { rounded: v } ) }
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Striped', 'featherlite-blocks' ) }
						checked={ striped }
						onChange={ ( v ) => setAttributes( { striped: v } ) }
						__nextHasNoMarginBottom
					/>
					{ color( 'barColor', __( 'Bar colour', 'featherlite-blocks' ) ) }
					{ color( 'trackColor', __( 'Track colour', 'featherlite-blocks' ) ) }
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<div className="wp-block-featherlite-progress-bar__header">
					<RichText
						tagName="span"
						className="wp-block-featherlite-progress-bar__label"
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
						placeholder={ __( 'Label', 'featherlite-blocks' ) }
						allowedFormats={ [] }
					/>
					{ showValue && <span className="wp-block-featherlite-progress-bar__value">{ value }%</span> }
				</div>
				<div className="wp-block-featherlite-progress-bar__track">
					<div className="wp-block-featherlite-progress-bar__fill" />
				</div>
			</div>
		</>
	);
}
