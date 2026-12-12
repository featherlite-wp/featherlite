import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';
import { useSelect } from '@wordpress/data';

export const SearchIcon = () => (
	<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" aria-hidden="true" focusable="false">
		<circle cx="11" cy="11" r="7" />
		<path d="m20 20-3.5-3.5" />
	</svg>
);

export default function Edit( { attributes, setAttributes } ) {
	const { placeholder, postType } = attributes;
	const types = useSelect( ( select ) => ( select( 'core' ).getPostTypes( { per_page: -1 } ) || [] ).filter( ( t ) => t.viewable && t.slug !== 'attachment' ), [] );
	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Search', 'featherlite-blocks' ) }>
					<TextControl
						label={ __( 'Placeholder', 'featherlite-blocks' ) }
						placeholder={ __( 'Type and press Enter…', 'featherlite-blocks' ) }
						value={ placeholder }
						onChange={ ( v ) => setAttributes( { placeholder: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Search in', 'featherlite-blocks' ) }
						value={ postType }
						options={ [ { label: __( 'Everything', 'featherlite-blocks' ), value: '' }, ...types.map( ( t ) => ( { label: t.name, value: t.slug } ) ) ] }
						onChange={ ( v ) => setAttributes( { postType: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps() }>
				<span className="fl-search-popup__toggle" aria-label={ __( 'Search', 'featherlite-blocks' ) }>
					<SearchIcon />
				</span>
			</div>
		</>
	);
}
