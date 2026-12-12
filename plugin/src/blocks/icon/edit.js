import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	JustifyContentControl,
	useBlockProps,
	__experimentalLinkControl as LinkControl,
} from '@wordpress/block-editor';
import {
	PanelBody,
	Placeholder,
	Popover,
	RangeControl,
	SelectControl,
	TextControl,
	ToolbarButton,
} from '@wordpress/components';
import { useState } from '@wordpress/element';

import IconPicker, { SvgIcon, SHAPES } from '../../shared/icon-picker';

const HOVERS = [
	{ label: __( 'None', 'featherlite-blocks' ), value: '' },
	{ label: __( 'Grow', 'featherlite-blocks' ), value: 'grow' },
	{ label: __( 'Lift', 'featherlite-blocks' ), value: 'lift' },
	{ label: __( 'Spin', 'featherlite-blocks' ), value: 'spin' },
];

export default function Edit( { attributes, setAttributes, isSelected } ) {
	const { icon, iconName, size, shape, justify, label, url, newTab, hover } = attributes;
	const [ linkOpen, setLinkOpen ] = useState( false );

	const blockProps = useBlockProps( {
		className: [
			shape && `is-shape-${ shape }`,
			justify && `is-justify-${ justify }`,
			hover && `has-hover-${ hover }`,
		]
			.filter( Boolean )
			.join( ' ' ),
		style: { '--fl-icon-size': `${ size }px` },
	} );

	const onIcon = ( svg, name ) => setAttributes( { icon: svg, iconName: name } );

	return (
		<>
			<BlockControls group="block">
				<JustifyContentControl
					allowedControls={ [ 'left', 'center', 'right' ] }
					value={ justify }
					onChange={ ( v ) => setAttributes( { justify: v } ) }
				/>
				<ToolbarButton
					icon="admin-links"
					label={ __( 'Link', 'featherlite-blocks' ) }
					isPressed={ !! url }
					onClick={ () => setLinkOpen( ! linkOpen ) }
				/>
			</BlockControls>
			{ isSelected && linkOpen && (
				<Popover placement="bottom" onClose={ () => setLinkOpen( false ) } focusOnMount="firstElement">
					<LinkControl
						value={ { url, opensInNewTab: newTab } }
						onChange={ ( v ) => setAttributes( { url: v.url || '', newTab: !! v.opensInNewTab } ) }
						onRemove={ () => {
							setAttributes( { url: '', newTab: false } );
							setLinkOpen( false );
						} }
					/>
				</Popover>
			) }
			<InspectorControls>
				<PanelBody title={ __( 'Icon', 'featherlite-blocks' ) }>
					<IconPicker svg={ icon } name={ iconName } onChange={ onIcon } />
					<RangeControl
						label={ __( 'Size (px)', 'featherlite-blocks' ) }
						value={ size }
						min={ 12 }
						max={ 240 }
						onChange={ ( v ) => setAttributes( { size: v || 48 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Background shape', 'featherlite-blocks' ) }
						help={ __( 'Set the background colour under Styles.', 'featherlite-blocks' ) }
						value={ shape }
						options={ SHAPES }
						onChange={ ( v ) => setAttributes( { shape: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Hover effect', 'featherlite-blocks' ) }
						value={ hover }
						options={ HOVERS }
						onChange={ ( v ) => setAttributes( { hover: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Label for screen readers', 'featherlite-blocks' ) }
						help={ __( 'Leave empty if the icon is decorative. Needed when the icon is a link.', 'featherlite-blocks' ) }
						value={ label }
						onChange={ ( v ) => setAttributes( { label: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ icon ? (
					<SvgIcon svg={ icon } className="wp-block-featherlite-icon__icon" />
				) : (
					<Placeholder label={ __( 'Icon', 'featherlite-blocks' ) } icon="star-filled">
						<IconPicker svg={ icon } name={ iconName } onChange={ onIcon } />
					</Placeholder>
				) }
			</div>
		</>
	);
}
