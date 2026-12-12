/**
 * Search Popup: open the dialog and focus the field; close on the close
 * button, Escape or a click outside the form.
 */
document.querySelectorAll( '.wp-block-featherlite-search-popup' ).forEach( ( root ) => {
	const dialog = root.querySelector( 'dialog' );
	const input = dialog.querySelector( 'input[type="search"]' );
	root.querySelector( '.fl-search-popup__toggle' ).addEventListener( 'click', () => {
		dialog.showModal();
		input.focus();
	} );
	dialog.querySelector( '.fl-search-popup__close' ).addEventListener( 'click', () => dialog.close() );
	dialog.addEventListener( 'click', ( e ) => {
		if ( e.target === dialog ) {
			dialog.close();
		}
	} );
} );
