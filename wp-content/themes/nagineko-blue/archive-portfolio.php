<?php get_header(); ?>
<main id="main-content" class="portfolio-page">
  <header class="portfolio-hero"><p class="section-no">WORKS — PORTFOLIO</p><h1>開発実績</h1><p>制作したシステムの画面や機能をご紹介します。個人事業主向けの小さなシステム制作もご相談ください。</p></header>
  <section class="portfolio-section" aria-label="開発実績一覧">
    <?php if (have_posts()) : ?><div class="portfolio-grid">
      <?php while (have_posts()) : the_post(); $id=get_the_ID(); $technologies=nagineko_portfolio_lines($id,'_nagineko_technologies'); $features=array_slice(nagineko_portfolio_lines($id,'_nagineko_features'),0,4); $github=get_post_meta($id,'_nagineko_github_url',true); $demo=get_post_meta($id,'_nagineko_demo_url',true); ?>
      <article <?php post_class('portfolio-card'); ?>>
        <a class="portfolio-card-image" href="<?php the_permalink(); ?>"><?php if(has_post_thumbnail()): the_post_thumbnail('large',array('alt'=>get_the_title().'の画面','loading'=>'lazy')); else: ?><span role="img" aria-label="スクリーンショット準備中">No Image<small>スクリーンショット準備中</small></span><?php endif; ?></a>
        <div class="portfolio-card-body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div class="portfolio-summary"><?php echo wp_kses_post(wpautop(get_the_excerpt())); ?></div>
          <?php if($technologies): ?><ul class="portfolio-tags" aria-label="使用技術"><?php foreach($technologies as $item): ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ul><?php endif; ?>
          <?php if($features): ?><ul class="portfolio-feature-list"><?php foreach($features as $item): ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?></ul><?php endif; ?>
          <div class="portfolio-actions"><a class="portfolio-button primary" href="<?php the_permalink(); ?>">詳しく見る <span>→</span></a><?php if($github): ?><a class="portfolio-button" href="<?php echo esc_url($github); ?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php endif; ?><?php if($demo): ?><a class="portfolio-button" href="<?php echo esc_url($demo); ?>" target="_blank" rel="noopener noreferrer">デモを見る ↗</a><?php endif; ?></div>
        </div>
      </article><?php endwhile; ?>
    </div><?php else: ?><p>公開中の開発実績はありません。</p><?php endif; ?>
  </section>
</main>
<?php get_footer(); ?>
