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
		
		$api_key_str = isset($tpl['option_arr']['o_google_maps_api_key']) && !empty($tpl['option_arr']['o_google_maps_api_key']) ? '?key=' . $tpl['option_arr']['o_google_maps_api_key']: '';
		?>
		<div id="property-view-map-canvas" class="pjVrViewMap" style="display: none"></div>
		<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js<?php echo $api_key_str;?>"></script>
		<script type="text/javascript">
		if (document.getElementById("property-view-map-canvas")) {
			document.getElementById("property-view-map-canvas").style.display = '';
		}
		if (document.getElementById("property-view-map-header")) {
			document.getElementById("property-view-map-header").style.display = '';
		}
		
		var map;
		(function initialize() {
			var myLatlng = new google.maps.LatLng(<?php echo $tpl['arr']['lat']; ?>, <?php echo $tpl['arr']['lng']; ?>);
			map = new google.maps.Map(document.getElementById('property-view-map-canvas'), {
				zoom: <?php echo isset($tpl['draw_arr']['zoom']) && (int) $tpl['draw_arr']['zoom'] > 0 ? $tpl['draw_arr']['zoom'] : 13; ?>,
				center: myLatlng,
				mapTypeId: google.maps.MapTypeId.ROADMAP
			});
			var infowindow = new google.maps.InfoWindow({
				content: '<?php echo join(", ", array_map('addslashes', $points)); ?>'
			});
			var marker = new google.maps.Marker({
				position: myLatlng,
				map: map,
				title: '<?php echo pjSanitize::html(addslashes($tpl['arr']['listing_title'])); ?>'
			});
			google.maps.event.addListener(marker, 'click', function() {
				infowindow.open(map, marker);
			});
		})();
		</script>
		<?php
	}
}
?>