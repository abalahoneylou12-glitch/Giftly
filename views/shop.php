<?php // =============================================
// This file contains all remaining view templates
// Each is its own PHP file - split on deploy
// =============================================
?>

<?php /* =================== SHOP =================== */
// Save as: views/shop.php
?>
<?php ob_start(); $pageTitle = 'Shop — ' . APP_NAME; $catLabels=['mugs'=>'Mugs','shirts'=>'T-Shirts','blankets'=>'Blankets','canvas'=>'Canvas','ornaments'=>'Ornaments','puzzles'=>'Puzzles','decor'=>'Decor']; ?>
<div style="max-width:1280px;margin:0 auto;padding:28px 32px;display:grid;grid-template-columns:230px 1fr;gap:28px;align-items:start">
  <aside style="background:white;border-radius:var(--radius-lg);border:1px solid var(--border);padding:22px;position:sticky;top:88px">
    <div style="margin-bottom:22px">
      <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--warm-gray);margin-bottom:12px">Category</div>
      <?php foreach($catLabels as $slug=>$lbl): ?>
      <label style="display:flex;align-items:center;gap:8px;margin-bottom:8px;cursor:pointer;font-size:13px">
        <input type="checkbox" class="cat-filter" value="<?php echo $slug; ?>" style="accent-color:var(--rose);width:15px;height:15px" <?php echo ($filters['category']===$slug)?'checked':''; ?> onchange="applyFilters()">
        <?php echo $lbl; ?>
      </label>
      <?php endforeach; ?>
    </div>
    <div class="divider"></div>
    <div style="margin-bottom:22px">
      <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--warm-gray);margin-bottom:12px">Occasion</div>
      <?php foreach(['birthday'=>'Birthday','wedding'=>'Wedding','christmas'=>'Christmas','anniversary'=>'Anniversary','mothers_day'=>"Mother's Day"] as $slug=>$lbl): ?>
      <label style="display:flex;align-items:center;gap:8px;margin-bottom:8px;cursor:pointer;font-size:13px">
        <input type="checkbox" class="occ-filter" value="<?php echo $slug; ?>" style="accent-color:var(--rose);width:15px;height:15px" onchange="applyFilters()">
        <?php echo $lbl; ?>
      </label>
      <?php endforeach; ?>
    </div>
    <div class="divider"></div>
    <div>
      <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--warm-gray);margin-bottom:12px">Price Range</div>
      <div style="display:flex;gap:8px">
        <input type="number" id="min-price" placeholder="Min $" style="width:100%;padding:8px 10px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;outline:none" min="0">
        <input type="number" id="max-price" placeholder="Max $" style="width:100%;padding:8px 10px;border:1.5px solid var(--border);border-radius:8px;font-size:13px;outline:none" min="0">
      </div>
      <button onclick="applyFilters()" class="btn btn-sm btn-block" style="margin-top:10px">Apply</button>
    </div>
    <div class="divider"></div>
    <button onclick="clearFilters()" class="btn btn-secondary btn-sm btn-block">Clear All Filters</button>
  </aside>
  <div>
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:12px">
      <div>
        <h1 style="font-family:var(--font-head);font-size:24px;font-weight:700">All Gifts</h1>
        <div style="font-size:13px;color:var(--warm-gray);margin-top:3px">
          <?php echo $geo['flag'].' Showing products available in '.e($geo['name']); ?> · <span id="product-count"><?php echo count($products); ?> products</span>
        </div>
      </div>
      <select id="sort-select" style="padding:8px 14px;border:1.5px solid var(--border);border-radius:8px;font-family:var(--font-body);font-size:13px;outline:none;cursor:pointer" onchange="applyFilters()">
        <option value="popular" <?php echo $filters['sort']==='popular'?'selected':''; ?>>Most Popular</option>
        <option value="rating" <?php echo $filters['sort']==='rating'?'selected':''; ?>>Top Rated</option>
        <option value="price_asc" <?php echo $filters['sort']==='price_asc'?'selected':''; ?>>Price: Low to High</option>
        <option value="price_desc" <?php echo $filters['sort']==='price_desc'?'selected':''; ?>>Price: High to Low</option>
        <option value="newest" <?php echo $filters['sort']==='newest'?'selected':''; ?>>Newest</option>
      </select>
    </div>
    <div id="active-chips" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px">
      <div style="background:#e8f4fd;color:#1e40af;font-size:12px;font-weight:600;padding:4px 12px;border-radius:99px"><?php echo $geo['flag'].' '.e($geo['name']); ?></div>
      <?php if($filters['category']): ?><div style="background:var(--rose-light);color:var(--rose);font-size:12px;font-weight:600;padding:4px 12px;border-radius:99px;display:flex;align-items:center;gap:6px"><?php echo e($catLabels[$filters['category']]??$filters['category']); ?> <span onclick="clearCategory()" style="cursor:pointer">×</span></div><?php endif; ?>
    </div>
    <div class="products-grid" id="products-grid">
      <?php if($products): foreach($products as $p): include ROOT.'/views/partials/product-card.php'; endforeach; ?>
      <?php else: ?>
      <div style="grid-column:1/-1;text-align:center;padding:80px 20px">
        <div style="font-size:60px;margin-bottom:16px">🔍</div>
        <h3 style="font-size:22px;margin-bottom:8px">No products found</h3>
        <p style="color:var(--warm-gray)">Try adjusting your filters or changing your shipping country.</p>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
const BASE_URL='<?php echo APP_URL;?>';
function applyFilters(){
  const cats=[...document.querySelectorAll('.cat-filter:checked')].map(c=>c.value);
  const occs=[...document.querySelectorAll('.occ-filter:checked')].map(c=>c.value);
  const sort=document.getElementById('sort-select').value;
  const min=document.getElementById('min-price').value;
  const max=document.getElementById('max-price').value;
  const q=new URLSearchParams();
  if(cats.length)q.set('category',cats[0]);
  if(occs.length)q.set('occasion',occs[0]);
  if(sort)q.set('sort',sort);
  if(min)q.set('min_price',min);
  if(max)q.set('max_price',max);
  window.location.href=BASE_URL+'/shop?'+q.toString();
}
function clearFilters(){window.location.href=BASE_URL+'/shop';}
function clearCategory(){const u=new URL(window.location);u.searchParams.delete('category');window.location.href=u.toString();}
</script>
<?php $content=ob_get_clean(); include ROOT.'/views/layouts/main.php'; ?>
