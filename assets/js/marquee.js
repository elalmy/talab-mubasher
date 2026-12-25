/**
 * Talab Mubasher — Accessible Announcement Marquee Enhancement (WCAG 2.2.2)
 * Marks the duplicated marquee track as aria-hidden for screen readers and
 * provides a keyboard & touch pause/resume control without altering block markup.
 */
( function () {
	'use strict';

	var marquees = document.querySelectorAll( '.wp-block-group.is-style-marquee' );
	if ( ! marquees.length ) {
		return;
	}

	var labels = window.talabMubasherMarquee || {
		pause: 'Pause the announcement bar',
		play: 'Play the announcement bar',
	};

	marquees.forEach( function ( bar ) {
		var tracks = bar.querySelectorAll( ':scope > .wp-block-group > .wp-block-group' );
		if ( tracks.length > 1 ) {
			tracks[1].setAttribute( 'aria-hidden', 'true' );
		}

		if ( bar.querySelector( '.tm-marquee-toggle' ) ) {
			return;
		}

		var btn = document.createElement( 'button' );
		btn.type = 'button';
		btn.className = 'tm-marquee-toggle';
		btn.setAttribute( 'aria-pressed', 'false' );
		btn.setAttribute( 'aria-label', labels.pause );
		btn.textContent = '❚❚';

		btn.addEventListener( 'click', function () {
			var paused = bar.classList.toggle( 'is-paused' );
			btn.setAttribute( 'aria-pressed', paused ? 'true' : 'false' );
			btn.setAttribute( 'aria-label', paused ? labels.play : labels.pause );
			btn.textContent = paused ? '▶' : '❚❚';
		} );

		bar.appendChild( btn );
	} );
} )();
