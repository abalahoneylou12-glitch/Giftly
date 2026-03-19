<?php // views/admin/dashboard.php
ob_start(); $pageTitle = 'Admin — ' . APP_NAME; ?>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-brand"><div class="logo" style="font-size:22px">Gift<em>ly</em></div><div style="font-size:11px;color:#666;margin-top:3px;letter-spacing:1px;text-transform:uppercase">Admin Console</div></div>
    <nav style="padding:14px 10px">
      <div class="admin-section">Main</div>
      <a href="<?php echo APP_URL;?>/admin" class="admin-nav-item active">📊 Dashboard</a>
      <a href="<?php echo APP_URL;?>/admin/orders" class="admin-nav-item">📦 Orders</a>
      <a href="<?php echo APP_URL;?>/admin/products" class="admin-nav-item">🎁 Products</a>
      <a href="<?php echo APP_URL;?>/admin/customers" class="admin-nav-item">👥 Customers</a>
      <div class="admin-section">Tools</div>
      <a href="<?php echo APP_URL;?>/admin/coupons" class="admin-nav-item">🏷️ Coupons</a>
      <div class="admin-section">Account</div>
      <a href="<?php echo APP_URL;?>/" class="admin-nav-item">🏠 View Store</a>
      <a href="<?php echo APP_URL;?>/logout" class="admin-nav-item" style="color:#e87a7a">🚪 Sign Out</a>
    </nav>
  </aside>
  <div class="admin-main">
    <div class="admin-topbar">
      <div style="font-size:16px;font-weight:700">Dashboard</div>
      <div style="display:flex;align-items:center;gap:12px">
        <a href="<?php echo APP_URL;?>/admin/products/new" class="btn btn-sm">+ Add Product</a>
        <div style="width:32px;height:32px;border-radius:50%;background:var(--rose);color:white;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700"><?php echo e(strtoupper(substr($user['name']??'A',0,1))); ?></div>
      </div>
    </div>
    <div class="admin-content">
      <!-- KPIs -->
      <div class="kpi-row">
        <div class="kpi-card"><div style="font-size:28px">💰</div><div class="kpi-val"><?php echo formatPrice($stats['revenue'],getCurrentGeo()); ?></div><div class="kpi-label">Total Revenue</div></div>
        <div class="kpi-card"><div style="font-size:28px">📦</div><div class="kpi-val"><?php echo $stats['orders']; ?></div><div class="kpi-label">Total Orders</div></div>
        <div class="kpi-card"><div style="font-size:28px">👥</div><div class="kpi-val"><?php echo $stats['customers']; ?></div><div class="kpi-label">Customers</div></div>
        <div class="kpi-card"><div style="font-size:28px">🎁</div><div class="kpi-val"><?php echo $stats['products']; ?></div><div class="kpi-label">Products</div></div>
      </div>
      <div class="grid-2">
        <!-- Recent Orders -->
        <div class="data-table-wrap">
          <div class="table-toolbar"><strong style="font-size:14px">Recent Orders</strong> <a href="<?php echo APP_URL;?>/admin/orders" style="font-size:13px;color:var(--rose);margin-left:auto">View all →</a></div>
          <table><thead><tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
          <tbody>
            <?php foreach(array_slice($recentOrders,0,8) as $o): $tagMap=['processing'=>'tag-warning','shipped'=>'tag-info','delivered'=>'tag-success','cancelled'=>'tag-danger']; ?>
            <tr onclick="window.location.href='<?php echo APP_URL;?>/admin/order/<?php echo e($o['id']);?>'" style="cursor:pointer">
              <td style="color:var(--rose);font-weight:600;font-size:12px"><?php echo e($o['id']); ?></td>
              <td><?php echo e($o['customer_name']??$o['guest_email']??'Guest'); ?></td>
              <td><strong><?php echo formatPrice((float)$o['total'],getCurrentGeo()); ?></strong></td>
              <td><span class="tag <?php echo $tagMap[$o['status']]??'tag-gray'; ?>"><?php echo ucfirst($o['status']); ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody></table>
        </div>
        <!-- Top Products -->
        <div class="data-table-wrap">
          <div class="table-toolbar"><strong style="font-size:14px">Top Products</strong></div>
          <div style="padding:16px 20px">
            <div class="bar-chart">
              <?php $topProds = array_slice(usort($products,fn($a,$b)=>$b['sold']-$a['sold']) ?: $products, 0, 6);
              $maxSold = max(array_column($products,'sold') ?: [1]);
              foreach(array_slice($products,0,6) as $p): ?>
              <div class="bar-row">
                <div class="bar-label"><?php echo $p['emoji'].' '.e(implode(' ',array_slice(explode(' ',$p['name']),0,2))); ?></div>
                <div class="bar-track"><div class="bar-fill" style="width:<?php echo round($p['sold']/$maxSold*100); ?>%"><?php echo $p['sold']; ?></div></div>
                <div class="bar-amt"><?php echo formatPrice($p['price']*$p['sold'],getCurrentGeo()); ?></div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
