import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { shape, position, showAfter } = attributes;
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Button', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Shape', 'featherlite-blocks' ) }
						value={ shape }
						options={ [
							{ label: __( 'Circle', 'featherlite-blocks' ), value: 'circle' },
							{ label: __( 'Rounded square', 'featherlite-blocks' ), value: 'square' },
						] }
						onChange={ ( v ) => setAttributes( { shape: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Corner', 'featherlite-blocks' ) }
						value={ position }
						options={ [
							{ label: __( 'Bottom right', 'featherlite-blocks' ), value: 'right' },
							{ label: __( 'Bottom left', 'featherlite-blocks' ), value: 'left' },
						] }
						onChange={ ( v ) => setAttributes( { position: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Appears after scrolling (px)', 'featherlite-blocks' ) }
						value={ showAfter }
						min={ 100 }
						max={ 3000 }
						step={ 50 }
						onChange={ ( v ) => setAttributes( { showAfter: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: `is-shape-${ shape } is-editor-preview` } ) }>
				<span className="fl-back-to-top__button">
					<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" aria-hidden="true">
						<path d="M12 19V5M5 12l7-7 7 7" />
					</svg>
				</span>
				<span className="fl-back-to-top__note">{ __( 'Back to top button (shown in the corner on the site)', 'featherlite-blocks' ) }</span>
			</div>
		</>
	);
}
