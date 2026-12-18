<?php
if (!defined('ABSPATH')) exit;
$data = nagineko_apps_data();
$apps = is_wp_error($data) ? array() : array_values(array_filter($data['apps'], function ($app) { return !empty($app['visible']); }));
$os_order = array('Android'=>1,'iPhone'=>2,'Windows'=>2,'macOS'=>3,'Linux'=>4);
get_header();
?>
<main class="apps-page" id="main-content">
  <section class="apps-hero">
    <p class="section-no">APPLICATIONS</p>
    <h1>アプリダウンロード</h1>
    <p>なぎねこスタジオが開発・公開しているアプリケーションをご紹介します。</p>
  </section>
  <section class="apps-content" aria-labelledby="apps-list-title">
    <div class="apps-toolbar">
      <h2 id="apps-list-title">公開中のアプリ</h2>
      <div class="apps-filters" role="group" aria-label="対応OSで絞り込む">
        <?php foreach (array('すべて','Android','iPhone','Windows','macOS','Linux') as $index=>$os) : ?>
          <button type="button" data-os="<?php echo esc_attr($os); ?>" aria-pressed="<?php echo $index===0?'true':'false'; ?>"><?php echo esc_html($os); ?></button>
        <?php endforeach; ?>
      </div>
    </div>
    <?php if (is_wp_error($data)) : ?>
      <div class="apps-notice error" role="alert"><h2>アプリ情報を取得できませんでした</h2><p>時間をおいて、もう一度お試しください。</p></div>
    <?php else : ?>
      <?php if (!empty($data['stale'])) : ?><p class="apps-notice" role="status">GitHubに接続できないため、前回取得した情報を表示しています。</p><?php endif; ?>
      <div class="apps-grid">
      <?php foreach ($apps as $app) :
        $groups=$app['groups'];
        uksort($groups,function($a,$b)use($os_order){return ($os_order[$a]??99)<=>($os_order[$b]??99);});
        $latest=reset($groups);
        foreach($groups as $group) if(($group['published_at']??'')>($latest['published_at']??'')) $latest=$group;
      ?>
        <?php $card_os = array_keys($groups); if (nagineko_apps_mobile_target($app['repo']) && !in_array('iPhone', $card_os, true)) $card_os[] = 'iPhone'; ?>
        <article class="app-card" data-os="<?php echo esc_attr(implode(' ',$card_os)); ?>">
          <div class="app-card-head">
            <?php if ($app['icon_url']) : ?><img src="<?php echo esc_url($app['icon_url']); ?>" alt="" width="72" height="72" loading="lazy"><?php else : ?><span class="app-icon" aria-hidden="true">⌘</span><?php endif; ?>
            <div><p class="app-category"><?php echo esc_html($app['category']); ?></p><h3><?php echo esc_html($app['name']); ?></h3></div>
          </div>
          <p class="app-description"><?php echo esc_html($app['description'] ?: 'GitHubで公開しているアプリケーションです。'); ?></p>
          <dl class="app-meta">
            <div><dt>対応OS</dt><dd><?php echo esc_html(implode(' / ',array_keys($groups))); ?></dd></div>
            <div><dt>最新更新</dt><dd><?php echo esc_html($latest['version']); ?></dd></div>
            <div><dt>リリース日</dt><dd><?php echo esc_html($latest['published_at'] ? wp_date('Y年n月j日',strtotime($latest['published_at'])) : '不明'); ?></dd></div>
          </dl>
          <div class="app-downloads">
          <?php foreach ($groups as $os=>$group) : ?>
            <section class="app-os-release">
              <div><strong><?php echo esc_html($os); ?>版</strong><span><?php echo esc_html($group['version']); ?> · <?php echo esc_html(wp_date('Y年n月j日',strtotime($group['published_at']))); ?></span></div>
              <?php if ($group['debug_only']) : ?><p class="debug-warning">デバッグ版のみ公開されています</p><?php endif; ?>
              <?php foreach ($group['assets'] as $asset) : ?>
                <a class="app-download-button" href="<?php echo esc_url($asset['url']); ?>" target="_blank" rel="noopener noreferrer nofollow"><span><?php echo esc_html($os); ?>版ダウンロード</span><small><?php echo esc_html(nagineko_apps_format_size($asset['size'])); ?><?php echo $asset['debug']?'・デバッグ版':''; ?></small></a>
              <?php endforeach; ?>
            </section>
          <?php endforeach; ?>
          </div>
          <?php if (nagineko_apps_mobile_target($app['repo']) && empty($groups['iPhone'])) : ?>
            <section class="app-os-release iphone-pending">
              <div><strong>iPhone版</strong><span>準備中</span></div>
              <p>実機にインストール可能な署名済みIPAは、まだ公開されていません。</p>
              <?php if (!empty($app['iphone_unsigned']['assets'])) : ?>
                <div class="unsigned-ipa-downloads">
                  <p><strong>開発者向け：</strong>次のファイルは未署名です。ダウンロードやZIPの解凍だけではインストールできません。</p>
                  <?php foreach ($app['iphone_unsigned']['assets'] as $asset) : ?>
                    <a class="app-download-button unsigned" href="<?php echo esc_url($asset['url']); ?>" target="_blank" rel="noopener noreferrer nofollow"><span>未署名IPAをダウンロード</span><small><?php echo esc_html(nagineko_apps_format_size($asset['size'])); ?></small></a>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
              <a class="app-install-guide-link" href="<?php echo esc_url(home_url('/apps/iphone-install/')); ?>">署名・インストール方法を見る <span aria-hidden="true">→</span></a>
            </section>
          <?php elseif (nagineko_apps_mobile_target($app['repo'])) : ?>
            <a class="app-install-guide-link" href="<?php echo esc_url(home_url('/apps/iphone-install/')); ?>">iPhone版の署名・インストール方法 <span aria-hidden="true">→</span></a>
          <?php endif; ?>
          <a class="app-release-link" href="<?php echo esc_url($latest['release_url']); ?>" target="_blank" rel="noopener noreferrer">GitHub Releasesで詳細を見る <span aria-hidden="true">↗</span></a>
        </article>
      <?php endforeach; ?>
      </div>
      <?php if (!$apps) : ?><div class="apps-notice"><p>現在公開中のアプリはありません。</p></div><?php endif; ?>
      <p class="apps-empty" hidden>選択したOSに対応するアプリはありません。</p>
      <p class="apps-updated">GitHub Release情報を約45分ごとに更新しています。最終取得: <?php echo esc_html(wp_date('Y年n月j日 H:i',(int)$data['fetched_at'])); ?></p>
    <?php endif; ?>
    <aside class="apk-guide">
      <h2>Androidアプリ（APK）のインストールについて</h2>
      <p>APKはGitHubの公式Releaseからダウンロードされます。インストール時に端末の設定で「不明なアプリのインストール」の許可が必要な場合があります。配布元とファイル名を確認し、インストール後は不要な許可を元に戻してください。</p>
      <p>各アプリの安全性や端末での動作を保証するものではありません。重要なデータをバックアップし、ご自身の判断でご利用ください。</p>
    </aside>
  </section>
</main>
<?php get_footer(); ?>
