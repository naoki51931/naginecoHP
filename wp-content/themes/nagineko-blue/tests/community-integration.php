<?php
// Run only with: php community-integration.php /path/to/wp-load.php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require $argv[1];
if (get_option('home') !== 'http://127.0.0.1:18080' || !is_file(WPMU_PLUGIN_DIR . '/review-only.php')) throw new Exception('Isolated review installation required');
$base = array('nickname'=>'検証専用 community integration','email'=>'community-test@example.invalid','score'=>'250','interest'=>'両方','introduction'=>"引用 ' と <script>alert(1)</script>",'agree'=>'1');
foreach (array(array('score','249',false),array('score','250',true),array('score','250.5',false),array('score','1e3',false),array('nickname','',false),array('email','invalid',false),array('agree','0',false),array('interest','other',false),array('introduction',str_repeat('あ',2001),false)) as $case) {
    $input=$base; $input[$case[0]]=$case[1];
    if ((bool)nagineko_community_validate($input) !== $case[2]) throw new Exception('Validation: '.$case[0]);
}
$_POST=array('nickname'=>array('invalid'));
if(nagineko_community_value('nickname')!=='') throw new Exception('Array input');
$type=get_post_type_object('community_entry');
if($type->public || $type->publicly_queryable || $type->show_in_rest || $type->cap->edit_posts!=='manage_options') throw new Exception('Privacy');
// Prevent actual notification delivery; remove only the test's records and rate keys.
add_filter('pre_wp_mail', '__return_true');
$_SERVER['REQUEST_METHOD']='POST'; $_SERVER['REMOTE_ADDR']='community-integration-test';
$_POST=wp_slash($base + array('community_nonce'=>wp_create_nonce('nagineko_community')));
register_shutdown_function(function () {
    $entries=get_posts(array('post_type'=>'community_entry','post_status'=>'private','title'=>'検証専用 community integration','numberposts'=>-1));
    $valid=count($entries)===1 && strpos($entries[0]->post_content,'community-test@example.invalid')!==false && strpos($entries[0]->post_content,'<script>')===false;
    foreach($entries as $entry) wp_delete_post($entry->ID,true);
    global $wpdb;
    foreach ($wpdb->get_col("SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'nagineko\\_limit\\_%'") as $key) { delete_option($key); wp_clear_scheduled_hook('nagineko_expire_application_slot', array($key)); }
    if(!$valid) { fwrite(STDERR,"FAIL: persistence\n"); exit(1); }
    echo "PASS: validation (10), private admin-only type, handler persistence and sanitization. Test data removed; no email sent.\n";
});
nagineko_handle_community();
