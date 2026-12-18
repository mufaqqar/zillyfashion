<?php
if (!defined('ABSPATH')) exit;

function maison_prestige_setup() {
    load_theme_textdomain('maison-prestige', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height'=>80,'width'=>240,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menus(array('primary'=>__('Primary Menu','maison-prestige'),'footer'=>__('Footer Menu','maison-prestige')));
}
add_action('after_setup_theme','maison_prestige_setup');

function maison_prestige_assets() {
    wp_enqueue_style('maison-prestige-fonts', 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,400&family=Jost:wght@300;400;500&display=swap', array(), null);
    wp_enqueue_style('maison-prestige-style', get_stylesheet_uri(), array('maison-prestige-fonts'), wp_get_theme()->get('Version'));
    wp_enqueue_script('maison-prestige-main', get_template_directory_uri().'/assets/js/theme.js', array(), wp_get_theme()->get('Version'), true);
}
add_action('wp_enqueue_scripts','maison_prestige_assets');

function maison_prestige_customize($wp_customize) {
    $wp_customize->add_section('mp_home', array('title'=>__('Maison Prestige Homepage','maison-prestige'),'priority'=>30));
    $fields = array(
        'mp_announcement'=>array('Announcement text','Complimentary shipping on orders over $150'),
        'mp_hero_eyebrow'=>array('Hero eyebrow','THE NEW COLLECTION'),
        'mp_hero_title'=>array('Hero title','A study in timeless elegance'),
        'mp_hero_text'=>array('Hero text','Discover considered pieces designed to become part of your story.'),
        'mp_hero_button'=>array('Hero button text','DISCOVER THE COLLECTION'),
        'mp_hero_link'=>array('Hero button link',home_url('/shop/')),
        'mp_cta1_eyebrow'=>array('CTA 1 eyebrow','LIMITED EDIT'),
        'mp_cta1_title'=>array('CTA 1 title','The season, redefined'),
        'mp_cta1_text'=>array('CTA 1 text','A considered edit of silhouettes made for now — and for years to come.'),
        'mp_cta1_button'=>array('CTA 1 button text','SHOP THE EDIT'),
        'mp_cta1_link'=>array('CTA 1 button link',home_url('/shop/')),
        'mp_cta2_eyebrow'=>array('CTA 2 eyebrow','THE SIGNATURE COLLECTION'),
        'mp_cta2_title'=>array('CTA 2 title','Made to be lived in'),
        'mp_cta2_text'=>array('CTA 2 text','Effortless pieces crafted with intention — from quiet mornings to unforgettable evenings.'),
        'mp_cta2_button'=>array('CTA 2 button text','DISCOVER MORE'),
        'mp_cta2_link'=>array('CTA 2 button link',home_url('/shop/')),
        'mp_review_1_text'=>array('Review 1 text','The quality is exceptional. Every piece feels considered and beautifully made — I reach for them again and again.'),
        'mp_review_1_name'=>array('Review 1 name','Sophie L.'),
        'mp_review_1_meta'=>array('Review 1 meta','Verified customer'),
        'mp_review_2_text'=>array('Review 2 text','Elegant, timeless, and so comfortable. My order arrived beautifully packaged and exceeded every expectation.'),
        'mp_review_2_name'=>array('Review 2 name','Amélie R.'),
        'mp_review_2_meta'=>array('Review 2 meta','Verified customer'),
        'mp_review_3_text'=>array('Review 3 text','Finally a brand that understands understated luxury. The fit is perfect and the fabrics feel incredible.'),
        'mp_review_3_name'=>array('Review 3 name','Clara M.'),
        'mp_review_3_meta'=>array('Review 3 meta','Verified customer'),
        'mp_editorial_title'=>array('Editorial title','The art of getting dressed'),
        'mp_editorial_text'=>array('Editorial text','Thoughtful silhouettes, beautiful textures and enduring essentials.'),
        'mp_newsletter_title'=>array('Newsletter title','A more considered wardrobe'),
    );
    foreach($fields as $id=>$data){
        $wp_customize->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>'sanitize_text_field'));
        $control_type = (strpos($id,'review_') !== false && substr($id,-5) === '_text') ? 'textarea' : 'text';
        $wp_customize->add_control($id,array('label'=>__($data[0],'maison-prestige'),'section'=>'mp_home','type'=>$control_type));
    }
    foreach(array('mp_hero_image'=>'Hero image','mp_cta1_image'=>'CTA 1 image','mp_cta2_image'=>'CTA 2 image','mp_editorial_image'=>'Editorial image') as $id=>$label){
        $wp_customize->add_setting($id,array('sanitize_callback'=>'absint'));
        $wp_customize->add_control(new WP_Customize_Media_Control($wp_customize,$id,array('label'=>__($label,'maison-prestige'),'section'=>'mp_home','mime_type'=>'image')));
    }
}
add_action('customize_register','maison_prestige_customize');

function maison_prestige_excerpt_length($length){return 24;}
add_filter('excerpt_length','maison_prestige_excerpt_length',999);

function maison_prestige_body_classes($classes){
    if(class_exists('WooCommerce')) $classes[]='maison-prestige-woocommerce';
    return $classes;
}
add_filter('body_class','maison_prestige_body_classes');

function maison_prestige_cart_count(){
    if(!function_exists('WC') || !WC()->cart) return 0;
    return WC()->cart->get_cart_contents_count();
}
function maison_prestige_cart_count_fragment($fragments){
    ob_start(); ?><span class="mp-cart-count"><?php echo esc_html(maison_prestige_cart_count()); ?></span><?php
    $fragments['span.mp-cart-count']=ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments','maison_prestige_cart_count_fragment');

function maison_prestige_products_shortcode($atts){
    if(!class_exists('WooCommerce')) return '';
    $atts=shortcode_atts(array('limit'=>4,'columns'=>4,'category'=>''),$atts,'mp_products');
    return do_shortcode('[products limit="'.absint($atts['limit']).'" columns="'.absint($atts['columns']).'" category="'.esc_attr($atts['category']).'" orderby="popularity"]');
}
add_shortcode('mp_products','maison_prestige_products_shortcode');

function maison_prestige_widgets_init(){
    register_sidebar(array('name'=>__('Shop Sidebar','maison-prestige'),'id'=>'shop-sidebar','before_widget'=>'<div class="widget %2$s">','after_widget'=>'</div>','before_title'=>'<h3>','after_title'=>'</h3>'));
}
add_action('widgets_init','maison_prestige_widgets_init');
