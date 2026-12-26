/**
 * Theme Settings screens.
 *
 * Colors tab: color pickers, presets, live preview and contrast checks.
 * Menus tab: add, remove and reorder menu rows.
 */

/* Colors ------------------------------------------------------------------- */

( function ( $ ) {
	'use strict';

	const i18n = window.penSettings || {};
	const LOW_CONTRAST = 4.5; // WCAG AA for normal text.

	function hexToRgb( hex ) {
		hex = String( hex || '' ).replace( '#', '' );
		if ( 3 === hex.length ) {
			hex = hex.replace( /(.)/g, '$1$1' );
		}
		if ( ! /^[0-9a-f]{6}$/i.test( hex ) ) {
			return null;
		}
		return [ 0, 2, 4 ].map( function ( i ) {
			return parseInt( hex.slice( i, i + 2 ), 16 );
		} );
	}

	function luminance( rgb ) {
		const c = rgb.map( function ( v ) {
			v /= 255;
			return v <= 0.03928
				? v / 12.92
				: Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * c[ 0 ] + 0.7152 * c[ 1 ] + 0.0722 * c[ 2 ];
	}

	function contrast( a, b ) {
		const x = hexToRgb( a );
		const y = hexToRgb( b );
		if ( ! x || ! y ) {
			return null;
		}
		const l1 = luminance( x );
		const l2 = luminance( y );
		return ( Math.max( l1, l2 ) + 0.05 ) / ( Math.min( l1, l2 ) + 0.05 );
	}

	function initColors( $wrap ) {
		const $inputs = $wrap.find( '.pen-color-field' );
		const preview = $wrap.find( '.pen-preview' ).get( 0 );
		const $contrast = $wrap.find( '.pen-contrast' );
		const pairs = $contrast.data( 'pairs' ) || [];
		const locked = '1' === String( $wrap.data( 'disabled' ) );
		let pending = null;

		// Effective color for a key: the typed value, else the inherited one.
		function resolved( key ) {
			if ( '#' === key.charAt( 0 ) ) {
				return key;
			}
			const $input = $inputs.filter( '[data-key="' + key + '"]' );
			return (
				String( $input.val() || '' ).trim() || $input.data( 'inherit' )
			);
		}

		function contrastRow( pair ) {
			const fg = resolved( pair[ 1 ] );
			const bg = resolved( pair[ 2 ] );
			const ratio = contrast( fg, bg );
			if ( null === ratio ) {
				return null;
			}
			const low = ratio < LOW_CONTRAST;
			return $( '<li/>' )
				.toggleClass( 'is-low', low )
				.append(
					$(
						'<span class="pen-contrast__sample" aria-hidden="true">Aa</span>'
					).css( {
						color: fg,
						background: bg,
					} ),
					$( '<span class="pen-contrast__label"/>' ).text(
						pair[ 0 ]
					),
					$( '<span class="pen-contrast__ratio"/>' ).text(
						ratio.toFixed( 1 ) + ':1'
					),
					$( '<span class="pen-contrast__status"/>' ).text(
						( low ? i18n.low : i18n.ok ) || ''
					)
				);
		}

		function update() {
			pending = null;
			if ( preview ) {
				$inputs.each( function () {
					const $input = $( this );
					preview.style.setProperty(
						$input.data( 'var' ),
						resolved( $input.data( 'key' ) )
					);
				} );
			}
			$contrast
				.empty()
				.append( pairs.map( contrastRow ).filter( Boolean ) );
		}

		// Color pickers fire many change events while dragging; redraw once per burst.
		function queue() {
			if ( ! pending ) {
				pending = window.setTimeout( update, 30 );
			}
		}

		if ( ! locked ) {
			$inputs.wpColorPicker( { change: queue, clear: queue } );
			$inputs.on( 'input change', queue );

			$wrap.on( 'click', '.pen-preset', function () {
				const colors = $( this ).data( 'colors' ) || {};
				$inputs.each( function () {
					const key = $( this ).data( 'key' );
					if ( colors[ key ] ) {
						$( this ).wpColorPicker( 'color', colors[ key ] );
					}
				} );
				queue();
			} );

			$wrap.on( 'click', '.pen-clear-colors', function () {
				$inputs.each( function () {
					const $input = $( this );
					if ( $input.val() ) {
						$input
							.closest( '.wp-picker-container' )
							.find( '.wp-picker-clear' )
							.trigger( 'click' );
					}
				} );
				queue();
			} );
		}

		update();
	}

	$( function () {
		$( '.pen-colors' ).each( function () {
			initColors( $( this ) );
		} );
	} );
} )( jQuery );

/* Menus -------------------------------------------------------------------- */

( function () {
	'use strict';

	// Inputs are named pen_menus[items_<location>][<row>][<field>]. Rows are
	// renumbered after every change so the saved order matches the screen.
	function renumber( editor ) {
		editor
			.querySelectorAll( '.pen-menu-table tbody tr' )
			.forEach( function ( row, i ) {
				row.querySelectorAll( 'input' ).forEach( function ( input ) {
					input.name = input.name.replace(
						/^([^[]+\[[^\]]+\])\[[^\]]*\]/,
						'$1[' + i + ']'
					);
				} );
			} );
		const max =
			parseInt( editor.getAttribute( 'data-max' ), 10 ) || Infinity;
		editor.querySelector( '.pen-menu-add' ).disabled =
			rows( editor ).length >= max;
	}

	function rows( editor ) {
		return editor.querySelector( '.pen-menu-table tbody' ).rows;
	}

	function addRow( editor ) {
		const tbody = editor.querySelector( '.pen-menu-table tbody' );
		const template = editor.querySelector( '.pen-menu-template' );
		tbody.insertAdjacentHTML(
			'beforeend',
			template.innerHTML.replace( /__i__/g, String( tbody.rows.length ) )
		);
		tbody.rows[ tbody.rows.length - 1 ]
			.querySelector( 'input[type="text"]' )
			.focus();
	}

	// After a row is removed, keep keyboard focus nearby: the next row, the
	// previous row, or the Add button.
	function removeRow( editor, row ) {
		const neighbor = row.nextElementSibling || row.previousElementSibling;
		row.remove();
		const target = neighbor
			? neighbor.querySelector( '.pen-menu-remove' )
			: editor.querySelector( '.pen-menu-add' );
		target.focus();
	}

	function moveRow( row, button, up ) {
		const other = up ? row.previousElementSibling : row.nextElementSibling;
		if ( ! other ) {
			return;
		}
		if ( up ) {
			row.parentNode.insertBefore( row, other );
		} else {
			row.parentNode.insertBefore( other, row );
		}
		button.focus();
	}

	document.addEventListener( 'click', function ( e ) {
		const button = e.target.closest(
			'.pen-menu-add, .pen-menu-up, .pen-menu-down, .pen-menu-remove'
		);
		const editor = button && button.closest( '.pen-menu-editor' );
		if ( ! editor ) {
			return;
		}
		e.preventDefault();

		const row = button.closest( 'tr' );
		if ( button.classList.contains( 'pen-menu-add' ) ) {
			addRow( editor );
		} else if ( button.classList.contains( 'pen-menu-remove' ) ) {
			removeRow( editor, row );
		} else {
			moveRow( row, button, button.classList.contains( 'pen-menu-up' ) );
		}
		renumber( editor );
	} );

	document.querySelectorAll( '.pen-menu-editor' ).forEach( renumber );
} )();
