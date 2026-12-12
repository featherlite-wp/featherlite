/**
 * Featherlite: animate on scroll. Loaded as a module only on pages that use it.
 * Adds .is-in when an element enters the viewport, then removes the animation
 * classes so the block's own transitions (hover effects etc.) work again.
 */
const items = document.querySelectorAll( '.fl-anim' );

// "Reveal word by word": wrap each word in a span with its index.
const splitWords = ( el ) => {
	const walker = document.createTreeWalker( el, NodeFilter.SHOW_TEXT );
	const nodes = [];
	while ( walker.nextNode() ) {
		nodes.push( walker.currentNode );
	}
	let i = 0;
	nodes.forEach( ( node ) => {
		const frag = document.createDocumentFragment();
		node.textContent.split( /(\s+)/ ).forEach( ( part ) => {
			if ( ! part ) {
				return;
			}
			if ( /^\s+$/.test( part ) ) {
				frag.append( part );
				return;
			}
			const span = document.createElement( 'span' );
			span.className = 'fl-w';
			span.style.setProperty( '--i', i++ );
			span.textContent = part;
			frag.append( span );
		} );
		node.replaceWith( frag );
	} );
	el.dataset.words = i;
	el.classList.add( 'is-split' );
};

document.querySelectorAll( '.fl-anim--words' ).forEach( splitWords );

const finish = ( el ) => {
	const style = getComputedStyle( el );
	const ms = ( parseFloat( style.getPropertyValue( '--fl-dur' ) ) || 700 ) +
		( parseFloat( style.getPropertyValue( '--fl-delay' ) ) || 0 ) +
		( parseInt( el.dataset.words || 0, 10 ) * 70 );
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
