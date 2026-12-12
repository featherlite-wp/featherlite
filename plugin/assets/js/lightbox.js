/**
 * Featherlite lightbox. Any element with [data-fl-lightbox] becomes a group:
 * its images open full size in a <dialog> with previous/next, keyboard,
 * swipe, caption and counter. Loaded only on pages that use it.
 */
const IMG_FILE = /\.(jpe?g|png|gif|webp|avif|svg)(\?.*)?$/i;

const fullSrc = ( img ) => {
	const link = img.closest( 'a' );
	if ( link && IMG_FILE.test( link.pathname ) ) {
		return link.href;
	}
	// Largest candidate from srcset, else src.
	const set = ( img.getAttribute( 'srcset' ) || '' )
		.split( ',' )
		.map( ( s ) => s.trim().split( /\s+/ ) )
		.filter( ( p ) => p[ 0 ] )
		.sort( ( a, b ) => parseInt( b[ 1 ] || 0, 10 ) - parseInt( a[ 1 ] || 0, 10 ) );
	return set[ 0 ]?.[ 0 ] || img.currentSrc || img.src;
};

const captionOf = ( img ) => img.closest( 'figure' )?.querySelector( 'figcaption' )?.textContent.trim() || '';

let dialog;
let items = [];
let index = 0;
let l10n = {};

const show = ( i ) => {
	index = ( i + items.length ) % items.length;
	const item = items[ index ];
	const img = dialog.querySelector( '.fl-lightbox__img' );
	img.classList.remove( 'is-loaded' );
	img.onload = () => img.classList.add( 'is-loaded' );
	img.src = fullSrc( item );
	img.alt = item.alt || '';
	const cap = captionOf( item );
	dialog.querySelector( '.fl-lightbox__caption' ).textContent = cap;
	dialog.querySelector( '.fl-lightbox__counter' ).textContent = items.length > 1 ? `${ index + 1 } / ${ items.length }` : '';
	dialog.classList.toggle( 'is-single', items.length < 2 );
	// Preload neighbours.
	[ index + 1, index - 1 ].forEach( ( n ) => {
		const next = items[ ( n + items.length ) % items.length ];
		if ( next ) {
			new Image().src = fullSrc( next );
		}
	} );
};

const build = () => {
	dialog = document.createElement( 'dialog' );
	dialog.className = 'fl-lightbox';
	dialog.setAttribute( 'aria-label', l10n.label || 'Image viewer' );
	dialog.innerHTML = `
		<figure class="fl-lightbox__figure"><img class="fl-lightbox__img" alt=""><figcaption class="fl-lightbox__caption"></figcaption></figure>
		<span class="fl-lightbox__counter" aria-live="polite"></span>
		<button type="button" class="fl-lightbox__btn fl-lightbox__close" aria-label="${ l10n.close || 'Close' }"><svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
		<button type="button" class="fl-lightbox__btn fl-lightbox__prev" aria-label="${ l10n.prev || 'Previous image' }"><svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>
		<button type="button" class="fl-lightbox__btn fl-lightbox__next" aria-label="${ l10n.next || 'Next image' }"><svg viewBox="0 0 24 24" width="30" height="30" aria-hidden="true"><path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>`;
	document.body.append( dialog );

	const rtl = getComputedStyle( document.documentElement ).direction === 'rtl';
	dialog.querySelector( '.fl-lightbox__close' ).addEventListener( 'click', () => dialog.close() );
	dialog.querySelector( '.fl-lightbox__prev' ).addEventListener( 'click', () => show( index - 1 ) );
	dialog.querySelector( '.fl-lightbox__next' ).addEventListener( 'click', () => show( index + 1 ) );
	dialog.addEventListener( 'click', ( e ) => {
		if ( e.target === dialog || e.target.classList.contains( 'fl-lightbox__figure' ) ) {
			dialog.close();
		}
	} );
	dialog.addEventListener( 'keydown', ( e ) => {
		if ( e.key === 'ArrowRight' ) {
			show( index + ( rtl ? -1 : 1 ) );
		} else if ( e.key === 'ArrowLeft' ) {
			show( index + ( rtl ? 1 : -1 ) );
		}
	} );

	// Swipe.
	let startX = null;
	dialog.addEventListener( 'pointerdown', ( e ) => ( startX = e.clientX ) );
	dialog.addEventListener( 'pointerup', ( e ) => {
		if ( startX === null ) {
			return;
		}
		const dx = e.clientX - startX;
		startX = null;
		if ( Math.abs( dx ) > 50 && items.length > 1 ) {
			show( index + ( ( dx < 0 ) !== rtl ? 1 : -1 ) );
		}
	} );
};

const open = ( group, img ) => {
	if ( ! dialog ) {
		build();
	}
	items = [ ...group.querySelectorAll( 'img' ) ].filter( ( i ) => ! i.closest( '[aria-hidden="true"]' ) );
	show( Math.max( 0, items.indexOf( img ) ) );
	dialog.showModal();
};

document.querySelectorAll( '[data-fl-lightbox]' ).forEach( ( group ) => {
	try {
		l10n = Object.assign( l10n, JSON.parse( group.dataset.flLightbox || '{}' ) );
	} catch ( e ) {}

	group.querySelectorAll( 'img' ).forEach( ( img, i ) => {
		const link = img.closest( 'a' );
		// Images linked somewhere other than their file keep their link.
		if ( link && ! IMG_FILE.test( link.pathname ) ) {
			return;
		}
		const target = link || img;
		if ( ! link ) {
			img.tabIndex = 0;
			img.setAttribute( 'role', 'button' );
			img.setAttribute( 'aria-label', ( l10n.open || 'Open image %d' ).replace( '%d', i + 1 ) + ( img.alt ? ': ' + img.alt : '' ) );
			img.addEventListener( 'keydown', ( e ) => {
				if ( e.key === 'Enter' || e.key === ' ' ) {
					e.preventDefault();
					open( group, img );
				}
			} );
		}
		target.classList.add( 'fl-lightbox-trigger' );
		target.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			open( group, img );
		} );
	} );
} );
