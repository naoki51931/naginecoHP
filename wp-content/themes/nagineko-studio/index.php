<?php get_header(); ?>
<main class="section" style="padding-top:140px;min-height:70vh">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article <?php post_class(); ?>><h1><?php the_title(); ?></h1><?php the_content(); ?></article>
  <?php endwhile; else : ?><p>コンテンツが見つかりませんでした。</p><?php endif; ?>
</main>
<?php get_footer(); ?>
