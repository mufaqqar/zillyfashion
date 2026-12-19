<?php get_header(); ?>
<div class="zk-content zk-container">
  <?php while(have_posts()):the_post(); ?>
    <article <?php post_class(); ?>>
      <?php if(function_exists('zk_render_breadcrumbs')) zk_render_breadcrumbs(); ?>
      <h1><?php the_title(); ?></h1>
      <?php if(has_post_thumbnail()) the_post_thumbnail('large'); ?>
      <div><?php the_content(); ?></div>
    </article>
  <?php endwhile; ?>
</div>
<?php get_footer(); ?>
