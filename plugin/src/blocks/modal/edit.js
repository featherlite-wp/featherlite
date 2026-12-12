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
	const { trigger, buttonText, delay, once, width, title, anchor } = attributes;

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
						] }
						onChange={ ( v ) => setAttributes( { trigger: v } ) }
						help={ triggerHelp }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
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
					<TextControl
						label={ __( 'Accessible name', 'featherlite-blocks' ) }
						help={ __( 'Read by screen readers when the modal opens. Defaults to the first heading.', 'featherlite-blocks' ) }
						value={ title }
						onChange={ ( v ) => setAttributes( { title: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Maximum width (px)', 'featherlite-blocks' ) }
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
