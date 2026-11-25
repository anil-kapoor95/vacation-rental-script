<?php
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);

$rs = __('reservation_statuses', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoReservationsTitle')?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoReservationsDesc')?></p>
    </div><!-- /.col-md-12 -->
</div>
<?php
$months = __('months', true);
ksort($months);
$short_days = __('short_days', true);
?>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="tabs-container tabs-reservations m-b-lg">
    	<?php
    	$error_code = $controller->_get->toString('err');
    	if (!empty($error_code))
    	{
    		switch (true)
    		{
    			case in_array($error_code, array('AR01', 'AR03')):
    				?>
    				<div class="alert alert-success">
    					<i class="fa fa-check m-r-xs"></i>
    					<strong><?php echo @$titles[$error_code]; ?></strong>
    					<?php echo @$bodies[$error_code];?>
    				</div>
    				<?php 
    				break;
    			case in_array($error_code, array('AR04', 'AR08')):	
    				?>
    				<div class="alert alert-danger">
    					<i class="fa fa-exclamation-triangle m-r-xs"></i>
    					<strong><?php echo @$titles[$error_code]; ?></strong>
    					<?php echo @$bodies[$error_code];?>
    				</div>
    				<?php
    				break;
    		}
    	} 
    	?>
        <ul class="nav nav-tabs" role="tablist">
            <li role="presentation" class="active"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionIndex"><?php __('tabReservations'); ?></a></li>
            <li role="presentation"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionScheduler"><?php __('tabAvailability'); ?></a></li>
            <li role="presentation"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionExport"><?php __('tabExport'); ?></a></li>
        </ul>
		<div id="datePickerOptions" style="display:none;" data-wstart="<?php echo (int) $tpl['option_arr']['o_week_start']; ?>" data-format="<?php echo pjUtil::toBootstrapDate($tpl['option_arr']['o_date_format']); ?>" data-months="<?php echo implode("_", $months);?>" data-days="<?php echo implode("_", $short_days);?>"></div>
        <div class="tab-content">
            <div role="tabpanel" class="tab-pane active" id="reservations">
                <div class="panel-body">
                	<div class="ibox float-e-margins">
                    	<div class="ibox-content no-margins no-padding no-top-border">
                            <div class="row m-b-md">
                                <div class="col-sm-3">
                                	<?php
                                	if(pjAuth::factory('pjAdminReservations', 'pjActionCreate')->hasAccess())
                                	{
                                    	?>
                                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionCreate" class="btn btn-primary"><i class="fa fa-plus"></i> <?php __('btnAddReservation'); ?></a>
                                        <?php
                                	}
                                    ?>
                                </div><!-- /.col-md-6 -->
        						<form action="" method="get" class="form-horizontal frm-filter">
                                    <div class="col-md-3 col-sm-5">
                                        <div class="input-group">
                                            <input type="text" name="q" placeholder="<?php __('plugin_base_btn_search', false, true); ?>" class="form-control">
            
                                            <div class="input-group-btn">
                                                <button class="btn btn-primary" type="submit">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div><!-- /.col-md-3 -->
            
                                    <div class="col-lg-2 col-md-3 col-sm-4">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="btn btn-primary btn-outline btn-advance-search"><?php __('btnAdvancedSearch'); ?></a>
                                    </div><!-- /.col-md-2 -->
            
                                    <div class="col-lg-2 col-lg-offset-2 col-md-12 text-right">
                                        <select id="filter_status" name="status" class="form-control">
                                            <option value="">-- <?php __('lblAll');?> --</option>
                                            <option value="Confirmed"><?php echo $rs['Confirmed'];?></option>
                                            <option value="Pending"><?php echo $rs['Pending'];?></option>
                                            <option value="Cancelled"><?php echo $rs['Cancelled'];?></option>
                                        </select>
                                    </div><!-- /.col-md-6 -->
                                </form>
                            </div><!-- /.row -->
    
                            <div id="collapseOne" class="collapse" style="height: 0;" aria-expanded="false">
                                <div class="m-b-lg">
                                    <ul class="agile-list no-padding">
                                        <li class="success-element b-r-sm">
                                        <div class="panel-body">
                                            <form method="get" class="frm-filter-advanced">
                                                <div class="row">
                                                    <div class="col-md-4 col-sm-6">
                                                        <div class="form-group">
                                                            <label class="control-label"><?php __('lblStatus');?></label>
                                                            <select name="status" class="form-control">
                                                                <option value="">-- <?php __('lblChoose');?> --</option>
                                                                <option value="Confirmed"><?php echo $rs['Confirmed'];?></option>
                                                                <option value="Pending"><?php echo $rs['Pending'];?></option>
                                                                <option value="Cancelled"><?php echo $rs['Cancelled'];?></option>
                                                            </select>
                                                        </div>
                                                        <!-- /.form-group -->
                                                    </div>
                                                    <!-- /.col-md-3 col-sm-6 -->
                                                    <div class="col-md-4 col-sm-6">
                                                        <div class="form-group">
                                                            <label class="control-label"><?php __('lblListingProperty');?></label>
                                                            <select class="form-control select-item" name="listing_id">
                                                                <option value="">-- <?php __('lblChoose');?> --</option>
                                                                <?php
                                                                foreach($tpl['listing_arr'] as $k => $v)
                                                                {
                                                                    ?><option value="<?php echo $v['id'];?>"><?php echo pjSanitize::html($v['title']);?> / <?php echo pjSanitize::html($v['listing_refid']);?></option><?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <!-- /.col-md-4 -->
                                                    <div class="col-md-4 col-sm-6">
                                                        <div class="form-group">
                                                            <label class="control-label"><?php __('lblReservationID');?></label>
                                                            <input class="form-control" type="text" name="uuid">
                                                        </div>
                                                    </div>
                                                    <!-- /.col-md-4 -->
                                                </div>
                                                <!-- /.row -->
                                                <div class="hr-line-dashed">
                                                </div>
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-6">
                                                        <h3 class="m-b-md"><?php __('lblDate');?></h3>
                                                        <div class="row">
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label class="control-label"><?php __('lblFrom');?></label>
                                                                    <div class="input-group date datepicker-item">
                                                                        <input class="form-control" type="text" id="date_from" name="date_from" autocomplete="off">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                    </div>
                                                                </div>
                                                                <!-- /.form-group -->
                                                            </div>
                                                            <!-- /.col-md-4 -->
                                                            <div class="col-sm-6">
                                                                <div class="form-group">
                                                                    <label class="control-label"><?php __('lblTo');?></label>
                                                                    <div class="input-group date datepicker-item">
                                                                        <input class="form-control" type="text" id="date_to" name="date_to" autocomplete="off">
                                                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                                                    </div>
                                                                </div>
                                                                <!-- /.form-group -->
                                                            </div>
                                                            <!-- /.col-md-4 -->
                                                        </div>
                                                        <!-- /.row -->
                                                    </div>
                                                    <!-- /.col-md-4 -->
                                                </div>
                                                <div class="m-t-sm">
        											<button class="btn btn-primary" type="submit"><?php __('btnSearch');?></button>
        
        											<button class="btn btn-primary btn-outline" type="reset"><?php __('btnCancel');?></button>
        										</div>
                                            </form>
                                        </div>
                                        <!-- /.panel-body -->
                                        </li>
                                        <!-- /.panel panel-primary -->
                                    </ul>
                                </div>
                                <!-- /.m-b-lg -->
                            </div>
                            
                            <div id="grid" class="pj-grid"></div>
                       	</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script type="text/javascript">
var pjGrid = pjGrid || {};
pjGrid.jqDateFormat = "<?php echo pjUtil::jqDateFormat($tpl['option_arr']['o_date_format']); ?>";
pjGrid.jsDateFormat = "<?php echo pjUtil::jsDateFormat($tpl['option_arr']['o_date_format']); ?>";
pjGrid.isOwner = <?php echo $controller->isOwner() ? 'true' : 'false'; ?>;
pjGrid.hasUpdateProperty = <?php echo pjAuth::factory('pjAdminListings', 'pjActionUpdate')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasUpdate = <?php echo pjAuth::factory('pjAdminReservations', 'pjActionUpdate')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasDeleteSingle = <?php echo pjAuth::factory('pjAdminReservations', 'pjActionDeleteReservation')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasDeleteMulti = <?php echo pjAuth::factory('pjAdminReservations', 'pjActionDeleteReservationBulk')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasExport = <?php echo pjAuth::factory('pjAdminReservations', 'pjActionExport')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.queryString = "";
<?php
if ($controller->_get->toInt('listing_id') > 0)
{
    ?>pjGrid.queryString += "&listing_id=<?php echo $controller->_get->toInt('listing_id'); ?>";<?php
}
if (!$controller->_get->isEmpty('status'))
{
    ?>pjGrid.queryString += "&status=<?php echo $controller->_get->toString('status'); ?>";<?php
}
if (!$controller->_get->isEmpty('upcoming'))
{
    ?>pjGrid.queryString += "&upcoming=<?php echo $controller->_get->toString('upcoming'); ?>";<?php
}
if (!$controller->_get->isEmpty('period'))
{
    ?>pjGrid.queryString += "&period=<?php echo $controller->_get->toString('period'); ?>";<?php
}
$statuses = __('reservation_statuses', true);
?>
var myLabel = myLabel || {};
myLabel.choose = <?php x__encode('lblChoose'); ?>;
myLabel.property = <?php x__encode('lblListingProperty'); ?>;
myLabel.uuid = <?php x__encode('res_uuid', true); ?>;
myLabel.date_from = <?php x__encode('res_date_from', true); ?>;
myLabel.date_to = <?php x__encode('res_date_to', true); ?>;
myLabel.date_fromto = <?php x__encode('res_date_fromto', true); ?>;
myLabel.name_email = <?php x__encode('res_name_email', true); ?>;
myLabel.nights = <?php x__encode('res_nights', true); ?>;
myLabel.listing = <?php x__encode('lblReservationListing', true); ?>;
myLabel.btn_continue = <?php x__encode('btnContinue', true); ?>;
myLabel.btn_cancel = <?php x__encode('btnCancel', true); ?>;
myLabel.delete_selected = <?php x__encode('vr_delete_selected', true); ?>;
myLabel.delete_confirmation = <?php x__encode('vr_delete_confirmation', true); ?>;
myLabel.status = <?php x__encode('lblStatus', true); ?>;
myLabel.pending = <?php x__encode('reservation_statuses_ARRAY_Pending'); ?>;
myLabel.confirmed = <?php x__encode('reservation_statuses_ARRAY_Confirmed'); ?>;
myLabel.cancelled = <?php x__encode('reservation_statuses_ARRAY_Cancelled'); ?>;
</script>