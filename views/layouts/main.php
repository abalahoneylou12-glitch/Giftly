<?php
// views/layouts/main.php
// Usage: ob_start(); include 'views/page.php'; $content = ob_get_clean(); include 'views/layouts/main.php';
$countries = require ROOT . '/config/countries.php';
$geo       = getCurrentGeo();
$cartCount = Cart::count();
$user      = User::current();
$flash_success = getFlash('success');
$flash_error   = getFlash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?php echo e($pageTitle ?? APP_NAME . ' — Personalized Gifts'); ?></title>
<meta name="description" content="<?php echo e($pageDesc ?? 'Create one-of-a-kind personalized gifts for every person and every occasion.'); ?>">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo APP_URL; ?>/assets/css/giftly.css">
</head>
<body>

<!-- ══ GEO TOP BAR ══ -->
<div id="geo-top-bar">
  <div class="geo-inner">
    <div style="display:flex;align-items:center;gap:16px;font-size:12px">
      <span style="opacity:.7">🌍 Ship to:</span>
      <button class="geo-ship-btn" onclick="giftlyGeo.showModal()">
        <span id="geo-flag"><?php echo $geo['flag']; ?></span>
        <span id="geo-country-name"><?php echo e($geo['name']); ?></span>
        <span style="opacity:.6">›</span>
      </button>
      <span style="opacity:.4">|</span>
      <button class="geo-ship-btn" onclick="giftlyGeo.showModal()">
        <span id="geo-currency-label"><?php echo e($geo['currency'] . ' (' . $geo['symbol'] . ')'); ?></span>
        <span style="opacity:.6">›</span>
      </button>
    </div>
    <div class="geo-note" id="geo-note">
      <?php echo $geo['code'] !== 'US' ? 'Prices in ' . $geo['currency'] . ' are estimates · charged in USD at checkout' : 'Free shipping on orders $50+'; ?>
    </div>
  </div>
</div>

<!-- ══ ANNOUNCEMENT ══ -->
<div class="announcement">
  🎁 Free shipping on orders $50+
  <span>|</span>
  Code <strong>GIFT20</strong> — 20% off your first order
  <span>|</span>
  ⭐ 4.9/5 from 26,000+ reviews
</div>

<!-- ══ HEADER ══ -->
<header class="giftly-header">
  <div class="header-inner">
    <a href="<?php echo APP_URL; ?>/" class="logo">Gift<em>ly</em></a>
    <nav class="giftly-nav">
      <a href="<?php echo APP_URL; ?>/">Home</a>
      <a href="<?php echo APP_URL; ?>/shop">Shop</a>
      <a href="<?php echo APP_URL; ?>/shop?category=mugs">Mugs</a>
      <a href="<?php echo APP_URL; ?>/shop?category=shirts">T-Shirts</a>
      <a href="<?php echo APP_URL; ?>/shop?category=blankets">Blankets</a>
      <a href="<?php echo APP_URL; ?>/shop?category=canvas">Canvas</a>
      <a href="<?php echo APP_URL; ?>/shop?occasion=christmas">Occasions</a>
    </nav>
    <div class="header-search">
      <span>🔍</span>
      <form action="<?php echo APP_URL; ?>/search" method="GET" style="flex:1">
        <input type="text" name="q" placeholder="Search gifts..." value="<?php echo e($_GET['q'] ?? ''); ?>">
      </form>
    </div>
    <div class="header-actions">
      <?php if($user): ?>
        <a href="<?php echo APP_URL; ?>/account/wishlist" class="icon-btn" title="Wishlist">🤍</a>
        <a href="<?php echo APP_URL; ?>/account" class="icon-btn" title="My Account"
           style="font-size:13px;font-weight:700"><?php echo e(strtoupper(substr($user['name'],0,1))); ?></a>
      <?php else: ?>
        <a href="<?php echo APP_URL; ?>/login" class="icon-btn" title="Sign In">👤</a>
      <?php endif; ?>
      <a href="<?php echo APP_URL; ?>/cart" class="icon-btn" style="position:relative" title="Cart">
        🛒
        <span class="cart-badge" id="cart-count" style="<?php echo $cartCount ? '' : 'display:none'; ?>">
          <?php echo $cartCount; ?>
        </span>
      </a>
      <?php if(isAdmin()): ?>
        <a href="<?php echo APP_URL; ?>/admin" class="btn btn-sm btn-secondary">⚙️ Admin</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<!-- ══ FLASH MESSAGES ══ -->
<?php if($flash_success): ?>
<div class="flash flash-success" onclick="this.remove()">✅ <?php echo e($flash_success); ?></div>
<?php endif; ?>
<?php if($flash_error): ?>
<div class="flash flash-error" onclick="this.remove()">❌ <?php echo e($flash_error); ?></div>
<?php endif; ?>

<!-- ══ PAGE CONTENT ══ -->
<?php echo $content ?? ''; ?>

<!-- ══ FOOTER ══ -->
<footer class="giftly-footer">
  <div class="footer-main">
    <div class="footer-brand">
      <a href="<?php echo APP_URL; ?>/" class="logo">Gift<em>ly</em></a>
      <p>Personalized gifts that celebrate life's most meaningful moments. Made with love, delivered with care.</p>
    </div>
    <div class="footer-col">
      <h4>Products</h4>
      <ul>
        <?php foreach(['mugs'=>'Mugs','shirts'=>'T-Shirts','blankets'=>'Blankets','canvas'=>'Canvas','ornaments'=>'Ornaments'] as $slug=>$label): ?>
        <li><a href="<?php echo APP_URL; ?>/shop?category=<?php echo $slug; ?>"><?php echo $label; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Occasions</h4>
      <ul>
        <?php foreach(['birthday'=>'Birthday','wedding'=>'Wedding','christmas'=>'Christmas','anniversary'=>'Anniversary'] as $slug=>$label): ?>
        <li><a href="<?php echo APP_URL; ?>/shop?occasion=<?php echo $slug; ?>"><?php echo $label; ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="footer-col">
      <h4>Help</h4>
      <ul>
        <li><a href="<?php echo APP_URL; ?>/account/orders">Track Order</a></li>
        <li><a href="#">Returns</a></li>
        <li><a href="#">Contact Us</a></li>
        <li><a href="#">Privacy Policy</a></li>
      </ul>
    </div>
  </div>
  <div class="footer-bottom">
    <p>© <?php echo date('Y'); ?> Giftly. All rights reserved.</p>
    <div style="display:flex;gap:8px">
      <?php foreach(['VISA','MC','PayPal','Amex'] as $p): ?>
      <span class="pay-badge"><?php echo $p; ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</footer>

<!-- ══ TOAST CONTAINER ══ -->
<div id="giftly-toasts"></div>

<!-- ══ GEO MODAL PLACEHOLDER ══ -->
<div id="geo-modal-wrap"></div>

<!-- ══ SCRIPTS ══ -->
<script>
const APP_URL = '<?php echo APP_URL; ?>';
const CSRF    = '<?php echo csrf(); ?>';
const GEO     = <?php echo json_encode($geo); ?>;
const COUNTRIES = <?php echo json_encode(array_values(array_map(fn($code,$c) => array_merge($c,['code'=>$code]), array_keys($countries), $countries))); ?>;
const CART_COUNT = <?php echo $cartCount; ?>;
<?php if($user): ?>
const CURRENT_USER = { id: <?php echo $user['id']; ?>, name: '<?php echo e($user['name']); ?>', role: '<?php echo e($user['role']); ?>' };
<?php else: ?>
const CURRENT_USER = null;
<?php endif; ?>
</script>
<script src="<?php echo APP_URL; ?>/assets/js/giftly.js"></script>
<script src="<?php echo APP_URL; ?>/assets/js/avatar.js"></script>
<?php if(!empty($extraScripts)) echo $extraScripts; ?>
</body>
</html>
