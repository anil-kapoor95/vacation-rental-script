<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminRatingTypes&amp;action=pjActionUpdate" method="post" id="frmUpdateRatingType">
	<input type="hidden" name="rating_type_update" value="1" />
	<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
	<input type="hidden" name="id" value="<?php echo $tpl['arr']['id'];?>" />
	<div class="ibox float-e-margins settings-box">
        <div class="ibox-content ibox-heading">
            <h3 class="m-n"><?php __('infoRatingTypeUpdateTitle');?></h3>
        </div>
    
        <div class="ibox-content">
        	<div class="form-group">
                <label class="control-label"><?php __('lblListingProperty'); ?></label>
            
                <select name="listing_id" class="form-control select-item required"  data-msg-required="<?php __('pj_field_required');?>">
					<option value="">-- <?php __('lblChoose'); ?> --</option>
					<?php
					foreach ($tpl['listing_arr'] as $k => $v)
					{
					    ?><option value="<?php echo $v['id']; ?>"<?php echo $tpl['arr']['listing_id'] == $v['id'] ? ' selected="selected"' : NULL;?>><?php echo pjSanitize::html($v['title']); ?></option><?php
					}
					?>
				</select>
            </div>
        	<?php
        	foreach ($tpl['lp_arr'] as $v)
        	{
            	?>
                <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                    <label class="control-label"><?php __('lblRatingCriterion');?></label>
                                            
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<input type="text" class="form-control<?php echo (int) $v['is_default'] === 0 ? NULL : ' required'; ?>" name="i18n[<?php echo $v['id']; ?>][title]" value="<?php echo htmlspecialchars(stripslashes(@$tpl['arr']['i18n'][$v['id']]['title'])); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
    					<?php if ($tpl['is_flag_ready']) : ?>
    					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
    					<?php endif; ?>
    				</div>
                </div>
                <?php
            }
            ?>
            <div class="form-group">
                <label class="control-label"><?php __('lblStatus'); ?></label>
            
                <div class="clearfix">
                    <div class="switch onoffswitch-data pull-left">
                        <div class="onoffswitch">
                            <input type="checkbox" class="onoffswitch-checkbox" id="status" name="status"<?php echo $tpl['arr']['status'] == 'T' ? ' checked="checked"' : NULL;?>>
                            <label class="onoffswitch-label" for="status">
                                <span class="onoffswitch-inner" data-on="<?php __('filter_ARRAY_active'); ?>" data-off="<?php __('filter_ARRAY_inactive'); ?>"></span>
                                <span class="onoffswitch-switch"></span>
                            </label>
                        </div>
                    </div>
                </div><!-- /.clearfix -->
            </div>
            
    		<div class="hr-line-dashed"></div>
    		
    		<div class="clearfix">
                <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                    <span class="ladda-label"><?php __('btnSave'); ?></span>
                    <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                </button>
                <button type="button" class="btn btn-white btn-lg pull-right pjFdBtnCancel"><?php __('btnCancel'); ?></button>
            </div><!-- /.clearfix -->
        </div><!-- /.panel-body -->
    </div><!-- /.ibox float-e-margins settings-box -->
</form>