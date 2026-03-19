<?php
// views/product.php
$pageTitle = $product['name'] . ' — ' . APP_NAME;
$hasAvatar = !empty($avatarConfig);
$fields    = $product['fields'] ?? [];
ob_start();
?>
<style>
.bg-mug{background:linear-gradient(135deg,#fde8ec,#fff0f3)}.bg-blanket{background:linear-gradient(135deg,#e8f4fd,#f0f8ff)}.bg-shirt{background:linear-gradient(135deg,#f0fde8,#f5fff0)}.bg-canvas{background:linear-gradient(135deg,#fdf4e8,#fffaf0)}.bg-ornament{background:linear-gradient(135deg,#fde8f5,#fff0fa)}.bg-puzzle{background:linear-gradient(135deg,#e8fde8,#f0fff0)}.bg-decor{background:linear-gradient(135deg,#f8f4e8,#fffbf0)}
</style>

<div class="breadcrumb">
  <a href="<?php echo APP_URL; ?>/">Home</a> /
  <a href="<?php echo APP_URL; ?>/shop">Shop</a> /
  <?php echo e($product['name']); ?>
</div>

<div class="single-product-layout">

  <!-- ══ LEFT: PREVIEW ══ -->
  <div class="product-gallery-panel">
    <div class="preview-canvas-wrap <?php echo e($product['bg_class']); ?>" id="preview-stage">
      <canvas id="preview-canvas" width="600" height="600"></canvas>
    </div>

    <!-- Thumbnails -->
    <div class="product-gallery-thumbs">
      <div class="gallery-thumb <?php echo e($product['bg_class']); ?> active" onclick="selectThumb(0,this)"
           style="display:flex;align-items:center;justify-content:center;font-size:28px">
        <?php echo $product['emoji']; ?>
      </div>
      <?php foreach ($images as $img): ?>
      <div class="gallery-thumb" onclick="selectThumb(<?php echo $img['id']; ?>,this)">
        <img src="<?php echo APP_URL . '/assets/uploads/products/' . e($img['filename']); ?>"
             alt="<?php echo e($img['alt'] ?? $product['name']); ?>">
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Geo note -->
    <?php if ($geo['code'] !== 'US'): ?>
    <div class="geo-note-box">
      ℹ️ Prices in <?php echo e($geo['currency']); ?> are estimates only. You'll be charged in USD at checkout.
    </div>
    <?php endif; ?>
  </div>

  <!-- ══ RIGHT: INFO ══ -->
  <div class="product-info-panel">
    <?php
    $terms    = ['mugs'=>'Mugs','shirts'=>'T-Shirts','blankets'=>'Blankets','canvas'=>'Canvas Prints','ornaments'=>'Ornaments','puzzles'=>'Puzzles','decor'=>'Home Decor'];
    $catLabel = $terms[$product['category']] ?? ucfirst($product['category']);
    $rating   = (float)$product['rating'];
    $stars    = str_repeat('★',(int)round($rating)) . str_repeat('☆',5-(int)round($rating));
    $price    = formatPrice((float)$product['price'], $geo);
    $oldPrice = $product['old_price'] ? formatPrice((float)$product['old_price'], $geo) : null;
    $savings  = $product['old_price'] ? formatPrice((float)$product['old_price'] - (float)$product['price'], $geo) : null;
    ?>

    <div class="p-category"><?php echo e($catLabel); ?></div>
    <h1 class="product-title"><?php echo e($product['name']); ?></h1>

    <div class="p-rating-row">
      <span class="stars"><?php echo $stars; ?></span>
      <span style="font-size:13px;color:var(--warm-gray)">
        <strong><?php echo $rating; ?></strong> · <?php echo number_format($product['reviews']); ?> reviews
      </span>
      <span style="font-size:12px;color:var(--success);font-weight:600">
        ✅ <?php echo number_format($product['sold']); ?>+ sold
      </span>
    </div>

    <div class="p-price">
      <?php if ($oldPrice): ?><span class="old"><?php echo $oldPrice; ?></span><?php endif; ?>
      <span id="disp-price"><?php echo $price; ?></span>
    </div>
    <?php if ($savings): ?>
    <div class="p-savings">You save <?php echo $savings; ?>! 🎉</div>
    <?php endif; ?>

    <p style="font-size:14px;color:var(--warm-gray);line-height:1.8;margin-bottom:18px">
      <?php echo nl2br(e($product['description'])); ?>
    </p>

    <!-- DELIVER TO BAR -->
    <div class="deliver-bar" onclick="giftlyGeo.showModal()">
      <span style="font-size:22px" id="db-flag"><?php echo $geo['flag']; ?></span>
      <div>
        <div style="font-size:11px;color:var(--warm-gray)">Deliver to</div>
        <div style="font-size:14px;font-weight:700" id="db-country"><?php echo e($geo['name']); ?></div>
      </div>
      <span style="margin-left:auto;color:var(--rose);font-size:12px;font-weight:700">Change ›</span>
    </div>

    <!-- ══ AVATAR CUSTOMIZER (if configured) ══ -->
    <?php if ($hasAvatar): ?>
    <div class="giftly-personalizer" id="avatar-section">
      <div class="personalizer-title">🎭 Customize Your Character</div>
      <div id="avatar-controls"></div>
    </div>
    <?php endif; ?>

    <!-- ══ TEXT/PHOTO PERSONALIZER ══ -->
    <?php if (!empty($fields)): ?>
    <div class="giftly-personalizer" id="text-personalizer">
      <div class="personalizer-title">✏️ Personalize Your Gift <span class="req-note">* Required</span></div>
      <?php foreach ($fields as $field): ?>
        <?php include __DIR__ . '/partials/personalizer-field.php'; ?>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- QTY -->
    <div class="qty-row">
      <span style="font-size:13px;font-weight:700">Qty:</span>
      <div class="qty-ctrl">
        <button type="button" onclick="changeQty(-1)">−</button>
        <span id="qty-val">1</span>
        <button type="button" onclick="changeQty(1)">+</button>
      </div>
      <span style="font-size:13px;color:var(--warm-gray)">
        Stock: <strong style="color:var(--success)"><?php echo $product['stock'] > 0 ? $product['stock'] : 'Limited'; ?></strong>
      </span>
    </div>

    <!-- CTA BUTTONS -->
    <div class="cta-row">
      <button class="btn" id="add-cart-btn" onclick="addToCart(false)">
        🛒 Add to Cart — <span id="cta-price"><?php echo $price; ?></span>
      </button>
      <button class="btn" style="background:var(--success)" onclick="addToCart(true)">
        ⚡ Buy Now
      </button>
      <button class="icon-btn" id="wl-btn" style="width:52px;height:52px;border-radius:10px;flex-shrink:0"
              onclick="toggleWishlist(<?php echo $product['id']; ?>, this)">
        <?php echo in_array($product['id'], User::current()['wishlist'] ?? []) ? '❤️' : '🤍'; ?>
      </button>
    </div>

    <div class="trust-micro">
      <span>🚚 Free shipping $50+</span>
      <span>🎨 2–4 day production</span>
      <span>↩️ 30-day returns</span>
      <span>🔒 Secure checkout</span>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button class="tab-btn active" onclick="switchTab('details',this)">Details</button>
      <button class="tab-btn" onclick="switchTab('reviews',this)">Reviews (<?php echo count($reviews); ?>)</button>
      <button class="tab-btn" onclick="switchTab('shipping',this)">Shipping</button>
    </div>
    <div class="tab-content active" id="tab-details">
      <ul style="font-size:14px;color:var(--warm-gray);line-height:2.2;padding-left:18px">
        <li>Premium quality — professionally printed to order</li>
        <li>Each item uniquely personalized just for you</li>
        <li>Arrives in beautiful gift-ready packaging</li>
        <li>100% satisfaction guarantee</li>
      </ul>
    </div>
    <div class="tab-content" id="tab-reviews">
      <?php foreach (array_slice($reviews,0,5) as $r): ?>
      <div class="review-card">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
          <div>
            <strong style="font-size:14px"><?php echo e($r['name']); ?></strong>
            <?php if ($r['verified']): ?><span class="verified-badge">✓ Verified</span><?php endif; ?>
            <div style="color:#f4a623;font-size:13px"><?php echo str_repeat('★',$r['rating']); ?></div>
          </div>
          <span style="font-size:12px;color:var(--warm-gray)"><?php echo date('M j, Y',strtotime($r['created_at'])); ?></span>
        </div>
        <p style="font-size:14px;color:var(--warm-gray);line-height:1.6">"<?php echo e($r['text']); ?>"</p>
      </div>
      <?php endforeach; ?>
      <?php if(empty($reviews)): ?><p style="color:var(--warm-gray);padding:20px 0">No reviews yet. Be the first!</p><?php endif; ?>
    </div>
    <div class="tab-content" id="tab-shipping">
      <table style="font-size:14px;width:100%;border-collapse:collapse">
        <tr style="border-bottom:1px solid var(--border)"><td style="padding:12px 0;font-weight:700;width:160px">Standard</td><td style="padding:12px 0;color:var(--warm-gray)">5–7 business days · <?php echo formatPrice(5.99,$geo); ?> (free over <?php echo formatPrice(50,$geo); ?>)</td></tr>
        <tr style="border-bottom:1px solid var(--border)"><td style="padding:12px 0;font-weight:700">Express</td><td style="padding:12px 0;color:var(--warm-gray)">2–3 business days · <?php echo formatPrice(12.99,$geo); ?></td></tr>
        <tr><td style="padding:12px 0;font-weight:700">Production</td><td style="padding:12px 0;color:var(--warm-gray)">2–4 business days before shipping</td></tr>
      </table>
    </div>

  </div>
</div>

<!-- ══ RELATED PRODUCTS ══ -->
<?php if (!empty($related)): ?>
<div style="max-width:1200px;margin:0 auto;padding:0 32px 64px">
  <h2 style="font-family:var(--font-head);font-size:24px;font-weight:700;margin-bottom:20px">You May Also Like</h2>
  <div class="products-grid">
    <?php foreach ($related as $p): ?>
    <?php include __DIR__ . '/partials/product-card.php'; ?>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<!-- Product data for JS -->
<script>
const PRODUCT = {
  id:      <?php echo $product['id']; ?>,
  name:    <?php echo json_encode($product['name']); ?>,
  price:   <?php echo $product['price']; ?>,
  emoji:   <?php echo json_encode($product['emoji']); ?>,
  bgClass: <?php echo json_encode($product['bg_class']); ?>,
  fields:  <?php echo json_encode($fields); ?>,
  stock:   <?php echo $product['stock']; ?>,
};
<?php if ($hasAvatar): ?>
const AVATAR_CONFIG = <?php echo json_encode($avatarConfig); ?>;
<?php endif; ?>
</script>

<?php
$content = ob_get_clean();
$extraScripts = '<script src="' . APP_URL . '/assets/js/customizer.js"></script>';
include ROOT . '/views/layouts/main.php';
