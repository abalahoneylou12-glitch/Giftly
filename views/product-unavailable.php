<?php
// views/product-unavailable.php
$pageTitle = 'Not Available — ' . APP_NAME;
ob_start();
?>
<div style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:40px 20px">
  <div style="text-align:center;max-width:540px">
    <div style="font-size:96px;margin-bottom:8px">🚧</div>
    <h1 style="font-family:var(--font-head);font-size:28px;font-weight:700;margin-bottom:14px">Not Available in Your Country</h1>
    <p style="font-size:15px;color:var(--warm-gray);line-height:1.7;margin-bottom:8px">
      Sorry, we currently do not support delivery to
      <strong><?php echo $geo['flag'] . ' ' . e($geo['name']); ?></strong> for this product.
    </p>
    <p style="font-size:14px;color:var(--warm-gray);margin-bottom:28px">
      You can change the destination country using the button below.
    </p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <button onclick="giftlyGeo.showModal()"
        style="display:flex;align-items:center;gap:8px;background:#1a1210;color:white;border:none;border-radius:10px;padding:16px 28px;font-family:inherit;font-size:15px;font-weight:700;cursor:pointer">
        🌍 Change Shipping Destination
      </button>
      <a href="<?php echo APP_URL; ?>/"
        style="display:flex;align-items:center;gap:8px;background:white;color:var(--dark);border:1.5px solid var(--border);border-radius:10px;padding:16px 28px;font-family:inherit;font-size:15px;font-weight:700;text-decoration:none">
        ← Go Back Home
      </a>
    </div>
    <?php if (!empty($shipsTo)): ?>
    <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--border)">
      <p style="font-size:13px;font-weight:600;color:var(--warm-gray);margin-bottom:12px">This product ships to:</p>
      <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:center">
        <?php foreach ($shipsTo as $code => $c): ?>
        <span style="background:var(--cream);border:1px solid var(--border);border-radius:99px;padding:5px 14px;font-size:13px;font-weight:600">
          <?php echo $c['flag'] . ' ' . e($c['name']); ?>
        </span>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
    <?php if (!empty($alternatives)): ?>
    <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--border)">
      <p style="font-size:13px;font-weight:600;color:var(--warm-gray);margin-bottom:16px">
        Browse gifts available in <?php echo $geo['flag'] . ' ' . e($geo['name']); ?>:
      </p>
      <div class="products-grid" style="grid-template-columns:repeat(3,1fr)">
        <?php foreach (array_slice($alternatives,0,3) as $p): ?>
        <?php include __DIR__ . '/partials/product-card.php'; ?>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php
$content = ob_get_clean();
include ROOT . '/views/layouts/main.php';
