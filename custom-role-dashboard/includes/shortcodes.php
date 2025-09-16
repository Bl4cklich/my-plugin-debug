<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/** صفحه ورود */
function crd_login_page_url() {
    return site_url( '?page_id=2' );
}

/** پردازش فرم ورود */
add_action( 'init', 'crd_handle_login_form' );
function crd_handle_login_form() {
    if ( empty( $_POST['crd_login_nonce'] ) ) {
        return;
    }

    if ( wp_verify_nonce( $_POST['crd_login_nonce'], 'crd_login' ) ) {
        $role = sanitize_text_field( $_POST['crd_role'] );
        $creds = [
            'user_login'    => sanitize_user( $_POST['crd_user'] ),
            'user_password' => sanitize_text_field( $_POST['crd_pass'] ),
            'remember'      => ! empty( $_POST['crd_remember'] ),
        ];

        $user = wp_signon( $creds, false );
        if ( is_wp_error( $user ) ) {
            wp_redirect( crd_login_page_url() . '?login=failed' );
            exit;
        }

        if ( in_array( $role, (array) $user->roles, true ) ) {
            $redir = $role === 'employee'
                   ? site_url( '/dashboard-employee/' )
                   : site_url( '/dashboard-sales/' );
            wp_redirect( $redir );
            exit;
        }

        wp_logout();
        wp_redirect( crd_login_page_url() . '?role_mismatch=1' );
        exit;
    }
}

/** هندلر ایجاد تسک توسط مدیر */
add_action( 'admin_post_crd_create_task', 'crd_create_task_handler' );
function crd_create_task_handler() {
    if ( ! current_user_can( 'manage_options' )
      || empty( $_POST['crd_task_nonce'] )
      || ! wp_verify_nonce( $_POST['crd_task_nonce'], 'crd_task' )
    ) {
        wp_die( 'دسترسی غیرمجاز' );
    }

    $user_id  = intval( $_POST['assigned_to'] );
    $title    = sanitize_text_field( $_POST['task_title'] );
    $desc     = sanitize_textarea_field( $_POST['task_desc'] );
    $end      = sanitize_text_field( $_POST['task_end'] );
    $points   = intval( $_POST['task_points'] );

    $post_id = wp_insert_post([
        'post_type'    => 'task',
        'post_title'   => $title,
        'post_content' => $desc,
        'post_status'  => 'publish',
    ]);

    if ( $post_id && ! is_wp_error( $post_id ) ) {
        update_post_meta( $post_id, 'assigned_to', $user_id );
        update_post_meta( $post_id, 'task_end', str_replace( 'T', ' ', $end ) . ':00' );
        update_post_meta( $post_id, 'task_points', $points );
    }

    wp_redirect( wp_get_referer() . '#work-schedule' );
    exit;
}

/** هندلر «انجام شد» تسک و شارژ امتیاز */
add_action( 'admin_post_complete_task', 'crd_complete_task_handler' );
function crd_complete_task_handler() {
    if ( ! is_user_logged_in() ) {
        wp_die( 'لطفاً ابتدا وارد شوید.' );
    }
    check_admin_referer( 'complete_task', 'complete_task_nonce' );

    $task_id = intval( $_POST['task_id'] );
    $points  = intval( get_post_meta( $task_id, 'task_points', true ) );
    $user_id = intval( get_post_meta( $task_id, 'assigned_to', true ) );

    wp_update_post([
        'ID'          => $task_id,
        'post_status' => 'completed',
    ]);

    update_post_meta( $task_id, 'completed_date', current_time( 'Y-m-d H:i:s' ) );

    $current = intval( get_user_meta( $user_id, 'total_points', true ) );
    update_user_meta( $user_id, 'total_points', $current + $points );

    wp_redirect( wp_get_referer() );
    exit;
}

/** هندلر «لغو شد» تسک */
add_action( 'admin_post_cancel_task', 'crd_cancel_task_handler' );
function crd_cancel_task_handler() {
    if ( ! is_user_logged_in() ) {
        wp_die( 'لطفاً ابتدا وارد شوید.' );
    }
    check_admin_referer( 'complete_task', 'complete_task_nonce' );

    $task_id = intval( $_POST['task_id'] );
    wp_update_post([
        'ID'          => $task_id,
        'post_status' => 'draft',
    ]);
    update_post_meta( $task_id, 'canceled_date', current_time( 'Y-m-d H:i:s' ) );

    wp_redirect( wp_get_referer() );
    exit;
}

/** شورت‌کد فرم ورود */
add_shortcode( 'role_login_form', function() {
    if ( is_user_logged_in() ) {
        return '<p style="color:#fff;text-align:center;">شما قبلاً وارد شده‌اید.</p>';
    }
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'templates/login-form.php';
    return ob_get_clean();
} );

/** شورت‌کد داشبورد کارمند */
add_shortcode( 'employee_dashboard', function() {
    if ( ! is_user_logged_in() ) {
        wp_redirect( crd_login_page_url() );
        exit;
    }
    $user = wp_get_current_user();
    if ( ! in_array( 'employee', (array) $user->roles, true ) ) {
        wp_redirect( crd_login_page_url() );
        exit;
    }
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'templates/dashboard-employee.php';
    return ob_get_clean();
} );

/** شورت‌کد داشبورد تیم فروش */
add_shortcode( 'sales_dashboard', function() {
    if ( ! is_user_logged_in() ) {
        wp_redirect( crd_login_page_url() );
        exit;
    }
    $user = wp_get_current_user();
    if ( ! in_array( 'sales_rep', (array) $user->roles, true ) ) {
        wp_redirect( crd_login_page_url() );
        exit;
    }
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'templates/dashboard-sales.php';
    return ob_get_clean();
} );
