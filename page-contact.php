<?php
/**
 * Template Name: Contact
 */

get_header();
?>
<header class="zk-page-title">
  <div class="zk-container">
    <?php if(function_exists('zk_render_breadcrumbs')) zk_render_breadcrumbs(); ?>
    <h1><?php the_title(); ?></h1>
  </div>
</header>

<section class="zk-section zk-section--tint">
  <div class="zk-container zk-contact-grid">
    <div class="zk-contact-card">
      <div class="zk-eyebrow"><?php echo zk_icon('heart'); ?>Contact us</div>
      <h2>We are here to help</h2>
      <p>If you have any question, please contact us at <a href="mailto:support@zillyfashion.com">support@zillyfashion.com</a></p>
    </div>
    <div class="zk-contact-card">
      <div class="zk-eyebrow"><?php echo zk_icon('phone'); ?>Call us free</div>
      <h2><a href="tel:03396006280">0339-6006-280</a></h2>
      <p>Give us a call and our team will be happy to assist you.</p>
    </div>
  </div>
</section>

<div class="zk-content zk-container">
  <?php while(have_posts()):the_post();the_content();endwhile; ?>
</div>

<?php get_footer(); ?>
