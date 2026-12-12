/**
 * Section Navigation: highlight the link of the section in view. A sticky
 * bar also adds its height to the page's scroll offset, so sections do not
 * land under it.
 */
const bar = document.querySelector( '.wp-block-featherlite-section-nav.is-display-bar' );
if ( bar ) {
	const root = document.documentElement;
	const sync = () => {
		root.style.setProperty( '--fl-section-nav-height', `${ bar.offsetHeight }px` );
		// Without a sticky header, header.js sets no offset of its own.
		if ( ! root.style.scrollPaddingTop ) {
			root.style.scrollPaddingTop = 'calc(var(--wp-admin--admin-bar--height, 0px) + var(--fl-section-nav-height, 0px) + 1rem)';
		}
	};
	sync();
	new ResizeObserver( sync ).observe( bar );
}

document.querySelectorAll( '.wp-block-featherlite-section-nav' ).forEach( ( nav ) => {
	const links = [ ...nav.querySelectorAll( 'a[href^="#"]' ) ];
	const sections = links.map( ( a ) => document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) ) );
	if ( ! sections.some( Boolean ) ) {
		return;
	}
	const visible = new Map();
	const setCurrent = ( index ) => {
		links.forEach( ( a, i ) => ( i === index ? a.setAttribute( 'aria-current', 'true' ) : a.removeAttribute( 'aria-current' ) ) );
		// Keep the current link in view in a scrolling bar.
		const link = links[ index ];
		if ( link && nav.classList.contains( 'is-display-bar' ) ) {
			const list = nav.querySelector( '.fl-section-nav__list' );
			const l = link.offsetLeft;
			if ( l < list.scrollLeft || l + link.offsetWidth > list.scrollLeft + list.clientWidth ) {
				list.scrollTo( { left: l - 16, behavior: 'smooth' } );
			}
		}
	};
	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( e ) => visible.set( e.target, e.isIntersecting ) );
			// The first section (in page order) that is in the reading area.
			const index = sections.findIndex( ( s ) => s && visible.get( s ) );
			if ( index > -1 ) {
				setCurrent( index );
			}
		},
		{ rootMargin: '-30% 0px -60% 0px' }
	);
	sections.forEach( ( s ) => s && observer.observe( s ) );
} );
