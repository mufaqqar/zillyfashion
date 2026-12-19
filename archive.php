<?php get_header(); ?>
<header class="zk-page-title">
  <div class="zk-container">
    <?php if(function_exists('zk_render_breadcrumbs')) zk_render_breadcrumbs(); ?>
    <h1><?php the_archive_title(); ?></h1>
    <?php the_archive_description(); ?>
  </div>
</header>
<div class="zk-content zk-container">
  <?php if(have_posts()):while(have_posts()):the_post(); ?>
    <article <?php post_class('zk-info-card'); ?>>
      <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <?php the_excerpt(); ?>
    </article>
  <?php endwhile;the_posts_pagination();else: ?><p><?php esc_html_e('No posts found.','maison-prestige'); ?></p><?php endif; ?>
</div>
<?php get_footer(); ?>
