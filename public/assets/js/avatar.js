/**
 * GIFTLY — Avatar / Character Customizer
 * Works with any PNG or SVG layer assets purchased from Etsy
 *
 * HOW IT WORKS:
 * 1. Admin configures layers for a product (skin, hair, outfit, etc.)
 * 2. Each layer group has options (images from your Etsy purchase)
 * 3. Customer clicks options → layers are stacked on HTML5 Canvas in real-time
 * 4. Final composite is saved as base64 with the order
 */

const GiftlyAvatar = (() => {

    let config    = null;   // Layer config from server
    let selected  = {};     // Currently selected options { layerKey: optionIndex }
    let canvas    = null;
    let ctx       = null;
    let imageCache = {};    // Preloaded images
    let onUpdate  = null;   // Callback when avatar changes

    /**
     * Initialize the avatar customizer
     * @param {Object} cfg - Layer configuration from server
     * @param {string} canvasId - ID of the canvas element
     * @param {Function} callback - Called with base64 data URL when avatar updates
     */
    function init(cfg, canvasId, callback) {
        config   = cfg;
        canvas   = document.getElementById(canvasId);
        onUpdate = callback;

        if (!canvas) return;
        ctx = canvas.getContext('2d');
        canvas.width  = cfg.canvas_w || 600;
        canvas.height = cfg.canvas_h || 600;

        // Set defaults (first option of each layer)
        if (cfg.layers) {
            cfg.layers.forEach(layer => {
                if (layer.options && layer.options.length > 0) {
                    selected[layer.key] = 0;
                }
            });
        }

        // Preload all images, then draw
        preloadImages().then(() => {
            drawAvatar();
            renderControls();
        });
    }

    /**
     * Preload all layer images into cache
     */
    async function preloadImages() {
        if (!config || !config.layers) return;
        const promises = [];
        config.layers.forEach(layer => {
            (layer.options || []).forEach(opt => {
                if (opt.src && !imageCache[opt.src]) {
                    promises.push(new Promise((resolve) => {
                        const img = new Image();
                        img.crossOrigin = 'anonymous';
                        img.onload  = () => { imageCache[opt.src] = img; resolve(); };
                        img.onerror = () => resolve(); // Silently skip missing images
                        img.src = opt.src;
                    }));
                }
            });
        });
        return Promise.all(promises);
    }

    /**
     * Draw the full avatar by stacking all selected layers
     */
    function drawAvatar() {
        if (!ctx || !config) return;
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        // Draw background if set
        if (config.bg_color) {
            ctx.fillStyle = config.bg_color;
            ctx.fillRect(0, 0, canvas.width, canvas.height);
        }

        // Draw layers in order
        (config.layers || []).forEach(layer => {
            if (!layer.visible && layer.visible === false) return;

            const optIdx = selected[layer.key];
            if (optIdx === undefined || optIdx === null) return;

            const opt = layer.options[optIdx];
            if (!opt || !opt.src) return;

            const img = imageCache[opt.src];
            if (!img) return;

            ctx.save();

            // Apply opacity if set
            if (layer.opacity !== undefined) ctx.globalAlpha = layer.opacity;

            // Apply blend mode if set
            if (layer.blend_mode) ctx.globalCompositeOperation = layer.blend_mode;

            // Draw the layer image
            ctx.drawImage(
                img,
                layer.x || 0,
                layer.y || 0,
                layer.w || canvas.width,
                layer.h || canvas.height
            );

            ctx.restore();
        });

        // Notify callback
        if (onUpdate) {
            try {
                const dataUrl = canvas.toDataURL('image/png');
                onUpdate(dataUrl, { ...selected });
            } catch(e) {}
        }
    }

    /**
     * Select an option for a layer
     */
    function selectOption(layerKey, optionIndex) {
        selected[layerKey] = optionIndex;
        drawAvatar();
        // Update UI
        document.querySelectorAll(`[data-layer="${layerKey}"]`).forEach(el => el.classList.remove('selected'));
        const activeEl = document.querySelector(`[data-layer="${layerKey}"][data-option="${optionIndex}"]`);
        if (activeEl) activeEl.classList.add('selected');
    }

    /**
     * Render the controls UI into the container
     */
    function renderControls(containerId = 'avatar-controls') {
        const container = document.getElementById(containerId);
        if (!container || !config || !config.layers) return;

        container.innerHTML = '';

        config.layers.forEach(layer => {
            if (!layer.options || !layer.options.length) return;

            const section = document.createElement('div');
            section.className = 'avatar-layer-section';
            section.innerHTML = `<div class="avatar-layer-label">${layer.label || layer.key}</div>`;

            const grid = document.createElement('div');
            grid.className = 'avatar-options-grid';

            layer.options.forEach((opt, idx) => {
                const btn = document.createElement('div');
                btn.className = 'avatar-option' + (selected[layer.key] === idx ? ' selected' : '');
                btn.setAttribute('data-layer', layer.key);
                btn.setAttribute('data-option', idx);
                btn.title = opt.label || '';

                if (opt.preview) {
                    // Use a preview thumbnail image
                    btn.innerHTML = `<img src="${opt.preview}" alt="${opt.label || ''}">`;
                } else if (opt.color) {
                    // Color swatch option
                    btn.style.background = opt.color;
                    btn.className += ' avatar-color-swatch';
                } else if (opt.src) {
                    // Use the layer image itself as preview
                    btn.innerHTML = `<img src="${opt.src}" alt="${opt.label || ''}">`;
                } else {
                    btn.textContent = opt.label || idx + 1;
                }

                btn.addEventListener('click', () => selectOption(layer.key, idx));
                grid.appendChild(btn);
            });

            section.appendChild(grid);
            container.appendChild(section);
        });
    }

    /**
     * Get current avatar state for saving with order
     */
    function getState() {
        return {
            selected:  { ...selected },
            dataUrl:   canvas ? canvas.toDataURL('image/png') : null,
            config_id: config?.id || null,
        };
    }

    /**
     * Export final avatar as PNG blob for upload
     */
    function exportBlob(callback) {
        if (!canvas) return;
        canvas.toBlob(callback, 'image/png');
    }

    return { init, selectOption, getState, exportBlob, drawAvatar };

})();


// ============================================================
//  AVATAR ADMIN CONFIG BUILDER
//  Used in the admin panel to set up layers for a product
// ============================================================
const GiftlyAvatarAdmin = (() => {

    let layers = [];

    function init(existingConfig) {
        if (existingConfig && existingConfig.layers) {
            layers = existingConfig.layers;
        }
        render();
    }

    function addLayer() {
        layers.push({
            key:     'layer_' + Date.now(),
            label:   'New Layer',
            options: [],
            x: 0, y: 0, w: 600, h: 600,
            visible: true, opacity: 1, blend_mode: 'source-over',
        });
        render();
    }

    function removeLayer(idx) {
        layers.splice(idx, 1);
        render();
    }

    function addOption(layerIdx) {
        layers[layerIdx].options.push({ src: '', label: '', preview: '', color: '' });
        render();
    }

    function removeOption(layerIdx, optIdx) {
        layers[layerIdx].options.splice(optIdx, 1);
        render();
    }

    function render() {
        const container = document.getElementById('avatar-admin-layers');
        if (!container) return;
        container.innerHTML = '';

        layers.forEach((layer, lIdx) => {
            const div = document.createElement('div');
            div.className = 'avatar-admin-layer';
            div.innerHTML = `
                <div class="aal-header">
                    <input class="aal-key" value="${e(layer.key)}" placeholder="layer key (e.g. skin)" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'key',this.value)">
                    <input class="aal-label" value="${e(layer.label)}" placeholder="Display label (e.g. Skin Tone)" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'label',this.value)">
                    <button onclick="GiftlyAvatarAdmin.removeLayer(${lIdx})" class="aal-del">Remove Layer</button>
                </div>
                <div class="aal-positions">
                    <label>X: <input type="number" value="${layer.x||0}" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'x',+this.value)" style="width:60px"></label>
                    <label>Y: <input type="number" value="${layer.y||0}" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'y',+this.value)" style="width:60px"></label>
                    <label>W: <input type="number" value="${layer.w||600}" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'w',+this.value)" style="width:60px"></label>
                    <label>H: <input type="number" value="${layer.h||600}" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'h',+this.value)" style="width:60px"></label>
                    <label>Opacity: <input type="number" min="0" max="1" step="0.1" value="${layer.opacity??1}" oninput="GiftlyAvatarAdmin.updateLayer(${lIdx},'opacity',+this.value)" style="width:50px"></label>
                </div>
                <div class="aal-options">
                    ${(layer.options||[]).map((opt,oIdx) => `
                        <div class="aal-option">
                            <span style="font-size:12px;font-weight:600;color:#888">${oIdx+1}</span>
                            <input placeholder="Image URL or /assets/uploads/avatars/file.png" value="${e(opt.src||'')}" oninput="GiftlyAvatarAdmin.updateOption(${lIdx},${oIdx},'src',this.value)" style="flex:2">
                            <input placeholder="Label" value="${e(opt.label||'')}" oninput="GiftlyAvatarAdmin.updateOption(${lIdx},${oIdx},'label',this.value)" style="flex:1">
                            <input placeholder="Preview URL (optional)" value="${e(opt.preview||'')}" oninput="GiftlyAvatarAdmin.updateOption(${lIdx},${oIdx},'preview',this.value)" style="flex:1">
                            <input type="color" value="${opt.color||'#ffffff'}" oninput="GiftlyAvatarAdmin.updateOption(${lIdx},${oIdx},'color',this.value)" title="Color swatch (optional)" style="width:36px">
                            <button onclick="GiftlyAvatarAdmin.removeOption(${lIdx},${oIdx})">✕</button>
                        </div>`).join('')}
                    <button onclick="GiftlyAvatarAdmin.addOption(${lIdx})" class="aal-add-opt">+ Add Option</button>
                </div>`;
            container.appendChild(div);
        });

        // Keep hidden input updated
        const input = document.getElementById('avatar-layers-json');
        if (input) input.value = JSON.stringify(layers);
    }

    function updateLayer(idx, key, val) {
        layers[idx][key] = val;
        const input = document.getElementById('avatar-layers-json');
        if (input) input.value = JSON.stringify(layers);
    }

    function updateOption(layerIdx, optIdx, key, val) {
        layers[layerIdx].options[optIdx][key] = val;
        const input = document.getElementById('avatar-layers-json');
        if (input) input.value = JSON.stringify(layers);
    }

    function e(s) { const d=document.createElement('div'); d.textContent=s; return d.innerHTML; }

    return { init, addLayer, removeLayer, addOption, removeOption, updateLayer, updateOption };

})();
