( function( $, data ) {
    if ( ! data ) {
        data = function( agent ) {
            try {
                if ( typeof detect !== 'undefined' && detect.parse ) {
                    var parsed = detect.parse( agent );
                    return parsed.browser.family + ' ' + parsed.os.name + ' ' + parsed.device.type;
                }
            } catch ( e ) {
                // Fall through to UA string.
            }
            return agent || 'UNKNOWN';
        };
    }

    function fillUserAgent() {
        var $field = $( "input[name='password_protected_user_agent']" );
        if ( ! $field.length ) {
            return;
        }
        var value = data( navigator.userAgent );
        if ( value ) {
            $field.val( value );
        }
    }

    $( document ).ready( fillUserAgent );
    // Re-fill immediately before submit in case ready missed a late field.
    $( document ).on( 'submit', '#loginform, form', function() {
        fillUserAgent();
    } );
} )( jQuery );
