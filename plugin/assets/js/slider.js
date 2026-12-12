/**
 * Featherlite slider engine.
 *
 * Markup: an element with .fl-slider (settings in data-fl-slider as JSON)
 * containing a .fl-slider__track whose children are the slides. Slides per
 * view and gap come from CSS custom properties, so the layout works before
 * this script runs. This adds arrows, dots, autoplay with a pause button,
 * keyboard support and ARIA labels.
 */
const ICONS = {
	prev: '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	next: '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
	pause: '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M7 5h3v14H7zM14 5h3v14h-3z" fill="currentColor"/></svg>',
	play: '<svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true" focusable="false"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>',
};

const button = ( className, label, html ) => {
	const b = document.createElement( 'button' );
	b.type = 'button';
	b.className = className;
	b.setAttribute( 'aria-label', label );
	b.innerHTML = html;
	return b;
};

class Slider {
	constructor( root ) {
		this.root = root;
		this.track = root.querySelector( '.fl-slider__track' );
		this.slides = [ ...this.track.children ];
		if ( this.slides.length < 2 ) {
			return;
		}
		const cfg = JSON.parse( root.dataset.flSlider || '{}' );
		this.l10n = Object.assign(
			{ prev: 'Previous slide', next: 'Next slide', goTo: 'Go to slide %d', slide: '%1$d of %2$d', pause: 'Pause slideshow', play: 'Play slideshow', carousel: 'Carousel' },
			cfg.l10n || {}
		);
		this.cfg = cfg;
		this.fade = root.classList.contains( 'is-fade' );
		this.rtl = getComputedStyle( this.track ).direction === 'rtl';
		this.index = 0;

		this.setupAria();
		this.buildControls();
		this.bind();
		this.measure();
		this.update();
		if ( this.fade ) {
			this.slides[ 0 ].classList.add( 'is-active' );
		}
		root.classList.add( 'is-ready' );
		this.startAutoplay();
	}

	setupAria() {
		const r = this.root;
		r.setAttribute( 'role', 'region' );
		r.setAttribute( 'aria-roledescription', 'carousel' );
		if ( ! r.hasAttribute( 'aria-label' ) ) {
			r.setAttribute( 'aria-label', this.cfg.label || this.l10n.carousel );
		}
		this.slides.forEach( ( s, i ) => {
			s.setAttribute( 'role', 'group' );
			s.setAttribute( 'aria-roledescription', 'slide' );
			s.setAttribute( 'aria-label', this.l10n.slide.replace( '%1$d', i + 1 ).replace( '%2$d', this.slides.length ) );
		} );
	}

	buildControls() {
		const { cfg } = this;
		if ( cfg.arrows !== false ) {
			this.prevBtn = button( 'fl-slider__arrow fl-slider__arrow--prev', this.l10n.prev, ICONS.prev );
			this.nextBtn = button( 'fl-slider__arrow fl-slider__arrow--next', this.l10n.next, ICONS.next );
			this.root.append( this.prevBtn, this.nextBtn );
		}
		if ( cfg.dots !== false || cfg.autoplay ) {
			this.footer = document.createElement( 'div' );
			this.footer.className = 'fl-slider__footer';
			if ( cfg.autoplay ) {
				this.pauseBtn = button( 'fl-slider__pause', this.l10n.pause, ICONS.pause );
				this.footer.append( this.pauseBtn );
			}
			if ( cfg.dots !== false ) {
				this.dots = document.createElement( 'div' );
				this.dots.className = 'fl-slider__dots';
				this.footer.append( this.dots );
			}
			this.root.append( this.footer );
		}
	}

	bind() {
		this.prevBtn?.addEventListener( 'click', () => this.go( this.index - 1, true ) );
		this.nextBtn?.addEventListener( 'click', () => this.go( this.index + 1, true ) );
		this.pauseBtn?.addEventListener( 'click', () => ( this.playing ? this.stopAutoplay( true ) : this.startAutoplay( true ) ) );

		let ticking = false;
		this.track.addEventListener( 'scroll', () => {
			if ( this.fade || ticking ) {
				return;
			}
			ticking = true;
			requestAnimationFrame( () => {
				ticking = false;
				this.syncFromScroll();
			} );
		}, { passive: true } );

		this.root.addEventListener( 'keydown', ( e ) => {
			if ( e.target.closest( 'input, textarea, select, [contenteditable]' ) ) {
				return;
			}
			const back = this.rtl ? 'ArrowRight' : 'ArrowLeft';
			const fwd = this.rtl ? 'ArrowLeft' : 'ArrowRight';
			if ( e.key === back || e.key === fwd ) {
				e.preventDefault();
				this.go( this.index + ( e.key === fwd ? 1 : -1 ), true );
			}
		} );

		// Pause while the visitor is interacting or the tab is hidden.
		const hold = () => this.playing && clearInterval( this.timer );
		const release = () => this.playing && this.schedule();
		this.root.addEventListener( 'pointerenter', hold );
		this.root.addEventListener( 'pointerleave', release );
		this.root.addEventListener( 'focusin', hold );
		this.root.addEventListener( 'focusout', ( e ) => ! this.root.contains( e.relatedTarget ) && release() );
		document.addEventListener( 'visibilitychange', () => ( document.hidden ? hold() : release() ) );

		new ResizeObserver( () => {
			this.measure();
			this.update();
		} ).observe( this.track );
	}

	/** Slides per view (from CSS) and the number of positions. */
	measure() {
		const pv = this.fade ? 1 : Math.max( 1, Math.round( parseFloat( getComputedStyle( this.root ).getPropertyValue( '--fl-pv' ) ) || 1 ) );
		this.perView = Math.min( pv, this.slides.length );
		this.last = this.slides.length - this.perView;
		if ( this.dots && this.dots.childElementCount !== this.last + 1 ) {
			this.dots.replaceChildren(
				...Array.from( { length: this.last + 1 }, ( _, i ) => {
					const d = button( 'fl-slider__dot', this.l10n.goTo.replace( '%d', i + 1 ), '' );
					d.addEventListener( 'click', () => this.go( i, true ) );
					return d;
				} )
			);
		}
		if ( this.footer ) {
			this.footer.hidden = this.last < 1;
		}
	}

	offsetOf( i ) {
		const s = this.slides[ i ];
		return this.rtl ? s.offsetLeft + s.offsetWidth - this.track.clientWidth : s.offsetLeft;
	}

	syncFromScroll() {
		const pos = this.track.scrollLeft;
		let best = 0;
		let dist = Infinity;
		for ( let i = 0; i <= this.last; i++ ) {
			const d = Math.abs( this.offsetOf( i ) - pos );
			if ( d < dist ) {
				dist = d;
				best = i;
			}
		}
		// At the far end, count as the last position.
		if ( Math.abs( Math.abs( pos ) - ( this.track.scrollWidth - this.track.clientWidth ) ) < 4 ) {
			best = this.last;
		}
		if ( best !== this.index ) {
			this.index = best;
			this.update();
		}
	}

	go( i, user = false ) {
		const loop = this.cfg.loop || ( this.playing && ! user );
		if ( i > this.last ) {
			i = loop ? 0 : this.last;
		} else if ( i < 0 ) {
			i = loop ? this.last : 0;
		}
		if ( user && this.playing ) {
			this.schedule();
		}
		if ( this.fade ) {
			this.slides[ this.index ].classList.remove( 'is-active' );
			this.slides[ i ].classList.add( 'is-active' );
			this.index = i;
			this.update();
			return;
		}
		this.track.scrollTo( { left: this.offsetOf( i ) } );
		this.index = i;
		this.update();
	}

	update() {
		const loop = this.cfg.loop;
		if ( this.prevBtn ) {
			this.prevBtn.disabled = ! loop && this.index <= 0;
			this.nextBtn.disabled = ! loop && this.index >= this.last;
			this.prevBtn.hidden = this.nextBtn.hidden = this.last < 1;
		}
		this.dots?.querySelectorAll( 'button' ).forEach( ( d, i ) => d.setAttribute( 'aria-current', i === this.index ? 'true' : 'false' ) );
		// Hide off-screen slides from keyboard and screen reader users in fade mode.
		if ( this.fade ) {
			this.slides.forEach( ( s, i ) => ( s.inert = i !== this.index ) );
		}
	}

	schedule() {
		clearInterval( this.timer );
		this.timer = setInterval( () => this.go( this.index + 1 ), this.cfg.interval || 5000 );
	}

	startAutoplay( user = false ) {
		if ( ! this.cfg.autoplay || ( ! user && matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) ) {
			if ( this.pauseBtn && ! user ) {
				this.setPauseButton( false );
			}
			return;
		}
		this.playing = true;
		this.setPauseButton( true );
		this.schedule();
	}

	stopAutoplay() {
		this.playing = false;
		clearInterval( this.timer );
		this.setPauseButton( false );
	}

	setPauseButton( playing ) {
		if ( this.pauseBtn ) {
			this.pauseBtn.innerHTML = playing ? ICONS.pause : ICONS.play;
			this.pauseBtn.setAttribute( 'aria-label', playing ? this.l10n.pause : this.l10n.play );
		}
	}
}

document.querySelectorAll( '.fl-slider' ).forEach( ( el ) => new Slider( el ) );
