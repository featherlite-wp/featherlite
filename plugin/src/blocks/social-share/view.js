/**
 * Social Share: copy-link button and the phone's own share menu.
 */
document.querySelectorAll( '.wp-block-featherlite-social-share' ).forEach( ( root ) => {
	const status = root.querySelector( '[role="status"]' );

	root.querySelectorAll( '[data-fl-copy]' ).forEach( ( btn ) => {
		btn.addEventListener( 'click', async () => {
			try {
				await navigator.clipboard.writeText( btn.dataset.flCopy );
				btn.classList.add( 'is-copied' );
				status.textContent = btn.dataset.copied;
				setTimeout( () => {
					btn.classList.remove( 'is-copied' );
					status.textContent = '';
				}, 2000 );
			} catch ( e ) {
				window.prompt( '', btn.dataset.flCopy ); // eslint-disable-line no-alert
			}
		} );
	} );

	root.querySelectorAll( '[data-fl-share]' ).forEach( ( btn ) => {
		if ( ! navigator.share ) {
			btn.closest( 'li' ).remove();
			return;
		}
		btn.hidden = false;
		btn.addEventListener( 'click', () => {
			navigator.share( { url: btn.dataset.flShare, title: btn.dataset.title } ).catch( () => {} );
		} );
	} );
} );
