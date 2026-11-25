<?php
$has_create_type = pjAuth::factory('pjAdminTypes', 'pjActionCreate')->hasAccess();
?>
<div id="details" class="tab-pane<?php echo $active_tab == 'details' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
        	<div class="row">
        		<div class="col-lg-8 col-sm-6">
                	<?php
                	foreach ($tpl['lp_arr'] as $v)
                	{
                	    ?>
                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                            <label class="control-label"><?php __('lblListingTitle'); ?></label>
                                                    
                            <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
            					<input type="text" class="form-control<?php echo (int) $v['is_default'] === 0 ? NULL : ' required'; ?>" maxlength="245" name="i18n[<?php echo $v['id']; ?>][title]" value="<?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['title']); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
            					<?php if ($tpl['is_flag_ready']) : ?>
            					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
            					<?php endif; ?>
            				</div>
                        </div>
                        <?php
                    }
                	?>
            	</div>
            	<div class="col-lg-4 col-sm-6">
                	<div class="form-group">
                        <label class="control-label" for="type_id"><?php __('lblListingType'); ?></label>
                        <div class="<?php echo $has_create_type ? 'input-group' : NULL;?>">
                            <select name="type_id" id="type_id" class="form-control required" data-msg-required="<?php __('pj_field_required');?>">
            					<option value="">-- <?php __('lblChoose'); ?> --</option>
            					<?php
            					foreach ($tpl['type_arr'] as $v)
            					{
            						?><option value="<?php echo $v['id']; ?>"<?php echo $tpl['arr']['type_id'] == $v['id'] ? ' selected="selected"' : NULL;?>><?php echo pjSanitize::html($v['name']); ?></option><?php
            					}
            					?>
            				</select>
            				<?php
            				if($has_create_type)
            				{
                				?>
                				<span class="input-group-addon"><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminTypes&amp;action=pjActionIndex"><i class="fa fa-plus"></i></a></span>
                				<?php
            				}
                			?>
            			</div>
                    </div>                    
                </div>
            </div>
            
            <div class="hr-line-dashed"></div>
            
            <div class="row">
                
                <div class="col-lg-2 col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="listing_bedrooms"><?php __('lblListingBedrooms'); ?></label>
                        <input type="text" name="listing_bedrooms" id="listing_bedrooms" maxlength="5" value="<?php echo intval($tpl['arr']['listing_bedrooms']); ?>" class="form-control digits smallint" data-msg-digits="<?php __('plugin_base_digits_validation');?>"/>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="listing_bathrooms"><?php __('lblListingBathrooms'); ?></label>
                        <input type="text" name="listing_bathrooms" id="listing_bathrooms" maxlength="5" value="<?php echo intval($tpl['arr']['listing_bathrooms']); ?>" class="form-control digits smallint" data-msg-digits="<?php __('plugin_base_digits_validation');?>"/>
                    </div>
                </div>
      			<div class="col-lg-2 col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="listing_adults"><?php __('lblListingAdults'); ?></label>
                        <input type="text" name="listing_adults" id="listing_adults" value="<?php echo intval($tpl['arr']['listing_adults']); ?>" class="form-control digits smallint" data-msg-digits="<?php __('plugin_base_digits_validation');?>"/>
                    </div>
                </div>
                <div class="col-lg-2 col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="listing_children"><?php __('lblListingChildren'); ?></label>
                        <input type="text" name="listing_children" id="listing_children" value="<?php echo intval($tpl['arr']['listing_children']); ?>" class="form-control digits smallint" data-msg-digits="<?php __('plugin_base_digits_validation');?>"/>
                    </div>
                </div>
                <?php
				$floor = strtolower($tpl['option_arr']['o_floor']) == 'sq.f.' ? 'sqf' : 'sqm';
				$floor_measure = __('front_view_floor_measure', true);
				?>
                <div class="col-lg-4 col-sm-6">
                    <div class="form-group">
                        <label class="control-label" for="listing_floor_area"><?php __('lblListingFloorArea'); ?></label>

                        <div class="row">
                            <div class="col-xs-7">
                                <input type="text" name="listing_floor_area" id="listing_floor_area" value="<?php echo intval($tpl['arr']['listing_floor_area']); ?>" class="touchspin3 form-control digits" data-msg-digits="<?php __('plugin_base_digits_validation');?>"/>
                            </div>

                            <div class="col-xs-5">
                                <span><?php echo $floor_measure[$floor]; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hr-line-dashed"></div>
            
            <?php
        	foreach ($tpl['lp_arr'] as $v)
        	{
        	    ?>
                <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                    <label class="control-label"><?php __('lblListingBriefDescription'); ?></label>
                                            
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<textarea class="form-control" name="i18n[<?php echo $v['id']; ?>][brief_description]" data-msg-required="<?php __('pj_field_required', false, true);?>" rows="3"><?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['brief_description']); ?></textarea>	
    					<?php if ($tpl['is_flag_ready']) : ?>
    					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
    					<?php endif; ?>
    				</div>
                </div>
                <?php
            }
            
            foreach ($tpl['lp_arr'] as $v)
            {
                ?>
                <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                    <label class="control-label"><?php __('lblListingFullDescription'); ?></label>
                                            
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<textarea class="form-control mceEditor" name="i18n[<?php echo $v['id']; ?>][description]" data-msg-required="<?php __('pj_field_required', false, true);?>" cols="30" rows="6"><?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['description']); ?></textarea>	
    					<?php if ($tpl['is_flag_ready']) : ?>
    					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
    					<?php endif; ?>
    				</div>
                </div>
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
        </div>
    </div>
</div>