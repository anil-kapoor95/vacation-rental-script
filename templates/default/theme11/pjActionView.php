<?php
/* Theme 11 - redesigned property details page. Included by templates/default/pjActionView.php (same scope: $tpl, $controller, $index, $QS_LANG, $floor). */
require_once PJ_CONFIG_PATH . 'theme11.inc.php';
$t = $tpl['arr'];
$gallery = array_values($tpl['gallery_arr']);
$g_cnt = count($gallery);
$noimg = PJ_INSTALL_URL . 'app/web/img/frontend/no-image.svg';
$onerr = "this.onerror=null;this.src='" . PJ_INSTALL_URL . "app/web/img/frontend/no-image.svg';";
$price_per = __('price_per', true);

$add_arr = array();
if (!empty($t['address_content'])) { $add_arr[] = pjSanitize::html($t['address_content']); }
if (!empty($t['address_city']))
{
	$add_arr[] = '<a href="' . $_SERVER['SCRIPT_NAME'] . '?controller=pjListings&amp;action=pjActionListings' . $QS_LANG . ($controller->_get->check('iframe') ? '&amp;iframe' : NULL) . '&amp;listing_search=1&amp;location=' . urlencode($t['address_city']) . '">' . pjSanitize::html($t['address_city']) . '</a>';
}
if (!empty($t['address_state'])) { $add_arr[] = pjSanitize::html($t['address_state']); }
if (!empty($t['address_postcode'])) { $add_arr[] = pjSanitize::html($t['address_postcode']); }
if (!empty($t['country_title'])) { $add_arr[] = pjSanitize::html($t['country_title']); }

$bath = '';
if (!empty($t['listing_bathrooms']))
{
	$bath = $t['listing_bathrooms'] - (int) $t['listing_bathrooms'] == 0 ? round($t['listing_bathrooms'], 0) : round($t['listing_bathrooms'], 1);
}
$facts = array();
if (!empty($t['listing_bedrooms'])) { $facts[] = array('bed', $t['listing_bedrooms'], __('front_view_bedrooms', true)); }
if ($bath !== '') { $facts[] = array('bath', $bath, __('front_view_bathrooms', true)); }
if (!empty($t['listing_adults'])) { $facts[] = array('users', $t['listing_adults'], __('front_view_adults', true)); }
if (!empty($t['listing_children'])) { $facts[] = array('child', $t['listing_children'], __('front_view_children', true)); }
if (!empty($t['listing_floor_area'])) { $facts[] = array('area', pjUtil::showFloor($floor, $t['listing_floor_area'], __('front_view_floor_measure', true)), __('front_view_floor_area', true)); }

$show_availability = isset($tpl['price_arr']) && count($tpl['price_arr']) > 0 && (int) $t['o_accept_bookings'] !== 0;
$has_map = $t['address_map'] == 1 && !empty($t['lat']) && !empty($t['lng']);
$desc = trim(stripslashes($t['listing_description']));
?>
<input type="hidden" id="pjListingId_<?php echo $index;?>" name="listing_id" value="<?php echo $t['id'];?>"/>
<div class="t11v">
	<!-- header -->
	<header class="t11v-head">
		<div class="t11v-head-main">
			<div class="t11v-badges">
				<?php if (!empty($t['type_title'])) { ?><span class="t11v-badge"><?php echo pjSanitize::html($t['type_title']); ?></span><?php } ?>
				<?php if (!empty($t['listing_refid'])) { ?><span class="t11v-badge t11v-badge-soft"><?php __('front_view_refid'); ?>: <?php echo pjSanitize::html($t['listing_refid']); ?></span><?php } ?>
			</div>
			<h1 class="t11v-title"><?php echo pjSanitize::html(stripslashes($t['listing_title'])); ?></h1>
			<?php if ($t['address_map'] == 1 && !empty($add_arr)) { ?>
				<p class="t11v-addr"><?php echo t11_icon('pin'); ?><span><?php echo join(", ", $add_arr); ?></span></p>
			<?php } ?>
		</div>
		<div class="t11v-head-side">
			<p class="t11v-price">
				<?php if ($t['price'] != $t['max_price']) { ?><small><?php __('front_price_from'); ?> </small><?php } ?>
				<strong><?php echo !empty($t['price']) ? pjCurrency::formatPrice($t['price']) : __('front_index_na', true); ?></strong>
				<?php if (!empty($t['price'])) { ?><small><?php echo $price_per[$t['o_price_based_on']]; ?></small><?php } ?>
			</p>
			<?php if ((int) $t['o_accept_bookings'] === 1) { ?>
				<a href="#pjVrBookingForm_<?php echo $index;?>" class="t11v-cta pjVrBtn pjVrBtnPrimary"><?php echo t11_icon('calendar'); ?><span><?php echo t11_label('front_view_check_availability'); ?></span></a>
			<?php } ?>
		</div>
	</header>

	<!-- gallery -->
	<?php
	$main_src = $g_cnt > 0 ? PJ_INSTALL_URL . $gallery[0]['large_path'] : $noimg;
	$side = array_slice($gallery, 1, 2);
	$rest = $g_cnt > 3 ? $g_cnt - 3 : 0;
	?>
	<section class="t11v-gallery t11v-g<?php echo min($g_cnt, 3); ?>">
		<div class="t11v-g-main">
			<?php if ($g_cnt > 0) { ?>
				<a rel="pjVrGallery" class="pjVrFancybox" href="<?php echo PJ_INSTALL_URL . $gallery[0]['large_path']; ?>"><img id="pjVrMainImage_<?php echo $index;?>" src="<?php echo $main_src; ?>" onerror="<?php echo $onerr; ?>" alt=""/></a>
			<?php } else { ?>
				<img id="pjVrMainImage_<?php echo $index;?>" src="<?php echo $noimg; ?>" alt=""/>
			<?php } ?>
			<?php if ($g_cnt > 1) { ?><span class="t11v-count"><?php echo t11_icon('photos'); ?><?php echo $g_cnt; ?> <?php echo t11_label('front_view_photos'); ?></span><?php } ?>
		</div>
		<?php foreach ($side as $k => $pic) { $last = ($k == count($side) - 1); ?>
			<div class="t11v-g-side">
				<a rel="pjVrGallery" class="pjVrFancybox" href="<?php echo PJ_INSTALL_URL . $pic['large_path']; ?>"><img src="<?php echo PJ_INSTALL_URL . $pic['medium_path']; ?>" onerror="<?php echo $onerr; ?>" alt=""/>
				<?php if ($last && $rest > 0) { ?><span class="t11v-more">+<?php echo $rest; ?></span><?php } ?></a>
			</div>
		<?php } ?>
		<?php foreach (array_slice($gallery, 3) as $pic) { ?>
			<a rel="pjVrGallery" class="pjVrFancybox t11v-hidden" href="<?php echo PJ_INSTALL_URL . $pic['large_path']; ?>"></a>
		<?php } ?>
	</section>

	<!-- key facts -->
	<?php if (!empty($facts)) { ?>
	<section class="t11v-facts">
		<?php foreach ($facts as $f) { ?>
			<div class="t11v-fact"><span class="t11v-fact-ic"><?php echo t11_icon($f[0]); ?></span><span class="t11v-fact-t"><strong><?php echo $f[1]; ?></strong><small><?php echo $f[2]; ?></small></span></div>
		<?php } ?>
	</section>
	<?php } ?>

	<div class="t11v-cols">
		<div class="t11v-main">
			<?php if ($desc !== '') { ?>
			<section class="t11v-card">
				<h2 class="t11v-h"><?php __('front_view_description'); ?></h2>
				<div class="t11v-text"><p><?php echo $desc; ?></p></div>
			</section>
			<?php } ?>

			<?php
			$extra_arr = array('property' => array(), 'community' => array());
			foreach ($tpl['extra_arr'] as $extra)
			{
				if (in_array($extra['id'], $t['extras']) && isset($extra_arr[$extra['type']]))
				{
					$extra_arr[$extra['type']][] = stripslashes($extra['extra_title']);
				}
			}
			$vet = __('extra_type_arr', true);
			foreach (array('property', 'community') as $et)
			{
				if (count($extra_arr[$et]) > 0)
				{
					?>
					<section class="t11v-card">
						<h2 class="t11v-h"><?php echo $vet[$et]; ?></h2>
						<ul class="t11v-feat">
							<?php foreach ($extra_arr[$et] as $title) { ?><li><span class="t11v-chk"><?php echo t11_icon('check'); ?></span><?php echo $title; ?></li><?php } ?>
						</ul>
					</section>
					<?php
				}
			}
			?>

			<?php if ($show_availability) { ?>
			<section class="t11v-card pjVrCalendarInlineWrapper">
				<div class="t11v-card-top">
					<h2 class="t11v-h"><?php __('front_view_calendar'); ?></h2>
					<div class="t11v-nav pjVrProductPanelActions">
						<button type="button" data-listing_id="<?php echo $t['id'];?>" data-get="prev" class="btn btn-default pjVrBtn pjVrBtnPrimary pjVrCalendarInlineAction pjVrCalendarInlineActionPrev"><i class="fa fa-chevron-left"></i></button>
						<button type="button" data-listing_id="<?php echo $t['id'];?>" data-get="next" class="btn btn-default pjVrBtn pjVrBtnPrimary pjVrCalendarInlineAction pjVrCalendarInlineActionNext"><i class="fa fa-chevron-right"></i></button>
					</div>
					<span id="pjVrViewDate_<?php echo $index;?>" style="display: none"><?php echo date("Y-n-j", mktime(0,0,0,date("n"),1,date("Y"))); ?></span>
				</div>
				<ul class="t11v-legend" aria-label="<?php echo htmlspecialchars(t11_label('front_calendar_legend')); ?>">
					<li><i class="t11v-lg t11v-lg-free"></i><?php echo htmlspecialchars(t11_label('front_calendar_available')); ?></li>
					<li><i class="t11v-lg t11v-lg-pending"></i><?php echo htmlspecialchars(t11_label('front_calendar_pending')); ?></li>
					<li><i class="t11v-lg t11v-lg-booked"></i><?php echo htmlspecialchars(t11_label('front_calendar_booked')); ?></li>
					<li><i class="t11v-lg t11v-lg-unavail"></i><?php echo htmlspecialchars(t11_label('front_calendar_unavailable')); ?></li>
					<?php if ((int) $t['o_price_based_on'] === 2) { ?><li><i class="t11v-lg t11v-lg-split"></i><?php echo htmlspecialchars(t11_label('front_calendar_changeover')); ?></li><?php } ?>
				</ul>
				<div id="pjVrCalendar_<?php echo $index;?>" class="pjVrCalendar pjVrCalendarInline"><?php include_once dirname(__FILE__) . '/../elements/calendar.php'; ?></div>
			</section>

			<section class="t11v-card">
				<h2 class="t11v-h"><?php __('front_view_price_quotes'); ?></h2>
				<div class="t11v-prices pjVrTablePrices">
					<?php foreach ($tpl['price_arr'] as $v) { ?>
						<div class="t11v-pq">
							<p class="t11v-pq-range"><?php __('front_view_price_from'); ?> <?php echo date($tpl['option_arr']['o_date_format'], strtotime($v['date_from'])); ?> <span>&rarr;</span> <?php __('front_view_price_to'); ?> <?php echo date($tpl['option_arr']['o_date_format'], strtotime($v['date_to'])); ?></p>
							<div class="t11v-pq-row"><span><?php $t['o_price_based_on'] == 1 ? __('front_price_per_day') : __('front_price_per_night'); ?></span><strong><?php echo pjCurrency::formatPrice($v['price']); ?></strong></div>
							<div class="t11v-pq-row"><span><?php $t['o_price_based_on'] == 1 ? __('front_weekend_day_price') : __('front_weekend_night_price'); ?></span><strong><?php echo pjCurrency::formatPrice($v['weekend_price']); ?></strong></div>
							<div class="t11v-pq-row"><span><?php __('front_weekly_price'); ?></span><strong><?php echo pjCurrency::formatPrice($v['weekly_price']); ?></strong></div>
						</div>
					<?php } ?>
				</div>
			</section>
			<?php } ?>

			<?php if ($has_map) { ?>
			<section class="t11v-card">
				<h2 class="t11v-h"><?php __('front_view_map'); ?></h2>
				<div class="t11v-map pjVrProductCustomMap"><?php include_once dirname(__FILE__) . '/../elements/map.php'; ?></div>
			</section>
			<?php } ?>

			<section class="t11v-card">
				<h2 class="t11v-h"><?php __('front_property_reviews'); ?></h2>
				<div id="pjWrapperPHPReview"></div>
			</section>
		</div>

		<aside class="t11v-aside">
			<div id="pjVrBookingForm_<?php echo $index;?>" class="t11v-book"><?php include_once dirname(__FILE__) . '/../elements/bookingform.php'; ?></div>

			<?php
			$addr_rows = array();
			if (!empty($t['country_title'])) { $addr_rows[] = array(__('front_view_country', true), pjSanitize::html($t['country_title'])); }
			if (!empty($t['address_state'])) { $addr_rows[] = array(__('front_view_state', true), pjSanitize::html($t['address_state'])); }
			if (!empty($t['address_city'])) { $addr_rows[] = array(__('front_view_city', true), pjSanitize::html($t['address_city'])); }
			if (!empty($t['address_content'])) { $addr_rows[] = array(__('front_view_address', true), pjSanitize::html($t['address_content'])); }
			if (!empty($t['address_postcode'])) { $addr_rows[] = array(__('front_view_postcode', true), pjSanitize::html($t['address_postcode'])); }
			if (!empty($addr_rows) && $t['address_map'] == 1)
			{
				?>
				<section class="t11v-card">
					<h2 class="t11v-h"><?php __('front_view_address'); ?></h2>
					<dl class="t11v-dl">
						<?php foreach ($addr_rows as $r) { ?><div><dt><?php echo $r[0]; ?></dt><dd><?php echo $r[1]; ?></dd></div><?php } ?>
					</dl>
				</section>
				<?php
			}

			if ($t['contact_show'] == 1)
			{
				$crow = array();
				$cname = array();
				if (!empty($t['personal_title']) || !empty($t['personal_fname']) || !empty($t['personal_lname']))
				{
					$pt = __('personal_titles', true);
					if (!empty($t['personal_title'])) { $cname[] = pjSanitize::html($pt[$t['personal_title']]); }
					if (!empty($t['personal_fname'])) { $cname[] = pjSanitize::html($t['personal_fname']); }
					if (!empty($t['personal_lname'])) { $cname[] = pjSanitize::html($t['personal_lname']); }
				}
				if (!empty($t['contact_phone'])) { $crow[] = array('phone', __('front_view_phone', true), pjSanitize::html($t['contact_phone'])); }
				if (!empty($t['contact_mobile'])) { $crow[] = array('phone', __('front_view_mobile', true), pjSanitize::html($t['contact_mobile'])); }
				if (!empty($t['contact_fax'])) { $crow[] = array('phone', __('front_view_fax', true), pjSanitize::html($t['contact_fax'])); }
				if (!empty($t['contact_email']))
				{
					$crow[] = array('mail', __('front_view_email', true), !preg_match('/^[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,6}$/i', $t['contact_email']) ? $t['contact_email'] : '<a href="mailto:' . pjUtil::encodeEmail($t['contact_email']) . '">' . pjUtil::encodeEmail($t['contact_email']) . '</a>');
				}
				if (!empty($t['contact_url']))
				{
					$reg_exUrl = "/(http|https|ftp|ftps)\:\/\/[a-zA-Z0-9\-\.]+\.[a-zA-Z]{2,3}(\/\S*)?/";
					$hyper_link = $t['contact_url'];
					if (preg_match($reg_exUrl, $t['contact_url'], $url)) { $hyper_link = preg_replace($reg_exUrl, '<a href="' . $url[0] . '" rel="nofollow">' . $url[0] . '</a>', $t['contact_url']); }
					$crow[] = array('globe', __('front_view_url', true), $hyper_link);
				}
				if (!empty($cname) || !empty($crow))
				{
					?>
					<section class="t11v-card t11v-contact">
						<h2 class="t11v-h"><?php __('front_view_contact'); ?></h2>
						<?php if (!empty($cname)) { ?><div class="t11v-who"><span class="t11v-avatar"><?php echo t11_icon('user'); ?></span><strong><?php echo join(" ", $cname); ?></strong></div><?php } ?>
						<ul class="t11v-clist">
							<?php foreach ($crow as $r) { ?><li><?php echo t11_icon($r[0]); ?><span><small><?php echo $r[1]; ?></small><?php echo $r[2]; ?></span></li><?php } ?>
						</ul>
					</section>
					<?php
				}
			}
			?>
		</aside>
	</div>
</div>
