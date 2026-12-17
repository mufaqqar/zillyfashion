<?php get_header(); ?>
<header class="mp-page-title"><div class="mp-container"><h1><?php the_archive_title(); ?></h1><?php the_archive_description(); ?></div></header>
<main class="mp-content mp-container"><?php if(have_posts()):while(have_posts()):the_post(); ?><article <?php post_class(); ?>><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article><?php endwhile;the_posts_pagination();else: ?><p>No posts found.</p><?php endif; ?></main>
<?php get_footer(); ?>
