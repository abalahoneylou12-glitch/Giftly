<?php // views/cart.php
ob_start(); $pageTitle = 'Cart — ' . APP_NAME;
$subtotal = Cart::subtotal(); $shipping = Cart::shipping(); $tax = Cart::tax(); $discount = Cart::discount(); $total = Cart::total();
$coupon = $_SESSION['coupon'] ?? null;
$threshold = 50; $progress = min(100, ($subtotal / $threshold) * 100);
?>
<div style="max-width:1280px;margin:0 auto;padding:16px 32px 0;font-size:13px;color:var(--warm-gray)">
  <a href="<?php echo APP_URL;?>/" style="color:var(--rose)">Home</a> / Cart
</div>
<div class="cart-layout">
  <div>
    <div class="card">
      <div class="card-header"><h3>🛒 Your Cart (<?php echo Cart::count(); ?> item<?php echo Cart::count()!==1?'s':''; ?>)</h3></div>
      <div class="card-body" style="padding:0">
        <?php if($items): foreach($items as $id=>$item):
          $ptags = array_filter(array_map(fn($k,$v)=>$v&&$k!=='photo'?$v:null,array_keys($item['personalization']??[]),array_values($item['personalization']??[])));
          $ptags = array_slice(array_values($ptags),0,3);
        ?>
        <div class="cart-item" style="padding:16px 24px">
          <div class="cart-item-img <?php echo e($item['bg_class']); ?>"><?php echo $item['emoji']; ?></div>
          <div style="flex:1">
            <div class="cart-item-name"><?php echo e($item['name']); ?></div>
            <?php if($ptags): ?><div class="personalization-tag">✏️ <?php echo e(implode(' · ',array_slice($ptags,0,2))); ?></div><?php endif; ?>
            <?php if(!empty($item['personalization']['photo'])): ?><div class="personalization-tag">📷 Photo included</div><?php endif; ?>
            <?php if(!empty($item['avatar_data'])): ?><div class="personalization-tag">🎭 Custom character</div><?php endif; ?>
            <?php if(!empty($item['personalization']['size'])): ?><div style="font-size:12px;color:var(--warm-gray);margin-top:4px">Size: <?php echo e($item['personalization']['size']); ?></div><?php endif; ?>
            <div style="display:flex;align-items:center;gap:12px;margin-top:10px">
              <div style="display:flex;align-items:center;border:1px solid var(--border);border-radius:8px;overflow:hidden">
                <button onclick="cartUpdate('<?php echo e($id);?>',<?php echo $item['qty']-1;?>)" style="width:32px;height:32px;border:none;background:none;cursor:pointer;font-size:16px;font-weight:700">−</button>
                <span style="width:36px;text-align:center;font-size:13px;font-weight:600"><?php echo $item['qty']; ?></span>
                <button onclick="cartUpdate('<?php echo e($id);?>',<?php echo $item['qty']+1;?>)" style="width:32px;height:32px;border:none;background:none;cursor:pointer;font-size:16px;font-weight:700">+</button>
              </div>
              <button onclick="cartRemove('<?php echo e($id);?>')" style="background:none;border:none;cursor:pointer;color:#ccc;font-size:20px;transition:color .2s" onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='#ccc'">🗑️</button>
            </div>
          </div>
          <div style="text-align:right;flex-shrink:0">
            <div style="font-size:17px;font-weight:700"><?php echo formatPrice($item['price']*$item['qty'],$geo); ?></div>
            <div style="font-size:11px;color:var(--warm-gray)"><?php echo formatPrice($item['price'],$geo); ?> each</div>
          </div>
        </div>
        <?php endforeach; else: ?>
        <div style="text-align:center;padding:60px">
          <div style="font-size:60px;margin-bottom:16px">🛒</div>
          <h3 style="font-size:22px;margin-bottom:8px">Your cart is empty</h3>
          <a href="<?php echo APP_URL;?>/shop" class="btn" style="margin-top:16px">Browse Gifts →</a>
        </div>
        <?php endif; ?>
      </div>
      <?php if($items): ?>
      <div style="padding:16px 24px;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
        <a href="<?php echo APP_URL;?>/shop" style="font-size:13px;color:var(--rose)">← Continue Shopping</a>
        <a href="<?php echo APP_URL;?>/checkout" class="btn btn-lg">Proceed to Checkout →</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <?php if($items): ?>
  <div class="summary-card">
    <div style="font-size:16px;font-weight:700;margin-bottom:18px">Order Summary</div>
    <!-- Free shipping progress -->
    <?php if($shipping > 0): $remaining = $threshold - $subtotal; ?>
    <div class="free-ship-progress">
      <div style="font-size:12px;color:var(--rose);font-weight:600">Add <?php echo formatPrice($remaining,$geo); ?> more for FREE shipping!</div>
      <div class="progress-bar"><div class="progress-fill" style="width:<?php echo $progress; ?>%"></div></div>
    </div>
    <?php else: ?>
    <div style="font-size:12px;color:var(--success);font-weight:600;margin-bottom:10px">🎉 You qualify for free shipping!</div>
    <?php endif; ?>
    <div class="coupon-row">
      <input class="coupon-input" type="text" id="coupon-code" placeholder="COUPON CODE" value="<?php echo $coupon?e($coupon['code']):''; ?>">
      <button class="btn btn-sm btn-secondary" onclick="applyCoupon()">Apply</button>
    </div>
    <div class="divider"></div>
    <div class="summary-row"><span>Subtotal</span><span><?php echo formatPrice($subtotal,$geo); ?></span></div>
    <div class="summary-row"><span>Shipping</span><span style="color:<?php echo $shipping===0?'var(--success)':'inherit'; ?>"><?php echo $shipping===0?'FREE':formatPrice($shipping,$geo); ?></span></div>
    <?php if($discount > 0): ?>
    <div class="summary-row" style="color:var(--success)"><span>Coupon (<?php echo e($coupon['code']); ?>)</span><span>−<?php echo formatPrice($discount,$geo); ?></span></div>
    <?php endif; ?>
    <div class="summary-row"><span>Tax (8%)</span><span><?php echo formatPrice($tax,$geo); ?></span></div>
    <div class="summary-row total"><span>Total</span><span><?php echo formatPrice($total,$geo); ?></span></div>
    <?php if($geo['code'] !== 'US'): ?>
    <div style="font-size:11px;color:var(--warm-gray);margin-top:8px">ℹ️ Prices in <?php echo $geo['currency']; ?> are estimates. Charged in USD.</div>
    <?php endif; ?>
    <a href="<?php echo APP_URL;?>/checkout" class="btn btn-block btn-lg" style="margin-top:16px">🔒 Secure Checkout →</a>
    <div style="display:flex;gap:16px;justify-content:center;margin-top:12px;font-size:11px;color:var(--warm-gray)">
      <span>🔒 SSL Secure</span><span>↩️ 30-day returns</span>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
function cartUpdate(cartId,qty){
  fetch('<?php echo APP_URL;?>/cart/update',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},body:`csrf_token=${CSRF}&cart_id=${cartId}&qty=${qty}`})
  .then(r=>r.json()).then(()=>window.location.reload());
}
function cartRemove(cartId){
  fetch('<?php echo APP_URL;?>/cart/remove',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},body:`csrf_token=${CSRF}&cart_id=${cartId}`})
  .then(r=>r.json()).then(()=>window.location.reload());
}
function applyCoupon(){
  const code=document.getElementById('coupon-code').value.trim();
  if(!code){giftlyToast('Enter a coupon code.','warning');return;}
  fetch('<?php echo APP_URL;?>/cart/coupon',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},body:`csrf_token=${CSRF}&code=${encodeURIComponent(code)}`})
  .then(r=>r.json()).then(res=>{giftlyToast(res.msg,res.ok?'success':'error');if(res.ok)setTimeout(()=>window.location.reload(),700);});
}
</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
