/**
 * "Page settings" panel: per-page header, title, footer, layout and
 * sidebar, stored in the _fl_page meta field.
 */
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { SelectControl, ToggleControl, __experimentalVStack as VStack } from '@wordpress/components';

const parts = ( area ) => ( window.featherlitePageParts?.[ area ] || [] ).filter( ( p ) => p.value !== area );

const Select = ( { label, value, options, onChange, help } ) => (
	<SelectControl
		label={ label }
		help={ help }
		value={ value ?? '' }
		options={ options }
		onChange={ onChange }
		__next40pxDefaultSize
		__nextHasNoMarginBottom
	/>
);

const PageSettings = () => {
	const { postType, viewable } = useSelect( ( select ) => {
		const type = select( 'core/editor' ).getCurrentPostType();
		return { postType: type, viewable: !! select( 'core' ).getPostType( type )?.viewable };
	}, [] );
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );
	const menus = useSelect( ( select ) => select( 'core' ).getEntityRecords( 'postType', 'wp_navigation', { per_page: -1, status: 'publish' } ) || [], [] );
	const patterns = useSelect( ( select ) => select( 'core' ).getEntityRecords( 'postType', 'wp_block', { per_page: -1 } ) || [], [] );

	if ( ! viewable || ! meta || ! ( '_fl_page' in meta ) ) {
		return null;
	}
	const s = meta._fl_page || {};
	const set = ( patch ) => {
		const next = { ...s, ...patch };
		Object.keys( next ).forEach( ( k ) => ( next[ k ] === '' || next[ k ] === false || next[ k ] === 0 ) && delete next[ k ] );
		setMeta( { ...meta, _fl_page: next } );
	};
	const def = { label: __( 'Site default', 'featherlite-blocks' ), value: '' };
	const hide = ( label ) => ( { label, value: 'hide' } );
	const title = ( r ) => r.title?.rendered || r.title?.raw || `#${ r.id }`;

	return (
		<PluginDocumentSettingPanel name="featherlite-page" title={ __( 'Page settings', 'featherlite-blocks' ) } initialOpen={ false }>
			<VStack spacing={ 4 }>
				<Select
					label={ __( 'Header', 'featherlite-blocks' ) }
					value={ s.header }
					options={ [ def, ...parts( 'header' ), hide( __( 'No header', 'featherlite-blocks' ) ) ] }
					onChange={ ( v ) => set( { header: v } ) }
				/>
				{ s.header !== 'hide' && (
					<>
						<Select
							label={ __( 'Header over the first section', 'featherlite-blocks' ) }
							help={ __( 'For pages that start with a full-width image or colour.', 'featherlite-blocks' ) }
							value={ s.headerOverlay }
							options={ [
								{ label: __( 'No (header above the content)', 'featherlite-blocks' ), value: '' },
								{ label: __( 'Yes, light text', 'featherlite-blocks' ), value: 'light' },
								{ label: __( 'Yes, dark text', 'featherlite-blocks' ), value: 'dark' },
							] }
							onChange={ ( v ) => set( { headerOverlay: v } ) }
						/>
						<Select
							label={ __( 'Menu', 'featherlite-blocks' ) }
							value={ String( s.menu || '' ) }
							options={ [ def, ...menus.map( ( m ) => ( { label: title( m ), value: String( m.id ) } ) ) ] }
							onChange={ ( v ) => set( { menu: Number( v ) || 0 } ) }
						/>
						<ToggleControl
							label={ __( 'Hide the top bar', 'featherlite-blocks' ) }
							checked={ !! s.hideTopBar }
							onChange={ ( v ) => set( { hideTopBar: v } ) }
							__nextHasNoMarginBottom
						/>
					</>
				) }
				<Select
					label={ __( 'Title', 'featherlite-blocks' ) }
					value={ s.title }
					options={ [ def, ...parts( 'title' ), hide( __( 'Hide the title', 'featherlite-blocks' ) ) ] }
					onChange={ ( v ) => set( { title: v } ) }
				/>
				<ToggleControl
					label={ __( 'Hide breadcrumbs', 'featherlite-blocks' ) }
					checked={ s.breadcrumbs === 'hide' }
					onChange={ ( v ) => set( { breadcrumbs: v ? 'hide' : '' } ) }
					__nextHasNoMarginBottom
				/>
				{ parts( 'sidebar' ).length > 0 && (
					<Select
						label={ __( 'Sidebar content', 'featherlite-blocks' ) }
						help={ __( 'For templates with a sidebar.', 'featherlite-blocks' ) }
						value={ s.sidebar }
						options={ [ def, ...parts( 'sidebar' ), hide( __( 'No sidebar content', 'featherlite-blocks' ) ) ] }
						onChange={ ( v ) => set( { sidebar: v } ) }
					/>
				) }
				<Select
					label={ __( 'Bottom bar (above the footer)', 'featherlite-blocks' ) }
					value={ String( s.bottomBar || '' ) }
					options={ [
						def,
						{ label: __( 'None on this page', 'featherlite-blocks' ), value: '-1' },
						...patterns.map( ( p ) => ( { label: title( p ), value: String( p.id ) } ) ),
					] }
					onChange={ ( v ) => set( { bottomBar: Number( v ) || 0 } ) }
				/>
				<Select
					label={ __( 'Footer', 'featherlite-blocks' ) }
					value={ s.footer }
					options={ [ def, ...parts( 'footer' ), hide( __( 'No footer', 'featherlite-blocks' ) ) ] }
					onChange={ ( v ) => set( { footer: v } ) }
				/>
				<Select
					label={ __( 'Layout', 'featherlite-blocks' ) }
					value={ s.layout }
					options={ [
						def,
						{ label: __( 'Stretched', 'featherlite-blocks' ), value: 'stretched' },
						{ label: __( 'Boxed', 'featherlite-blocks' ), value: 'boxed' },
						{ label: __( 'Framed', 'featherlite-blocks' ), value: 'framed' },
					] }
					onChange={ ( v ) => set( { layout: v } ) }
				/>
				<Select
					label={ __( 'Text width', 'featherlite-blocks' ) }
					value={ s.contentWidth }
					options={ [
						def,
						{ label: __( 'Narrow (easier reading)', 'featherlite-blocks' ), value: 'narrow' },
						{ label: __( 'Wide', 'featherlite-blocks' ), value: 'wide' },
					] }
					onChange={ ( v ) => set( { contentWidth: v } ) }
				/>
			</VStack>
		</PluginDocumentSettingPanel>
	);
};

registerPlugin( 'featherlite-page-settings', { render: PageSettings } );
