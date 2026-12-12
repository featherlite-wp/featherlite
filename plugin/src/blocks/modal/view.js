/**
 * Modal: open from the block's button, from any link to the block's anchor,
 * or automatically. Closes on the close button, Escape, or a backdrop click.
 */
const dialogFor = ( root ) => root?.querySelector( ':scope > dialog' );

const open = ( dialog ) => {
	if ( dialog && ! dialog.open ) {
		dialog.showModal();
	}
};

document.querySelectorAll( '.wp-block-featherlite-modal' ).forEach( ( root ) => {
	const dialog = dialogFor( root );
	if ( ! dialog ) {
		return;
	}

	root.querySelector( '[data-fl-modal-open]' )?.addEventListener( 'click', () => open( dialog ) );
	dialog.querySelector( '[data-fl-modal-close]' )?.addEventListener( 'click', () => dialog.close() );

	// Backdrop click: the click lands on the dialog itself, outside its box.
	dialog.addEventListener( 'click', ( e ) => {
		if ( e.target !== dialog ) {
			return;
		}
		const r = dialog.getBoundingClientRect();
		if ( e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom ) {
			dialog.close();
		}
	} );

	// Stop video and audio when closed.
	dialog.addEventListener( 'close', () => {
		dialog.querySelectorAll( 'video, audio' ).forEach( ( m ) => m.pause() );
	} );

	if ( root.classList.contains( 'is-trigger-auto' ) ) {
		const key = 'fl-modal-seen-' + ( root.id || dialog.id );
		let seen = false;
		try {
			seen = root.dataset.once && localStorage.getItem( key );
		} catch ( e ) {}
		if ( ! seen ) {
			setTimeout( () => {
				open( dialog );
				try {
					if ( root.dataset.once ) {
						localStorage.setItem( key, '1' );
					}
				} catch ( e ) {}
			}, ( parseInt( root.dataset.delay, 10 ) || 0 ) * 1000 );
		}
	}
} );

// Links to a modal's anchor, anywhere on the page.
document.addEventListener( 'click', ( e ) => {
	const link = e.target.closest?.( 'a[href*="#"]' );
	if ( ! link || link.origin + link.pathname !== location.origin + location.pathname ) {
		return;
	}
	const id = decodeURIComponent( link.hash.slice( 1 ) );
	const root = id && document.getElementById( id );
	if ( root?.classList.contains( 'wp-block-featherlite-modal' ) ) {
		e.preventDefault();
		open( dialogFor( root ) );
	}
} );
