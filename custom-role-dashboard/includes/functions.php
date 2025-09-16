<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Register CPTs: task & exercise
 */
function crd_register_cpts() {
    register_post_type('task', [
        'label'        => 'تسک‌ها',
        'public'       => true,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-list-view',
        'supports'     => ['title','editor'],
        'rewrite'      => ['slug'=>'task'],
    ]);
    register_post_type('exercise', [
        'label'        => 'تمرین روزانه',
        'public'       => true,
        'show_ui'      => true,
        'show_in_menu' => true,
        'menu_icon'    => 'dashicons-heart',
        'supports'     => ['title','editor'],
        'rewrite'      => ['slug'=>'exercise'],
    ]);
}
add_action('init','crd_register_cpts');


/**
 * Hide WP Admin Bar for 'employee' role (front-end)
 */
add_filter('show_admin_bar', function( $show ){
    if( is_user_logged_in() && current_user_can('employee') ){
        return false;
    }
    return $show;
});


/**
 * Meta-box for CPT 'task'
 */
function crd_task_meta_boxes() {
    add_meta_box('task_details','جزئیات تسک','crd_task_details_cb','task','normal','high');
}
add_action('add_meta_boxes','crd_task_meta_boxes');

function crd_task_details_cb( $post ) {
    wp_nonce_field('crd_save_task_details','crd_task_nonce');
    $assigned_to  = get_post_meta($post->ID,'assigned_to',true);
    $duration     = get_post_meta($post->ID,'task_duration',true);
    $points       = get_post_meta($post->ID,'task_points',true);
    $end_time     = get_post_meta($post->ID,'task_end',true);
    $users        = get_users(['fields'=>['ID','display_name']]);
    ?>
    <p>
      <label>کاربر مسئول:</label><br>
      <select name="assigned_to" style="width:100%">
        <option value="">— انتخاب کنید —</option>
        <?php foreach($users as $u): ?>
          <option value="<?php echo $u->ID?>"
            <?php selected($assigned_to,$u->ID)?>>
            <?php echo esc_html($u->display_name)?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>
    <p>
      <label>مدت زمان (ساعت):</label><br>
      <input type="number" min="0" name="task_duration"
             value="<?php echo esc_attr($duration)?>" style="width:100%">
    </p>
    <p>
      <label>امتیاز تسک:</label><br>
      <input type="number" min="0" name="task_points"
             value="<?php echo esc_attr($points)?>" style="width:100%">
    </p>
    <p>
      <label>زمان پایان:</label><br>
      <input type="datetime-local" name="task_end"
             value="<?php echo $end_time
                ? esc_attr(date('Y-m-d\TH:i',strtotime($end_time)))
                : ''?>"
             style="width:100%">
    </p>
    <?php
}

function crd_save_task_details( $post_id ){
    if( ! isset($_POST['crd_task_nonce'])
     || ! wp_verify_nonce($_POST['crd_task_nonce'],'crd_save_task_details')
     || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
     || get_post_type($post_id)!=='task'
    ) return;

    if(isset($_POST['assigned_to']))
        update_post_meta($post_id,'assigned_to',intval($_POST['assigned_to']));
    if(isset($_POST['task_duration']))
        update_post_meta($post_id,'task_duration',sanitize_text_field($_POST['task_duration']));
    if(isset($_POST['task_points']))
        update_post_meta($post_id,'task_points',intval($_POST['task_points']));
    if(isset($_POST['task_end']))
        update_post_meta($post_id,'task_end',sanitize_text_field($_POST['task_end']));
}
add_action('save_post','crd_save_task_details');


/**
 * Meta-box for CPT 'exercise'
 */
function crd_exercise_meta_boxes() {
    add_meta_box('exercise_details','جزئیات تمرین','crd_exercise_details_cb','exercise','normal','high');
}
add_action('add_meta_boxes','crd_exercise_meta_boxes');

function crd_exercise_details_cb( $post ) {
    wp_nonce_field('crd_save_exercise_details','crd_exercise_nonce');
    $assigned_to = get_post_meta($post->ID,'assigned_to',true);
    $duration    = get_post_meta($post->ID,'exercise_duration',true);
    $points      = get_post_meta($post->ID,'exercise_points',true);
    $end_time    = get_post_meta($post->ID,'exercise_end',true);
    $users       = get_users(['fields'=>['ID','display_name']]);
    ?>
    <p>
      <label>کاربر مسئول:</label><br>
      <select name="assigned_to" style="width:100%">
        <option value="">— انتخاب کنید —</option>
        <?php foreach($users as $u): ?>
          <option value="<?php echo $u->ID?>"
            <?php selected($assigned_to,$u->ID)?>>
            <?php echo esc_html($u->display_name)?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>
    <p>
      <label>مدت زمان (ساعت):</label><br>
      <input type="number" min="0" name="exercise_duration"
             value="<?php echo esc_attr($duration)?>" style="width:100%">
    </p>
    <p>
      <label>امتیاز تمرین:</label><br>
      <input type="number" min="0" name="exercise_points"
             value="<?php echo esc_attr($points)?>" style="width:100%">
    </p>
    <p>
      <label>زمان پایان:</label><br>
      <input type="datetime-local" name="exercise_end"
             value="<?php echo $end_time
                ? esc_attr(date('Y-m-d\TH:i',strtotime($end_time)))
                : ''?>"
             style="width:100%">
    </p>
    <?php
}

function crd_save_exercise_details( $post_id ){
    if( ! isset($_POST['crd_exercise_nonce'])
     || ! wp_verify_nonce($_POST['crd_exercise_nonce'],'crd_save_exercise_details')
     || (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE)
     || get_post_type($post_id)!=='exercise'
    ) return;

    if(isset($_POST['assigned_to']))
        update_post_meta($post_id,'assigned_to',intval($_POST['assigned_to']));
    if(isset($_POST['exercise_duration']))
        update_post_meta($post_id,'exercise_duration',sanitize_text_field($_POST['exercise_duration']));
    if(isset($_POST['exercise_points']))
        update_post_meta($post_id,'exercise_points',intval($_POST['exercise_points']));
    if(isset($_POST['exercise_end']))
        update_post_meta($post_id,'exercise_end',sanitize_text_field($_POST['exercise_end']));
}
add_action('save_post','crd_save_exercise_details');



// نمایش فیلد در پنل مدیریت کاربر
add_action('show_user_profile', 'crd_custom_avatar_field');
add_action('edit_user_profile', 'crd_custom_avatar_field');

function crd_custom_avatar_field($user) {
    $avatar_id = get_user_meta($user->ID, 'custom_avatar', true);
    $avatar_url = $avatar_id ? wp_get_attachment_url($avatar_id) : '';
    ?>
    <h3>عکس پروفایل سفارشی</h3>
    <table class="form-table">
      <tr>
        <th><label for="custom_avatar">انتخاب تصویر</label></th>
        <td>
          <input type="hidden" name="custom_avatar" id="custom_avatar" value="<?php echo esc_attr($avatar_id); ?>">
          <img id="avatar_preview" src="<?php echo esc_url($avatar_url ?: 'https://via.placeholder.com/120'); ?>" style="width:120px;height:120px;border-radius:50%;border:2px solid #ccc;"><br><br>
          <button type="button" class="button" id="select_avatar">انتخاب از رسانه‌ها</button>
        </td>
      </tr>
    </table>
    <script>
      jQuery(document).ready(function($){
        $('#select_avatar').click(function(e){
          e.preventDefault();
          var frame = wp.media({ title: 'انتخاب تصویر پروفایل', multiple: false });
          frame.on('select', function(){
            var attachment = frame.state().get('selection').first().toJSON();
            $('#custom_avatar').val(attachment.id);
            $('#avatar_preview').attr('src', attachment.url);
          });
          frame.open();
        });
      });
    </script>
    <?php
}

// ذخیره‌سازی فیلد
add_action('personal_options_update', 'crd_save_custom_avatar');
add_action('edit_user_profile_update', 'crd_save_custom_avatar');

function crd_save_custom_avatar($user_id) {
    if ( current_user_can('edit_user', $user_id) && isset($_POST['custom_avatar']) ) {
        update_user_meta($user_id, 'custom_avatar', intval($_POST['custom_avatar']));
    }
}



