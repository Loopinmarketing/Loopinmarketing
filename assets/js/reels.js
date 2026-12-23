/**
 * Fresh From Loopin: a tap on a reel card plays the reel in a popup.
 * Instagram is only loaded after the tap, so the page stays fast.
 * Without JavaScript the card simply opens the reel on Instagram.
 */
( function () {
	var cards = document.querySelectorAll( '.loopin-reel[data-reel]' );
	if ( ! cards.length || ! window.HTMLDialogElement ) {
		return;
	}

	var dialog = document.createElement( 'dialog' );
	dialog.className = 'loopin-reel-modal';
	dialog.setAttribute( 'aria-label', 'Loopin reel' );
	dialog.innerHTML =
		'<button type="button" class="loopin-reel-modal__close" aria-label="Close">&times;</button>' +
		'<div class="loopin-reel-modal__frame"></div>' +
		'<a class="loopin-reel-modal__link" target="_blank" rel="noopener">Open reel on Instagram →</a>';
	document.body.appendChild( dialog );

	var frame = dialog.querySelector( '.loopin-reel-modal__frame' );
	var link = dialog.querySelector( '.loopin-reel-modal__link' );

	function close() {
		dialog.close();
	}

	// Remove the player when the popup closes so the reel stops playing.
	dialog.addEventListener( 'close', function () {
		frame.innerHTML = '';
		document.documentElement.classList.remove( 'loopin-reel-open' );
	} );
	dialog.querySelector( '.loopin-reel-modal__close' ).addEventListener( 'click', close );
	dialog.addEventListener( 'click', function ( event ) {
		if ( event.target === dialog ) {
			close();
		}
	} );

	Array.prototype.forEach.call( cards, function ( card ) {
		card.addEventListener( 'click', function ( event ) {
			var code = card.getAttribute( 'data-reel' );
			if ( ! /^[A-Za-z0-9_-]+$/.test( code ) ) {
				return;
			}
			event.preventDefault();
			var img = card.querySelector( 'img' );
			var video = card.getAttribute( 'data-video' );
			var player;
			if ( video ) {
				// The reel's own video file: plays right here on the website.
				player = document.createElement( 'video' );
				player.src = video;
				player.poster = img.currentSrc || img.src;
				player.controls = true;
				player.autoplay = true;
				player.playsInline = true;
				player.setAttribute( 'playsinline', '' );
			} else {
				// No video file yet: Instagram's own player.
				player = document.createElement( 'iframe' );
				player.src = 'https://www.instagram.com/reel/' + code + '/embed/';
				player.allow = 'autoplay; encrypted-media; picture-in-picture';
				player.setAttribute( 'allowfullscreen', '' );
			}
			player.title = img.alt;
			frame.innerHTML = '';
			frame.appendChild( player );
			link.href = card.href;
			document.documentElement.classList.add( 'loopin-reel-open' );
			dialog.showModal();
		} );
	} );
} )();
