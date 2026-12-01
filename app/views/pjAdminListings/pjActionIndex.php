<?php
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoListingsTitle')?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoListingsDesc')?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
        	<?php
        	$error_code = $controller->_get->toString('err');
        	if (!empty($error_code))
        	{
        		switch (true)
        		{
        			case in_array($error_code, array('AL01', 'AL03')):
        				?>
        				<div class="alert alert-success">
        					<i class="fa fa-check m-r-xs"></i>
        					<strong><?php echo @$titles[$error_code]; ?></strong>
        					<?php echo @$bodies[$error_code];?>
        				</div>
        				<?php 
        				break;
        			case in_array($error_code, array('AL04', 'AL08')):	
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
            <div class="ibox float-e-margins">
                <div class="ibox-content">
                    <div class="row m-b-md">
                        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
                        	<?php
                        	if(pjAuth::factory('pjAdminListings', 'pjActionCreate')->hasAccess() && ($tpl['option_arr']['o_allow_add_property'] == 'No' || $controller->isAdmin()))
                        	{
                            	?>
                                <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminListings&amp;action=pjActionCreate" class="btn btn-primary btn-add-property"><i class="fa fa-plus"></i> <?php __('btnAddProperty'); ?></a>
                                <?php
                        	}
                            ?>
                        </div>
                        <!-- /.col-md-6 -->
                        <form action="" method="get" class="form-horizontal frm-filter">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="input-group">
                                    <input type="text" name="q" placeholder="<?php __('plugin_base_btn_search', false, true); ?>" class="form-control">
                                    <div class="input-group-btn">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                
                            </div>
                            <!-- /.col-md-3 -->
                            <div class="col-lg-2 col-md-3 col-sm-3 col-xs-12">
                                <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="btn btn-primary btn-outline btn-advance-search"><?php __('btnAdvancedSearch'); ?></a>
                            </div>
                            <!-- /.col-md-2 -->
    						<?php
    						$filter = __('filter', true);
    						?>
                            <div class="col-lg-2 col-lg-offset-2 col-md-12 text-right col-xs-12">
                                <select name="status" id="filter_status" class="form-control">
                                    <option value="">-- <?php __('lblAll');?> --</option>
                                    <option value="T"><?php echo $filter['active']; ?></option>
                                    <option value="F"><?php echo $filter['inactive']; ?></option>
                                    <option value="FE"><?php echo $filter['featured']; ?></option>
                                </select>
                            </div>
                        </form>
                    </div>
                    <!-- /.row -->
                    <div id="collapseOne" class="collapse">
                        <div class="m-b-lg">
                            <ul class="agile-list no-padding">
                                <li class="success-element b-r-sm">
                                <div class="panel-body">
                                    <form method="get" class="frm-filter-advanced">
                                        <div class="row">
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingRefid'); ?></label>
                                                    <input type="text" name="listing_refid" id="listing_refid" class="form-control" />
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col-md-3 col-sm-6 -->
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingLocation'); ?></label>
                                                    <input class="form-control" name="location" id="location" type="text">
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <!-- /.col-md-4 -->
                                            <?php
                                            if ($controller->isAdmin() && $tpl['option_arr']['o_allow_add_property'] == 'No')
                                            {
                                                ?>
                                                <div class="col-md-3 col-sm-6">
                                                    <div class="form-group">
                                                        <label class="control-label"><?php __('lblListingOwner'); ?></label>
                                                        <select name="owner_id" id="owner_id" class="form-control select-item">
                                                            <option value="">-- <?php __('lblChoose'); ?> --</option>
                                							<?php
                                							foreach ($tpl['user_arr'] as $v)
                                							{
                                							    ?><option value="<?php echo $v['id']; ?>"<?php echo $controller->_get->toInt('user_id') > 0 && $controller->_get->toInt('user_id') == $v['id'] ? ' selected="selected"' : NULL; ?>><?php echo pjSanitize::html($v['name']); ?></option><?php
                                							}
                                							?>
                                                        </select>
                                                    </div>
                                                    <!-- /.form-group -->
                                                </div>
                                                <?php
                                            }
                                            ?>
                                            <!-- /.col-md-4 -->
                                        </div>
                                        <!-- /.row -->
                                        <div class="hr-line-dashed">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingGuests')?></label>
                                                    <div class="row">
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="guests_from">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                        <div class="col-sm-2 text-center">
                                                            <label class="control-label m-t-xs"><?php __('lblTo')?></label>
                                                        </div>
                                                        <!-- /.col-md-2 -->
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="guests_to">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                    </div>
                                                    <!-- /.row -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingType'); ?></label>
                                                    <select name="type_id" id="type_id" class="form-control select-item">
                                                        <option value="">-- <?php __('lblChoose'); ?> --</option>
                                						<?php
                                						foreach ($tpl['type_arr'] as $v)
                                						{
                                						    ?><option value="<?php echo $v['id']; ?>"<?php echo $controller->_get->toInt('type_id') > 0 && $controller->_get->toInt('type_id') == $v['id'] ? ' selected="selected"' : NULL; ?>><?php echo pjSanitize::html($v['name']); ?></option><?php
                                						}
                                						?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.row -->
                                        <div class="hr-line-dashed">
                                        </div>
                                        <div class="row">
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingBedrooms'); ?></label>
                                                    <div class="row">
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="bedrooms_from">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                        <div class="col-sm-2 text-center">
                                                            <label class="control-label m-t-xs"><?php __('lblTo')?></label>
                                                        </div>
                                                        <!-- /.col-md-2 -->
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="bedrooms_to">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                    </div>
                                                    <!-- /.row -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingBathrooms'); ?></label>
                                                    <div class="row">
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="bathrooms_from">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                        <div class="col-sm-2 text-center">
                                                            <label class="control-label m-t-xs"><?php __('lblTo')?></label>
                                                        </div>
                                                        <!-- /.col-md-2 -->
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="bathrooms_to">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                    </div>
                                                    <!-- /.row -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>

                                            <div class="col-md-3 col-sm-6">
                                                <div class="form-group">
                                                    <label class="control-label"><?php __('lblListingFloorArea'); ?></label>
                                                    <div class="row">
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="floor_area_from">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                        <div class="col-sm-2 text-center">
                                                            <label class="control-label m-t-xs"><?php __('lblTo')?></label>
                                                        </div>
                                                        <!-- /.col-md-2 -->
                                                        <div class="col-sm-5">
                                                            <input class="touchspin3 form-control" type="text" name="floor_area_to">
                                                        </div>
                                                        <!-- /.col-md-5 -->
                                                    </div>
                                                    <!-- /.row -->
                                                </div>
                                                <!-- /.form-group -->
                                            </div>
                                        </div>
                                        <!-- /.row -->
                                        <div class="hr-line-dashed">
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
<script type="text/javascript">
var pjGrid = pjGrid || {};
pjGrid.queryString = "";
pjGrid.isOwner = <?php echo $controller->isOwner() ? 'true' : 'false'; ?>;
pjGrid.hasUpdate = <?php echo pjAuth::factory('pjAdminListings', 'pjActionUpdate')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasDeleteSingle = <?php echo pjAuth::factory('pjAdminListings', 'pjActionDeleteListing')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasDeleteMulti = <?php echo pjAuth::factory('pjAdminListings', 'pjActionDeleteListingBulk')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasViewReservations = <?php echo pjAuth::factory('pjAdminReservations', 'pjActionIndex')->hasAccess() ? 'true' : 'false'; ?>;
pjGrid.hasExtend30Days = <?php echo pjAuth::factory('pjAdminReservations', 'pjActionExtend30Days')->hasAccess() && !$controller->isOwner() ? 'true' : 'false'; ?>;
<?php
if ($controller->_get->check('user_id') && $controller->_get->toInt('user_id') > 0)
{
    ?>pjGrid.queryString += "&user_id=<?php echo $controller->_get->toInt('user_id'); ?>";<?php
}
if ($controller->_get->check('is_featured') && !$controller->_get->isEmpty('is_featured'))
{
    ?>pjGrid.queryString += "&is_featured=<?php echo $controller->_get->toString('is_featured'); ?>";<?php
}
if ($controller->_get->check('status') && !$controller->_get->isEmpty('status'))
{
    ?>pjGrid.queryString += "&status=<?php echo $controller->_get->toString('status'); ?>";<?php
}
?>
var myLabel = myLabel || {};
myLabel.choose = <?php x__encode('lblChoose'); ?>;
myLabel.exp_date_plus_30 = <?php x__encode('vr_exp_date_plus_30'); ?>;
myLabel.view_reservations = <?php x__encode('vr_view_reservations'); ?>;
myLabel.property = <?php x__encode('lblListingProperty'); ?>;
myLabel.image = <?php x__encode('vr_image'); ?>;
myLabel.ref_id = <?php x__encode('vr_ref_id'); ?>;
myLabel.owner = <?php x__encode('vr_owner'); ?>;
myLabel.expire = <?php x__encode('vr_expire'); ?>;
myLabel.publish = <?php x__encode('vr_publish'); ?>;
myLabel.active = <?php x__encode('vr_active'); ?>;
myLabel.inactive = <?php x__encode('vr_inactive'); ?>;
myLabel.hidden = <?php x__encode('vr_hidden'); ?>;
myLabel.exp_date = <?php x__encode('vr_exp_date'); ?>;
myLabel.published = <?php x__encode('vr_published'); ?>;
myLabel.latest_reservation = <?php x__encode('lblLatestReservation'); ?>;
myLabel.reservations = <?php x__encode('lblReservations'); ?>;
myLabel.on = <?php x__encode('lblOn'); ?>;
myLabel.status = <?php x__encode('lblStatus'); ?>;
myLabel.until = <?php x__encode('lblUntil'); ?>;
myLabel.yes = <?php x__encode('lblYes'); ?>;
myLabel.no = <?php x__encode('lblNo'); ?>;
myLabel.expire_on = <?php x__encode('lblExpireOn'); ?>;
myLabel.is_featured = <?php x__encode('lblListingFeatured'); ?>;
myLabel.not_published = <?php x__encode('vr_not_published'); ?>;
myLabel.extend_exp_date = <?php x__encode('vr_extend_exp_date'); ?>;
myLabel.delete_selected = <?php x__encode('vr_delete_selected'); ?>;
myLabel.delete_confirm = <?php x__encode('vr_delete_confirm'); ?>;
</script>