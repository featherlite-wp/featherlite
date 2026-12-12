/**
 * Counter: count up when the number scrolls into view.
 * Loaded as a module only on pages that contain a Counter block.
 */
import formatNumber from './format';

const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

function animate( el ) {
	const start = parseFloat( el.dataset.start ) || 0;
	const end = parseFloat( el.dataset.end ) || 0;
	const decimals = parseInt( el.dataset.decimals, 10 ) || 0;
	const duration = parseInt( el.dataset.duration, 10 ) || 2000;
	const sep = el.dataset.separator ?? ',';
	const point = el.dataset.point || '.';
	const t0 = performance.now();

	const frame = ( now ) => {
		const p = Math.min( 1, ( now - t0 ) / duration );
		const eased = 1 - Math.pow( 1 - p, 3 ); // ease-out cubic
		el.textContent = formatNumber( start + ( end - start ) * eased, decimals, sep, point );
		if ( p < 1 ) {
			requestAnimationFrame( frame );
		}
	};

	requestAnimationFrame( frame );
}

const values = document.querySelectorAll( '.wp-block-featherlite-counter__value' );

if ( values.length && ! reduceMotion && 'IntersectionObserver' in window ) {
	const observer = new IntersectionObserver(
		( entries ) => {
			entries.forEach( ( entry ) => {
				if ( entry.isIntersecting ) {
					observer.unobserve( entry.target );
					animate( entry.target );
				}
			} );
		},
		{ threshold: 0.4 }
	);

	values.forEach( ( el ) => {
		// Show the start value until the counter is visible.
		el.textContent = formatNumber(
			parseFloat( el.dataset.start ) || 0,
			parseInt( el.dataset.decimals, 10 ) || 0,
			el.dataset.separator ?? ',',
			el.dataset.point || '.'
		);
		observer.observe( el );
	} );
}
