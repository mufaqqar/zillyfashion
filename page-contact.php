<?php
/**
 * Template Name: Contact
 */

get_header();
?>
<main>
  <header class="mp-page-title">
    <div class="mp-container">
      <div class="mp-breadcrumb"><?php bloginfo('name'); ?></div>
      <h1><?php the_title(); ?></h1>
    </div>
  </header>

  <section class="mp-contact-info">
    <div class="mp-container mp-contact-info-grid">
      <div class="mp-contact-card">
        <div class="mp-eyebrow">CONTACT US</div>
        <h2>We are here to help</h2>
        <p>If you have any question, please contact us at <a href="mailto:support@zillyfashion.com">support@zillyfashion.com</a></p>
      </div>
      <div class="mp-contact-card">
        <div class="mp-eyebrow">CALL US FREE</div>
        <h2><a href="tel:03396006280">0339-6006-280</a></h2>
        <p>Give us a call and our team will be happy to assist you.</p>
      </div>
    </div>
  </section>

  <div class="mp-content mp-container">
    <?php while(have_posts()):the_post();the_content();endwhile; ?>
  </div>
</main>
<?php get_footer(); ?>
