<?php // views/admin/avatar-config.php
ob_start(); $pageTitle = 'Avatar Config — ' . APP_NAME; ?>
<div class="admin-layout">
  <aside class="admin-sidebar">
    <div class="admin-brand"><div class="logo" style="font-size:22px">Gift<em>ly</em></div></div>
    <nav style="padding:14px 10px">
      <a href="<?php echo APP_URL;?>/admin" class="admin-nav-item">📊 Dashboard</a>
      <a href="<?php echo APP_URL;?>/admin/products" class="admin-nav-item active">🎁 Products</a>
      <a href="<?php echo APP_URL;?>/" class="admin-nav-item">🏠 View Store</a>
    </nav>
  </aside>
  <div class="admin-main">
    <div class="admin-topbar">
      <div style="font-size:16px;font-weight:700">🎭 Avatar Config — <?php echo e($product['name']??'Product'); ?></div>
      <a href="<?php echo APP_URL;?>/admin/products/<?php echo $product['id'];?>/edit" class="btn btn-sm btn-secondary">← Back to Product</a>
    </div>
    <div class="admin-content">
      <div class="card" style="margin-bottom:20px">
        <div class="card-header">
          <h3>How Avatar Layers Work</h3>
        </div>
        <div class="card-body" style="font-size:13px;color:var(--warm-gray);line-height:1.8">
          <p>When you buy PNG assets from Etsy, you'll have separate image files for each option (skin tones, hairstyles, outfits, etc.).</p>
          <p style="margin-top:8px"><strong>Steps:</strong></p>
          <ol style="padding-left:18px;margin-top:6px">
            <li>Upload your Etsy PNG files to <code>/public/assets/uploads/avatars/</code> via FTP or File Manager</li>
            <li>Add a Layer Group below (e.g. "Skin Tone")</li>
            <li>For each option in that group, enter the file path (e.g. <code>/assets/uploads/avatars/skin_light.png</code>)</li>
            <li>Layers are stacked on canvas in the order you define them</li>
            <li>Customers click to switch options — they see changes in real-time</li>
          </ol>
        </div>
      </div>

      <form id="avatar-form">
        <input type="hidden" name="csrf_token" value="<?php echo csrf();?>">
        <input type="hidden" id="avatar-layers-json" name="layers" value="<?php echo e(json_encode($avatarConfig['layers']??[])); ?>">
        <div style="margin-bottom:16px;display:flex;gap:12px;align-items:center">
          <h2 style="font-family:var(--font-head);font-size:22px;font-weight:700">Layer Groups</h2>
          <button type="button" class="btn btn-sm" onclick="GiftlyAvatarAdmin.addLayer()">+ Add Layer Group</button>
        </div>
        <div id="avatar-admin-layers"></div>
        <div style="margin-top:20px;display:flex;gap:12px">
          <button type="button" class="btn" onclick="saveAvatarConfig()">💾 Save Configuration</button>
          <a href="<?php echo APP_URL;?>/product/<?php echo e($product['slug']??''); ?>" target="_blank" class="btn btn-secondary">👁️ Preview on Product Page</a>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded',()=>{
  const existing=<?php echo json_encode($avatarConfig); ?>;
  GiftlyAvatarAdmin.init(existing);
});
function saveAvatarConfig(){
  const layers=document.getElementById('avatar-layers-json').value;
  fetch('<?php echo APP_URL;?>/admin/avatar/<?php echo $product['id'];?>',{
    method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
    body:'csrf_token=<?php echo csrf();?>&layers='+encodeURIComponent(layers)+'&canvas_w=600&canvas_h=600'
  }).then(r=>r.json()).then(res=>giftlyToast(res.msg,res.ok?'success':'error'));
}
</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
