/**
 * Query Loop add-ons: filter links and "load more" without a page reload.
 *
 * Both are ordinary links rendered by the server (filter links, and the
 * Pagination block's "next" link), so everything works without this script.
 * Here the next page is fetched, and the matching query on it (same
 * data-fl-query index) supplies the new posts.
 */
const parser = new DOMParser();
const SELECTOR = ( id ) => `[data-fl-query="${ id }"]`;

const fetchQuery = async ( url, id ) => {
	const res = await fetch( url, { credentials: 'same-origin', headers: { 'X-Requested-With': 'featherlite' } } );
	if ( ! res.ok ) {
		throw new Error( res.status );
	}
	const doc = parser.parseFromString( await res.text(), 'text/html' );
	return doc.querySelector( SELECTOR( id ) );
};

const announce = ( root, message ) => {
	let live = root.querySelector( '.fl-query-live' );
	if ( ! live ) {
		live = document.createElement( 'div' );
		live.className = 'fl-query-live screen-reader-text';
		live.setAttribute( 'aria-live', 'polite' );
		root.append( live );
	}
	live.textContent = '';
	setTimeout( () => ( live.textContent = message ), 50 );
};

const nextLink = ( root ) => root.querySelector( '.wp-block-query-pagination-next' );

function init( root ) {
	const id = root.dataset.flQuery;
	const cfg = JSON.parse( root.dataset.flQueryConfig || '{}' );

	/* Load more */
	if ( cfg.loadMore ) {
		const next = nextLink( root );
		const list = root.querySelector( '.wp-block-post-template' );
		if ( next && list ) {
			const wrap = document.createElement( 'div' );
			wrap.className = 'fl-load-more wp-block-buttons';
			const btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'fl-load-more__button wp-element-button';
			btn.textContent = cfg.label;
			wrap.append( btn );
			list.after( wrap );

			let busy = false;
			const load = async () => {
				const link = nextLink( root );
				if ( busy || ! link ) {
					return;
				}
				busy = true;
				btn.textContent = cfg.loading;
				btn.setAttribute( 'aria-busy', 'true' );
				try {
					const fresh = await fetchQuery( link.href, id );
					const items = [ ...( fresh?.querySelector( '.wp-block-post-template' )?.children || [] ) ];
					items.forEach( ( item ) => list.append( item ) );
					// Keep the (hidden) pagination current: it holds the next link.
					const pag = root.querySelector( '.wp-block-query-pagination' );
					const freshPag = fresh?.querySelector( '.wp-block-query-pagination' );
					if ( pag && freshPag ) {
						pag.replaceWith( freshPag );
					}
					if ( items[ 0 ] ) {
						( items[ 0 ].querySelector( '.wp-block-post-title a' ) || items[ 0 ].querySelector( 'a' ) )?.focus( { preventScroll: true } );
					}
					announce( root, cfg.loaded.replace( '%d', items.length ) );
				} catch ( e ) {
					// Fall back to the normal page link.
					window.location.href = link.href;
					return;
				}
				busy = false;
				btn.textContent = cfg.label;
				btn.removeAttribute( 'aria-busy' );
				if ( ! nextLink( root ) ) {
					wrap.remove();
					observer?.disconnect();
				}
			};
			btn.addEventListener( 'click', load );

			let observer;
			if ( cfg.loadMore === 'scroll' && 'IntersectionObserver' in window ) {
				observer = new IntersectionObserver( ( entries ) => entries[ 0 ].isIntersecting && load(), { rootMargin: '400px 0px' } );
				observer.observe( wrap );
			}
			root.classList.add( 'is-fl-ready' );
		}
	}

	/* Filter */
	root.querySelector( '.fl-query-filter' )?.addEventListener( 'click', async ( e ) => {
		const link = e.target.closest( 'a[data-fl-term]' );
		if ( ! link || e.metaKey || e.ctrlKey || e.shiftKey || e.button ) {
			return;
		}
		e.preventDefault();
		if ( link.getAttribute( 'aria-current' ) === 'true' ) {
			return;
		}
		const term = link.dataset.flTerm;
		root.setAttribute( 'aria-busy', 'true' );
		try {
			const fresh = await fetchQuery( link.href, id );
			if ( ! fresh ) {
				throw new Error( 'missing' );
			}
			history.replaceState( history.state, '', link.href );
			root.replaceWith( fresh );
			init( fresh );
			fresh.querySelector( `a[data-fl-term="${ term }"]` )?.focus();
			announce( fresh, cfg.results.replace( '%d', fresh.querySelectorAll( '.wp-block-post-template > *' ).length ) );
		} catch ( err ) {
			window.location.href = link.href;
		}
	} );
}

document.querySelectorAll( '[data-fl-query]' ).forEach( init );
