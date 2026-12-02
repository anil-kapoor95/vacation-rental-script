<?php
if ((int) $tpl['arr']['o_accept_bookings'] === 1)
{
	include_once dirname(__FILE__) . '/urlLanguage.php';

	$post = $controller->_post->raw();
	if ($controller->_get->toString('status') == 1)
	{
	    $post = array();
	}
	if (isset($_SESSION[$controller->defaultSearch]) && !empty($tpl['prefill_dates']))
	{
	    if (!isset($post['date_from']) && isset($_SESSION[$controller->defaultSearch]['date_from']) && !empty($_SESSION[$controller->defaultSearch]['date_from']))
		{
		    $post['date_from'] = date($tpl['option_arr']['o_date_format'], strtotime($_SESSION[$controller->defaultSearch]['date_from']));
		}
		if (!isset($post['date_to']) && isset($_SESSION[$controller->defaultSearch]['date_to']) && !empty($_SESSION[$controller->defaultSearch]['date_to']))
		{
		    $post['date_to'] = date($tpl['option_arr']['o_date_format'], strtotime($_SESSION[$controller->defaultSearch]['date_to']));
		}
	}
	$months = __('months', true);
	$short_months = __('short_months', true);
	ksort($months);
	ksort($short_months);
	$days = __('days', true);
	$short_days = __('short_days', true);

	$week_start = isset($tpl['option_arr']['o_week_start']) && in_array((int) $tpl['option_arr']['o_week_start'], range(0,6)) ? (int) $tpl['option_arr']['o_week_start'] : 0;
	$jqDateFormat = pjUtil::jqDateFormat($tpl['option_arr']['o_date_format']);

	$front_sys = str_replace(array('"', "'"), array('\"', "\'"), __('front_sys', true, true));
	if(!isset($index) && $controller->_get->check('index'))
	{
	    $index = $controller->_get->toString('index');
	}
	?>
	<div class="panel panel-default pjVrProductSection">
		<header class="panel-heading pjVrProductSectionHead">
			<strong><?php __('front_view_booking_form'); ?></strong>
		</header><!-- /.panel-heading pjVrProductSectionHead -->

		<div class="panel-body pjVrProductSectionBody">
			<div class="row">
				<div id="pjVrPaymentForm" class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
					<form action="?controller=pjListings&amp;action=pjActionView<?php echo $QS_LANG; ?>&amp;id=<?php echo $tpl['listing_id']; ?>" method="post" id="frmVrBooking_<?php echo $index;?>" name="frmPLBooking" class="form-horizontal pjVrFormReservation">
					
						<input type="hidden" name="booking_form" value="1" />
						<input type="hidden" name="booking_url" value="<?php echo PJ_INSTALL_FOLDER; ?>index.php?controller=pjListings&amp;action=pjActionSendRequest" />
						<input type="hidden" name="folder" value="<?php echo PJ_INSTALL_FOLDER; ?>" />
						<input type="hidden" name="listing_id" value="<?php echo $tpl['listing_id']; ?>" />
						
						<div class="form-group">
							<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_period');?></label>

							<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
								<div class="input-group pjVrCalendar pjVrGroupCalendar">
									<span class="input-group-addon pjVrCalendarTrigger pjVrCalendarTriggerFrom">
										<i class="fa fa-calendar"></i>
									</span>
									<input type="text" name="date_from" value="<?php echo isset($post['date_from']) ? htmlspecialchars($post['date_from']) : NULL; ?>" data-fday="<?php echo $week_start; ?>" data-dformat="<?php echo $jqDateFormat; ?>" class="form-control pjVrCalendarInput pjVrCalendarInputFrom" placeholder="<?php __('front_booking_from');?>" readonly data-months="<?php echo join(',', $months);?>" data-shortmonths="<?php echo join(',', $short_months);?>" data-day="<?php echo join(',', $days);?>" data-daymin="<?php echo join(',', $short_days);?>" />
										
									<span class="input-group-addon pjVrCalendarTrigger pjVrCalendarTriggerTo">
										<i class="fa fa-calendar"></i>
									</span>
									<input type="text" name="date_to" value="<?php echo isset($post['date_to']) ? htmlspecialchars($post['date_to']) : NULL; ?>" data-fday="<?php echo $week_start; ?>" data-dformat="<?php echo $jqDateFormat; ?>" class="form-control pjVrCalendarInput pjVrCalendarInputTo" placeholder="<?php __('front_booking_to');?>" readonly data-months="<?php echo join(',', $months);?>" data-shortmonths="<?php echo join(',', $short_months);?>" data-day="<?php echo join(',', $days);?>" data-daymin="<?php echo join(',', $short_days);?>" />
								</div><!-- /.input-group pjVrCalendar pjVrGroupCalendar -->
								<input type="hidden" name="period" value="" data-msg-required="<?php echo $front_sys['bf_period'];?>"/>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
						</div><!-- /.form-group -->
						
						<div class="pjVrPriceBox"><?php include dirname(__FILE__) . '/../pjActionGetPrice.php'; ?></div>
						
						<?php
						if (pjVoucherModel::hasActive((int) $tpl['listing_id']))
						{
							$v_post = isset($post['voucher_code']) ? pjVoucherModel::normalize($post['voucher_code']) : '';
							?>
							<div class="form-group pjVrVoucherGroup<?php echo $v_post !== '' ? ' pjVrVchOpen' : ''; ?>"
								data-msg-empty="<?php echo pjSanitize::html(__('front_voucher_err_empty', true)); ?>"
								data-msg-dates="<?php echo pjSanitize::html(__('front_voucher_err_dates', true)); ?>"
								data-msg-invalid="<?php echo pjSanitize::html(__('front_voucher_err_invalid', true)); ?>"
								data-msg-unapplied="<?php echo pjSanitize::html(__('front_voucher_err_unapplied', true)); ?>"
								data-msg-saved="<?php echo pjSanitize::html(__('front_voucher_saved', true)); ?>">
								<div class="col-xs-12">
									<div class="pjVrVch">
										<div class="pjVrVchHead" role="button" tabindex="0" aria-expanded="false">
											<span class="pjVrVchIco"><i class="fa fa-ticket"></i></span>
											<span class="pjVrVchTitle"><strong><?php __('front_voucher_title'); ?></strong><small><?php __('front_voucher_subtitle'); ?></small></span>
											<i class="fa fa-angle-down pjVrVchChev"></i>
										</div>
										<div class="pjVrVchBody">
											<div class="pjVrVoucherEntry">
												<input type="text" id="pjVrVoucherCode_<?php echo $index;?>" class="pjVrVoucherCode" maxlength="50" autocomplete="off" placeholder="<?php __('front_voucher_placeholder'); ?>" aria-label="<?php echo pjSanitize::html(__('front_voucher_label', true)); ?>" value="<?php echo pjSanitize::html($v_post); ?>"/>
												<button type="button" class="pjVrVoucherApply"><?php __('front_voucher_apply'); ?></button>
											</div>
											<div class="pjVrVoucherFeedback" role="alert" aria-live="polite"><?php if ($controller->_get->check('voucher_status')) { ?><?php echo pjVoucherModel::message($controller->_get->toString('voucher_status')); ?><?php } ?></div>
										</div>
										<div class="pjVrVoucherApplied">
											<span class="pjVrVoucherAppliedInfo">
												<span class="pjVrVoucherAppliedCode"></span>
												<span class="pjVrVoucherSaved"></span>
											</span>
											<button type="button" class="pjVrVoucherRemove"><?php __('front_voucher_remove'); ?></button>
										</div>
										<input type="hidden" name="voucher_code" class="pjVrVoucherHidden" value=""/>
									</div>
								</div>
							</div><!-- /.form-group -->
							<?php
						}
						?>
						
						<div class="form-group">
							<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_name'); ?></label>

							<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
								<input type="text" name="name" class="form-control required" value="<?php echo isset($post['name']) ? htmlspecialchars($post['name']) : NULL; ?>" data-msg-required="<?php echo $front_sys['bf_name'];?>"/>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
						</div><!-- /.form-group -->

						<div class="form-group">
							<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_email'); ?></label>

							<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
								<input type="text" name="email" class="form-control required email" value="<?php echo isset($post['email']) ? htmlspecialchars($post['email']) : NULL; ?>" data-msg-required="<?php echo $front_sys['bf_email'];?>" data-msg-email="<?php echo $front_sys['bf_email_inv'];?>"/>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->

						</div><!-- /.form-group -->

						<div class="form-group">
							<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_phone'); ?></label>

							<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
								<input type="text" name="phone" class="form-control" value="<?php echo isset($post['phone']) ? htmlspecialchars($post['phone']) : NULL; ?>"/>
							</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
						</div><!-- /.form-group -->

						<div class="form-group">
							<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_notes'); ?></label>

							<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
								<textarea name="notes" rows="4" class="form-control required" data-msg-required="<?php echo $front_sys['bf_note'];?>" ><?php echo isset($post['notes']) ? htmlspecialchars($post['notes']) : NULL; ?></textarea>
								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
							</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
						</div><!-- /.form-group -->
						<?php 
						if ((int) $tpl['arr']['o_disable_payments'] == 0)
						{ 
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
							<div class="form-group">
								<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_pm'); ?></label>

								<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
									<select name="payment_method" class="form-control required" data-msg-required="<?php echo $front_sys['bf_pm'];?>" >
										<option value=""><?php __('front_booking_pm_empty'); ?></option>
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
    				                        ?><option value="<?php echo $k; ?>"<?php echo isset($post['payment_method']) && $post['payment_method']==$k ? ' selected="selected"' : NULL;?>><?php echo $v; ?></option><?php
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
    				                                ?><option value="<?php echo $k; ?>"<?php echo isset($post['payment_method']) && $post['payment_method']==$k ? ' selected="selected"' : NULL;?>><?php echo $v; ?></option><?php
    				                            }
    				                        }
    				                    }
    				                    if ($haveOnline && $haveOffline)
    				                    {
    				                        ?></optgroup><?php
    				                    }
    									?>
									</select>
									<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
								</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
							</div><!-- /.form-group -->
							
							
							<div class="form-group vrBank" style="display: <?php echo isset($post['payment_method']) && $post['payment_method'] == 'bank' ? 'block' : 'none'; ?>">
								<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_bank'); ?></label>

								<div class="col-lg-5 col-md-5 col-sm-5 col-xs-12">
									<label class="control-label"><?php echo pjSanitize::html($tpl['bank_account']); ?></label>
								</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
							</div><!-- /.form-group -->
							<?php
						} 
						?>

						<div class="form-group pjVrFormGroupCaptcha">
							<label for="" class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label"><?php __('front_booking_captcha'); ?></label>

							<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
								<?php
								if($tpl['option_arr']['o_captcha_type_front'] == 'system')
								{
    								?>
    								<div class="row">
    									<div class="col-lg-3 col-md-4 col-sm-4 col-xs-5">
    										<input type="text" name="verification" id="verification" class="form-control required" autocomplete="off" data-msg-required="<?php echo $front_sys['bf_verify'];?>" data-msg-remote="<?php __('front_booking_status_ARRAY_4')?>"/>
    									</div><!-- /.col-lg-3 col-md-4 col-sm-4 col-xs-5 -->
    
    									<div class="col-lg-3 col-md-3 col-sm-4 col-xs-5">
    										<img id="pjVrCaptchaImage" class="property-captcha" src="<?php echo PJ_INSTALL_FOLDER; ?>index.php?controller=pjFront&amp;action=pjActionCaptcha&amp;rand=<?php echo rand(1, 999999); ?><?php echo isset($tpl['pjVrSessionID']) ? '&session_id=' . $tpl['pjVrSessionID'] : NULL;?>" alt="CAPTCHA" style="vertical-align: middle; cursor: pointer;" />
    									</div><!-- /.col-lg-3 col-md-3 col-sm-4 col-xs-5 -->
    								</div><!-- /.row -->
    								<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
    								<?php
								}else{
								    ?>
        						    <div id="g-recaptcha_<?php echo $index; ?>" class="g-recaptcha" data-sitekey="<?php echo $tpl['option_arr']['o_captcha_site_key_front'] ?>"></div>
        							<input type="hidden" id="recaptcha" name="recaptcha" class="recaptcha required" autocomplete="off" data-msg-required="<?php echo $front_sys['bf_verify']?>" data-msg-remote="<?php __('front_booking_status_ARRAY_4');?>"/>
        							<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
        							<?php
        						}
    							?>
							</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
						</div><!-- /.form-group pjVrFormGroupCaptcha -->

						<div class="form-group pjVrFormActions">
							<div class="col-lg-9 col-lg-offset-3 col-md-9 col-md-offset-3 col-sm-9 col-sm-offset-3 col-xs-12">
								<button type="submit" class="btn btn-default pjVrBtn pjVrBtnPrimary"><?php __('front_booking_submit'); ?></button>
							</div><!-- /.col-lg-9 col-lg-offset-3 col-md-9 col-md-offset-3 col-sm-9 col-sm-offset-3 col-xs-12 -->
						</div><!-- /.form-group pjVrFormActions -->
						<div class="form-group pjVrFormActions">
							<div class="col-lg-9 col-lg-offset-3 col-md-9 col-md-offset-3 col-sm-9 col-sm-offset-3 col-xs-12">
								<?php
								if (isset($tpl['status']))
								{
									$front_bs = __('front_booking_status', true);
									$status = __('status', true);
									$listing_b_dn = __('listing_b_dn', true);
									switch ($tpl['status'])
									{
										case 1:
											?><span class="text-success"><?php echo $front_bs[1]; ?></span><?php
											break;
										case 2:
											?><span class="text-danger"><?php echo $front_bs[2]; ?></span><?php
											break;
										case 3:
											?><span class="text-danger"><?php echo $front_bs[3]; ?></span><?php
											break;
										case 4:
											?><span class="text-danger"><?php echo $front_bs[4]; ?></span><?php
											break;
										case 5:
											?><span class="text-danger"><?php echo $front_bs[5]; ?></span><?php
											break;
										case 6:
											?><span class="text-danger"><?php echo $front_bs[6]; ?></span><?php
											break;
										case 8:
											?><span class="text-danger"><?php echo $front_bs[8]; ?></span><?php
											break;
										case 9:
											?><span class="text-danger"><?php printf($front_bs[9], $tpl['arr']['o_min_booking_lenght'], @$listing_b_dn[$tpl['arr']['o_price_based_on']]); ?></span><?php
											break;
										case 10:
											?><span class="text-danger"><?php printf($front_bs[10], $tpl['arr']['o_max_booking_lenght'], @$listing_b_dn[$tpl['arr']['o_price_based_on']]); ?></span><?php
											break;
										case 7:
											?><span class="text-danger"><?php echo $status[7]; ?></span><?php
											break;
										case 13:
											?><span class="text-danger"><?php echo isset($front_bs[13]) ? $front_bs[13] : ''; ?></span><?php
											break;
										case 12:
											?><span class="text-danger"><?php echo pjVoucherModel::message($controller->_get->check('voucher_status') ? $controller->_get->toString('voucher_status') : 'invalid'); ?></span><?php
											break;
									}
								}
								?>
							</div>
						</div>
					</form><!-- /.form-horizontal pjVrFormReservation -->
					
				</div><!-- /.col-lg-8 col-md-8 col-sm-8 col-xs-12 -->
				<?php
				if (!empty($tpl['arr']['listing_terms']))
				{ 
					?>
					<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
						<div class="well well-sm">
							<h4><?php __('front_view_terms'); ?></h4>
							
							<div class="pre-scrollable pjVrBookingTerms">
								<?php echo stripslashes($tpl['arr']['listing_terms']); ?>
							</div><!-- /.pre-scrollable pjVrBookingTerms -->
						</div><!-- /.well well-sm -->
					</div><!-- /.col-lg-4 col-md-4 col-sm-4 col-xs-12 -->
					<?php
				} 
				?>
			</div><!-- /.row -->
		</div><!-- /.panel-body pjVrProductSectionBody -->
	</div><!-- /.panel panel-default pjVrProductSection -->
	<?php
}
?>