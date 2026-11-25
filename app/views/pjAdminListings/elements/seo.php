<div id="seo" class="tab-pane<?php echo $active_tab == 'seo' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            
            <?php
            foreach ($tpl['lp_arr'] as $v)
            {
                ?>
                <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                    <label class="control-label"><?php __('lblListingMetaTitle'); ?></label>
                                            
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][meta_title]" value="<?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['meta_title']); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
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
                    <label class="control-label"><?php __('lblListingMetaKeywords'); ?></label>
                                            
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][meta_keywords]" value="<?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['meta_keywords']); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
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
                    <label class="control-label"><?php __('lblListingMetaDesc'); ?></label>
                                            
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<input type="text" class="form-control" name="i18n[<?php echo $v['id']; ?>][meta_description]" value="<?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['meta_description']); ?>" data-msg-required="<?php __('pj_field_required', false, true);?>">	
    					<?php if ($tpl['is_flag_ready']) : ?>
    					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
    					<?php endif; ?>
    				</div>
                </div>
                <?php
            }
            ?>
            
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