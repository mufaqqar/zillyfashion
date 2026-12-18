<footer class="mp-footer">
  <div class="mp-container">
    <div class="mp-footer-grid">
      <div>
        <a class="mp-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/brand/zillyfashion-logo-2.svg'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"></a>
        <p>Considered pieces. Enduring style. A wardrobe designed to be lived in.</p>
      </div>
      <div><h3>Explore</h3><?php wp_nav_menu(array('theme_location'=>'footer','container'=>false,'fallback_cb'=>false)); ?></div>
      <div><h3>Client care</h3><p><a href="<?php echo esc_url(home_url('/shipping-returns/')); ?>">Shipping & Returns</a></p><p><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></p><p><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy</a></p></div>
      <div class="mp-footer-contact">
        <h3>Contact us</h3>
        <p>If you have any question, please contact us at <a href="mailto:support@zillyfashion.com">support@zillyfashion.com</a></p>
        <p class="mp-footer-call">
          <span>Call us free</span>
          <a href="tel:03396006280">0339-6006-280</a>
        </p>
      </div>
    </div>
    <div class="mp-footer-bottom">© <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</div>
  </div>
</footer>
<?php wp_footer(); ?>
</body></html>
