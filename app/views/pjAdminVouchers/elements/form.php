<?php
// $v = existing voucher (update) or empty array (create); $tpl['listing_arr'] = properties the user may use
$v = isset($v) ? $v : array();
$sel_ids = isset($v['listing_ids']) ? array_map('intval', $v['listing_ids']) : array();
$type = isset($v['type']) ? $v['type'] : 'percent';
$discount = isset($v['discount']) ? rtrim(rtrim(number_format((float) $v['discount'], 2, '.', ''), '0'), '.') : '';
$is_active = !isset($v['status']) || $v['status'] == 'T';
$valid = isset($v['valid']) ? $v['valid'] : 'period';
$every = !empty($v['every']) ? $v['every'] : 'monday';
$days = __('days', true);
$day_keys = array(1 => 'monday', 2 => 'tuesday', 3 => 'wednesday', 4 => 'thursday', 5 => 'friday', 6 => 'saturday', 0 => 'sunday');
$valids = array('period' => 'lblVoucherValidPeriod', 'fixed' => 'lblVoucherValidFixed', 'recurring' => 'lblVoucherValidRecurring');
?>
<?php include dirname(__FILE__) . '/palette.php'; ?>
<style>
.vch-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 24px; max-width: 1140px; align-items: start; }
.vch-form { min-width: 0; }
.vch-step { display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 700; color: #1f2d24; margin-bottom: 16px; }
.vch-step-n { width: 26px; height: 26px; border-radius: 50%; background: var(--vch-b); color: #fff; font-size: 13px; line-height: 26px; text-align: center; flex: 0 0 26px; }
.vch-aside { position: sticky; top: 20px; }
.vch-aside-title { font-size: 12px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #8a948e; margin-bottom: 10px; }
.vch-ticket { position: relative; background: linear-gradient(135deg, var(--vch-bd), var(--vch-bl)); color: #fff; border-radius: 14px; padding: 22px 22px 18px; box-shadow: 0 10px 28px rgba(var(--vch-rgb),.25); overflow: hidden; }
.vch-ticket:before, .vch-ticket:after { content: ""; position: absolute; width: 22px; height: 22px; background: #fff; border-radius: 50%; top: 96px; }
.vch-ticket:before { left: -11px; } .vch-ticket:after { right: -11px; }
.vch-ticket-disc { font-size: 40px; font-weight: 800; line-height: 1; }
.vch-ticket-disc small { font-size: 14px; font-weight: 700; letter-spacing: .08em; margin-left: 6px; opacity: .85; }
.vch-ticket-sep { border-top: 2px dashed rgba(255,255,255,.45); margin: 32px 0 14px; }
.vch-ticket-code { font-size: 20px; font-weight: 800; letter-spacing: .12em; font-family: Menlo, Consolas, monospace; word-break: break-all; }
.vch-ticket-code.empty { opacity: .55; }
.vch-ticket-meta { margin-top: 12px; font-size: 12.5px; opacity: .92; display: flex; flex-direction: column; gap: 5px; }
.vch-ticket-meta i { width: 16px; text-align: center; margin-right: 4px; }
.vch-card { border: 1px solid #e7eaec; border-radius: 12px; padding: 22px 24px; box-shadow: 0 1px 2px rgba(16,24,20,.04); margin-bottom: 18px; background: #fff; }
.vch-card .form-group { margin-bottom: 0; }
.vch-card .control-label { font-weight: 600; font-size: 13px; color: #555; margin-bottom: 6px; display: block; }
.vch-card .form-control { height: 42px; border-radius: 6px; }
.vch-top { display: flex; align-items: flex-end; gap: 24px; }
.vch-top .vch-grow { flex: 1 1 auto; }
.vch-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px 20px; }
.vch-discount.input-group { display: flex; width: 100%; }
.vch-discount select.form-control { width: 150px; flex: 0 0 150px; border-top-right-radius: 0; border-bottom-right-radius: 0; background: #f6f8f7; font-weight: 600; }
.vch-discount input.form-control { flex: 1 1 auto; float: none; border-radius: 0; margin-left: -1px; }
.vch-discount .input-group-addon { display: flex; align-items: center; justify-content: center; height: 42px; padding: 0 14px; border-radius: 0 6px 6px 0; min-width: 46px; font-weight: 600; }
.vch-seg { display: inline-flex; background: #f1f3f2; border-radius: 8px; padding: 4px; gap: 4px; }
.vch-seg button { border: 0; background: transparent; padding: 8px 20px; border-radius: 6px; font-weight: 600; font-size: 13px; color: #666; cursor: pointer; }
.vch-seg button.active { background: #fff; color: var(--vch-b); box-shadow: 0 1px 3px rgba(0,0,0,.15); }
.vch-ms { position: relative; }
.vch-ms-box { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; min-height: 42px; border: 1px solid #dfe3e2; border-radius: 6px; padding: 5px 8px; background: #fff; cursor: text; }
.vch-ms.open .vch-ms-box { border-color: var(--vch-b); box-shadow: 0 0 0 2px rgba(var(--vch-rgb),.12); }
.vch-chips { display: contents; }
.vch-chip { display: inline-flex; align-items: center; gap: 6px; background: var(--vch-chip); color: var(--vch-b); border-radius: 14px; padding: 3px 6px 3px 12px; font-size: 13px; font-weight: 600; max-width: 100%; }
.vch-chip span.vch-chip-x { cursor: pointer; width: 18px; height: 18px; line-height: 17px; text-align: center; border-radius: 50%; background: rgba(var(--vch-rgb),.15); font-size: 14px; }
.vch-chip span.vch-chip-x:hover { background: var(--vch-b); color: #fff; }
.vch-ms-search { flex: 1 1 60px; border: 0; outline: 0; background: transparent; min-width: 60px; height: 30px; font-size: 14px; }
.vch-ms-menu { position: absolute; z-index: 30; left: 0; right: 0; top: calc(100% + 4px); background: #fff; border: 1px solid #dfe3e2; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,.12); max-height: 240px; overflow-y: auto; padding: 4px 0; }
.vch-ms-opt { display: flex; align-items: center; gap: 10px; padding: 9px 14px; cursor: pointer; font-size: 14px; }
.vch-ms-opt:hover, .vch-ms-opt.hl { background: var(--vch-hover); }
.vch-ms-opt.vch-ms-all { font-weight: 600; border-bottom: 1px solid #eef1ef; }
.vch-ms-check { flex: 0 0 18px; width: 18px; height: 18px; border: 2px solid #b9c4bf; border-radius: 4px; position: relative; }
.vch-ms-opt[data-selected="1"] .vch-ms-check, .vch-ms-opt.vch-ms-all.on .vch-ms-check { background: var(--vch-b); border-color: var(--vch-b); }
.vch-ms-opt[data-selected="1"] .vch-ms-check:after, .vch-ms-opt.vch-ms-all.on .vch-ms-check:after { content: ""; position: absolute; left: 4px; top: 0; width: 5px; height: 10px; border: solid #fff; border-width: 0 2px 2px 0; transform: rotate(45deg); }
.vch-ms-empty { padding: 12px 14px; color: #888; font-size: 13px; }
.vch-hint { color: #888; font-size: 12.5px; margin: 10px 0 16px; }
.vch-dates { background: var(--vch-hover); border: 1px dashed var(--vch-tint-bd); border-radius: 8px; padding: 16px; }
.vch-actions { display: flex; justify-content: space-between; align-items: center; }
@media (max-width: 1000px) { .vch-layout { grid-template-columns: 1fr; } .vch-aside { position: static; order: -1; } }
@media (max-width: 640px) { .vch-grid { grid-template-columns: 1fr; } .vch-top { flex-direction: column; align-items: stretch; } }
</style>
<div class="vch-layout">
<div class="vch-form">
    <div class="vch-card">
        <div class="vch-step"><span class="vch-step-n">1</span><?php __('lblVoucherStepProperties'); ?></div>
                <div class="vch-top">
            <div class="form-group vch-grow">
                <label class="control-label"><?php __('lblVoucherProperty'); ?></label>
                <div class="vch-ms" data-all="<?php echo pjSanitize::html(__('lblVoucherSelectAll', true)); ?>">
                    <div class="vch-ms-box">
                        <span class="vch-chips"></span>
                        <input type="text" class="vch-ms-search" autocomplete="off" placeholder="<?php __('lblVoucherSearchProperty', false, true); ?>">
                    </div>
                    <div class="vch-ms-menu" style="display:none">
                        <?php foreach ($tpl['listing_arr'] as $l) {
                            $label = stripslashes($l['title']) . (!empty($l['listing_refid']) ? ' (' . $l['listing_refid'] . ')' : '');
                        ?>
                            <div class="vch-ms-opt" data-id="<?php echo (int) $l['id']; ?>" data-label="<?php echo pjSanitize::html($label); ?>"<?php echo in_array((int) $l['id'], $sel_ids, true) ? ' data-selected="1"' : ''; ?>><span class="vch-ms-check"></span><span class="vch-ms-text"><?php echo pjSanitize::html(stripslashes($l['title'])); ?><?php echo !empty($l['listing_refid']) ? ' <small>(' . pjSanitize::html($l['listing_refid']) . ')</small>' : ''; ?></span></div>
                        <?php } ?>
                        <div class="vch-ms-empty" style="display:none"><?php __('lblVoucherNoProperty'); ?></div>
                    </div>
                    <div class="vch-ms-hidden"></div>
                </div>
                <label class="error vch-props-error" style="display:none"><?php __('lblVoucherPropertiesRequired'); ?></label>
                <div class="vch-hint" style="margin-bottom:0"><?php __('lblVoucherMultiHint'); ?></div>
            </div>
            <div class="form-group">
                <label class="control-label"><?php __('plugin_base_status');?></label>
                <div class="switch onoffswitch-data">
                    <div class="onoffswitch">
                        <input type="checkbox" class="onoffswitch-checkbox" id="status" name="status"<?php echo $is_active ? ' checked' : ''; ?>>
                        <label class="onoffswitch-label" for="status">
                            <span class="onoffswitch-inner" data-on="<?php __('plugin_base_filter_ARRAY_active', false, true); ?>" data-off="<?php __('plugin_base_filter_ARRAY_inactive', false, true); ?>"></span>
                            <span class="onoffswitch-switch"></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="vch-card">
        <div class="vch-step"><span class="vch-step-n">2</span><?php __('lblVoucherStepDiscount'); ?></div>
                <div class="vch-grid">
            <div class="form-group">
                <label class="control-label"><?php __('lblVoucherCode'); ?></label>
                <input type="text" name="code" maxlength="50" class="form-control required" data-msg-required="<?php __('pj_field_required', false, true); ?>" value="<?php echo isset($v['code']) ? pjSanitize::html($v['code']) : ''; ?>" autocomplete="off" style="text-transform: uppercase;">
            </div>
            <div class="form-group">
                <label class="control-label"><?php __('lblVoucherDiscount'); ?></label>
                <div class="input-group vch-discount">
                    <select name="type" class="form-control" title="<?php __('lblVoucherType', false, true); ?>">
                        <option value="percent"<?php echo $type == 'percent' ? ' selected="selected"' : ''; ?>><?php __('lblVoucherTypePercent'); ?></option>
                        <option value="amount"<?php echo $type == 'amount' ? ' selected="selected"' : ''; ?>><?php __('lblVoucherTypeAmount'); ?></option>
                    </select>
                    <input type="text" name="discount" class="form-control required" data-msg-required="<?php __('pj_field_required', false, true); ?>" value="<?php echo pjSanitize::html($discount); ?>" autocomplete="off">
                    <span class="input-group-addon voucher-addon-pct">%</span>
                    <span class="input-group-addon voucher-addon-amt"><?php echo pjSanitize::html(pjCurrency::getCurrencySign($tpl['option_arr']['o_currency'])); ?></span>
                </div>
            </div>
        </div>
    </div>
    <div class="vch-card">
        <div class="vch-step"><span class="vch-step-n">3</span><?php __('lblVoucherStepValidity'); ?></div>
                <label class="control-label"><?php __('lblVoucherValidType'); ?></label>
        <div class="vch-seg" role="group">
            <?php foreach ($valids as $k => $lbl) { ?>
                <button type="button" data-valid="<?php echo $k; ?>" class="<?php echo $valid == $k ? 'active' : ''; ?>"><?php __($lbl); ?></button>
            <?php } ?>
        </div>
        <select name="valid" class="form-control" style="display:none">
            <?php foreach ($valids as $k => $lbl) { ?>
                <option value="<?php echo $k; ?>"<?php echo $valid == $k ? ' selected="selected"' : ''; ?>><?php __($lbl); ?></option>
            <?php } ?>
        </select>
        <div class="vch-hint"><?php __('lblVoucherValidHint'); ?></div>
        <div class="vch-dates">
            <div class="vch-grid">
                <div class="form-group voucher-box voucher-box-recurring" style="grid-column: 1 / -1;">
                    <label class="control-label"><?php __('lblVoucherEvery'); ?></label>
                    <select name="every" class="form-control" style="max-width: 280px;">
                        <?php foreach ($day_keys as $n => $key) { ?>
                            <option value="<?php echo $key; ?>"<?php echo $every == $key ? ' selected="selected"' : ''; ?>><?php echo pjSanitize::html(isset($days[$n]) ? $days[$n] : ucfirst($key)); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="form-group voucher-box-from">
                    <label class="control-label voucher-label-from"><?php __('lblVoucherValidFrom'); ?></label>
                    <label class="control-label voucher-label-date" style="display:none"><?php __('lblVoucherFixedDate'); ?></label>
                    <input type="date" name="valid_from" class="form-control" value="<?php echo !empty($v['valid_from']) ? pjSanitize::html($v['valid_from']) : ''; ?>">
                </div>
                <div class="form-group voucher-box voucher-box-range">
                    <label class="control-label"><?php __('lblVoucherValidTo'); ?></label>
                    <input type="date" name="valid_to" class="form-control" value="<?php echo !empty($v['valid_to']) ? pjSanitize::html($v['valid_to']) : ''; ?>">
                </div>
            </div>
        </div>
    </div>
</div>
<aside class="vch-aside">
    <div class="vch-aside-title"><?php __('lblVoucherPreviewTitle'); ?></div>
    <div class="vch-ticket" id="vchTicket" data-code="<?php __('lblVoucherPreviewCode', false, true); ?>" data-off="<?php __('lblVoucherPreviewOff', false, true); ?>" data-noprops="<?php __('lblVoucherPreviewNoProps', false, true); ?>" data-nodates="<?php __('lblVoucherPreviewNoDates', false, true); ?>" data-sign="<?php echo pjSanitize::html(pjCurrency::getCurrencySign($tpl['option_arr']['o_currency'])); ?>">
        <div class="vch-ticket-disc"><span class="vt-val">0</span><small class="vt-off"></small></div>
        <div class="vch-ticket-sep"></div>
        <div class="vch-ticket-code vt-code"></div>
        <div class="vch-ticket-meta">
            <div><i class="fa fa-home"></i><span class="vt-props"></span></div>
            <div><i class="fa fa-calendar-o"></i><span class="vt-dates"></span></div>
        </div>
    </div>
</aside>
</div>
<script>
(function () {
    var t = document.getElementById('vchTicket'), f = t && t.closest('.vch-layout').querySelector('.vch-form'); if (!t) { return; }
    function q(s) { return t.querySelector(s); }
    function upd() {
        var code = (f.querySelector('input[name=code]').value || '').toUpperCase().trim(), type = f.querySelector('select[name=type]').value,
            disc = f.querySelector('input[name=discount]').value || '0', valid = f.querySelector('select[name=valid]').value,
            vf = f.querySelector('input[name=valid_from]').value, vt = f.querySelector('input[name=valid_to]').value,
            n = f.querySelectorAll('.vch-ms-hidden input').length, every = f.querySelector('select[name=every]');
        q('.vt-val').textContent = type === 'percent' ? disc + '%' : disc + ' ' + t.getAttribute('data-sign');
        q('.vt-off').textContent = t.getAttribute('data-off');
        var c = q('.vt-code'); c.textContent = code || t.getAttribute('data-code'); c.classList.toggle('empty', !code);
        q('.vt-props').textContent = n ? (n === 1 ? f.querySelector('.vch-chip span').textContent : f.querySelector('.vch-chip span').textContent + ' +' + (n - 1)) : t.getAttribute('data-noprops');
        var d = [];
        if (valid === 'recurring') { d.push(every.options[every.selectedIndex].text); }
        if (vf) { d.push(vf); }
        if (valid !== 'fixed' && vt) { d.push('→ ' + vt); }
        q('.vt-dates').textContent = d.length ? d.join(' ') : t.getAttribute('data-nodates');
    }
    f.addEventListener('input', upd); f.addEventListener('change', upd); f.addEventListener('click', function () { setTimeout(upd, 0); }); document.addEventListener('mousedown', function () { setTimeout(upd, 0); });
    upd(); window.addEventListener('load', upd);
})();
</script>
<script>
(function () {
    var seg = document.querySelectorAll('.vch-seg button'), sel = document.querySelector('select[name=valid]');
    for (var i = 0; i < seg.length; i++) {
        seg[i].addEventListener('click', function () {
            for (var j = 0; j < seg.length; j++) { seg[j].classList.remove('active'); }
            this.classList.add('active');
            sel.value = this.getAttribute('data-valid');
            if (window.jQuery) { jQuery(sel).trigger('change'); }
        });
    }
})();
</script>
<script>
(function () {
    var root = document.querySelector('.vch-ms');
    if (!root) { return; }
    var box = root.querySelector('.vch-ms-box'), chips = root.querySelector('.vch-chips'), search = root.querySelector('.vch-ms-search'),
        menu = root.querySelector('.vch-ms-menu'), hidden = root.querySelector('.vch-ms-hidden'), empty = root.querySelector('.vch-ms-empty'),
        opts = [].slice.call(menu.querySelectorAll('.vch-ms-opt')), form = root.closest('form'), allOpt = null;
    if (opts.length > 1) {
        allOpt = document.createElement('div');
        allOpt.className = 'vch-ms-opt vch-ms-all';
        allOpt.innerHTML = '<span class="vch-ms-check"></span><span class="vch-ms-text"></span>';
        allOpt.querySelector('.vch-ms-text').textContent = root.getAttribute('data-all');
        menu.insertBefore(allOpt, menu.firstChild);
    }
    function visibleOpts() { return opts.filter(function (o) { return o.style.display !== 'none'; }); }
    function render() {
        chips.innerHTML = ''; hidden.innerHTML = '';
        opts.forEach(function (o) {
            if (o.getAttribute('data-selected') === '1') {
                var c = document.createElement('span'); c.className = 'vch-chip';
                var t = document.createElement('span'); t.textContent = o.getAttribute('data-label');
                var x = document.createElement('span'); x.className = 'vch-chip-x'; x.innerHTML = '&times;';
                x.addEventListener('mousedown', function (e) { e.preventDefault(); e.stopPropagation(); toggle(o, false); });
                c.appendChild(t); c.appendChild(x); chips.appendChild(c);
                var h = document.createElement('input'); h.type = 'hidden'; h.name = 'listing_id[]'; h.value = o.getAttribute('data-id'); hidden.appendChild(h);
            }
        });
        if (allOpt) {
            var vis = visibleOpts();
            allOpt.classList.toggle('on', vis.length > 0 && vis.every(function (o) { return o.getAttribute('data-selected') === '1'; }));
        }
        var err = root.parentNode.querySelector('.vch-props-error');
        if (err && hidden.children.length) { err.style.display = 'none'; }
        search.placeholder = chips.children.length ? '' : search.getAttribute('data-ph');
    }
    function toggle(o, on) {
        if (on === undefined) { on = o.getAttribute('data-selected') !== '1'; }
        if (on) { o.setAttribute('data-selected', '1'); } else { o.removeAttribute('data-selected'); }
        render();
        if (window.jQuery) { jQuery(form).trigger('vch:change'); }
    }
    function filter() {
        var q = search.value.toLowerCase(), n = 0;
        opts.forEach(function (o) { var show = o.getAttribute('data-label').toLowerCase().indexOf(q) !== -1; o.style.display = show ? '' : 'none'; if (show) { n++; } });
        empty.style.display = n ? 'none' : 'block';
        if (allOpt) { allOpt.style.display = n > 1 ? '' : 'none'; }
        render();
    }
    function open() { root.classList.add('open'); menu.style.display = 'block'; }
    function close() { root.classList.remove('open'); menu.style.display = 'none'; search.value = ''; filter(); }
    search.setAttribute('data-ph', search.placeholder);
    box.addEventListener('click', function () { search.focus(); open(); });
    search.addEventListener('focus', open);
    search.addEventListener('input', function () { open(); filter(); });
    search.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { close(); search.blur(); }
        if (e.key === 'Enter') { e.preventDefault(); var v = visibleOpts(); if (v.length === 1) { toggle(v[0]); search.value = ''; filter(); } }
        if (e.key === 'Backspace' && !search.value) { var sel = opts.filter(function (o) { return o.getAttribute('data-selected') === '1'; }); if (sel.length) { toggle(sel[sel.length - 1], false); } }
    });
    opts.forEach(function (o) { o.addEventListener('mousedown', function (e) { e.preventDefault(); toggle(o); }); });
    if (allOpt) {
        allOpt.addEventListener('mousedown', function (e) {
            e.preventDefault();
            var vis = visibleOpts(), all = vis.every(function (o) { return o.getAttribute('data-selected') === '1'; });
            vis.forEach(function (o) { if (all) { o.removeAttribute('data-selected'); } else { o.setAttribute('data-selected', '1'); } });
            render();
            if (window.jQuery) { jQuery(form).trigger('vch:change'); }
        });
    }
    document.addEventListener('mousedown', function (e) { if (!root.contains(e.target)) { close(); } });
    render();
})();
</script>
