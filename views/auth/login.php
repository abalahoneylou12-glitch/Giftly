<?php
ob_start(); $pageTitle = 'Sign In — ' . APP_NAME; ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div style="text-align:center;margin-bottom:28px"><a href="<?php echo APP_URL;?>/" class="logo" style="font-size:32px">Gift<em>ly</em></a></div>
    <div class="auth-tabs">
      <button class="auth-tab active" onclick="location.href='<?php echo APP_URL;?>/login'">Sign In</button>
      <button class="auth-tab" onclick="location.href='<?php echo APP_URL;?>/register'">Create Account</button>
    </div>
    <h2 style="font-family:var(--font-head);font-size:26px;font-weight:700;margin-bottom:6px">Welcome back</h2>
    <p style="font-size:14px;color:var(--warm-gray);margin-bottom:24px">Sign in to your Giftly account</p>
    <form method="POST" action="<?php echo APP_URL;?>/login">
      <input type="hidden" name="csrf_token" value="<?php echo csrf();?>">
      <div class="form-group">
        <label class="form-label">Email Address <span class="req">*</span></label>
        <input class="form-input" type="email" name="email" placeholder="you@example.com" required autocomplete="email">
      </div>
      <div class="form-group">
        <label class="form-label">Password <span class="req">*</span></label>
        <div class="pw-wrap">
          <input class="form-input" type="password" name="password" id="pw" placeholder="Your password" required autocomplete="current-password" style="padding-right:44px">
          <button type="button" class="pw-toggle" onclick="togglePw('pw',this)">👁️</button>
        </div>
      </div>
      <a href="<?php echo APP_URL;?>/forgot-password" style="font-size:13px;color:var(--rose);display:block;text-align:right;margin-top:-10px;margin-bottom:16px">Forgot password?</a>
      <button type="submit" class="btn btn-block btn-lg">Sign In →</button>
    </form>
    <div style="text-align:center;margin-top:20px;font-size:13px;color:var(--warm-gray)">
      Don't have an account? <a href="<?php echo APP_URL;?>/register" style="color:var(--rose);font-weight:600">Create one</a>
    </div>
    <div style="margin-top:16px;padding:14px;background:var(--cream);border-radius:10px;font-size:12px;color:var(--warm-gray)">
      <strong>Demo:</strong> admin@giftly.com / Admin@1234
    </div>
  </div>
</div>
<script>function togglePw(id,btn){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';btn.textContent=i.type==='password'?'👁️':'🙈';}</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>