/* global azrcrv_stri, jQuery */
( function ( $ ) {
	'use strict';

	$( function () {

		var $btn     = $( '#azrcrv-stri-btn' );
		var $input   = $( '#azrcrv-stri-input' );
		var $results = $( '#azrcrv-stri-results' );
		var $spinner = $( '#azrcrv-stri-spinner' );

		$btn.on( 'click', function () {

			var text = $input.val();

			$results.empty();
			$spinner.addClass( 'azrcrv-stri-spinner-active' );
			$btn.prop( 'disabled', true );

			$.ajax( {
				url:    azrcrv_stri.ajax_url,
				method: 'POST',
				data:   {
					action: 'azrcrv_stri_inspect',
					nonce:  azrcrv_stri.nonce,
					text:   text
				},
				success: function ( response ) {
					if ( response.success ) {
						$results.html( response.data.html );
					} else {
						$results.html( '<p class="azrcrv-stri-error">An error occurred. Please try again.</p>' );
					}
				},
				error: function () {
					$results.html( '<p class="azrcrv-stri-error">A network error occurred. Please try again.</p>' );
				},
				complete: function () {
					$spinner.removeClass( 'azrcrv-stri-spinner-active' );
					$btn.prop( 'disabled', false );

					// Scroll results into view.
					if ( $results.children().length ) {
						$( 'html, body' ).animate(
							{ scrollTop: $results.offset().top - 40 },
							400
						);
					}
				}
			} );
		} );

		// Allow Ctrl+Enter / Cmd+Enter in textarea to trigger inspect.
		$input.on( 'keydown', function ( e ) {
			if ( ( e.ctrlKey || e.metaKey ) && e.key === 'Enter' ) {
				$btn.trigger( 'click' );
			}
		} );

	} );

} )( jQuery );
