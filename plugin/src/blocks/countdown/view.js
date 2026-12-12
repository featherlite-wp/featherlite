/**
 * Countdown: update every second until the end time.
 */
const SIZES = { d: 86400, h: 3600, m: 60, s: 1 };

document.querySelectorAll( '.wp-block-featherlite-countdown[data-end]' ).forEach( ( el ) => {
	const end = parseInt( el.dataset.end, 10 );
	const numbers = [ ...el.querySelectorAll( '[data-unit]' ) ];
	const message = el.querySelector( '.wp-block-featherlite-countdown__message' );

	const update = () => {
		let left = Math.max( 0, Math.floor( ( end - Date.now() ) / 1000 ) );
		numbers.forEach( ( n ) => {
			const size = SIZES[ n.dataset.unit ];
			n.textContent = String( Math.floor( left / size ) ).padStart( 2, '0' );
			left %= size;
		} );
		if ( end <= Date.now() ) {
			if ( message ) {
				message.hidden = false;
				numbers.forEach( ( n ) => ( n.parentElement.hidden = true ) );
			}
			return false;
		}
		return true;
	};

	if ( update() ) {
		const timer = setInterval( () => update() || clearInterval( timer ), 1000 );
	}
} );
