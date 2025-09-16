<?php
// فرم ورود نقش‌محور
?>
<div class="container">
  <div class="login-box">
    <form 
      method="post" 
      action="<?php echo esc_url( site_url( '?page_id=2' ) ); ?>" 
      class="form"
    >
      <div class="logo">
        <img 
          src="<?php echo plugins_url('assets/images/logo.svg', __FILE__); ?>" 
          alt="لوگو" 
        />
      </div>

      <span class="header">ورود به سامانه</span>

      <?php if ( isset( $_GET['login'] ) ): ?>
        <p class="error">نام کاربری یا گذرواژه اشتباه است.</p>
      <?php elseif ( isset( $_GET['role_mismatch'] ) ): ?>
        <p class="error">نقش انتخاب‌شده با نقش حساب کاربری مطابقت ندارد.</p>
      <?php endif; ?>

      <select name="crd_role" class="input" required>
        <option value="">نقش خود را انتخاب کنید</option>
        <option value="employee">کارمند</option>
        <option value="sales_rep">تیم فروش</option>
      </select>

      <input
        type="text"
        name="crd_user"
        placeholder="نام کاربری یا ایمیل"
        class="input"
        required
      />

      <input
        type="password"
        name="crd_pass"
        placeholder="گذرواژه"
        class="input"
        required
      />

      <label class="input remember">
        <input type="checkbox" name="crd_remember" />
        مرا به خاطر بسپار
      </label>

      <?php wp_nonce_field( 'crd_login', 'crd_login_nonce' ); ?>

      <button type="submit" class="button sign-in">ورود</button>
    </form>
  </div>
</div>
