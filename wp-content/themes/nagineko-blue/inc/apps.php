<?php
/** GitHub Release based application directory. */
if (!defined('ABSPATH')) exit;

const NAGINEKO_APPS_OWNER = 'naoki51931';
const NAGINEKO_APPS_CACHE_KEY = 'nagineko_apps_v2';
const NAGINEKO_APPS_STALE_KEY = 'nagineko_apps_last_good_v2';
const NAGINEKO_APPS_CACHE_SECONDS = 45 * MINUTE_IN_SECONDS;

function nagineko_apps_seed() {
    return array(
        'blackjack-android' => array('name'=>'Blackjack 21', 'category'=>'ゲーム', 'order'=>10),
        'uranai-site' => array('name'=>'Moon Arcana', 'category'=>'ライフスタイル', 'order'=>20),
        'novel-site' => array('name'=>'Lexis Novel Desktop', 'category'=>'執筆', 'order'=>30),
        'zero-agent' => array('name'=>'Zero Agent', 'category'=>'AI', 'order'=>40),
        'loto7-ai-predictor' => array('name'=>'Loto7 AI Predictor', 'category'=>'AI', 'order'=>50),
    );
}

function nagineko_is_apps_page() {
    return (bool) get_query_var('nagineko_apps') || (bool) get_query_var('nagineko_iphone_install');
}

function nagineko_is_apps_listing() { return (bool) get_query_var('nagineko_apps'); }
function nagineko_is_iphone_install_page() { return (bool) get_query_var('nagineko_iphone_install'); }
function nagineko_apps_mobile_target($repo) { return in_array($repo, array('uranai-site', 'novel-site'), true); }

function nagineko_apps_rewrite() {
    add_rewrite_rule('^apps/?$', 'index.php?nagineko_apps=1', 'top');
    add_rewrite_rule('^apps/iphone-install/?$', 'index.php?nagineko_iphone_install=1', 'top');
}
add_action('init', 'nagineko_apps_rewrite');
add_filter('query_vars', function ($vars) { $vars[] = 'nagineko_apps'; $vars[] = 'nagineko_iphone_install'; return $vars; });
add_filter('template_include', function ($template) {
    if (nagineko_is_iphone_install_page()) return get_template_directory() . '/page-iphone-install.php';
    return nagineko_is_apps_listing() ? get_template_directory() . '/page-apps.php' : $template;
});
add_action('after_switch_theme', 'flush_rewrite_rules');
add_action('init', function () {
    if (get_option('nagineko_apps_rewrite_version') !== '3') {
        flush_rewrite_rules(false);
        update_option('nagineko_apps_rewrite_version', '3', false);
    }
}, 20);

function nagineko_apps_api_headers() {
    $headers = array(
        'Accept'=>'application/vnd.github+json',
        'X-GitHub-Api-Version'=>'2022-11-28',
        'User-Agent'=>'nagineko-studio-app-directory',
    );
    $token = defined('NAGINEKO_GITHUB_TOKEN') ? NAGINEKO_GITHUB_TOKEN : getenv('NAGINEKO_GITHUB_TOKEN');
    if (is_string($token) && $token !== '') $headers['Authorization'] = 'Bearer ' . trim($token);
    return $headers;
}

function nagineko_apps_api_get($url) {
    $response = wp_remote_get($url, array('timeout'=>15, 'redirection'=>2, 'headers'=>nagineko_apps_api_headers()));
    if (is_wp_error($response)) return $response;
    $code = wp_remote_retrieve_response_code($response);
    if ($code !== 200) {
        $remaining = wp_remote_retrieve_header($response, 'x-ratelimit-remaining');
        return new WP_Error('github_api', sprintf('GitHub API returned HTTP %d%s.', $code, $remaining === '0' ? ' (rate limit)' : ''));
    }
    $data = json_decode(wp_remote_retrieve_body($response), true);
    return is_array($data) ? $data : new WP_Error('github_json', 'GitHub API returned invalid JSON.');
}

function nagineko_apps_paginated($base_url, $max_pages = 20) {
    $all = array();
    for ($page = 1; $page <= $max_pages; $page++) {
        $join = strpos($base_url, '?') === false ? '?' : '&';
        $batch = nagineko_apps_api_get($base_url . $join . 'per_page=100&page=' . $page);
        if (is_wp_error($batch)) return $batch;
        $all = array_merge($all, $batch);
        if (count($batch) < 100) break;
    }
    return $all;
}

function nagineko_apps_asset_os($name) {
    if (preg_match('/\.apk$/i', $name)) return 'Android';
    if (preg_match('/\.ipa$/i', $name)) return 'iPhone';
    if (preg_match('/\.(exe|msi)$/i', $name)) return 'Windows';
    if (preg_match('/\.(dmg|pkg)$/i', $name)) return 'macOS';
    if (preg_match('/\.(appimage|deb|rpm)$/i', $name)) return 'Linux';
    return '';
}

function nagineko_apps_auxiliary_asset($name) {
    return (bool) preg_match('/(?:\.blockmap$|\.ya?ml$|\.json$|\.sha(?:1|2|256|512)?$|checksum|checksums|sha256sum|symbols?|source[-_. ]?map)/i', $name);
}

function nagineko_apps_debug_asset($name) {
    return (bool) preg_match('/(?:^|[-_. ])(?:debug|dev|development|unsigned|simulator|symbols?)(?:[-_. ]|$)/i', $name);
}

function nagineko_apps_valid_release_url($url, $repo, $download = false) {
    if (!is_string($url) || $url === '') return false;
    $parts = wp_parse_url($url);
    if (!$parts || strtolower($parts['scheme'] ?? '') !== 'https' || strtolower($parts['host'] ?? '') !== 'github.com' || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])) return false;
    $prefix = '/' . NAGINEKO_APPS_OWNER . '/' . $repo . '/releases/';
    return strpos($parts['path'] ?? '', $prefix . ($download ? 'download/' : '')) === 0;
}

function nagineko_apps_release_groups($releases, $repo) {
    usort($releases, function ($a, $b) { return strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''); });
    $groups = array();
    foreach ($releases as $release) {
        if (!empty($release['draft']) || !empty($release['prerelease'])) continue;
        $release_url = $release['html_url'] ?? '';
        if (!nagineko_apps_valid_release_url($release_url, $repo)) continue;
        $by_os = array();
        foreach (($release['assets'] ?? array()) as $asset) {
            $name = (string) ($asset['name'] ?? '');
            $os = nagineko_apps_asset_os($name);
            $url = $asset['browser_download_url'] ?? '';
            if (!$os || nagineko_apps_auxiliary_asset($name) || !nagineko_apps_valid_release_url($url, $repo, true)) continue;
            $by_os[$os][] = array(
                'name'=>$name,
                'url'=>$url,
                'size'=>(int)($asset['size'] ?? 0),
                'debug'=>nagineko_apps_debug_asset($name),
            );
        }
        foreach ($by_os as $os => $assets) {
            if (isset($groups[$os])) continue;
            $normal = array_values(array_filter($assets, function ($asset) { return !$asset['debug']; }));
            if ($os === 'iPhone' && !$normal) continue;
            $groups[$os] = array(
                'os'=>$os,
                'version'=>(string)($release['tag_name'] ?? $release['name'] ?? ''),
                'published_at'=>(string)($release['published_at'] ?? ''),
                'release_url'=>$release_url,
                'assets'=>$normal ?: $assets,
                'debug_only'=>!$normal,
            );
        }
    }
    return $groups;
}

function nagineko_apps_unsigned_iphone_assets($releases, $repo) {
    usort($releases, function ($a, $b) { return strcmp($b['published_at'] ?? '', $a['published_at'] ?? ''); });
    foreach ($releases as $release) {
        if (!empty($release['draft'])) continue;
        $release_url = $release['html_url'] ?? '';
        if (!nagineko_apps_valid_release_url($release_url, $repo)) continue;
        $assets = array();
        foreach (($release['assets'] ?? array()) as $asset) {
            $name = (string) ($asset['name'] ?? '');
            $url = $asset['browser_download_url'] ?? '';
            $is_ipa = (bool) preg_match('/\.ipa$/i', $name);
            $is_ipa_zip = (bool) preg_match('/(?:iphone|ios|ipa).*\.zip$/i', $name);
            if ((!$is_ipa && !$is_ipa_zip) || !preg_match('/(?:^|[-_. ])unsigned(?:[-_. ]|$)/i', $name)) continue;
            if (!nagineko_apps_valid_release_url($url, $repo, true)) continue;
            $assets[] = array(
                'name'=>$name,
                'url'=>$url,
                'size'=>(int)($asset['size'] ?? 0),
            );
        }
        if ($assets) return array(
            'version'=>(string)($release['tag_name'] ?? $release['name'] ?? ''),
            'published_at'=>(string)($release['published_at'] ?? ''),
            'release_url'=>$release_url,
            'assets'=>$assets,
        );
    }
    return array();
}

function nagineko_apps_overrides() {
    $value = get_option('nagineko_apps_overrides', array());
    return is_array($value) ? $value : array();
}

function nagineko_apps_build() {
    $repos = nagineko_apps_paginated('https://api.github.com/users/' . NAGINEKO_APPS_OWNER . '/repos?type=public&sort=updated');
    if (is_wp_error($repos)) return $repos;
    $seed = nagineko_apps_seed();
    $overrides = nagineko_apps_overrides();
    $apps = array();
    foreach ($repos as $repo) {
        $slug = sanitize_key($repo['name'] ?? '');
        if (!$slug || !empty($repo['fork']) || !empty($repo['archived'])) continue;
        $releases = nagineko_apps_paginated('https://api.github.com/repos/' . NAGINEKO_APPS_OWNER . '/' . rawurlencode($slug) . '/releases');
        if (is_wp_error($releases)) return $releases;
        $groups = nagineko_apps_release_groups($releases, $slug);
        $iphone_unsigned = nagineko_apps_mobile_target($slug) ? nagineko_apps_unsigned_iphone_assets($releases, $slug) : array();
        if (!$groups) continue;
        $default = $seed[$slug] ?? array('name'=>$repo['name'] ?? $slug, 'category'=>'その他', 'order'=>999);
        $override = $overrides[$slug] ?? array();
        $approved = array_key_exists('visible', $override) ? (bool)$override['visible'] : isset($seed[$slug]);
        $apps[] = array(
            'repo'=>$slug,
            'name'=>sanitize_text_field($override['name'] ?? $default['name']),
            'description'=>sanitize_textarea_field($override['description'] ?? ($repo['description'] ?? '')),
            'category'=>sanitize_text_field($override['category'] ?? $default['category']),
            'order'=>(int)($override['order'] ?? $default['order']),
            'visible'=>$approved,
            'icon_url'=>esc_url_raw($override['icon_url'] ?? ''),
            'groups'=>$groups,
            'iphone_unsigned'=>$iphone_unsigned,
            'repo_url'=>'https://github.com/' . NAGINEKO_APPS_OWNER . '/' . $slug,
        );
    }
    usort($apps, function ($a, $b) { return ($a['order'] <=> $b['order']) ?: strcasecmp($a['name'], $b['name']); });
    return array('fetched_at'=>time(), 'apps'=>$apps);
}

function nagineko_apps_data($force = false) {
    if (!$force) {
        $cached = get_transient(NAGINEKO_APPS_CACHE_KEY);
        if (is_array($cached)) return $cached + array('stale'=>false);
    }
    $fresh = nagineko_apps_build();
    if (!is_wp_error($fresh)) {
        set_transient(NAGINEKO_APPS_CACHE_KEY, $fresh, NAGINEKO_APPS_CACHE_SECONDS);
        update_option(NAGINEKO_APPS_STALE_KEY, $fresh, false);
        return $fresh + array('stale'=>false);
    }
    $stale = get_option(NAGINEKO_APPS_STALE_KEY);
    if (is_array($stale)) return $stale + array('stale'=>true, 'error'=>$fresh->get_error_message());
    return $fresh;
}

function nagineko_apps_format_size($bytes) {
    return $bytes > 0 ? size_format($bytes, 1) : 'サイズ不明';
}

function nagineko_apps_register_admin() {
    add_theme_page('アプリ一覧', 'アプリ一覧', 'manage_options', 'nagineko-apps', 'nagineko_apps_admin_page');
}
add_action('admin_menu', 'nagineko_apps_register_admin');

function nagineko_apps_admin_page() {
    if (!current_user_can('manage_options')) return;
    $data = nagineko_apps_data();
    echo '<div class="wrap"><h1>アプリ一覧</h1><p>GitHubで自動発見したアプリの公開状態と表示内容を管理します。新規リポジトリは初期状態では非公開です。</p>';
    if (is_wp_error($data)) {
        echo '<div class="notice notice-error"><p>' . esc_html($data->get_error_message()) . '</p></div>';
    } else {
        echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '"><input type="hidden" name="action" value="nagineko_apps_save">';
        wp_nonce_field('nagineko_apps_save');
        echo '<table class="widefat striped"><thead><tr><th>公開</th><th>リポジトリ</th><th>表示名 / 説明</th><th>カテゴリー</th><th>順序</th><th>アイコンURL</th></tr></thead><tbody>';
        foreach ($data['apps'] as $app) {
            $key = esc_attr($app['repo']);
            echo '<tr><td><input type="checkbox" name="apps['.$key.'][visible]" value="1" '.checked($app['visible'],true,false).'></td><td><code>'.esc_html($app['repo']).'</code><br>'.esc_html(implode(' / ',array_keys($app['groups']))).'</td><td><input class="regular-text" name="apps['.$key.'][name]" value="'.esc_attr($app['name']).'"><br><textarea class="large-text" rows="2" name="apps['.$key.'][description]">'.esc_textarea($app['description']).'</textarea></td><td><input name="apps['.$key.'][category]" value="'.esc_attr($app['category']).'"></td><td><input type="number" class="small-text" name="apps['.$key.'][order]" value="'.esc_attr($app['order']).'"></td><td><input type="url" name="apps['.$key.'][icon_url]" value="'.esc_attr($app['icon_url']).'"></td></tr>';
        }
        echo '</tbody></table><p class="submit"><button class="button button-primary">設定を保存</button> <a class="button" href="'.esc_url(wp_nonce_url(admin_url('admin-post.php?action=nagineko_apps_refresh'),'nagineko_apps_refresh')).'">GitHubから今すぐ更新</a></p></form>';
    }
    echo '</div>';
}

add_action('admin_post_nagineko_apps_save', function () {
    if (!current_user_can('manage_options')) wp_die('Forbidden', 403);
    check_admin_referer('nagineko_apps_save');
    $submitted = isset($_POST['apps']) && is_array($_POST['apps']) ? wp_unslash($_POST['apps']) : array();
    $clean = array();
    foreach ($submitted as $repo=>$values) {
        $repo = sanitize_key($repo);
        if (!$repo || !is_array($values)) continue;
        $clean[$repo] = array(
            'visible'=>!empty($values['visible']),
            'name'=>sanitize_text_field($values['name'] ?? ''),
            'description'=>sanitize_textarea_field($values['description'] ?? ''),
            'category'=>sanitize_text_field($values['category'] ?? ''),
            'order'=>(int)($values['order'] ?? 999),
            'icon_url'=>esc_url_raw($values['icon_url'] ?? ''),
        );
    }
    update_option('nagineko_apps_overrides', $clean, false);
    delete_transient(NAGINEKO_APPS_CACHE_KEY);
    wp_safe_redirect(add_query_arg('updated','1',admin_url('themes.php?page=nagineko-apps')));
    exit;
});

add_action('admin_post_nagineko_apps_refresh', function () {
    if (!current_user_can('manage_options')) wp_die('Forbidden', 403);
    check_admin_referer('nagineko_apps_refresh');
    delete_transient(NAGINEKO_APPS_CACHE_KEY);
    nagineko_apps_data(true);
    wp_safe_redirect(add_query_arg('refreshed','1',admin_url('themes.php?page=nagineko-apps')));
    exit;
});

add_filter('document_title_parts', function ($title) {
    if (nagineko_is_iphone_install_page()) $title['title'] = 'iPhoneアプリの署名・インストール方法';
    elseif (nagineko_is_apps_listing()) $title['title'] = 'アプリダウンロード';
    return $title;
}, 20);
add_filter('body_class', function ($classes) {
    if (nagineko_is_apps_page()) $classes[] = 'apps-route';
    return $classes;
});
