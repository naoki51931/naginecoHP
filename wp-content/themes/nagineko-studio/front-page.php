<?php get_header(); ?>

  <main>
    <section class="hero">
      <div class="hero-copy reveal">
        <p class="eyebrow"><span></span> 京都市上京区のシステム制作</p>
        <h1>つくりたいを、<br><em>凪</em>のように<br>進めていく。</h1>
        <p class="hero-lead">システムの企画から開発、運用まで。<br>むずかしい技術を、わかりやすく、丁寧に。</p>
        <div class="hero-actions">
          <a class="button primary" href="#contact">まずは相談してみる <span>→</span></a>
          <a class="text-link" href="#services">できることを見る <span>↓</span></a>
        </div>
      </div>
      <div class="hero-visual reveal" aria-label="海辺で仕事をする猫のイラスト">
        <div class="sun"></div>
        <div class="cloud cloud-a"></div><div class="cloud cloud-b"></div>
        <div class="code-card"><span></span><span></span><span></span><i>&lt; good ideas /&gt;</i></div>
        <div class="cat">
          <div class="cat-tail"></div><div class="cat-body"></div>
          <div class="cat-head"><i class="ear left"></i><i class="ear right"></i><b class="eye left"></b><b class="eye right"></b><span class="nose"></span></div>
        </div>
        <div class="laptop"><div></div></div>
        <div class="wave wave-one"></div><div class="wave wave-two"></div><div class="shore"></div>
        <p>NAGINEKO<br><span>STUDIO</span></p>
      </div>
      <div class="hero-note"><span>SCROLL</span><i></i></div>
    </section>

    <section class="intro section">
      <p class="section-no">01 — ABOUT</p>
      <div class="intro-main reveal">
        <p class="kicker">Small studio, solid work.</p>
        <h2>ちょうどいい距離で、<br>一緒につくる開発パートナー。</h2>
      </div>
      <div class="intro-side reveal">
        <p>なぎねこスタジオは、京都市上京区を拠点にシステム制作を行っています。個人事業ならではの柔軟さと、技術者が直接お話しする安心感を大切にしています。</p>
        <p>「何から相談すればいいかわからない」段階でも大丈夫。目的を整理し、必要なものを一緒に考えます。</p>
      </div>
    </section>

    <section class="services section" id="services">
      <div class="section-heading">
        <div><p class="section-no">02 — SERVICES</p><h2>できること</h2></div>
        <p>得意な技術を組み合わせて、<br>ビジネスに合う形をご提案します。</p>
      </div>
      <div class="service-grid">
        <article class="service-card reveal"><span class="service-num">01</span><figure class="service-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/cloud.webp'); ?>" alt="クラウド基盤とサーバーのイメージ" width="960" height="540" loading="lazy"></figure><h3>クラウド・基盤構築</h3><p>AWSサーバー、SSL、ドメイン、データベースなど。安全で運用しやすい土台を整えます。</p><ul><li>AWS / EC2</li><li>SSL・ドメイン</li><li>DB設計</li></ul></article>
        <article class="service-card featured reveal"><span class="service-num">02</span><figure class="service-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/ai.webp'); ?>" alt="AIと業務システム連携のイメージ" width="960" height="540" loading="lazy"></figure><h3>AI・業務システム</h3><p>AIチャット、文書要約、社内検索。日々の手間を減らす、現場に寄り添う仕組みをつくります。</p><ul><li>OpenAI API</li><li>FastAPI</li><li>業務効率化</li></ul></article>
        <article class="service-card reveal"><span class="service-num">03</span><figure class="service-image"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/services/web.webp'); ?>" alt="パソコン・タブレット・スマートフォン対応Webサイトのイメージ" width="960" height="540" loading="lazy"></figure><h3>Webサイト・アプリ</h3><p>WordPressからログイン・予約機能のあるWebシステムまで、目的に合わせて開発します。</p><ul><li>WordPress</li><li>React</li><li>予約システム</li></ul></article>
      </div>
    </section>

    <section class="pricing section" id="pricing">
      <div class="pricing-title reveal"><p class="section-no">03 — PRICING</p><p class="kicker">Clear & flexible.</p><h2>料金の目安</h2><p>ご予算や優先度に合わせ、必要な範囲を整理してお見積もりします。まずは小さく始めるご相談も歓迎です。</p></div>
      <div class="price-picks reveal">
        <article><span>AWS構築</span><strong><small>¥</small>150,000<small>〜</small></strong><p>サーバー・SSL・ドメイン・DB</p></article>
        <article class="recommended"><i>POPULAR</i><span>AIチャット機能</span><strong><small>¥</small>500,000<small>〜</small></strong><p>OpenAI等のAPI連携</p></article>
        <article><span>業務システム</span><strong><small>¥</small>700,000<small>〜</small></strong><p>要件整理・設計・開発</p></article>
        <article><span>保守・運用</span><strong><small>月額 ¥</small>50,000<small>〜</small></strong><p>更新・監視・技術相談</p></article>
      </div>
      <details class="price-details reveal">
        <summary>開発メニューの詳しい料金を見る <span>＋</span></summary>
        <div class="table-wrap">
          <table><thead><tr><th>内容</th><th>納期目安</th><th>料金目安（税込別）</th></tr></thead><tbody>
            <tr><td>AWSサーバー構築</td><td>約1か月</td><td>10万〜20万円</td></tr>
            <tr><td>WordPress構築・カスタマイズ</td><td>約1か月</td><td>10万〜30万円</td></tr>
            <tr><td>ログイン機能付きWebシステム</td><td>約2か月</td><td>40万〜80万円</td></tr>
            <tr><td>予約システム</td><td>約2か月</td><td>50万〜100万円</td></tr>
            <tr><td>AIチャット機能</td><td>約2か月</td><td>40万〜80万円</td></tr>
            <tr><td>AI文書要約・検索</td><td>約2か月</td><td>50万〜90万円</td></tr>
            <tr><td>FastAPI / React開発</td><td>約2か月</td><td>40万〜70万円</td></tr>
            <tr><td>保守・運用</td><td>月単位</td><td>月3万〜10万円</td></tr>
          </tbody></table>
        </div>
      </details>
      <p class="price-note">※ 週2日（月8〜10日程度）の稼働を基本とした目安です。内容・仕様により変動します。</p>
    </section>

    <section class="process section" id="process">
      <div class="section-heading"><div><p class="section-no">04 — PROCESS</p><h2>ご相談からの流れ</h2></div><p>技術用語はできるだけ使わず、<br>現在地を共有しながら進めます。</p></div>
      <ol class="steps">
        <li class="reveal"><span>01</span><div>☕</div><h3>無料相談</h3><p>やりたいことや、お困りごとをお聞かせください。</p></li>
        <li class="reveal"><span>02</span><div>✎</div><h3>ご提案・お見積もり</h3><p>必要な機能と進め方を整理し、明確にご案内します。</p></li>
        <li class="reveal"><span>03</span><div>⌨</div><h3>設計・開発</h3><p>定期的に進捗をご共有しながら、形にしていきます。</p></li>
        <li class="reveal"><span>04</span><div>⚑</div><h3>納品・サポート</h3><p>公開後の運用や改善も、継続してお手伝いします。</p></li>
      </ol>
    </section>

    <section class="contact section" id="contact">
      <div class="contact-illustration" aria-hidden="true"><div class="mini-cat"><i></i><b></b><span>••</span></div><div class="contact-lines">〜〜〜</div></div>
      <div class="contact-copy reveal"><p class="section-no">05 — CONTACT</p><p class="kicker">Let's talk.</p><h2>まずは、お話し<br>してみませんか？</h2><p>ざっくりとしたアイデアでも大丈夫です。ご相談・お見積もりは無料です。</p>
        <?php $contact_status = isset($_GET['contact']) ? sanitize_key(wp_unslash($_GET['contact'])) : ''; ?>
        <?php if ($contact_status === 'sent') : ?><div class="form-notice success" role="status">送信しました。お問い合わせありがとうございます。</div>
        <?php elseif ($contact_status === 'invalid') : ?><div class="form-notice error" role="alert">入力内容をご確認ください。</div>
        <?php elseif ($contact_status === 'error') : ?><div class="form-notice error" role="alert">送信できませんでした。時間をおいて再度お試しください。</div><?php endif; ?>
        <form class="contact-form" id="contact-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
          <input type="hidden" name="action" value="nagineko_contact"><?php wp_nonce_field('nagineko_contact', 'nagineko_nonce'); ?>
          <div class="form-honeypot" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="form-row"><label>お名前 <em>必須</em><input type="text" name="name" required autocomplete="name"></label><label>会社名<input type="text" name="company" autocomplete="organization"></label></div>
          <label>メールアドレス <em>必須</em><input type="email" name="email" required autocomplete="email"></label>
          <label>お問い合わせ内容 <em>必須</em><textarea name="message" rows="5" required></textarea></label>
          <button class="button light" type="submit">この内容で送信する <span>→</span></button>
        </form>
      </div>
    </section>
  </main>

<?php get_footer(); ?>
