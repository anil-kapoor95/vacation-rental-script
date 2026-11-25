<?php
if ($tpl['arr']['address_map'] == 1)
{
	if (!empty($tpl['arr']['lat']) && !empty($tpl['arr']['lng']))
	{
		$points = array($tpl['arr']['country_title'], $tpl['arr']['address_city'], $tpl['arr']['address_state'], $tpl['arr']['address_content'], $tpl['arr']['address_postcode']);
		$points = pjSanitize::clean($points);
		foreach ($points as $k => $v)
		{
			if (empty($v))
			{
				unset($points[$k]);
			} else {
				$points[$k] = preg_replace('/\r\n|\n/', ' ', $v);
			}
		}
		
		?>
		<div id="property-view-map-canvas" class="pjVrViewMap" style="display: none" data-lat="<?php echo $tpl['arr']['lat']; ?>" data-lng="<?php echo $tpl['arr']['lng']; ?>" data-content="<?php echo join(", ", array_map('addslashes', $points)); ?>" data-title="<?php echo pjSanitize::html(addslashes($tpl['arr']['listing_title'])); ?>"></div>
		<?php
	}
}
?>