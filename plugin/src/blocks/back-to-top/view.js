/**
 * Back to Top: show after scrolling, scroll up smoothly (unless the visitor
 * prefers reduced motion) and move keyboard focus to the top of the page.
 */
const button = document.querySelector( '.wp-block-featherlite-back-to-top' );

if ( button ) {
	const after = parseInt( button.dataset.showAfter, 10 ) || 600;
	let ticking = false;
	const update = () => {
		ticking = false;
		button.classList.toggle( 'is-visible', window.scrollY > after );
	};
	window.addEventListener( 'scroll', () => {
		if ( ! ticking ) {
			ticking = true;
			requestAnimationFrame( update );
		}
	}, { passive: true } );
	update();

	button.addEventListener( 'click', ( e ) => {
		e.preventDefault();
		const smooth = ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
		window.scrollTo( { top: 0, behavior: smooth ? 'smooth' : 'auto' } );
		const target = document.querySelector( '.wp-site-blocks' ) || document.body;
		target.setAttribute( 'tabindex', '-1' );
		target.focus( { preventScroll: true } );
		target.addEventListener( 'blur', () => target.removeAttribute( 'tabindex' ), { once: true } );
	} );
}
