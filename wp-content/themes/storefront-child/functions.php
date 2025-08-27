<?php
//شيفرة تضمين نطاق البرمجة
function storefront_child_setup() {
    $path = get_stylesheet_directory() . '/languages';
    load_child_theme_textdomain('storefront-child', $path);
}
add_action('after_setup_theme', 'storefront_child_setup');

//اضهار رسالة تنبيه ان القيمة في ال cart اقل من 25دولر في صفحة ال cart
// افشال عملية اتمام الطلب في حال كانت القيمة اقل من 25 
add_action('template_redirect', 'custom_cart_notice_for_blocks');
function custom_cart_notice_for_blocks() {
    if (!function_exists('is_cart') || !function_exists('is_checkout')) return;
    if (!is_cart() && !is_checkout()) return;
    if (!WC()->cart || WC()->cart->is_empty()) return;

    $minimum = 25;
    if (WC()->cart->get_total('edit') < $minimum) {
        wc_add_notice(
            sprintf(
                __('إجمالي طلبك الحالي هو %s — يجب أن يكون إجمالي الطلب على الأقل %s لإتمام الشراء.', 'your-textdomain'),
                wc_price(WC()->cart->get_total('edit')),
                wc_price($minimum)
            ),
            'error'
        );
    }
}
require 'inc/wcp-online-summit.php';
//اضافة بيانات الى صفحة منتج من نوع online_summit
add_action('woocommerce_single_product_summary', 'wcp_online_summit_display_details', 25);
function wcp_online_summit_display_details() {
    global $product;

    if ($product->get_type() !== 'wcp_online_summit') {
        return;
    }

    // جلب البيانات من الميتا
    $summit_name    = $product->get_meta('wpcp_online_summit_name', true);
    $time_from      = $product->get_meta('wpcp_online_summit_time_from', true);
    $time_to        = $product->get_meta('wpcp_online_summit_time_to', true);
    $time_zone      = $product->get_meta('wpcp_online_summit_time_zone', true);
    $date_from      = $product->get_meta('_summit_date_from', true);
    $date_to        = $product->get_meta('_summit_date_to', true);

    // عرض المحتوى
    echo '<div class="wcp-online-summit-box" style="border:1px solid #ccc; padding:15px; margin-top:20px; background:#f9f9f9;">';

    if ($summit_name) {
        echo '<h2 class="summit-title">' . esc_html($summit_name) . '</h2>';
    }

    if ($date_from || $date_to) {
        echo '<p class="summit-dates">';
        if ($date_from) {
            echo '<strong>' . __('From:', 'storefront-child') . '</strong> ' . esc_html($date_from) . ' ';
        }
        if ($date_to) {
            echo '<strong>' . __('To:', 'storefront-child') . '</strong> ' . esc_html($date_to);
        }
        echo '</p>';
    }

    if ($time_from || $time_to) {
        echo '<p class="summit-times">';
        if ($time_from) {
            echo '<strong>' . __('Starts at:', 'storefront-child') . '</strong> ' . esc_html($time_from) . ' ';
        }
        if ($time_to) {
            echo '<strong>' . __('Ends at:', 'storefront-child') . '</strong> ' . esc_html($time_to);
        }
        echo '</p>';
    }

    if ($time_zone) {
        echo '<p class="summit-timezone"><strong>' . __('Time Zone:', 'storefront-child') . '</strong> ' . esc_html($time_zone) . '</p>';
    }

    echo '</div>';
}
//remove storefront footer xidgets
function storefront_footer_widgets(){
    return;
}
/**
 * storefront credit change
 */
function storefront_credit() {
	?>
	<div class="site-info">
		<?php echo esc_html__(  'All Rights Reserved &copy; ' . get_bloginfo( 'name' ) , 'storefront-child'); ?>
	</div><!-- .site-info -->
	<?php
}
//rmove store front breadcrumbs in shop page
add_action( 'storefront_before_header', 'remove_storefront_breadcrumbs_from_shop' );
function remove_storefront_breadcrumbs_from_shop() {
    if ( is_shop() ) {
        remove_action( 'storefront_before_content', 'woocommerce_breadcrumb', 10 );
    }
}
add_filter( 'woocommerce_show_page_title', 'remove_shop_page_title' );
function remove_shop_page_title( $title ) {
	if ( is_shop() ) {
		return false;
	}
	return $title;
}
function remove(){
    return false;
}
add_filter('woocommerce_sale_flash','remove');

/**
 * add the sale badge before the product image 
 */
function sale_badge_before_the_product_image(  ) {
	do_action( 'storefront_child_before_product_image' );
	$html = '<div class="shop-thumbnail-wrap">';
	global $product;

	if ( $product->is_on_sale() ) 
	{ $html .= '<span class="onsale">' . esc_html__( 'Sale!', 'storefront-child' ) . '</span>';}
	echo apply_filters( 'storefront_child_sale_flash_filter', $html );
 }; 
add_action( 'woocommerce_before_shop_loop_item_title', 'sale_badge_before_the_product_image', 9); 

/**
 * /**
 * close the shop-thumbnail-wrap wrapper div before the title
 */
function close_the_shop_thumbnail_wrapper(  ) {
	echo '<div class="overlay overlayFade"></div>';
	echo '</div><!-- action_woocommerce_shop_loop_item_title -->';
}; 	  
add_action( 'woocommerce_before_shop_loop_item_title', 'close_the_shop_thumbnail_wrapper',11 ); 

function storefront_child_customizer_preview_js() {
	wp_enqueue_script( 'storefront_child_customizer_preview', get_stylesheet_directory_uri() . '/assets/js/customizer.js',  array( 'jquery','customize-preview' ) , true );
}
add_action( 'customize_preview_init', 'storefront_child_customizer_preview_js' );


//close the shop-thumbnaail-wrap wrapper div before the title
if ( ! function_exists('close_the_shop_thumbnail_wrapper') ) {
    function close_the_shop_thumbnail_wrapper() {
        echo '<div class="overlay overlayFade"></div>';
        echo '</div> <!-- action_woocommerce_shop_loop_item_title --> ';
    }
}



if ( ! function_exists('storefront_child_customizer_preview_js') ) {
	function storefront_child_customizer_preview_js() {
		wp_enqueue_script(
			'storefront_child_customizer_preview',
			get_stylesheet_directory_uri() . '/assets/js/customizer.js',
			array('jquery', 'customize-preview'),
			null,
			true
		);
	}
}
add_action('customize_preview_init', 'storefront_child_customizer_preview_js');

require 'inc/share-buttons.php';
//تفعيل ملف social.css داخل صفحة المنتج
function mytheme_enqueue_social_styles() {
    if ( is_product() ) {
        wp_enqueue_style(
            'mytheme-social-buttons-css',
            get_stylesheet_directory_uri() . '/inc/assets/css/social.css',
            array(),
            '1.0'
        );
    }
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_social_styles');

if ( ! function_exists('storefront_child_customizer_preview_js') ) {
	function storefront_child_customizer_preview_js() {
		wp_enqueue_script(
			'storefront_child_customizer_preview',
			get_stylesheet_directory_uri() . '/assets/js/customizer.js',
			array('jquery','customize-preview'),
			null,
			true
		);
	}
}
add_action('customize_preview_init', 'storefront_child_customizer_preview_js');


require 'inc/product-display.php';
require 'inc/header-display.php';