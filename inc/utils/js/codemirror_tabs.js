/**
 * Tabs of the "Analytics and Custom Code" page. Each code tab opens its textarea with the
 * WordPress code editor (wp.codeEditor); only the editor of the visible tab is kept.
 *
 * @package WordPress
 * @subpackage Machete
 */

( function ( wp ) {
	'use strict';

	var tabs_nav    = document.getElementById( 'machete-tabs' );
	var tab_links   = tabs_nav.querySelectorAll( 'a' );
	var tabs        = {};
	var editor      = null;
	var current_tab = '#machete-tabs-tracking';

	tab_links.forEach( function ( link ) {
		tabs[ link.getAttribute( 'href' ) ] = true;
	} );

	if ( window.location.hash && tabs[ window.location.hash ] ) {
		current_tab = window.location.hash;
	}

	function update_tabs() {
		window.location.hash = current_tab;

		tab_links.forEach( function ( link ) {
			link.classList.toggle( 'nav-tab-active', link.getAttribute( 'href' ) === current_tab );
		} );

		document.querySelectorAll( '.machete-tabs-content' ).forEach( function ( content ) {
			content.style.display = ( '#' + content.id === current_tab ) ? '' : 'none';
		} );

		// Only one editor at a time: turn the previous one back into its textarea.
		if ( editor && editor.codemirror ) {
			editor.codemirror.toTextArea();
			editor = null;
		}

		// #machete-tabs-header > header_content. The tracking tab has no editor.
		var textarea_id = current_tab.replace( '#machete-tabs-', '' ) + '_content';
		if ( 'tracking_content' !== textarea_id ) {
			editor = wp.codeEditor.initialize( textarea_id );
		}
	}

	document.querySelectorAll( '.machete-tabs-content h2' ).forEach( function ( title ) {
		title.style.display = 'none';
	} );

	tabs_nav.style.display = '';
	tab_links.forEach( function ( link ) {
		link.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			if ( link.getAttribute( 'href' ) === current_tab ) {
				return; // Already the active tab.
			}
			current_tab = link.getAttribute( 'href' );
			update_tabs();
		} );
	} );

	update_tabs();
}( window.wp ) );
