<?php // views/partials/address-form.php ?>
<div class="form-row">
  <div class="form-group"><label class="form-label">Full Name <span class="req">*</span></label><input class="form-input" id="addr-name" name="addr_name" placeholder="Recipient name" value="<?php echo e($user['name']??''); ?>"></div>
  <div class="form-group"><label class="form-label">Phone</label><input class="form-input" id="addr-phone" name="addr_phone" placeholder="+1 (555) 000-0000"></div>
</div>
<div class="form-group"><label class="form-label">Street Address <span class="req">*</span></label><input class="form-input" id="addr-street" name="addr_street" placeholder="123 Main Street, Apt 4B"></div>
<div class="form-row">
  <div class="form-group"><label class="form-label">City <span class="req">*</span></label><input class="form-input" id="addr-city" name="addr_city" placeholder="New York"></div>
  <div class="form-group"><label class="form-label">State <span class="req">*</span></label><input class="form-input" id="addr-state" name="addr_state" placeholder="NY"></div>
</div>
<div class="form-row">
  <div class="form-group"><label class="form-label">ZIP Code <span class="req">*</span></label><input class="form-input" id="addr-zip" name="addr_zip" placeholder="10001"></div>
  <div class="form-group"><label class="form-label">Country</label>
    <select class="form-input" id="addr-country" name="addr_country">
      <?php $countries=require ROOT.'/config/countries.php'; foreach($countries as $code=>$c): ?>
      <option value="<?php echo e($code);?>"><?php echo $c['flag'].' '.e($c['name']);?></option>
      <?php endforeach; ?>
    </select>
  </div>
</div>
<label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer">
  <input type="checkbox" name="save_address" id="save-addr-chk" style="accent-color:var(--rose);width:15px;height:15px">
  Save this address for future orders
</label>
