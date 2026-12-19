<?php
if (!defined('ABSPATH')) exit;

function maison_prestige_setup() {
    load_theme_textdomain('maison-prestige', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height'=>80,'width'=>240,'flex-height'=>true,'flex-width'=>true));
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    add_theme_support('responsive-embeds');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    register_nav_menus(array(
        'primary'=>__('Primary Menu','maison-prestige'),
        'footer'=>__('Footer Menu','maison-prestige'),
    ));
}
add_action('after_setup_theme','maison_prestige_setup');

function maison_prestige_assets() {
    wp_enqueue_style('zk-fonts', 'https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600&family=Nunito:wght@400;600;700;800&display=swap', array(), null);
    wp_enqueue_style('maison-prestige-style', get_stylesheet_uri(), array('zk-fonts'), wp_get_theme()->get('Version'));
    wp_enqueue_script('maison-prestige-main', get_template_directory_uri().'/assets/js/theme.js', array(), wp_get_theme()->get('Version'), true);
    wp_localize_script('maison-prestige-main','zkContact',array(
        'ajax'=>admin_url('admin-ajax.php'),
        'nonce'=>wp_create_nonce('zk_contact_form'),
    ));
}
add_action('wp_enqueue_scripts','maison_prestige_assets');

/**
 * Small inline SVG icon library. No emoji, no icon-font dependency.
 */
function zk_icon($name, $class = '') {
    $paths = array(
        'menu'    => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close'   => '<path d="M6 6l12 12M18 6L6 18"/>',
        'search'  => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/>',
        'user'    => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/>',
        'bag'     => '<path d="M4 8h16l-1.2 12H5.2L4 8Z"/><path d="M9 9V6a3 3 0 0 1 6 0v3"/>',
        'arrow'   => '<path d="M4 12h15M13 6l6 6-6 6"/>',
        'check'   => '<path d="M4 12.5 9 17l11-11"/>',
        'star'    => '<path d="m12 2.5 2.9 6 6.6.9-4.8 4.6 1.2 6.5L12 17.4 6.1 20.5l1.2-6.5L2.5 9.4l6.6-.9L12 2.5Z"/>',
        'sparkle' => '<path d="M12 3v6M12 15v6M3 12h6M15 12h6M6 6l3 3M15 15l3 3M18 6l-3 3M9 15l-3 3"/>',
        'truck'   => '<path d="M2 7h12v10H2zM14 10h4l4 4v3h-8z"/><circle cx="6" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>',
        'return'  => '<path d="M4 10a8 8 0 1 1 2 7"/><path d="M4 4v6h6"/>',
        'shirt'   => '<path d="M8 3 4 6l2 4 2-1v11h8V9l2 1 2-4-4-3-4 2-4-2Z"/>',
        'heart'   => '<path d="M12 20s-7-4.6-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.4-7 10-7 10Z"/>',
        'phone'   => '<path d="M6 3h4l2 5-2.5 1.5a12 12 0 0 0 5 5L16 12l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 4 5a2 2 0 0 1 2-2Z"/>',
        'instagram'=> '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
        'facebook'=> '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8a1 1 0 0 1 1-1Z"/>',
        'play'    => '<circle cx="12" cy="12" r="9"/><path d="m10 8 6 4-6 4V8Z"/>',
    );
    if (!isset($paths[$name])) return '';
    $cls = ' class="zk-icon'.($class ? ' '.esc_attr($class) : '').'"';
    return '<svg'.$cls.' viewBox="0 0 24 24" aria-hidden="true" focusable="false">'.$paths[$name].'</svg>';
}

function maison_prestige_customize($wp_customize) {
    $wp_customize->add_section('mp_home', array('title'=>__('Zilly Kids Homepage','maison-prestige'),'priority'=>30));
    $fields = array(
        'mp_announcement'=>array('Announcement text','Free Shipping Across Pakistan · Open Parcel Before Payment · Extra 5% Off on JazzCash'),
        'mp_hero_eyebrow'=>array('Hero eyebrow','NEW SEASON · LITTLE LEGENDS'),
        'mp_hero_title'=>array('Hero title','Playful clothes for every little adventure'),
        'mp_hero_text'=>array('Hero text','Soft fabrics, happy colours and easy-to-wear pieces made for growing, playing and everything in between.'),
        'mp_hero_button'=>array('Hero button text','SHOP KIDS'),
        'mp_hero_link'=>array('Hero button link',home_url('/product-category/kids/')),
        'mp_cta1_eyebrow'=>array('Banner eyebrow','GIRLS EDIT'),
        'mp_cta1_title'=>array('Banner title','Little dresses, big personalities'),
        'mp_cta1_text'=>array('Banner text','Florals, twirls and comfy everyday sets she will want to wear again and again.'),
        'mp_cta1_button'=>array('Banner button text','SHOP GIRLS'),
        'mp_cta1_link'=>array('Banner button link',home_url('/product-category/kids/girls/')),
        'mp_cta2_eyebrow'=>array('Feature eyebrow','BOYS EDIT'),
        'mp_cta2_title'=>array('Feature title','Ready for anything'),
        'mp_cta2_text'=>array('Feature text','Easy sets, sturdy jeans and playful layers made for climbing, running and exploring.'),
        'mp_cta2_button'=>array('Feature button text','SHOP BOYS'),
        'mp_cta2_link'=>array('Feature button link',home_url('/product-category/kids/boys/')),
        'mp_review_1_text'=>array('Review 1 text','The stitching and fabric are lovely. My daughter actually asks to wear her Zilly frock again!'),
        'mp_review_1_name'=>array('Review 1 name','Ayesha K.'),
        'mp_review_1_meta'=>array('Review 1 meta','Mum of one · Lahore'),
        'mp_review_2_text'=>array('Review 2 text','Ordering was so easy and the size guide was spot on. The boys set arrived beautifully packed.'),
        'mp_review_2_name'=>array('Review 2 name','Sana M.'),
        'mp_review_2_meta'=>array('Review 2 meta','Mum of two · Karachi'),
        'mp_review_3_text'=>array('Review 3 text','Bright colours, soft fabric and cash on delivery. Exactly what we needed for everyday wear.'),
        'mp_review_3_name'=>array('Review 3 name','Hina R.'),
        'mp_review_3_meta'=>array('Review 3 meta','Mum of three · Islamabad'),
        'mp_editorial_title'=>array('Story title','Made for real childhoods'),
        'mp_editorial_text'=>array('Story text','We design for messy play, big feelings and all the little moments in between — with pieces that are easy to wear and easy to love.'),
        'mp_newsletter_title'=>array('Newsletter title','First to know, always'),
    );
    foreach($fields as $id=>$data){
        $wp_customize->add_setting($id,array('default'=>$data[1],'sanitize_callback'=>'sanitize_text_field'));
        $control_type = (strpos($id,'review_') !== false && substr($id,-5) === '_text') ? 'textarea' : 'text';
        $wp_customize->add_control($id,array('label'=>__($data[0],'maison-prestige'),'section'=>'mp_home','type'=>$control_type));
    }
    foreach(array('mp_hero_image'=>'Hero image','mp_cta1_image'=>'Girls banner image','mp_cta2_image'=>'Boys feature image','mp_editorial_image'=>'Story image') as $id=>$label){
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
    ob_start(); ?><span class="zk-cart-count"><?php echo esc_html(maison_prestige_cart_count()); ?></span><?php
    $fragments['span.zk-cart-count']=ob_get_clean();
    return $fragments;
}
add_filter('woocommerce_add_to_cart_fragments','maison_prestige_cart_count_fragment');

function maison_prestige_products_shortcode($atts){
    if(!class_exists('WooCommerce')) return '';
    $atts=shortcode_atts(array('limit'=>8,'columns'=>4,'category'=>''),$atts,'mp_products');
    return do_shortcode('[products limit="'.absint($atts['limit']).'" columns="'.absint($atts['columns']).'" category="'.esc_attr($atts['category']).'" orderby="date" order="DESC"]');
}
add_shortcode('mp_products','maison_prestige_products_shortcode');

function maison_prestige_widgets_init(){
    register_sidebar(array('name'=>__('Shop Sidebar','maison-prestige'),'id'=>'shop-sidebar','before_widget'=>'<div class="widget %2$s">','after_widget'=>'</div>','before_title'=>'<h3>','after_title'=>'</h3>'));
}
add_action('widgets_init','maison_prestige_widgets_init');

/**
 * AJAX handler for the Contact page form (logged-in and guest visitors).
 */
function maison_prestige_contact_form_ajax(){
    check_ajax_referer('zk_contact_form','nonce');

    // Honeypot: silently accept spam bot submissions.
    if(!empty($_POST['website'])){
        wp_send_json_success(array('message'=>__('Thanks! Your message has been sent. We will be in touch soon.','maison-prestige')));
    }

    $name    = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
    $email   = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $subject = isset($_POST['subject']) ? sanitize_text_field(wp_unslash($_POST['subject'])) : '';
    $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';

    if($name==='' || !is_email($email) || $message===''){
        wp_send_json_error(array('message'=>__('Please enter your name, a valid email address and a message.','maison-prestige')));
    }

    // Light per-IP throttle to reduce repeat spam.
    $ip_key='zk_contact_'.md5(isset($_SERVER['REMOTE_ADDR'])?$_SERVER['REMOTE_ADDR']:'');
    if(get_transient($ip_key)){
        wp_send_json_error(array('message'=>__('Please wait a moment before sending another message.','maison-prestige')));
    }
    set_transient($ip_key,1,60);

    $to=apply_filters('zk_contact_email','support@zillyfashion.com');
    if(!is_email($to)) $to=get_option('admin_email');

    $email_subject=sprintf(__('[%s] Contact form: %s','maison-prestige'),get_bloginfo('name'),$subject!==''?$subject:__('New enquiry','maison-prestige'));
    $body='<p><strong>'.__('Name','maison-prestige').':</strong> '.esc_html($name).'</p>';
    $body.='<p><strong>'.__('Email','maison-prestige').':</strong> '.esc_html($email).'</p>';
    if($subject!=='') $body.='<p><strong>'.__('Subject','maison-prestige').':</strong> '.esc_html($subject).'</p>';
    $body.='<p><strong>'.__('Message','maison-prestige').':</strong><br>'.nl2br(esc_html($message)).'</p>';

    $headers=array('Content-Type: text/html; charset=UTF-8','Reply-To: '.$name.' <'.$email.'>');
    if(!wp_mail($to,$email_subject,$body,$headers)){
        delete_transient($ip_key);
        wp_send_json_error(array('message'=>__('Sorry, your message could not be sent. Please email us directly at support@zillyfashion.com.','maison-prestige')));
    }

    wp_send_json_success(array('message'=>__('Thanks! Your message has been sent. We will be in touch soon.','maison-prestige')));
}
add_action('wp_ajax_zk_contact_form','maison_prestige_contact_form_ajax');
add_action('wp_ajax_nopriv_zk_contact_form','maison_prestige_contact_form_ajax');
