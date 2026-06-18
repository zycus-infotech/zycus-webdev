<?php
add_action('init', function() {
    // Start LinkedIn OAuth if ?linkedin_auth=1
    if (isset($_GET['linkedin_auth'])) {
        $client_id = 'YOUR_CLIENT_ID';
        $redirect_uri = 'https://zycus.com/linkedin-auth/';
        $scope = 'r_liteprofile r_emailaddress';
        $state = wp_create_nonce('linkedin_auth');

        $auth_url = "https://www.linkedin.com/oauth/v2/authorization?response_type=code&client_id=$client_id&redirect_uri=" . urlencode($redirect_uri) . "&scope=" . urlencode($scope) . "&state=$state";

        wp_redirect($auth_url);
        exit;
    }

    // Handle LinkedIn callback
    if (isset($_GET['code']) && isset($_GET['state'])) {
        if (!wp_verify_nonce($_GET['state'], 'linkedin_auth')) return;

        $code = sanitize_text_field($_GET['code']);
        $redirect_uri = 'https://yourdomain.com/linkedin-auth/';
        $client_id = 'YOUR_CLIENT_ID';
        $client_secret = 'YOUR_CLIENT_SECRET';

        // Exchange code for access token
        $response = wp_remote_post('https://www.linkedin.com/oauth/v2/accessToken', [
            'body' => [
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => $redirect_uri,
                'client_id' => $client_id,
                'client_secret' => $client_secret,
            ],
        ]);

        $body = json_decode(wp_remote_retrieve_body($response), true);
        $token = $body['access_token'];

        // Fetch user data
        $profile = wp_remote_get('https://api.linkedin.com/v2/me', [
            'headers' => ['Authorization' => 'Bearer ' . $token],
        ]);
        $email = wp_remote_get('https://api.linkedin.com/v2/emailAddress?q=members&projection=(elements*(handle~))', [
            'headers' => ['Authorization' => 'Bearer ' . $token],
        ]);

        $profile_data = json_decode(wp_remote_retrieve_body($profile), true);
        $email_data = json_decode(wp_remote_retrieve_body($email), true);

        // Redirect with profile data in URL (or session)
        $name = urlencode($profile_data['localizedFirstName'] . ' ' . $profile_data['localizedLastName']);
        $email = urlencode($email_data['elements'][0]['handle~']['emailAddress']);

        wp_redirect(home_url("/?linkedin_name=$name&linkedin_email=$email"));
        exit;
    }
});

?>
