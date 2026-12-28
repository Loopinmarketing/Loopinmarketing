/**
 * WordPress -> Videos: the "Choose or upload video" button.
 * Opens the media window, shows a preview, and warns about the wrong file
 * type or a very big file.
 */
( function () {
	var button = document.getElementById( 'loopin-video-choose' );
	if ( ! button || ! window.wp || ! window.wp.media ) {
		return;
	}
	var input = document.getElementById( 'loopin-video-file' );
	var preview = document.getElementById( 'loopin-video-preview' );
	var message = document.getElementById( 'loopin-video-message' );
	var frame = null;

	button.addEventListener( 'click', function () {
		if ( ! frame ) {
			frame = window.wp.media( {
				title: 'Choose or upload video',
				button: { text: 'Use this video' },
				library: { type: 'video' },
				multiple: false
			} );
			frame.on( 'select', function () {
				var file = frame.state().get( 'selection' ).first().toJSON();
				if ( 'video/mp4' !== file.mime ) {
					message.textContent = 'This file is not an MP4. Please export the video as MP4 (H.264) and choose it again.';
					return;
				}
				message.textContent = file.filesizeInBytes > 30 * 1024 * 1024 ? 'This video is big (' + file.filesizeHumanReadable + ') and may start slowly. A smaller export is better.' : '';
				input.value = file.id;
				preview.src = file.url;
				preview.style.display = '';
			} );
		}
		frame.open();
	} );

	preview.addEventListener( 'error', function () {
		if ( preview.getAttribute( 'src' ) ) {
			message.textContent = 'This video does not play in this browser. Please export it as MP4 (H.264) and choose it again.';
		}
	} );
} )();
