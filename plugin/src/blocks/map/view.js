/**
 * Map: load the map after the visitor clicks "Load map".
 */
document.querySelectorAll( '.wp-block-featherlite-map[data-src]' ).forEach( ( root ) => {
	root.querySelector( 'button' )?.addEventListener( 'click', () => {
		const frame = document.createElement( 'iframe' );
		frame.src = root.dataset.src;
		frame.title = root.dataset.title;
		frame.referrerPolicy = 'no-referrer-when-downgrade';
		root.replaceChildren( frame );
	} );
} );
