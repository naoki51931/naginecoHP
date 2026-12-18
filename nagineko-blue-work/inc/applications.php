<?php
if (!defined('ABSPATH')) exit;

/** Atomic, non-autoloaded fixed-window slots shared by both application forms. */
function nagineko_application_slot($scope, $identity, $seconds, $limit) {
    $bucket = (int) floor(time() / $seconds);
    $hash = hash_hmac('sha256', $scope . '|' . $identity . '|' . $bucket, wp_salt());
    for ($slot = 0; $slot < $limit; $slot++) {
        $key = 'nagineko_limit_' . $hash . '_' . $slot;
        if (add_option($key, ($bucket + 1) * $seconds, '', false)) {
            wp_schedule_single_event(($bucket + 1) * $seconds + 60, 'nagineko_expire_application_slot', array($key));
            return $key;
        }
    }
    return false;
}
add_action('nagineko_expire_application_slot', function ($key) {
    if (is_string($key) && strpos($key, 'nagineko_limit_') === 0) delete_option($key);
});
function nagineko_application_attempt($kind) {
    // Never trust a client-supplied X-Forwarded-For value.
    return nagineko_application_slot($kind . '_attempt', $_SERVER['REMOTE_ADDR'] ?? 'unknown', HOUR_IN_SECONDS, 30);
}
function nagineko_application_email_slot($kind, $email) {
    return nagineko_application_slot($kind . '_email', strtolower($email), 10 * MINUTE_IN_SECONDS, 1);
}
function nagineko_application_capabilities() {
    return array_fill_keys(array('edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts'), 'manage_options') + array('create_posts' => 'do_not_allow');
}
