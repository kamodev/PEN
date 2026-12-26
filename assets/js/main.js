/**
 * Preparedness Education Network theme scripts.
 * Mobile menu, search panel, announcement bar close button, back-to-top.
 */
( function () {
	'use strict';

	const body = document.body;

	/* Mobile menu ---------------------------------------------------------- */

	const nav = document.getElementById( 'pen-nav' );
	const menuToggle = document.querySelector( '.pen-menu-toggle' );

	function isNavOpen() {
		return !! nav && nav.classList.contains( 'is-open' );
	}

	function setNav( open ) {
		if ( ! nav || ! menuToggle ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		body.classList.toggle( 'pen-nav-open', open ); // Stops the page scrolling behind the menu.
		menuToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	}

	if ( nav && menuToggle ) {
		menuToggle.addEventListener( 'click', function () {
			setNav( ! isNavOpen() );
		} );

		// Following a link closes the menu (also for same-page links such as #newsletter).
		nav.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				setNav( false );
			}
		} );

		// Widening the window to the desktop layout hides the toggle: close the
		// menu so the page doesn't stay locked. Works with any CSS breakpoint.
		window.addEventListener(
			'resize',
			function () {
				if ( isNavOpen() && null === menuToggle.offsetParent ) {
					setNav( false );
				}
			},
			{ passive: true }
		);
	}

	/* Search panel --------------------------------------------------------- */

	const searchToggle = document.querySelector( '.pen-search-toggle' );
	const searchPanel = document.getElementById( 'pen-search-panel' );

	function isSearchOpen() {
		return !! searchPanel && ! searchPanel.hidden;
	}

	function setSearch( open ) {
		if ( ! searchToggle || ! searchPanel ) {
			return;
		}
		searchPanel.hidden = ! open;
		searchToggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		if ( open ) {
			const input = searchPanel.querySelector( 'input[type="search"]' );
			if ( input ) {
				input.focus();
			}
		}
	}

	if ( searchToggle && searchPanel ) {
		searchToggle.addEventListener( 'click', function () {
			setSearch( ! isSearchOpen() );
		} );
	}

	/* Escape closes whichever is open and returns focus to its button. -------- */

	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		if ( isNavOpen() ) {
			setNav( false );
			menuToggle.focus();
		}
		if ( isSearchOpen() && searchToggle ) {
			setSearch( false );
			searchToggle.focus();
		}
	} );

	/* Announcement bar ----------------------------------------------------- */
	// A dismissed bar is hidden by a small inline script in the header, before
	// it is painted. This only remembers the dismissal (per message).

	const bar = document.getElementById( 'pen-announcement' );
	const close = bar && bar.querySelector( '.pen-announcement__close' );
	if ( close ) {
		close.addEventListener( 'click', function () {
			bar.classList.add( 'is-hidden' );
			try {
				window.localStorage.setItem(
					'pen-announce-' + bar.getAttribute( 'data-key' ),
					'1'
				);
			} catch {
				// Storage blocked (private mode): the bar just returns on the next page.
			}
		} );
	}

	/* Back to top ---------------------------------------------------------- */

	const toTop = document.querySelector( '.pen-to-top' );
	if ( toTop ) {
		const onScroll = function () {
			toTop.classList.toggle( 'is-visible', window.scrollY > 600 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();

		toTop.addEventListener( 'click', function () {
			// Smooth unless the visitor prefers reduced motion (see base.css).
			window.scrollTo( { top: 0 } );
			// The button hides at the top; move keyboard focus to the header so it isn't lost.
			const header = document.querySelector( '.pen-header' );
			if ( header ) {
				header.setAttribute( 'tabindex', '-1' );
				header.focus( { preventScroll: true } );
			}
		} );
	}
} )();
