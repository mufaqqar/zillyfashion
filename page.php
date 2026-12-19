<?php get_header(); ?>
<header class="zk-page-title">
  <div class="zk-container">
    <?php if(function_exists('zk_render_breadcrumbs')) zk_render_breadcrumbs(); ?>
    <h1><?php the_title(); ?></h1>
  </div>
</header>
<div class="zk-content zk-container">
  <?php while(have_posts()):the_post();the_content();endwhile; ?>
</div>
<?php get_footer(); ?>
