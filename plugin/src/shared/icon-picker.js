/**
 * Shared icon picker. Loads the icon library only when opened, and returns
 * the chosen icon as a complete inline SVG string, which the block saves.
 */
import { __, sprintf } from '@wordpress/i18n';
import { useEffect, useMemo, useState } from '@wordpress/element';
import {
	Button,
	Modal,
	SearchControl,
	Spinner,
	TabPanel,
	TextareaControl,
} from '@wordpress/components';

let libraryPromise;
const loadLibrary = () => {
	if ( ! libraryPromise ) {
		const url = window.featherliteBlocks?.iconsUrl;
		libraryPromise = url
			? window.fetch( url ).then( ( r ) => r.json() )
			: Promise.reject( new Error( 'Icon library URL missing' ) );
	}
	return libraryPromise;
};

const LUCIDE_ATTRS =
	'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"';

export const buildSvg = ( set, icon ) =>
	set === 'brands'
		? `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${ icon[ 2 ] }" fill="currentColor" aria-hidden="true" focusable="false">${ icon[ 1 ] }</svg>`
		: `<svg xmlns="http://www.w3.org/2000/svg" ${ LUCIDE_ATTRS } aria-hidden="true" focusable="false">${ icon[ 1 ] }</svg>`;

/** Renders a saved SVG string. Only used in the editor. */
export const SvgIcon = ( { svg, className, style } ) =>
	svg ? (
		<span
			className={ className }
			style={ style }
			// The SVG comes from the bundled library or a user with
			// permission to post HTML; the server sanitizes it again on render.
			dangerouslySetInnerHTML={ { __html: svg } }
		/>
	) : null;

export const SHAPES = [
	{ label: __( 'None', 'featherlite-blocks' ), value: '' },
	{ label: __( 'Circle', 'featherlite-blocks' ), value: 'circle' },
	{ label: __( 'Rounded square', 'featherlite-blocks' ), value: 'rounded' },
	{ label: __( 'Square', 'featherlite-blocks' ), value: 'square' },
];

const MAX_RESULTS = 240;

const IconGrid = ( { set, icons, search, current, onSelect } ) => {
	const results = useMemo( () => {
		const q = search.trim().toLowerCase();
		const list = q
			? icons.filter( ( i ) => i[ 0 ].includes( q ) || ( set === 'lucide' && i[ 2 ].includes( q ) ) )
			: icons;
		return list.slice( 0, MAX_RESULTS );
	}, [ icons, search, set ] );

	if ( ! results.length ) {
		return <p>{ __( 'No icons found.', 'featherlite-blocks' ) }</p>;
	}

	return (
		<div className="fl-icon-grid">
			{ results.map( ( icon ) => {
				const name = `${ set }/${ icon[ 0 ] }`;
				return (
					<Button
						key={ name }
						className={ 'fl-icon-grid__item' + ( current === name ? ' is-selected' : '' ) }
						label={ icon[ 0 ] }
						showTooltip
						onClick={ () => onSelect( buildSvg( set, icon ), name ) }
					>
						<SvgIcon svg={ buildSvg( set, icon ) } />
					</Button>
				);
			} ) }
		</div>
	);
};

const PickerModal = ( { current, onSelect, onClose } ) => {
	const [ library, setLibrary ] = useState( null );
	const [ error, setError ] = useState( false );
	const [ search, setSearch ] = useState( '' );
	const [ custom, setCustom ] = useState( '' );

	useEffect( () => {
		loadLibrary().then( setLibrary, () => setError( true ) );
	}, [] );

	const tabs = [
		{ name: 'lucide', title: __( 'Icons', 'featherlite-blocks' ) },
		{ name: 'brands', title: __( 'Brands', 'featherlite-blocks' ) },
		{ name: 'custom', title: __( 'Custom SVG', 'featherlite-blocks' ) },
	];

	return (
		<Modal
			title={ __( 'Choose an icon', 'featherlite-blocks' ) }
			onRequestClose={ onClose }
			className="fl-icon-modal"
			size="large"
		>
			<TabPanel tabs={ tabs } initialTabName={ current?.startsWith( 'brands/' ) ? 'brands' : 'lucide' }>
				{ ( tab ) => {
					if ( tab.name === 'custom' ) {
						return (
							<div className="fl-icon-custom">
								<TextareaControl
									label={ __( 'Paste SVG code', 'featherlite-blocks' ) }
									help={ __( 'Use fill="currentColor" or stroke="currentColor" so the icon takes the block colour. Unsafe code is removed when the page is shown.', 'featherlite-blocks' ) }
									value={ custom }
									onChange={ setCustom }
									rows={ 6 }
									__nextHasNoMarginBottom
								/>
								<Button
									variant="primary"
									disabled={ ! /^\s*<svg[\s>]/i.test( custom ) }
									onClick={ () => onSelect( custom.trim(), 'custom' ) }
								>
									{ __( 'Use this SVG', 'featherlite-blocks' ) }
								</Button>
							</div>
						);
					}
					if ( error ) {
						return <p>{ __( 'The icon library could not be loaded. Run the plugin build.', 'featherlite-blocks' ) }</p>;
					}
					if ( ! library ) {
						return <Spinner />;
					}
					const set = library[ tab.name ];
					return (
						<>
							<SearchControl
								value={ search }
								onChange={ setSearch }
								placeholder={ sprintf(
									/* translators: %d: number of icons */
									__( 'Search %d icons', 'featherlite-blocks' ),
									set.icons.length
								) }
								__nextHasNoMarginBottom
							/>
							<IconGrid
								set={ tab.name }
								icons={ set.icons }
								search={ search }
								current={ current }
								onSelect={ onSelect }
							/>
							<p className="fl-icon-credit">{ set.credit }</p>
						</>
					);
				} }
			</TabPanel>
		</Modal>
	);
};

/**
 * Button that shows the current icon and opens the picker.
 *
 * @param {Object}   props
 * @param {string}   props.svg       Current SVG.
 * @param {string}   props.name      Current icon id, e.g. "lucide/rocket".
 * @param {Function} props.onChange  Called with ( svg, name ).
 * @param {boolean}  props.allowNone Show a "Remove" button.
 */
export default function IconPicker( { svg, name, onChange, allowNone = false } ) {
	const [ open, setOpen ] = useState( false );

	return (
		<div className="fl-icon-picker">
			<Button variant="secondary" onClick={ () => setOpen( true ) } className="fl-icon-picker__button">
				{ svg ? <SvgIcon svg={ svg } className="fl-icon-picker__preview" /> : null }
				{ svg ? __( 'Change icon', 'featherlite-blocks' ) : __( 'Choose icon', 'featherlite-blocks' ) }
			</Button>
			{ allowNone && svg && (
				<Button variant="tertiary" isDestructive onClick={ () => onChange( '', '' ) }>
					{ __( 'Remove', 'featherlite-blocks' ) }
				</Button>
			) }
			{ open && (
				<PickerModal
					current={ name }
					onClose={ () => setOpen( false ) }
					onSelect={ ( newSvg, newName ) => {
						onChange( newSvg, newName );
						setOpen( false );
					} }
				/>
			) }
		</div>
	);
}
