import { __ } from '@wordpress/i18n';
import { InspectorControls, RichText, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, RangeControl, TextControl, ExternalLink, Notice } from '@wordpress/components';
import { useSelect } from '@wordpress/data';

const chevron = (
	<svg width="12" height="12" viewBox="0 0 12 12" aria-hidden="true" focusable="false">
		<path d="M1.5 4L6 8l4.5-4" fill="none" stroke="currentColor" strokeWidth="1.5" />
	</svg>
);

export default function Edit( { attributes, setAttributes } ) {
	const { label, url, ref, width, customWidth, openOn } = attributes;
	const patterns = useSelect(
		( select ) => select( 'core' ).getEntityRecords( 'postType', 'wp_block', { per_page: -1, _fields: 'id,title', context: 'view' } ) || [],
		[]
	);
	const adminUrl = window.featherliteBlocks?.adminUrl || '/wp-admin/';

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Mega menu', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Panel content (synced pattern)', 'featherlite-blocks' ) }
						value={ String( ref ) }
						options={ [
							{ label: __( '— Choose —', 'featherlite-blocks' ), value: '0' },
							...patterns.map( ( p ) => ( { label: p.title?.rendered || p.title?.raw || `#${ p.id }`, value: String( p.id ) } ) ),
						] }
						onChange={ ( v ) => setAttributes( { ref: Number( v ) } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<p>
						{ ref ? (
							<ExternalLink href={ `${ adminUrl }post.php?post=${ ref }&action=edit` }>{ __( 'Edit the panel content', 'featherlite-blocks' ) }</ExternalLink>
						) : (
							<ExternalLink href={ `${ adminUrl }post-new.php?post_type=wp_block` }>{ __( 'Create a synced pattern', 'featherlite-blocks' ) }</ExternalLink>
						) }
					</p>
					<p className="components-base-control__help">
						{ __( 'Tip: start the pattern from "Mega menu: link columns" in the Featherlite pattern category.', 'featherlite-blocks' ) }
					</p>
					<TextControl
						label={ __( 'Link (optional)', 'featherlite-blocks' ) }
						help={ __( 'With a link, the label goes to that page and the arrow opens the panel.', 'featherlite-blocks' ) }
						type="url"
						value={ url }
						onChange={ ( v ) => setAttributes( { url: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Panel width', 'featherlite-blocks' ) }
						value={ width }
						options={ [
							{ label: __( 'Site width', 'featherlite-blocks' ), value: 'wide' },
							{ label: __( 'Full screen width', 'featherlite-blocks' ), value: 'full' },
							{ label: __( 'Custom', 'featherlite-blocks' ), value: 'custom' },
						] }
						onChange={ ( v ) => setAttributes( { width: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ width === 'custom' && (
						<RangeControl
							label={ __( 'Width (px)', 'featherlite-blocks' ) }
							value={ customWidth }
							min={ 280 }
							max={ 1400 }
							step={ 10 }
							onChange={ ( v ) => setAttributes( { customWidth: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
					<SelectControl
						label={ __( 'Opens on', 'featherlite-blocks' ) }
						value={ openOn }
						options={ [
							{ label: __( 'Hover or click', 'featherlite-blocks' ), value: 'hover' },
							{ label: __( 'Click only', 'featherlite-blocks' ), value: 'click' },
						] }
						onChange={ ( v ) => setAttributes( { openOn: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...useBlockProps( { className: 'wp-block-navigation-item fl-mega-menu' } ) }>
				<span className="wp-block-navigation-item__content fl-mega-menu__toggle">
					<RichText
						tagName="span"
						identifier="label"
						aria-label={ __( 'Mega menu label', 'featherlite-blocks' ) }
						placeholder={ __( 'Add text…', 'featherlite-blocks' ) }
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
						withoutInteractiveFormatting
						allowedFormats={ [] }
					/>
					{ chevron }
				</span>
				{ ! ref && (
					<Notice status="warning" isDismissible={ false } className="fl-mega-menu__notice">
						{ __( 'Choose the panel content in the block settings.', 'featherlite-blocks' ) }
					</Notice>
				) }
			</div>
		</>
	);
}
