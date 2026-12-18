<?php
/**
 * Front page — Zilly Kids Fashion
 * All shop links, prices and products stay powered by WooCommerce.
 */
get_header();

$zk_img = array(
  'frock'   => 'https://zillyfashion.com/wp-content/uploads/2026/12/Girls-Maroon-Floral-Frock-Trouser-Set-Full-View-406x406.png',
  'green'   => 'https://zillyfashion.com/wp-content/uploads/2026/12/Girls-Dark-Green-Floral-Frock-Trouser-Set-Flared-View-406x406.png',
  'boyset'  => 'https://zillyfashion.com/wp-content/uploads/2026/12/Boys-Pink-Shirt-Grey-Shorts-Set-Front-406x406.png',
  'jeans'   => 'https://zillyfashion.com/wp-content/uploads/2026/12/girls-blue-embroidered-jeans-model-406x406.png',
  'kurta'   => 'https://zillyfashion.com/wp-content/uploads/2026/12/Girls-Maroon-Floral-Kurta-Pants-Set-Pink-Background-Front-406x406.png',
  'chino'   => 'https://zillyfashion.com/wp-content/uploads/2026/12/Boys-Mint-Green-Chino-Pants-Model-406x406.png',
  'twoTone' => 'https://zillyfashion.com/wp-content/uploads/2026/12/kids-two-tone-jeans-boy-model-01-406x406.png',
  'red'     => 'https://zillyfashion.com/wp-content/uploads/2026/12/Boys-Red-Jeans-Main-Image-406x406.png',
  'flared'  => 'https://zillyfashion.com/wp-content/uploads/2026/12/girls-charcoal-grey-floral-flared-jeans-406x406.png',
);

$hero_id=(int)get_theme_mod('mp_hero_image');
$hero_url=$hero_id?wp_get_attachment_image_url($hero_id,'full'):'';
$hero_url=$hero_url?:$zk_img['frock'];

$cta1_id=(int)get_theme_mod('mp_cta1_image');
$cta1_url=$cta1_id?wp_get_attachment_image_url($cta1_id,'large'):'';
$cta1_url=$cta1_url?:$zk_img['kurta'];

$cta2_id=(int)get_theme_mod('mp_cta2_image');
$cta2_url=$cta2_id?wp_get_attachment_image_url($cta2_id,'large'):'';
$cta2_url=$cta2_url?:$zk_img['chino'];

$editorial_id=(int)get_theme_mod('mp_editorial_image');
$editorial_url=$editorial_id?wp_get_attachment_image_url($editorial_id,'large'):'';
$editorial_url=$editorial_url?:$zk_img['green'];
?>

<!-- HERO -->
<section class="zk-hero">
  <span class="zk-deco zk-deco--dots" aria-hidden="true"></span>
  <div class="zk-container zk-hero-grid">
    <div class="zk-hero-copy zk-reveal">
      <span class="zk-pill"><?php echo zk_icon('sparkle'); ?><?php echo esc_html(get_theme_mod('mp_hero_eyebrow','NEW SEASON · LITTLE LEGENDS')); ?></span>
      <h1><?php echo esc_html(get_theme_mod('mp_hero_title','Playful clothes for every little adventure')); ?></h1>
      <p class="zk-hero-lead"><?php echo esc_html(get_theme_mod('mp_hero_text','Soft fabrics, happy colours and easy-to-wear pieces made for growing, playing and everything in between.')); ?></p>
      <div class="zk-hero-actions">
        <a class="zk-button" href="<?php echo esc_url(get_theme_mod('mp_hero_link',home_url('/product-category/kids/'))); ?>"><?php echo esc_html(get_theme_mod('mp_hero_button','SHOP KIDS')); ?><?php echo zk_icon('arrow'); ?></a>
        <a class="zk-button zk-button--outline" href="<?php echo esc_url(home_url('/product-category/kids/girls/')); ?>">Explore girls</a>
      </div>
      <ul class="zk-hero-points">
        <li><?php echo zk_icon('check'); ?>Cash on delivery</li>
        <li><?php echo zk_icon('check'); ?>Soft, breathable fabrics</li>
        <li><?php echo zk_icon('check'); ?>Easy returns</li>
      </ul>
    </div>
    <div class="zk-hero-art zk-reveal">
      <span class="zk-deco zk-deco--blob" aria-hidden="true"></span>
      <span class="zk-deco zk-deco--star" aria-hidden="true"><?php echo zk_icon('star'); ?></span>
      <div class="zk-hero-card zk-hero-card--a zk-floating"><img src="<?php echo esc_url($hero_url); ?>" alt="Girls floral frock and trouser set from Zilly Fashion" fetchpriority="high"></div>
      <div class="zk-hero-card zk-hero-card--b zk-floating zk-floating--delay"><img src="<?php echo esc_url($zk_img['boyset']); ?>" alt="Boys pink shirt and grey shorts set from Zilly Fashion"></div>
      <div class="zk-hero-card zk-hero-card--c"><img src="<?php echo esc_url($zk_img['jeans']); ?>" alt="Girls blue embroidered jeans from Zilly Fashion"></div>
      <div class="zk-hero-sticker" aria-hidden="true"><?php echo zk_icon('heart'); ?>Made<br>for play</div>
    </div>
  </div>
</section>

<!-- TRUST STRIP -->
<section class="zk-trust" aria-label="Our promises">
  <div class="zk-container zk-trust-grid">
    <div class="zk-trust-item"><span class="zk-trust-icon"><?php echo zk_icon('truck'); ?></span><span><strong>Cash on delivery</strong><span>Shop now, pay at home</span></span></div>
    <div class="zk-trust-item"><span class="zk-trust-icon"><?php echo zk_icon('return'); ?></span><span><strong>Easy returns</strong><span>No fuss if the fit is off</span></span></div>
    <div class="zk-trust-item"><span class="zk-trust-icon"><?php echo zk_icon('shirt'); ?></span><span><strong>Soft on skin</strong><span>Comfy fabrics for all day</span></span></div>
    <div class="zk-trust-item"><span class="zk-trust-icon"><?php echo zk_icon('heart'); ?></span><span><strong>Made with care</strong><span>Designed in Lahore</span></span></div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="zk-section">
  <div class="zk-container">
    <div class="zk-section-heading zk-reveal">
      <div class="zk-eyebrow"><?php echo zk_icon('sparkle'); ?>Shop by category</div>
      <h2>Find their next favourite</h2>
      <p>Little wardrobes, big personality. Start with the pieces they will reach for again and again.</p>
    </div>
    <div class="zk-cat-grid">
      <a class="zk-cat zk-reveal" href="<?php echo esc_url(home_url('/product-category/kids/girls/')); ?>">
        <span class="zk-cat__img"><img src="<?php echo esc_url($zk_img['kurta']); ?>" alt="Girls floral kurta and pants set" loading="lazy"></span>
        <span class="zk-cat__body"><span><span class="zk-cat__title">Girls</span><span class="zk-cat__count">Frocks · sets · jeans</span></span><span class="zk-cat__arrow"><?php echo zk_icon('arrow'); ?></span></span>
      </a>
      <a class="zk-cat zk-reveal" href="<?php echo esc_url(home_url('/product-category/kids/boys/')); ?>">
        <span class="zk-cat__img"><img src="<?php echo esc_url($zk_img['chino']); ?>" alt="Boys mint green chino pants" loading="lazy"></span>
        <span class="zk-cat__body"><span><span class="zk-cat__title">Boys</span><span class="zk-cat__count">Sets · jeans · layers</span></span><span class="zk-cat__arrow"><?php echo zk_icon('arrow'); ?></span></span>
      </a>
      <a class="zk-cat zk-reveal" href="<?php echo esc_url(home_url('/product-category/kids/unisex-clothing/')); ?>">
        <span class="zk-cat__img"><img src="<?php echo esc_url($zk_img['twoTone']); ?>" alt="Kids two tone jeans" loading="lazy"></span>
        <span class="zk-cat__body"><span><span class="zk-cat__title">Unisex</span><span class="zk-cat__count">Play-ready essentials</span></span><span class="zk-cat__arrow"><?php echo zk_icon('arrow'); ?></span></span>
      </a>
      <a class="zk-cat zk-reveal" href="<?php echo esc_url(home_url('/product-category/kids/')); ?>">
        <span class="zk-cat__img"><img src="<?php echo esc_url($zk_img['red']); ?>" alt="Kids red jeans" loading="lazy"></span>
        <span class="zk-cat__body"><span><span class="zk-cat__title">All kids</span><span class="zk-cat__count">See every little thing</span></span><span class="zk-cat__arrow"><?php echo zk_icon('arrow'); ?></span></span>
      </a>
    </div>
  </div>
</section>

<!-- GIRLS BANNER -->
<section class="zk-section zk-section--pink" aria-label="<?php echo esc_attr(get_theme_mod('mp_cta1_title','Little dresses, big personalities')); ?>">
  <div class="zk-container zk-split">
    <div class="zk-split-copy zk-reveal">
      <div class="zk-eyebrow"><?php echo esc_html(get_theme_mod('mp_cta1_eyebrow','GIRLS EDIT')); ?></div>
      <h2><?php echo esc_html(get_theme_mod('mp_cta1_title','Little dresses, big personalities')); ?></h2>
      <p><?php echo esc_html(get_theme_mod('mp_cta1_text','Florals, twirls and comfy everyday sets she will want to wear again and again.')); ?></p>
      <a class="zk-button zk-button--ink" href="<?php echo esc_url(get_theme_mod('mp_cta1_link',home_url('/product-category/kids/girls/'))); ?>"><?php echo esc_html(get_theme_mod('mp_cta1_button','SHOP GIRLS')); ?><?php echo zk_icon('arrow'); ?></a>
    </div>
    <div class="zk-split-art zk-reveal">
      <span class="zk-deco zk-deco--blob" aria-hidden="true"></span>
      <div class="zk-split-img zk-split-img--one"><img src="<?php echo esc_url($cta1_url); ?>" alt="Girls floral outfit from Zilly Fashion" loading="lazy"></div>
      <div class="zk-split-img zk-split-img--two"><img src="<?php echo esc_url($zk_img['green']); ?>" alt="Girls dark green floral frock set" loading="lazy"></div>
      <div class="zk-badge-round" aria-hidden="true"><?php echo zk_icon('sparkle'); ?>Twirl<br>ready</div>
    </div>
  </div>
</section>

<!-- LATEST PRODUCTS -->
<section class="zk-section zk-section--tint">
  <div class="zk-container">
    <div class="zk-section-heading zk-reveal">
      <div class="zk-eyebrow"><?php echo zk_icon('star'); ?>Just arrived</div>
      <h2>Fresh picks for little legends</h2>
      <p>The newest additions to our kids collection, ready for school, play and everything after.</p>
    </div>
    <?php if(class_exists('WooCommerce')): ?>
      <div class="zk-reveal"><?php echo do_shortcode('[mp_products limit="8" columns="4" category="kids"]'); ?></div>
    <?php else: ?>
      <p><?php esc_html_e('Install and activate WooCommerce to display products here.','maison-prestige'); ?></p>
    <?php endif; ?>
    <div class="zk-section-cta">
      <a class="zk-button zk-button--outline" href="<?php echo esc_url(function_exists('wc_get_page_permalink')?wc_get_page_permalink('shop'):home_url('/shop/')); ?>">View all products<?php echo zk_icon('arrow'); ?></a>
    </div>
  </div>
</section>

<!-- BOYS FEATURE -->
<section class="zk-section zk-section--blue">
  <div class="zk-container zk-split">
    <div class="zk-split-copy zk-reveal">
      <div class="zk-eyebrow"><?php echo esc_html(get_theme_mod('mp_cta2_eyebrow','BOYS EDIT')); ?></div>
      <h2><?php echo esc_html(get_theme_mod('mp_cta2_title','Ready for anything')); ?></h2>
      <p><?php echo esc_html(get_theme_mod('mp_cta2_text','Easy sets, sturdy jeans and playful layers made for climbing, running and exploring.')); ?></p>
      <a class="zk-button zk-button--ink" href="<?php echo esc_url(get_theme_mod('mp_cta2_link',home_url('/product-category/kids/boys/'))); ?>"><?php echo esc_html(get_theme_mod('mp_cta2_button','SHOP BOYS')); ?><?php echo zk_icon('arrow'); ?></a>
    </div>
    <div class="zk-split-art zk-reveal">
      <span class="zk-deco zk-deco--blob" aria-hidden="true"></span>
      <div class="zk-split-img zk-split-img--one"><img src="<?php echo esc_url($cta2_url); ?>" alt="Boys outfit from Zilly Fashion" loading="lazy"></div>
      <div class="zk-split-img zk-split-img--two"><img src="<?php echo esc_url($zk_img['red']); ?>" alt="Kids red jeans" loading="lazy"></div>
      <div class="zk-badge-round" aria-hidden="true"><?php echo zk_icon('play'); ?>Play<br>proof</div>
    </div>
  </div>
</section>

<!-- WHY ZILLY -->
<section class="zk-section">
  <div class="zk-container">
    <div class="zk-section-heading zk-section-heading--center zk-reveal">
      <div class="zk-eyebrow">Why Zilly</div>
      <h2>Made for the way kids actually live</h2>
      <p>Everyday comfort, happy colours and ordering that is as easy as playtime.</p>
    </div>
    <div class="zk-cards-3">
      <div class="zk-info-card zk-reveal"><span class="zk-trust-icon"><?php echo zk_icon('shirt'); ?></span><h3>Comfy all day</h3><p>Soft, breathable fabrics that move with them from the first bell to the last game.</p></div>
      <div class="zk-info-card zk-reveal"><span class="zk-trust-icon"><?php echo zk_icon('sparkle'); ?></span><h3>Pieces they pick</h3><p>Fun prints and bright colours they can mix, match and make their own.</p></div>
      <div class="zk-info-card zk-reveal"><span class="zk-trust-icon"><?php echo zk_icon('truck'); ?></span><h3>Shopping made easy</h3><p>Browse online, pay on delivery and check the fit at home. Simple as that.</p></div>
    </div>
  </div>
</section>

<!-- REVIEWS -->
<section class="zk-section zk-section--sun">
  <div class="zk-container">
    <div class="zk-section-heading zk-section-heading--center zk-reveal">
      <div class="zk-eyebrow">Happy homes</div>
      <h2>What parents are saying</h2>
      <p>Real words from families who shop with us.</p>
    </div>
    <div class="zk-reviews-grid">
      <?php
      $reviews = array(
        array(
          'quote'=>get_theme_mod('mp_review_1_text','The stitching and fabric are lovely. My daughter actually asks to wear her Zilly frock again!'),
          'name'=>get_theme_mod('mp_review_1_name','Ayesha K.'),
          'meta'=>get_theme_mod('mp_review_1_meta','Mum of one · Lahore'),
        ),
        array(
          'quote'=>get_theme_mod('mp_review_2_text','Ordering was so easy and the size guide was spot on. The boys set arrived beautifully packed.'),
          'name'=>get_theme_mod('mp_review_2_name','Sana M.'),
          'meta'=>get_theme_mod('mp_review_2_meta','Mum of two · Karachi'),
        ),
        array(
          'quote'=>get_theme_mod('mp_review_3_text','Bright colours, soft fabric and cash on delivery. Exactly what we needed for everyday wear.'),
          'name'=>get_theme_mod('mp_review_3_name','Hina R.'),
          'meta'=>get_theme_mod('mp_review_3_meta','Mum of three · Islamabad'),
        ),
      );
      foreach($reviews as $r): ?>
        <div class="zk-review zk-reveal">
          <div class="zk-review-stars" aria-label="<?php esc_attr_e('5 out of 5 stars','maison-prestige'); ?>"><?php for($i=0;$i<5;$i++) echo zk_icon('star'); ?></div>
          <p class="zk-review-quote">“<?php echo esc_html($r['quote']); ?>”</p>
          <div class="zk-review-author">
            <span class="zk-review-avatar" aria-hidden="true"><?php echo esc_html(mb_substr($r['name'],0,1)); ?></span>
            <span><span class="zk-review-name"><?php echo esc_html($r['name']); ?></span><span class="zk-review-meta"><?php echo esc_html($r['meta']); ?></span></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- OUR STORY -->
<section class="zk-section">
  <div class="zk-container zk-split">
    <div class="zk-split-art zk-reveal">
      <span class="zk-deco zk-deco--blob" aria-hidden="true"></span>
      <div class="zk-split-img zk-split-img--one"><img src="<?php echo esc_url($editorial_url); ?>" alt="Zilly Fashion kids collection" loading="lazy"></div>
      <div class="zk-split-img zk-split-img--two"><img src="<?php echo esc_url($zk_img['flared']); ?>" alt="Girls floral flared jeans" loading="lazy"></div>
      <div class="zk-badge-round" aria-hidden="true"><?php echo zk_icon('heart'); ?>Made<br>with love</div>
    </div>
    <div class="zk-split-copy zk-reveal">
      <div class="zk-eyebrow">Our story</div>
      <h2><?php echo esc_html(get_theme_mod('mp_editorial_title','Made for real childhoods')); ?></h2>
      <p><?php echo esc_html(get_theme_mod('mp_editorial_text','We design for messy play, big feelings and all the little moments in between — with pieces that are easy to wear and easy to love.')); ?></p>
      <a class="zk-button zk-button--outline" href="<?php echo esc_url(home_url('/about/')); ?>">More about us<?php echo zk_icon('arrow'); ?></a>
    </div>
  </div>
</section>

<!-- NEWSLETTER -->
<section class="zk-newsletter">
  <span class="zk-deco zk-deco--star" aria-hidden="true" style="top:24px;right:14%;"><?php echo zk_icon('star'); ?></span>
  <div class="zk-container">
    <div class="zk-eyebrow">The Zilly letter</div>
    <h2><?php echo esc_html(get_theme_mod('mp_newsletter_title','First to know, always')); ?></h2>
    <p>Be first in line for new arrivals, little surprises and the good stuff.</p>
    <form action="<?php echo esc_url(home_url('/')); ?>" method="get">
      <label class="screen-reader-text" for="zk-email">Email address</label>
      <input id="zk-email" type="email" name="email" placeholder="Your email address" required>
      <button class="zk-button zk-button--sun" type="submit">Sign me up<?php echo zk_icon('arrow'); ?></button>
    </form>
    <small>Connect this form to your preferred email marketing provider before launch.</small>
  </div>
</section>

<?php get_footer(); ?>
