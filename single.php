<?php get_header(); ?>
<main class="mp-content mp-container"><?php while(have_posts()):the_post(); ?><article <?php post_class(); ?>><div class="mp-breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / Journal</div><h1 class="mp-section-heading"><?php the_title(); ?></h1><?php if(has_post_thumbnail())the_post_thumbnail('large'); ?><div><?php the_content(); ?></div></article><?php endwhile; ?></main>
<?php get_footer(); ?>
