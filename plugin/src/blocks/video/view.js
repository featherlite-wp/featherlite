/**
 * Video: create the player only when the visitor presses play, either in
 * place of the cover image or inside a popup.
 */
const player = ( root ) => {
	const src = root.dataset.src;
	let el;
	if ( root.dataset.provider === 'file' ) {
		el = document.createElement( 'video' );
		el.src = src;
		el.controls = true;
		el.autoplay = true;
		el.playsInline = true;
	} else {
		el = document.createElement( 'iframe' );
		el.src = src;
		el.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
		el.allowFullscreen = true;
		el.referrerPolicy = 'strict-origin-when-cross-origin';
	}
	el.title = root.dataset.title || 'Video';
	el.className = 'wp-block-featherlite-video__player';
	return el;
};

let dialog;
const popup = ( root ) => {
	if ( ! dialog ) {
		dialog = document.createElement( 'dialog' );
		dialog.className = 'wp-block-featherlite-video__dialog';
		dialog.innerHTML =
			'<button type="button" class="wp-block-featherlite-video__close" aria-label="Close"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button><div class="wp-block-featherlite-video__frame"></div>';
		document.body.append( dialog );
		dialog.querySelector( 'button' ).addEventListener( 'click', () => dialog.close() );
		dialog.addEventListener( 'click', ( e ) => e.target === dialog && dialog.close() );
		// Remove the player on close so the video stops.
		dialog.addEventListener( 'close', () => dialog.querySelector( '.wp-block-featherlite-video__frame' ).replaceChildren() );
	}
	const frame = dialog.querySelector( '.wp-block-featherlite-video__frame' );
	const ratio = root.style.aspectRatio || '16/9';
	frame.style.aspectRatio = ratio;
	// Keep tall videos inside the screen.
	frame.style.width = `min(100%, calc((100dvh - 4rem) * (${ ratio })))`;
	frame.replaceChildren( player( root ) );
	dialog.showModal();
};

document.querySelectorAll( '.wp-block-featherlite-video[data-src]' ).forEach( ( root ) => {
	root.querySelector( 'button' )?.addEventListener( 'click', () => {
		if ( root.classList.contains( 'is-mode-popup' ) ) {
			popup( root );
			return;
		}
		const el = player( root );
		root.replaceChildren( el );
		el.focus();
	} );
} );
