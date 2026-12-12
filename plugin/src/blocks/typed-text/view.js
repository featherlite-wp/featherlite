/**
 * Typed Text: types and deletes each word in turn. Starts when the block
 * scrolls into view; stays on the first word for reduced-motion users.
 */
const run = ( el ) => {
	const { words, speed, pause, loop } = JSON.parse( el.dataset.typed );
	let index = 0;
	let text = words[ 0 ];
	let deleting = true;

	const tick = () => {
		const word = words[ index ];
		if ( deleting ) {
			text = text.slice( 0, -1 );
			if ( ! text ) {
				deleting = false;
				index = ( index + 1 ) % words.length;
			}
		} else {
			text = word.slice( 0, text.length + 1 );
			if ( text === word ) {
				if ( ! loop && index === words.length - 1 ) {
					el.textContent = text;
					return;
				}
				deleting = true;
				el.textContent = text;
				setTimeout( tick, pause );
				return;
			}
		}
		el.textContent = text;
		setTimeout( tick, deleting ? speed / 2 : speed );
	};

	setTimeout( tick, pause );
};

if ( ! matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
	const items = document.querySelectorAll( '[data-typed]' );
	const io = new IntersectionObserver( ( entries ) => {
		entries.forEach( ( entry ) => {
			if ( entry.isIntersecting ) {
				io.unobserve( entry.target );
				run( entry.target );
			}
		} );
	} );
	items.forEach( ( el ) => {
		if ( JSON.parse( el.dataset.typed ).words.length > 1 ) {
			io.observe( el );
		}
	} );
}
