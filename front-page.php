<?php get_header(); ?>
<main>
<?php
$hero_id=(int)get_theme_mod('mp_hero_image');
$hero_url=$hero_id?wp_get_attachment_image_url($hero_id,'full'):'';
$hero_url=$hero_url?:'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=2000&q=85';
?>
<section class="mp-hero">
  <img src="<?php echo esc_url($hero_url); ?>" alt="<?php esc_attr_e('Fashion collection editorial','maison-prestige'); ?>" fetchpriority="high">
  <div class="mp-container"><div class="mp-hero-content">
    <div class="mp-eyebrow"><?php echo esc_html(get_theme_mod('mp_hero_eyebrow','THE NEW COLLECTION')); ?></div>
    <h1><?php echo esc_html(get_theme_mod('mp_hero_title','A study in timeless elegance')); ?></h1>
    <p><?php echo esc_html(get_theme_mod('mp_hero_text','Discover considered pieces designed to become part of your story.')); ?></p>
    <a class="mp-button mp-button-light" href="<?php echo esc_url(get_theme_mod('mp_hero_link',home_url('/shop/'))); ?>"><?php echo esc_html(get_theme_mod('mp_hero_button','DISCOVER THE COLLECTION')); ?></a>
  </div></div>
</section>
<section class="mp-section">
 <div class="mp-container">
  <div class="mp-section-heading"><div class="mp-eyebrow">THE COLLECTION</div><h2>Pieces to keep</h2><p>Refined essentials and distinctive details for every day.</p></div>
  <div class="mp-category-grid">
   <a class="mp-category" href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/')); ?>"><img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=900&q=80" alt="Women's fashion"><span>New arrivals</span></a>
   <a class="mp-category" href="<?php echo esc_url(home_url('/shop/')); ?>"><img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=900&q=80" alt="Contemporary clothing"><span>Ready to wear</span></a>
   <a class="mp-category" href="<?php echo esc_url(home_url('/shop/')); ?>"><img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?auto=format&fit=crop&w=900&q=80" alt="Wardrobe essentials"><span>Wardrobe essentials</span></a>
  </div>
 </div>
</section>
<section class="mp-section" style="background:#f8f6f1">
 <div class="mp-container">
  <div class="mp-section-heading"><div class="mp-eyebrow">THE EDIT</div><h2>Selected for you</h2></div>
  <?php if(class_exists('WooCommerce')): ?>
   <?php echo do_shortcode('[products limit="4" columns="4" visibility="featured"]'); ?>
  <?php else: ?><p>Install and activate WooCommerce to display products here.</p><?php endif; ?>
 </div>
</section>
<?php
$editorial_id=(int)get_theme_mod('mp_editorial_image');
$editorial_url=$editorial_id?wp_get_attachment_image_url($editorial_id,'large'):'';
$editorial_url=$editorial_url?:'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?auto=format&fit=crop&w=1200&q=85';
?>
<section class="mp-section" style="padding-top:0">
 <div class="mp-container mp-editorial">
  <div class="mp-editorial-image"><img src="<?php echo esc_url($editorial_url); ?>" alt="<?php esc_attr_e('Editorial fashion story','maison-prestige'); ?>"></div>
  <div class="mp-editorial-copy"><div class="mp-eyebrow">OUR PHILOSOPHY</div><h2><?php echo esc_html(get_theme_mod('mp_editorial_title','The art of getting dressed')); ?></h2><p><?php echo esc_html(get_theme_mod('mp_editorial_text','Thoughtful silhouettes, beautiful textures and enduring essentials.')); ?></p><a class="mp-button" href="<?php echo esc_url(home_url('/about/')); ?>">OUR STORY</a></div>
 </div>
</section>
<section class="mp-newsletter"><div class="mp-eyebrow">THE MAISON LETTER</div><h2><?php echo esc_html(get_theme_mod('mp_newsletter_title','A more considered wardrobe')); ?></h2><p>Be the first to discover new collections and thoughtful edits.</p><form action="<?php echo esc_url(home_url('/')); ?>" method="get"><label class="screen-reader-text" for="mp-email">Email address</label><input id="mp-email" type="email" name="email" placeholder="Your email address" required><button type="submit">SIGN UP</button></form><small>Connect this form to your preferred email marketing provider before launch.</small></section>
</main>
<?php get_footer(); ?>
