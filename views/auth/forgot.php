<?php
ob_start(); $pageTitle = 'Forgot Password — ' . APP_NAME; ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div style="text-align:center;margin-bottom:28px"><a href="<?php echo APP_URL;?>/" class="logo" style="font-size:32px">Gift<em>ly</em></a></div>
    <h2 style="font-family:var(--font-head);font-size:26px;font-weight:700;margin-bottom:6px">Reset Password</h2>
    <p style="font-size:14px;color:var(--warm-gray);margin-bottom:24px">Enter your email and we'll send a reset link</p>
    <form method="POST" action="<?php echo APP_URL;?>/forgot-password">
      <input type="hidden" name="csrf_token" value="<?php echo csrf();?>">
      <div class="form-group">
        <label class="form-label">Email Address <span class="req">*</span></label>
        <input class="form-input" type="email" name="email" placeholder="you@example.com" required>
      </div>
      <button type="submit" class="btn btn-block">Send Reset Link →</button>
    </form>
    <div style="text-align:center;margin-top:16px"><a href="<?php echo APP_URL;?>/login" style="font-size:13px;color:var(--rose)">← Back to Sign In</a></div>
  </div>
</div>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>