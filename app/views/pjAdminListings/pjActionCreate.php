<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('lblListingAddTitle');?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('lblListingAddDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>
<?php
$months = __('months', true);
ksort($months);
$short_days = __('short_days', true);
?>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <?php include dirname(__FILE__) . '/../pjAdmin/elements/val_alert.php'; ?>
<div class="ibox float-e-margins">
                <div class="ibox-content">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminListings&amp;action=pjActionCreate" method="post" id="frmCreateListing" novalidate="novalidate">
                        <input type="hidden" name="property_create" value="1" />
                        <input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
                        
                        <div id="datePickerOptions" style="display:none;" data-wstart="<?php echo (int) $tpl['option_arr']['o_week_start']; ?>" data-format="<?php echo pjUtil::toBootstrapDate($tpl['option_arr']['o_date_format']); ?>" data-months="<?php echo implode("_", $months);?>" data-days="<?php echo implode("_", $short_days);?>"></div>
                        
                        <div class="row">
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label" for="listing_refid"><?php __('lblListingRefid'); ?></label>
                                    <input type="text" name="listing_refid" id="listing_refid" class="form-control required" maxlength="50" value="<?php echo pjUtil::uuid(); ?>" data-msg-required="<?php __('pj_field_required');?>" data-msg-remote="<?php __('vr_duplicate_ref_id');?>"/>
                                </div>
                            </div>
                            <!-- /.col-md-3 -->
                            <div class="col-lg-3 col-md-4 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label" for="type_id"><?php __('lblListingType'); ?></label>
                                    <select name="type_id" id="type_id" class="form-control required" data-msg-required="<?php __('pj_field_required');?>">
                    					<option value="">-- <?php __('lblChoose'); ?> --</option>
                    					<?php
                    					foreach ($tpl['type_arr'] as $v)
                    					{
                    						?><option value="<?php echo $v['id']; ?>"><?php echo pjSanitize::html($v['name']); ?></option><?php
                    					}
                    					?>
                    				</select>
                                </div>
                                <!-- /.form-group -->
                            </div>
                            <!-- /.col-md-3 -->
                            <?php
                            if (!$controller->isOwner())
                            {
                                ?>
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="form-group">
                                        <label class="control-label" for="owner_id"><?php __('lblListingOwner'); ?></label>
                                        <select name="owner_id" id="owner_id" class="form-control required select-item" data-msg-required="<?php __('pj_field_required');?>">
                                            <?php
                    						foreach ($tpl['user_arr'] as $v)
                    						{
                    						    ?><option value="<?php echo $v['id']; ?>"><?php echo pjSanitize::html($v['name']); ?></option><?php
                    						}
                    						?>
                                        </select>
                                    </div>
                                    <!-- /.form-group -->
                                </div>
                                <!-- /.col-md-3 -->
                                <?php
                            }
                            ?>
                        </div>
                        <!-- /.row -->
                        <?php
                        if (!$controller->isOwner())
                        {
                            ?>
                            <div class="hr-line-dashed"></div>
                            <div class="row">
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="form-group">
                                        <label class="control-label" for="status"><?php __('lblListingStatus'); ?></label>
                                        <div class="clearfix">
                                            <div class="switch onoffswitch-data pull-left">
                                                <div class="onoffswitch">
                                                    <input type="checkbox" name="status" class="onoffswitch-checkbox" id="status" checked="checked">
                                                    <label class="onoffswitch-label" for="status">
                                                        <span class="onoffswitch-inner" data-on="<?php __('filter_ARRAY_active')?>" data-off="<?php __('filter_ARRAY_inactive')?>"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.clearfix -->
                                    </div>
                                </div>
                                <!-- /.col-md-3 -->
                                <div class="col-lg-3 col-md-4 col-sm-6" id="active_until_container">
                                    <div class="form-group">
                                        <label class="control-label" for="active_until"><?php __('lblListingMakeActiveUntil'); ?></label>
                                        <div class="clearfix">
                                            <div class="switch onoffswitch-data pull-left">
                                                <div class="onoffswitch">
                                                    <input class="onoffswitch-checkbox" id="active_until" name="active_until" type="checkbox">
                                                    <label class="onoffswitch-label" for="active_until">
                                                        <span class="onoffswitch-inner" data-on="<?php __('lblUnlimited')?>" data-off="<?php __('lblSetDate')?>"></span>
                                                        <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.clearfix -->
                                        <div class="form-group m-t-sm" id="active_until_date">
                                            <div class="input-group date datepicker-item">
                                                <input type="text" name="expire" id="expire" class="form-control required" readonly="readonly" data-msg-required="<?php __('pj_field_required');?>"/>
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.col-md-3 -->
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="form-group">
                                        <label class="control-label" for="is_featured"><?php __('lblListingFeatured'); ?></label>
                                        <div class="clearfix">
                                            <div class="switch onoffswitch-data pull-left">
                                                <div class="onoffswitch">
                                                    <input name="is_featured" class="onoffswitch-checkbox" id="is_featured" type="checkbox">
                                                    <label class="onoffswitch-label" for="is_featured">
                                                    <span class="onoffswitch-inner" data-on="<?php __('_yesno_ARRAY_T');?>" data-off="<?php __('_yesno_ARRAY_F');?>"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- /.col-md-3 -->
                                <div class="col-lg-3 col-md-4 col-sm-6 hidden" id="featured_until_container">
                                    <div class="form-group">
                                        <label class="control-label" for="featured_until"><?php __('lblListingMakeFeaturedUntil'); ?></label>
                                        <div class="clearfix">
                                            <div class="switch onoffswitch-data pull-left">
                                                <div class="onoffswitch">
                                                    <input class="onoffswitch-checkbox" id="featured_until" name="featured_until" type="checkbox" >
                                                    <label class="onoffswitch-label" for="featured_until">
                                                    <span class="onoffswitch-inner" data-on="<?php __('lblUnlimited')?>" data-off="<?php __('lblSetDate')?>"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- /.clearfix -->
                                        <div class="form-group m-t-sm" id="featured_until_date">
                                            <div class="input-group date datepicker-item">
                                                <input class="form-control" type="text" id="featured_expire" name="featured_expire" readonly="readonly" data-msg-required="<?php __('pj_field_required');?>">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.row -->
                            <?php
                        }
                        ?>
                        <div class="hr-line-dashed"></div>
                        
                        <div class="clearfix">
                            <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                                <span class="ladda-label"><?php __('btnSave'); ?></span>
                                <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                            </button>
                            <a type="button" class="btn btn-white btn-lg pull-right" href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminListings&action=pjActionIndex"><?php __('btnCancel'); ?></a>
                        </div>
                        <!-- /.clearfix -->
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">	
var myLabel = myLabel || {};
myLabel.vr_duplicate_ref_id = <?php x__encode('vr_duplicate_ref_id'); ?>;
myLabel.choose = <?php x__encode('lblChoose'); ?>;
</script>