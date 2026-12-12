/**
 * Mega Menu: open on hover or click, keyboard support, and position the
 * panel so it lines up with the site (or screen) width below the header.
 */
const items = [ ...document.querySelectorAll( '.fl-mega-menu' ) ];
const wide = () => parseFloat( getComputedStyle( document.body ).getPropertyValue( '--wp--style--global--wide-size' ) ) || 1240;
const inMobileMenu = ( el ) => !! el.closest( '.wp-block-navigation__responsive-container.is-menu-open' );

const place = ( item ) => {
	const panel = item.querySelector( '.fl-mega-menu__panel' );
	if ( inMobileMenu( item ) ) {
		panel.style.removeProperty( 'left' );
		panel.style.removeProperty( 'top' );
		panel.style.removeProperty( 'width' );
		return;
	}
	const parent = panel.offsetParent || document.body;
	const pr = parent.getBoundingClientRect();
	const vw = document.documentElement.clientWidth;
	const gutter = 16;
	let width;
	let left;
	const mode = item.dataset.flWidth;
	if ( mode === 'full' ) {
		width = vw;
		left = 0;
	} else if ( mode === 'custom' ) {
		width = Math.min( parseFloat( getComputedStyle( panel ).getPropertyValue( '--fl-mega-width' ) ) || 720, vw - gutter * 2 );
		left = Math.min( Math.max( item.getBoundingClientRect().left, gutter ), vw - gutter - width );
	} else {
		width = Math.min( wide(), vw - gutter * 2 );
		left = ( vw - width ) / 2;
	}
	// Open just below the header when there is one, else below the item.
	const header = item.closest( 'header' );
	const bottom = header ? header.getBoundingClientRect().bottom : item.getBoundingClientRect().bottom;
	panel.style.width = `${ width }px`;
	panel.style.left = `${ left - pr.left }px`;
	panel.style.top = `${ bottom - pr.top }px`;
};

const setOpen = ( item, open ) => {
	if ( open ) {
		items.forEach( ( other ) => other !== item && setOpen( other, false ) );
	}
	item.classList.toggle( 'is-open', open );
	// Measure once the panel is displayed.
	if ( open ) {
		place( item );
	}
	item.querySelector( '.fl-mega-menu__toggle' )?.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
};

items.forEach( ( item ) => {
	const toggle = item.querySelector( '.fl-mega-menu__toggle' );
	let timer;

	toggle.addEventListener( 'click', () => setOpen( item, ! item.classList.contains( 'is-open' ) ) );

	if ( item.classList.contains( 'open-on-hover' ) && matchMedia( '(hover: hover)' ).matches ) {
		item.addEventListener( 'pointerenter', () => {
			if ( ! inMobileMenu( item ) ) {
				clearTimeout( timer );
				setOpen( item, true );
			}
		} );
		item.addEventListener( 'pointerleave', () => {
			if ( ! inMobileMenu( item ) ) {
				timer = setTimeout( () => setOpen( item, false ), 250 );
			}
		} );
	}

	item.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'Escape' && item.classList.contains( 'is-open' ) ) {
			setOpen( item, false );
			toggle.focus();
		}
	} );
	item.addEventListener( 'focusout', ( e ) => {
		if ( ! item.contains( e.relatedTarget ) && ! inMobileMenu( item ) ) {
			setOpen( item, false );
		}
	} );
} );

document.addEventListener( 'click', ( e ) => {
	items.forEach( ( item ) => ! item.contains( e.target ) && ! inMobileMenu( item ) && setOpen( item, false ) );
} );

let raf;
window.addEventListener( 'resize', () => {
	cancelAnimationFrame( raf );
	raf = requestAnimationFrame( () => items.forEach( ( item ) => item.classList.contains( 'is-open' ) && place( item ) ) );
} );
