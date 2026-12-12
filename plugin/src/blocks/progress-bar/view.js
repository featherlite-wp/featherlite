/**
 * Progress Bar: fill each bar when it scrolls into view.
 */
const bars = document.querySelectorAll( '.wp-block-featherlite-progress-bar' );
const show = ( el ) => el.classList.add( 'is-in' );

if ( ! ( 'IntersectionObserver' in window ) ) {
	bars.forEach( show );
} else {
	const io = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting || entry.boundingClientRect.bottom < 0 ) {
					io.unobserve( entry.target );
					show( entry.target );
				}
			} );
		},
		{ threshold: 0.3 }
	);
	bars.forEach( ( el ) => io.observe( el ) );
}
