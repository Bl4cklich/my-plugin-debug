<?php
$current_user = wp_get_current_user();
$args = [
    'post_type' => 'customer',
    'post_status' => 'publish',
    'posts_per_page' => -1
];
$customers = get_posts( $args );
?>
<div class="dashboard">
  <h2>سلام <?php echo esc_html( $current_user->display_name ); ?> 👋</h2>
  <table>
    <thead>
      <tr>
        <th>نام مشتری</th>
        <th>توضیحات</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ( $customers as $c ) : ?>
      <tr>
        <td><?php echo esc_html( $c->post_title ); ?></td>
        <td><?php echo esc_html( wp_trim_words( $c->post_content, 20 ) ); ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
