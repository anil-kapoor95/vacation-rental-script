<?php
/**
 * Theme 11 - design settings (palette, fonts, shape) shared by the front end and the admin panel.
 * Settings are stored as one JSON string in the option "o_theme11_design". Everything is validated
 * against the whitelists below before it is stored or printed into CSS.
 */
if (!function_exists('t11_palettes'))
{
	function t11_palettes()
	{
		$keys = array('page','card','soft','line','accent','heading','body','muted','link','price','btn','btn_text','btn_hover','btn2','btn2_text');
		$raw = array(
			'ocean'    => array('Ocean', '#edf4fa #ffffff #d3e5f4 #e2eef8 #4f93c9 #1b3550 #3f556c #5b6e81 #245f93 #2a6fa8 #2a6fa8 #ffffff #1f5a8c #ffffff #245f93'),
			'coral'    => array('Sunset Coral', '#fbf0ea #ffffff #f4dccf #f8e8e0 #e8836b #4a2a22 #674c45 #7d6660 #ae3c22 #c94e33 #c94e33 #ffffff #b73f24 #ffffff #ae3c22'),
			'sage'     => array('Sage', '#f1f4ec #ffffff #dde6d0 #e9efe0 #8fa876 #2f3a26 #505a49 #697163 #4d6837 #5f7d45 #5f7d45 #ffffff #4d6837 #ffffff #4d6837'),
			'lavender' => array('Lavender', '#f4f0fa #ffffff #e3d9f2 #ede6f7 #9a7fd0 #33284f #544a6b #6c6480 #5b4396 #6b4fb0 #6b4fb0 #ffffff #59409a #ffffff #5b4396'),
			'forest'   => array('Forest', '#eef3ef #ffffff #d2e2d7 #e2ece5 #3f8a5f #16301f #3b5143 #576a5e #1a5c3b #1f6b44 #1f6b44 #ffffff #17573a #ffffff #1a5c3b'),
			'gold'     => array('Gold', '#fbf6e9 #ffffff #f2e6bf #f7efd5 #d6a52a #3d3112 #5c5238 #736b54 #855f05 #946a08 #946a08 #ffffff #7d5805 #ffffff #855f05'),
			'rose'     => array('Rose', '#fbeff3 #ffffff #f6d6e0 #f9e4eb #e0708f #4a2130 #674551 #7d5f6a #a52e56 #c23b66 #c23b66 #ffffff #a82f56 #ffffff #a52e56'),
			'mint'     => array('Mint', '#ebf7f4 #ffffff #cdeee6 #def4ef #3fb8a0 #103a33 #365a54 #53716c #0f6a5a #13806d #13806d #ffffff #0e6a5a #ffffff #0f6a5a')
		);
		$out = array();
		foreach ($raw as $id => $p)
		{
			$out[$id] = array('name' => $p[0], 'colors' => array_combine($keys, explode(' ', $p[1])));
		}
		return $out;
	}
	function t11_fonts()
	{
		return array(
			'poppins'   => array('Poppins', "'Poppins',system-ui,sans-serif", 'Poppins:wght@400;500;600;700'),
			'inter'     => array('Inter', "'Inter',system-ui,sans-serif", 'Inter:wght@400;500;600;700'),
			'dm_sans'   => array('DM Sans', "'DM Sans',system-ui,sans-serif", 'DM+Sans:wght@400;500;700'),
			'open_sans' => array('Open Sans', "'Open Sans',system-ui,sans-serif", 'Open+Sans:wght@400;600;700'),
			'playfair'  => array('Playfair Display', "'Playfair Display',Georgia,serif", 'Playfair+Display:wght@600;700'),
			'georgia'   => array('Georgia', "Georgia,'Times New Roman',serif", ''),
			'system'    => array('System UI', "system-ui,-apple-system,'Segoe UI',Roboto,Arial,sans-serif", '')
		);
	}
	function t11_shapes()
	{
		return array(
			'radius' => array('sharp' => array(6, 4, 4, 3), 'soft' => array(18, 12, 10, 10), 'round' => array(26, 18, 16, 16)),
			'shadow' => array('none' => 'none', 'soft' => '0 10px 30px rgba(27,53,80,.09)', 'strong' => '0 16px 44px rgba(27,53,80,.22)')
		);
	}
	function t11_defaults()
	{
		$p = t11_palettes();
		return array('palette' => 'coral', 'font' => 'poppins', 'fs' => '15px', 'radius' => 'soft', 'shadow' => 'soft', 'border' => '1px', 'hw' => '600', 'colors' => $p['coral']['colors']);
	}
	/** Returns a fully valid settings array from a JSON string / array (unknown or invalid values fall back to defaults). */
	function t11_sanitize($in)
	{
		$def = t11_defaults();
		if (is_string($in)) { $in = json_decode($in, true); }
		if (!is_array($in)) { return $def; }
		$pal = t11_palettes();
		$out = $def;
		if (isset($in['palette']) && is_string($in['palette']) && isset($pal[$in['palette']])) { $out['palette'] = $in['palette']; }
		elseif (isset($in['palette']) && $in['palette'] === 'custom') { $out['palette'] = 'custom'; }
		$out['colors'] = $pal[$out['palette'] === 'custom' ? 'ocean' : $out['palette']]['colors'];
		if (isset($in['colors']) && is_array($in['colors']))
		{
			foreach ($out['colors'] as $k => $v)
			{
				if (isset($in['colors'][$k]) && is_string($in['colors'][$k]) && preg_match('/^#[0-9a-fA-F]{6}$/', $in['colors'][$k])) { $out['colors'][$k] = strtolower($in['colors'][$k]); }
			}
		}
		$f = t11_fonts(); $s = t11_shapes();
		if (isset($in['font']) && is_string($in['font']) && isset($f[$in['font']])) { $out['font'] = $in['font']; }
		if (isset($in['fs']) && in_array($in['fs'], array('14px', '15px', '16px', '17px'), true)) { $out['fs'] = $in['fs']; }
		if (isset($in['radius']) && is_string($in['radius']) && isset($s['radius'][$in['radius']])) { $out['radius'] = $in['radius']; }
		if (isset($in['shadow']) && is_string($in['shadow']) && isset($s['shadow'][$in['shadow']])) { $out['shadow'] = $in['shadow']; }
		if (isset($in['border']) && in_array($in['border'], array('0px', '1px', '2px'), true)) { $out['border'] = $in['border']; }
		if (isset($in['hw']) && in_array((string) $in['hw'], array('500', '600', '700'), true)) { $out['hw'] = (string) $in['hw']; }
		return $out;
	}
	/** CSS declarations (without braces) for a validated settings array. */
	function t11_vars($d)
	{
		$f = t11_fonts(); $s = t11_shapes();
		$c = $d['colors'];
		$map = array('page' => 'page', 'card' => 'card', 'soft' => 'soft', 'line' => 'line', 'accent' => 'accent', 'heading' => 'heading', 'body' => 'body', 'muted' => 'muted', 'link' => 'link', 'price' => 'price', 'btn' => 'btn', 'btn_text' => 'btn-text', 'btn_hover' => 'btn-hover', 'btn2' => 'btn2', 'btn2_text' => 'btn2-text');
		$css = array();
		foreach ($map as $k => $v) { $css[] = '--t11-' . $v . ':' . $c[$k]; }
		$css[] = '--t11-font-head:' . $f[$d['font']][1];
		$css[] = '--t11-font-body:' . $f[$d['font']][1];
		$css[] = '--t11-fs:' . $d['fs'];
		$css[] = '--t11-hw:' . $d['hw'];
		$r = $s['radius'][$d['radius']];
		$css[] = '--t11-r:' . $r[0] . 'px'; $css[] = '--t11-rb:' . $r[1] . 'px'; $css[] = '--t11-ri:' . $r[2] . 'px'; $css[] = '--t11-cell:' . $r[3] . 'px';
		$css[] = '--t11-bw:' . $d['border'];
		$css[] = '--t11-shadow:' . $s['shadow'][$d['shadow']];
		return implode(';', $css);
	}
	/** Complete <style> block printed in front-end pages: font import + variables. */
	function t11_style_block($option_arr)
	{
		$d = t11_sanitize(isset($option_arr['o_theme11_design']) ? $option_arr['o_theme11_design'] : '');
		$f = t11_fonts();
		$import = '';
		if ($f[$d['font']][2] !== '')
		{
			$import = '@import url("https://fonts.googleapis.com/css2?family=' . $f[$d['font']][2] . '&display=swap");';
		}
		return '<style type="text/css" id="pjT11Vars">' . $import . 'body [id^=pjWrapperVacationRental],body .ui-datepicker{' . t11_vars($d) . '}</style>';
	}
}

if (!function_exists('t11_labels'))
{
	/** English defaults of every admin-panel text (also inserted as editable labels by the update SQL). */
	function t11_labels()
	{
		$l = array(
			'front_calendar_legend' => 'Calendar key',
			'front_calendar_available' => 'Available',
			'front_calendar_pending' => 'Pending',
			'front_calendar_booked' => 'Booked',
			'front_calendar_unavailable' => 'Unavailable',
			'front_calendar_changeover' => 'Check-in / check-out day',
			't11_more_filters' => 'More filters',
			't11_no_account' => 'No account yet?',
			't11_have_account' => 'Already have an account?',
			't11_show_password' => 'Show password',
			'front_view_check_availability' => 'Check availability',
			'front_view_photos' => 'photos',
			't11_customize' => 'Customize design',
			't11_hint' => 'Changes appear in the preview straight away. Press Save to publish them to your website.',
			't11_palettes' => 'Colour palettes',
			't11_tab_colors' => 'Colours',
			't11_tab_fonts' => 'Fonts',
			't11_tab_shape' => 'Shape',
			't11_font' => 'Font family',
			't11_font_size' => 'Base font size',
			't11_heading_weight' => 'Heading weight',
			't11_radius' => 'Corner radius',
			't11_radius_sharp' => 'Sharp',
			't11_radius_soft' => 'Soft',
			't11_radius_round' => 'Round',
			't11_shadow' => 'Shadow',
			't11_shadow_none' => 'None',
			't11_shadow_soft' => 'Soft',
			't11_shadow_strong' => 'Strong',
			't11_border' => 'Border width',
			't11_w_500' => 'Medium',
			't11_w_600' => 'Semibold',
			't11_w_700' => 'Bold',
			't11_save' => 'Save',
			't11_reset' => 'Reset to default',
			't11_close' => 'Close',
			't11_saved' => 'Design saved.',
			't11_error' => 'The design could not be saved.',
			't11_only_theme11' => 'Select Theme 11 to customize its design.',
			't11_c_page' => 'Page background', 't11_c_card' => 'Card background', 't11_c_soft' => 'Soft tint', 't11_c_line' => 'Borders',
			't11_c_accent' => 'Accent', 't11_c_heading' => 'Heading text', 't11_c_body' => 'Body text', 't11_c_muted' => 'Muted text',
			't11_c_link' => 'Links', 't11_c_price' => 'Price', 't11_c_btn' => 'Button', 't11_c_btn_text' => 'Button text',
			't11_c_btn_hover' => 'Button hover', 't11_c_btn2' => 'Secondary button', 't11_c_btn2_text' => 'Secondary button text'
		);
		foreach (t11_palettes() as $id => $p) { $l['t11_pal_' . $id] = $p['name']; }
		return $l;
	}
	/** Text of a panel label: the admin-editable label, or the English default if the label is missing. */
	function t11_label($key)
	{
		$d = t11_labels();
		$v = function_exists('__') ? __($key, true) : null;
		if (is_string($v) && $v !== '' && $v !== $key) { return $v; }
		return isset($d[$key]) ? $d[$key] : $key;
	}
}

if (!function_exists('t11_icon'))
{
	/** Inline SVG icon (stroke = currentColor) used by the Theme 11 property details page. */
	function t11_icon($name)
	{
		$i = array(
			'pin' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.6"/>',
			'bed' => '<path d="M3 18V6M3 14h18v4M21 14v-2a3 3 0 0 0-3-3h-7v5"/><circle cx="7" cy="11" r="1.6"/>',
			'bath' => '<path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3zM6 12V6a2 2 0 0 1 3.5-1.3M7 19l-1 2M17 19l1 2"/>',
			'users' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6M16 5.2a3.2 3.2 0 0 1 0 5.6M18 14.3c1.8.8 3 2.5 3 4.7"/>',
			'child' => '<circle cx="12" cy="7" r="3"/><path d="M6 21v-3a6 6 0 0 1 12 0v3"/>',
			'area' => '<path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5"/>',
			'check' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
			'photos' => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><circle cx="8.5" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/>',
			'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
			'mail' => '<rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="M3.5 7l8.5 6 8.5-6"/>',
			'user' => '<circle cx="12" cy="8" r="3.6"/><path d="M5 20c0-3.9 3.1-7 7-7s7 3.1 7 7"/>',
			'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c3 3.3 3 14.7 0 18M12 3c-3 3.3-3 14.7 0 18"/>',
			'calendar' => '<rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/>',
			'login' => '<path d="M10 4H6a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h4M13.5 8l4 4-4 4M17.5 12H9"/>',
			'userplus' => '<circle cx="10" cy="8" r="3.4"/><path d="M3.5 20c0-3.6 2.9-6.5 6.5-6.5s6.5 2.9 6.5 6.5M19 8v6M16 11h6"/>',
			'lock' => '<rect x="5" y="11" width="14" height="9" rx="2.5"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
 'filter' => '<path d="M4 7h16M7 12h10M10 17h4"/>',
			'eye' => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/><circle cx="12" cy="12" r="2.8"/>'
		);
		$d = isset($i[$name]) ? $i[$name] : '';
		return '<svg class="t11v-i" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $d . '</svg>';
	}
}
