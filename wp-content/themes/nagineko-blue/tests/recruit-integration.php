<?php
// CLI only, isolated review installation only; never run against production.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$_SERVER['HTTP_HOST'] = '127.0.0.1:18080';
require '/var/www/html/wp-load.php';
if (get_option('home') !== 'http://127.0.0.1:18080' || !is_file(WPMU_PLUGIN_DIR . '/review-only.php')) throw new Exception('Isolated review installation required');
$action = $argv[1] ?? 'test';
$admin = get_user_by('login', 'review_admin');
wp_set_current_user($admin->ID);
$page = get_page_by_path('recruit');
function review_assert($condition, $message) { if (!$condition) throw new Exception($message); }
function review_conditions() {
    $values = array_fill_keys(array_keys(nagineko_recruit_fields()), '検証用条件');
    $values['recipient'] = 'recruit@example.invalid';
    $values['wage_min'] = '1500'; $values['wage_max'] = '2500'; $values['minimum_wage'] = '1400';
    $values['wage_source'] = 'https://www.mhlw.go.jp/'; $values['wage_checked'] = current_time('Y-m-d'); $values['verified'] = '1';
    return $values;
}
function review_clear() {
    global $wpdb;
    foreach ($wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'nagineko\\_limit\\_%'") as $key) { delete_option($key); wp_clear_scheduled_hook('nagineko_expire_application_slot', array($key)); }
    foreach (get_posts(array('post_type'=>array('recruit_entry','community_entry'),'post_status'=>'any','numberposts'=>-1)) as $entry) wp_delete_post($entry->ID, true);
    delete_option('review_last_mail'); delete_option('review_mail_fails'); delete_option('review_save_fails');
}
if ($action === 'clear') { review_clear(); echo "cleared\n"; exit; }
if ($action === 'open') {
    update_post_meta($page->ID, '_nagineko_recruit_conditions', review_conditions());
    wp_update_post(array('ID'=>$page->ID,'post_status'=>'publish'));
    review_assert(nagineko_recruit_is_open(), 'Open fixture'); echo "open\n"; exit;
}
if ($action === 'draft') {
    wp_update_post(array('ID'=>$page->ID,'post_status'=>'draft'));
    delete_post_meta($page->ID, '_nagineko_recruit_conditions');
    review_clear(); echo "draft\n"; exit;
}
if ($action === 'save-fail') { update_option('review_save_fails',1); echo "save failure enabled\n"; exit; }
if ($action === 'save-ok') { delete_option('review_save_fails'); echo "save enabled\n"; exit; }
if ($action === 'mail-fail') { update_option('review_mail_fails',1); echo "mail failure enabled\n"; exit; }
if ($action === 'cookie') { echo wp_json_encode(array(array('name'=>LOGGED_IN_COOKIE,'value'=>wp_generate_auth_cookie($admin->ID,time()+HOUR_IN_SECONDS,'logged_in')),array('name'=>AUTH_COOKIE,'value'=>wp_generate_auth_cookie($admin->ID,time()+HOUR_IN_SECONDS,'auth')))); exit; }
if ($action === 'stats') {
    $entries = array();
    foreach(get_posts(array('post_type'=>array('recruit_entry','community_entry'), 'post_status'=>'private', 'numberposts'=>-1)) as $entry) $entries[] = array('id'=>$entry->ID,'type'=>$entry->post_type,'title'=>$entry->post_title,'content'=>$entry->post_content);
    echo wp_json_encode(array('entries'=>$entries, 'mail'=>get_option('review_last_mail'), 'page_id'=>$page->ID, 'cookie_name'=>LOGGED_IN_COOKIE)); exit;
}
review_clear();
$input = array('name'=>'検証ユーザー','email'=>'test@example.invalid','region'=>'','github'=>'','years'=>'0','pr'=>'','agree'=>'1','community_optin'=>'','technologies'=>array());
review_assert(nagineko_recruit_validate($input), 'Minimal input');
$cases = array(array('name','',false), array('name',str_repeat('あ',81),false), array('email',"bad\n@example.com",false), array('region','京都市',false), array('region','京都府',true), array('years','0.5',true), array('years','-1',false), array('years','1e2',false), array('years','81',false), array('agree','',false), array('github','javascript:alert(1)',false), array('github','https://github.com.evil.example/u',false), array('github','https://evil@github.com/u',false), array('github','https://github.com/test/repo',true), array('technologies',array(array('Python')),false), array('technologies','Python',false), array('technologies',array('Python','React'),true), array('technologies',array('unknown'),false), array('pr',str_repeat('あ',4001),false), array('community_optin','0',false), array('community_optin','1',true));
foreach($cases as $case) { $candidate=$input; $candidate[$case[0]]=$case[1]; review_assert((bool)nagineko_recruit_validate($candidate)===$case[2], 'Validation '.$case[0]); }
$_POST = $input; $_POST['github'] = array('malformed');
review_assert(!nagineko_recruit_validate(nagineko_recruit_input()), 'Malformed optional scalar'); $_POST=array();
review_assert(!nagineko_recruit_issues(review_conditions()), 'Complete conditions');
foreach(array_keys(nagineko_recruit_fields()) as $key) { $values=review_conditions(); $values[$key]=''; review_assert((bool)nagineko_recruit_issues($values), 'Required '.$key); }
foreach(array(array('location','未確定'),array('hours','応相談'),array('wage_min','1180'),array('wage_max','1000'),array('verified',''),array('wage_checked','2099-01-01'),array('wage_checked','2026-02-30'),array('wage_source','javascript:bad')) as $case) { $values=review_conditions(); $values[$case[0]]=$case[1]; review_assert((bool)nagineko_recruit_issues($values), 'Condition '.$case[0]); }
delete_post_meta($page->ID, '_nagineko_recruit_conditions');
wp_update_post(array('ID'=>$page->ID,'post_status'=>'publish'));
review_assert(get_post_status($page->ID)==='draft', 'Incomplete publish blocked');
wp_publish_post($page->ID);
review_assert(get_post_status($page->ID)==='draft', 'Direct publish blocked');
update_post_meta($page->ID, '_nagineko_recruit_conditions', review_conditions());
wp_update_post(array('ID'=>$page->ID,'post_status'=>'publish'));
review_assert(nagineko_recruit_is_open(), 'Complete publish');
// Same-request editing uses the submitted values, not stale saved conditions.
$values=review_conditions(); $values['wage_min']='1180';
$_POST=array('recruit_conditions_nonce'=>wp_create_nonce('nagineko_recruit_conditions'),'recruit_conditions'=>$values);
wp_update_post(array('ID'=>$page->ID,'post_status'=>'publish'));
review_assert(get_post_status($page->ID)==='draft', 'Unsafe edit unpublishes'); $_POST=array();
foreach(array('recruit_entry','community_entry') as $type) {
 $object=get_post_type_object($type);
 review_assert(!$object->public && !$object->publicly_queryable && !$object->show_in_rest, 'Private '.$type);
 foreach(array('subscriber','contributor','author','editor') as $role) review_assert(!get_role($role)->has_cap($object->cap->edit_posts), 'Role '.$role);
}
review_assert((bool)nagineko_application_slot('test','test',600,1), 'First slot');
review_assert(!nagineko_application_slot('test','test',600,1), 'Duplicate slot');
review_clear(); delete_post_meta($page->ID, '_nagineko_recruit_conditions');
echo "PASS: 23 applicant validation cases, 27 conditions checks, publish/direct publish/unsafe edit gates, private types and roles, atomic rate limit. Final state: draft.\n";
