<?php get_header(); ?>
<main>
<?php
$hero_id=(int)get_theme_mod('mp_hero_image');
$hero_url=$hero_id?wp_get_attachment_image_url($hero_id,'full'):'';
$hero_url=$hero_url?:'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=2000&q=85';
?>
<section class="mp-hero">
  <img src="<?php echo esc_url($hero_url); ?>" alt="<?php esc_attr_e('Fashion collection editorial','maison-prestige'); ?>" fetchpriority="high">
  <div class="mp-hero-inner">
    <div class="mp-hero-meta">ZILLY FASHION &nbsp;—&nbsp; LAHORE</div>
    <div class="mp-container"><div class="mp-hero-content">
      <div class="mp-eyebrow"><?php echo esc_html(get_theme_mod('mp_hero_eyebrow','THE NEW COLLECTION')); ?></div>
      <h1><?php echo esc_html(get_theme_mod('mp_hero_title','A study in timeless elegance')); ?></h1>
      <p><?php echo esc_html(get_theme_mod('mp_hero_text','Discover considered pieces designed to become part of your story.')); ?></p>
      <a class="mp-button mp-button-light" href="<?php echo esc_url(get_theme_mod('mp_hero_link',home_url('/shop/'))); ?>"><?php echo esc_html(get_theme_mod('mp_hero_button','DISCOVER THE COLLECTION')); ?></a>
    </div></div>
  </div>
</section>

<section class="mp-section">
 <div class="mp-container">
  <div class="mp-section-heading"><div class="mp-eyebrow">THE COLLECTION</div><h2>Dressed for every day</h2><p>Considered pieces for the whole family, made to be worn and loved again.</p></div>
  <div class="mp-category-grid">
   <a class="mp-category" href="<?php echo esc_url(home_url('/product-category/kids/')); ?>"><img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=900&q=80" alt="Kids clothing"><span>Kids</span></a>
   <a class="mp-category" href="<?php echo esc_url(home_url('/product-category/women/')); ?>"><img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&fit=crop&w=900&q=80" alt="Women's fashion"><span>Ready to wear</span></a>
   <a class="mp-category" href="<?php echo esc_url(home_url('/product-category/bags-purses/')); ?>"><img src="https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=80" alt="Bags and purses"><span>Bags &amp; purses</span></a>
  </div>
 </div>
</section>

<?php
$cta1_id=(int)get_theme_mod('mp_cta1_image');
$cta1_url=$cta1_id?wp_get_attachment_image_url($cta1_id,'full'):'';
$cta1_url=$cta1_url?:'https://images.unsplash.com/photo-1469334031218-e382a71b716b?auto=format&fit=crop&w=1800&q=85';
?>
<section class="mp-cta-banner" aria-label="<?php esc_attr_e('Promotional collection','maison-prestige'); ?>">
  <img src="<?php echo esc_url($cta1_url); ?>" alt="<?php echo esc_attr(get_theme_mod('mp_cta1_title','The season, redefined')); ?>">
  <div class="mp-container mp-cta-banner-inner">
    <div class="mp-cta-banner-content">
      <div class="mp-eyebrow"><?php echo esc_html(get_theme_mod('mp_cta1_eyebrow','LIMITED EDIT')); ?></div>
      <h2><?php echo esc_html(get_theme_mod('mp_cta1_title','The season, redefined')); ?></h2>
      <p><?php echo esc_html(get_theme_mod('mp_cta1_text','A considered edit of silhouettes made for now — and for years to come.')); ?></p>
      <a class="mp-button mp-button-light" href="<?php echo esc_url(get_theme_mod('mp_cta1_link',function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/'))); ?>"><?php echo esc_html(get_theme_mod('mp_cta1_button','SHOP THE EDIT')); ?></a>
    </div>
  </div>
</section>

<section class="mp-section" style="background:#f8f6f1">
 <div class="mp-container">
  <div class="mp-section-heading"><div class="mp-eyebrow">JUST ARRIVED</div><h2>Latest products</h2><p>The newest additions to our collection, curated for the season.</p></div>
  <?php if(class_exists('WooCommerce')): ?>
   <div class="mp-latest-products"><?php echo do_shortcode('[products limit="4" columns="4" orderby="date" order="DESC"]'); ?></div>
  <?php else: ?><p>Install and activate WooCommerce to display products here.</p><?php endif; ?>
  <div class="mp-section-cta">
    <a class="mp-button mp-button-outline" href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/')); ?>">VIEW ALL PRODUCTS</a>
  </div>
 </div>
</section>

<?php
$cta2_id=(int)get_theme_mod('mp_cta2_image');
$cta2_url=$cta2_id?wp_get_attachment_image_url($cta2_id,'large'):'';
$cta2_url=$cta2_url?:'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=1200&q=85';
?>
<section class="mp-section mp-cta-split">
 <div class="mp-container mp-cta-split-inner">
  <div class="mp-cta-split-copy">
    <div class="mp-eyebrow"><?php echo esc_html(get_theme_mod('mp_cta2_eyebrow','THE SIGNATURE COLLECTION')); ?></div>
    <h2><?php echo esc_html(get_theme_mod('mp_cta2_title','Made to be lived in')); ?></h2>
    <p><?php echo esc_html(get_theme_mod('mp_cta2_text','Effortless pieces crafted with intention — from quiet mornings to unforgettable evenings.')); ?></p>
    <a class="mp-button" href="<?php echo esc_url(get_theme_mod('mp_cta2_link',home_url('/shop/'))); ?>"><?php echo esc_html(get_theme_mod('mp_cta2_button','DISCOVER MORE')); ?></a>
  </div>
  <div class="mp-cta-split-image"><img src="<?php echo esc_url($cta2_url); ?>" alt="<?php echo esc_attr(get_theme_mod('mp_cta2_title','Made to be lived in')); ?>"></div>
 </div>
</section>

<section class="mp-section mp-reviews" style="background:#f8f6f1">
 <div class="mp-container">
  <div class="mp-section-heading"><div class="mp-eyebrow">KIND WORDS</div><h2>What our clients say</h2><p>Trusted by women who value quality, comfort, and timeless style.</p></div>
  <div class="mp-reviews-grid">
    <?php
    $reviews = array(
      array(
        'quote' => get_theme_mod('mp_review_1_text','The quality is exceptional. Every piece feels considered and beautifully made — I reach for them again and again.'),
        'name'  => get_theme_mod('mp_review_1_name','Sophie L.'),
        'meta'  => get_theme_mod('mp_review_1_meta','Verified customer'),
      ),
      array(
        'quote' => get_theme_mod('mp_review_2_text','Elegant, timeless, and so comfortable. My order arrived beautifully packaged and exceeded every expectation.'),
        'name'  => get_theme_mod('mp_review_2_name','Amélie R.'),
        'meta'  => get_theme_mod('mp_review_2_meta','Verified customer'),
      ),
      array(
        'quote' => get_theme_mod('mp_review_3_text','Finally a brand that understands understated luxury. The fit is perfect and the fabrics feel incredible.'),
        'name'  => get_theme_mod('mp_review_3_name','Clara M.'),
        'meta'  => get_theme_mod('mp_review_3_meta','Verified customer'),
      ),
    );
    foreach($reviews as $r): ?>
      <div class="mp-review-card">
        <div class="mp-review-stars" aria-label="<?php esc_attr_e('5 out of 5 stars','maison-prestige'); ?>">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
        <p class="mp-review-quote">“<?php echo esc_html($r['quote']); ?>”</p>
        <div class="mp-review-author">
          <span class="mp-review-name"><?php echo esc_html($r['name']); ?></span>
          <span class="mp-review-meta"><?php echo esc_html($r['meta']); ?></span>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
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
