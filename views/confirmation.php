<?php // views/confirmation.php
ob_start(); $pageTitle = 'Order Confirmed — ' . APP_NAME; ?>
<div style="max-width:800px;margin:0 auto;padding:40px 32px">
  <div style="text-align:center;margin-bottom:32px">
    <div style="font-size:72px;margin-bottom:16px">🎉</div>
    <h1 style="font-family:var(--font-head);font-size:32px;font-weight:700;margin-bottom:8px">Order Placed!</h1>
    <p style="font-size:16px;color:var(--warm-gray)">Thank you, <strong><?php echo e($order['address']['name']??''); ?></strong>! Your personalized gifts are being created with love.</p>
    <div style="background:var(--rose-light);color:var(--rose);font-size:16px;font-weight:700;padding:8px 20px;border-radius:99px;display:inline-block;margin-top:12px"><?php echo e($order['id']); ?></div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px">
    <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px">
      <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--warm-gray);margin-bottom:6px">Delivering to</div>
      <div style="font-size:14px;font-weight:600"><?php echo e($order['address']['name']??''); ?></div>
      <div style="font-size:13px;color:var(--warm-gray)"><?php echo e(($order['address']['street']??'').', '.($order['address']['city']??'').', '.($order['address']['state']??'').' '.($order['address']['zip']??'')); ?></div>
    </div>
    <div style="background:var(--cream);border-radius:var(--radius-md);padding:16px">
      <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:var(--warm-gray);margin-bottom:6px">Payment</div>
      <div style="font-size:14px;font-weight:600"><?php echo $order['payment_method']==='card'?'💳 Card ending '.$order['payment_last4']:($order['payment_method']==='paypal'?'🅿️ PayPal':'💵 Cash on Delivery'); ?></div>
      <div style="font-size:13px;color:var(--warm-gray)">Total: <strong><?php echo formatPrice((float)$order['total'],$geo); ?></strong></div>
    </div>
  </div>

  <!-- Items -->
  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3>Order Items</h3></div>
    <div class="card-body" style="padding:0">
      <?php foreach($order['items'] as $item): $ptags=array_filter(array_values(array_map(fn($k,$v)=>$v&&$k!=='photo'?$v:null,array_keys($item['personalization']??[]),array_values($item['personalization']??[])))); ?>
      <div style="display:flex;gap:14px;align-items:center;padding:14px 20px;border-bottom:1px solid var(--border)">
        <div style="width:52px;height:52px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:26px;flex-shrink:0" class="<?php echo e($item['product_bg']); ?>"><?php echo $item['product_emoji']; ?></div>
        <div style="flex:1">
          <div style="font-size:14px;font-weight:600"><?php echo e($item['product_name']); ?></div>
          <?php if($ptags): ?><div class="personalization-tag">✏️ <?php echo e(implode(' · ',array_slice(array_values($ptags),0,3))); ?></div><?php endif; ?>
          <?php if(!empty($item['personalization']['photo'])): ?><div class="personalization-tag">📷 Photo included</div><?php endif; ?>
          <?php if($item['avatar_data']): ?><div class="personalization-tag">🎭 Custom character</div><?php endif; ?>
          <div style="font-size:12px;color:var(--warm-gray);margin-top:4px">Qty: <?php echo $item['qty']; ?></div>
        </div>
        <div style="font-weight:700"><?php echo formatPrice($item['price']*$item['qty'],$geo); ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Timeline -->
  <div class="card" style="margin-bottom:24px">
    <div class="card-header"><h3>Order Timeline</h3></div>
    <div class="card-body">
      <?php foreach([['✅','Order Placed',date('M j, Y',strtotime($order['created_at'])),'var(--success)'],['🎨','Being Personalized','Est. 1–2 business days','var(--border)'],['🚚','Shipped','Est. 3–5 business days','var(--border)'],['📦','Delivered','Est. 7–10 business days','var(--border)']] as [$ico,$lbl,$time,$color]): ?>
      <div style="display:flex;gap:14px;margin-bottom:16px;align-items:start">
        <div style="width:14px;height:14px;border-radius:50%;background:<?php echo $color;?>;flex-shrink:0;margin-top:4px"></div>
        <div><div style="font-size:14px;font-weight:600;color:<?php echo $color==='var(--border)'?'var(--warm-gray)':'var(--dark)';?>"><?php echo $ico.' '.$lbl;?></div><div style="font-size:12px;color:var(--warm-gray)"><?php echo $time;?></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
    <a href="<?php echo APP_URL;?>/account/orders" class="btn">View My Orders</a>
    <a href="<?php echo APP_URL;?>/shop" class="btn btn-secondary">Continue Shopping</a>
  </div>
</div>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
