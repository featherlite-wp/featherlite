import { __ } from '@wordpress/i18n';
import {
	AlignmentControl,
	BlockControls,
	InspectorControls,
	RichText,
	useBlockProps,
	useSettings,
} from '@wordpress/block-editor';
import {
	BaseControl,
	ColorPalette,
	PanelBody,
	RangeControl,
	SelectControl,
	TextareaControl,
	ToggleControl,
} from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {
	const { before, words, after, tagName, textAlign, typeSpeed, pause, loop, cursor, highlightColor } = attributes;
	const [ palette ] = useSettings( 'color.palette' );
	const Tag = tagName;

	const blockProps = useBlockProps( {
		className: textAlign ? `has-text-align-${ textAlign }` : undefined,
	} );

	return (
		<>
			<BlockControls group="block">
				<AlignmentControl value={ textAlign } onChange={ ( v ) => setAttributes( { textAlign: v || '' } ) } />
			</BlockControls>
			<InspectorControls>
				<PanelBody title={ __( 'Typed words', 'featherlite-blocks' ) }>
					<TextareaControl
						label={ __( 'Words, one per line', 'featherlite-blocks' ) }
						value={ words.join( '\n' ) }
						onChange={ ( v ) => setAttributes( { words: v.split( '\n' ) } ) }
						onBlur={ () => setAttributes( { words: words.map( ( w ) => w.trim() ).filter( Boolean ) } ) }
						rows={ 5 }
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'HTML element', 'featherlite-blocks' ) }
						value={ tagName }
						options={ [ 'h1', 'h2', 'h3', 'h4', 'p' ].map( ( t ) => ( { label: t.toUpperCase(), value: t } ) ) }
						onChange={ ( v ) => setAttributes( { tagName: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Typing speed (ms per letter)', 'featherlite-blocks' ) }
						value={ typeSpeed }
						min={ 20 }
						max={ 300 }
						onChange={ ( v ) => setAttributes( { typeSpeed: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Pause on each word (ms)', 'featherlite-blocks' ) }
						value={ pause }
						min={ 300 }
						max={ 6000 }
						step={ 100 }
						onChange={ ( v ) => setAttributes( { pause: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Keep cycling', 'featherlite-blocks' ) }
						help={ loop ? undefined : __( 'Stops on the last word.', 'featherlite-blocks' ) }
						checked={ loop }
						onChange={ ( v ) => setAttributes( { loop: v } ) }
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Show blinking cursor', 'featherlite-blocks' ) }
						checked={ cursor }
						onChange={ ( v ) => setAttributes( { cursor: v } ) }
						__nextHasNoMarginBottom
					/>
					<BaseControl label={ __( 'Typed words colour', 'featherlite-blocks' ) } __nextHasNoMarginBottom>
						<ColorPalette
							colors={ palette || [] }
							value={ highlightColor }
							onChange={ ( v ) => setAttributes( { highlightColor: v || '' } ) }
							clearable
						/>
					</BaseControl>
				</PanelBody>
			</InspectorControls>
			<Tag { ...blockProps }>
				<RichText
					tagName="span"
					value={ before }
					onChange={ ( v ) => setAttributes( { before: v } ) }
					placeholder={ __( 'Text before', 'featherlite-blocks' ) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
				/>{ ' ' }
				<span
					className="wp-block-featherlite-typed-text__words"
					style={ { color: highlightColor || undefined } }
				>
					{ words[ 0 ] || __( '(add words in the sidebar)', 'featherlite-blocks' ) }
				</span>
				{ cursor && <span className="wp-block-featherlite-typed-text__cursor" aria-hidden="true" /> }{ ' ' }
				<RichText
					tagName="span"
					value={ after }
					onChange={ ( v ) => setAttributes( { after: v } ) }
					placeholder={ __( 'Text after', 'featherlite-blocks' ) }
					allowedFormats={ [ 'core/bold', 'core/italic' ] }
				/>
			</Tag>
		</>
	);
}
