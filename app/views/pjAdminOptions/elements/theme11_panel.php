<?php
/**
 * Theme 11 - "Customize design" panel (Options > Preview). Shown only while Theme 11 is the selected theme.
 * Changes are applied live to the preview iframe; Save stores them (validated on the server).
 */
require_once PJ_CONFIG_PATH . 'theme11.inc.php';
$t11_cur = t11_sanitize(isset($tpl['option_arr']['o_theme11_design']) ? $tpl['option_arr']['o_theme11_design'] : '');
$t11_pals = t11_palettes();
$t11_pal_out = array();
foreach ($t11_pals as $id => $p) { $t11_pal_out[$id] = array('name' => t11_label('t11_pal_' . $id), 'colors' => $p['colors']); }
$t11_font_out = array();
foreach (t11_fonts() as $id => $f) { $t11_font_out[$id] = array('name' => $f[0], 'family' => $f[1], 'google' => $f[2]); }
$t11_shapes = t11_shapes();
$t11_txt = array();
foreach (array_keys(t11_labels()) as $k) { $t11_txt[$k] = t11_label($k); }
$t11_color_keys = array('page', 'card', 'soft', 'line', 'accent', 'heading', 'body', 'muted', 'link', 'price', 'btn', 'btn_text', 'btn_hover', 'btn2', 'btn2_text');
?>
<style type="text/css">
#t11apFab{position:fixed;right:22px;bottom:22px;z-index:1050;border:0;background:#2a6fa8;color:#fff;border-radius:999px;padding:13px 22px;font-weight:600;font-size:14px;box-shadow:0 10px 26px rgba(0,0,0,.35);cursor:pointer}
#t11apFab:hover{background:#1f5a8c}
#t11apPanel{position:fixed;top:0;right:0;bottom:0;width:360px;max-width:100%;background:#fff;z-index:1060;box-shadow:-12px 0 40px rgba(0,0,0,.35);transform:translateX(105%);transition:transform .25s ease;display:flex;flex-direction:column;color:#22303c}
#t11apPanel.open{transform:none}
#t11apPanel .hd{display:flex;align-items:center;justify-content:space-between;padding:16px 18px;border-bottom:1px solid #eee;font-weight:600;font-size:15px}
#t11apPanel .hd button{border:0;background:none;font-size:26px;line-height:1;color:#777;cursor:pointer}
#t11apPanel .tabs{display:flex;border-bottom:1px solid #eee}
#t11apPanel .tabs button{flex:1;border:0;background:none;padding:11px 6px;font-weight:600;font-size:13px;color:#7a8794;border-bottom:3px solid transparent;cursor:pointer}
#t11apPanel .tabs button.on{color:#2a6fa8;border-bottom-color:#2a6fa8}
#t11apPanel .bd{flex:1;overflow:auto;padding:6px 18px 18px}
#t11apPanel .note{font-size:12.5px;color:#6d7a86;margin:12px 0 4px}
#t11apPanel h4{margin:14px 0 10px;font-size:11.5px;text-transform:uppercase;letter-spacing:.07em;color:#7a8794}
#t11apPanel .pals{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}
#t11apPanel .pal{border:1px solid #e1e7ec;background:#fff;border-radius:10px;padding:8px;text-align:left;display:flex;flex-direction:column;gap:6px;font-size:12.5px;font-weight:600;color:#22303c;cursor:pointer}
#t11apPanel .pal.on{border-color:#2a6fa8;box-shadow:0 0 0 2px rgba(42,111,168,.22)}
#t11apPanel .sw{display:flex;border-radius:6px;overflow:hidden;height:20px}
#t11apPanel .sw i{flex:1}
#t11apPanel .t11row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:6px 0;margin:0;font-size:13px}#t11apPanel .t11row:before,#t11apPanel .t11row:after{display:none}#t11apPanel .t11row>span{flex:1}
#t11apPanel .t11row input[type=color]{width:42px;height:28px;border:1px solid #ddd;border-radius:6px;padding:2px;background:#fff}
#t11apPanel .t11row select{border:1px solid #ddd;border-radius:6px;padding:7px 8px;font-size:13px;width:100%;max-width:none;height:auto;background:#fff}
#t11apPanel .seg{display:flex;gap:6px;flex:1;justify-content:flex-start;flex-wrap:wrap}
#t11apPanel .seg button{border:1px solid #dde3e8;background:#fff;border-radius:8px;padding:6px 10px;font-size:12.5px;font-weight:600;color:#22303c;cursor:pointer}
#t11apPanel .seg button.on{background:#2a6fa8;border-color:#2a6fa8;color:#fff}
#t11apPanel .ft{display:flex;gap:10px;padding:14px 18px;border-top:1px solid #eee;align-items:center}
#t11apPanel .ft button{flex:1;border-radius:10px;padding:11px;font-weight:600;font-size:13.5px;border:1px solid #dde3e8;background:#fff;color:#22303c;cursor:pointer}
#t11apPanel .ft .save{background:#2a6fa8;border-color:#2a6fa8;color:#fff}
#t11apPanel .msg{font-size:12.5px;padding:0 18px 10px;min-height:20px}
#t11apPanel .msg.ok{color:#1e6a45}#t11apPanel .msg.err{color:#a3321f}
</style>
<button type="button" id="t11apFab" style="display:none"><?php echo pjSanitize::html($t11_txt['t11_customize']); ?></button>
<div id="t11apPanel" aria-hidden="true">
	<div class="hd"><span><?php echo pjSanitize::html($t11_txt['t11_customize']); ?></span><button type="button" id="t11apClose" aria-label="<?php echo pjSanitize::html($t11_txt['t11_close']); ?>">&times;</button></div>
	<div class="tabs" id="t11apTabs">
		<button type="button" data-t="colors" class="on"><?php echo pjSanitize::html($t11_txt['t11_tab_colors']); ?></button>
		<button type="button" data-t="fonts"><?php echo pjSanitize::html($t11_txt['t11_tab_fonts']); ?></button>
		<button type="button" data-t="shape"><?php echo pjSanitize::html($t11_txt['t11_tab_shape']); ?></button>
	</div>
	<div class="bd" id="t11apBody"></div>
	<div class="msg" id="t11apMsg"></div>
	<div class="ft">
		<button type="button" id="t11apReset"><?php echo pjSanitize::html($t11_txt['t11_reset']); ?></button>
		<button type="button" class="save" id="t11apSave"><?php echo pjSanitize::html($t11_txt['t11_save']); ?></button>
	</div>
</div>
<script type="text/javascript">
(function () {
	var PALS = <?php echo json_encode($t11_pal_out); ?>,
		FONTS = <?php echo json_encode($t11_font_out); ?>,
		RADIUS = <?php echo json_encode($t11_shapes['radius']); ?>,
		SHADOW = <?php echo json_encode($t11_shapes['shadow']); ?>,
		TXT = <?php echo json_encode($t11_txt); ?>,
		CKEYS = <?php echo json_encode($t11_color_keys); ?>,
		DEF = <?php echo json_encode(t11_defaults()); ?>,
		T = <?php echo json_encode($t11_cur); ?>,
		SAVED = JSON.parse(JSON.stringify(T)),
		tab = 'colors',
		VARNAME = {page:'page',card:'card',soft:'soft',line:'line',accent:'accent',heading:'heading',body:'body',muted:'muted',link:'link',price:'price',btn:'btn',btn_text:'btn-text',btn_hover:'btn-hover',btn2:'btn2',btn2_text:'btn2-text'},
		fab = document.getElementById('t11apFab'), panel = document.getElementById('t11apPanel'), body = document.getElementById('t11apBody'),
		msg = document.getElementById('t11apMsg'), iframe = document.getElementById('iframeEditor');
	function esc(s) { return String(s).replace(/[&<>"]/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]; }); }
	function vars() {
		var o = {}, k;
		for (k in VARNAME) { o['--t11-' + VARNAME[k]] = T.colors[k]; }
		o['--t11-font-head'] = o['--t11-font-body'] = FONTS[T.font].family;
		o['--t11-fs'] = T.fs; o['--t11-hw'] = T.hw;
		var r = RADIUS[T.radius];
		o['--t11-r'] = r[0] + 'px'; o['--t11-rb'] = r[1] + 'px'; o['--t11-ri'] = r[2] + 'px'; o['--t11-cell'] = r[3] + 'px';
		o['--t11-bw'] = T.border; o['--t11-shadow'] = SHADOW[T.shadow];
		return o;
	}
	function apply() {
		var doc;
		try { doc = iframe.contentWindow.document; } catch (e) { return; }
		if (!doc || !doc.body) { return; }
		var v = vars(), els = doc.querySelectorAll('[id^=pjWrapperVacationRental]'), i, k;
		for (i = 0; i < els.length; i++) { for (k in v) { els[i].style.setProperty(k, v[k]); } }
		var g = FONTS[T.font].google, link = doc.getElementById('t11apFont');
		if (g) {
			if (!link) { link = doc.createElement('link'); link.id = 't11apFont'; link.rel = 'stylesheet'; doc.head.appendChild(link); }
			link.href = 'https://fonts.googleapis.com/css2?family=' + g + '&display=swap';
		}
	}
	function sameColors(a, b) { return CKEYS.every(function (k) { return a[k] === b[k]; }); }
	function render() {
		var h = '';
		if (tab === 'colors') {
			h += '<p class="note">' + esc(TXT.t11_hint) + '</p><h4>' + esc(TXT.t11_palettes) + '</h4><div class="pals">';
			Object.keys(PALS).forEach(function (id) {
				var c = PALS[id].colors;
				h += '<button type="button" class="pal' + (T.palette === id ? ' on' : '') + '" data-pal="' + id + '"><span class="sw">' + ['page', 'soft', 'accent', 'btn', 'heading'].map(function (k) { return '<i style="background:' + c[k] + '"></i>'; }).join('') + '</span>' + esc(PALS[id].name) + '</button>';
			});
			h += '</div><h4>' + esc(TXT.t11_tab_colors) + '</h4>';
			CKEYS.forEach(function (k) { h += '<div class="t11row"><span>' + esc(TXT['t11_c_' + k]) + '</span><input type="color" data-c="' + k + '" value="' + T.colors[k] + '"></div>'; });
		} else if (tab === 'fonts') {
			h += '<h4>' + esc(TXT.t11_font) + '</h4><div class="t11row"><select id="t11apFont">';
			Object.keys(FONTS).forEach(function (id) { h += '<option value="' + id + '"' + (T.font === id ? ' selected' : '') + '>' + esc(FONTS[id].name) + '</option>'; });
			h += '</select></div><h4>' + esc(TXT.t11_font_size) + '</h4><div class="t11row"><div class="seg" data-k="fs">' + ['14px', '15px', '16px', '17px'].map(function (x) { return '<button type="button" data-v="' + x + '" class="' + (T.fs === x ? 'on' : '') + '">' + x + '</button>'; }).join('') + '</div></div>';
			h += '<h4>' + esc(TXT.t11_heading_weight) + '</h4><div class="t11row"><div class="seg" data-k="hw">' + ['500', '600', '700'].map(function (x) { return '<button type="button" data-v="' + x + '" class="' + (T.hw === x ? 'on' : '') + '">' + esc(TXT['t11_w_' + x]) + '</button>'; }).join('') + '</div></div>';
		} else {
			h += '<h4>' + esc(TXT.t11_radius) + '</h4><div class="t11row"><div class="seg" data-k="radius">' + Object.keys(RADIUS).map(function (x) { return '<button type="button" data-v="' + x + '" class="' + (T.radius === x ? 'on' : '') + '">' + esc(TXT['t11_radius_' + x]) + '</button>'; }).join('') + '</div></div>';
			h += '<h4>' + esc(TXT.t11_shadow) + '</h4><div class="t11row"><div class="seg" data-k="shadow">' + Object.keys(SHADOW).map(function (x) { return '<button type="button" data-v="' + x + '" class="' + (T.shadow === x ? 'on' : '') + '">' + esc(TXT['t11_shadow_' + x]) + '</button>'; }).join('') + '</div></div>';
			h += '<h4>' + esc(TXT.t11_border) + '</h4><div class="t11row"><div class="seg" data-k="border">' + ['0px', '1px', '2px'].map(function (x) { return '<button type="button" data-v="' + x + '" class="' + (T.border === x ? 'on' : '') + '">' + x + '</button>'; }).join('') + '</div></div>';
		}
		body.innerHTML = h;
		[].forEach.call(document.querySelectorAll('#t11apTabs button'), function (b) { b.className = b.getAttribute('data-t') === tab ? 'on' : ''; });
	}
	function say(t, ok) { msg.className = 'msg ' + (ok ? 'ok' : 'err'); msg.textContent = t; }
	body.addEventListener('click', function (e) {
		var p = e.target.closest('[data-pal]'), s = e.target.closest('.seg button');
		if (p) { T.palette = p.getAttribute('data-pal'); T.colors = JSON.parse(JSON.stringify(PALS[T.palette].colors)); apply(); render(); }
		else if (s) { T[s.parentNode.getAttribute('data-k')] = s.getAttribute('data-v'); apply(); render(); }
	});
	body.addEventListener('input', function (e) {
		var c = e.target.getAttribute && e.target.getAttribute('data-c');
		if (c) { T.colors[c] = e.target.value; T.palette = 'custom'; Object.keys(PALS).forEach(function (id) { if (sameColors(PALS[id].colors, T.colors)) { T.palette = id; } }); apply(); }
	});
	body.addEventListener('change', function (e) { if (e.target.id === 't11apFont') { T.font = e.target.value; apply(); } });
	document.getElementById('t11apTabs').addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) { tab = b.getAttribute('data-t'); render(); } });
	document.getElementById('t11apReset').addEventListener('click', function () { T = JSON.parse(JSON.stringify(DEF)); apply(); render(); });
	document.getElementById('t11apSave').addEventListener('click', function () {
		msg.textContent = '';
		jQuery.post('index.php?controller=pjAdminOptions&action=pjActionSaveTheme11', {design: JSON.stringify(T)}).done(function (d) {
			if (d && d.status === 'OK') { SAVED = JSON.parse(JSON.stringify(T)); say(d.text, true); } else { say(TXT.t11_error, false); }
		}).fail(function () { say(TXT.t11_error, false); });
	});
	function open(o) { panel.className = o ? 'open' : ''; panel.setAttribute('aria-hidden', o ? 'false' : 'true'); fab.style.display = o ? 'none' : (isT11() ? '' : 'none'); }
	function isT11() { var a = document.querySelector('.color-theme-group .thumbnail.active'); return !!a && a.getAttribute('data-index') === 'theme11'; }
	function sync() { fab.style.display = isT11() && panel.className.indexOf('open') < 0 ? '' : 'none'; if (!isT11()) { panel.className = ''; } }
	fab.addEventListener('click', function () { open(true); });
	document.getElementById('t11apClose').addEventListener('click', function () { open(false); });
	document.addEventListener('click', function (e) { if (e.target.closest && e.target.closest('[data-theme]')) { setTimeout(sync, 400); } });
	iframe.addEventListener('load', function () { if (isT11()) { apply(); } });
	render(); sync();
})();
</script>
