<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.classList.add('zk-js');</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="zk-skip-link" href="#main"><?php esc_html_e('Skip to content','maison-prestige'); ?></a>
<?php $announcement=get_theme_mod('mp_announcement','Free Shipping Across Pakistan · Open Parcel Before Payment · Extra 5% Off on JazzCash'); if($announcement): ?>
<div class="zk-announcement"><?php echo zk_icon('truck'); ?><?php echo esc_html($announcement); ?></div>
<?php endif; ?>
<header class="zk-header">
  <div class="zk-container zk-header-inner">
    <button class="zk-menu-toggle" aria-label="<?php esc_attr_e('Open menu','maison-prestige'); ?>" aria-expanded="false" aria-controls="zk-mobile-panel">
      <?php echo zk_icon('menu','zk-icon-menu'); echo zk_icon('close','zk-icon-close'); ?>
    </button>
    <nav class="zk-nav" aria-label="<?php esc_attr_e('Primary navigation','maison-prestige'); ?>">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>false,'items_wrap'=>'<ul class="zk-nav-list">%3$s</ul>')); ?>
    </nav>
    <a class="zk-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
      <?php
      if(has_custom_logo()){
          the_custom_logo();
      }else{
          printf('<img src="%s" alt="%s">', esc_url(get_template_directory_uri().'/assets/brand/zillyfashion-logo.svg'), esc_attr(get_bloginfo('name')));
      }
      ?>
    </a>
    <div class="zk-header-actions">
      <a href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('myaccount'):wp_login_url()); ?>" aria-label="<?php esc_attr_e('My account','maison-prestige'); ?>">
        <?php echo zk_icon('user'); ?><span class="txt"><?php esc_html_e('Account','maison-prestige'); ?></span>
      </a>
      <a href="<?php echo esc_url(home_url('/?s=&post_type=product')); ?>" aria-label="<?php esc_attr_e('Search products','maison-prestige'); ?>">
        <?php echo zk_icon('search'); ?><span class="txt"><?php esc_html_e('Search','maison-prestige'); ?></span>
      </a>
      <a href="<?php echo esc_url(function_exists('wc_get_cart_url')?wc_get_cart_url():home_url('/')); ?>" aria-label="<?php esc_attr_e('Shopping bag','maison-prestige'); ?>">
        <?php echo zk_icon('bag'); ?><span class="txt"><?php esc_html_e('Bag','maison-prestige'); ?></span> (<span class="zk-cart-count"><?php echo esc_html(maison_prestige_cart_count()); ?></span>)
      </a>
    </div>
  </div>
  <nav id="zk-mobile-panel" class="zk-mobile-panel" aria-label="<?php esc_attr_e('Mobile navigation','maison-prestige'); ?>">
    <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'wp_page_menu','items_wrap'=>'<ul>%3$s</ul>')); ?>
  </nav>
</header>
<main id="main">
