<?php
$index = $controller->_get->toString('index');
$front_sys = str_replace(array('"', "'"), array('\"', "\'"), __('front_sys', true, true));

include_once dirname(__FILE__) . '/elements/menu.php';
?>

<div class="container-fluid pjVrContainer">
	<div class="row">
		<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			<form id="frmVrLogin_<?php echo $index; ?>" action="<?php echo PJ_INSTALL_URL;?>index.php?controller=pjBase&amp;action=pjActionLogin" method="post" target="_blank" class="pjVrFormAccess" name="frmPLLogin">
				<input type="hidden" name="login_user" value="1" />
				
				<header class="pjVrFormHead">
					<h2><?php __('front_login_title'); ?></h2>
					<p><?php __('front_login_note'); ?></p>
				</header><!-- /.pjVrFormHead -->

				<div class="form-group">
					<input type="text" name="login_email" id="login_email" placeholder="<?php __('front_login_email'); ?>" data-msg-required="<?php echo $front_sys['log_email'];?>" data-msg-email="<?php echo $front_sys['log_email_inv'];?>" value="" class="form-control required email" />

					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->

				<div class="form-group">
					<input type="password" name="login_password" id="login_password" placeholder="<?php __('front_login_password'); ?>" data-msg-required="<?php echo $front_sys['log_pass'];?>" value="" class="form-control required" autocomplete="off" />
					
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->

				<div class="text-center pjVrFormAccessActions">
					<button type="submit" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary"><?php __('front_login_submit'); ?></button>
					<a  class="pjVrMenuItem" data-hash="Forgot"href="#"><?php __('front_forgot_password');?></a>
				</div><!-- /.text-center pjVrFormAccessActions -->
			</form><!-- /.pjVrFormAccess -->
		</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-12 -->

		<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			<form id="frmVrRegister_<?php echo $index;?>" action="#" method="post" class="pjVrFormAccess" name="frmPLRegister">
				<input type="hidden" name="listing_register" value="1" />
								
				<header class="pjVrFormHead">
					<h2><?php __('front_register_title'); ?></h2>
					<p><?php __('front_register_title_slogan'); ?></p>
				</header><!-- /.pjVrFormHead -->

				<div class="form-group">
					<input type="text" name="name" id="name" placeholder="<?php __('front_register_name'); ?>" value="" class="form-control required" data-msg-required="<?php echo $front_sys['reg_name']?>"/>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->
				
				<div class="form-group">
					<input type="text" name="register_email" id="register_email" placeholder="<?php __('front_register_email'); ?>" value="" class="form-control required email"  data-msg-required="<?php echo $front_sys['reg_email']?>"  data-msg-email="<?php echo $front_sys['reg_email_inv']?>"/>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->

				<div class="form-group">
					<input type="password" name="register_password" id="register_password" placeholder="<?php __('front_register_password'); ?>" value="" class="form-control required" autocomplete="off" data-msg-required="<?php echo $front_sys['reg_pass']?>"/>

					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->

				<div class="form-group">
					<input type="password" name="register_password_repeat" id="register_password_repeat" placeholder="<?php __('front_register_password_repeat'); ?>" value="" class="form-control required" autocomplete="off"  data-msg-required="<?php echo $front_sys['reg_repeat']?>" data-msg-equalTo="<?php echo $front_sys['reg_pass_diff']?>"/>

					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->

				<div class="form-group pjVrFormCaptcha">
					<?php
					if($tpl['option_arr']['o_captcha_type_front'] == 'system')
					{
						?>
						<div class="row">
							<div class="col-lg-3 col-md-4 col-sm-4 col-xs-5">
								<input type="text" name="verification" id="verification" placeholder="<?php __('front_booking_captcha'); ?>" class="form-control required" autocomplete="off" data-msg-required="<?php echo $front_sys['bf_verify']?>" data-msg-remote="<?php __('front_booking_status_ARRAY_4')?>"/>
							</div><!-- /.col-lg-3 col-md-4 col-sm-4 col-xs-5 -->
						
							<div class="col-lg-3 col-md-3 col-sm-4 col-xs-5">
								<img class="img-responsive" id="pjVrCaptchaImage_<?php echo $index; ?>" src="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjFrontJs&amp;action=pjActionCaptcha&amp;rand=<?php echo rand(1, 999999); ?><?php echo $controller->_get->check('session_id') ? '&session_id=' . $controller->_get->toString('session_id') : NULL;?>" alt="CAPTCHA" style="vertical-align: middle; cursor: pointer;" />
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
				</div><!-- /.form-group pjVrFormCaptcha -->

				<div class="text-center pjVrFormAccessActions">
					<button type="submit" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary"><?php __('front_register_submit'); ?></button>
				</div><!-- /.text-center pjVrFormAccessActions -->
				
				<div id="pjVrRegisterMessage_<?php echo $index;?>" class="alert" style="display: none;"></div>
			</form><!-- /.pjVrFormAccess -->
		</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-12 -->
	</div><!-- /.row -->
</div><!-- /.container-fluid pjVrContainer -->	
