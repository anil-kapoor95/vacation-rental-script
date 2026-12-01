<?php
/**
 * Theme 11 - Forgot password page. Same card as the Login / Create an Account page.
 * Form id, field names and validation attributes are unchanged. Included from templates/default/pjActionForgot.php.
 */
require_once PJ_CONFIG_PATH . 'theme11.inc.php';
?>
<div class="t11a-stage">
	<div class="t11a-card">
		<div class="t11a-avatar"><?php echo t11_icon('lock'); ?></div>
		<form id="frmVrForgot_<?php echo $index;?>" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="get" class="pjVrFormAccess t11a-form on" data-toggle="validator" role="form">
			<input type="hidden" name="controller" value="pjListings" />
			<input type="hidden" name="action" value="pjActionForgot" />
			<input type="hidden" name="forgot_password" value="1" />
			<?php if ($controller->_get->check('iframe')) { ?><input type="hidden" name="iframe" value="" /><?php } ?>
			<header class="t11a-head">
				<h2><?php __('front_forgot_password_title'); ?></h2>
				<p><?php __('front_forgot_password_note'); ?></p>
			</header>
					<?php
					if ($controller->_get->check('err'))
					{
						$forgot_error = __('forgot_error', true);
						if($controller->_get->toString('err') != '9999')
						{
						    ?><div class="alert alert-danger" role="alert"><?php echo $forgot_error[$controller->_get->toString('err')]?></div><?php
						}else{
						    ?><div class="alert alert-success" role="alert"><?php echo $forgot_error[$controller->_get->toString('err')]?></div><?php
						}
					} 
					?>
					<div class="form-group t11a-field">
				<?php echo t11_icon('mail'); ?>
						<input type="text" name="email" id="email" placeholder="<?php __('front_login_email'); ?>" data-msg-required="<?php echo $front_sys['log_email'];?>" data-msg-email="<?php echo $front_sys['log_email_inv'];?>" value="<?php echo $controller->_get->check('login_username') ? htmlspecialchars(stripslashes($controller->_get->toString('login_username'))) : NULL; ?>" class="form-control required email" />

						<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					</div><!-- /.form-group -->

			<button type="submit" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary t11a-btn"><?php __('front_btn_send'); ?></button>
			<a class="t11a-link" href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjListings&amp;action=pjActionAdd"><?php __('front_forgot_login');?></a>
		</form>
	</div>
</div>
