<?php
$markers = array();
if (isset($tpl['arr']) && !empty($tpl['arr']))
{
    if (!empty($tpl['install_page']))
    {
        $listingPage = $tpl['install_page'];
    } else {
        $listingPage = $_SERVER['SCRIPT_NAME'];
    }
	$floor = __('front_view_floor_measure', true);
	foreach ($tpl['arr'] as $item)
	{
		# a property without valid coordinates cannot be placed on the map (it would land at 0,0 in the ocean)
		if (!is_numeric($item['lat']) || !is_numeric($item['lng'])
			|| abs((float) $item['lat']) > 90 || abs((float) $item['lng']) > 180
			|| ((float) $item['lat'] == 0 && (float) $item['lng'] == 0))
		{
			continue;
		}
		if ($tpl['option_arr']['o_seo_url'] == 'No')
		{
		    $url = $listingPage . '?controller=pjListings&amp;action=pjActionView&amp;id=' . $item['id'] .($controller->_get->check('iframe') ? '&amp;iframe' : NULL);
		} else {
			$path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
			$path = $path == '/' ? '' : $path;
			$url = $path .'/'. $controller->friendlyURL($item['listing_title']) . "-". $item['id'] . "-" . $tpl['language_iso'] . ".html";
		}
		$_SESSION[$controller->defaultBackUrl] = pjUtil::getPageURL();
		$floor = $tpl['option_arr']['o_floor'];
		$markers[] = array(
			'lat' => (float) $item['lat'],
			'lng' => (float) $item['lng'],
			'title' => $item['listing_title'],
			'content' => sprintf(
				'<div class="property-gm-img"><a href="%6$s"><img src="%1$s" alt="" class="" /></a></div>'.
				'<div class="property-gm-content">'.
					'<div class="property-gm-title">%2$s</div>'.
		 			'<div class="property-gm-feature">%8$s: <span class="property-gm-value">%7$s</span></div>'.
					'<div class="property-gm-feature">%9$s: <span class="property-gm-value">%4$u</span></div>'.
					'<div class="property-gm-feature">%10$s: <span class="property-gm-value">%5$u</span></div>'.
				'</div>'.
				'<div class="property-gm-details"><a href="%6$s">%11$s</a></div>',
				PJ_INSTALL_URL . $item['pic'], $item['listing_title'], $item['listing_floor_area'],
				$item['listing_bedrooms'], $item['listing_bathrooms'], $url, pjUtil::showFloor($floor, $item['listing_floor_area'], __('front_view_floor_measure', true)),
				__('front_index_floor', true), __('front_index_bedrooms', true), __('front_index_bathrooms', true),
				__('front_view_details', true)
			),
		);
	}
}
if (empty($markers))
{
	$markers[] = array(
	    'lat' => (float) $tpl['option_arr']['o_default_map_lat'],
	    'lng' => (float) $tpl['option_arr']['o_default_map_lng'],
		'title' => '',
		'content' => '',
	    'zoom' => (int) $tpl['option_arr']['o_default_map_zoom'],
		'icon' => PJ_INSTALL_URL . PJ_IMG_PATH  . 'icons/transparent.png'
	);
}
# Store locale in temp variable
$registry = pjRegistry::getInstance();
if ($registry->is('fields'))
{
	$fields = $registry->get('fields');
}
$drawing_mode = true;
if($controller->_get->toInt('listing_search') > 0)
{
    if(count($tpl['arr']) > 0)
    {
        $drawing_mode = false;
    }
}
$controller->requestAction(array(
    'controller' => 'pjListings',
    'action' => 'pjActionSearchMap',
    'params' => array(
        'form_id' => 'vrSearchForm',
        'show_clear' => (isset($tpl['arr']) && !empty($tpl['arr'])) ? true : false,
        'clear_tag' => 'button',
        'clear_text' => __('front_clear_map', true),
        'clear_class' => 'btn btn-default btn-block pjVrBtn pjVrBtnPrimary pjVrBtnClearMap',
        'lat' => (float) $tpl['option_arr']['o_default_map_lat'],
        'lng' => (float) $tpl['option_arr']['o_default_map_lng'],
        'zoom' => (int) $tpl['option_arr']['o_default_map_zoom'],
        'drawing_mode' => $drawing_mode,
        'markers' => $markers
    )
));
# Restore locale
if (isset($fields))
{
	$registry->set('fields', $fields);
	unset($fields);
	unset($registry);
}
?>
<button type="submit" style="float: left; margin-right: 5px;display:none;" class="property-button"><?php __('front_search_submit'); ?><abbr></abbr></button>
<?php
if ($controller->_get->check('data') && !$controller->_get->isEmpty('data'))
{
    ?><input type="hidden" name="data" value="<?php echo htmlspecialchars($controller->_get->toString('data')); ?>" /><?php
}
?>