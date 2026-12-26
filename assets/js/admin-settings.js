/**
 * Theme Settings screens: color pickers, presets, live preview and contrast checks.
 */
( function ( $ ) {
	'use strict';

	var i18n = window.penSettings || {};

	function hexToRgb( hex ) {
		hex = String( hex || '' ).replace( '#', '' );
		if ( 3 === hex.length ) {
			hex = hex.replace( /(.)/g, '$1$1' );
		}
		if ( ! /^[0-9a-f]{6}$/i.test( hex ) ) {
			return null;
		}
		var n = parseInt( hex, 16 );
		return [ ( n >> 16 ) & 255, ( n >> 8 ) & 255, n & 255 ];
	}

	function luminance( rgb ) {
		var c = rgb.map( function ( v ) {
			v /= 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		} );
		return 0.2126 * c[ 0 ] + 0.7152 * c[ 1 ] + 0.0722 * c[ 2 ];
	}

	function contrast( a, b ) {
		var x = hexToRgb( a );
		var y = hexToRgb( b );
		if ( ! x || ! y ) {
			return null;
		}
		var l1 = luminance( x );
		var l2 = luminance( y );
		return ( Math.max( l1, l2 ) + 0.05 ) / ( Math.min( l1, l2 ) + 0.05 );
	}

	function initColors( $wrap ) {
		var $inputs = $wrap.find( '.pen-color-field' );
		var $preview = $wrap.find( '.pen-preview' );
		var $contrast = $wrap.find( '.pen-contrast' );
		var pairs = $contrast.data( 'pairs' ) || [];
		var locked = '1' === String( $wrap.data( 'disabled' ) );
		var pending = null;

		// Effective color for a key: typed value, else the inherited one.
		function resolved( key ) {
			if ( '#' === key.charAt( 0 ) ) {
				return key;
			}
			var $input = $inputs.filter( '[data-key="' + key + '"]' );
			return $.trim( $input.val() ) || $input.data( 'inherit' );
		}

		function update() {
			pending = null;
			$inputs.each( function () {
				var $input = $( this );
				$preview[ 0 ].style.setProperty( $input.data( 'var' ), resolved( $input.data( 'key' ) ) );
			} );

			$contrast.empty();
			pairs.forEach( function ( pair ) {
				var fg = resolved( pair[ 1 ] );
				var bg = resolved( pair[ 2 ] );
				var ratio = contrast( fg, bg );
				if ( null === ratio ) {
					return;
				}
				var low = ratio < 4.5;
				var $li = $( '<li/>' ).toggleClass( 'is-low', low );
				$( '<span class="pen-contrast__sample" aria-hidden="true">Aa</span>' ).css( { color: fg, background: bg } ).appendTo( $li );
				$( '<span class="pen-contrast__label"/>' ).text( pair[ 0 ] ).appendTo( $li );
				$( '<span class="pen-contrast__ratio"/>' ).text( ratio.toFixed( 1 ) + ':1' ).appendTo( $li );
				$( '<span class="pen-contrast__status"/>' ).text( low ? i18n.low : i18n.ok ).appendTo( $li );
				$contrast.append( $li );
			} );
		}

		function queue() {
			if ( ! pending ) {
				pending = window.setTimeout( update, 30 );
			}
		}

		if ( ! locked ) {
			$inputs.wpColorPicker( {
				change: queue,
				clear: queue,
			} );
			$inputs.on( 'input change', queue );

			$wrap.on( 'click', '.pen-preset', function () {
				var colors = $( this ).data( 'colors' ) || {};
				$inputs.each( function () {
					var key = $( this ).data( 'key' );
					if ( colors[ key ] ) {
						$( this ).wpColorPicker( 'color', colors[ key ] );
					}
				} );
				queue();
			} );

			$wrap.on( 'click', '.pen-clear-colors', function () {
				$inputs.each( function () {
					var $input = $( this );
					if ( $input.val() ) {
						$input.closest( '.wp-picker-container' ).find( '.wp-picker-clear' ).trigger( 'click' );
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

/**
 * Theme Settings → Menus: add, remove and reorder menu rows.
 * Row inputs are renumbered before the form is sent so the saved order matches the screen.
 */
( function () {
	'use strict';

	function renumber( table ) {
		var name = table.getAttribute( 'data-name' );
		table.querySelectorAll( 'tbody tr' ).forEach( function ( row, i ) {
			row.querySelectorAll( 'input' ).forEach( function ( input ) {
				input.name = input.name.replace( /\[items_[a-z]+\]\[[^\]]*\]/, name.replace( 'pen_menus', '' ) + '[' + i + ']' );
			} );
		} );
	}

	document.addEventListener( 'click', function ( e ) {
		var button = e.target.closest( '.pen-menu-add, .pen-menu-up, .pen-menu-down, .pen-menu-remove' );
		if ( ! button ) {
			return;
		}
		e.preventDefault();

		if ( button.classList.contains( 'pen-menu-add' ) ) {
			var table = button.closest( 'p' ).previousElementSibling.previousElementSibling;
			var template = button.closest( 'p' ).previousElementSibling;
			var tbody = table.querySelector( 'tbody' );
			tbody.insertAdjacentHTML( 'beforeend', template.innerHTML.replace( /__i__/g, String( tbody.rows.length ) ) );
			tbody.rows[ tbody.rows.length - 1 ].querySelector( 'input[type="text"]' ).focus();
			renumber( table );
			return;
		}

		var row = button.closest( 'tr' );
		var tableEl = row.closest( 'table' );
		if ( button.classList.contains( 'pen-menu-remove' ) ) {
			row.remove();
		} else if ( button.classList.contains( 'pen-menu-up' ) && row.previousElementSibling ) {
			row.parentNode.insertBefore( row, row.previousElementSibling );
			button.focus();
		} else if ( button.classList.contains( 'pen-menu-down' ) && row.nextElementSibling ) {
			row.parentNode.insertBefore( row.nextElementSibling, row );
			button.focus();
		}
		renumber( tableEl );
	} );

	document.addEventListener( 'submit', function ( e ) {
		e.target.querySelectorAll( '.pen-menu-table' ).forEach( renumber );
	} );
} )();
