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
		'<a class="loopin-reel-modal__link" target="_blank" rel="noopener">Open on Instagram →</a>';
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
			var iframe = document.createElement( 'iframe' );
			iframe.src = 'https://www.instagram.com/reel/' + code + '/embed/';
			iframe.title = card.querySelector( 'img' ).alt;
			iframe.allow = 'autoplay; encrypted-media; picture-in-picture';
			iframe.setAttribute( 'allowfullscreen', '' );
			frame.innerHTML = '';
			frame.appendChild( iframe );
			link.href = card.href;
			document.documentElement.classList.add( 'loopin-reel-open' );
			dialog.showModal();
		} );
	} );
} )();
