<?php // views/auth/login.php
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


<?php // views/auth/register.php
ob_start(); $pageTitle = 'Create Account — ' . APP_NAME; ?>
<div class="auth-wrap">
  <div class="auth-card">
    <div style="text-align:center;margin-bottom:28px"><a href="<?php echo APP_URL;?>/" class="logo" style="font-size:32px">Gift<em>ly</em></a></div>
    <div class="auth-tabs">
      <button class="auth-tab" onclick="location.href='<?php echo APP_URL;?>/login'">Sign In</button>
      <button class="auth-tab active" onclick="location.href='<?php echo APP_URL;?>/register'">Create Account</button>
    </div>
    <h2 style="font-family:var(--font-head);font-size:26px;font-weight:700;margin-bottom:6px">Create account</h2>
    <p style="font-size:14px;color:var(--warm-gray);margin-bottom:24px">Join thousands of happy gift givers</p>
    <form method="POST" action="<?php echo APP_URL;?>/register">
      <input type="hidden" name="csrf_token" value="<?php echo csrf();?>">
      <div class="form-group">
        <label class="form-label">Full Name <span class="req">*</span></label>
        <input class="form-input" type="text" name="name" placeholder="Your full name" required autocomplete="name">
      </div>
      <div class="form-group">
        <label class="form-label">Email Address <span class="req">*</span></label>
        <input class="form-input" type="email" name="email" placeholder="you@example.com" required autocomplete="email">
      </div>
      <div class="form-group">
        <label class="form-label">Password <span class="req">*</span></label>
        <div class="pw-wrap">
          <input class="form-input" type="password" name="password" id="reg-pw" placeholder="Min 8 chars, 1 uppercase, 1 number" required autocomplete="new-password" style="padding-right:44px" oninput="checkStrength(this.value)">
          <button type="button" class="pw-toggle" onclick="togglePw('reg-pw',this)">👁️</button>
        </div>
        <div class="strength-bar"><div class="strength-fill" id="strength-fill" style="width:0"></div></div>
        <div id="strength-text" style="font-size:11px;margin-top:4px;font-weight:600"></div>
        <div style="margin-top:8px">
          <div class="pw-check" id="chk-len">✓ At least 8 characters</div>
          <div class="pw-check" id="chk-upper">✓ One uppercase letter</div>
          <div class="pw-check" id="chk-num">✓ One number</div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Confirm Password <span class="req">*</span></label>
        <div class="pw-wrap">
          <input class="form-input" type="password" name="confirm" id="reg-pw2" placeholder="Repeat password" required autocomplete="new-password" style="padding-right:44px">
          <button type="button" class="pw-toggle" onclick="togglePw('reg-pw2',this)">👁️</button>
        </div>
      </div>
      <button type="submit" class="btn btn-block btn-lg">Create Account →</button>
    </form>
  </div>
</div>
<script>
function togglePw(id,btn){const i=document.getElementById(id);i.type=i.type==='password'?'text':'password';btn.textContent=i.type==='password'?'👁️':'🙈';}
function checkStrength(p){
  const len=p.length>=8,up=/[A-Z]/.test(p),num=/[0-9]/.test(p),sp=/[^A-Za-z0-9]/.test(p);
  document.getElementById('chk-len').className='pw-check'+(len?' ok':'');
  document.getElementById('chk-upper').className='pw-check'+(up?' ok':'');
  document.getElementById('chk-num').className='pw-check'+(num?' ok':'');
  const score=[len,up,num,sp].filter(Boolean).length;
  const colors=['transparent','var(--danger)','var(--warning)','var(--info)','var(--success)'];
  const labels=['','Weak','Fair','Good','Strong ✓'];
  document.getElementById('strength-fill').style.cssText=`width:${score*25}%;background:${colors[score]}`;
  document.getElementById('strength-text').style.color=colors[score];
  document.getElementById('strength-text').textContent=labels[score];
}
</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>


<?php // views/auth/forgot.php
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
