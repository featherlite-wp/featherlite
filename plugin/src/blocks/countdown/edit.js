import { __ } from '@wordpress/i18n';
import {
	BlockControls,
	InspectorControls,
	JustifyContentControl,
	useBlockProps,
} from '@wordpress/block-editor';
import { DateTimePicker, PanelBody, TextControl, ToggleControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';

const UNITS = [
	[ 'showDays', 'd', 86400, __( 'Days', 'featherlite-blocks' ) ],
	[ 'showHours', 'h', 3600, __( 'Hours', 'featherlite-blocks' ) ],
	[ 'showMinutes', 'm', 60, __( 'Minutes', 'featherlite-blocks' ) ],
	[ 'showSeconds', 's', 1, __( 'Seconds', 'featherlite-blocks' ) ],
];

export default function Edit( { attributes, setAttributes } ) {
	const { date, showLabels, boxed, justify, expiredMessage } = attributes;
	const [ now, setNow ] = useState( Date.now() );

	useEffect( () => {
		const t = setInterval( () => setNow( Date.now() ), 1000 );
		return () => clearInterval( t );
	}, [] );

	// The editor preview uses the browser's time zone; the site uses its own.
	let left = date ? Math.max( 0, Math.floor( ( new Date( date ).getTime() - now ) / 1000 ) ) : 0;
	const parts = [];
	UNITS.forEach( ( [ key, unit, size, label ] ) => {
		if ( attributes[ key ] ) {
			parts.push( [ unit, Math.floor( left / size ), label ] );
			left %= size;
		}
	} );

	const blockProps = useBlockProps( {
		className: [ boxed && 'is-boxed', `is-justify-${ justify }` ].filter( Boolean ).join( ' ' ),
	} );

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
				<PanelBody title={ __( 'Countdown to', 'featherlite-blocks' ) }>
					<DateTimePicker
						currentDate={ date || null }
						onChange={ ( v ) => setAttributes( { date: v || '' } ) }
						is12Hour={ false }
					/>
					<p className="components-base-control__help">
						{ __( 'Uses the site time zone from Settings → General.', 'featherlite-blocks' ) }
					</p>
				</PanelBody>
				<PanelBody title={ __( 'Display', 'featherlite-blocks' ) }>
					{ UNITS.map( ( [ key, , , label ] ) => (
						<ToggleControl
							key={ key }
							label={ label }
							checked={ attributes[ key ] }
							onChange={ ( v ) => setAttributes( { [ key ]: v } ) }
							__nextHasNoMarginBottom
						/>
					) ) }
					<ToggleControl
						label={ __( 'Show unit labels', 'featherlite-blocks' ) }
						checked={ showLabels }
						onChange={ ( v ) => setAttributes( { showLabels: v } ) }
						__nextHasNoMarginBottom
					/>
					<ToggleControl
						label={ __( 'Boxes', 'featherlite-blocks' ) }
						checked={ boxed }
						onChange={ ( v ) => setAttributes( { boxed: v } ) }
						__nextHasNoMarginBottom
					/>
					<TextControl
						label={ __( 'Message when finished', 'featherlite-blocks' ) }
						help={ __( 'Leave empty to keep showing zeros.', 'featherlite-blocks' ) }
						value={ expiredMessage }
						onChange={ ( v ) => setAttributes( { expiredMessage: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				{ ! date && <p>{ __( 'Choose a date in the block settings.', 'featherlite-blocks' ) }</p> }
				{ date &&
					parts.map( ( [ unit, num, label ] ) => (
						<div key={ unit } className="wp-block-featherlite-countdown__unit">
							<span className="wp-block-featherlite-countdown__number">{ String( num ).padStart( 2, '0' ) }</span>
							{ showLabels && <span className="wp-block-featherlite-countdown__label">{ label }</span> }
						</div>
					) ) }
			</div>
		</>
	);
}
