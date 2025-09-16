<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * ثبت تسک به‌عنوان انجام‌شده و افزایش total_points
 */
add_action( 'admin_post_complete_task', 'crd_complete_task' );
function crd_complete_task() {
  if (
    empty( $_POST['complete_task_nonce'] ) ||
    ! wp_verify_nonce( $_POST['complete_task_nonce'], 'complete_task' ) ||
    ! is_user_logged_in()
  ) {
    wp_die( 'دسترسی غیرمجاز' );
  }

  $user_id = get_current_user_id();
  $task_id = intval( $_POST['task_id'] );
  $points  = intval( get_post_meta( $task_id, 'task_points', true ) );
  $current = intval( get_user_meta( $user_id, 'total_points', true ) );

  update_user_meta( $user_id, 'total_points', $current + $points );
  wp_redirect( wp_get_referer() );
  exit;
}

/**
 * ثبت تسک به‌عنوان لغو‌شده
 */
add_action( 'admin_post_cancel_task', 'crd_cancel_task' );
function crd_cancel_task() {
  if (
    empty( $_POST['cancel_task_nonce'] ) ||
    ! wp_verify_nonce( $_POST['cancel_task_nonce'], 'cancel_task' ) ||
    ! is_user_logged_in()
  ) {
    wp_die( 'دسترسی غیرمجاز' );
  }

  wp_redirect( wp_get_referer() );
  exit;
}

/**
 * ثبت تمرین به‌عنوان انجام‌شده و افزایش experience_points
 */
add_action( 'admin_post_complete_exercise', 'crd_complete_exercise' );
function crd_complete_exercise() {
  if (
    empty( $_POST['complete_exercise_nonce'] ) ||
    ! wp_verify_nonce( $_POST['complete_exercise_nonce'], 'complete_exercise' ) ||
    ! is_user_logged_in()
  ) {
    wp_die( 'دسترسی غیرمجاز' );
  }

  $user_id     = get_current_user_id();
  $exercise_id = intval( $_POST['exercise_id'] );
  $points      = intval( get_post_meta( $exercise_id, 'exercise_points', true ) );
  $current     = intval( get_user_meta( $user_id, 'experience_points', true ) );

  update_user_meta( $user_id, 'experience_points', $current + $points );
  wp_redirect( wp_get_referer() );
  exit;
}

/**
 * ثبت تمرین به‌عنوان لغو‌شده
 */
add_action( 'admin_post_cancel_exercise', 'crd_cancel_exercise' );
function crd_cancel_exercise() {
  if (
    empty( $_POST['cancel_exercise_nonce'] ) ||
    ! wp_verify_nonce( $_POST['cancel_exercise_nonce'], 'cancel_exercise' ) ||
    ! is_user_logged_in()
  ) {
    wp_die( 'دسترسی غیرمجاز' );
  }

  wp_redirect( wp_get_referer() );
  exit;
}

/**
 * آپلود و به‌روزرسانی آواتار کاربر
 */
add_action( 'admin_post_update_avatar', 'crd_update_avatar' );
function crd_update_avatar() {
  if (
    empty( $_POST['crd_avatar_nonce'] ) ||
    ! wp_verify_nonce( $_POST['crd_avatar_nonce'], 'crd_update_avatar' ) ||
    ! is_user_logged_in()
  ) {
    wp_die( 'دسترسی غیرمجاز' );
  }

  if ( ! empty( $_FILES['employee_avatar']['name'] ) ) {
    require_once ABSPATH . 'wp-admin/includes/file.php';
    $upload = wp_handle_upload( $_FILES['employee_avatar'], [ 'test_form' => false ] );

    if ( isset( $upload['file'] ) ) {
      $filetype = wp_check_filetype( basename( $upload['file'] ), null );
      $att      = [
        'post_mime_type' => $filetype['type'],
        'post_title'     => sanitize_file_name( $upload['file'] ),
        'post_status'    => 'inherit',
      ];
      $aid = wp_insert_attachment( $att, $upload['file'] );
      require_once ABSPATH . 'wp-admin/includes/image.php';
      $meta = wp_generate_attachment_metadata( $aid, $upload['file'] );
      wp_update_attachment_metadata( $aid, $meta );
      update_user_meta( get_current_user_id(), 'custom_avatar', $aid );
    }
  }

  wp_redirect( wp_get_referer() );
  exit;
}
