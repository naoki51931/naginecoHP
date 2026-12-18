<?php
if (!defined('ABSPATH')) exit;
get_header();
$topics = array(
 array('⌘', 'LPIC Level 1（Version 5.0）', array('Linuxの基本コマンド', 'ファイル・ディレクトリ管理', 'パーミッション', 'ユーザー管理', 'パッケージ管理', 'シェルスクリプト', 'ネットワークとセキュリティ', '101試験・102試験の学習')),
 array('☁', 'AWS Certified Cloud Practitioner', array('クラウドの基本概念', 'AWSの主要サービス', 'EC2、S3、VPC、IAM', 'セキュリティと責任共有モデル', '料金体系とコスト管理', '資格試験に向けた知識共有')),
 array('>_', '実践学習', array('Linux仮想マシンの構築', 'SSHによるリモート接続', 'AWS EC2でのサーバー構築', 'Webサーバーの基本設定', 'トラブルシューティング')),
);
?>
<main id="main-content" class="community-page">
<section class="community-hero">
<p class="eyebrow">LEARN TOGETHER · LINUX &amp; AWS</p>
<h1>Linux・AWSを一緒に学ぶ<br class="community-break">仲間を募集しています！</h1>
<p class="community-lead">先生も生徒もいない、みんなで学び合うエンジニアコミュニティ。</p>
<p class="community-badges"><span>参加費無料</span><span>初心者歓迎</span><span>自分のペースで参加OK</span></p>
<a class="button primary" href="#application">参加を申し込む <span aria-hidden="true">→</span></a>
</section>
<section class="community-section" aria-labelledby="requirements"><p class="eyebrow">01 — JOIN US</p><h2 id="requirements">募集要項</h2>
<div class="community-grid two"><article class="community-card"><h3>参加対象</h3><ul><li>LinuxやAWSに興味がある方</li><li>エンジニアを目指している方</li><li>独学でIT技術を勉強している方</li><li>現役エンジニアで知識を共有したい方</li></ul></article>
<article class="community-card"><h3>参加条件</h3><ul><li>e-typingの腕試しスコア250以上</li><li>Linux・AWSの学習に興味があること</li><li>他の参加者を尊重できること</li></ul><p><strong>参加費：無料</strong><br>学習経験や資格の有無は問いません。勉強のノルマはなく、自分のペースで参加できます。</p></article></div></section>
<section class="community-section tinted" aria-labelledby="topics"><p class="eyebrow">02 — LEARNING</p><h2 id="topics">一緒に学ぶこと</h2><div class="community-grid">
<?php foreach ($topics as $topic) : ?><article class="community-card"><span class="community-icon" aria-hidden="true"><?php echo esc_html($topic[0]); ?></span><h3><?php echo esc_html($topic[1]); ?></h3><ul><?php foreach ($topic[2] as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ul></article><?php endforeach; ?>
</div><p class="community-note">※資格取得を保証するものではなく、参加者同士で自主的に学ぶコミュニティです。勉強会への参加は採用選考とは独立した任意の活動です。</p></section>
<section class="community-section" aria-labelledby="rules"><p class="eyebrow">03 — OUR RULES</p><h2 id="rules">コミュニティの方針</h2><ol class="community-rules"><li>全員が対等な立場で学ぶ</li><li>初心者の質問を歓迎する</li><li>知識を共有して教え合う</li><li>学習や発言を強制しない</li><li>営業・勧誘・迷惑行為は禁止</li><li>個人情報や会話を無断公開しない</li></ol></section>
<section class="community-section tinted" aria-labelledby="how"><p class="eyebrow">04 — GET STARTED</p><h2 id="how">参加までの流れ</h2><ol class="community-flow"><li>募集要項とグループルールを確認</li><li><a href="https://www.e-typing.ne.jp/" target="_blank" rel="noopener noreferrer">e-typing（別タブ）</a>でスコア250以上を確認</li><li>参加申し込み</li><li>LINEグループに参加</li></ol><p>申し込み内容を管理者が確認し、承認後にメールでLINEグループへの招待方法をご案内します。</p></section>
<section class="community-section community-application" id="application" aria-labelledby="application-title"><p class="eyebrow">05 — APPLICATION</p><h2 id="application-title">参加を申し込む</h2><p>スコアは自己申告です。証明画像の提出は不要です。</p>
<?php
$status = isset($_GET['application']) && is_string($_GET['application']) ? sanitize_key($_GET['application']) : '';
$messages = array('sent' => '参加申し込みを受け付けました。管理者が内容を確認し、承認後にメールでLINEグループへの招待方法をご案内します。', 'invalid' => '入力内容を確認してください。必須項目、スコア250以上、ルールへの同意が必要です。お手数ですが再入力してください。', 'error' => '申し込みを受け付けられませんでした。このページを再読み込みしてから、もう一度お試しください。', 'limited' => '短時間の連続申し込みを制限しています。すでに送信した場合は管理者からの案内をお待ちください。再送信が必要な場合は1時間ほど空けてお試しください。');
if (isset($messages[$status])) : ?><div class="community-message" role="<?php echo $status === 'sent' ? 'status' : 'alert'; ?>"><?php echo esc_html($messages[$status]); ?></div><?php endif; ?>
<?php if ($status !== 'sent') : ?>
<form class="community-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
<input type="hidden" name="action" value="nagineko_community">
<?php wp_nonce_field('nagineko_community', 'community_nonce'); ?>
<div class="community-trap" aria-hidden="true"><label>Website<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div>
<label for="community-nickname">ニックネーム <span>必須</span></label><input id="community-nickname" name="nickname" required maxlength="80" autocomplete="nickname">
<label for="community-email">連絡先メールアドレス <span>必須</span></label><input id="community-email" name="email" type="email" required maxlength="254" autocomplete="email">
<label for="community-score">e-typingスコア <span>必須</span></label><input id="community-score" name="score" type="number" min="250" max="999999" step="1" inputmode="numeric" required aria-describedby="score-help"><small id="score-help">腕試しのスコア250以上を入力してください（自己申告）。</small>
<label for="community-interest">興味のある分野</label><select id="community-interest" name="interest"><option value="Linux">Linux</option><option value="AWS">AWS</option><option value="両方" selected>両方</option></select>
<label for="community-introduction">自己紹介（任意・2,000文字以内）</label><textarea id="community-introduction" name="introduction" rows="5" maxlength="2000"></textarea>
<div class="community-privacy" id="community-privacy"><h3>個人情報の取り扱い</h3><p>入力いただいた情報は、なぎねこスタジオが参加申し込みの確認・審査、招待のご案内、コミュニティ運営に関する連絡のために利用します。管理者のみが確認できる場所で管理し、本人の同意なく公開・第三者提供はしません（法令に基づく場合を除きます）。利用目的に必要な期間に限り保管し、不要になった情報は削除します。確認・削除のご希望は<a href="<?php echo esc_url(home_url('/#contact')); ?>">お問い合わせ</a>からご連絡ください。</p><p>LINE参加後は、プロフィールなどが他の参加者に表示されることを確認のうえご参加ください。</p></div>
<label class="community-consent"><input type="checkbox" name="agree" value="1" required><span><a href="#rules">グループルール</a>と個人情報の取り扱いに同意します（必須）</span></label>
<button class="button primary" type="submit">参加を申し込む <span aria-hidden="true">→</span></button>
</form><?php endif; ?>
</section></main>
<?php get_footer(); ?>
