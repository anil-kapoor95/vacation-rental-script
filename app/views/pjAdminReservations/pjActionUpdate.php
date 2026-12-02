<?php
$months = __('months', true);
ksort($months);
$short_days = __('short_days', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoUpdateReservationTitle');?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoUpdateReservationDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <?php include dirname(__FILE__) . '/../pjAdmin/elements/val_alert.php'; ?>
            <div class="ibox float-e-margins">
                <div class="ibox-content">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionUpdate" method="post" id="frmUpdateReservation">
                    	<input type="hidden" name="reservation_update" value="1" />
                    	<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
                		<input type="hidden" name="id" value="<?php echo $tpl['arr']['id']; ?>" />
                		<input type="hidden" name="uuid" value="<?php echo $tpl['arr']['uuid']; ?>" />
                		<div id="datePickerOptions" style="display:none;" data-wstart="<?php echo (int) $tpl['option_arr']['o_week_start']; ?>" data-format="<?php echo pjUtil::toBootstrapDate($tpl['option_arr']['o_date_format']); ?>" data-months="<?php echo implode("_", $months);?>" data-days="<?php echo implode("_", $short_days);?>"></div>
                        <div class="row">
                            <div class="col-lg-9">
                                <div class="row">
                                    <div class="col-lg-5 col-sm-12">
                                        <div class="form-group">
                                            <label class="control-label"><?php __('lblListingProperty');?></label>
                                           
                                            <select name="listing_id" id="listing_id" class="select-item form-control required" data-msg-required="<?php __('pj_field_required');?>">
                                                <option value="">-- <?php __('lblChoose');?> --</option>
                                                <?php
                                                foreach($tpl['listing_arr'] as $k => $v)
                                                {
                                                    ?>
                                                  	<option value="<?php echo $v['id'];?>"<?php echo $tpl['arr']['listing_id'] == $v['id'] ? ' selected="selected"' : NULL;?>><?php echo pjSanitize::html($v['title']);?> (<?php echo pjSanitize::html($v['listing_refid']);?>)</option>  
                                                    <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- /.col-lg-4 -->
                                    <div class="col-lg-3 col-sm-12">
                                        <div class="form-group">
                                            <label class="control-label"><?php __('lblReservationStatus'); ?></label>
                                            <select class="form-control required" name="status" data-msg-required="<?php __('pj_field_required');?>">
                                                <option value="">-- <?php __('lblChoose'); ?> --</option>
                            					<?php
                            					foreach (__('reservation_statuses', true) as $k => $v)
                            					{
                            					    ?><option value="<?php echo $k; ?>"<?php echo $tpl['arr']['status'] == $k ? ' selected="selected"' : NULL;?>><?php echo pjSanitize::html($v); ?></option><?php
                            					}
                            					?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- /.col-lg-4 -->
                                    <div class="col-lg-4 col-sm-6">
                                        <div id="payment-method-wrapper" class="form-group">
                                            <?php
                                            $plugins_payment_methods = pjObject::getPlugin('pjPayments') !== NULL? pjPayments::getPaymentMethods(): array();
                                            $haveOnline = $haveOffline = false;
                                            foreach ($tpl['payment_titles'] as $k => $v)
                                            {
                                                if( $k != 'cash' && $k != 'bank' )
                                                {
                                                    if( (int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
                                                    {
                                                        $haveOnline = true;
                                                        break;
                                                    }
                                                }
                                            }
                                            foreach ($tpl['payment_titles'] as $k => $v)
                                            {
                                                if( $k == 'cash' || $k == 'bank' )
                                                {
                                                    if( (int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
                                                    {
                                                        $haveOffline = true;
                                                        break;
                                                    }
                                                }
                                            }
                                            ?>
                                            <label class="control-label" for="payment_method"><?php __('lblReservationPayment'); ?></label>
                                            
                                            <select name="payment_method" id="payment_method" class="form-control<?php echo (int)$tpl['property']['o_accept_bookings'] == 1 ? ' required' : NULL;?>" data-msg-required="<?php __('pj_field_required', false, true);?>">
                                            	<option value="">-- <?php __('lblChoose'); ?>--</option>
                                            	<?php
                                            	if ($haveOnline && $haveOffline)
                                            	{
                                            	    ?><optgroup label="<?php __('script_online_payment_gateway', false, true); ?>"><?php
                                                }
                                                foreach ($tpl['payment_titles'] as $k => $v)
                                                {
                                                    if($k == 'cash' || $k == 'bank' ){
                                                        continue;
                                                    }
                                                    if (array_key_exists($k, $plugins_payment_methods))
                                                    {
                                                        if(!isset($tpl['payment_option_arr'][$k]['is_active']) || (isset($tpl['payment_option_arr']) && $tpl['payment_option_arr'][$k]['is_active'] == 0) )
                                                        {
                                                            continue;
                                                        }
                                                    }
                                                    ?><option value="<?php echo $k; ?>"<?php echo $tpl['arr']['payment_method'] == $k ? ' selected="selected"' : NULL;?>><?php echo $v; ?></option><?php
                                                }
                                                if ($haveOnline && $haveOffline)
                                                {
                                                    ?>
                                                	</optgroup>
                                                	<optgroup label="<?php __('script_offline_payment', false, true); ?>">
                                                	<?php 
                                                }
                                                foreach ($tpl['payment_titles'] as $k => $v)
                                                {
                                                    if( $k == 'cash' || $k == 'bank' )
                                                    {
                                                        if( (int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
                                                        {
                                                            ?><option value="<?php echo $k; ?>"<?php echo $tpl['arr']['payment_method'] == $k ? ' selected="selected"' : NULL;?>><?php echo $v; ?></option><?php
                                                        }
                                                    }
                                                }
                                                if ($haveOnline && $haveOffline)
                                                {
                                                    ?></optgroup><?php
                                                }
                                            	?>
                                            </select>
                                        </div>
                                    </div>
                                    <!-- /.col-lg-4 -->
                                </div>

                                <div class="row">
                                    <div class="col-lg-3 col-sm-6">
                                        <div class="form-group">
                                            <label class="control-label"><?php __('lblReservationFrom'); ?></label>
                                            <div class="input-group date datepicker-item">
                                                <input class="form-control required" id="date_from" name="date_from" value="<?php echo date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['date_from']));?>" type="text" readonly="readonly" data-msg-required="<?php __('pj_field_required');?>">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /.col-lg-4 -->
                                    <div class="col-lg-3 col-sm-6">
                                        <div class="form-group">
                                            <label class="control-label"><?php __('lblReservationTo'); ?></label>
                                            <div class="input-group date datepicker-item">
                                                <input class="form-control required" id="date_to" value="<?php echo date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['date_to']));?>" type="text" name="date_to" readonly="readonly" data-msg-required="<?php __('pj_field_required');?>">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                            <input type="hidden" name="dates" id="dates" value="1" data-msg-validDates="<?php __('lblReservationDateRangeValidation');?>">
                                            <input type="hidden" name="days" id="days" value="1" data-msg-numDays="<?php __('lblReservationNumDaysValidation');?>">
                                            <input type="hidden" name="rates" id="rates" value="1" data-msg-hasRates="<?php __('lblReservationNoRates');?>">
                                        </div>
                                    </div>
                                    <!-- /.col-lg-4 -->
                                </div>
                            </div>

                            <div class="col-lg-3">
                                <div class="m-b-sm">
                                    <label class="control-label"><?php __('lblReservationCreated'); ?></label>

                                    <div class="m-b-xs"><?php echo date($tpl['option_arr']['o_date_format'] . ', ' . $tpl['option_arr']['o_time_format'], strtotime($tpl['arr']['created']));?></div>
                                </div>
                                
                                <div class="m-b-sm">
                                    <label class="control-label"><?php __('res_uuid'); ?></label>

                                    <div class="m-b-xs pjVrReservationUuid"><?php echo pjSanitize::html($tpl['arr']['uuid']);?></div>
                                </div>

                                <div class="m-b-sm">
                                    <label class="control-label"><?php __('lblIp'); ?></label>

                                    <div class="m-b-xs'"><?php echo pjSanitize::html($tpl['arr']['ip']); ?></div>
                                </div>

                                <div class="edit-reservation-actions">
                                    <button type="button" class="btn btn-primary btn-outline btn-block reminder-email" data-id="<?php echo $tpl['arr']['id'];?>"><i class="fa fa-envelope"></i> <?php __('btnSendEmailNotification');?></button>
                                    <button type="button" class="btn btn-primary btn-outline btn-block reminder-sms" data-id="<?php echo $tpl['arr']['id'];?>"><i class="fa fa-phone"></i> <?php __('btnSendSMSNotification');?></button>
                                </div>
                            </div>
                        </div>

                        <?php include dirname(__FILE__) . '/elements/voucher.php'; ?>
                        <div class="hr-line-dashed"> </div>

                        <div class="row">
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationAmount'); ?></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="amount" name="amount" value="<?php echo pjSanitize::html($tpl['arr']['amount']);?>" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationTax'); ?> <span id="tax-title"></span></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="tax" name="tax" value="<?php echo pjSanitize::html($tpl['arr']['tax']);?>" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationSecurity'); ?></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="security" name="security" value="<?php echo pjSanitize::html($tpl['arr']['security']);?>" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationDeposit'); ?> <span id="deposit-title"></span></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="deposit" name="deposit" value="<?php echo pjSanitize::html($tpl['arr']['deposit']);?>" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                        </div>

                        <div class="hr-line-dashed"> </div>

                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationName'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                        <input class="form-control required" type="text" name="name" value="<?php echo pjSanitize::html($tpl['arr']['name']);?>" maxlength="255" data-msg-required="<?php __('pj_field_required');?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationEmail'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-at"></i></span>
                                        <input class="form-control required email" type="email" name="email" value="<?php echo pjSanitize::html($tpl['arr']['email']);?>" maxlength="255" data-msg-required="<?php __('pj_field_required');?>" data-msg-email="<?php __('pj_invalid_email');?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationPhone'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                                        <input class="form-control" type="text" name="phone"value="<?php echo pjSanitize::html($tpl['arr']['phone']);?>" maxlength="255" data-msg-required="<?php __('pj_field_required');?>">
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-sm-4 -->
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationNotes'); ?></label>
                                    <textarea class="form-control" cols="30" rows="10" name="notes"><?php echo pjSanitize::html($tpl['arr']['notes']);?></textarea>
                                </div>
                                <!-- /.col-lg-6 -->
                            </div>
                            <!-- /.col-lg-4 -->
                        </div>

                        <div class="hr-line-dashed"> </div>

                        <div class="clearfix">
                            <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                                <span class="ladda-label"><?php __('btnSave'); ?></span>
                                <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                            </button>
                            <a type="button" class="btn btn-white btn-lg pull-right" href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&action=pjActionIndex"><?php __('btnCancel'); ?></a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmEmailModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  	<div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content">
		      <div class="modal-header">
		        	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		        	<h4 class="modal-title"><?php __('vr_email_confirmation'); ?></h4>
		      </div>
		      <div id="emailContentWrapper" class="modal-body"></div>
		      <div class="modal-footer">
		        	<button type="button" class="btn btn-default" data-dismiss="modal"><?php __('btnCancel');?></button>
		        	<button id="btnSendEmailConfirm" type="button" class="btn btn-primary"><?php __('btnSend');?></button>
		      </div>
	    </div><!-- /.modal-content -->
  	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div class="modal fade" id="confirmSmsModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  	<div class="modal-dialog modal-lg" role="document">
	    <div class="modal-content">
		      <div class="modal-header">
		        	<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
		        	<h4 class="modal-title"><?php __('vr_sms_confirmation'); ?></h4>
		      </div>
		      <div id="smsContentWrapper" class="modal-body"></div>
		      <div class="modal-footer">
		        	<button type="button" class="btn btn-default" data-dismiss="modal"><?php __('btnCancel');?></button>
		        	<button id="btnSendSmsConfirm" type="button" class="btn btn-primary"><?php __('btnSend');?></button>
		      </div>
	    </div><!-- /.modal-content -->
  	</div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.dateRangeValidation = <?php x__encode('lblReservationDateRangeValidation'); ?>;
myLabel.numDaysValidation = <?php x__encode('lblReservationNumDaysValidation'); ?>;
myLabel.noRatesValidation = <?php x__encode('lblReservationNoRates'); ?>;
myLabel.valid_price_msg = <?php x__encode('vr_valid_price_msg'); ?>;
myLabel.choose = <?php x__encode('lblChoose');?>;
</script>