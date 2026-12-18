</main>
<footer class="zk-footer">
  <div class="zk-container">
    <div class="zk-footer-grid">
      <div>
        <a class="zk-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/brand/zillyfashion-logo-2.svg'); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>"></a>
        <p class="zk-footer-intro">Happy little outfits for everyday adventures. Made with care, made to play in.</p>
        <div class="zk-footer-social">
          <a href="https://www.instagram.com/zillyfashions/" target="_blank" rel="noopener noreferrer" aria-label="Zilly Fashion on Instagram"><?php echo zk_icon('instagram'); ?></a>
          <a href="https://www.youtube.com/@zillyfashion" target="_blank" rel="noopener noreferrer" aria-label="Zilly Fashion on YouTube"><?php echo zk_icon('play'); ?></a>
          <a href="mailto:support@zillyfashion.com" aria-label="Email Zilly Fashion"><?php echo zk_icon('heart'); ?></a>
        </div>
      </div>
      <div>
        <h3>Explore</h3>
        <ul class="zk-footer-links">
          <li><a href="<?php echo esc_url(home_url('/product-category/kids/')); ?>">All kids</a></li>
          <li><a href="<?php echo esc_url(home_url('/product-category/kids/girls/')); ?>">Girls</a></li>
          <li><a href="<?php echo esc_url(home_url('/product-category/kids/boys/')); ?>">Boys</a></li>
          <li><a href="<?php echo esc_url(home_url('/product-category/kids/unisex-clothing/')); ?>">Unisex</a></li>
          <li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/')); ?>">Shop all</a></li>
        </ul>
      </div>
      <div>
        <h3>Help &amp; info</h3>
        <ul class="zk-footer-links">
          <li><a href="<?php echo esc_url(home_url('/shipping-returns/')); ?>">Shipping &amp; Returns</a></li>
          <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact us</a></li>
          <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy policy</a></li>
          <li><a href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):wp_login_url()); ?>">My account</a></li>
          <li><a href="<?php echo esc_url(function_exists('wc_get_cart_url')?wc_get_cart_url():home_url('/')); ?>">My bag</a></li>
        </ul>
      </div>
      <div class="mp-footer-contact">
        <h3>Say hello</h3>
        <p>Questions about sizes, fabrics or an order? We are happy to help.</p>
        <p><a href="mailto:support@zillyfashion.com">support@zillyfashion.com</a></p>
        <p class="zk-footer-call"><?php echo zk_icon('phone'); ?><a href="tel:03396006280">0339-6006-280</a></p>
      </div>
    </div>
    <div class="zk-footer-bottom">
      <span>© <?php echo esc_html(date_i18n('Y')); ?> <?php bloginfo('name'); ?>. All rights reserved.</span>
      <span>Made with care in Lahore</span>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body></html>
