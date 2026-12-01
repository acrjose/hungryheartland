/**
 * Academic-year tabs for the Our Team page.
 *
 * HOW IT WORKS (no coding needed to manage it):
 *  - In the page editor, a Group block with the CSS class "hh-team-years"
 *    holds one Group per academic year (class "hh-team-year").
 *  - Each year's first heading (e.g. "2026–2027") becomes the tab label.
 *    A paragraph with the class "hh-team-year__status" (e.g. "Current Team")
 *    becomes the small label under it.
 *  - The year whose Group uses the block style "Current academic year
 *    (opens first)" opens by default. If none is marked, the first year opens.
 *  - A link ending in #team-2025-2026 (the year Group's HTML anchor) opens
 *    that year directly.
 *
 * Without JavaScript, every year is simply shown one after another.
 * Keyboard: Left/Right arrows move between years, Home/End jump to the
 * first/last year (WAI-ARIA Authoring Practices "Tabs" pattern).
 */
( function () {
	'use strict';

	function slugify( text ) {
		return text
			.toLowerCase()
			.normalize( 'NFKD' )
			.replace( /[^a-z0-9]+/g, '-' )
			.replace( /^-+|-+$/g, '' );
	}

	function initTeamYears( container, containerIndex ) {
		var panels = Array.prototype.filter.call( container.children, function ( el ) {
			return el.classList.contains( 'hh-team-year' );
		} );

		if ( panels.length < 2 ) {
			return; // One year only: nothing to switch between.
		}

		var tablist = document.createElement( 'div' );
		tablist.className = 'hh-year-tabs';
		tablist.setAttribute( 'role', 'tablist' );
		tablist.setAttribute( 'aria-label', container.getAttribute( 'aria-label' ) || 'Team by academic year' );

		var tabs = panels.map( function ( panel, index ) {
			var heading = panel.querySelector( 'h2, h3' );
			var status = panel.querySelector( '.hh-team-year__status' );
			var label = heading ? heading.textContent.trim() : 'Year ' + ( index + 1 );

			if ( ! panel.id ) {
				panel.id = 'team-' + ( slugify( label ) || containerIndex + '-' + index );
			}

			var tab = document.createElement( 'button' );
			tab.type = 'button';
			tab.className = 'hh-year-tab';
			tab.id = panel.id + '-tab';
			tab.setAttribute( 'role', 'tab' );
			tab.setAttribute( 'aria-controls', panel.id );

			var year = document.createElement( 'span' );
			year.className = 'hh-year-tab__year';
			year.textContent = label;
			tab.appendChild( year );

			if ( status && status.textContent.trim() ) {
				var sub = document.createElement( 'span' );
				sub.className = 'hh-year-tab__status';
				sub.textContent = status.textContent.trim();
				tab.appendChild( sub );
			}

			panel.setAttribute( 'role', 'tabpanel' );
			panel.setAttribute( 'aria-labelledby', tab.id );
			panel.setAttribute( 'tabindex', '0' );

			tablist.appendChild( tab );
			return tab;
		} );

		container.insertBefore( tablist, panels[ 0 ] );

		function select( index, moveFocus, updateUrl ) {
			tabs.forEach( function ( tab, i ) {
				var active = i === index;
				tab.setAttribute( 'aria-selected', active ? 'true' : 'false' );
				tab.tabIndex = active ? 0 : -1;
				panels[ i ].hidden = ! active;
			} );
			if ( moveFocus ) {
				tabs[ index ].focus();
			}
			if ( updateUrl && window.history && window.history.replaceState ) {
				window.history.replaceState( null, '', '#' + panels[ index ].id );
			}
		}

		tabs.forEach( function ( tab, index ) {
			tab.addEventListener( 'click', function () {
				select( index, false, true );
			} );

			tab.addEventListener( 'keydown', function ( event ) {
				var next;
				switch ( event.key ) {
					case 'ArrowRight':
						next = ( index + 1 ) % tabs.length;
						break;
					case 'ArrowLeft':
						next = ( index - 1 + tabs.length ) % tabs.length;
						break;
					case 'Home':
						next = 0;
						break;
					case 'End':
						next = tabs.length - 1;
						break;
					default:
						return;
				}
				event.preventDefault();
				select( next, true, true );
			} );
		} );

		function indexFromHash() {
			var hash = window.location.hash ? decodeURIComponent( window.location.hash.slice( 1 ) ) : '';
			if ( ! hash ) {
				return -1;
			}
			for ( var i = 0; i < panels.length; i++ ) {
				if ( panels[ i ].id === hash || panels[ i ].querySelector( '[id="' + hash.replace( /"/g, '' ) + '"]' ) ) {
					return i;
				}
			}
			return -1;
		}

		var start = indexFromHash();
		if ( start < 0 ) {
			start = 0;
			for ( var i = 0; i < panels.length; i++ ) {
				if ( panels[ i ].classList.contains( 'is-style-hh-current-year' ) ) {
					start = i;
					break;
				}
			}
		}

		select( start, false, false );
		container.classList.add( 'hh-tabs-ready' );

		window.addEventListener( 'hashchange', function () {
			var fromHash = indexFromHash();
			if ( fromHash >= 0 ) {
				select( fromHash, false, false );
			}
		} );
	}

	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '.hh-team-years' ), initTeamYears );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
