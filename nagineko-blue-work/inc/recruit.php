<?php
if (!defined('ABSPATH')) exit;

function nagineko_recruit_fields() {
    return array(
        'location'=>'実際の勤務場所・業務／就業場所の変更範囲', 'remote'=>'リモート勤務の可否・条件',
        'hours'=>'勤務時間・休憩', 'holidays'=>'休日', 'contract'=>'契約期間',
        'renewal'=>'更新の有無・判断基準・上限', 'probation'=>'試用期間・期間中の条件',
        'overtime'=>'時間外労働の有無', 'transport'=>'交通費', 'insurance'=>'加入保険',
        'headcount'=>'採用人数', 'recipient'=>'応募受付先メールアドレス（非公開）',
        'wage_min'=>'時給下限（円）', 'wage_max'=>'時給上限（円）',
        'minimum_wage'=>'就業場所に適用される最低賃金（円）',
        'wage_area'=>'最低賃金の適用地域・対象', 'wage_source'=>'最低賃金の確認元URL（非公開）',
        'wage_checked'=>'最低賃金の確認日 YYYY-MM-DD（非公開）',
    );
}
function nagineko_recruit_conditions($id = 0) {
    if (!$id) { $page = get_page_by_path('recruit'); $id = $page ? $page->ID : 0; }
    $stored = $id ? get_post_meta($id, '_nagineko_recruit_conditions', true) : array();
    return array_merge(array_fill_keys(array_keys(nagineko_recruit_fields()), ''), array('wage_min'=>'1180', 'wage_max'=>'2500', 'verified'=>''), is_array($stored) ? $stored : array());
}
function nagineko_recruit_clean_conditions($raw) {
    $result = array();
    foreach (nagineko_recruit_fields() as $key=>$label) {
        $value = isset($raw[$key]) && is_string($raw[$key]) ? trim($raw[$key]) : '';
        $result[$key] = sanitize_textarea_field(mb_substr($value, 0, 2000));
    }
    $result['verified'] = isset($raw['verified']) && $raw['verified'] === '1' ? '1' : '';
    return $result;
}
function nagineko_recruit_issues($conditions) {
    $issues = array();
    foreach (nagineko_recruit_fields() as $key=>$label) {
        $value = trim($conditions[$key] ?? '');
        if ($value === '' || preg_match('/^(未確定|未設定|未定|応相談|確認中|調整中|TBD|TODO)([（(].*)?$/iu', $value) || preg_match('/[（(]?案[）)]?/u', $value)) $issues[] = $label . 'が未確定です。';
    }
    if (!is_email($conditions['recipient'] ?? '')) $issues[] = '応募受付先メールアドレスを確認してください。';
    foreach (array('wage_min','wage_max','minimum_wage') as $key) {
        if (!preg_match('/^[1-9][0-9]{0,5}$/D', $conditions[$key] ?? '')) $issues[] = '賃金は正の整数で入力してください。';
    }
    if ((int)($conditions['wage_min'] ?? 0) < (int)($conditions['minimum_wage'] ?? 0)) $issues[] = '時給下限が適用最低賃金を下回っています。';
    if ((int)($conditions['wage_max'] ?? 0) < (int)($conditions['wage_min'] ?? 0)) $issues[] = '時給上限が下限を下回っています。';
    $source = $conditions['wage_source'] ?? '';
    $source_parts = wp_parse_url($source);
    if (!filter_var($source, FILTER_VALIDATE_URL) || !$source_parts || ($source_parts['scheme'] ?? '') !== 'https' || isset($source_parts['user']) || isset($source_parts['pass'])) $issues[] = '最低賃金の確認元HTTPS URLを入力してください。';
    $date = $conditions['wage_checked'] ?? '';
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date || $date > current_time('Y-m-d')) $issues[] = '最低賃金の確認日を正しく入力してください。';
    if (($conditions['verified'] ?? '') !== '1') $issues[] = '管理者による条件確定・最低賃金確認が必要です。';
    return array_unique($issues);
}
function nagineko_recruit_is_open() {
    $page = get_page_by_path('recruit');
    return $page && $page->post_status === 'publish' && !nagineko_recruit_issues(nagineko_recruit_conditions($page->ID));
}

// Create only in an authenticated administrator session, initially as a draft.
add_action('admin_init', function () {
    if (!current_user_can('manage_options') || get_page_by_path('recruit')) return;
    wp_insert_post(array('post_type'=>'page', 'post_name'=>'recruit', 'post_title'=>'Webシステムエンジニア募集（アルバイト）', 'post_status'=>'draft'));
});
// Use the classic page editor here so conditions and publish request save together.
add_filter('use_block_editor_for_post', function ($use, $post) {
    return $post->post_type === 'page' && $post->post_name === 'recruit' ? false : $use;
}, 10, 2);
add_action('add_meta_boxes_page', function ($post) {
    if ($post->post_name !== 'recruit' || !current_user_can('manage_options')) return;
    add_meta_box('nagineko-recruit-conditions', '求人条件・公開前確認（管理者限定）', function ($post) {
        wp_nonce_field('nagineko_recruit_conditions', 'recruit_conditions_nonce');
        $values = nagineko_recruit_conditions($post->ID);
        echo '<p>未確定条件が残る場合は下書きに戻ります。時給1,180〜2,500円は初期案です。実際の勤務地・雇用条件に適用される最新の最低賃金を公的情報で確認し、確定額を入力してください。該当しない条件も「なし」など明記してください。求人本文・フォームは専用テンプレートで表示します。</p>';
        foreach (nagineko_recruit_fields() as $key=>$label) {
            printf('<p><label for="recruit-%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="2" maxlength="2000" id="recruit-%1$s" name="recruit_conditions[%1$s]">%3$s</textarea></p>', esc_attr($key), esc_html($label), esc_textarea($values[$key]));
        }
        printf('<p><label><input type="checkbox" name="recruit_conditions[verified]" value="1" %s>すべての雇用条件を確定し、公開する給与（試用期間を含む）が適用最低賃金を下回らないことを確認しました。</label></p>', checked($values['verified'], '1', false));
        foreach (nagineko_recruit_issues($values) as $issue) echo '<p>' . esc_html($issue) . '</p>';
    }, 'page', 'normal', 'high');
});
function nagineko_recruit_posted_conditions() {
    if (!current_user_can('manage_options') || !isset($_POST['recruit_conditions_nonce']) || !is_string($_POST['recruit_conditions_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['recruit_conditions_nonce'])), 'nagineko_recruit_conditions')) return null;
    return isset($_POST['recruit_conditions']) && is_array($_POST['recruit_conditions']) ? nagineko_recruit_clean_conditions(wp_unslash($_POST['recruit_conditions'])) : null;
}
add_filter('wp_insert_post_data', function ($data, $postarr) {
    if ($data['post_type'] !== 'page' || $data['post_name'] !== 'recruit') return $data;
    $conditions = nagineko_recruit_posted_conditions();
    if ($conditions === null) $conditions = nagineko_recruit_conditions($postarr['ID'] ?? 0);
    if (in_array($data['post_status'], array('publish', 'future'), true) && nagineko_recruit_issues($conditions)) $data['post_status'] = 'draft';
    return $data;
}, 10, 2);
add_action('save_post_page', function ($id, $post) {
    if ($post->post_name !== 'recruit' || wp_is_post_revision($id) || wp_is_post_autosave($id) || !current_user_can('edit_post', $id)) return;
    $values = nagineko_recruit_posted_conditions();
    if ($values !== null) update_post_meta($id, '_nagineko_recruit_conditions', $values);
    // Also covers direct wp_publish_post / scheduled publication, which bypasses the data filter.
    if (in_array($post->post_status, array('publish', 'future'), true) && nagineko_recruit_issues(nagineko_recruit_conditions($id))) wp_update_post(array('ID'=>$id, 'post_status'=>'draft'));
}, 20, 2);
add_action('admin_notices', function () {
    $screen = get_current_screen();
    if (!$screen || $screen->base !== 'post' || !current_user_can('manage_options')) return;
    $post = get_post();
    if ($post && $post->post_name === 'recruit' && nagineko_recruit_issues(nagineko_recruit_conditions($post->ID))) echo '<div class="notice notice-warning"><p>求人は条件確認が完了するまで下書きとして扱います。下の「求人条件・公開前確認」を入力してください。</p></div>';
});
add_action('template_redirect', function () {
    if (!is_page('recruit')) return;
    nocache_headers();
    if (!nagineko_recruit_is_open() && !current_user_can('manage_options')) {
        global $wp_query;
        $wp_query->set_404(); status_header(404);
        wp_die('このページは現在公開されていません。', 'ページが見つかりません', array('response'=>404));
    }
});
add_filter('wp_robots', function ($robots) {
    if (is_page('recruit') && !nagineko_recruit_is_open()) $robots['noindex'] = true;
    return $robots;
});
add_action('wp_enqueue_scripts', function () {
    if (is_page('recruit')) wp_enqueue_style('nagineko-community', get_template_directory_uri() . '/assets/css/community.css', array('nagineko-style'), '1.1.0');
});
add_filter('document_title_parts', function ($title) {
    if (is_page('recruit')) { $title['title']='Webシステムエンジニア募集（アルバイト）'; $title['site']='なぎねこスタジオ'; unset($title['tagline']); }
    return $title;
}, 20);

function nagineko_recruit_technologies() { return array('Python','FastAPI','React','JavaScript / TypeScript','MySQL','AWS','Linux','Docker'); }
function nagineko_recruit_regions() { return explode(' ', '北海道 青森県 岩手県 宮城県 秋田県 山形県 福島県 茨城県 栃木県 群馬県 埼玉県 千葉県 東京都 神奈川県 新潟県 富山県 石川県 福井県 山梨県 長野県 岐阜県 静岡県 愛知県 三重県 滋賀県 京都府 大阪府 兵庫県 奈良県 和歌山県 鳥取県 島根県 岡山県 広島県 山口県 徳島県 香川県 愛媛県 高知県 福岡県 佐賀県 長崎県 熊本県 大分県 宮崎県 鹿児島県 沖縄県'); }
function nagineko_recruit_input() {
    $input = array('malformed'=>false);
    foreach (array('name','email','region','github','years','pr','agree','community_optin') as $key) $input[$key] = nagineko_community_value($key);
    foreach (array('name','email','region','github','years','pr','agree','community_optin') as $key) {
        if (isset($_POST[$key]) && !is_string($_POST[$key])) $input['malformed'] = true;
    }
    $input['name'] = sanitize_text_field($input['name']);
    $input['technologies'] = $_POST['technologies'] ?? array();
    if (is_array($input['technologies'])) $input['technologies'] = wp_unslash($input['technologies']);
    return $input;
}
function nagineko_recruit_validate($input) {
    if (!empty($input['malformed']) || $input['name'] === '' || mb_strlen($input['name']) > 80 || (!is_email($input['email']) || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) || strlen($input['email']) > 254 ||
        !preg_match('/^(?:[0-9]|[1-7][0-9]|80)(?:\.[0-9])?$/D', $input['years']) || (float)$input['years'] > 80 ||
        ($input['region'] !== '' && !in_array($input['region'], nagineko_recruit_regions(), true)) || mb_strlen($input['pr']) > 4000 || $input['agree'] !== '1' ||
        !in_array($input['community_optin'], array('', '1'), true) || !is_array($input['technologies']) || count($input['technologies']) > 8) return false;
    foreach ($input['technologies'] as $technology) if (!is_string($technology) || !in_array($technology, nagineko_recruit_technologies(), true)) return false;
    if ($input['github'] !== '') {
        $url = wp_parse_url($input['github']);
        if (strlen($input['github']) > 500 || !filter_var($input['github'], FILTER_VALIDATE_URL) || !$url || ($url['scheme'] ?? '') !== 'https' || strtolower($url['host'] ?? '') !== 'github.com' || isset($url['user']) || isset($url['pass']) || isset($url['port'])) return false;
    }
    return true;
}
add_action('init', function () {
    register_post_type('recruit_entry', array(
        'labels'=>array('name'=>'求人応募', 'singular_name'=>'求人応募', 'edit_item'=>'応募内容の確認'),
        'public'=>false, 'publicly_queryable'=>false, 'exclude_from_search'=>true, 'show_ui'=>true, 'show_in_rest'=>false,
        'rewrite'=>false, 'query_var'=>false, 'menu_icon'=>'dashicons-businessperson', 'supports'=>array(),
        'map_meta_cap'=>false, 'capabilities'=>nagineko_application_capabilities(),
    ));
});
add_action('add_meta_boxes_recruit_entry', function () {
    add_meta_box('recruit-details', '応募内容（管理者限定）', function ($post) {
        echo '<pre style="white-space:pre-wrap;overflow-wrap:anywhere">' . esc_html($post->post_content) . '</pre>';
        echo '<p>自社の直接雇用に関する選考にのみ利用してください。勉強会は案内を希望した応募者に限りご案内できます。参加の有無は採用選考と切り離してください。不要となった情報はゴミ箱からも完全に削除してください。</p>';
    }, 'recruit_entry');
});
function nagineko_recruit_redirect($status) {
    wp_safe_redirect(add_query_arg('application', $status, home_url('/recruit/')) . '#application', 303); exit;
}
function nagineko_handle_recruit() {
    if (!nagineko_recruit_is_open()) { wp_die('現在、求人応募は受け付けていません。', '応募受付停止', array('response'=>403)); }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') nagineko_recruit_redirect('error');
    if (!nagineko_application_attempt('recruit')) nagineko_recruit_redirect('limited');
    if (!wp_verify_nonce(nagineko_community_value('recruit_nonce'), 'nagineko_recruit')) nagineko_recruit_redirect('error');
    if (nagineko_community_value('website') !== '' || (isset($_POST['website']) && !is_string($_POST['website']))) nagineko_recruit_redirect('invalid');
    $input = nagineko_recruit_input();
    if (!nagineko_recruit_validate($input)) nagineko_recruit_redirect('invalid');
    $slot = nagineko_application_email_slot('recruit', $input['email']);
    if (!$slot) nagineko_recruit_redirect('limited');
    $body = sprintf("氏名: %s\nメール: %s\n居住地域: %s\nGitHub URL: %s\n開発経験年数: %s\n経験技術: %s\n個人情報取り扱いへの同意: あり\n無料勉強会の案内希望: %s\n受付日時: %s\n\n自己PR・制作実績:\n%s", $input['name'], $input['email'], $input['region'], $input['github'], $input['years'], implode(' / ', array_unique($input['technologies'])), $input['community_optin'] === '1' ? '希望する（任意・採用選考とは独立）' : '希望しない', current_time('mysql'), sanitize_textarea_field($input['pr']));
    $id = wp_insert_post(wp_slash(array('post_type'=>'recruit_entry', 'post_status'=>'private', 'post_title'=>$input['name'], 'post_content'=>$body)), true);
    if (is_wp_error($id) || !$id) { delete_option($slot); nagineko_recruit_redirect('error'); }
    $conditions = nagineko_recruit_conditions();
    wp_mail($conditions['recipient'], '【エンジニア採用】新しい応募', "管理画面の「求人応募」で内容をご確認ください。\n" . admin_url('post.php?post=' . $id . '&action=edit'));
    nagineko_recruit_redirect('sent');
}
add_action('admin_post_nopriv_nagineko_recruit', 'nagineko_handle_recruit');
add_action('admin_post_nagineko_recruit', 'nagineko_handle_recruit');
