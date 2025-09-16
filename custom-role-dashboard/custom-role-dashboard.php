<?php
/*
Plugin Name: Custom Role Dashboard
Description: ورود و داشبورد نقش‌محور برای کارمندان و تیم فروش
Version:     1.0
Author:      Bl4ck
*/
// مسیر رو با فولدر واقعی‌ت هماهنگ کن
require_once plugin_dir_path( __FILE__ ) . 'includes/actions.php';

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


// بارگذاری نقش‌ها
require_once plugin_dir_path( __FILE__ ) . 'includes/functions.php';
require plugin_dir_path( __FILE__ ) . 'includes/roles.php';

// ثبت پست‌تایپ‌های task و customer
require plugin_dir_path( __FILE__ ) . 'includes/post-types.php';

// متاباکس‌های حرفه‌ای در پیشخوان برای Task
require plugin_dir_path( __FILE__ ) . 'includes/admin.php';

// شورت‌کدها و هندلر فرم ورود و داشبوردها
require plugin_dir_path( __FILE__ ) . 'includes/shortcodes.php';



/**
 * بارگذاری استایل‌ها و فونت ایران‌سنس
 */
add_action( 'wp_enqueue_scripts', 'crd_enqueue_assets' );
function crd_enqueue_assets() {
    // استایل فرم ورود
    wp_enqueue_style(
        'crd-login-style',
        plugins_url( 'assets/css/login.css', __FILE__ ),
        [],
        '1.0'
    );

    // استایل داشبورد
    wp_enqueue_style(
        'crd-dashboard-style',
        plugins_url( 'assets/css/dashboard.css', __FILE__ ),
        [],
        '1.0'
    );

    // تعریف فونت ایران‌سنس
    $font_css = "
    @font-face {
      font-family: 'IRANSans';
      src: url('" . plugins_url( 'assets/fonts/IRANSansWeb.woff2', __FILE__ ) . "') format('woff2'),
           url('" . plugins_url( 'assets/fonts/IRANSansWeb.woff', __FILE__ ) . "') format('woff');
      font-weight: normal;
      font-style: normal;
    }
    body {
      font-family: 'IRANSans', sans-serif !important;
    }
    ";

    wp_add_inline_style( 'crd-login-style', $font_css );
    wp_add_inline_style( 'crd-dashboard-style', $font_css );
}
