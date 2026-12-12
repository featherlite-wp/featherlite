/**
 * Header behaviour: marks the header as scrolled, hides it while scrolling
 * down and shows it again on scroll up ("reveal"), and keeps
 * --fl-header-height current so in-page links stop below a sticky header.
 */
const header = document.querySelector( '.fl-header--sticky, .fl-header-overlay > .site-header' );

if ( header ) {
	const root = document.documentElement;
	const reveal = header.classList.contains( 'fl-header--reveal' );
	const sticky = header.classList.contains( 'fl-header--sticky' );
	const logo = header.querySelector( '.wp-block-site-logo img' );
	if ( logo ) {
		header.style.setProperty( '--fl-logo-width', `${ logo.getBoundingClientRect().width || 40 }px` );
	}

	const measure = () => {
		const h = Math.round( header.getBoundingClientRect().height );
		root.style.setProperty( '--fl-header-height', `${ h }px` );
		if ( sticky ) {
			root.style.scrollPaddingTop = `calc(${ h }px + var(--wp-admin--admin-bar--height, 0px) + var(--fl-section-nav-height, 0px) + 1rem)`;
		}
	};
	measure();
	new ResizeObserver( measure ).observe( header );

	let last = window.scrollY;
	let ticking = false;
	const update = () => {
		ticking = false;
		const y = window.scrollY;
		// A little hysteresis so a shrinking header does not flicker.
		if ( y > 60 ) {
			header.classList.add( 'is-scrolled' );
		} else if ( y < 10 ) {
			header.classList.remove( 'is-scrolled' );
		}
		if ( reveal ) {
			const menuOpen = header.querySelector( '.is-menu-open, [aria-expanded="true"]' );
			if ( y > last + 4 && y > 200 && ! menuOpen && ! header.contains( document.activeElement ) ) {
				header.classList.add( 'is-hidden' );
			} else if ( y < last - 4 || y < 200 ) {
				header.classList.remove( 'is-hidden' );
			}
		}
		last = y;
	};
	window.addEventListener(
		'scroll',
		() => {
			if ( ! ticking ) {
				ticking = true;
				requestAnimationFrame( update );
			}
		},
		{ passive: true }
	);
	// Keyboard users tabbing into a hidden header bring it back.
	header.addEventListener( 'focusin', () => header.classList.remove( 'is-hidden' ) );
	update();
}
