<?php // views/admin/product-form.php
$isEdit = !empty($product);
ob_start(); $pageTitle = ($isEdit?'Edit':'Add').' Product — ' . APP_NAME;
$FIELDS = ['photo'=>'📷 Photo Upload','line1'=>'✏️ First Line','line2'=>'✏️ Second Line','name'=>'👤 Name','names'=>'👥 Multiple Names','family_name'=>'🏡 Family Name','quote'=>'💬 Quote','caption'=>'📝 Caption','date'=>'📅 Date','year'=>'🗓️ Year','color'=>'🎨 Color Picker','size'=>'📏 Size Selector','design'=>'🖌️ Design Style'];
$currentFields = $product['fields'] ?? [];
?>
<div class="admin-layout">
  <!-- sidebar same as dashboard -->
  <aside class="admin-sidebar">
    <div class="admin-brand"><div class="logo" style="font-size:22px">Gift<em>ly</em></div></div>
    <nav style="padding:14px 10px">
      <a href="<?php echo APP_URL;?>/admin" class="admin-nav-item">📊 Dashboard</a>
      <a href="<?php echo APP_URL;?>/admin/orders" class="admin-nav-item">📦 Orders</a>
      <a href="<?php echo APP_URL;?>/admin/products" class="admin-nav-item active">🎁 Products</a>
      <a href="<?php echo APP_URL;?>/admin/customers" class="admin-nav-item">👥 Customers</a>
      <a href="<?php echo APP_URL;?>/admin/coupons" class="admin-nav-item">🏷️ Coupons</a>
      <a href="<?php echo APP_URL;?>/" class="admin-nav-item">🏠 View Store</a>
      <a href="<?php echo APP_URL;?>/logout" class="admin-nav-item" style="color:#e87a7a">🚪 Sign Out</a>
    </nav>
  </aside>
  <div class="admin-main">
    <div class="admin-topbar">
      <div style="font-size:16px;font-weight:700"><?php echo $isEdit?'Edit: '.e($product['name']):'Add New Product'; ?></div>
      <a href="<?php echo APP_URL;?>/admin/products" class="btn btn-sm btn-secondary">← Back to Products</a>
    </div>
    <div class="admin-content">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo csrf(); ?>">
        <div class="grid-2">
          <div class="card">
            <div class="card-header"><h3>Product Details</h3></div>
            <div class="card-body">
              <div class="form-group"><label class="form-label">Product Name *</label><input class="form-input" name="name" required value="<?php echo e($product['name']??''); ?>" placeholder="e.g. Custom Photo Mug"></div>
              <div class="form-row">
                <div class="form-group"><label class="form-label">Price ($) *</label><input class="form-input" type="number" name="price" step="0.01" min="0" required value="<?php echo $product['price']??''; ?>"></div>
                <div class="form-group"><label class="form-label">Old Price ($)</label><input class="form-input" type="number" name="old_price" step="0.01" min="0" value="<?php echo $product['old_price']??''; ?>"></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label class="form-label">Category *</label>
                  <select class="form-input" name="category">
                    <?php foreach(['mugs','shirts','blankets','canvas','ornaments','puzzles','decor'] as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo ($product['category']??'')===$cat?'selected':''; ?>><?php echo ucfirst($cat); ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="form-group"><label class="form-label">Card Background</label>
                  <select class="form-input" name="bg_class">
                    <?php foreach(['bg-mug'=>'Rose (Mugs)','bg-shirt'=>'Green (Shirts)','bg-blanket'=>'Blue (Blankets)','bg-canvas'=>'Amber (Canvas)','bg-ornament'=>'Pink (Ornaments)','bg-puzzle'=>'Mint (Puzzles)','bg-decor'=>'Warm (Decor)'] as $val=>$lbl): ?>
                    <option value="<?php echo $val; ?>" <?php echo ($product['bg_class']??'')===$val?'selected':''; ?>><?php echo $lbl; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>
              <div class="form-row">
                <div class="form-group"><label class="form-label">Emoji *</label><input class="form-input" name="emoji" value="<?php echo e($product['emoji']??'🎁'); ?>" maxlength="4" placeholder="☕"></div>
                <div class="form-group"><label class="form-label">Badge</label><input class="form-input" name="badge" value="<?php echo e($product['badge']??''); ?>" placeholder="Bestseller, Sale, New..."></div>
              </div>
              <div class="form-row">
                <div class="form-group"><label class="form-label">Stock</label><input class="form-input" type="number" name="stock" min="0" value="<?php echo $product['stock']??99; ?>"></div>
                <div class="form-group"><label class="form-label">Active</label>
                  <select class="form-input" name="active"><option value="1" <?php echo ($product['active']??1)?'selected':''; ?>>Active</option><option value="0" <?php echo ($product['active']??1)?'':'selected'; ?>>Hidden</option></select>
                </div>
              </div>
              <div class="form-group"><label class="form-label">Description *</label><textarea class="form-textarea" name="description" rows="4" required><?php echo e($product['description']??''); ?></textarea></div>
              <div class="form-group"><label class="form-label">Product Image</label><input type="file" name="image" accept="image/*" style="font-size:13px"></div>
            </div>
          </div>

          <div>
            <div class="card" style="margin-bottom:20px">
              <div class="card-header"><h3>✏️ Personalization Fields</h3></div>
              <div class="card-body">
                <p style="font-size:13px;color:var(--warm-gray);margin-bottom:14px">Select which fields customers fill in. Drag to reorder.</p>
                <?php foreach($FIELDS as $key=>$label): ?>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:10px;cursor:pointer;font-size:13px">
                  <input type="checkbox" name="fields[]" value="<?php echo $key; ?>" style="accent-color:var(--rose);width:15px;height:15px" <?php echo in_array($key,$currentFields)?'checked':''; ?>>
                  <?php echo $label; ?>
                </label>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="card" style="margin-bottom:20px">
              <div class="card-header"><h3>🌍 Ships To</h3></div>
              <div class="card-body">
                <p style="font-size:12px;color:var(--warm-gray);margin-bottom:12px">Leave all unchecked = ships everywhere.</p>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                  <?php foreach($countries as $code=>$c): ?>
                  <label style="display:flex;align-items:center;gap:6px;font-size:13px;cursor:pointer">
                    <input type="checkbox" name="ships_to[]" value="<?php echo e($code); ?>" style="accent-color:var(--rose);width:14px;height:14px" <?php echo in_array($code,$product['ships_to']??[])?'checked':''; ?>>
                    <?php echo $c['flag'].' '.e($c['name']); ?>
                  </label>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-header"><h3>🎭 Occasions</h3></div>
              <div class="card-body">
                <?php foreach(['birthday'=>'Birthday','anniversary'=>'Anniversary','christmas'=>'Christmas','wedding'=>'Wedding','mothers_day'=>"Mother's Day",'valentines'=>"Valentine's Day"] as $slug=>$lbl): ?>
                <label style="display:flex;align-items:center;gap:8px;margin-bottom:8px;cursor:pointer;font-size:13px">
                  <input type="checkbox" name="occasions[]" value="<?php echo $slug; ?>" style="accent-color:var(--rose);width:14px;height:14px" <?php echo in_array($slug,$product['occasions']??[])?'checked':''; ?>>
                  <?php echo $lbl; ?>
                </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>

        <div style="margin-top:20px;display:flex;gap:12px">
          <button type="submit" class="btn btn-lg">💾 Save Product</button>
          <?php if($isEdit): ?>
          <a href="<?php echo APP_URL;?>/admin/avatar/<?php echo $product['id']; ?>" class="btn btn-secondary">🎭 Configure Avatar</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
