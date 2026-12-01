<div id="address" class="tab-pane<?php echo $active_tab == 'address' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            
            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label class="control-label"><?php __('lblListingAddress'); ?></label>
                        <input type="text" name="address_content" id="address_content" value="<?php echo pjSanitize::html($tpl['arr']['address_content']); ?>" class="form-control" />
                    </div>

                    <div class="row">
                        <div class="col-lg-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label" for="country_id"><?php __('lblListingCountry'); ?></label>

                                <select name="country_id" id="country_id" class="form-control select-item">
                        			<option value="">-- <?php __('lblChoose'); ?> --</option>
                        			<?php
                        			foreach ($tpl['country_arr'] as $v)
                        			{
                        				if ($tpl['arr']['country_id'] == $v['id'])
                        				{
                        					?><option value="<?php echo $v['id']; ?>" selected="selected"><?php echo pjSanitize::html($v['name']); ?></option><?php
                        				} else {
                        				    ?><option value="<?php echo $v['id']; ?>"><?php echo pjSanitize::html($v['name']); ?></option><?php
                        				}
                        			}
                        			?>
                        		</select>
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label"><?php __('lblListingState'); ?></label>
                                <input type="text" name="address_state" id="address_state" maxlength="255" value="<?php echo pjSanitize::html($tpl['arr']['address_state']); ?>" class="form-control" />
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label"><?php __('lblListingCity'); ?></label>
                                <input type="text" name="address_city" id="address_city" maxlength="255" value="<?php echo pjSanitize::html($tpl['arr']['address_city']); ?>" class="form-control" />
                            </div>
                        </div>
                        
                        <div class="col-lg-6 col-xs-12">
                            <div class="form-group">
                                <label class="control-label"><?php __('lblListingZip'); ?></label>
                                <input type="text" name="address_postcode" id="address_postcode" maxlength="255" value="<?php echo pjSanitize::html($tpl['arr']['address_postcode']); ?>" class="form-control" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="address_map"><?php __('lblListingShowMap'); ?></label>
                        <div class="clearfix">
                            <div class="switch onoffswitch-data pull-left">
                                <div class="onoffswitch">
                                    <input name="address_map" class="onoffswitch-checkbox" id="address_map" name="address_map" type="checkbox"<?php echo (int) $tpl['arr']['address_map'] == 1 ? ' checked="checked"' : NULL;?>>
                                    <label class="onoffswitch-label" for="address_map">
                                    <span class="onoffswitch-inner" data-on="<?php __('lblYes');?>" data-off="<?php __('lblNo');?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="control-label" for="address_google"><?php __('lblListingGoogleMapAddress');?></label>
                        <input class="form-control" name="address_google" id="address_google" type="text" autocomplete="off">
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label" for="lat"><?php __('lblListingLat'); ?></label>
                                <input class="form-control" name="lat" id="lat" type="text" maxlength="20" autocomplete="off" value="<?php echo pjSanitize::html($tpl['arr']['lat']); ?>">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label class="control-label" for="lng"><?php __('lblListingLng'); ?></label>
                                <input class="form-control" name="lng" id="lng" type="text" maxlength="20" autocomplete="off" value="<?php echo pjSanitize::html($tpl['arr']['lng']); ?>">
                            </div>
                        </div>
                    </div>
                    <p class="text-muted small"><?php __('lblListingCoordinatesHint'); ?></p>

                    <div id="map_canvas" style="height: 320px;">
                        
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