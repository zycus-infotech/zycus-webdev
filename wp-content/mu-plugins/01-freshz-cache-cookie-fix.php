<?php
# freshz cacheability helper: pre-seed per-visitor cookies so EmbedPress + WPML do NOT
# emit Set-Cookie on anonymous page loads (a Set-Cookie response is uncacheable by FlyingPress).
# EN-only site, so the WPML language cookie is static. Revert: delete this file.
if ( ! is_admin() ) {
    $logged_in = false;
    if ( ! empty( $_COOKIE ) ) {
        foreach ( array_keys( $_COOKIE ) as $ck ) {
            if ( strpos( $ck, 'wordpress_logged_in_' ) === 0 ) { $logged_in = true; break; }
        }
    }
    if ( ! $logged_in ) {
        if ( empty( $_COOKIE['ep_session_id'] ) )            { $_COOKIE['ep_session_id'] = 'freshz-cache-static'; }
        if ( empty( $_COOKIE['wp-wpml_current_language'] ) ) { $_COOKIE['wp-wpml_current_language'] = 'en'; }
    }
}
