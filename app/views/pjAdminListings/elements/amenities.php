<div id="amenities" class="tab-pane<?php echo $active_tab == 'amenities' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            <?php
            $eta = __('extra_type_arr', true);
            ?>
            <div class="m-b-md">
                <h2 class="m-n"><?php echo $eta['property']; ?></h2>
            </div>
            <div class="row m-t-md" id="boxExtraproperty">
            	<?php
            	foreach ($tpl['extra_arr'] as $v)
            	{
            	    if ($v['type'] == 'property')
            	    {
                    	?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
							<div class="i-checks i-checks2">
                        		<label>
                            		<input type="checkbox" name="extra[]" id="extra_<?php echo $v['id']; ?>" value="<?php echo $v['id']; ?>"<?php echo in_array($v['id'], $tpl['listing_extra_arr']) ? ' checked="checked"' : NULL; ?> class="i-checks"/> <span><?php echo pjSanitize::html($v['name']); ?></span>
                            	</label>
                            </div>
                        </div>
                        <?php
            	    }
            	}
            	if(pjAuth::factory('pjAdminExtras', 'pjActionCreate')->hasAccess())
            	{
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminExtras&amp;action=pjActionIndex&amp;type=property" class="btn btn-primary btn-outline"><i class="fa fa-plus"></i> <?php __('btnAdd');?></a>
                    </div>
                    <?php
            	}
                ?>
            </div>
            <div class="hr-line-dashed"></div>
            
            <div class="m-b-md">
                <h2 class="m-n"><?php echo $eta['community']; ?></h2>
            </div>
            <div class="row m-t-md" id="boxExtracommunity">
                <?php
            	foreach ($tpl['extra_arr'] as $v)
            	{
            	    if ($v['type'] == 'community')
            	    {
                    	?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
							<div class="i-checks i-checks2">
                        		<label>
                            		<input type="checkbox" name="extra[]" id="extra_<?php echo $v['id']; ?>" value="<?php echo $v['id']; ?>"<?php echo in_array($v['id'], $tpl['listing_extra_arr']) ? ' checked="checked"' : NULL; ?> class="i-checks"/> <span><?php echo pjSanitize::html($v['name']); ?></span>
                            	</label>
                            </div>
                        </div>
                        <?php
            	    }
            	}
            	if(pjAuth::factory('pjAdminExtras', 'pjActionCreate')->hasAccess())
            	{
                    ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminExtras&amp;action=pjActionIndex&amp;type=community" class="btn btn-primary btn-outline"><i class="fa fa-plus"></i> <?php __('btnAdd');?></a>
                    </div>
                    <?php
            	}
                ?>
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