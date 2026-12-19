/**
 * Behavior shared by the Machete admin pages.
 *
 * @package WordPress
 * @subpackage Machete
 */

( function () {
	'use strict';

	// The "check all" box of the options tables needs no code here: WordPress handles it in every .wp-list-table.

	// Help boxes: collapsed on load, opened and closed from their title or their arrow.
	document.querySelectorAll( '.machete-helpbox' ).forEach( function ( box ) {
		var inside    = box.querySelector( 'div.inside' );
		var indicator = box.querySelector( '.toggle-indicator span' );

		function setOpen( open ) {
			box.setAttribute( 'data-collapsed', open ? 'false' : 'true' );
			if ( inside ) {
				inside.style.display = open ? '' : 'none';
			}
			if ( indicator ) {
				indicator.className = open ? 'dashicons dashicons-arrow-up' : 'dashicons dashicons-arrow-down';
			}
		}

		box.querySelectorAll( 'button.handlediv, .hndle' ).forEach( function ( toggle ) {
			toggle.addEventListener( 'click', function () {
				setOpen( 'true' === box.getAttribute( 'data-collapsed' ) );
			} );
		} );

		setOpen( false );
	} );
}() );
