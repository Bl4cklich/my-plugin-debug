<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ثبت متاباکس برای پست‌تایپ task
 */
add_action( 'add_meta_boxes', 'crd_task_add_meta_boxes' );
function crd_task_add_meta_boxes() {
    add_meta_box(
        'crd_task_meta',
        'جزئیات تسک',
        'crd_task_render_meta_box',
        'task',
        'normal',
        'high'
    );
}

/**
 * رندر متاباکس تسک
 */
function crd_task_render_meta_box( $post ) {
    wp_nonce_field( 'crd_task_nonce', 'crd_task_nonce_field' );

    $assigned = get_post_meta( $post->ID, 'assigned_to',    true );
    $points   = get_post_meta( $post->ID, 'task_points',    true ) ?: 0;
    $end      = get_post_meta( $post->ID, 'task_end',       true );
    $end_val  = $end
      ? date( 'Y-m-d\TH:i', strtotime( $end ) )
      : date( 'Y-m-d\TH:i', current_time( 'timestamp' ) );

    $employees = get_users( [ 'role' => 'employee' ] );
    ?>
    <table class="form-table">
      <tr>
        <th><label for="task_name">نام تسک</label></th>
        <td><input type="text" id="task_name" name="task_name"
                   value="<?php echo esc_attr( $post->post_title ); ?>"
                   class="regular-text" /></td>
      </tr>
      <tr>
        <th><label for="task_desc">توضیحات</label></th>
        <td><textarea id="task_desc" name="task_desc" rows="4"
                      class="large-text"><?php echo esc_textarea( $post->post_content ); ?></textarea></td>
      </tr>
      <tr>
        <th><label for="task_points">امتیاز</label></th>
        <td><input type="number" id="task_points" name="task_points"
                   min="0" value="<?php echo esc_attr( $points ); ?>"
                   class="small-text" /></td>
      </tr>
      <tr>
        <th><label for="assigned_to">کارمند مسئول</label></th>
        <td>
          <select id="assigned_to" name="assigned_to">
            <option value="">— انتخاب کنید —</option>
            <?php foreach ( $employees as $u ) : ?>
              <option value="<?php echo esc_attr( $u->ID ); ?>"
                <?php selected( $assigned, $u->ID ); ?>>
                <?php echo esc_html( $u->display_name ); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </td>
      </tr>
      <tr>
        <th><label for="task_end">تاریخ و زمان پایان</label></th>
        <td><input type="datetime-local" id="task_end" name="task_end"
                   value="<?php echo esc_attr( $end_val ); ?>"
                   class="regular-text" /></td>
      </tr>
    </table>
    <?php
}

/**
 * ذخیره متاهای تسک
 */
add_action( 'save_post_task', 'crd_save_task_meta', 10, 3 );
function crd_save_task_meta( $post_id, $post, $update ) {
    if ( empty( $_POST['crd_task_nonce_field'] ) ||
         ! wp_verify_nonce( $_POST['crd_task_nonce_field'], 'crd_task_nonce' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( $post->post_type !== 'task' ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // آپدیت عنوان
    if ( isset( $_POST['task_name'] ) ) {
        remove_action( 'save_post_task', 'crd_save_task_meta', 10 );
        wp_update_post([
            'ID'         => $post_id,
            'post_title' => sanitize_text_field( $_POST['task_name'] ),
        ]);
        add_action( 'save_post_task', 'crd_save_task_meta', 10, 3 );
    }

    // آپدیت محتوا
    if ( isset( $_POST['task_desc'] ) ) {
        remove_action( 'save_post_task', 'crd_save_task_meta', 10 );
        wp_update_post([
            'ID'           => $post_id,
            'post_content' => sanitize_textarea_field( $_POST['task_desc'] ),
        ]);
        add_action( 'save_post_task', 'crd_save_task_meta', 10, 3 );
    }

    // متاها
    update_post_meta( $post_id, 'task_points',  intval( $_POST['task_points'] ) );
    update_post_meta( $post_id, 'assigned_to',   intval( $_POST['assigned_to'] ) );
    update_post_meta( $post_id, 'task_end',
        str_replace( 'T', ' ', sanitize_text_field( $_POST['task_end'] ) ) . ':00'
    );
}


/**
 * ستون امتیاز در لیست کاربران
 */
add_filter( 'manage_users_columns', 'crd_add_users_points_column' );
function crd_add_users_points_column( $columns ) {
    $columns['total_points'] = 'امتیاز';
    return $columns;
}

add_filter( 'manage_users_custom_column', 'crd_show_users_points_column', 10, 3 );
function crd_show_users_points_column( $output, $column_name, $user_id ) {
    if ( $column_name === 'total_points' ) {
        return intval( get_user_meta( $user_id, 'total_points', true ) );
    }
    return $output;
}

add_filter( 'sortable_users_columns', 'crd_sortable_users_points_column' );
function crd_sortable_users_points_column( $columns ) {
    $columns['total_points'] = 'total_points';
    return $columns;
}

add_action( 'pre_get_users', 'crd_sort_users_by_points' );
function crd_sort_users_by_points( $query ) {
    if ( ! is_admin() ) {
        return;
    }
    if ( $query->get( 'orderby' ) === 'total_points' ) {
        $query->set( 'meta_key', 'total_points' );
        $query->set( 'orderby',  'meta_value_num' );
    }
}

/**
 * فیلد امتیاز در ویرایش پروفایل کاربر
 */
add_action( 'show_user_profile', 'crd_user_points_profile_field' );
add_action( 'edit_user_profile', 'crd_user_points_profile_field' );
function crd_user_points_profile_field( $user ) {
    ?>
    <h3>مدیریت امتیاز کارمند</h3>
    <table class="form-table">
      <tr>
        <th><label for="total_points">امتیاز کل</label></th>
        <td>
          <input type="number" name="total_points" id="total_points"
                 value="<?php echo esc_attr( get_user_meta( $user->ID, 'total_points', true ) ); ?>"
                 class="regular-text" />
          <p class="description">امتیاز کاربر را وارد یا ویرایش کنید.</p>
        </td>
      </tr>
    </table>
    <?php
}

/**
 * ذخیره امتیاز در پروفایل کاربر
 */
add_action( 'personal_options_update', 'crd_save_user_points_profile' );
add_action( 'edit_user_profile_update', 'crd_save_user_points_profile' );
function crd_save_user_points_profile( $user_id ) {
    if ( ! current_user_can( 'edit_user', $user_id ) ) {
        return false;
    }
    if ( isset( $_POST['total_points'] ) ) {
        update_user_meta( $user_id, 'total_points', intval( $_POST['total_points'] ) );
    }
}
