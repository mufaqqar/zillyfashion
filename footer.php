<footer class="mp-footer">
  <div class="mp-container">
    <div class="mp-footer-grid">
      <div><a class="mp-brand" href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a><p>Considered pieces. Enduring style. A wardrobe designed to be lived in.</p></div>
      <div><h3>Explore</h3><?php wp_nav_menu(array('theme_location'=>'footer','container'=>false,'fallback_cb'=>false)); ?></div>
      <div><h3>Client care</h3><p><a href="<?php echo esc_url(home_url('/shipping-returns/')); ?>">Shipping & Returns</a></p><p><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></p><p><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy</a></p></div>
      <div><h3>Follow along</h3><p>Instagram · Pinterest</p><p>Join us for new arrivals and considered edits.</p></div>
    </div>
    <div class="mp-footer-bottom">© <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</div>
  </div>
</footer>
<?php wp_footer(); ?>
</body></html>
