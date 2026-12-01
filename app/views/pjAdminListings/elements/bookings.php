<div id="bookings" class="tab-pane<?php echo $active_tab == 'bookings' ? ' active' : NULL;?>">
	
    <div class="panel-body">
        <div class="panel-body-inner">
            <?php
        	if(!empty($tpl['listing_arr']))
        	{
        	    ?>
                <div class="form-group">
                    <div class="input-group">
                        <select class="form-control" id="from_booking_id" name="from_booking_id">
                            <option value="">-- <?php __('lblCopyBookingOptionsFrom');?> --</option>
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
                        	<a href="#" class="copy-booking-options"><i class="fa fa-copy"></i><?php __('btnCopy');?> </a>
                        </span>
                    </div>
                </div>
                <div class="hr-line-dashed"> </div> 
                <?php
            }
        	?>
        	<div class="form-horizontal">
                <div class="form-group">
                    <label class="col-sm-3 control-label" for="o_accept_bookings"><?php __('lblListingAcceptBookings'); ?></label>
                    <div class="col-lg-5 col-sm-7">
                        <div class="clearfix">
                            <div class="switch onoffswitch-data pull-left">
                                <div class="onoffswitch">
                                    <input class="onoffswitch-checkbox" id="o_accept_bookings" type="checkbox" name="o_accept_bookings"<?php echo @$tpl['arr']["o_accept_bookings"] == 1 ? ' checked="checked"' : NULL; ?>>
                                    <label class="onoffswitch-label" for="o_accept_bookings">
                                    <span class="onoffswitch-inner" data-on="<?php __('lblYes')?>" data-off="<?php __('lblNo')?>"></span>
                                    <span class="onoffswitch-switch"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <small class="help-block m-b-none"><?php __('lblListingAcceptBookingsText'); ?></small>
                    </div>
                </div>
                
                <div data-booking-options="1">
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="o_disable_payments"><?php __('lblListingBookItNow'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="clearfix">
                                <div class="switch onoffswitch-data pull-left">
                                    <div class="onoffswitch">
                                        <input class="onoffswitch-checkbox" id="o_disable_payments" type="checkbox" name="o_disable_payments"<?php echo @$tpl['arr']["o_disable_payments"] == 1 ? 'checked="checked"' : NULL; ?>>
                                        <label class="onoffswitch-label" for="o_disable_payments">
                                        <span class="onoffswitch-inner" data-on="<?php __('lblYes')?>" data-off="<?php __('lblNo')?>"></span>
                                        <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingBookItNowText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingMinimumBookingLength'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input class="form-control digits smallint" type="text" value="<?php echo @$tpl['arr']["o_min_booking_lenght"]; ?>" name="o_min_booking_lenght" maxlength="5" data-msg-digits="<?php __('plugin_base_digits_validation');?>">
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingMinimumBookingLengthText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingMaximumBookingLength'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input class="form-control  digits smallint" type="text" value="<?php echo @$tpl['arr']["o_max_booking_lenght"]; ?>" name="o_max_booking_lenght" maxlength="5"  data-msg-digits="<?php __('plugin_base_digits_validation');?>">
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingMaximumBookingLengthText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label" for="o_book_pending"><?php __('lblListingBookPending'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="clearfix">
                                <div class="switch onoffswitch-data pull-left">
                                    <div class="onoffswitch">
                                        <input class="onoffswitch-checkbox" id="o_book_pending" type="checkbox" name="o_book_pending"<?php echo @$tpl['arr']["o_book_pending"] == 1 ? ' checked="checked"' : NULL; ?>>
                                        <label class="onoffswitch-label" for="o_book_pending">
                                        <span class="onoffswitch-inner" data-on="<?php __('lblYes')?>" data-off="<?php __('lblNo')?>"></span>
                                        <span class="onoffswitch-switch"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingBookPendingText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingDefaultStatusIfPaid'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <select name="o_default_status_if_paid" class="form-control">
                    				<?php
                    				foreach (__('listing_b_statuses', true) as $k => $v)
                    				{
                    					if (isset($tpl['arr']['o_default_status_if_paid']) && $tpl['arr']['o_default_status_if_paid'] == $k)
                    					{
                    						?><option value="<?php echo $k; ?>" selected="selected"><?php echo $v; ?></option><?php
                    					} else {
                    						?><option value="<?php echo $k; ?>"><?php echo $v; ?></option><?php
                    					}
                    				}
                    				?>
                    				</select>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingDefaultStatusIfPaidText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingDefaultStatusIfNotPaid'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <select name="o_default_status_if_not_paid" class="form-control">
                    				<?php
                    				foreach (__('listing_b_statuses', true) as $k => $v)
                    				{
                    					if (isset($tpl['arr']['o_default_status_if_not_paid']) && $tpl['arr']['o_default_status_if_not_paid'] == $k)
                    					{
                    						?><option value="<?php echo $k; ?>" selected="selected"><?php echo $v; ?></option><?php
                    					} else {
                    						?><option value="<?php echo $k; ?>"><?php echo $v; ?></option><?php
                    					}
                    				}
                    				?>
                    				</select>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingDefaultStatusIfNotPaidText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingCalculatePriceBasedOnNumber'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <select name="o_price_based_on" class="form-control">
                    				<?php
                    				foreach (__('listing_b_dn', true) as $k => $v)
                    				{
                    					?><option value="<?php echo $k; ?>"<?php echo @$tpl['arr']["o_price_based_on"] == $k ? ' selected="selected"' : NULL; ?>><?php echo $v; ?></option><?php
                    				}
                    				?>
                    				</select>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingCalculatePriceBasedOnNumberText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingDepositPayment'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                	<div class="input-group">
                                        <input class="form-control number decimal" type="text" name="o_deposit_payment" value="<?php echo @$tpl['arr']["o_deposit_payment"]; ?>" maxlength="6" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingDepositPaymentText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingSecurityPayment'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="input-group">
                                        <input class="form-control number decimal" type="text" name="o_security_payment" value="<?php echo @$tpl['arr']["o_security_payment"]; ?>" maxlength="17" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingSecurityPaymentText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingTaxPayment'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input class="form-control number decimal" type="text" value="<?php echo @$tpl['arr']["o_tax_payment"]; ?>" name="o_tax_payment" maxlength="17" data-msg-number="<?php __('pj_field_number');?>">
                                </div>
                                <div class="col-sm-6">
                                    <select name="o_tax_type" class="form-control">
                    				<?php
                    				foreach (__('listing_b_tax_type', true) as $k => $v)
                    				{
                    					?><option value="<?php echo $k; ?>"<?php echo @$tpl['arr']["o_tax_type"] == $k ? ' selected="selected"' : NULL; ?>><?php echo $v; ?></option><?php
                    				}
                    				?>
                    				</select>
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingTaxPaymentText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingRequireAllWithinDays'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <div class="row">
                                <div class="col-sm-6">
                                    <input class="form-control digits smallint" type="text" value="<?php echo @$tpl['arr']["o_require_all_within_days"]; ?>" name="o_require_all_within_days" maxlength="5"  data-msg-digits="<?php __('plugin_base_digits_validation');?>">
                                </div>
                            </div>
                            <small class="help-block m-b-none"><?php __('lblListingRequireAllWithinDaysText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingThankyouPage'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <input class="form-control" type="text" value="<?php echo @$tpl['arr']["o_thankyou_page"]; ?>" maxlength="255" name="o_thankyou_page">
                            <small class="help-block m-b-none"><?php __('lblListingThankyouPageText'); ?></small>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingCancelPage'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                            <input class="form-control" type="text" value="<?php echo @$tpl['arr']["o_cancel_page"]; ?>" maxlength="255" name="o_cancel_page">
                            <small class="help-block m-b-none"><?php __('lblListingCancelPageText'); ?></small>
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
			</div><!-- /.form-horizontal -->
        </div><!-- /.panel-body-inner -->
    </div><!-- /.panel-body -->
</div>