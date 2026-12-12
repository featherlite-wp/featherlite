/**
 * Featherlite: animate on scroll. Loaded as a module only on pages that use it.
 * Adds .is-in when an element enters the viewport, then removes the animation
 * classes so the block's own transitions (hover effects etc.) work again.
 */
const items = document.querySelectorAll( '.fl-anim' );

const finish = ( el ) => {
	const style = getComputedStyle( el );
	const ms = ( parseFloat( style.getPropertyValue( '--fl-dur' ) ) || 700 ) +
		( parseFloat( style.getPropertyValue( '--fl-delay' ) ) || 0 );
	el.classList.add( 'is-in' );
	setTimeout( () => {
		el.className = el.className.replace( /\bfl-anim(--[\w-]+)?\b/g, '' ).replace( /\s+/g, ' ' ).trim();
	}, ms + 100 );
};

if ( ! ( 'IntersectionObserver' in window ) || matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
	items.forEach( ( el ) => el.classList.add( 'is-in' ) );
} else {
	const io = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				// In view, or already scrolled past (e.g. restored scroll position).
				if ( entry.isIntersecting || entry.boundingClientRect.bottom < 0 ) {
					io.unobserve( entry.target );
					finish( entry.target );
				}
			} );
		},
		{ rootMargin: '0px 0px -8% 0px', threshold: 0.12 }
	);
	items.forEach( ( el ) => io.observe( el ) );
}
