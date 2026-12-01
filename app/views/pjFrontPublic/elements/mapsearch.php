<?php
$markers = array();
if (isset($tpl['arr']) && !empty($tpl['arr']))
{
	$floor = __('front_view_floor_measure', true);
	foreach ($tpl['arr'] as $item)
	{
	    $slug = NULL;
	    $referer = $controller->_get->toInt('search_form') > 0 ? (!empty($tpl['js_install_page']) ? $tpl['js_install_page'] : pjUtil::getReferer()) : pjUtil::getReferer();
	    if ($tpl['option_arr']['o_seo_url'] == 'Yes')
	    {
	        $slug = sprintf("%s-%u.html", pjFrontJs::pjActionFriendlyURL($item['listing_title']), $item['id']);
	        $url = $referer . '#!/Property/' . $slug;
	        $hash = '#!/Property/' . $slug;
	    }else{
	        $url = $referer . '#!/Property/id:' . $item['id'];
	        $hash = '#!/Property/id:' . $item['id'];
	    }
		$floor = $tpl['option_arr']['o_floor'];
		$markers[] = array(
			'lat' => $item['lat'],
			'lng' => $item['lng'],
			'title' => $item['listing_title'],
			'content' => sprintf(
			    '<div class="property-gm-img"><a href="#" class="pjVrMapProduct" data-listing_page="%14$s" data-hash="%12$s" data-id="%13$s"><img src="%1$s" alt="" class="" /></a></div>'.
				'<div class="property-gm-content">'.
					'<div class="property-gm-title">%2$s</div>'.
		 			'<div class="property-gm-feature">%8$s: <span class="property-gm-value">%3$s %7$s</span></div>'.
					'<div class="property-gm-feature">%9$s: <span class="property-gm-value">%4$u</span></div>'.
					'<div class="property-gm-feature">%10$s: <span class="property-gm-value">%5$u</span></div>'.
				'</div>'.
			    '<div class="property-gm-details"><a href="#" class="pjVrMapProduct" data-listing_page="%14$s" data-hash="%12$s" data-id="%13$s">%11$s</a></div>',
				PJ_INSTALL_URL . $item['pic'], $item['listing_title'], $item['listing_floor_area'],
				$item['listing_bedrooms'], $item['listing_bathrooms'], $url, pjUtil::showFloor($floor, $v['listing_floor_area'], __('front_view_floor_measure', true)),
				__('front_index_floor', true), __('front_index_bedrooms', true), __('front_index_bathrooms', true),
			    __('front_view_details', true), $hash, $item['id'], @$tpl['js_install_page']
			),
		);
	}
}else{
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
    'controller' => 'pjFrontPublic',
    'action' => 'pjActionSearchMap',
    'params' => array(
        'form_id' => 'pjVrSearchForm_' . $controller->_get->toString('index'),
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