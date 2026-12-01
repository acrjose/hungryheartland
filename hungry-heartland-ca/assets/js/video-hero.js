/**
 * Video hero controls.
 *
 * The "Video hero" pattern is a Cover block (whose image is the static
 * fallback) containing a muted Video block with the class "hh-hero-video".
 * This script:
 *  - keeps the video muted and decorative (hidden from screen readers);
 *  - adds a visible, keyboard-accessible Pause/Play button;
 *  - does not play the video for visitors who ask their device for
 *    reduced motion (the still image shows instead) unless they press Play;
 *  - pauses the video while it is scrolled out of view to save battery.
 */
( function () {
	'use strict';

	var labels = window.hhcaVideoHero || { pause: 'Pause background video', play: 'Play background video' };
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var icons = {
		pause: '<svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><rect x="3" y="2" width="3.5" height="12"/><rect x="9.5" y="2" width="3.5" height="12"/></svg>',
		play: '<svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M4 2l10 6-10 6z"/></svg>',
	};

	function setup( hero ) {
		var video = hero.querySelector( '.hh-hero-video video' );
		if ( ! video ) {
			return;
		}

		// Editors only need to choose the file: playback settings are
		// enforced here so the background video always behaves correctly.
		video.muted = true;
		video.loop = true;
		video.setAttribute( 'muted', '' );
		video.setAttribute( 'playsinline', '' );
		video.setAttribute( 'aria-hidden', 'true' );
		video.setAttribute( 'tabindex', '-1' );
		video.removeAttribute( 'controls' );

		// Use the Cover's still image as the video poster, if none was set.
		var still = hero.querySelector( '.wp-block-cover__image-background' );
		if ( still && ! video.getAttribute( 'poster' ) && still.getAttribute( 'src' ) ) {
			video.setAttribute( 'poster', still.getAttribute( 'src' ) );
		}

		var userPaused = false;
		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'hh-video-toggle';

		function render() {
			var playing = ! video.paused;
			button.innerHTML = ( playing ? icons.pause : icons.play ) + '<span></span>';
			button.querySelector( 'span' ).textContent = playing ? labels.pause : labels.play;
		}

		button.addEventListener( 'click', function () {
			if ( video.paused ) {
				userPaused = false;
				hero.classList.add( 'hh-video-user-play' );
				hero.classList.remove( 'hh-video-is-hidden' );
				var attempt = video.play();
				if ( attempt && attempt.catch ) {
					attempt.catch( function () {} );
				}
			} else {
				userPaused = true;
				video.pause();
			}
		} );

		video.addEventListener( 'play', render );
		video.addEventListener( 'pause', render );

		if ( reduceMotion ) {
			video.removeAttribute( 'autoplay' );
			video.pause();
			hero.classList.add( 'hh-video-is-hidden' );
		} else {
			var start = video.play();
			if ( start && start.catch ) {
				start.catch( function () {} );
			}
		}

		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				entries.forEach( function ( entry ) {
					if ( ! entry.isIntersecting ) {
						if ( ! video.paused ) {
							video.pause();
						}
					} else if ( ! userPaused && ( ! reduceMotion || hero.classList.contains( 'hh-video-user-play' ) ) ) {
						var attempt = video.play();
						if ( attempt && attempt.catch ) {
							attempt.catch( function () {} );
						}
					}
				} );
			} ).observe( hero );
		}

		hero.appendChild( button );
		render();
	}

	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '.hh-video-hero' ), setup );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
