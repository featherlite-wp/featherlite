import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	Button,
	Notice,
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
	ToggleControl,
	__experimentalNumberControl as NumberControl,
} from '@wordpress/components';
import { useState } from '@wordpress/element';

/**
 * Embed address for the editor preview. Mirrors render.php.
 *
 * @param {Object} a Block attributes.
 * @return {string} URL or ''.
 */
function mapUrl( a ) {
	if ( a.provider === 'google' ) {
		const q = a.address || ( a.lat !== undefined && a.lng !== undefined ? `${ a.lat },${ a.lng }` : '' );
		return q ? `https://maps.google.com/maps?q=${ encodeURIComponent( q ) }&z=${ a.zoom }&output=embed` : '';
	}
	if ( a.lat === undefined || a.lng === undefined ) {
		return '';
	}
	const dLng = ( 360 / Math.pow( 2, a.zoom ) ) * 1.2;
	const dLat = dLng * Math.cos( ( a.lat * Math.PI ) / 180 ) * 0.6;
	const bbox = [ a.lng - dLng / 2, a.lat - dLat / 2, a.lng + dLng / 2, a.lat + dLat / 2 ].map( ( n ) => n.toFixed( 6 ) );
	return `https://www.openstreetmap.org/export/embed.html?bbox=${ bbox.join( '%2C' ) }&layer=mapnik&marker=${ a.lat.toFixed( 6 ) }%2C${ a.lng.toFixed( 6 ) }`;
}

export default function Edit( { attributes, setAttributes } ) {
	const { provider, address, lat, lng, zoom, height, grayscale, clickToLoad } = attributes;
	const [ searching, setSearching ] = useState( false );
	const [ error, setError ] = useState( '' );

	// Look up coordinates with OpenStreetMap's Nominatim. Runs only here in
	// the editor, when the editor presses the button.
	const findAddress = () => {
		if ( ! address ) {
			return;
		}
		setSearching( true );
		setError( '' );
		window
			.fetch( 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent( address ) )
			.then( ( r ) => r.json() )
			.then( ( results ) => {
				if ( results[ 0 ] ) {
					setAttributes( { lat: parseFloat( results[ 0 ].lat ), lng: parseFloat( results[ 0 ].lon ) } );
				} else {
					setError( __( 'Address not found. Try a simpler form, or enter coordinates.', 'featherlite-blocks' ) );
				}
			} )
			.catch( () => setError( __( 'The address lookup failed.', 'featherlite-blocks' ) ) )
			.finally( () => setSearching( false ) );
	};

	const src = mapUrl( attributes );
	const blockProps = useBlockProps( {
		className: grayscale ? 'is-grayscale' : undefined,
		style: { height },
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Location', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Map service', 'featherlite-blocks' ) }
						value={ provider }
						options={ [
							{ label: 'OpenStreetMap', value: 'osm' },
							{ label: 'Google Maps', value: 'google' },
						] }
						onChange={ ( v ) => setAttributes( { provider: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Address or place', 'featherlite-blocks' ) }
						value={ address }
						onChange={ ( v ) => setAttributes( { address: v } ) }
						help={
							provider === 'google'
								? __( 'Google finds the address itself.', 'featherlite-blocks' )
								: __( 'Press “Find” to place the marker.', 'featherlite-blocks' )
						}
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					{ provider === 'osm' && (
						<Button variant="secondary" onClick={ findAddress } isBusy={ searching } disabled={ ! address || searching }>
							{ __( 'Find', 'featherlite-blocks' ) }
						</Button>
					) }
					{ error && (
						<Notice status="warning" isDismissible={ false }>
							{ error }
						</Notice>
					) }
					{ provider === 'osm' && (
						<div className="fl-map-coords">
							<NumberControl
								label={ __( 'Latitude', 'featherlite-blocks' ) }
								value={ lat ?? '' }
								step={ 0.000001 }
								onChange={ ( v ) => setAttributes( { lat: v === '' ? undefined : parseFloat( v ) } ) }
								__next40pxDefaultSize
							/>
							<NumberControl
								label={ __( 'Longitude', 'featherlite-blocks' ) }
								value={ lng ?? '' }
								step={ 0.000001 }
								onChange={ ( v ) => setAttributes( { lng: v === '' ? undefined : parseFloat( v ) } ) }
								__next40pxDefaultSize
							/>
						</div>
					) }
				</PanelBody>
				<PanelBody title={ __( 'Display', 'featherlite-blocks' ) }>
					<RangeControl
						label={ __( 'Zoom', 'featherlite-blocks' ) }
						value={ zoom }
						min={ 3 }
						max={ 19 }
						onChange={ ( v ) => setAttributes( { zoom: v || 15 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<RangeControl
						label={ __( 'Height (px)', 'featherlite-blocks' ) }
						value={ height }
						min={ 200 }
						max={ 900 }
						step={ 10 }
						onChange={ ( v ) => setAttributes( { height: v || 420 } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Grayscale', 'featherlite-blocks' ) }
						checked={ grayscale }
						onChange={ ( v ) => setAttributes( { grayscale: v } ) }
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Load the map only after a click', 'featherlite-blocks' ) }
						help={ __( 'Nothing is requested from the map service until the visitor agrees. Useful for privacy rules.', 'featherlite-blocks' ) }
						checked={ clickToLoad }
						onChange={ ( v ) => setAttributes( { clickToLoad: v } ) }
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ src ? (
					<iframe src={ src } title={ address || __( 'Map', 'featherlite-blocks' ) } loading="lazy" />
				) : (
					<p className="wp-block-featherlite-map__empty">
						{ __( 'Enter an address in the block settings.', 'featherlite-blocks' ) }
					</p>
				) }
			</div>
		</>
	);
}
