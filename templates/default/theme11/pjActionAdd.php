<?php
/**
 * Theme 11 - Login / Create an Account page.
 * One card with a Login / Create an Account switch. Form ids, field names, validation attributes and the captcha
 * markup are the same as in the default template, so the shared pjListings.js validation keeps working.
 * It is included from templates/default/pjActionAdd.php, so $index, $front_sys, $controller and $tpl are in scope.
 */
require_once PJ_CONFIG_PATH . 'theme11.inc.php';
$open_reg = ($controller->_get->check('err') || $controller->_get->check('listing_register'));
?>
<div class="t11a-stage">
	<div class="t11a-card">
		<div class="t11a-avatar"><?php echo t11_icon('user'); ?></div>
		<div class="t11a-seg" role="tablist">
			<button type="button" role="tab" class="t11a-tab<?php echo $open_reg ? '' : ' on'; ?>" data-t11a-tab="login" aria-selected="<?php echo $open_reg ? 'false' : 'true'; ?>"><?php echo t11_icon('login'); ?><span><?php __('front_login_submit'); ?></span></button>
			<button type="button" role="tab" class="t11a-tab<?php echo $open_reg ? ' on' : ''; ?>" data-t11a-tab="register" aria-selected="<?php echo $open_reg ? 'true' : 'false'; ?>"><?php echo t11_icon('userplus'); ?><span><?php __('front_register_title'); ?></span></button>
		</div>

		<form id="frmVrLogin_<?php echo $index; ?>" action="<?php echo PJ_INSTALL_URL;?>index.php?controller=pjBase&amp;action=pjActionLogin" method="post" target="_blank" data-toggle="validator" role="form" class="pjVrFormAccess t11a-form<?php echo $open_reg ? '' : ' on'; ?>" data-t11a-pane="login" name="frmPLLogin">
			<input type="hidden" name="login_user" value="1" />
			<?php if ($controller->_get->check('iframe')) { ?><input type="hidden" name="iframe" value="" /><?php } ?>
			<header class="t11a-head">
				<h2><?php __('front_login_title'); ?></h2>
				<p><?php __('front_login_note'); ?></p>
			</header>

			<div class="form-group t11a-field">
				<?php echo t11_icon('mail'); ?>
				<input type="text" name="login_email" id="login_email" placeholder="<?php __('front_login_email'); ?>" data-msg-required="<?php echo $front_sys['log_email'];?>" data-msg-email="<?php echo $front_sys['log_email_inv'];?>" value="<?php echo $controller->_get->check('login_email') ? htmlspecialchars(stripslashes($controller->_get->toString('login_username'))) : NULL; ?>" class="form-control required email" />
				<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
			</div>

			<div class="form-group t11a-field">
				<?php echo t11_icon('lock'); ?>
				<button type="button" class="t11a-eye" aria-label="<?php echo htmlspecialchars(t11_label('t11_show_password')); ?>"><?php echo t11_icon('eye'); ?></button>
				<input type="password" name="login_password" id="login_password" placeholder="<?php __('front_login_password'); ?>" data-msg-required="<?php echo $front_sys['log_pass'];?>" value="<?php echo $controller->_get->check('login_password') ? htmlspecialchars(stripslashes($controller->_get->toString('login_password'))) : NULL; ?>" class="form-control required" autocomplete="off" />
				<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
			</div>

			<button type="submit" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary t11a-btn"><?php __('front_login_submit'); ?></button>
			<a class="t11a-link" href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjListings&amp;action=pjActionForgot"><?php __('front_forgot_password'); ?></a>
			<p class="t11a-switch"><?php echo htmlspecialchars(t11_label('t11_no_account')); ?> <a href="#" data-t11a-go="register"><?php __('front_register_title'); ?></a></p>
		</form>

		<form id="frmVrRegister_<?php echo $index; ?>" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>" method="get" class="pjVrFormAccess t11a-form<?php echo $open_reg ? ' on' : ''; ?>" data-toggle="validator" role="form" data-t11a-pane="register" name="frmPLRegister">
			<input type="hidden" name="controller" value="pjListings" />
			<input type="hidden" name="action" value="pjActionAdd" />
			<input type="hidden" name="listing_register" value="1" />
			<?php if ($controller->_get->check('iframe')) { ?><input type="hidden" name="iframe" value="" /><?php } ?>
			<header class="t11a-head">
				<h2><?php __('front_register_title'); ?></h2>
				<p><?php __('front_register_title_slogan'); ?></p>
			</header>
			<?php
			if ($controller->_get->check('err'))
			{
				$status = __('status', true);
				switch ($controller->_get->toString('err'))
				{
					case 9999:
						?><div class="alert alert-success"><?php echo $status[9999]; ?></div><?php
						break;
					case 9998:
						?><div class="alert alert-success"><?php echo $status[9998]; ?></div><?php
						break;
					default:
						?><div class="alert alert-danger"><?php echo @$status[$controller->_get->toString('err')]; ?></div><?php
				}
			}
			?>
			<div class="form-group t11a-field">
				<?php echo t11_icon('user'); ?>
				<input type="text" name="name" id="name" placeholder="<?php __('front_register_name'); ?>" value="<?php echo $controller->_get->check('name') ? htmlspecialchars(stripslashes($controller->_get->toString('name'))) : NULL; ?>" class="form-control required" data-msg-required="<?php echo $front_sys['reg_name']?>"/>
				<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
			</div>
			<div class="form-group t11a-field">
				<?php echo t11_icon('mail'); ?>
				<input type="text" name="register_email" id="register_email" placeholder="<?php __('front_register_email'); ?>" value="<?php echo $controller->_get->check('register_email') ? htmlspecialchars(stripslashes($controller->_get->toString('register_email'))) : NULL; ?>" class="form-control required email" data-msg-required="<?php echo $front_sys['reg_email']?>" data-msg-email="<?php echo $front_sys['reg_email_inv']?>"/>
				<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
			</div>
			<div class="t11a-two">
				<div class="form-group t11a-field">
					<?php echo t11_icon('lock'); ?>
					<input type="password" name="register_password" id="register_password" placeholder="<?php __('front_register_password'); ?>" value="<?php echo $controller->_get->check('register_password') ? htmlspecialchars(stripslashes($controller->_get->toString('register_password'))) : NULL; ?>" class="form-control required" autocomplete="off" data-msg-required="<?php echo $front_sys['reg_pass']?>"/>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div>
				<div class="form-group t11a-field">
					<?php echo t11_icon('lock'); ?>
					<input type="password" name="register_password_repeat" id="register_password_repeat" placeholder="<?php __('front_register_password_repeat'); ?>" value="<?php echo $controller->_get->check('register_password_repeat') ? htmlspecialchars(stripslashes($controller->_get->toString('register_password_repeat'))) : NULL; ?>" class="form-control required" autocomplete="off" data-msg-required="<?php echo $front_sys['reg_repeat']?>" data-msg-equalTo="<?php echo $front_sys['reg_pass_diff']?>"/>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
				</div>
			</div>

			<div class="form-group pjVrFormCaptcha t11a-cap">
				<?php
				if ($tpl['option_arr']['o_captcha_type_front'] == 'system')
				{
					?>
					<div class="row">
						<div class="col-xs-6">
							<input type="text" name="verification" id="verification" placeholder="<?php __('front_booking_captcha'); ?>" class="form-control required" autocomplete="off" data-msg-required="<?php echo $front_sys['bf_verify']?>" data-msg-remote="<?php __('front_booking_status_ARRAY_4')?>"/>
						</div>
						<div class="col-xs-6">
							<img class="img-responsive" id="pjVrCaptchaImage" src="<?php echo PJ_INSTALL_FOLDER; ?>index.php?controller=pjFront&amp;action=pjActionCaptcha&amp;rand=<?php echo rand(1, 999999); ?><?php echo isset($tpl['pjVrSessionID']) ? '&session_id=' . $tpl['pjVrSessionID'] : NULL;?>" alt="CAPTCHA" style="vertical-align: middle; cursor: pointer;" />
						</div>
					</div>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					<?php
				} else {
					?>
					<div id="g-recaptcha_<?php echo $index; ?>" class="g-recaptcha" data-sitekey="<?php echo $tpl['option_arr']['o_captcha_site_key_front'] ?>"></div>
					<input type="hidden" id="recaptcha" name="recaptcha" class="recaptcha required" autocomplete="off" data-msg-required="<?php echo $front_sys['bf_verify']?>" data-msg-remote="<?php __('front_booking_status_ARRAY_4');?>"/>
					<div class="help-block with-errors"><ul class="list-unstyled"></ul></div>
					<?php
				}
				?>
			</div>

			<button type="submit" class="btn btn-default btn-block pjVrBtn pjVrBtnPrimary t11a-btn"><?php __('front_register_submit'); ?></button>
			<p class="t11a-switch"><?php echo htmlspecialchars(t11_label('t11_have_account')); ?> <a href="#" data-t11a-go="login"><?php __('front_login_submit'); ?></a></p>
		</form>
	</div>
</div>
<script type="text/javascript">
(function () {
	var root = document.getElementById("pjWrapperVacationRental");
	if (!root) { return; }
	function show(name) {
		var i, panes = root.querySelectorAll("[data-t11a-pane]"), tabs = root.querySelectorAll("[data-t11a-tab]");
		for (i = 0; i < panes.length; i++) { panes[i].className = panes[i].className.replace(/\s*\bon\b/g, "") + (panes[i].getAttribute("data-t11a-pane") === name ? " on" : ""); }
		for (i = 0; i < tabs.length; i++) { var on = tabs[i].getAttribute("data-t11a-tab") === name; tabs[i].className = tabs[i].className.replace(/\s*\bon\b/g, "") + (on ? " on" : ""); tabs[i].setAttribute("aria-selected", on ? "true" : "false"); }
	}
	root.addEventListener("click", function (e) {
		var t = e.target, el;
		while (t && t !== root) {
			if (t.getAttribute && t.getAttribute("data-t11a-tab")) { show(t.getAttribute("data-t11a-tab")); return; }
			if (t.getAttribute && t.getAttribute("data-t11a-go")) { e.preventDefault(); show(t.getAttribute("data-t11a-go")); return; }
			if (t.className && /\bt11a-eye\b/.test(String(t.className))) {
				el = t.parentNode.querySelector("input");
				if (el) { el.type = (el.type === "password") ? "text" : "password"; t.className = (el.type === "text") ? t.className + " on" : t.className.replace(/\s*\bon\b/g, ""); }
				return;
			}
			t = t.parentNode;
		}
	});
})();
</script>
