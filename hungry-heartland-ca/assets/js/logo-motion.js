/**
 * Animated logo reveal (optional "Animated logo reveal" pattern).
 *
 * The pattern is a black section holding a muted Video block whose poster is
 * the final frame (the complete logo). This script:
 *  - plays the 5-second reveal ONCE, when it scrolls into view;
 *  - never starts it for visitors who ask their device for reduced motion:
 *    they see the still logo and can press "Play logo animation" if they want it;
 *  - adds a keyboard-accessible Replay / Play button;
 *  - names the video for screen readers ("Hungry Heartland California logo animation").
 *
 * Without JavaScript the still logo (the poster image) is shown.
 */
( function () {
	'use strict';

	var labels = window.hhcaLogoMotion || {
		label: 'Hungry Heartland California logo animation',
		replay: 'Replay logo animation',
		play: 'Play logo animation',
	};
	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function setup( section ) {
		var figure = section.querySelector( '.hh-logo-motion__video' );
		var video = figure && figure.querySelector( 'video' );
		if ( ! video || ! video.getAttribute( 'src' ) ) {
			return;
		}

		var poster = video.getAttribute( 'poster' );
		var played = false;

		video.muted = true;
		video.loop = false;
		video.removeAttribute( 'controls' );
		video.setAttribute( 'playsinline', '' );
		video.setAttribute( 'role', 'img' );
		video.setAttribute( 'aria-label', labels.label );

		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'hh-logo-motion__button';
		button.textContent = reduceMotion ? labels.play : labels.replay;
		button.hidden = ! reduceMotion; // Replay appears after the first run.
		figure.appendChild( button );

		function start() {
			played = true;
			button.hidden = true;
			// The poster is the finished logo; remove it so the reveal starts from black.
			video.removeAttribute( 'poster' );
			video.currentTime = 0;
			var attempt = video.play();
			if ( attempt && attempt.catch ) {
				attempt.catch( function () {
					// Playback blocked: fall back to the still logo.
					if ( poster ) {
						video.setAttribute( 'poster', poster );
					}
					button.hidden = false;
				} );
			}
		}

		video.addEventListener( 'ended', function () {
			button.textContent = labels.replay;
			button.hidden = false;
		} );

		button.addEventListener( 'click', start );

		if ( reduceMotion ) {
			return; // Stay on the still logo until the visitor asks for motion.
		}

		video.preload = 'auto';
		if ( 'IntersectionObserver' in window ) {
			var observer = new IntersectionObserver(
				function ( entries ) {
					entries.forEach( function ( entry ) {
						if ( entry.isIntersecting && ! played ) {
							observer.disconnect();
							start();
						}
					} );
				},
				{ threshold: 0.5 }
			);
			observer.observe( figure );
		} else {
			start();
		}
	}

	function boot() {
		Array.prototype.forEach.call( document.querySelectorAll( '.hh-logo-motion' ), setup );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
