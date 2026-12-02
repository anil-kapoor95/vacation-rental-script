<?php
$months = __('months', true);
ksort($months);
$short_days = __('short_days', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infoAddReservationTitle');?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoAddReservationDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <?php include dirname(__FILE__) . '/../pjAdmin/elements/val_alert.php'; ?>
            <div class="ibox float-e-margins">
                <div class="ibox-content">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionCreate" method="post" id="frmCreateReservation">
                    	<input type="hidden" name="reservation_create" value="1" />
                    	<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
                    	
                        <div id="datePickerOptions" style="display:none;" data-wstart="<?php echo (int) $tpl['option_arr']['o_week_start']; ?>" data-format="<?php echo pjUtil::toBootstrapDate($tpl['option_arr']['o_date_format']); ?>" data-months="<?php echo implode("_", $months);?>" data-days="<?php echo implode("_", $short_days);?>"></div>
                        
                        <div class="row">
                            <div class="col-lg-4 col-sm-12">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblListingProperty');?></label>
                                   
                                    <select name="listing_id" id="listing_id" class="select-item form-control required" data-msg-required="<?php __('pj_field_required');?>">
                                        <option value="">-- <?php __('lblChoose');?> --</option>
                                        <?php
                                        foreach($tpl['listing_arr'] as $k => $v)
                                        {
                                            ?>
                                          	<option value="<?php echo $v['id'];?>"><?php echo pjSanitize::html($v['title']);?> (<?php echo pjSanitize::html($v['listing_refid']);?>)</option>  
                                            <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-2 col-sm-12">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationStatus'); ?></label>
                                    <select class="form-control required" name="status" data-msg-required="<?php __('pj_field_required');?>">
                                        <option value="">-- <?php __('lblChoose'); ?> --</option>
                    					<?php
                    					foreach (__('reservation_statuses', true) as $k => $v)
                    					{
                    					    ?><option value="<?php echo $k; ?>"><?php echo pjSanitize::html($v); ?></option><?php
                    					}
                    					?>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div id="payment-method-wrapper" class="form-group">
                                    <label class="control-label" for="payment_method"><?php __('lblReservationPayment'); ?></label>
                                    <select class="form-control required" name="payment_method" id="payment_method" data-msg-required="<?php __('pj_field_required');?>">
                                        <option value="">-- <?php __('lblChoose'); ?> --</option>
                                    </select>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                        </div>
                        <div class="row">
                            <div class="col-lg-2 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationFrom'); ?></label>
                                    <div class="input-group date datepicker-item">
                                        <input class="form-control required" id="date_from" name="date_from" type="text" readonly="readonly" data-msg-required="<?php __('pj_field_required');?>">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-2 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationTo'); ?></label>
                                    <div class="input-group date datepicker-item">
                                        <input class="form-control required" id="date_to" type="text" name="date_to" readonly="readonly" data-msg-required="<?php __('pj_field_required');?>">
                                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                    </div>
                                    <input type="hidden" name="dates" id="dates" value="0" data-msg-validDates="<?php __('lblReservationDateRangeValidation');?>">
                                    <input type="hidden" name="days" id="days" value="0" data-msg-numDays="<?php __('lblReservationNumDaysValidation');?>">
                                    <input type="hidden" name="rates" id="rates" value="1" data-msg-hasRates="<?php __('lblReservationNoRates');?>">
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                        </div>
                        <!-- /.row -->
                        
                        <?php include dirname(__FILE__) . '/elements/voucher.php'; ?>
                        <div class="hr-line-dashed"></div>
                        
                        <div class="row">
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationAmount'); ?></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="amount" name="amount" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationTax'); ?> <span id="tax-title"></span></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="tax" name="tax" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationSecurity'); ?></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="security" name="security" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationDeposit'); ?> <span id="deposit-title"></span></label>
                                    <div class="input-group">
                                        <input class="form-control required number decimal" maxlength="17" type="text" id="deposit" name="deposit" data-msg-required="<?php __('pj_field_required');?>" data-msg-number="<?php __('pj_field_number');?>">
                                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-lg-4 -->
                        </div>
                        <!-- /.row -->
                        <div class="hr-line-dashed">
                        </div>
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationName'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                        <input class="form-control required" type="text" name="name" maxlength="255" data-msg-required="<?php __('pj_field_required');?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationEmail'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-at"></i></span>
                                        <input class="form-control required email" type="email" name="email" maxlength="255" data-msg-required="<?php __('pj_field_required');?>" data-msg-email="<?php __('pj_invalid_email');?>">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationPhone'); ?></label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-phone"></i></span>
                                        <input class="form-control" type="text" name="phone" maxlength="255" data-msg-required="<?php __('pj_field_required');?>">
                                    </div>
                                </div>
                            </div>
                            <!-- /.col-sm-4 -->
                            <div class="col-sm-8">
                                <div class="form-group">
                                    <label class="control-label"><?php __('lblReservationNotes'); ?></label>
                                    <textarea class="form-control" cols="30" rows="10" name="notes"></textarea>
                                </div>
                                <!-- /.col-lg-6 -->
                            </div>
                            <!-- /.col-lg-4 -->
                        </div>
                        <!-- /.row -->
                        <div class="hr-line-dashed">
                        </div>
                        <div class="clearfix">
                            <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                                <span class="ladda-label"><?php __('btnSave'); ?></span>
                                <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                            </button>
                            <a type="button" class="btn btn-white btn-lg pull-right" href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminReservations&action=pjActionIndex"><?php __('btnCancel'); ?></a>
                        </div>
                        <!-- /.clearfix -->
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.dateRangeValidation = <?php x__encode('lblReservationDateRangeValidation'); ?>;
myLabel.numDaysValidation = <?php x__encode('lblReservationNumDaysValidation'); ?>;
myLabel.noRatesValidation = <?php x__encode('lblReservationNoRates'); ?>;
myLabel.valid_price_msg = <?php x__encode('vr_valid_price_msg'); ?>;
myLabel.choose = <?php x__encode('lblChoose');?>;
</script>