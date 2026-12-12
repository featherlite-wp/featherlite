import { __, sprintf } from '@wordpress/i18n';
import {
	InspectorControls,
	RichText,
	useBlockProps,
	useInnerBlocksProps,
} from '@wordpress/block-editor';
import { PanelBody, RangeControl, SelectControl, TextControl, ToggleControl } from '@wordpress/components';
import { useEffect } from '@wordpress/element';

const TEMPLATE = [
	[ 'core/heading', { level: 2, placeholder: __( 'Modal heading', 'featherlite-blocks' ) } ],
	[ 'core/paragraph', { placeholder: __( 'Modal content…', 'featherlite-blocks' ) } ],
];

export default function Edit( { attributes, setAttributes, clientId } ) {
	const { trigger, buttonText, delay, once, width, title, anchor, display, floatPosition, floatIcon, floatLabel } = attributes;

	// Every modal needs an anchor so links can open it.
	useEffect( () => {
		if ( ! anchor ) {
			setAttributes( { anchor: 'modal-' + clientId.slice( 0, 6 ) } );
		}
	}, [ anchor, clientId, setAttributes ] );

	const blockProps = useBlockProps( { className: 'is-editing' } );
	const innerBlocksProps = useInnerBlocksProps(
		{ className: 'wp-block-featherlite-modal__body', style: { maxWidth: width } },
		{ template: TEMPLATE, templateLock: false }
	);

	const triggerHelp = sprintf(
		/* translators: %s: link like #modal-abc123 */
		__( 'Any link to %s also opens this modal. Change the anchor under Advanced.', 'featherlite-blocks' ),
		'#' + ( anchor || '' )
	);

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Opening', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Opens from', 'featherlite-blocks' ) }
						value={ trigger }
						options={ [
							{ label: __( 'Its own button', 'featherlite-blocks' ), value: 'button' },
							{ label: __( 'Links only', 'featherlite-blocks' ), value: 'link' },
							{ label: __( 'Automatically after a delay', 'featherlite-blocks' ), value: 'auto' },
							{ label: __( 'Floating corner button (Safe Button)', 'featherlite-blocks' ), value: 'floating' },
						] }
						onChange={ ( v ) => setAttributes( { trigger: v } ) }
						help={ triggerHelp }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ trigger === 'floating' && (
						<>
							<SelectControl
								label={ __( 'Button icon', 'featherlite-blocks' ) }
								value={ floatIcon }
								options={ [
									{ label: __( 'Plus', 'featherlite-blocks' ), value: 'plus' },
									{ label: __( 'Menu', 'featherlite-blocks' ), value: 'menu' },
									{ label: __( 'Chat', 'featherlite-blocks' ), value: 'chat' },
									{ label: __( 'Info', 'featherlite-blocks' ), value: 'info' },
									{ label: __( 'Mail', 'featherlite-blocks' ), value: 'mail' },
								] }
								onChange={ ( v ) => setAttributes( { floatIcon: v } ) }
								__next40pxDefaultSize
								__nextHasNoMarginBottom
							/>
							<SelectControl
								label={ __( 'Corner', 'featherlite-blocks' ) }
								value={ floatPosition }
								options={ [
									{ label: __( 'Bottom right', 'featherlite-blocks' ), value: 'right' },
									{ label: __( 'Bottom left', 'featherlite-blocks' ), value: 'left' },
								] }
								onChange={ ( v ) => setAttributes( { floatPosition: v } ) }
								__next40pxDefaultSize
								__nextHasNoMarginBottom
							/>
							<TextControl
								label={ __( 'Button label for screen readers', 'featherlite-blocks' ) }
								placeholder={ __( 'More information', 'featherlite-blocks' ) }
								value={ floatLabel }
								onChange={ ( v ) => setAttributes( { floatLabel: v } ) }
								__next40pxDefaultSize
								__nextHasNoMarginBottom
							/>
							<p className="components-base-control__help">{ __( 'Put this block in the footer template part to show the button on every page.', 'featherlite-blocks' ) }</p>
						</>
					) }
					{ trigger === 'auto' && (
						<>
							<RangeControl
								label={ __( 'Delay (seconds)', 'featherlite-blocks' ) }
								value={ delay }
								min={ 0 }
								max={ 120 }
								onChange={ ( v ) => setAttributes( { delay: v ?? 5 } ) }
								__next40pxDefaultSize
								__nextHasNoMarginBottom
							/>
							<ToggleControl
								label={ __( 'Show once per visitor', 'featherlite-blocks' ) }
								help={ __( 'Remembered in the browser (no cookie).', 'featherlite-blocks' ) }
								checked={ once }
								onChange={ ( v ) => setAttributes( { once: v } ) }
								__nextHasNoMarginBottom
							/>
						</>
					) }
					<SelectControl
						label={ __( 'Shows as', 'featherlite-blocks' ) }
						value={ display }
						options={ [
							{ label: __( 'Box in the middle', 'featherlite-blocks' ), value: 'center' },
							{ label: __( 'Panel from the right', 'featherlite-blocks' ), value: 'right' },
							{ label: __( 'Panel from the left', 'featherlite-blocks' ), value: 'left' },
						] }
						onChange={ ( v ) => setAttributes( { display: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Accessible name', 'featherlite-blocks' ) }
						help={ __( 'Read by screen readers when the modal opens. Defaults to the first heading.', 'featherlite-blocks' ) }
						value={ title }
						onChange={ ( v ) => setAttributes( { title: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ display === 'center' ? __( 'Maximum width (px)', 'featherlite-blocks' ) : __( 'Panel width (px)', 'featherlite-blocks' ) }
						value={ width }
						min={ 320 }
						max={ 1200 }
						step={ 10 }
						onChange={ ( v ) => setAttributes( { width: v || 640 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ trigger === 'button' && (
					<div className="wp-block-button">
						<RichText
							tagName="span"
							className="wp-block-button__link wp-element-button"
							value={ buttonText }
							onChange={ ( v ) => setAttributes( { buttonText: v } ) }
							placeholder={ __( 'Button text', 'featherlite-blocks' ) }
							allowedFormats={ [] }
						/>
					</div>
				) }
				<div className="wp-block-featherlite-modal__preview">
					<span className="wp-block-featherlite-modal__badge">
						{ __( 'Modal content', 'featherlite-blocks' ) } · #{ anchor }
					</span>
					<div { ...innerBlocksProps } />
				</div>
			</div>
		</>
	);
}
