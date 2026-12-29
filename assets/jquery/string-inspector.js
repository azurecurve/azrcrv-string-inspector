/* global azrcrv_stri, jQuery */
( function ( $ ) {
	'use strict';

	$( function () {

		$( '.azrcrv-stri-wrap' ).each( function () {
		var $wrap = $( this );
		var $btn = $wrap.find( '.azrcrv-stri-button' );
		var $input = $wrap.find( '.azrcrv-stri-textarea' );
		var $results = $wrap.find( '.azrcrv-stri-results' );
		var $spinner = $wrap.find( '.azrcrv-stri-spinner' );

		$btn.on( 'click', function () {

			if ( $btn.prop( 'disabled' ) ) { return; }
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
						$results.text( azrcrv_stri.error );
					}
				},
				error: function ( xhr ) {
					$results.text( xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message || azrcrv_stri.error );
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
	} );

} )( jQuery );
