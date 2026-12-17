/**
 * Shaili: colour mode toggle.
 *
 * Turns any Button block with the class "shaili-theme-toggle" into a
 * light/dark switch. The choice is stored in localStorage; without a stored
 * choice the site follows the visitor's system setting.
 *
 * @package Shaili
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var media = window.matchMedia( '(prefers-color-scheme: dark)' );
	var labels = window.shailiToggle || { name: 'Dark mode', dark: 'Switch to dark mode', light: 'Switch to light mode' };

	function isDark() {
		var chosen = root.getAttribute( 'data-theme' );
		return chosen ? chosen === 'dark' : media.matches;
	}

	function update( buttons ) {
		var dark = isDark();
		buttons.forEach( function ( button ) {
			// A toggle button keeps one name; aria-pressed says whether dark mode is on.
			button.setAttribute( 'aria-pressed', dark ? 'true' : 'false' );
			button.setAttribute( 'aria-label', labels.name );
			button.setAttribute( 'title', dark ? labels.light : labels.dark );
		} );
	}

	function init() {
		var buttons = Array.prototype.slice.call(
			document.querySelectorAll( '.shaili-theme-toggle .wp-block-button__link' )
		);

		if ( ! buttons.length ) {
			return;
		}

		buttons.forEach( function ( button ) {
			if ( 'BUTTON' !== button.tagName ) {
				button.setAttribute( 'role', 'button' );
				button.setAttribute( 'tabindex', '0' );
			}

			button.addEventListener( 'click', function ( event ) {
				var next = isDark() ? 'light' : 'dark';
				event.preventDefault();
				root.setAttribute( 'data-theme', next );
				try {
					window.localStorage.setItem( 'shaili-theme', next );
				} catch ( e ) {}
				update( buttons );
			} );

			button.addEventListener( 'keydown', function ( event ) {
				if ( 'BUTTON' !== button.tagName && ( ' ' === event.key || 'Enter' === event.key ) ) {
					event.preventDefault();
					button.click();
				}
			} );
		} );

		media.addEventListener( 'change', function () {
			update( buttons );
		} );

		update( buttons );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
