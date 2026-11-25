<div id="summary" class="tab-pane<?php echo $active_tab == 'summary' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            <div class="row">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group m-t-sm">
                                <label class="control-label"><?php __('lblListingCreated'); ?>:</label>
                                <p class="fz16">
                                    <?php echo date($tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'], strtotime($tpl['arr']['created']));?>
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group m-t-sm">
                                <label class="control-label"><?php __('lblListingModified'); ?>:</label>
                                <p class="fz16">
                                    <?php echo !empty($tpl['arr']['modified']) ? date($tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'], strtotime($tpl['arr']['modified'])) : __('plugin_base_lbl_na');?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group m-t-sm">
                                <label class="control-label"><?php __('lblListingViews'); ?>:</label>
                                <p class="fz16">
                                    <?php echo (int) $tpl['arr']['views']; ?>
                                </p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group m-t-sm">
                                <label class="control-label"><?php __('lblListingTotalReservations'); ?>:</label>
                                <p class="fz16">
                                	<a href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&amp;action=pjActionIndex&amp;listing_id=<?php echo $tpl['arr']['id']; ?>"><?php echo (int) $tpl['arr']['reservations']; ?> <small>(<?php __('lblViewAll')?>)</small></a>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="hr-line-dashed">
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label" for="listing_refid"><?php __('lblListingRefid'); ?></label>
                                <input name="listing_refid" id="listing_refid" class="form-control required" maxlength="50" value="<?php echo pjSanitize::html($tpl['arr']['listing_refid']);?>" type="text" data-msg-required="<?php __('pj_field_required');?>" data-msg-remote="<?php __('vr_duplicate_ref_id');?>">
                            </div>
                        </div>
                        <?php
                        if (!$controller->isOwner())
                        {
                            ?>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label" for="owner_id"><?php __('lblListingOwner'); ?></label>
                                    <select name="owner_id" id="owner_id" class="form-control required select-item" data-msg-required="<?php __('pj_field_required');?>">
                                        <?php
                						foreach ($tpl['user_arr'] as $v)
                						{
                						    ?><option value="<?php echo $v['id']; ?>"<?php echo $tpl['arr']['owner_id'] == $v['id'] ? ' selected="selected"' : '';?>><?php echo pjSanitize::html($v['name']); ?></option><?php
                						}
                						?>
                                    </select>
                                </div>
                            </div>
                            <?php
                        }
                        if (!$controller->isOwner())
                        {
                            ?>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label" for="status"><?php __('lblListingStatus'); ?></label>
                                    <div class="clearfix">
                                        <div class="switch onoffswitch-data pull-left">
                                            <div class="onoffswitch">
                                                <input type="checkbox" name="status" class="onoffswitch-checkbox" id="status"<?php echo $tpl['arr']['status'] == 'T' ? ' checked="checked"' : NULL;?>>
                                                <label class="onoffswitch-label" for="status">
                                                <span class="onoffswitch-inner" data-on="<?php __('filter_ARRAY_active')?>" data-off="<?php __('filter_ARRAY_inactive')?>"></span>
                                                <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="form-group<?php echo $tpl['arr']['status'] == 'T' && in_array($tpl['arr']['active_until'], array('unlimited', 'set_date')) ? '' : ' hidden';?>" id="active_until_container">
                                    <label class="control-label" for="active_until"><?php __('lblListingMakeActiveUntil'); ?></label>
                                    <div class="clearfix">
                                        <div class="switch onoffswitch-data pull-left">
                                            <div class="onoffswitch">
                                                <input class="onoffswitch-checkbox" id="active_until" name="active_until" type="checkbox"<?php echo $tpl['arr']['active_until'] == 'set_date' ? '' : ' checked="checked"';?>>
                                                <label class="onoffswitch-label" for="active_until">
                                                <span class="onoffswitch-inner" data-on="<?php __('lblUnlimited')?>" data-off="<?php __('lblSetDate')?>"></span>
                                                <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group m-t-sm<?php echo $tpl['arr']['active_until'] == 'set_date' ? '' : ' hidden';?>" id="active_until_date">
                                        <div class="input-group date datepicker-item col-sm-12 col-md-10 col-lg-8">
                                            <input type="text" name="expire" id="expire" class="form-control<?php echo $tpl['arr']['status'] == 'T' && $tpl['arr']['active_until'] == 'set_date' ? ' required' : '';?>" readonly="readonly" value="<?php echo !empty($tpl['arr']['expire']) && $tpl['arr']['expire'] != '0000-00-00' ? date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['expire'])) : NULL; ?>" data-msg-required="<?php __('pj_field_required');?>"/>
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label" for="is_featured"><?php __('lblListingFeatured'); ?></label>
                                    <div class="clearfix">
                                        <div class="switch onoffswitch-data pull-left">
                                            <div class="onoffswitch">
                                                <input name="is_featured" class="onoffswitch-checkbox" id="is_featured" type="checkbox" <?php echo $tpl['arr']['is_featured'] == 'T' ? ' checked="checked"' : NULL;?>>
                                                <label class="onoffswitch-label" for="is_featured">
                                                <span class="onoffswitch-inner" data-on="Yes" data-off="No"></span>
                                                <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group<?php echo $tpl['arr']['is_featured'] == 'T' && in_array($tpl['arr']['featured_until'], array('unlimited', 'set_date')) ? '' : ' hidden';?>" id="featured_until_container">
                                    <label class="control-label" for="featured_until"><?php __('lblListingMakeFeaturedUntil'); ?></label>
                                    <div class="clearfix">
                                        <div class="switch onoffswitch-data pull-left">
                                            <div class="onoffswitch">
                                                <input class="onoffswitch-checkbox" id="featured_until" name="featured_until" type="checkbox" <?php echo $tpl['arr']['featured_until'] == 'set_date' ? '' : ' checked="checked"';?>>
                                                <label class="onoffswitch-label" for="featured_until">
                                                <span class="onoffswitch-inner" data-on="<?php __('lblUnlimited')?>" data-off="<?php __('lblSetDate')?>"></span>
                                                <span class="onoffswitch-switch"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group m-t-sm<?php echo $tpl['arr']['featured_until'] == 'set_date' ? '' : ' hidden';?>" id="featured_until_date">
                                        <div class="input-group date datepicker-item col-sm-12 col-md-10 col-lg-8">
                                            <input type="text" name="featured_expire" id="featured_expire" class="form-control<?php echo $tpl['arr']['featured_until'] == 'set_date' && $tpl['arr']['is_featured'] == 'T'? ' required' : '';?>" readonly="readonly" value="<?php echo !empty($tpl['arr']['featured_expire']) && $tpl['arr']['featured_expire'] != '0000-00-00' ? date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['featured_expire'])) : NULL; ?>" data-msg-required="<?php __('pj_field_required');?>"/>
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="panel panel-default pjVrProductSection pjVrCalendarInlineWrapper">
						<header class="panel-heading clearfix pjVrProductSectionHead">
							<strong><?php __('front_view_calendar'); ?></strong>
	
							<div class="btn-group btn-group-xs pull-right pjVrProductPanelActions">
								<button type="button" data-listing_id="<?php echo $tpl['arr']['id'];?>" data-get="prev" class="btn btn-default pjVrBtn pjVrBtnPrimary pjVrCalendarInlineAction pjVrCalendarInlineActionPrev">
									<i class="fa fa-chevron-left"></i>
								</button>
	
								<button type="button" data-listing_id="<?php echo $tpl['arr']['id'];?>" data-get="next" class="btn btn-default pjVrBtn pjVrBtnPrimary pjVrCalendarInlineAction pjVrCalendarInlineActionNext">
									<i class="fa fa-chevron-right"></i>
								</button>
							</div><!-- /.btn-group btn-group-xs pull-right pjVrProductPanelActions -->
							<span id="pjVrViewDate" style="display: none"><?php echo date("Y-n-j", mktime(0,0,0,date("n"),1,date("Y"))); ?></span>
						</header><!-- /.panel-heading clearfix pjVrProductSectionHead -->
	
						<div class="panel-body pjVrProductSectionBody">
							<div id="pjVrCalendar" class="pjVrCalendar pjVrCalendarInline"><?php include_once dirname(__FILE__) . '/calendar.php'; ?></div><!-- /.pjVrCalendar pjVrCalendarInline -->
						</div><!-- /.panel-body pjVrProductSectionBody -->
					</div><!-- /.panel panel-default pjVrProductSection pjVrCalendarInlineWrapper -->
                    <div class="clearfix">
                        <div class="pull-left legend-feed">
                            <span></span><?php __('lblListingICalFeeds'); ?>
                        </div>
                        <div class="pull-left legend-reservation">
                            <span></span><?php __('menuReservations');?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hr-line-dashed"> </div> 
            
            <div class="clearfix">
                <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                    <span class="ladda-label"><?php __('btnSave'); ?></span>
                    <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                </button>
                <a type="button" class="btn btn-white btn-lg pull-right" href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminListings&action=pjActionIndex"><?php __('btnCancel'); ?></a>
            </div>
            <!-- /.clearfix -->
        </div>
    </div>
</div>