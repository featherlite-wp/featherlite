/**
 * Tabs: click and keyboard support (arrow keys, Home, End), opening a tab
 * from the URL hash, and from the browser's find in page.
 */
document.querySelectorAll( '.wp-block-featherlite-tabs' ).forEach( ( root ) => {
	const list = root.querySelector( ':scope > .wp-block-featherlite-tabs__list' );
	const tabs = [ ...list.querySelectorAll( ':scope > [role="tab"]' ) ];
	const panels = tabs.map( ( t ) => document.getElementById( t.getAttribute( 'aria-controls' ) ) );
	const vertical = root.classList.contains( 'is-vertical' );

	const select = ( index, focus = false ) => {
		tabs.forEach( ( tab, i ) => {
			const on = i === index;
			tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			tab.tabIndex = on ? 0 : -1;
			if ( on ) {
				panels[ i ]?.removeAttribute( 'hidden' );
			} else {
				panels[ i ]?.setAttribute( 'hidden', 'until-found' );
			}
		} );
		if ( focus ) {
			tabs[ index ].focus();
		}
	};

	tabs.forEach( ( tab, i ) => {
		tab.addEventListener( 'click', () => select( i ) );
		tab.addEventListener( 'keydown', ( e ) => {
			const next = vertical ? 'ArrowDown' : 'ArrowRight';
			const prev = vertical ? 'ArrowUp' : 'ArrowLeft';
			let to = null;
			if ( e.key === next ) {
				to = ( i + 1 ) % tabs.length;
			} else if ( e.key === prev ) {
				to = ( i - 1 + tabs.length ) % tabs.length;
			} else if ( e.key === 'Home' ) {
				to = 0;
			} else if ( e.key === 'End' ) {
				to = tabs.length - 1;
			}
			if ( to !== null ) {
				e.preventDefault();
				select( to, true );
			}
		} );
	} );

	panels.forEach( ( panel, i ) => panel?.addEventListener( 'beforematch', () => select( i ) ) );

	// Open the tab that contains the element named in the URL hash.
	const openFromHash = () => {
		const id = decodeURIComponent( location.hash.slice( 1 ) );
		const target = id && document.getElementById( id );
		if ( target ) {
			const i = panels.findIndex( ( p ) => p && ( p === target || p.contains( target ) ) );
			if ( i >= 0 ) {
				select( i );
			}
		}
	};
	openFromHash();
	window.addEventListener( 'hashchange', openFromHash );
} );
