<?php // views/account/dashboard.php
ob_start(); $pageTitle = 'My Account — ' . APP_NAME;
$initials = strtoupper(implode('',array_map(fn($n)=>$n[0],explode(' ',$user['name']))));
$totalSpent = array_reduce($orders,fn($s,$o)=>$s+(float)$o['total'],0);
?>
<div class="dash-layout">
  <!-- SIDEBAR -->
  <aside class="dash-sidebar">
    <div style="text-align:center;padding-bottom:20px;border-bottom:1px solid var(--border);margin-bottom:16px">
      <div class="user-avatar"><?php echo e(substr($initials,0,2)); ?></div>
      <div style="font-size:16px;font-weight:700"><?php echo e($user['name']); ?></div>
      <div style="font-size:12px;color:var(--warm-gray)"><?php echo e($user['email']); ?></div>
    </div>
    <a href="<?php echo APP_URL;?>/account" class="dash-nav-item active">🏠 Overview</a>
    <a href="<?php echo APP_URL;?>/account/orders" class="dash-nav-item">📦 My Orders</a>
    <a href="<?php echo APP_URL;?>/account/wishlist" class="dash-nav-item">❤️ Wishlist</a>
    <a href="<?php echo APP_URL;?>/account/addresses" class="dash-nav-item">📍 Addresses</a>
    <a href="<?php echo APP_URL;?>/account/profile" class="dash-nav-item">👤 Profile</a>
    <div class="divider"></div>
    <a href="<?php echo APP_URL;?>/logout" class="dash-nav-item danger">🚪 Sign Out</a>
  </aside>

  <!-- CONTENT -->
  <div>
    <h1 style="font-family:var(--font-head);font-size:28px;font-weight:700;margin-bottom:6px">Welcome back, <?php echo e(explode(' ',$user['name'])[0]); ?>! 👋</h1>
    <p style="font-size:14px;color:var(--warm-gray);margin-bottom:24px">Here's a summary of your Giftly account</p>

    <div class="stats-row">
      <div class="stat-card"><div style="font-size:28px">📦</div><div class="stat-val"><?php echo count($orders); ?></div><div class="stat-lbl">Total Orders</div></div>
      <div class="stat-card"><div style="font-size:28px">💰</div><div class="stat-val"><?php echo formatPrice($totalSpent, getCurrentGeo()); ?></div><div class="stat-lbl">Total Spent</div></div>
      <div class="stat-card"><div style="font-size:28px">❤️</div><div class="stat-val"><?php echo count($user['wishlist']??[]); ?></div><div class="stat-lbl">Wishlist</div></div>
      <div class="stat-card"><div style="font-size:28px">⭐</div><div class="stat-val">4.9</div><div class="stat-lbl">Avg Rating Given</div></div>
    </div>

    <div style="font-size:15px;font-weight:700;margin-bottom:14px">Recent Orders</div>
    <?php if($orders): foreach(array_slice($orders,0,3) as $o):
      $tagMap=['processing'=>'tag-warning','shipped'=>'tag-info','delivered'=>'tag-success','cancelled'=>'tag-danger'];
      $tag = $tagMap[$o['status']] ?? 'tag-gray'; ?>
    <div class="order-card" onclick="window.location.href='<?php echo APP_URL;?>/account/order/<?php echo e($o['id']);?>'">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;flex-wrap:wrap;gap:8px">
        <div>
          <div style="font-size:14px;font-weight:700;color:var(--rose)"><?php echo e($o['id']); ?></div>
          <div style="font-size:12px;color:var(--warm-gray)"><?php echo date('M j, Y',strtotime($o['created_at'])); ?></div>
        </div>
        <span class="tag <?php echo $tag; ?>"><?php echo ucfirst($o['status']); ?></span>
      </div>
      <div style="display:flex;gap:8px;margin-bottom:10px">
        <?php foreach($o['items'] as $item): ?>
        <div style="width:42px;height:42px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:22px" class="<?php echo e($item['product_bg']); ?>" title="<?php echo e($item['product_name']); ?>"><?php echo $item['product_emoji']; ?></div>
        <?php endforeach; ?>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">
        <span style="font-size:13px;color:var(--warm-gray)"><?php echo count($o['items']); ?> item<?php echo count($o['items'])!==1?'s':''; ?></span>
        <span style="font-size:15px;font-weight:700"><?php echo formatPrice((float)$o['total'],getCurrentGeo()); ?></span>
      </div>
    </div>
    <?php endforeach; else: ?>
    <div style="text-align:center;padding:40px;background:white;border-radius:var(--radius-lg);border:1px solid var(--border)">
      <div style="font-size:48px;margin-bottom:12px">📦</div>
      <p style="color:var(--warm-gray)">No orders yet. <a href="<?php echo APP_URL;?>/shop" style="color:var(--rose)">Start shopping →</a></p>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
