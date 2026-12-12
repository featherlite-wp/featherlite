import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	JustifyContentControl,
	useBlockProps,
} from '@wordpress/block-editor';
import { CheckboxControl, PanelBody, RangeControl, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import ServerSideRender from '@wordpress/server-side-render';

import { NETWORKS } from './networks';

export default function Edit( { attributes, setAttributes } ) {
	const { networks, label, showNames, shape, brandColors, size, justify } = attributes;

	const toggle = ( key, on ) => {
		const next = on ? [ ...networks, key ] : networks.filter( ( n ) => n !== key );
		// Keep the order of the list below.
		setAttributes( { networks: Object.keys( NETWORKS ).filter( ( n ) => next.includes( n ) ) } );
	};

	return (
		<>
			<BlockControls group="block">
				<JustifyContentControl
					allowedControls={ [ 'left', 'center', 'right' ] }
					value={ justify }
					onChange={ ( v ) => setAttributes( { justify: v || 'left' } ) }
				/>
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Networks', 'featherlite-blocks' ) }>
					{ Object.entries( NETWORKS ).map( ( [ key, n ] ) => (
						<CheckboxControl
							key={ key }
							label={ n.label }
							checked={ networks.includes( key ) }
							onChange={ ( v ) => toggle( key, v ) }
							__nextHasNoMarginBottom
						/>
					) ) }
					<p className="components-base-control__help">
						{ __( '“More options” opens the phone’s own share menu, and is hidden where that is not available.', 'featherlite-blocks' ) }
					</p>
				</PanelBody>
				<PanelBody title={ __( 'Appearance', 'featherlite-blocks' ) }>
					<TextControl
						label={ __( 'Label before the buttons', 'featherlite-blocks' ) }
						placeholder={ __( 'Share:', 'featherlite-blocks' ) }
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Show network names', 'featherlite-blocks' ) }
						checked={ showNames }
						onChange={ ( v ) => setAttributes( { showNames: v } ) }
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Shape', 'featherlite-blocks' ) }
						value={ shape }
						options={ [
							{ label: __( 'Circle', 'featherlite-blocks' ), value: 'circle' },
							{ label: __( 'Rounded', 'featherlite-blocks' ), value: 'rounded' },
							{ label: __( 'Square', 'featherlite-blocks' ), value: 'square' },
							{ label: __( 'Icon only, no background', 'featherlite-blocks' ), value: 'none' },
						] }
						onChange={ ( v ) => setAttributes( { shape: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Brand colours', 'featherlite-blocks' ) }
						help={ brandColors ? undefined : __( 'Uses the text colour instead.', 'featherlite-blocks' ) }
						checked={ brandColors }
						onChange={ ( v ) => setAttributes( { brandColors: v } ) }
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Button size (px)', 'featherlite-blocks' ) }
						value={ size }
						min={ 24 }
						max={ 72 }
						onChange={ ( v ) => setAttributes( { size: v || 40 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<ServerSideRender block="featherlite/social-share" attributes={ attributes } skipBlockSupportAttributes />
			</div>
		</>
	);
}
