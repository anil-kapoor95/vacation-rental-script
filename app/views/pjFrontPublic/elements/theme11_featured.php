<?php
/* Theme 11 - redesigned featured properties grid. Included by pjActionFeatured.php (same scope: $tpl, $controller). */
require_once PJ_CONFIG_PATH . 'theme11.inc.php';
echo t11_style_block($tpl['option_arr']); // the colours, font, size and shape chosen in "Customize design"
$price_per = __('price_per', true);
$o_price_based_on = isset($tpl['option_arr']['o_price_based_on']) ? $tpl['option_arr']['o_price_based_on'] : 0;
$t11f_per = (is_array($price_per) && isset($price_per[$o_price_based_on])) ? $price_per[$o_price_based_on] : __($o_price_based_on == 1 ? 'front_price_per_day' : 'front_price_per_night', true);
$t11f_lbl = function ($key) { return trim(rtrim(trim(__($key, true)), ':')); };
$t11f_icons = array(
	'bed'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18v-7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v7M3 18h18M3 14h18M7 9V6h10v3"/></svg>',
	'bath'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16v3a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4v-3ZM6 12V6a2 2 0 0 1 4 0"/></svg>',
	'floor' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"/><path d="M4 10h6M10 4v6"/></svg>'
);
// Cards open the redesigned (theme 11) property page, which is served by the listing page ("preview.php" by default).
$t11f_listing_page = !empty($tpl['js_install_page']) ? trim($tpl['js_install_page']) : PJ_INSTALL_URL . 'preview.php';
$t11f_sep = strpos($t11f_listing_page, '?') === false ? '?' : '&';
$t11f_noimg = PJ_INSTALL_URL . 'app/web/img/frontend/no-image.svg';
?>
<div class="t11f">
	<div class="t11f-head">
		<h2 class="t11f-title"><?php __('front_featured_heading'); ?></h2>
		<p class="t11f-sub"><?php __('front_featured_subheading'); ?></p>
	</div>
	<?php
	if (isset($tpl['arr']) && count($tpl['arr']) > 0)
	{
		?>
		<div class="t11f-grid">
			<?php
			foreach ($tpl['arr'] as $v)
			{
				$property_title = pjSanitize::html(stripslashes($v['listing_title']));
				$url = htmlspecialchars($t11f_listing_page . $t11f_sep . 'controller=pjListings&action=pjActionView&id=' . (int) $v['id'], ENT_QUOTES, 'UTF-8');
				$pic = !empty($v['pic']) ? PJ_INSTALL_URL . $v['pic'] : $t11f_noimg;
				$desc = pjMultibyte::substr(stripslashes(strip_tags($v['listing_description'])), 0, 350);
				?>
				<a href="<?php echo $url; ?>" class="t11f-card" target="_top">
					<span class="t11f-media">
						<img src="<?php echo $pic; ?>" alt="<?php echo $property_title; ?>" onerror="this.onerror=null;this.src='<?php echo $t11f_noimg; ?>';">
						<span class="t11f-badge"><?php __('front_featured_badge'); ?></span>
						<?php if (!empty($v['price']) && (float) $v['price'] > 0) { ?>
							<span class="t11f-price"><b><?php echo pjCurrency::formatPrice($v['price']); ?></b><?php echo ' ' . pjSanitize::html($t11f_per); ?></span>
						<?php } ?>
					</span>
					<span class="t11f-body">
						<?php if (!empty($v['type_title'])) { ?><span class="t11f-type"><?php echo pjSanitize::html(stripslashes($v['type_title'])); ?></span><?php } ?>
						<h3 class="t11f-name"><?php echo $property_title; ?></h3>
						<?php if ($desc !== '') { ?><span class="t11f-desc"><?php echo pjSanitize::html($desc); ?>...</span><?php } ?>
						<span class="t11f-meta">
							<?php
							if (!empty($v['listing_bedrooms']))
							{
								?><span title="<?php echo pjSanitize::html($t11f_lbl('front_index_bedrooms')); ?>"><?php echo $t11f_icons['bed'] . (int) $v['listing_bedrooms'] . ' ' . pjSanitize::html($t11f_lbl('front_index_bedrooms')); ?></span><?php
							}
							if (!empty($v['listing_bathrooms']))
							{
								$bath = $v['listing_bathrooms'] - (int) $v['listing_bathrooms'] == 0 ? round($v['listing_bathrooms'], 0) : round($v['listing_bathrooms'], 1);
								?><span title="<?php echo pjSanitize::html($t11f_lbl('front_index_bathrooms')); ?>"><?php echo $t11f_icons['bath'] . $bath . ' ' . pjSanitize::html($t11f_lbl('front_index_bathrooms')); ?></span><?php
							}
							if (!empty($v['listing_floor_area']))
							{
								?><span title="<?php echo pjSanitize::html($t11f_lbl('front_index_floor')); ?>"><?php echo $t11f_icons['floor'] . pjUtil::showFloor($tpl['option_arr']['o_floor'], $v['listing_floor_area'], __('front_view_floor_measure', true)); ?></span><?php
							}
							?>
						</span>
						<span class="t11f-btn"><?php __('front_button_full_details'); ?></span>
					</span>
				</a>
				<?php
			}
			?>
		</div>
		<?php
	} else {
		?><p class="t11f-empty"><?php __('front_index_empty'); ?></p><?php
	}
	?>
</div>
