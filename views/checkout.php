<?php // views/checkout.php
ob_start(); $pageTitle = 'Checkout — ' . APP_NAME;
$subtotal = Cart::subtotal(); $shipping = Cart::shipping(); $tax = Cart::tax(); $discount = Cart::discount(); $total = Cart::total();
$items = Cart::get(); $saved = $user['addresses'] ?? [];
?>
<div style="background:white;border-bottom:1px solid var(--border);padding:16px 32px;display:flex;align-items:center;justify-content:space-between;max-width:1100px;margin:0 auto">
  <div style="font-family:var(--font-head);font-size:22px;font-weight:700;color:var(--rose)">Gift<span style="color:var(--dark)">ly</span> <span style="font-size:14px;font-weight:400;color:var(--warm-gray)">· Secure Checkout</span></div>
  <div style="font-size:13px;color:var(--warm-gray)">🔒 SSL Encrypted</div>
</div>

<div style="max-width:1100px;margin:0 auto;padding:32px;display:grid;grid-template-columns:1fr 360px;gap:28px;align-items:start">
  <div>
    <?php if($saved): ?>
    <div class="card" style="margin-bottom:20px">
      <div class="card-header"><h3>📍 Delivery Address</h3></div>
      <div class="card-body">
        <?php foreach($saved as $i=>$a): ?>
        <label style="display:flex;align-items:start;gap:10px;padding:12px;border:1.5px solid var(--border);border-radius:10px;cursor:pointer;margin-bottom:8px;transition:border-color .2s" onmouseover="this.style.borderColor='var(--rose)'" onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='var(--border)'">
          <input type="radio" name="saved_addr" value="<?php echo $i; ?>" style="accent-color:var(--rose);margin-top:4px" <?php echo $i===0?'checked':''; ?> onchange="selectSavedAddr(<?php echo $i; ?>)">
          <div>
            <div style="font-size:14px;font-weight:600"><?php echo e($a['name']); ?></div>
            <div style="font-size:13px;color:var(--warm-gray)"><?php echo e($a['street'].', '.$a['city'].', '.$a['state'].' '.$a['zip']); ?></div>
          </div>
        </label>
        <?php endforeach; ?>
        <button onclick="document.getElementById('new-addr').style.display=document.getElementById('new-addr').style.display==='none'?'block':'none'" style="font-size:13px;color:var(--rose);background:none;border:none;cursor:pointer;font-weight:600;padding:0">+ Add a new address</button>
        <div id="new-addr" style="display:none;margin-top:16px">
          <?php include ROOT.'/views/partials/address-form.php'; ?>
        </div>
      </div>
    </div>
    <?php else: ?>
    <div class="card" style="margin-bottom:20px">
      <div class="card-header"><h3>📍 Delivery Address</h3></div>
      <div class="card-body">
        <?php include ROOT.'/views/partials/address-form.php'; ?>
      </div>
    </div>
    <?php endif; ?>

    <div class="card" style="margin-bottom:20px">
      <div class="card-header"><h3>💳 Payment Method</h3></div>
      <div class="card-body">
        <?php foreach([['card','💳','Credit / Debit Card','Visa, Mastercard, Amex'],['paypal','🅿️','PayPal','Pay securely with PayPal'],['cod','💵','Cash on Delivery','Pay when your order arrives']] as [$val,$ico,$nm,$desc]): ?>
        <label style="display:flex;align-items:center;gap:12px;padding:14px;border:1.5px solid var(--border);border-radius:10px;cursor:pointer;margin-bottom:10px;transition:all .2s" onmouseover="this.style.borderColor='var(--rose)'" onmouseout="if(!this.querySelector('input').checked)this.style.borderColor='var(--border)'">
          <input type="radio" name="payment_method" value="<?php echo $val; ?>" style="accent-color:var(--rose)" <?php echo $val==='card'?'checked':''; ?> onchange="showPaymentForm('<?php echo $val; ?>')">
          <span style="font-size:24px"><?php echo $ico; ?></span>
          <div><div style="font-size:14px;font-weight:600"><?php echo $nm; ?></div><div style="font-size:12px;color:var(--warm-gray)"><?php echo $desc; ?></div></div>
        </label>
        <?php endforeach; ?>

        <div id="card-form" style="background:var(--cream);border-radius:10px;padding:16px;margin-top:8px">
          <div class="form-group"><label class="form-label">Cardholder Name</label><input class="form-input" id="card-name" value="<?php echo e($user['name']??''); ?>" placeholder="As on card"></div>
          <div class="form-group"><label class="form-label">Card Number</label><input class="form-input" id="card-number" placeholder="1234 5678 9012 3456" maxlength="19" oninput="fmtCard(this)"></div>
          <div class="form-row">
            <div class="form-group"><label class="form-label">Expiry</label><input class="form-input" id="card-expiry" placeholder="MM/YY" maxlength="5" oninput="fmtExpiry(this)"></div>
            <div class="form-group"><label class="form-label">CVV</label><input class="form-input" id="card-cvv" placeholder="123" maxlength="4" type="password"></div>
          </div>
          <div style="font-size:12px;color:var(--warm-gray);display:flex;align-items:center;gap:6px">🔒 Your card info is encrypted and never stored</div>
        </div>
        <div id="paypal-form" style="display:none;background:var(--cream);border-radius:10px;padding:20px;text-align:center;font-size:14px;color:var(--warm-gray)">You will be redirected to PayPal to complete your payment securely.</div>
        <div id="cod-form" style="display:none;background:var(--cream);border-radius:10px;padding:20px;text-align:center;font-size:14px;color:var(--warm-gray)">Pay in cash when your order arrives. Our delivery agent will collect the amount.</div>
      </div>
    </div>

    <div style="display:flex;gap:12px">
      <a href="<?php echo APP_URL;?>/cart" class="btn btn-secondary">← Back to Cart</a>
      <button class="btn btn-lg" id="place-btn" onclick="placeOrder()" style="flex:1">
        🔒 Place Order — <?php echo formatPrice($total,$geo); ?>
      </button>
    </div>
  </div>

  <!-- ORDER SUMMARY -->
  <div class="summary-card">
    <div style="font-size:16px;font-weight:700;margin-bottom:18px">Order Summary</div>
    <?php foreach($items as $item): $ptags=array_filter(array_values(array_map(fn($k,$v)=>$v&&$k!=='photo'?$v:null,array_keys($item['personalization']??[]),array_values($item['personalization']??[])))); ?>
    <div style="display:flex;gap:10px;align-items:center;margin-bottom:10px">
      <div style="width:42px;height:42px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0" class="<?php echo e($item['bg_class']); ?>"><?php echo $item['emoji']; ?></div>
      <div style="flex:1;font-size:12px;font-weight:600;line-height:1.4"><?php echo e($item['name']); ?> <span style="color:var(--warm-gray);font-weight:400">×<?php echo $item['qty']; ?></span>
        <?php if($ptags): ?><div style="font-size:10px;color:var(--rose)">✏️ <?php echo e(implode(' · ',array_slice(array_values($ptags),0,2))); ?></div><?php endif; ?>
      </div>
      <div style="font-size:13px;font-weight:700;flex-shrink:0"><?php echo formatPrice($item['price']*$item['qty'],$geo); ?></div>
    </div>
    <?php endforeach; ?>
    <div class="divider"></div>
    <div class="summary-row"><span>Subtotal</span><span><?php echo formatPrice($subtotal,$geo); ?></span></div>
    <div class="summary-row"><span>Shipping</span><span style="color:<?php echo $shipping===0?'var(--success)':'inherit'; ?>"><?php echo $shipping===0?'FREE':formatPrice($shipping,$geo); ?></span></div>
    <?php if($discount>0): ?><div class="summary-row" style="color:var(--success)"><span>Discount</span><span>−<?php echo formatPrice($discount,$geo); ?></span></div><?php endif; ?>
    <div class="summary-row"><span>Tax (8%)</span><span><?php echo formatPrice($tax,$geo); ?></span></div>
    <div class="summary-row total"><span>Total</span><span id="order-total"><?php echo formatPrice($total,$geo); ?></span></div>
  </div>
</div>

<input type="hidden" id="final-addr-name" value=""><input type="hidden" id="final-addr-street" value=""><input type="hidden" id="final-addr-city" value=""><input type="hidden" id="final-addr-state" value=""><input type="hidden" id="final-addr-zip" value=""><input type="hidden" id="final-addr-country" value="US"><input type="hidden" id="final-addr-phone" value="">

<script>
const savedAddrs=<?php echo json_encode($saved);?>;
let selectedAddrIdx=0;
function selectSavedAddr(i){selectedAddrIdx=i;}
function showPaymentForm(t){['card','paypal','cod'].forEach(x=>{document.getElementById(x+'-form').style.display=x===t?'block':'none';});}
function fmtCard(el){let v=el.value.replace(/\D/g,'').slice(0,16);el.value=v.replace(/(.{4})/g,'$1 ').trim();}
function fmtExpiry(el){let v=el.value.replace(/\D/g,'');if(v.length>=2)v=v.slice(0,2)+'/'+v.slice(2,4);el.value=v;}

function placeOrder(){
  const pm=document.querySelector('input[name=payment_method]:checked').value;
  if(pm==='card'){
    const num=document.getElementById('card-number').value.replace(/\s/g,'');
    if(num.length<15){giftlyToast('Please enter a valid card number.','error');return;}
    if(document.getElementById('card-expiry').value.length<5){giftlyToast('Please enter the expiry date.','error');return;}
    if(document.getElementById('card-cvv').value.length<3){giftlyToast('Please enter the CVV.','error');return;}
  }
  let addr={};
  const useSaved=savedAddrs.length&&document.getElementById('new-addr')?.style.display==='none';
  if(useSaved){addr=savedAddrs[selectedAddrIdx]||savedAddrs[0];}
  else{
    addr={name:document.getElementById('addr-name')?.value.trim(),street:document.getElementById('addr-street')?.value.trim(),city:document.getElementById('addr-city')?.value.trim(),state:document.getElementById('addr-state')?.value.trim(),zip:document.getElementById('addr-zip')?.value.trim(),country:document.getElementById('addr-country')?.value||'US',phone:document.getElementById('addr-phone')?.value.trim()||''};
    if(!addr.name||!addr.street||!addr.city||!addr.state||!addr.zip){giftlyToast('Please fill in all required address fields.','error');return;}
  }
  const btn=document.getElementById('place-btn');
  btn.disabled=true;btn.innerHTML='<span style="display:inline-block;width:18px;height:18px;border:2px solid rgba(255,255,255,.3);border-top-color:white;border-radius:50%;animation:spin .7s linear infinite;vertical-align:middle;margin-right:8px"></span>Processing...';
  const body=new URLSearchParams({csrf_token:CSRF,payment_method:pm,card_number:pm==='card'?document.getElementById('card-number').value.replace(/\s/g,''):'',address_name:addr.name||'',address_street:addr.street||'',address_city:addr.city||'',address_state:addr.state||'',address_zip:addr.zip||'',address_country:addr.country||'US',address_phone:addr.phone||''});
  fetch('<?php echo APP_URL;?>/checkout/place',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},body:body.toString()})
  .then(r=>r.json()).then(res=>{if(res.ok)window.location.href=APP_URL+res.redirect;else{giftlyToast(res.msg,'error');btn.disabled=false;btn.innerHTML='🔒 Place Order';}})
  .catch(()=>{giftlyToast('Connection error. Please try again.','error');btn.disabled=false;btn.innerHTML='🔒 Place Order';});
}
</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
