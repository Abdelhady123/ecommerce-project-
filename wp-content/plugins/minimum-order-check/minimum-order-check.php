<?php
/**
 * Plugin Name: Minimum Order Check
 * Description: يمنع إتمام الطلب إن كان أقل من 25 دولار.
 * Version: 1.0
 * Author: ChatGPT
 */

defined('ABSPATH') || exit;

add_action('woocommerce_before_cart', 'minimum_order_cart_notice');
add_action('woocommerce_checkout_process', 'minimum_order_checkout_block');

function minimum_order_cart_notice() {
    if (!WC()->cart) return;
    $minimum = 25;
    if (WC()->cart->get_total('edit') < $minimum) {
        wc_print_notice(
            sprintf('🚫 مجموع الطلب الحالي هو %s — الحد الأدنى للطلب هو %s.',
                wc_price(WC()->cart->get_total('edit')),
                wc_price($minimum)
            ), 'error'
        );
    }
}

function minimum_order_checkout_block() {
    if (!WC()->cart) return;
    $minimum = 25;
    if (WC()->cart->get_total('edit') < $minimum) {
        wc_add_notice(
            sprintf('❌ لا يمكن إتمام الطلب. يجب أن تكون قيمة الطلب على الأقل %s.',
                wc_price($minimum)
            ), 'error'
        );
    }
}
