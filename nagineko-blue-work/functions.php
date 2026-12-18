<?php
if (!defined('ABSPATH')) { exit; }
require_once get_template_directory() . '/inc/applications.php';
require_once get_template_directory() . '/inc/apps.php';
require_once get_template_directory() . '/inc/community.php';
require_once get_template_directory() . '/inc/recruit.php';
function nagineko_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 84,
        'width'       => 320,
        'flex-height' => true,
        'flex-width'  => true,
        'unlink-homepage-logo' => false,
    ));
    add_theme_support('html5', array('style', 'script'));
}
add_action('after_setup_theme', 'nagineko_setup');
function nagineko_assets() {
    $v = wp_get_theme()->get('Version');
    wp_enqueue_style('nagineko-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Noto+Sans+JP:wght@400;500;600;700&display=swap', array(), null);
    wp_enqueue_style('nagineko-style', get_stylesheet_uri(), array('nagineko-fonts'), $v);
    wp_enqueue_script('nagineko-main', get_template_directory_uri() . '/assets/js/main.js', array(), $v, true);
    if (function_exists('nagineko_is_apps_page') && nagineko_is_apps_page()) {
        wp_enqueue_style('nagineko-apps', get_template_directory_uri() . '/assets/css/apps.css', array('nagineko-style'), $v);
        wp_enqueue_script('nagineko-apps', get_template_directory_uri() . '/assets/js/apps.js', array(), $v, true);
    }
    if (is_page('dnms-dnms-world') || is_single('dnms-chatroom-guide')) {
        wp_enqueue_style('nagineko-dnms', get_template_directory_uri() . '/assets/css/dnms.css', array('nagineko-style'), $v);
    }
}
add_action('wp_enqueue_scripts', 'nagineko_assets');
function nagineko_configure_mailer($phpmailer) {
    $phpmailer->isSMTP();
    $phpmailer->Host = '172.18.0.1';
    $phpmailer->Helo = 'nagi-neco.com';
    $phpmailer->Port = 25;
    $phpmailer->SMTPAuth = false;
    $phpmailer->SMTPSecure = '';
    $phpmailer->SMTPAutoTLS = false;
    $phpmailer->setFrom('info@nagi-neco.com', 'なぎねこスタジオ', false);
}
add_action('phpmailer_init', 'nagineko_configure_mailer');
function nagineko_contact_url($status) { return add_query_arg('contact', $status, home_url('/#contact-form')); }
function nagineko_handle_contact() {
    if (!isset($_POST['nagineko_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nagineko_nonce'])), 'nagineko_contact')) { wp_safe_redirect(nagineko_contact_url('error')); exit; }
    if (!empty($_POST['website'])) { wp_safe_redirect(nagineko_contact_url('sent')); exit; }
    $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $company = isset($_POST['company']) ? sanitize_text_field(wp_unslash($_POST['company'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
    if ($name === '' || !is_email($email) || $message === '') { wp_safe_redirect(nagineko_contact_url('invalid')); exit; }
    $subject = sprintf('【サイトお問い合わせ】%s 様', $name);
    $body = "お名前: {$name}\n会社名: {$company}\nメール: {$email}\n\nお問い合わせ内容:\n{$message}";
    $headers = array('Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>');
    $sent = wp_mail(get_option('admin_email'), $subject, $body, $headers);
    wp_safe_redirect(nagineko_contact_url($sent ? 'sent' : 'error')); exit;
}
add_action('admin_post_nopriv_nagineko_contact', 'nagineko_handle_contact');
add_action('admin_post_nagineko_contact', 'nagineko_handle_contact');

/** SEO metadata supplied by the theme when no SEO plugin is installed. */
function nagineko_seo_description() {
    if (is_page('dnms-dnms-world')) return 'DNMS、DNMS-World、DNMS ChatRoomの研究開発紹介。人格・記憶・自律会話を扱う各プロジェクトの特徴、起動リンク、GitHubを掲載しています。';
    if (is_single('dnms-chatroom-guide')) return 'DNMS ChatRoomの使い方。OpenRouter設定、AIモデル選択、会話、グループチャット、記憶、ドリーミング、音声機能、外部サービス連携を画像付きで解説します。';
    if (is_page('recruit')) return 'なぎねこスタジオのWebシステムエンジニア採用情報。AWS・FastAPI・React・MySQLを使う自社開発・受託開発。アルバイト・パートの直接雇用で、個人開発経験も評価します。';
    if (is_page('community')) return 'Linux・AWSを一緒に学ぶ仲間を募集しています。参加費無料・初心者歓迎。LPIC Level 1やAWS Cloud Practitionerを、自分のペースで学ぶLINEコミュニティです。';
    if (is_singular('portfolio') && get_the_excerpt()) return wp_strip_all_tags(get_the_excerpt());
    if (is_post_type_archive('portfolio')) return 'なぎねこスタジオの開発実績。制作したシステムの画面や機能をご紹介します。個人事業主向けの予約受付・顧客管理・売上集計など、小さなシステム制作のご相談も承ります。';
    return '個人事業主・フリーランス向けの簡易システム制作なら、京都市上京区のなぎねこスタジオ。予約受付・顧客管理・売上集計を、必要な機能に絞って制作。簡易ツール5万円〜（税別）。ご相談・お見積もり無料。';
}
function nagineko_document_title_parts($title) {
    if (is_front_page()) {
        $title['title'] = '個人事業主向けの簡易システム制作';
        $title['tagline'] = 'なぎねこスタジオ';
    } elseif (is_post_type_archive('portfolio')) {
        $title['title'] = '開発実績・個人事業主向けシステム制作';
        $title['site'] = 'なぎねこスタジオ';
        unset($title['tagline']);
    }
    return $title;
}
add_filter('document_title_parts', 'nagineko_document_title_parts');
function nagineko_title_separator() { return '｜'; }
add_filter('document_title_separator', 'nagineko_title_separator');
function nagineko_canonical_url() {
    if (is_front_page()) return home_url('/');
    if (is_post_type_archive('portfolio')) return get_post_type_archive_link('portfolio');
    if (is_singular()) return get_permalink();
    return '';
}
function nagineko_seo_head() {
    if (is_admin() || is_feed()) return;
    $description = nagineko_seo_description();
    $canonical = nagineko_canonical_url();
    $image = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url(get_queried_object_id(), 'full') : get_template_directory_uri() . '/assets/images/services/web.webp';
    echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
    if ($canonical) echo '<link rel="canonical" href="' . esc_url($canonical) . '">' . "\n";
    echo '<meta property="og:locale" content="ja_JP">' . "\n";
    echo '<meta property="og:type" content="' . (is_singular('portfolio') ? 'article' : 'website') . '">' . "\n";
    echo '<meta property="og:site_name" content="なぎねこスタジオ">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    if ($canonical) echo '<meta property="og:url" content="' . esc_url($canonical) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
    if (is_front_page()) {
        $schema = array(
            '@context' => 'https://schema.org', '@type' => 'ProfessionalService',
            '@id' => home_url('/#organization'), 'name' => 'なぎねこスタジオ',
            'url' => home_url('/'), 'description' => $description, 'email' => 'info@nagi-neco.com',
            'areaServed' => array('@type' => 'AdministrativeArea', 'name' => '京都府京都市上京区'),
            'knowsAbout' => array('個人事業主向けシステム制作', '予約受付・顧客管理', '売上集計', '業務効率化'),
            'hasOfferCatalog' => array(
                '@type' => 'OfferCatalog', 'name' => '個人事業主向けの簡易システム制作',
                'itemListElement' => array(
                    array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => '簡易ツール', 'description' => '転記・集計など、ひとつの定型作業を効率化。制作費5万〜10万円（税別）の目安。')),
                    array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => '予約受付・顧客管理', 'description' => '予約受付フォームと一覧、または簡易顧客台帳。制作費10万〜20万円（税別）の目安。')),
                    array('@type' => 'Offer', 'itemOffered' => array('@type' => 'Service', 'name' => '小規模システム', 'description' => '管理者1名向け、1業務の登録・編集・一覧。制作費20万〜35万円（税別）の目安。')),
                ),
            ),
        );
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
    }
}
remove_action('wp_head', 'rel_canonical');
add_action('wp_head', 'nagineko_seo_head', 1);
function nagineko_search_robots($robots) {
    if (is_search() || is_404()) { $robots['noindex'] = true; $robots['follow'] = true; }
    return $robots;
}
add_filter('wp_robots', 'nagineko_search_robots');


function nagineko_robots_txt($output, $public) {
    if (!$public) {
        return "User-agent: *\nDisallow: /\n";
    }

    $rules = array(
        "User-agent: *",
        "Disallow: /wp-admin/",
        "Allow: /wp-admin/admin-ajax.php",
        "Disallow: /wp-login.php",
        "Disallow: /wp-register.php",
        "Disallow: /xmlrpc.php",
        "Disallow: /?s=",
        "Disallow: /search/",
        "Disallow: /trackback/",
        "",
        "Sitemap: " . home_url("/wp-sitemap.xml"),
    );

    return implode("\n", $rules) . "\n";
}
add_filter("robots_txt", "nagineko_robots_txt", 10, 2);

/** 管理画面から更新できる開発実績。 */
function nagineko_register_portfolio_post_type() {
    register_post_type('portfolio', array(
        'labels' => array('name'=>'開発実績','singular_name'=>'開発実績','add_new'=>'新規追加','add_new_item'=>'開発実績を追加','edit_item'=>'開発実績を編集','menu_name'=>'開発実績'),
        'public'=>true, 'has_archive'=>true, 'rewrite'=>array('slug'=>'portfolio','with_front'=>false),
        'menu_icon'=>'dashicons-portfolio', 'show_in_rest'=>true,
        'supports'=>array('title','editor','thumbnail','page-attributes'),
    ));
}
add_action('init', 'nagineko_register_portfolio_post_type');
function nagineko_portfolio_meta_fields() {
    return array('_nagineko_technologies'=>array('使用技術','1行に1項目入力してください。'),'_nagineko_features'=>array('主な機能','1行に1項目入力してください。'),'_nagineko_scope'=>array('担当範囲','1行に1項目入力してください。'),'_nagineko_highlights'=>array('工夫した点','1行に1項目入力してください。'));
}
function nagineko_add_portfolio_meta_boxes() {
    add_meta_box('nagineko-portfolio-details','実績の詳細','nagineko_portfolio_details_meta_box','portfolio','normal','high');
    add_meta_box('nagineko-portfolio-links','関連リンク','nagineko_portfolio_links_meta_box','portfolio','normal');
    add_meta_box('nagineko-portfolio-gallery','追加スクリーンショット','nagineko_portfolio_gallery_meta_box','portfolio','normal');
}
add_action('add_meta_boxes','nagineko_add_portfolio_meta_boxes');
function nagineko_portfolio_details_meta_box($post) {
    wp_nonce_field('nagineko_save_portfolio','nagineko_portfolio_nonce');
    foreach (nagineko_portfolio_meta_fields() as $key=>$field) printf('<p><label for="%1$s"><strong>%2$s</strong></label><br><textarea class="widefat" rows="5" id="%1$s" name="%1$s">%3$s</textarea><span class="description">%4$s</span></p>',esc_attr($key),esc_html($field[0]),esc_textarea(get_post_meta($post->ID,$key,true)),esc_html($field[1]));
}
function nagineko_portfolio_links_meta_box($post) {
    foreach (array('_nagineko_github_url'=>'GitHub URL','_nagineko_demo_url'=>'デモURL') as $key=>$label) printf('<p><label for="%1$s"><strong>%2$s</strong></label><input class="widefat" type="url" id="%1$s" name="%1$s" value="%3$s" placeholder="https://"></p>',esc_attr($key),esc_html($label),esc_attr(get_post_meta($post->ID,$key,true)));
    echo '<p class="description">未入力のリンクはサイト側に表示されません。</p>';
}
function nagineko_portfolio_gallery_meta_box($post) {
    $ids=array_filter(array_map('absint',explode(',',(string)get_post_meta($post->ID,'_nagineko_gallery_ids',true))));
    echo '<div id="nagineko-gallery-preview" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:12px">'; foreach($ids as $id) echo wp_get_attachment_image($id,'thumbnail',false,array('style'=>'width:100px;height:75px;object-fit:cover')); echo '</div>';
    printf('<input type="hidden" id="_nagineko_gallery_ids" name="_nagineko_gallery_ids" value="%s">',esc_attr(implode(',',$ids)));
    echo '<button type="button" class="button" id="nagineko-gallery-select">画像を選択</button> <button type="button" class="button" id="nagineko-gallery-clear">選択を解除</button>';
}
function nagineko_save_portfolio_meta($post_id) {
    if(!isset($_POST['nagineko_portfolio_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nagineko_portfolio_nonce'])),'nagineko_save_portfolio')||(defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE)||!current_user_can('edit_post',$post_id)) return;
    foreach(array_keys(nagineko_portfolio_meta_fields()) as $key) update_post_meta($post_id,$key,isset($_POST[$key])?sanitize_textarea_field(wp_unslash($_POST[$key])):'');
    foreach(array('_nagineko_github_url','_nagineko_demo_url') as $key) update_post_meta($post_id,$key,isset($_POST[$key])?esc_url_raw(wp_unslash($_POST[$key])):'');
    $gallery=isset($_POST['_nagineko_gallery_ids'])?wp_unslash($_POST['_nagineko_gallery_ids']):''; update_post_meta($post_id,'_nagineko_gallery_ids',implode(',',array_filter(array_map('absint',explode(',',$gallery)))));
}
add_action('save_post_portfolio','nagineko_save_portfolio_meta');
function nagineko_portfolio_admin_assets($hook) { global $post_type; if(($hook==='post.php'||$hook==='post-new.php')&&$post_type==='portfolio'){wp_enqueue_media();wp_enqueue_script('nagineko-portfolio-admin',get_template_directory_uri().'/assets/js/portfolio-admin.js',array('jquery'),wp_get_theme()->get('Version'),true);} }
add_action('admin_enqueue_scripts','nagineko_portfolio_admin_assets');
function nagineko_portfolio_lines($post_id,$key) { return array_values(array_filter(array_map('trim',preg_split('/\r\n|\r|\n/',(string)get_post_meta($post_id,$key,true))))); }
function nagineko_portfolio_archive_order($query) { if(!is_admin()&&$query->is_main_query()&&$query->is_post_type_archive('portfolio')){$query->set('posts_per_page',-1);$query->set('orderby',array('menu_order'=>'ASC','date'=>'DESC'));} }
add_action('pre_get_posts','nagineko_portfolio_archive_order');
function nagineko_portfolio_columns($columns){$columns['menu_order']='表示順';return $columns;} add_filter('manage_portfolio_posts_columns','nagineko_portfolio_columns');
function nagineko_portfolio_column_value($column,$post_id){if($column==='menu_order')echo esc_html((string)get_post_field('menu_order',$post_id));} add_action('manage_portfolio_posts_custom_column','nagineko_portfolio_column_value',10,2);
