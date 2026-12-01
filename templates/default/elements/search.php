<?php
$action = $controller->_get->toString('action');
$vr_theme = $controller->getTheme();
if (!$vr_theme && isset($tpl['option_arr']['o_theme'])) { $vr_theme = $tpl['option_arr']['o_theme']; }
$t11_search = ($vr_theme === 'theme11');
$t11_more_open = false;
if ($t11_search)
{
	require_once PJ_CONFIG_PATH . 'theme11.inc.php';
	foreach (array('refid', 'bedrooms_from', 'bedrooms_to', 'bathrooms_from', 'bathrooms_to', 'adults_from', 'adults_to') as $t11_f)
	{
		if ($controller->_get->check($t11_f) && !$controller->_get->isEmpty($t11_f)) { $t11_more_open = true; }
	}
}
?>
<form action="<?php echo $listingPage; ?>" method="get" id="vrSearchForm">
	<input type="hidden" name="controller" value="pjListings" />
	<input type="hidden" name="action" value="<?php echo $action != 'pjActionFeatured' ? $action : 'pjActionListings';?>" />
	<input type="hidden" name="listing_search" value="1" />
	<input type="hidden" name="previous_action" value="<?php echo $action != 'pjActionFeatured' ? $action : 'pjActionListings';?>" />
	<div class="pjVrFormSearch">
	
		<?php
		if ($tpl['option_arr']['o_lang_store'] == 'url')
		{
			?><input type="hidden" name="language" value="<?php echo $controller->getLanguage(); ?>" /><?php
		}
		if (isset($_GET['iframe']))
		{
			?><input type="hidden" name="iframe" value="" /><?php
		}
		
		$today = date("Y-m-d");
		$fToday = pjDateTime::formatDate($today, "Y-m-d", $tpl['option_arr']['o_date_format']);
		
		$months = __('months', true);
		$short_months = __('short_months', true);
		ksort($months);
		ksort($short_months);
		$days = __('days', true);
		$short_days = __('short_days', true);
		
		$week_start = isset($tpl['option_arr']['o_week_start']) && in_array((int) $tpl['option_arr']['o_week_start'], range(0,6)) ? (int) $tpl['option_arr']['o_week_start'] : 0;
		$jqDateFormat = pjUtil::jqDateFormat($tpl['option_arr']['o_date_format']);
		?>
		<div class="row">
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="input-group pjVrCalendar pjVrGroupCalendar">
					<a href="#" class="input-group-addon pjVrCalendarTrigger pjVrCalendarTriggerFrom">
						<i class="fa fa-calendar"></i>
					</a>
					<input type="text" name="date_from" value="<?php echo $controller->_get->check('date_from') ? htmlspecialchars($controller->_get->toString('date_from')) : NULL; ?>" data-fday="<?php echo $week_start; ?>" data-dformat="<?php echo $jqDateFormat; ?>" class="form-control pjVrCalendarInput pjVrCalendarInputFrom" placeholder="<?php __('front_booking_from');?>" readonly data-months="<?php echo join(',', $months);?>" data-shortmonths="<?php echo join(',', $short_months);?>" data-day="<?php echo join(',', $days);?>" data-daymin="<?php echo join(',', $short_days);?>" />
	
					<a href="#" class="input-group-addon pjVrCalendarTrigger pjVrCalendarTriggerTo">
						<i class="fa fa-calendar"></i>
					</a>
					<input type="text" name="date_to" value="<?php echo $controller->_get->check('date_to') ? htmlspecialchars($controller->_get->toString('date_to')) : NULL; ?>" data-fday="<?php echo $week_start; ?>" data-dformat="<?php echo $jqDateFormat; ?>" class="form-control pjVrCalendarInput pjVrCalendarInputTo" placeholder="<?php __('front_booking_to');?>" readonly data-months="<?php echo join(',', $months);?>" data-shortmonths="<?php echo join(',', $short_months);?>" data-day="<?php echo join(',', $days);?>" data-daymin="<?php echo join(',', $short_days);?>" />
				</div><!-- /.input-group pjVrCalendar pjVrGroupCalendar -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="form-group">
					<label for=""><?php __('front_location');?>: </label>
									
					<input type="text" name="location" class="form-control" value="<?php echo $controller->_get->check('location') ? htmlspecialchars($controller->_get->toString('location')) : NULL; ?>"/>
				</div><!-- /.form-group -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="form-group">
					<label for=""><?php __('front_search_type'); ?>: </label>
					
					<select name="type_id" class="form-control">
						<option value="">-- <?php __('front_search_choose'); ?> --</option>
						<?php
						foreach ($tpl['type_arr'] as $v)
						{
						    if ($controller->_get->toInt('type_id') > 0 && $controller->_get->toInt('type_id') == $v['id'])
							{
								?><option value="<?php echo $v['id']; ?>" selected="selected"><?php echo stripslashes($v['type_title']); ?></option><?php
							} else {
								?><option value="<?php echo $v['id']; ?>"><?php echo stripslashes($v['type_title']); ?></option><?php
							}
						}
						?>
					</select>
				</div><!-- /.form-group -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			<?php if ($t11_search) { ?>
			<details class="t11s-more"<?php echo $t11_more_open ? ' open' : ''; ?>>
				<summary><?php echo t11_icon('filter'); ?><span><?php echo htmlspecialchars(t11_label('t11_more_filters')); ?></span></summary>
				<div class="row">
			<?php } ?>
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="form-group">
					<label for=""><?php __('front_search_refid');?>: </label>
									
					<input type="text" name="refid" value="<?php echo $controller->_get->check('refid') ? htmlspecialchars(stripslashes($controller->_get->toString('refid'))) : NULL; ?>" class="form-control" />
				</div><!-- /.form-group -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="form-group">
					<label for=""><?php __('front_search_bedrooms');?></label>
	
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
							<select name="bedrooms_from" class="form-control">
								<option value="">-- <?php __('front_booking_min');?> --</option>
								<?php
								foreach (range(0,10) as $v)
								{
								    if ($controller->_get->check('bedrooms_from') && !$controller->_get->isEmpty('bedrooms_from') && $controller->_get->toInt('bedrooms_from') == $v)
									{
										?><option value="<?php echo $v; ?>" selected="selected"><?php echo number_format($v); ?></option><?php
									} else {
										?><option value="<?php echo $v; ?>"><?php echo number_format($v); ?></option><?php
									}
								}
								?>
							</select>
						</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-6 -->
					
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
							<select name="bedrooms_to" class="form-control">
								<option value="">-- <?php __('front_booking_max');?> --</option>
								<?php
								foreach (range(0,10) as $v)
								{
								    if ($controller->_get->check('bedrooms_to') && !$controller->_get->isEmpty('bedrooms_to') && $controller->_get->toInt('bedrooms_to') == $v)
								    {
										?><option value="<?php echo $v; ?>" selected="selected"><?php echo number_format($v); ?></option><?php
									} else {
										?><option value="<?php echo $v; ?>"><?php echo number_format($v); ?></option><?php
									}
								}
								?>
								<option value="999999"<?php echo $controller->_get->check('bedrooms_to') && $controller->_get->toInt('bedrooms_to') == 999999 ? ' selected="selected"' : NULL; ?>><?php __('front_search_above'); ?> 10</option>
							</select>
						</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-6 -->
					</div><!-- /.row -->
				</div><!-- /.form-group -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="form-group">
					<label for=""><?php __('front_search_bathrooms');?></label>
	
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
							<select name="bathrooms_from" class="form-control">
								<option value="">-- <?php __('front_booking_min');?> --</option>
								<?php
								foreach (range(0,10) as $v)
								{
								    if ($controller->_get->check('bathrooms_from') && !$controller->_get->isEmpty('bathrooms_from') && $controller->_get->toInt('bathrooms_from') == $v)
								    {
										?><option value="<?php echo $v; ?>" selected="selected"><?php echo number_format($v); ?></option><?php
									} else {
										?><option value="<?php echo $v; ?>"><?php echo number_format($v); ?></option><?php
									}
								}
								?>
							</select>
						</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-6 -->
					
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
							<select name="bathrooms_to" class="form-control">
								<option value="">-- <?php __('front_booking_max');?> --</option>
								<?php
								foreach (range(0,10) as $v)
								{
								    if ($controller->_get->check('bathrooms_to') && !$controller->_get->isEmpty('bathrooms_to') && $controller->_get->toInt('bathrooms_to') == $v)
								    {
										?><option value="<?php echo $v; ?>" selected="selected"><?php echo number_format($v); ?></option><?php
									} else {
										?><option value="<?php echo $v; ?>"><?php echo number_format($v); ?></option><?php
									}
								}
								?>
								<option value="999999"<?php echo $controller->_get->check('bathrooms_to') && $controller->_get->toInt('bathrooms_to') == 999999 ? ' selected="selected"' : NULL; ?>><?php __('front_search_above'); ?> 10</option>
							</select>
						</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-6 -->
					</div><!-- /.row -->
				</div><!-- /.form-group -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="form-group">
					<label for=""><?php __('front_search_adults');?></label>
	
					<div class="row">
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
							<select name="adults_from" class="form-control">
								<option value="">-- <?php __('front_booking_min');?> --</option>
								<?php
								foreach (range(0,10) as $v)
								{
								    if ($controller->_get->check('adults_from') && !$controller->_get->isEmpty('adults_from') && $controller->_get->toInt('adults_from') == $v)
								    {
										?><option value="<?php echo $v; ?>" selected="selected"><?php echo number_format($v); ?></option><?php
									} else {
										?><option value="<?php echo $v; ?>"><?php echo number_format($v); ?></option><?php
									}
								}
								?>
							</select>
						</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-6 -->
					
						<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
							<select name="adults_to" class="form-control">
								<option value="">-- <?php __('front_booking_max');?> --</option>
								<?php
								foreach (range(0,10) as $v)
								{
								    if ($controller->_get->check('adults_to') && !$controller->_get->isEmpty('adults_to') && $controller->_get->toInt('adults_to') == $v)
								    {
										?><option value="<?php echo $v; ?>" selected="selected"><?php echo number_format($v); ?></option><?php
									} else {
										?><option value="<?php echo $v; ?>"><?php echo number_format($v); ?></option><?php
									}
								}
								?>
								<option value="999999"<?php echo $controller->_get->check('adults_to') && $controller->_get->toInt('adults_to') == 999999 ? ' selected="selected"' : NULL; ?>><?php __('front_search_above'); ?> 10</option>
							</select>
						</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-6 -->
					</div><!-- /.row -->
				</div><!-- /.form-group -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
			<?php if ($t11_search) { ?>
				</div>
			</details>
			<?php } ?>
			<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
				<div class="pjVrFormActions">
					<?php
					if($controller->_get->check('listing_search'))
					{ 
						?>
						<div class="row">
							<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
								<button type="button" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary pjVrBtnSearch"><?php __('front_search_submit'); ?></button>
							</div>
							<div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
								<a class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary" href="<?php echo $_SERVER['SCRIPT_NAME']; ?>?controller=pjListings&amp;action=<?php echo $action?><?php echo $QS_LANG; ?><?php echo $controller->_get->check('iframe') ? '&amp;iframe' : NULL; ?>"><?php __('front_search_reset'); ?></a>
							</div>
						</div>
						<?php
					}else{
						?><button type="button" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary pjVrBtnSearch"><?php __('front_search_submit'); ?></button><?php
					} 
					?>
				</div><!-- /.pjVrFormActions -->
			</div><!-- /.col-lg-3 col-md-3 col-sm-6 col-xs-12 -->
		</div><!-- /.row -->
	
	</div><!-- /.pjVrFormSearch -->
	<?php
	if($action == 'pjActionSearch' && !$controller->_get->check('hidemap'))
	{ 
		?>							
		<div id="pjVrSearchMap" class="pjVrCustomMap">
			<?php
			include dirname(__FILE__) . '/mapsearch.php';
			?>
		</div><!-- /.pjVrCustomMap -->
		<?php
	} 
	?>
	<div id="pjVrNoPropertiesModal" class="modal fade">
	  	<div class="modal-dialog">
	    	<div class="modal-content">
		      	<div class="modal-header">
		        	<button type="button" class="close" data-pj-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		        	<h4 class="modal-title"><?php __('front_search_results');?></h4>
		      	</div>
		      	<div class="modal-body">
		        	<p><?php __('front_index_empty');?></p>
		      	</div>
		      
	    		</div><!-- /.modal-content -->
	  	</div><!-- /.modal-dialog -->
	</div><!-- /.modal -->	
</form>							