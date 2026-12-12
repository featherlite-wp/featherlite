import { __ } from '@wordpress/i18n';
import {
	AlignmentControl,
	BlockControls,
	InspectorControls,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	PanelBody,
	TextControl,
	__experimentalNumberControl as NumberControl,
	RangeControl,
} from '@wordpress/components';

import formatNumber from './format';

export default function Edit( { attributes, setAttributes } ) {
	const {
		start,
		end,
		decimals,
		duration,
		separator,
		decimalPoint,
		prefix,
		suffix,
		label,
		textAlign,
	} = attributes;

	const blockProps = useBlockProps( {
		className: textAlign ? `has-text-align-${ textAlign }` : undefined,
	} );

	const toNumber = ( value, fallback ) => {
		const n = parseFloat( value );
		return Number.isNaN( n ) ? fallback : n;
	};

	return (
		<>
			<BlockControls group="block">
				<AlignmentControl
					value={ textAlign }
					onChange={ ( value ) => setAttributes( { textAlign: value } ) }
				/>
			</BlockControls>

			<InspectorControls>
				<PanelBody title={ __( 'Number', 'featherlite-blocks' ) }>
					<NumberControl
						label={ __( 'Start at', 'featherlite-blocks' ) }
						value={ start }
						onChange={ ( v ) => setAttributes( { start: toNumber( v, 0 ) } ) }
						__next40pxDefaultSize
					/>
					<NumberControl
						label={ __( 'Count to', 'featherlite-blocks' ) }
						value={ end }
						onChange={ ( v ) => setAttributes( { end: toNumber( v, 0 ) } ) }
						__next40pxDefaultSize
					/>
					<RangeControl
						label={ __( 'Decimal places', 'featherlite-blocks' ) }
						value={ decimals }
						min={ 0 }
						max={ 4 }
						onChange={ ( v ) => setAttributes( { decimals: v ?? 0 } ) }
						__next40pxDefaultSize
					/>
					<RangeControl
						label={ __( 'Duration (ms)', 'featherlite-blocks' ) }
						value={ duration }
						min={ 300 }
						max={ 8000 }
						step={ 100 }
						onChange={ ( v ) => setAttributes( { duration: v ?? 2000 } ) }
						__next40pxDefaultSize
					/>
				</PanelBody>
				<PanelBody title={ __( 'Format', 'featherlite-blocks' ) } initialOpen={ false }>
					<TextControl
						label={ __( 'Prefix', 'featherlite-blocks' ) }
						value={ prefix }
						onChange={ ( v ) => setAttributes( { prefix: v } ) }
						__next40pxDefaultSize
					/>
					<TextControl
						label={ __( 'Suffix', 'featherlite-blocks' ) }
						value={ suffix }
						onChange={ ( v ) => setAttributes( { suffix: v } ) }
						__next40pxDefaultSize
					/>
					<TextControl
						label={ __( 'Thousands separator', 'featherlite-blocks' ) }
						help={ __( 'Leave empty for none.', 'featherlite-blocks' ) }
						value={ separator }
						onChange={ ( v ) => setAttributes( { separator: v } ) }
						__next40pxDefaultSize
					/>
					<TextControl
						label={ __( 'Decimal point', 'featherlite-blocks' ) }
						value={ decimalPoint }
						onChange={ ( v ) => setAttributes( { decimalPoint: v || '.' } ) }
						__next40pxDefaultSize
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...blockProps }>
				<p className="wp-block-featherlite-counter__number">
					{ prefix }
					{ formatNumber( end, decimals, separator, decimalPoint ) }
					{ suffix }
				</p>
				<RichText
					tagName="p"
					className="wp-block-featherlite-counter__label"
					value={ label }
					onChange={ ( v ) => setAttributes( { label: v } ) }
					placeholder={ __( 'Add a label…', 'featherlite-blocks' ) }
					allowedFormats={ [ 'core/bold', 'core/italic', 'core/link' ] }
				/>
			</div>
		</>
	);
}
