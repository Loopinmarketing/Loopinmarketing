/**
 * Contact form: character counter, inline errors and sending without a page
 * reload. Without JavaScript the form still works (the page reloads).
 */
( function () {
	var form = document.querySelector( '.loopin-form' );
	if ( ! form || ! window.fetch || ! window.FormData ) {
		return;
	}

	var message = form.querySelector( '#loopin-message' );
	var counter = form.querySelector( '[data-loopin-count]' );
	var result = form.querySelector( '.loopin-form__result' );
	var button = form.querySelector( '.loopin-form__submit' );
	var buttonText = button ? button.textContent : '';

	var serviceSelect = form.querySelector( '#loopin-service' );
	var budget = form.querySelector( '#loopin-budget' );
	var chosen = form.querySelector( '[data-loopin-chosen]' );
	var plans = {};
	var locked = false;
	try {
		plans = JSON.parse( ( budget && budget.getAttribute( 'data-plans' ) ) || '{}' );
	} catch ( e ) {
		plans = {};
	}

	function addOption( value, text ) {
		var option = document.createElement( 'option' );
		option.value = value;
		option.textContent = text;
		budget.appendChild( option );
		return option;
	}

	// The budget list shows the chosen service's plans. Until a service is
	// picked it only says to pick one first.
	function fillBudget( service ) {
		if ( ! budget ) {
			return;
		}
		var entry = plans[ service ];
		budget.innerHTML = '';
		if ( ! entry ) {
			addOption( '', 'Select a service first' );
			return;
		}
		addOption( '', entry.plans ? 'Select a plan' : 'Select a range' );
		entry.options.forEach( function ( label ) {
			addOption( label, label );
		} );
	}

	// Keeps a field's value but stops it being changed. A disabled field is not
	// sent with the form, so a hidden copy carries the value.
	function lock( select ) {
		var copy = document.createElement( 'input' );
		copy.type = 'hidden';
		copy.name = select.name;
		copy.value = select.value;
		select.parentNode.appendChild( copy );
		select.options[ select.selectedIndex ].defaultSelected = true;
		select.disabled = true;
		select.classList.add( 'is-locked' );
	}

	if ( serviceSelect && budget ) {
		fillBudget( serviceSelect.value );
		serviceSelect.addEventListener( 'change', function () {
			fillBudget( serviceSelect.value );
		} );
		form.addEventListener( 'reset', function () {
			window.setTimeout( function () {
				if ( ! locked ) {
					fillBudget( serviceSelect.value );
				}
			}, 0 );
		} );
	}

	// Arriving from a price plan button (?service=...&plan=...): choose the
	// service and plan, lock both, and start the message with the plan.
	if ( window.URLSearchParams && serviceSelect ) {
		var params = new URLSearchParams( window.location.search );
		var wantService = ( params.get( 'service' ) || '' ).slice( 0, 60 );
		var wantPlan = ( params.get( 'plan' ) || '' ).slice( 0, 100 );

		if ( wantService && plans[ wantService ] ) {
			serviceSelect.value = wantService;
			fillBudget( wantService );

			if ( wantPlan && plans[ wantService ].options.indexOf( wantPlan ) !== -1 ) {
				budget.value = wantPlan;
				lock( serviceSelect );
				lock( budget );
				locked = true;

				if ( chosen ) {
					var link = document.createElement( 'a' );
					link.href = plans[ wantService ].url;
					link.textContent = 'Change plan';
					chosen.textContent = 'You chose ' + wantPlan + ' for ' + wantService + '. ';
					chosen.appendChild( link );
					chosen.hidden = false;
				}
			}

			if ( message && wantPlan && '' === message.value ) {
				message.value = 'Hi, I’m interested in the ' + wantPlan + ' plan for ' + wantService + '.';
			}
		}
	}

	if ( message && counter ) {
		var update = function () {
			counter.textContent = message.value.length;
		};
		message.addEventListener( 'input', update );
		update();
	}

	function clearErrors() {
		form.querySelectorAll( '.loopin-field__error' ).forEach( function ( el ) {
			el.remove();
		} );
		form.querySelectorAll( '[aria-invalid="true"]' ).forEach( function ( el ) {
			el.removeAttribute( 'aria-invalid' );
		} );
	}

	function showErrors( errors ) {
		var first = null;
		Object.keys( errors || {} ).forEach( function ( name ) {
			var input = form.querySelector( '[name="' + name + '"]' );
			if ( ! input ) {
				return;
			}
			input.setAttribute( 'aria-invalid', 'true' );
			var note = document.createElement( 'span' );
			note.className = 'loopin-field__error';
			note.id = name + '-error';
			note.textContent = errors[ name ];
			input.setAttribute( 'aria-describedby', note.id );
			( input.closest( '.loopin-field' ) || input.parentNode ).appendChild( note );
			first = first || input;
		} );
		if ( first ) {
			first.focus();
		}
	}

	function showResult( text, ok ) {
		result.innerHTML = '';
		var p = document.createElement( 'p' );
		p.className = 'loopin-form__notice ' + ( ok ? 'is-success' : 'is-error' );
		p.setAttribute( 'role', ok ? 'status' : 'alert' );
		p.textContent = text;
		result.appendChild( p );
	}

	form.addEventListener( 'submit', function ( event ) {
		event.preventDefault();
		clearErrors();
		result.innerHTML = '';
		button.disabled = true;
		button.textContent = 'Sending…';

		// getAttribute: form.action would return the hidden input named "action".
		fetch( form.getAttribute( 'action' ), {
			method: 'POST',
			body: new FormData( form ),
			headers: { Accept: 'application/json' },
			credentials: 'same-origin',
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( json ) {
				if ( json && json.success ) {
					if ( json.data && json.data.redirect ) {
						window.location.href = json.data.redirect;
						return;
					}
					form.reset();
					if ( counter ) {
						counter.textContent = '0';
					}
					showResult( json.data.message, true );
				} else {
					var data = ( json && json.data ) || {};
					showErrors( data.errors );
					showResult( data.message || 'Something went wrong. Please try again.', false );
				}
			} )
			.catch( function () {
				showResult( 'Could not send right now. Please try again in a minute.', false );
			} )
			.finally( function () {
				button.disabled = false;
				button.textContent = buttonText;
			} );
	} );
} )();
