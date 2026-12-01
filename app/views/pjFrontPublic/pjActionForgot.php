<?php
$index = $controller->_get->toString('index');
include_once dirname(__FILE__) . '/elements/menu.php';
$front_sys = str_replace(array('"', "'"), array('\"', "\'"), __('front_sys', true, true));
?>
<div class="container-fluid pjVrContainer">
	<div class="row">
		<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
			<form id="frmVrForgot_<?php echo $index;?>" action="#" method="get" class="pjVrFormAccess">
				<input type="hidden" name="forgot_password" value="1" />
				
				<header class="pjVrFormHead">
					<h2><?php __('front_forgot_password_title'); ?></h2>
					<p><?php __('front_forgot_password_note'); ?></p>
				</header><!-- /.pjVrFormHead -->

				<div class="form-group">
					<input type="text" name="email" id="email" placeholder="<?php __('front_login_email'); ?>" data-msg-required="<?php echo $front_sys['log_email'];?>" data-msg-email="<?php echo $front_sys['log_email_inv'];?>" value="<?php echo $controller->_get->check('login_username') ? htmlspecialchars(stripslashes($controller->_get->toString('login_username'))) : NULL; ?>" class="form-control required email" />

					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div><!-- /.form-group -->

				<div class="text-center pjVrFormAccessActions">
					<button type="submit" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary"><?php __('front_btn_send'); ?></button>
					<a class="pjVrMenuItem" data-hash="Add" href="#"><?php __('front_forgot_login');?></a>
				</div><!-- /.text-center pjVrFormAccessActions -->
				
				<div id="pjVrForgotMessage_<?php echo $index;?>" class="alert" style="display: none;"></div>
				
			</form><!-- /.pjVrFormAccess -->
		</div><!-- /.col-lg-6 col-md-6 col-sm-6 col-xs-12 -->

	</div><!-- /.row -->
</div><!-- /.container-fluid pjVrContainer -->	