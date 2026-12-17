<?php get_header(); ?>
<main class="mp-content mp-container">
<?php if(have_posts()): while(have_posts()): the_post(); ?>
<article <?php post_class(); ?>><h2 class="mp-section-heading"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php if(has_post_thumbnail()) the_post_thumbnail('large'); ?><div><?php the_excerpt(); ?></div></article>
<?php endwhile; the_posts_pagination(); else: ?><p><?php esc_html_e('Nothing found.','maison-prestige'); ?></p><?php endif; ?>
</main>
<?php get_footer(); ?>
