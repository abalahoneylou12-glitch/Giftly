/**
 * GIFTLY — Main Frontend JS
 * Geo · Cart · Customizer · Canvas Preview · Toasts
 */

/* ═══════════════════════════════════════════
   GEO SYSTEM
═══════════════════════════════════════════ */
const giftlyGeo = (() => {
    function init() {
        if (typeof GEO === 'undefined') return;
        updateTopBar(GEO);
    }

    function updateTopBar(geo) {
        const els = {
            'geo-flag':          geo.flag,
            'geo-country-name':  geo.name,
            'geo-currency-label':`${geo.currency} (${geo.symbol})`,
            'geo-note':          geo.code !== 'US' ? `Prices in ${geo.currency} are estimates · charged in USD at checkout` : 'Free shipping on orders $50+',
            'db-flag':           geo.flag,
            'db-country':        geo.name,
        };
        for (const [id, val] of Object.entries(els)) {
            const el = document.getElementById(id);
            if (el) el.textContent = val;
        }
    }

    function showModal() {
        if (typeof COUNTRIES === 'undefined') return;
        const current = typeof GEO !== 'undefined' ? GEO : { code:'US', name:'United States', flag:'🇺🇸', currency:'USD', symbol:'$' };
        const uniqueCurrencies = [...new Map(COUNTRIES.map(c => [c.currency, c])).values()];

        const overlay = document.createElement('div');
        overlay.id = 'geo-overlay';
        overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(4px)';
        overlay.addEventListener('click', e => { if (e.target === overlay) overlay.remove(); });

        overlay.innerHTML = `
            <div style="background:white;border-radius:24px;width:100%;max-width:420px;max-height:90vh;overflow-y:auto;box-shadow:0 12px 40px rgba(0,0,0,.12);animation:modalIn .25s ease">
                <div style="padding:22px 28px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                    <h2 style="font-family:var(--font-head);font-size:20px;font-weight:700">🌍 Update Your Preferences</h2>
                    <button onclick="document.getElementById('geo-overlay').remove()" style="background:none;border:none;font-size:24px;cursor:pointer;color:#aaa">×</button>
                </div>
                <div style="padding:24px 28px">
                    <div style="margin-bottom:16px">
                        <label style="font-size:14px;font-weight:700;display:block;margin-bottom:8px">Select your shipping country</label>
                        <select id="geo-country-sel" style="width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:10px;font-size:15px;outline:none;font-family:inherit;cursor:pointer">
                            ${COUNTRIES.map(c => `<option value="${c.code}"${current.code===c.code?' selected':''}>${c.flag} ${c.name}</option>`).join('')}
                        </select>
                    </div>
                    <div style="margin-bottom:16px">
                        <label style="font-size:14px;font-weight:700;display:block;margin-bottom:8px">Select your currency</label>
                        <select id="geo-currency-sel" style="width:100%;padding:14px 16px;border:1.5px solid var(--border);border-radius:10px;font-size:15px;outline:none;font-family:inherit;cursor:pointer">
                            ${uniqueCurrencies.map(c => `<option value="${c.currency}"${current.currency===c.currency?' selected':''}>${c.currency} (${c.symbol})</option>`).join('')}
                        </select>
                    </div>
                    <div id="geo-note-box" style="display:${current.code==='US'?'none':'flex'};gap:8px;background:#eff6ff;border-radius:10px;padding:11px 14px;font-size:13px;color:#1d4ed8;line-height:1.6">
                        ℹ️ <span id="geo-note-modal">Prices in ${current.currency} are estimates only. You'll be charged in USD at checkout.</span>
                    </div>
                </div>
                <div style="padding:16px 28px 22px;display:flex;flex-direction:column;gap:8px">
                    <button onclick="giftlyGeo.save()" style="width:100%;background:var(--rose);color:white;border:none;border-radius:10px;padding:16px;font-family:inherit;font-size:16px;font-weight:700;cursor:pointer">
                        Save & Continue
                    </button>
                    <p style="text-align:center;font-size:12px;color:var(--warm-gray);margin:0">
                        Learn more about our <u style="cursor:pointer">Shipping Policy</u>
                    </p>
                </div>
            </div>`;

        document.body.appendChild(overlay);

        document.getElementById('geo-country-sel').addEventListener('change', function() {
            const c = COUNTRIES.find(x => x.code === this.value);
            if (!c) return;
            document.getElementById('geo-currency-sel').value = c.currency;
            const box = document.getElementById('geo-note-box');
            const txt = document.getElementById('geo-note-modal');
            box.style.display = c.code === 'US' ? 'none' : 'flex';
            txt.textContent = `Prices in ${c.currency} are estimates only. You'll be charged in USD at checkout.`;
        });
    }

    function save() {
        const code = document.getElementById('geo-country-sel')?.value;
        if (!code) return;
        fetch(APP_URL + '/geo/set', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-CSRF-Token': CSRF },
            body: `code=${code}&csrf_token=${CSRF}`
        })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                document.getElementById('geo-overlay')?.remove();
                giftlyToast(`📍 Shipping to ${res.country.name} ${res.country.flag}`, 'success');
                // Reload to apply server-side filtering
                setTimeout(() => window.location.reload(), 700);
            }
        });
    }

    return { init, showModal, save };
})();

/* ═══════════════════════════════════════════
   CANVAS PREVIEW + CUSTOMIZER
═══════════════════════════════════════════ */
let giftlyQty       = 1;
let personalization = {};
let photoDataUrl    = null;
let selectedColor   = '#e8627a';
let selectedSize    = '';
let selectedDesign  = '';
let repeaterData    = {};
let avatarState     = null;

function giftlyPersonalizerUpdate(field, value) {
    personalization[field] = value;
    drawPreview();
}

function drawPreview() {
    const canvas = document.getElementById('preview-canvas');
    if (!canvas || typeof PRODUCT === 'undefined') return;
    const ctx = canvas.getContext('2d');
    const W = canvas.width, H = canvas.height;
    ctx.clearRect(0, 0, W, H);

    const BGSMAP = {
        'bg-mug':    ['#fde8ec','#fff0f3'], 'bg-blanket':['#e8f4fd','#f0f8ff'],
        'bg-shirt':  ['#f0fde8','#f5fff0'], 'bg-canvas': ['#fdf4e8','#fffaf0'],
        'bg-ornament':['#fde8f5','#fff0fa'],'bg-puzzle': ['#e8fde8','#f0fff0'],'bg-decor':['#f8f4e8','#fffbf0']
    };
    const [c1,c2] = BGSMAP[PRODUCT.bgClass] || ['#fde8ec','#fff0f3'];
    const bg = ctx.createLinearGradient(0,0,W,H);
    bg.addColorStop(0,c1); bg.addColorStop(1,c2);
    ctx.fillStyle = bg;
    ctx.fillRect(0,0,W,H);

    const doRest = () => {
        ctx.font = `${Math.round(W*.30)}px serif`;
        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.shadowColor = 'rgba(0,0,0,0.12)'; ctx.shadowBlur = 28; ctx.shadowOffsetY = 8;
        ctx.fillText(PRODUCT.emoji, W/2, H*.42);
        ctx.shadowColor = 'transparent'; ctx.shadowBlur = 0; ctx.shadowOffsetY = 0;

        const L1 = personalization.line1 || personalization.name || personalization.family_name || personalization.names || '';
        const L2 = personalization.line2 || personalization.quote || personalization.date || (personalization.year ? `Est. ${personalization.year}` : '') || '';
        const lines = [L1,L2].filter(Boolean);
        if (!lines.length) return;

        const cardH = 30 + lines.length * 30;
        const cardY = H - cardH - 28;
        ctx.fillStyle = 'rgba(255,255,255,.94)';
        ctx.shadowColor = 'rgba(0,0,0,.08)'; ctx.shadowBlur = 18;
        rrect(ctx,28,cardY,W-56,cardH,14); ctx.fill();
        ctx.shadowBlur = 0;

        lines.forEach((ln, i) => {
            ctx.font = i===0 ? `bold ${Math.min(24,Math.round(W*.048))}px Georgia,serif` : `${Math.min(17,Math.round(W*.034))}px Georgia,serif`;
            ctx.fillStyle = i===0 ? '#1a1210' : '#6b6460';
            ctx.textAlign = 'center'; ctx.textBaseline = 'top';
            ctx.fillText(ln.length>28?ln.slice(0,27)+'…':ln, W/2, cardY + 14 + i*28);
        });
    };

    if (photoDataUrl) {
        const img = new Image();
        img.onload = () => {
            ctx.save(); ctx.globalAlpha = 0.28;
            ctx.fillRect(0,0,W,H); ctx.clip();
            const a = img.width/img.height;
            let sx=0,sy=0,sw=img.width,sh=img.height;
            if(a>1){sw=img.height;sx=(img.width-sw)/2;}else{sh=img.width;sy=(img.height-sh)/2;}
            ctx.drawImage(img,sx,sy,sw,sh,0,0,W,H);
            ctx.restore(); doRest();
        };
        img.src = photoDataUrl;
    } else { doRest(); }
}

function rrect(ctx,x,y,w,h,r){
    ctx.beginPath();ctx.moveTo(x+r,y);ctx.lineTo(x+w-r,y);ctx.quadraticCurveTo(x+w,y,x+w,y+r);
    ctx.lineTo(x+w,y+h-r);ctx.quadraticCurveTo(x+w,y+h,x+w-r,y+h);ctx.lineTo(x+r,y+h);
    ctx.quadraticCurveTo(x,y+h,x,y+h-r);ctx.lineTo(x,y+r);ctx.quadraticCurveTo(x,y,x+r,y);ctx.closePath();
}

/* ── Field helpers ── */
function giftlyCC(f, v, max) { const el=document.getElementById('cc-'+f); if(el) el.textContent=v.length+'/'+max; }
function pickColor(hex, el) { selectedColor=hex; giftlyPersonalizerUpdate('color',hex); document.querySelectorAll('.color-swatch').forEach(s=>s.classList.remove('active')); el.classList.add('active'); }
function pickSize(sz, el) { selectedSize=sz; giftlyPersonalizerUpdate('size',sz); document.querySelectorAll('.size-btn').forEach(b=>b.classList.remove('active')); el.classList.add('active'); }
function pickDesign(d, el) { selectedDesign=d; giftlyPersonalizerUpdate('design',d); document.querySelectorAll('.design-opt').forEach(x=>x.classList.remove('active')); el.classList.add('active'); }

function handlePhoto(e) {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 10*1024*1024) { giftlyToast('Photo must be under 10MB.','error'); return; }
    const reader = new FileReader();
    reader.onload = ev => {
        photoDataUrl = ev.target.result;
        personalization.photo = '[Photo Uploaded]';
        const zone = document.getElementById('photo-zone');
        const nm   = document.getElementById('photo-filename');
        if (zone) zone.classList.add('uploaded');
        if (nm)   nm.textContent = '✅ ' + file.name;
        drawPreview();
        giftlyToast('Photo uploaded! ✅','success');
    };
    reader.readAsDataURL(file);
}

/* ── Repeater ── */
function renderRepeater(key) {
    const items = repeaterData[key] || [''];
    const max = 5;
    const container = document.getElementById('repeater-' + key);
    const addBtn    = document.getElementById('rep-add-' + key);
    const countEl   = document.getElementById('rep-count-' + key);
    if (!container) return;
    container.innerHTML = items.map((v,i) => `
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:8px">
            <span style="font-size:12px;font-weight:700;color:var(--rose);width:20px">${i+1}</span>
            <input type="text" value="${v||''}" placeholder="Name ${i+1}" maxlength="30"
                   style="flex:1;padding:10px 14px;border:1.5px solid var(--border);border-radius:10px;font-family:inherit;font-size:14px;outline:none"
                   oninput="updateRepItem('${key}',${i},this.value)"
                   onfocus="this.style.borderColor='var(--rose)'"
                   onblur="this.style.borderColor='var(--border)'">
            ${i>0?`<button type="button" onclick="delRepItem('${key}',${i})" style="width:32px;height:32px;border:1.5px solid var(--border);border-radius:8px;background:white;cursor:pointer;font-size:14px">✕</button>`:'<div style="width:32px"></div>'}
        </div>`).join('');
    if (addBtn) addBtn.style.display = items.length >= max ? 'none' : 'block';
    if (countEl) countEl.textContent = items.length + '/' + max;
}
function addRepItem(key) { if(!repeaterData[key])repeaterData[key]=[''];if(repeaterData[key].length>=5)return;repeaterData[key].push('');renderRepeater(key); }
function delRepItem(key,idx) { repeaterData[key].splice(idx,1);giftlyPersonalizerUpdate(key,repeaterData[key].filter(Boolean).join(', '));renderRepeater(key); }
function updateRepItem(key,idx,val) { if(!repeaterData[key])return;repeaterData[key][idx]=val;giftlyPersonalizerUpdate(key,repeaterData[key].filter(Boolean).join(', ')); }

/* ── QTY ── */
function changeQty(d) {
    giftlyQty = Math.max(1, Math.min(typeof PRODUCT!=='undefined'?PRODUCT.stock:99, giftlyQty+d));
    const el = document.getElementById('qty-val');
    if (el) el.textContent = giftlyQty;
    const priceEl = document.getElementById('cta-price');
    if (priceEl && typeof PRODUCT!=='undefined') {
        // Re-format with current geo
        const usd = PRODUCT.price * giftlyQty;
        const geo = typeof GEO!=='undefined' ? GEO : {symbol:'$',rate:1,currency:'USD'};
        const converted = usd * geo.rate;
        priceEl.textContent = geo.symbol + (geo.currency==='JPY'?Math.round(converted):converted.toFixed(2));
    }
}

function selectThumb(id, el) {
    document.querySelectorAll('.gallery-thumb').forEach(t=>t.classList.remove('active'));
    el.classList.add('active');
}

/* ═══════════════════════════════════════════
   ADD TO CART
═══════════════════════════════════════════ */
function addToCart(buyNow = false) {
    if (typeof PRODUCT === 'undefined') return;

    // Validate required fields
    const reqFields = (PRODUCT.fields || []).filter(f => ['photo','line1','name','names','family_name'].includes(f));
    for (const f of reqFields) {
        if (f === 'photo' && !personalization.photo) { giftlyToast('Please upload a photo to continue.','error'); return; }
        if (f !== 'photo' && !personalization[f]) {
            const el = document.getElementById('field-'+f);
            if (el) { el.style.borderColor='var(--danger)'; el.focus(); setTimeout(()=>el.style.borderColor='',700); }
            giftlyToast('Please fill in all required fields (marked *).','error');
            return;
        }
    }
    if ((PRODUCT.fields||[]).includes('size') && !selectedSize) { giftlyToast('Please select a size.','error'); return; }

    const btn = document.getElementById('add-cart-btn');
    if (btn) { btn.disabled=true; btn.innerHTML='<span style="display:inline-block;width:18px;height:18px;border:2px solid rgba(255,255,255,.3);border-top-color:white;border-radius:50%;animation:spin .7s linear infinite;vertical-align:middle;margin-right:8px"></span>Adding...'; }

    const form = new FormData();
    form.append('csrf_token', CSRF);
    form.append('product_id', PRODUCT.id);
    form.append('qty', giftlyQty);

    for (const [k,v] of Object.entries(personalization)) {
        if (k !== 'photo') form.append(`personalization[${k}]`, v);
    }

    // Attach avatar state
    if (avatarState) form.append('avatar_data', JSON.stringify(avatarState));

    // Attach photo file if uploaded
    const photoInput = document.getElementById('photo-input');
    if (photoInput && photoInput.files[0]) form.append('personalization_photo', photoInput.files[0]);

    fetch(APP_URL + '/cart/add', { method:'POST', body:form, headers:{'X-Requested-With':'XMLHttpRequest'} })
    .then(r => r.json())
    .then(res => {
        if (res.ok) {
            giftlyToast('🛒 Added to cart!','success');
            const cnt = document.getElementById('cart-count');
            if (cnt) { cnt.textContent=res.count; cnt.style.display='flex'; }
            if (buyNow) window.location.href = APP_URL + '/cart';
        } else {
            giftlyToast(res.msg || 'Could not add to cart.','error');
        }
    })
    .catch(() => giftlyToast('Connection error. Try again.','error'))
    .finally(() => {
        if (btn) { btn.disabled=false; btn.innerHTML='🛒 Add to Cart'; }
    });
}

/* ═══════════════════════════════════════════
   WISHLIST
═══════════════════════════════════════════ */
function toggleWishlist(productId, btn) {
    fetch(APP_URL + '/account/wishlist', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded','X-Requested-With':'XMLHttpRequest'},
        body:`csrf_token=${CSRF}&product_id=${productId}`
    })
    .then(r=>r.json())
    .then(res => {
        if(res.ok) { giftlyToast(res.msg,'success'); if(btn)btn.textContent=res.in_wishlist?'❤️':'🤍'; }
    });
}

/* ═══════════════════════════════════════════
   TABS
═══════════════════════════════════════════ */
function switchTab(id, btn) {
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));
    btn.classList.add('active');
    const el = document.getElementById('tab-'+id);
    if (el) el.classList.add('active');
}

/* ═══════════════════════════════════════════
   TOASTS
═══════════════════════════════════════════ */
function giftlyToast(msg, type = 'info', duration = 3500) {
    const icons = {success:'✅',error:'❌',info:'ℹ️',warning:'⚠️'};
    let container = document.getElementById('giftly-toasts');
    if (!container) { container=document.createElement('div'); container.id='giftly-toasts'; container.style.cssText='position:fixed;top:90px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px'; document.body.appendChild(container); }
    const toast = document.createElement('div');
    toast.style.cssText = 'background:white;border:1px solid var(--border);border-radius:12px;padding:14px 18px;display:flex;align-items:center;gap:12px;box-shadow:0 12px 40px rgba(0,0,0,.12);min-width:280px;animation:slideIn .3s ease';
    const borderColors = {success:'var(--success)',error:'var(--danger)',info:'var(--info)',warning:'var(--warning)'};
    toast.style.borderLeft = '4px solid ' + (borderColors[type] || 'var(--info)');
    toast.innerHTML = `<span>${icons[type]}</span><span style="flex:1;font-size:14px;font-weight:500">${msg}</span><button onclick="this.parentElement.remove()" style="background:none;border:none;cursor:pointer;font-size:18px;color:#aaa">×</button>`;
    container.appendChild(toast);
    setTimeout(() => { toast.style.animation='slideOut .3s ease forwards'; setTimeout(()=>toast.remove(),300); }, duration);
}

/* ═══════════════════════════════════════════
   INIT
═══════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
    giftlyGeo.init();

    // Init avatar if configured
    if (typeof AVATAR_CONFIG !== 'undefined' && AVATAR_CONFIG) {
        GiftlyAvatar.init(AVATAR_CONFIG, 'preview-canvas', (dataUrl, state) => {
            avatarState = state;
        });
    } else if (typeof PRODUCT !== 'undefined') {
        // Text/photo customizer only
        setTimeout(drawPreview, 80);
    }

    // Init repeaters
    if (typeof PRODUCT !== 'undefined') {
        (PRODUCT.fields || []).forEach(f => {
            if (f === 'names') { repeaterData[f] = ['']; renderRepeater(f); }
        });
    }
});

// Animations
const style = document.createElement('style');
style.textContent = `
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes slideIn{from{transform:translateX(120%);opacity:0}to{transform:translateX(0);opacity:1}}
@keyframes slideOut{from{transform:translateX(0);opacity:1}to{transform:translateX(120%);opacity:0}}
@keyframes modalIn{from{transform:scale(.94) translateY(10px);opacity:0}to{transform:scale(1) translateY(0);opacity:1}}
`;
document.head.appendChild(style);
