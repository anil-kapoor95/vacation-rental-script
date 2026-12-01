<div id="terms" class="tab-pane<?php echo $active_tab == 'terms' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            <?php
            if(!empty($tpl['listing_arr']))
            {
                ?>
                <div class="form-group">
                    <div class="input-group">
                        <select class="form-control" id="from_term_id" name="from_term_id">
                            <option value="">-- <?php __('lblCopyTermsFrom');?> --</option>
                            <?php
                            foreach($tpl['listing_arr'] as $listing)
                            {
                                ?>
                                <option value="<?php echo $listing['id'];?>"><?php echo pjSanitize::html($listing['title']);?> / <?php echo pjSanitize::html($listing['listing_refid']);?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <span class="input-group-addon">
                        	<a href="#" class="copy-terms"><i class="fa fa-copy"></i><?php __('btnCopy');?> </a>
                        </span>
                    </div>
                </div>
                <?php
            }
            foreach ($tpl['lp_arr'] as $v)
            {
                ?>
                <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                                          
                    <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
    					<textarea class="form-control mceEditor" name="i18n[<?php echo $v['id']; ?>][terms]" data-msg-required="<?php __('pj_field_required', false, true);?>" cols="30" rows="6"><?php echo pjSanitize::html(@$tpl['arr']['i18n'][$v['id']]['terms']); ?></textarea>	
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