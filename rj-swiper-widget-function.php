<?php
/**
 * Plugin Name: Rj Widget
 * Plugin URI:  https://example.com/custom-elementor-widget
 * Description: Just a simple swiper widget demo
 * Version:     1.0.0
 * Author:      Ranjit Maharjan
 * Author URI:  https://portfolio-in-react-iota-three.vercel.app/
 * Text Domain: custom-swiper-elementor-widget
 */

if (!defined('ABSPATH')) exit;

// Register Widget
function rj_register_swiper_widget($widgets_manager) {
    require_once(__DIR__ . '/widgets/rj-swiper-widget.php');
    $widgets_manager->register(new \RJ_Swiper_Widget());
}
add_action('elementor/widgets/register', 'rj_register_swiper_widget');

// Register Scripts & Styles
function rj_register_assets() {

    // Swiper CDN
    wp_register_style(
        'swiper-css',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css'
    );

    wp_register_script(
        'swiper-js',
        'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js',
        [],
        false,
        true
    );

    // Font Awesome 
    wp_register_style(
        'rj-font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css'
    );

    // Custom CSS
    wp_register_style(
        'rj-swiper-style',
        plugins_url('assets/css/swiper-style.css', __FILE__)
    );

    // Custom JS
    wp_register_script(
        'rj-swiper-init',
        plugins_url('assets/js/swiper-init.js', __FILE__),
        ['swiper-js'],
        false,
        true
    );
}
add_action('wp_enqueue_scripts', 'rj_register_assets');