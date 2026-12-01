<div id="contact" class="tab-pane<?php echo $active_tab == 'contact' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
        	<?php
        	if(!empty($tpl['listing_arr']))
        	{
        	    ?>
                <div class="form-group">
                    <div class="input-group">
                        <select class="form-control" id="from_contact_id" name="from_contact_id">
                            <option value="">-- <?php __('lblCopyContactFrom');?> --</option>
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
                        	<a href="#" class="copy-contact"><i class="fa fa-copy"></i><?php __('btnCopy');?> </a>
                        </span>
                    </div>
                </div>
                <?php
            }
        	?>
        	
            <div class="alert alert-info">
                <?php __('infoListingContactBody');?>
            </div>
            
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label class="control-label" for="show_contact"><?php __('lblListingContactShow'); ?></label>
                        <div class="clearfix">
                            <div class="switch onoffswitch-data pull-left">
                                <div class="onoffswitch">
                                    <input class="onoffswitch-checkbox" id="contact_show" type="checkbox" name="contact_show"<?php echo $tpl['arr']['contact_show'] == 1 ? ' checked="checked"' : NULL;?>>
                                    <label class="onoffswitch-label" for="contact_show">
                                    <span class="onoffswitch-inner" data-on="<?php __('lblYes');?>" data-off="<?php __('lblNo');?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="hr-line-dashed">
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="personal_title"><?php __('lblListingTitle'); ?></label>
                        <select name="personal_title" id="personal_title" class="form-control">
                			<option value="">-- <?php __('lblChoose'); ?> --</option>
                    		<?php
                    		foreach (__('personal_titles', true) as $k => $v)
                    		{
                    			if (isset($tpl['arr']['personal_title']) && $tpl['arr']['personal_title'] == $k)
                    			{
                    				?><option value="<?php echo $k; ?>" selected="selected"><?php echo stripslashes($v); ?></option><?php
                    			} else {
                    				?><option value="<?php echo $k; ?>"><?php echo stripslashes($v); ?></option><?php
                    			}
                    		}
                    		?>
                		</select>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="personal_fname"><?php __('lblListingFirstName'); ?></label>
                       <input type="text" name="personal_fname" id="personal_fname" maxlength="255" value="<?php echo pjSanitize::html($tpl['arr']['personal_fname']); ?>" class="form-control" />
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="personal_lname"><?php __('lblListingLastName'); ?></label>
                        <input type="text" name="personal_lname" id="personal_lname" maxlength="255" value="<?php echo pjSanitize::html($tpl['arr']['personal_lname']); ?>" class="form-control" />
                    </div>
                </div>
         
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="contact_phone"><?php __('lblListingPhone'); ?></label>
                        <div class="input-group">
                            <input type="text" name="contact_phone" id="contact_phone" maxlength="255" class="form-control" placeholder="(123) 456-7890" value="<?php echo pjSanitize::html($tpl['arr']['contact_phone']); ?>" />
                            <span class="input-group-addon">
                            <i class="fa fa-phone"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="contact_mobile"><?php __('lblListingMobile'); ?></label>
                        <div class="input-group">
                            <input type="text" name="contact_mobile" id="contact_mobile" maxlength="255" class="form-control" placeholder="(123) 456-7890" value="<?php echo pjSanitize::html($tpl['arr']['contact_mobile']); ?>" />
                            <span class="input-group-addon">
                            <i class="fa fa-mobile-phone"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="contact_email"><?php __('lblListingEmail'); ?></label>
                        <div class="input-group">
                            <input type="text" name="contact_email" id="contact_email" maxlength="255" class="form-control" placeholder="info@domain.com" value="<?php echo pjSanitize::html($tpl['arr']['contact_email']); ?>" data-msg-email="<?php __('pj_invalid_email');?>"/>
                            <span class="input-group-addon">
                            <i class="fa fa-at"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="contact_fax"><?php __('lblListingFax'); ?></label>
                        <div class="input-group">
                            <input type="text" name="contact_fax" id="contact_fax" maxlength="255" class="form-control" placeholder="(123) 456-7890" value="<?php echo pjSanitize::html($tpl['arr']['contact_fax']); ?>" />
                            <span class="input-group-addon">
                            <i class="fa fa-fax"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="contact_url"><?php __('lblListingUrl'); ?></label>
                        <div class="input-group">
                            <input type="text" name="contact_url" id="contact_url" maxlength="255" class="form-control url" placeholder="http://www.domain.com" value="<?php echo pjSanitize::html($tpl['arr']['contact_url']); ?>" data-msg-url="<?php __('pj_invalid_url');?>"/>
                            <span class="input-group-addon">
                            <i class="fa fa-globe"></i>
                            </span>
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
