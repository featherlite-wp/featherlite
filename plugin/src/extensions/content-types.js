/**
 * Sidebar panels for Portfolio project details and Testimonial details.
 */
import { __ } from '@wordpress/i18n';
import { registerPlugin } from '@wordpress/plugins';
import { PluginDocumentSettingPanel } from '@wordpress/editor';
import { useSelect } from '@wordpress/data';
import { useEntityProp } from '@wordpress/core-data';
import { TextControl, RangeControl, __experimentalVStack as VStack } from '@wordpress/components';

const useMeta = ( postType ) => {
	const [ meta, setMeta ] = useEntityProp( 'postType', postType, 'meta' );
	return [ meta || {}, ( key, value ) => setMeta( { ...meta, [ key ]: value } ) ];
};

const text = ( meta, set, key, label, props = {} ) => (
	<TextControl
		label={ label }
		value={ meta[ key ] || '' }
		onChange={ ( v ) => set( key, v ) }
		__next40pxDefaultSize
		__nextHasNoMarginBottom
		{ ...props }
	/>
);

const ProjectPanel = () => {
	const [ meta, set ] = useMeta( 'fl_portfolio' );
	return (
		<PluginDocumentSettingPanel name="featherlite-project" title={ __( 'Project details', 'featherlite-blocks' ) }>
			<VStack spacing={ 4 }>
				{ text( meta, set, 'fl_client', __( 'Client', 'featherlite-blocks' ) ) }
				{ text( meta, set, 'fl_project_date', __( 'Date', 'featherlite-blocks' ), {
					help: __( 'Any text, for example "Spring 2026".', 'featherlite-blocks' ),
				} ) }
				{ text( meta, set, 'fl_project_url', __( 'Project link', 'featherlite-blocks' ), {
					type: 'url',
					placeholder: 'https://',
				} ) }
				<p className="components-base-control__help">
					{ __( 'Shown by the Project Details block. Empty fields are left out.', 'featherlite-blocks' ) }
				</p>
			</VStack>
		</PluginDocumentSettingPanel>
	);
};

const TestimonialPanel = () => {
	const [ meta, set ] = useMeta( 'fl_testimonial' );
	return (
		<PluginDocumentSettingPanel name="featherlite-testimonial" title={ __( 'Testimonial details', 'featherlite-blocks' ) }>
			<VStack spacing={ 4 }>
				<p className="components-base-control__help">
					{ __( 'The title is the person’s name, the content is the quote and the featured image is their photo.', 'featherlite-blocks' ) }
				</p>
				{ text( meta, set, 'fl_role', __( 'Role', 'featherlite-blocks' ), { placeholder: __( 'Marketing lead', 'featherlite-blocks' ) } ) }
				{ text( meta, set, 'fl_company', __( 'Company', 'featherlite-blocks' ) ) }
				<RangeControl
					label={ __( 'Star rating', 'featherlite-blocks' ) }
					help={ __( '0 hides the stars.', 'featherlite-blocks' ) }
					value={ meta.fl_rating || 0 }
					min={ 0 }
					max={ 5 }
					onChange={ ( v ) => set( 'fl_rating', v || 0 ) }
					__next40pxDefaultSize
					__nextHasNoMarginBottom
				/>
			</VStack>
		</PluginDocumentSettingPanel>
	);
};

const ContentTypePanels = () => {
	const postType = useSelect( ( select ) => select( 'core/editor' )?.getCurrentPostType(), [] );
	if ( postType === 'fl_portfolio' ) {
		return <ProjectPanel />;
	}
	if ( postType === 'fl_testimonial' ) {
		return <TestimonialPanel />;
	}
	return null;
};

registerPlugin( 'featherlite-content-types', { render: ContentTypePanels } );
