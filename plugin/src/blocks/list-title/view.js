/**
 * List Title: the hover image follows the cursor (only with a mouse).
 */
if ( matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) {
	document.querySelectorAll( '.wp-block-featherlite-list-title.is-image-follow' ).forEach( ( block ) => {
		const list = block.querySelector( '.fl-list-title__list' );
		let frame;
		list.addEventListener( 'pointermove', ( e ) => {
			cancelAnimationFrame( frame );
			frame = requestAnimationFrame( () => {
				const r = list.getBoundingClientRect();
				list.style.setProperty( '--fl-x', `${ e.clientX - r.left }px` );
				list.style.setProperty( '--fl-y', `${ e.clientY - r.top }px` );
			} );
		} );
	} );
}
