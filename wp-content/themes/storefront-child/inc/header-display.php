<?php
// تسجيل خيارات الهيدر
add_action('customize_register', 'storefront_child_customizer_hdisplay');
function storefront_child_customizer_hdisplay($wp_customize)
{
    $wp_customize->add_section('storefront_header_display_theme', array(
        'title' => __('Header Display', 'storefront-child'),
        'panel' => 'storefront-child',
    ));

    $wp_customize->add_setting('storefront_header_theme', array(
        'type'              => 'theme_mod',
        'capability'        => 'edit_theme_options',
        'default'           => 'theme1',
        'transport'         => 'refresh',
        'sanitize_callback' => 'storefront_child_sanitize_header_theme',
    ));

    $wp_customize->add_control('storefront_header_theme', array(
        'type'     => 'radio',
        'section'  => 'storefront_header_display_theme',
        'label'    => __('Header Theme', 'storefront-child'),
        'description' => __('Change the header display theme', 'storefront-child'),
        'choices'  => array(
            'theme1' => __('Theme 1', 'storefront-child'),
            'theme2' => __('Theme 2', 'storefront-child'),
            'theme3' => __('Theme 3', 'storefront-child'),
            'theme4' => __('Theme 4', 'storefront-child'),
        ),
    ));
}

// تأمين القيمة المختارة
function storefront_child_sanitize_header_theme($input) {
    $valid = array('theme1', 'theme2', 'theme3', 'theme4');
    return in_array($input, $valid) ? $input : 'theme1';
}

// تحميل CSS بناءً على الخيار
add_action('wp_enqueue_scripts', 'storefront_child_enqueue_header_theme');
function storefront_child_enqueue_header_theme() {
    $theme = get_theme_mod('storefront_header_theme', 'theme1');

    if ($theme === 'theme2') {
        wp_enqueue_style('header-theme2', get_stylesheet_directory_uri() . '/assets/css/header-theme2.css');
    } elseif ($theme === 'theme3') {
        wp_enqueue_style('header-theme3', get_stylesheet_directory_uri() . '/assets/css/header-theme3.css');
    } elseif ($theme === 'theme4') {
        wp_enqueue_style('header-theme4', get_stylesheet_directory_uri() . '/assets/css/header-theme4.css');
    }
}
