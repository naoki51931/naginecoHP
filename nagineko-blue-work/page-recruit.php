<?php
if (!defined('ABSPATH')) exit;
get_header();
$conditions = nagineko_recruit_conditions(get_queried_object_id());
$open = nagineko_recruit_is_open();
$stacks = array('FastAPI'=>'Pythonで使いやすいREST APIをつくる。', 'React'=>'業務に寄り添うWebフロントエンドをつくる。', 'MySQL'=>'データベースの設計から管理まで。', 'AWS / Linux'=>'EC2などのインフラ構築とサーバー運用。');
$rows = array('事業者'=>'なぎねこスタジオ', '職種'=>'Webシステムエンジニア', '雇用形態'=>'アルバイト・パート（直接雇用）', '時給'=>number_format((int)$conditions['wage_min']) . '円〜' . number_format((int)$conditions['wage_max']) . '円' . ($open ? '' : '（案・未公開）'), '学歴'=>'不問', '資格'=>'不問', '実務経験'=>'個人開発経験も評価');
foreach (nagineko_recruit_fields() as $key=>$label) {
    if (in_array($key, array('recipient','wage_min','wage_max','minimum_wage','wage_area','wage_source','wage_checked'), true)) continue;
    $rows[$label] = $conditions[$key] !== '' ? $conditions[$key] : '未確定（公開前に設定）';
}
?>
<main id="main-content" class="community-page recruit-page">
<section class="community-hero"><p class="eyebrow">CAREERS · NAGINEKO STUDIO</p>
<?php if (!$open) : ?><div class="community-message" role="status">管理者用プレビューです。求人は下書きで、応募は受け付けていません。雇用条件と適用最低賃金の確認後に公開してください。</div><?php endif; ?>
<h1>Webシステムエンジニア募集<span class="recruit-subtitle">（アルバイト）</span></h1>
<p class="community-lead">AWS・FastAPI・React・MySQLを活用したWebシステム開発に携わるエンジニアを募集しています。</p>
<p class="community-badges"><span>直接雇用</span><span>学歴・資格不問</span><span>個人開発経験も評価</span></p>
<a class="button primary" href="#application">応募フォームへ <span aria-hidden="true">→</span></a>
</section>
<section class="community-section" aria-labelledby="recruit-stack"><p class="eyebrow">01 — TECHNOLOGY</p><h2 id="recruit-stack">小さなシステムを、使える形に。</h2><div class="community-grid two">
<?php foreach ($stacks as $name=>$text) : ?><article class="community-card"><h3><?php echo esc_html($name); ?></h3><p><?php echo esc_html($text); ?></p></article><?php endforeach; ?>
</div></section>
<section class="community-section tinted" aria-labelledby="recruit-conditions"><p class="eyebrow">02 — POSITION</p><h2 id="recruit-conditions">募集要項</h2><table class="recruit-table"><caption class="screen-reader-text">Webシステムエンジニアの雇用条件</caption><tbody>
<?php foreach ($rows as $label=>$value) : ?><tr><th scope="row"><?php echo esc_html($label); ?></th><td><?php echo nl2br(esc_html($value)); ?></td></tr><?php endforeach; ?>
</tbody></table><p>なぎねこスタジオが直接雇用する求人です。他社への人材紹介・労働者派遣を行う募集ではありません。</p></section>
<section class="community-section" aria-labelledby="recruit-work"><p class="eyebrow">03 — WORK &amp; SKILLS</p><h2 id="recruit-work">仕事内容・求めるスキル</h2><div class="community-grid">
<article class="community-card"><h3>仕事内容</h3><ul><li>Python / FastAPIによるREST API開発</li><li>ReactによるWebフロントエンド開発</li><li>MySQLのデータベース設計・管理</li><li>AWS EC2などのインフラ構築</li><li>Linuxサーバーの設定・運用</li><li>GitHubを利用したチーム開発</li><li>テスト・デバッグ・不具合修正</li><li>既存Webアプリケーションの機能追加</li><li>自社開発および受託開発</li></ul></article>
<article class="community-card"><h3>必須スキル</h3><ul><li>Python、JavaScript、SQLの基礎知識</li><li>Gitの基本操作</li><li>Webアプリケーションの基本的な仕組みの理解</li><li>チームでのコミュニケーション能力</li></ul></article>
<article class="community-card"><h3>歓迎スキル</h3><ul><li>FastAPIでの開発経験</li><li>Reactでの開発経験</li><li>AWS EC2、S3、IAMの使用経験</li><li>MySQLでのデータベース設計</li><li>Linuxサーバー運用経験</li><li>Dockerの使用経験</li><li>GitHubで公開できる制作実績</li></ul></article>
</div></section>
<section class="community-section tinted" aria-labelledby="recruit-process"><p class="eyebrow">04 — PROCESS</p><h2 id="recruit-process">選考の流れ</h2><ol class="community-flow recruit-flow"><li>応募フォーム送信</li><li>書類・制作実績確認</li><li>オンライン面談</li><li>技術確認</li><li>採用可否の連絡</li></ol><p>採用条件に満たない場合も、ご希望のある方に限り<a href="<?php echo esc_url(home_url('/community/')); ?>">無料のLinux・AWS勉強会</a>をご案内します。勉強会への参加は採用選考とは独立した任意の活動です。</p></section>
<section class="community-section community-application" id="application" aria-labelledby="recruit-application"><p class="eyebrow">05 — APPLICATION</p><h2 id="recruit-application">求人に応募する</h2>
<?php
$status = isset($_GET['application']) && is_string($_GET['application']) ? sanitize_key($_GET['application']) : '';
$messages = array('sent'=>'応募を受け付けました。管理者が内容を確認し、メールで選考についてご連絡します。', 'invalid'=>'入力内容をご確認ください。必須項目と同意、メール・GitHub URL・経験年数の形式を確認して再入力してください。', 'error'=>'応募を受け付けられませんでした。ページを再読み込みして、もう一度お試しください。', 'limited'=>'短時間の連続送信を制限しています。送信済みの場合はご連絡をお待ちください。再送信が必要な場合は1時間ほど空けてお試しください。');
if ($open && isset($messages[$status])) : ?><div class="community-message" role="<?php echo $status === 'sent' ? 'status' : 'alert'; ?>"><?php echo esc_html($messages[$status]); ?></div><?php endif; ?>
<?php if (!$open || $status !== 'sent') : ?>
<?php if (!$open) : ?><p>下書きプレビューのため送信できません。以下は公開時のフォームです。</p><?php endif; ?>
<form class="community-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
<input type="hidden" name="action" value="nagineko_recruit"><?php wp_nonce_field('nagineko_recruit', 'recruit_nonce'); ?>
<div class="community-trap" aria-hidden="true"><label>Website<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
<label for="recruit-name">氏名 <span>必須</span></label><input id="recruit-name" name="name" required maxlength="80" autocomplete="name">
<label for="recruit-email">メールアドレス <span>必須</span></label><input id="recruit-email" name="email" type="email" required maxlength="254" autocomplete="email">
<label for="recruit-region">居住地域（任意・都道府県まで）</label><select id="recruit-region" name="region" autocomplete="address-level1"><option value="">選択しない</option><?php foreach (nagineko_recruit_regions() as $region) : ?><option value="<?php echo esc_attr($region); ?>"><?php echo esc_html($region); ?></option><?php endforeach; ?></select>
<label for="recruit-github">GitHub URL（任意）</label><input id="recruit-github" name="github" type="url" maxlength="500" placeholder="https://github.com/username" aria-describedby="github-help"><small id="github-help">https://github.com/ から始まるプロフィールや制作実績のURLを入力してください。</small>
<label for="recruit-years">開発経験年数 <span>必須</span></label><input id="recruit-years" name="years" type="number" min="0" max="80" step="0.1" required inputmode="decimal" aria-describedby="years-help"><small id="years-help">個人開発も含めて入力できます。1年未満は0または小数で入力してください。</small>
<fieldset class="recruit-technologies"><legend>経験技術（複数選択・任意）</legend><?php foreach (nagineko_recruit_technologies() as $technology) : ?><label><input type="checkbox" name="technologies[]" value="<?php echo esc_attr($technology); ?>"><span><?php echo esc_html($technology); ?></span></label><?php endforeach; ?></fieldset>
<label for="recruit-pr">自己PR・制作実績（任意・4,000文字以内）</label><textarea id="recruit-pr" name="pr" rows="6" maxlength="4000"></textarea>
<div class="community-privacy"><h3>個人情報の取り扱い</h3><p>入力情報は、なぎねこスタジオが自社の直接雇用に関する採用選考・応募への連絡のために利用します。勉強会のご案内は、下の任意項目で希望された方に限ります。管理者のみが確認できる場所で管理し、本人の同意なく第三者へ提供・公開しません（法令に基づく場合を除きます）。必要な期間に限り保管し、不要となった情報は削除します。確認・削除のご希望は<a href="<?php echo esc_url(home_url('/#contact')); ?>">お問い合わせ</a>からご連絡ください。</p></div>
<label class="community-consent"><input name="community_optin" type="checkbox" value="1"><span>採用条件に満たない場合、無料LINE勉強会の案内を希望します（任意）。参加は選考とは独立しており、強制されません。</span></label>
<label class="community-consent"><input name="agree" type="checkbox" value="1" required><span>個人情報の取り扱いに同意します（必須）</span></label>
<button class="button primary" type="submit" <?php disabled(!$open); ?>>応募する <span aria-hidden="true">→</span></button>
</form><?php endif; ?>
</section></main><?php get_footer(); ?>
