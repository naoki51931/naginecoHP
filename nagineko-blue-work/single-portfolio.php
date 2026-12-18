<?php get_header(); ?>
<main id="main-content" class="portfolio-page portfolio-single"><?php while(have_posts()):the_post(); $id=get_the_ID(); ?>
  <article><header class="portfolio-hero"><p class="section-no">WORKS — PORTFOLIO</p><h1><?php the_title(); ?></h1></header>
    <div class="portfolio-detail">
      <div class="portfolio-main-image"><?php if(has_post_thumbnail()):the_post_thumbnail('full',array('alt'=>get_the_title().'の画面'));else:?><span role="img" aria-label="スクリーンショット準備中">No Image<small>スクリーンショット準備中</small></span><?php endif;?></div>
      <section class="portfolio-block"><h2>概要</h2><div class="portfolio-copy"><?php the_content(); ?></div></section>
      <?php foreach(array('_nagineko_technologies'=>'使用技術','_nagineko_features'=>'主な機能','_nagineko_scope'=>'担当範囲','_nagineko_highlights'=>'工夫した点') as $key=>$label):$items=nagineko_portfolio_lines($id,$key);if($items):?><section class="portfolio-block"><h2><?php echo esc_html($label);?></h2><ul class="<?php echo $key==='_nagineko_technologies'?'portfolio-tags':'portfolio-detail-list';?>"><?php foreach($items as $item):?><li><?php echo esc_html($item);?></li><?php endforeach;?></ul></section><?php endif;endforeach;?>
      <?php $gallery=array_filter(array_map('absint',explode(',',(string)get_post_meta($id,'_nagineko_gallery_ids',true))));if($gallery):?><section class="portfolio-block"><h2>追加スクリーンショット</h2><div class="portfolio-gallery"><?php foreach($gallery as $image_id):?><a href="<?php echo esc_url(wp_get_attachment_image_url($image_id,'full'));?>" target="_blank" rel="noopener"><?php echo wp_get_attachment_image($image_id,'large',false,array('alt'=>get_the_title().'の追加画面','loading'=>'lazy'));?></a><?php endforeach;?></div></section><?php endif;?>
      <?php $github=get_post_meta($id,'_nagineko_github_url',true);$demo=get_post_meta($id,'_nagineko_demo_url',true);if($github||$demo):?><div class="portfolio-actions"><?php if($github):?><a class="portfolio-button primary" href="<?php echo esc_url($github);?>" target="_blank" rel="noopener noreferrer">GitHub ↗</a><?php endif;?><?php if($demo):?><a class="portfolio-button primary" href="<?php echo esc_url($demo);?>" target="_blank" rel="noopener noreferrer">デモを見る ↗</a><?php endif;?></div><?php endif;?>
      <a class="portfolio-back" href="<?php echo esc_url(get_post_type_archive_link('portfolio'));?>">← 実績一覧へ戻る</a>
    </div>
  </article><?php endwhile;?></main>
<?php get_footer(); ?>
