<?php // views/404.php
ob_start(); $pageTitle = 'Page Not Found — ' . APP_NAME; ?>
<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:40px 20px;text-align:center">
  <div>
    <div style="font-size:80px;margin-bottom:16px">🔍</div>
    <h1 style="font-family:var(--font-head);font-size:32px;font-weight:700;margin-bottom:10px">Page Not Found</h1>
    <p style="font-size:16px;color:var(--warm-gray);margin-bottom:28px">The page you're looking for doesn't exist or has been moved.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="<?php echo APP_URL;?>/" class="btn btn-lg">← Go Home</a>
      <a href="<?php echo APP_URL;?>/shop" class="btn btn-secondary btn-lg">Browse Gifts</a>
    </div>
  </div>
</div>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
