import { __ } from '@wordpress/i18n';
import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { useEntityProp } from '@wordpress/core-data';

export default function Edit( { attributes, setAttributes, context: { postId, postType } } ) {
	const { showCategories, showFields, layout } = attributes;
	const isProject = postType === 'fl_portfolio' && postId;
	const [ meta ] = useEntityProp( 'postType', 'fl_portfolio', 'meta', isProject ? postId : undefined );

	// In a template there is no project yet: show sample values.
	const m = isProject ? meta || {} : { fl_client: __( 'Client name', 'featherlite-blocks' ), fl_project_date: __( 'Spring 2026', 'featherlite-blocks' ), fl_project_url: 'https://example.com' };
	const rows = [
		[ __( 'Client', 'featherlite-blocks' ), m.fl_client ],
		[ __( 'Date', 'featherlite-blocks' ), m.fl_project_date ],
		[ __( 'Link', 'featherlite-blocks' ), m.fl_project_url && m.fl_project_url.replace( /^https?:\/\/(www\.)?/, '' ).replace( /\/$/, '' ) ],
		showCategories && [ __( 'Category', 'featherlite-blocks' ), __( '(project categories)', 'featherlite-blocks' ) ],
		showFields && [ __( 'Fields', 'featherlite-blocks' ), __( '(project fields)', 'featherlite-blocks' ) ],
	].filter( ( r ) => r && r[ 1 ] );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'featherlite-blocks' ) }>
					<SelectControl
						label={ __( 'Layout', 'featherlite-blocks' ) }
						value={ layout }
						options={ [
							{ label: __( 'List', 'featherlite-blocks' ), value: 'list' },
							{ label: __( 'In a row', 'featherlite-blocks' ), value: 'row' },
						] }
						onChange={ ( v ) => setAttributes( { layout: v } ) }
						__next40pxDefaultSize
						__nextHasNoMarginBottom
					/>
					<ToggleControl label={ __( 'Categories', 'featherlite-blocks' ) } checked={ showCategories } onChange={ ( v ) => setAttributes( { showCategories: v } ) } __nextHasNoMarginBottom />
					<ToggleControl label={ __( 'Fields', 'featherlite-blocks' ) } checked={ showFields } onChange={ ( v ) => setAttributes( { showFields: v } ) } __nextHasNoMarginBottom />
					<p className="components-base-control__help">{ __( 'Client, date and link are set in the project’s sidebar under Project details.', 'featherlite-blocks' ) }</p>
				</PanelBody>
			</InspectorControls>
			<dl { ...useBlockProps( { className: `is-layout-${ layout }` } ) }>
				{ rows.length ? (
					rows.map( ( [ label, value ] ) => (
						<div className="fl-project-details__row" key={ label }>
							<dt>{ label }</dt>
							<dd>{ value }</dd>
						</div>
					) )
				) : (
					<div className="fl-project-details__row">
						<dd>{ __( 'Add client, date or link in the Project details panel.', 'featherlite-blocks' ) }</dd>
					</div>
				) }
			</dl>
		</>
	);
}
