/**
 * Featherlite: background videos for Cover and Group. Created after the page
 * has loaded, skipped for reduced motion and (unless enabled) on phones.
 */
const reduce = matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
const phone = matchMedia( '(max-width: 767px)' ).matches;

const start = () => {
	document.querySelectorAll( '.fl-video-bg[data-src]' ).forEach( ( box ) => {
		if ( reduce || ( phone && ! box.dataset.mobile ) ) {
			return;
		}
		let el;
		if ( box.dataset.provider === 'file' ) {
			el = document.createElement( 'video' );
			Object.assign( el, { src: box.dataset.src, muted: true, loop: true, autoplay: true, playsInline: true } );
		} else {
			el = document.createElement( 'iframe' );
			el.src = box.dataset.src;
			el.allow = 'autoplay; encrypted-media';
			el.tabIndex = -1;
			el.title = 'Background video';
		}
		el.addEventListener( 'load', () => box.classList.add( 'is-ready' ) );
		el.addEventListener( 'playing', () => box.classList.add( 'is-ready' ) );
		box.append( el );
	} );
};

if ( document.readyState === 'complete' ) {
	start();
} else {
	window.addEventListener( 'load', start );
}
