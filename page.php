<?php get_header(); ?>
<main><header class="mp-page-title"><div class="mp-container"><div class="mp-breadcrumb"><?php bloginfo('name'); ?></div><h1><?php the_title(); ?></h1></div></header><div class="mp-content mp-container"><?php while(have_posts()):the_post();the_content();endwhile; ?></div></main>
<?php get_footer(); ?>
