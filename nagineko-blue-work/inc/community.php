<?php
if (!defined('ABSPATH')) { exit; }
add_action('wp_enqueue_scripts', function () {
    if (is_page('community')) wp_enqueue_style('nagineko-community', get_template_directory_uri() . '/assets/css/community.css', array('nagineko-style'), '1.1.0');
});
add_filter('document_title_parts', function ($title) {
    if (is_page('community')) {
        $title['title'] = 'Linux・AWS 勉強仲間募集';
        $title['site'] = 'なぎねこスタジオ';
        unset($title['tagline']);
    }
    return $title;
}, 20);
add_action('template_redirect', function () {
    if (is_page('community')) nocache_headers();
});
// No public URLs, REST endpoints, or access for non-administrators.
add_action('init', function () {
    register_post_type('community_entry', array(
        'labels' => array('name' => '勉強仲間の申し込み', 'singular_name' => '参加申し込み', 'edit_item' => '申し込み内容の確認'),
        'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true,
        'show_ui' => true, 'show_in_rest' => false, 'rewrite' => false, 'query_var' => false,
        'menu_icon' => 'dashicons-groups', 'supports' => array(), 'map_meta_cap' => false,
        'capabilities' => array_fill_keys(array('edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts'), 'manage_options') + array('create_posts' => 'do_not_allow'),
    ));
});
add_action('add_meta_boxes_community_entry', function () {
    add_meta_box('community-details', '申し込み内容（管理者限定）', function ($post) {
        echo '<pre style="white-space:pre-wrap;overflow-wrap:anywhere">' . esc_html($post->post_content) . '</pre>';
        echo '<p>内容を確認し、承認する場合は記載のメールアドレスへLINEへの招待方法を個別にご案内ください。招待URLは公開しないでください。対応後、不要な個人情報はゴミ箱からも完全に削除してください。</p>';
    }, 'community_entry');
});
function nagineko_community_value($key) {
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim(wp_unslash($_POST[$key])) : '';
}
function nagineko_community_validate($input) {
    return $input['nickname'] !== '' && mb_strlen($input['nickname']) <= 80 &&
        is_email($input['email']) && filter_var($input['email'], FILTER_VALIDATE_EMAIL) && strlen($input['email']) <= 254 &&
        preg_match('/^[0-9]{3,6}$/D', $input['score']) && (int) $input['score'] >= 250 &&
        in_array($input['interest'], array('Linux', 'AWS', '両方'), true) &&
        mb_strlen($input['introduction']) <= 2000 && $input['agree'] === '1';
}
function nagineko_community_redirect($status) {
    wp_safe_redirect(add_query_arg('application', $status, home_url('/community/')) . '#application', 303);
    exit;
}
function nagineko_handle_community() {
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') nagineko_community_redirect('error');
    if (!nagineko_application_attempt('community')) nagineko_community_redirect('limited');
    if (!wp_verify_nonce(nagineko_community_value('community_nonce'), 'nagineko_community')) nagineko_community_redirect('error');
    if (nagineko_community_value('website') !== '' || (isset($_POST['website']) && !is_string($_POST['website']))) nagineko_community_redirect('invalid');
    $input = array();
    foreach (array('nickname', 'email', 'score', 'interest', 'introduction', 'agree') as $key) $input[$key] = nagineko_community_value($key);
    foreach (array('nickname', 'email', 'score', 'interest', 'introduction', 'agree') as $key) {
        if (isset($_POST[$key]) && !is_string($_POST[$key])) nagineko_community_redirect('invalid');
    }
    $input['nickname'] = sanitize_text_field($input['nickname']);
    if (!nagineko_community_validate($input)) nagineko_community_redirect('invalid');
    $slot = nagineko_application_email_slot('community', $input['email']);
    if (!$slot) nagineko_community_redirect('limited');
    $body = sprintf("ニックネーム: %s\nメール: %s\ne-typingスコア（自己申告）: %s\n興味のある分野: %s\nルール・個人情報の取り扱いへの同意: あり\n受付日時: %s\n\n自己紹介:\n%s", $input['nickname'], $input['email'], $input['score'], $input['interest'], current_time('mysql'), sanitize_textarea_field($input['introduction']));
    $id = wp_insert_post(wp_slash(array('post_type' => 'community_entry', 'post_status' => 'private', 'post_title' => $input['nickname'], 'post_content' => $body)), true);
    if (is_wp_error($id) || !$id) {
        delete_option($slot);
        nagineko_community_redirect('error');
    }
    // Saved applications remain available even if notification delivery fails.
    wp_mail(get_option('admin_email'), '【勉強仲間募集】新しい参加申し込み', "管理画面の「勉強仲間の申し込み」から確認してください。\n" . admin_url('post.php?post=' . $id . '&action=edit'));
    nagineko_community_redirect('sent');
}
add_action('admin_post_nopriv_nagineko_community', 'nagineko_handle_community');
add_action('admin_post_nagineko_community', 'nagineko_handle_community');
