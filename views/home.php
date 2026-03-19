<?php // views/home.php
ob_start(); $pageTitle = APP_NAME . ' — Personalized Gifts for Every Moment'; ?>

<!-- HERO -->
<section style="background:linear-gradient(135deg,#fff5f7 0%,#fdf8f3 55%,#f3f0ff 100%);padding:80px 32px;overflow:hidden;position:relative">
  <div style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center">
    <div>
      <div style="display:inline-block;background:var(--rose-light);color:var(--rose);font-size:12px;font-weight:700;padding:6px 16px;border-radius:99px;letter-spacing:.8px;text-transform:uppercase;margin-bottom:20px">✨ Personalized Just For You</div>
      <h1 style="font-size:clamp(36px,4vw,58px);line-height:1.12;font-weight:700;margin-bottom:18px">Gifts That Say<br><span style="color:var(--rose)">More Than Words</span></h1>
      <p style="font-size:17px;color:var(--warm-gray);margin-bottom:32px;line-height:1.7;max-width:440px">Create one-of-a-kind personalized gifts for every person and every occasion. Add names, photos, and heartfelt messages.</p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;margin-bottom:40px">
        <a href="<?php echo APP_URL; ?>/shop" class="btn btn-lg">Shop All Gifts →</a>
        <a href="<?php echo APP_URL; ?>/shop?sort=popular" class="btn btn-secondary btn-lg">Bestsellers</a>
      </div>
      <div style="display:flex;gap:32px">
        <div><div style="font-family:var(--font-head);font-size:26px;font-weight:700">26K+</div><div style="font-size:12px;color:var(--warm-gray)">Happy Customers</div></div>
        <div><div style="font-family:var(--font-head);font-size:26px;font-weight:700">500+</div><div style="font-size:12px;color:var(--warm-gray)">Unique Designs</div></div>
        <div><div style="font-family:var(--font-head);font-size:26px;font-weight:700">4.9★</div><div style="font-size:12px;color:var(--warm-gray)">Avg Rating</div></div>
      </div>
    </div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
      <?php foreach (array_slice($featured,0,4) as $i=>$p):
        $bg = $p['bg_class']; $t = $i===0?'translateY(20px)':($i===2?'translateY(-12px)':''); ?>
      <div style="background:white;border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-md);<?php echo $t?"transform:{$t}":''; ?>">
        <div class="<?php echo e($bg); ?>" style="aspect-ratio:1;display:flex;align-items:center;justify-content:center;font-size:52px"><?php echo $p['emoji']; ?></div>
        <div style="padding:12px 14px"><div style="font-size:13px;font-weight:600"><?php echo e($p['name']); ?></div><div style="color:var(--rose);font-weight:700;font-size:13px;margin-top:2px"><?php echo formatPrice((float)$p['price'],$geo); ?></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section" style="background:white">
  <div class="section-header"><div class="section-label">Browse by Category</div><h2 class="section-title">What Are You Looking For?</h2></div>
  <div style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:repeat(6,1fr);gap:16px">
    <?php foreach([['mugs','☕','Mugs','120+ designs'],['shirts','👕','T-Shirts','90+ designs'],['blankets','🛌','Blankets','60+ designs'],['canvas','🖼️','Canvas','80+ designs'],['ornaments','🎄','Ornaments','45+ designs'],['puzzles','🧩','Puzzles','30+ designs']] as [$slug,$em,$nm,$ct]): ?>
    <a href="<?php echo APP_URL; ?>/shop?category=<?php echo $slug; ?>" style="background:var(--cream);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px 12px;text-align:center;cursor:pointer;transition:all .2s;text-decoration:none;color:inherit;display:block" onmouseover="this.style.borderColor='var(--rose)';this.style.transform='translateY(-3px)'" onmouseout="this.style.borderColor='var(--border)';this.style.transform='none'">
      <span style="font-size:36px;display:block;margin-bottom:10px"><?php echo $em; ?></span>
      <div style="font-size:13px;font-weight:600"><?php echo $nm; ?></div>
      <div style="font-size:11px;color:var(--warm-gray);margin-top:2px"><?php echo $ct; ?></div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section" style="background:var(--cream)">
  <div class="section-header"><div class="section-label">Trending Now</div><h2 class="section-title">Most Loved Gifts</h2></div>
  <div class="container">
    <?php if($featured): ?>
    <div class="products-grid">
      <?php foreach($featured as $p): include ROOT.'/views/partials/product-card.php'; endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:60px;color:var(--warm-gray)">
      <div style="font-size:48px;margin-bottom:12px">🌍</div>
      <p>No products available in <?php echo $geo['flag'].' '.e($geo['name']); ?> yet.</p>
      <button onclick="giftlyGeo.showModal()" class="btn" style="margin-top:16px">Change Country</button>
    </div>
    <?php endif; ?>
  </div>
  <div style="text-align:center;margin-top:40px"><a href="<?php echo APP_URL; ?>/shop" class="btn btn-lg">View All Gifts →</a></div>
</section>

<!-- HOW IT WORKS -->
<section class="section" style="background:white">
  <div class="section-header"><div class="section-label">Simple Process</div><h2 class="section-title">How It Works</h2><p class="section-subtitle">Create your perfect gift in 4 easy steps</p></div>
  <div style="max-width:960px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:8px;position:relative">
    <div style="position:absolute;top:36px;left:12%;right:12%;height:2px;background:repeating-linear-gradient(90deg,var(--rose) 0,var(--rose) 8px,transparent 8px,transparent 18px)"></div>
    <?php foreach([['🛍️','01','Choose a Product','Browse hundreds of personalized gift categories.'],['✏️','02','Personalize It','Add names, photos, quotes, colors and styles.'],['👁️','03','Preview Design','See your creation live before you order.'],['🚚','04','We Ship It','Fast production, beautiful packaging, fast delivery.']] as [$ic,$n,$t,$d]): ?>
    <div style="text-align:center;padding:0 8px;position:relative;z-index:1">
      <div style="width:72px;height:72px;border-radius:50%;background:var(--rose-light);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;font-size:28px;border:3px solid white;box-shadow:0 4px 20px rgba(232,98,122,.15)"><?php echo $ic; ?></div>
      <div style="font-size:10px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--rose);margin-bottom:6px">Step <?php echo $n; ?></div>
      <div style="font-size:14px;font-weight:600;margin-bottom:6px"><?php echo $t; ?></div>
      <div style="font-size:12px;color:var(--warm-gray);line-height:1.5"><?php echo $d; ?></div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- TRUST -->
<section style="padding:56px 32px;background:var(--rose)">
  <div style="max-width:1280px;margin:0 auto;display:grid;grid-template-columns:repeat(4,1fr);gap:28px;text-align:center">
    <?php foreach([['🚚','Free Shipping $50+','Free delivery on all US orders over $50'],['🔒','Secure Checkout','SSL encrypted. All major cards accepted.'],['🎨','Live Preview','See your design before you buy'],['💬','24/7 Support','We\'re always here to help']] as [$ic,$t,$d]): ?>
    <div style="color:white"><div style="font-size:32px;margin-bottom:10px"><?php echo $ic; ?></div><div style="font-size:16px;font-weight:700;margin-bottom:5px"><?php echo $t; ?></div><div style="font-size:13px;opacity:.85;line-height:1.5"><?php echo $d; ?></div></div>
    <?php endforeach; ?>
  </div>
</section>

<!-- NEWSLETTER -->
<section style="background:var(--dark);padding:72px 32px;text-align:center">
  <h2 style="font-family:var(--font-head);font-size:36px;color:white;margin-bottom:12px">Get 15% Off Your First Order</h2>
  <p style="color:#aaa;font-size:16px;margin-bottom:30px">Subscribe for exclusive deals, new arrivals, and gifting inspiration.</p>
  <div style="display:flex;gap:12px;max-width:480px;margin:0 auto" id="nl-form">
    <input type="email" id="nl-email" placeholder="Enter your email address" style="flex:1;padding:14px 20px;border-radius:99px;border:1.5px solid #444;background:transparent;color:white;font-family:var(--font-body);font-size:14px;outline:none">
    <button class="btn" onclick="subscribeNewsletter()">Subscribe →</button>
  </div>
</section>

<script>
function subscribeNewsletter(){
  const email=document.getElementById('nl-email').value.trim();
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){giftlyToast('Please enter a valid email.','error');return;}
  fetch('<?php echo APP_URL;?>/api/subscribe',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'email='+encodeURIComponent(email)+'&csrf_token='+CSRF})
  .then(r=>r.json()).then(res=>giftlyToast(res.ok?'🎉 Subscribed! Check your inbox for 15% off.':res.msg,'success'))
  .catch(()=>giftlyToast('Subscribed! ✅','success'));
  document.getElementById('nl-email').value='';
}
</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
