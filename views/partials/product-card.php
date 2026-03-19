<?php // views/partials/product-card.php
// $p = product array
$bg      = $p['bg_class'] ?? 'bg-mug';
$pPrice  = formatPrice((float)$p['price'], $geo ?? getCurrentGeo());
$pOld    = $p['old_price'] ? formatPrice((float)$p['old_price'], $geo ?? getCurrentGeo()) : null;
$rating  = (float)$p['rating'];
$stars   = str_repeat('★',(int)round($rating)).str_repeat('☆',5-(int)round($rating));
?>
<div class="product-card" onclick="window.location.href='<?php echo APP_URL; ?>/product/<?php echo e($p['slug']); ?>'">
  <?php if(!empty($p['badge'])): ?><span class="badge-top<?php echo $p['badge']==='Sale'?' sale':''; ?>"><?php echo e($p['badge']); ?></span><?php endif; ?>
  <?php if($pOld && empty($p['badge'])):
    $disc = round((1 - $p['price']/$p['old_price'])*100); ?>
    <span class="badge-top sale">-<?php echo $disc; ?>%</span>
  <?php endif; ?>
  <button class="wishlist-btn" onclick="event.stopPropagation();toggleWishlist(<?php echo $p['id']; ?>,this)">🤍</button>
  <div class="product-card-img <?php echo e($bg); ?>">
    <?php if(!empty($p['primary_image'])): ?>
      <img src="<?php echo APP_URL.'/assets/uploads/products/'.e($p['primary_image']); ?>" alt="<?php echo e($p['name']); ?>">
    <?php else: ?>
      <?php echo $p['emoji'] ?? '🎁'; ?>
    <?php endif; ?>
  </div>
  <div class="product-card-info">
    <div class="product-tag"><?php echo e(ucfirst($p['category'])); ?></div>
    <div style="display:flex;align-items:center;gap:4px;margin-bottom:5px"><span class="stars"><?php echo $stars; ?></span><span style="font-size:12px;color:var(--warm-gray)">(<?php echo number_format($p['reviews']); ?>)</span></div>
    <div class="product-name"><?php echo e($p['name']); ?></div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-top:6px">
      <div class="product-price"><?php if($pOld): ?><span class="old"><?php echo $pOld; ?></span><?php endif; ?><?php echo $pPrice; ?></div>
      <button class="btn-customize" onclick="event.stopPropagation();window.location.href='<?php echo APP_URL; ?>/product/<?php echo e($p['slug']); ?>'">Customize</button>
    </div>
  </div>
</div>
