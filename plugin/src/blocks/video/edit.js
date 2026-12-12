import { __ } from '@wordpress/i18n';
import {
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
	RichText,
	useBlockProps,
} from '@wordpress/block-editor';
import {
	Button,
	PanelBody,
	Placeholder,
	SelectControl,
	TextControl,
	ToggleControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';

const youtubeId = ( url ) =>
	( url.match( /(?:youtube(?:-nocookie)?\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/i ) || [] )[ 1 ];

const PlayIcon = () => (
	<span className="wp-block-featherlite-video__play" aria-hidden="true">
		<svg viewBox="0 0 24 24" width="28" height="28">
			<path d="M8 5v14l11-7z" fill="currentColor" />
		</svg>
	</span>
);

export default function Edit( { attributes, setAttributes } ) {
	const { url, posterId, posterUrl, remoteThumb, title, mode, trigger, buttonText, aspectRatio } = attributes;
	const [ draft, setDraft ] = useState( url );

	const ytId = youtubeId( url );
	const thumb = posterUrl || ( ytId && remoteThumb ? `https://i.ytimg.com/vi/${ ytId }/hqdefault.jpg` : '' );
	const isButton = mode === 'popup' && trigger === 'button';

	const blockProps = useBlockProps( {
		className: [ `is-mode-${ mode }`, isButton && 'is-trigger-button' ].filter( Boolean ).join( ' ' ),
		style: isButton ? undefined : { aspectRatio },
	} );

	const poster = (
		<MediaUploadCheck>
			<MediaUpload
				allowedTypes={ [ 'image' ] }
				value={ posterId }
				onSelect={ ( m ) => setAttributes( { posterId: m.id, posterUrl: m.sizes?.large?.url || m.url } ) }
				render={ ( { open } ) => (
					<div className="fl-video-poster-control">
						<Button variant="secondary" onClick={ open }>
							{ posterUrl ? __( 'Replace cover image', 'featherlite-blocks' ) : __( 'Choose cover image', 'featherlite-blocks' ) }
						</Button>
						{ posterUrl && (
							<Button
								variant="tertiary"
								isDestructive
								onClick={ () => setAttributes( { posterId: undefined, posterUrl: '' } ) }
							>
								{ __( 'Remove', 'featherlite-blocks' ) }
							</Button>
						) }
					</div>
				) }
			/>
		</MediaUploadCheck>
	);

	if ( ! url ) {
		return (
			<div { ...useBlockProps() }>
				<Placeholder
					icon="video-alt3"
					label={ __( 'Video (privacy-friendly)', 'featherlite-blocks' ) }
					instructions={ __( 'Paste a YouTube or Vimeo link, or the address of a video file.', 'featherlite-blocks' ) }
				>
					<form
						className="fl-video-url-form"
						onSubmit={ ( e ) => {
							e.preventDefault();
							setAttributes( { url: draft.trim() } );
						} }
					>
						<TextControl
							type="url"
							value={ draft }
							onChange={ setDraft }
							placeholder="https://www.youtube.com/watch?v=…"
							label={ __( 'Video link', 'featherlite-blocks' ) }
							hideLabelFromVision
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
						<Button variant="primary" type="submit">
							{ __( 'Embed', 'featherlite-blocks' ) }
						</Button>
					</form>
				</Placeholder>
			</div>
		);
	}

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Video', 'featherlite-blocks' ) }>
					<TextControl
						label={ __( 'Video link', 'featherlite-blocks' ) }
						type="url"
						value={ url }
						onChange={ ( v ) => setAttributes( { url: v } ) }
						help={ __( 'YouTube, Vimeo, or a video file. Add ?t=30 to start at 30 seconds.', 'featherlite-blocks' ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Video title', 'featherlite-blocks' ) }
						help={ __( 'Used for the play button label and the player title.', 'featherlite-blocks' ) }
						value={ title }
						onChange={ ( v ) => setAttributes( { title: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<SelectControl
						label={ __( 'Plays', 'featherlite-blocks' ) }
						value={ mode }
						options={ [
							{ label: __( 'In the page', 'featherlite-blocks' ), value: 'inline' },
							{ label: __( 'In a popup', 'featherlite-blocks' ), value: 'popup' },
						] }
						onChange={ ( v ) => setAttributes( { mode: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ mode === 'popup' && (
						<SelectControl
							label={ __( 'Popup opens from', 'featherlite-blocks' ) }
							value={ trigger }
							options={ [
								{ label: __( 'Cover image with play button', 'featherlite-blocks' ), value: 'image' },
								{ label: __( 'Play button with text', 'featherlite-blocks' ), value: 'button' },
							] }
							onChange={ ( v ) => setAttributes( { trigger: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
					{ ! isButton && (
						<SelectControl
							label={ __( 'Shape', 'featherlite-blocks' ) }
							value={ aspectRatio }
							options={ [
								{ label: '16:9', value: '16/9' },
								{ label: '4:3', value: '4/3' },
								{ label: '21:9', value: '21/9' },
								{ label: '1:1', value: '1/1' },
								{ label: __( '9:16 (vertical)', 'featherlite-blocks' ), value: '9/16' },
							] }
							onChange={ ( v ) => setAttributes( { aspectRatio: v } ) }
							__next40pxDefaultSize
							__nextHasNoMarginBottom
						/>
					) }
				</PanelBody>
				{ ! isButton && (
					<PanelBody title={ __( 'Cover image', 'featherlite-blocks' ) }>
						{ poster }
						{ ytId && ! posterUrl && (
							<ToggleControl
								label={ __( 'Use YouTube’s thumbnail', 'featherlite-blocks' ) }
								help={ __( 'The thumbnail image loads from YouTube’s image server. Choose your own cover image to avoid any request to Google before play.', 'featherlite-blocks' ) }
								checked={ remoteThumb }
								onChange={ ( v ) => setAttributes( { remoteThumb: v } ) }
								__nextHasNoMarginBottom
							/>
						) }
					</PanelBody>
				) }
			</InspectorControls>
			<div { ...blockProps }>
				{ isButton ? (
					<span className="wp-block-featherlite-video__button">
						<PlayIcon />
						<RichText
							tagName="span"
							value={ buttonText }
							onChange={ ( v ) => setAttributes( { buttonText: v } ) }
							allowedFormats={ [] }
							placeholder={ __( 'Button text', 'featherlite-blocks' ) }
						/>
					</span>
				) : (
					<span className="wp-block-featherlite-video__facade">
						{ thumb && <img src={ thumb } alt="" className="wp-block-featherlite-video__poster" /> }
						<PlayIcon />
					</span>
				) }
			</div>
		</>
	);
}
