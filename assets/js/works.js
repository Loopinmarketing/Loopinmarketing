/**
 * Works page videos.
 * - A gold play button sits on each cover; a tap plays the video right on the page.
 * - Only one video plays at a time. Starting another one closes the first completely:
 *   browsers allow only a few open downloads, so paused videos would block the next ones.
 * - When a video ends, its cover and play button come back.
 * If this script does not run, the browser's own video controls still work.
 */
( function () {
	var videos = Array.prototype.slice.call( document.querySelectorAll( '.loopin-work__video' ) );

	var closeCurrent = null;

	videos.forEach( function ( video ) {
		var button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'loopin-work__play';
		button.setAttribute( 'aria-label', 'Play video: ' + video.getAttribute( 'aria-label' ) );
		button.innerHTML = '<span><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path d="M8 5.5v13l11-6.5z" fill="currentColor"/></svg></span>';
		video.controls = false;
		video.parentNode.appendChild( button );

		function showCover() {
			if ( closeCurrent === showCover ) {
				closeCurrent = null;
			}
			video.pause();
			video.controls = false;
			button.hidden = false;
			video.load();
		}

		button.addEventListener( 'click', function () {
			if ( closeCurrent ) {
				closeCurrent();
			}
			closeCurrent = showCover;
			button.hidden = true;
			video.controls = true;
			video.focus( { preventScroll: true } );
			if ( ! video.poster ) {
				// Without a cover the card shows the picture at 1 second: start from the beginning.
				video.currentTime = 0;
			}
			var started = video.play();
			if ( started && started.catch ) {
				started.catch( function ( error ) {
					// "AbortError" only means another video was started first.
					if ( 'AbortError' !== error.name ) {
						showCover();
					}
				} );
			}
		} );

		video.addEventListener( 'ended', showCover );
	} );
} )();
