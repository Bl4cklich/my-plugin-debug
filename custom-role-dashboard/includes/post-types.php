<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function() {
    register_post_type( 'task', [
        'label' => 'تسک‌ها',
        'public' => true,
        'supports' => [ 'title', 'editor' ],
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-yes',
    ] );

    register_post_type( 'customer', [
        'label' => 'مشتریان',
        'public' => true,
        'supports' => [ 'title', 'editor' ],
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-groups',
    ] );
} );
