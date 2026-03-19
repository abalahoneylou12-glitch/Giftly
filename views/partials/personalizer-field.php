<?php // views/partials/personalizer-field.php
// $field = field key string
$COLORS  = ['#e8627a'=>'Rose','#3b82f6'=>'Blue','#22c55e'=>'Green','#f59e0b'=>'Amber','#8b5cf6'=>'Purple','#f97316'=>'Orange','#1a1210'=>'Black','#ffffff'=>'White'];
$DESIGNS = ['classic'=>['Classic','⭐'],'modern'=>['Modern','💎'],'floral'=>['Floral','🌸'],'minimal'=>['Minimal','✨'],'vintage'=>['Vintage','🎞️'],'watercolor'=>['Watercolor','🎨'],'geometric'=>['Geometric','🔷'],'rustic'=>['Rustic','🌿']];
$SIZES   = ['XS','S','M','L','XL','2XL','3XL'];
$reqMark = '<span style="color:var(--danger)">*</span>';
?>
<?php switch($field):
  case 'photo': ?>
  <div class="personalizer-field">
    <label>📷 Upload Your Photo <?php echo $reqMark; ?> <span class="char-count">JPG/PNG · max 10MB</span></label>
    <div class="photo-upload-zone" id="photo-zone" onclick="document.getElementById('photo-input').click()">
      <div style="font-size:34px;margin-bottom:6px">📷</div>
      <p style="font-size:13px;color:var(--warm-gray)">Click or drag &amp; drop photo here</p>
      <div style="font-size:13px;font-weight:700;color:var(--rose);margin-top:4px">Browse Files</div>
      <div id="photo-filename" style="font-size:12px;color:var(--success);font-weight:600;margin-top:6px"></div>
    </div>
    <input type="file" id="photo-input" accept="image/*" style="display:none" onchange="handlePhoto(event)">
  </div>
  <?php break;
  case 'line1': case 'name': $lbl = $field==='name'?'Name / Main Text':'First Line'; ?>
  <div class="personalizer-field">
    <label>✏️ <?php echo $lbl; ?> <?php echo $reqMark; ?> <span class="char-count" id="cc-<?php echo $field; ?>">0/40</span></label>
    <input type="text" class="form-input" id="field-<?php echo $field; ?>" maxlength="40"
           placeholder="<?php echo $field==='name'?'e.g. Sarah Johnson':'e.g. Happy Birthday!'; ?>"
           oninput="giftlyPersonalizerUpdate('<?php echo $field; ?>',this.value);giftlyCC('<?php echo $field; ?>',this.value,40)">
  </div>
  <?php break;
  case 'line2': ?>
  <div class="personalizer-field">
    <label>✏️ Second Line <span class="char-count" id="cc-line2">0/40</span></label>
    <input type="text" class="form-input" id="field-line2" maxlength="40" placeholder="e.g. With Love ❤️"
           oninput="giftlyPersonalizerUpdate('line2',this.value);giftlyCC('line2',this.value,40)">
  </div>
  <?php break;
  case 'quote': ?>
  <div class="personalizer-field">
    <label>💬 Quote / Message <span class="char-count" id="cc-quote">0/60</span></label>
    <input type="text" class="form-input" id="field-quote" maxlength="60" placeholder="e.g. Always in my heart"
           oninput="giftlyPersonalizerUpdate('quote',this.value);giftlyCC('quote',this.value,60)">
  </div>
  <?php break;
  case 'names': ?>
  <div class="personalizer-field" id="field-wrap-names">
    <label>👥 Names (up to 5) <?php echo $reqMark; ?></label>
    <div id="repeater-names"></div>
    <button type="button" id="rep-add-names" onclick="addRepItem('names')" style="width:100%;padding:9px;border:1.5px dashed var(--border);border-radius:10px;background:none;cursor:pointer;font-family:inherit;font-size:13px;font-weight:600;color:var(--rose);margin-top:6px;transition:all .2s" onmouseover="this.style.background='var(--rose-light)'" onmouseout="this.style.background='none'">
      + Add another person
    </button>
    <div style="font-size:11px;color:#bbb;margin-top:4px;text-align:right" id="rep-count-names">1/5</div>
  </div>
  <script>repeaterData['names']=[''];renderRepeater('names');</script>
  <?php break;
  case 'family_name': ?>
  <div class="personalizer-field">
    <label>🏡 Family Name <?php echo $reqMark; ?> <span class="char-count" id="cc-family_name">0/30</span></label>
    <input type="text" class="form-input" id="field-family_name" maxlength="30" placeholder="e.g. The Johnson Family"
           oninput="giftlyPersonalizerUpdate('family_name',this.value);giftlyCC('family_name',this.value,30)">
  </div>
  <?php break;
  case 'date': ?>
  <div class="personalizer-field">
    <label>📅 Special Date</label>
    <input type="text" class="form-input" id="field-date" maxlength="30" placeholder="e.g. June 14, 2024"
           oninput="giftlyPersonalizerUpdate('date',this.value)">
  </div>
  <?php break;
  case 'year': ?>
  <div class="personalizer-field">
    <label>🗓️ Year</label>
    <input type="text" class="form-input" id="field-year" maxlength="4" placeholder="e.g. 2026"
           oninput="giftlyPersonalizerUpdate('year',this.value)">
  </div>
  <?php break;
  case 'color': ?>
  <div class="personalizer-field">
    <label>🎨 Choose Color</label>
    <div class="color-swatches">
      <?php foreach($COLORS as $hex=>$name): ?>
      <div class="color-swatch<?php echo $hex==='#e8627a'?' active':''; ?>"
           style="background:<?php echo $hex; ?><?php echo $hex==='#ffffff'?';outline:1px solid #ddd':''; ?>"
           title="<?php echo e($name); ?>"
           onclick="pickColor('<?php echo $hex; ?>',this)"></div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php break;
  case 'size': case 'style': $slbl = $field==='style'?'Style Variant':'Size'; ?>
  <div class="personalizer-field">
    <label>📏 <?php echo $slbl; ?> <?php echo $reqMark; ?></label>
    <div class="size-btns">
      <?php foreach($SIZES as $s): ?>
      <button type="button" class="size-btn" onclick="pickSize('<?php echo e($s); ?>',this)"><?php echo $s; ?></button>
      <?php endforeach; ?>
    </div>
  </div>
  <?php break;
  case 'design': ?>
  <div class="personalizer-field">
    <label>🖌️ Design Style</label>
    <div class="design-grid">
      <?php foreach($DESIGNS as $id=>[$lbl,$ico]): ?>
      <div class="design-opt" onclick="pickDesign('<?php echo $id; ?>',this)">
        <div style="font-size:20px;margin-bottom:3px"><?php echo $ico; ?></div>
        <?php echo e($lbl); ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php break;
endswitch; ?>
