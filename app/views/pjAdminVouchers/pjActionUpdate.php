<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-sm-10">
                <h2><?php __('infobUpdateVoucherTitle');?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infobUpdateVoucherDesc');?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="row wrapper wrapper-content animated fadeInRight">
    <div class="col-lg-12">
		<?php
		if ($controller->_get->toString('err') == 'AV04')
		{
			$titles = __('error_titles', true);
			$bodies = __('error_bodies', true);
			?><div class="alert alert-danger"><i class="fa fa-exclamation-triangle m-r-xs"></i> <strong><?php echo @$titles['AV04']; ?></strong> <?php echo @$bodies['AV04']; ?></div><?php
		}
		?>
        <div class="ibox float-e-margins">
            <div class="ibox-content">
				<?php if (empty($tpl['listing_arr'])) { ?>
					<div class="alert alert-warning"><?php __('lblVoucherNoProperties'); ?></div>
				<?php } else { ?>
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminVouchers&amp;action=pjActionUpdate" method="post" id="frmUpdateVoucher" autocomplete="off">
					<input type="hidden" name="voucher_update" value="1" />
					<input type="hidden" name="id" value="<?php echo (int) $tpl['arr']['id']; ?>" />
					<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
					<?php
					$v = $tpl['arr'];
					include dirname(__FILE__) . '/elements/form.php';
					?>
                    <div class="hr-line-dashed"></div>
                    <div class="clearfix">
                        <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in">
                            <span class="ladda-label"><?php __('plugin_base_btn_save'); ?></span>
                            <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                        </button>
                        <button type="button" class="btn btn-white btn-lg pull-right" onclick="window.location.href='<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminVouchers&action=pjActionIndex';"><?php __('plugin_base_btn_cancel'); ?></button>
                    </div><!-- /.clearfix -->
                </form>
				<?php } ?>
            </div>
        </div>
        <div class="ibox float-e-margins">
            <div class="ibox-title"><h5><?php __('lblVoucherUsage'); ?></h5></div>
            <div class="ibox-content">
                <?php if (empty($tpl['usage_arr'])) { ?>
                    <p class="text-muted"><?php __('lblVoucherNoUsage'); ?></p>
                <?php } else { ?>
                    <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead><tr>
                            <th><?php __('lblVoucherReservation'); ?></th>
                            <th><?php __('lblVoucherCustomer'); ?></th>
                            <th><?php __('lblVoucherDate'); ?></th>
                            <th><?php __('lblVoucherDiscountApplied'); ?></th>
                            <th><?php __('plugin_base_status'); ?></th>
                        </tr></thead>
                        <tbody>
                        <?php foreach ($tpl['usage_arr'] as $r) { ?>
                            <tr>
                                <td><?php if (pjAuth::factory('pjAdminReservations', 'pjActionUpdate')->hasAccess()) { ?><a href="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminReservations&amp;action=pjActionUpdate&amp;id=<?php echo (int) $r['id']; ?>">#<?php echo (int) $r['id']; ?></a><?php } else { echo '#' . (int) $r['id']; } ?></td>
                                <td><?php echo pjSanitize::html($r['name']); ?></td>
                                <td><?php echo date($tpl['option_arr']['o_date_format'], strtotime($r['created'])); ?></td>
                                <td><?php echo pjCurrency::formatPrice($r['discount']); ?></td>
                                <td><?php echo pjSanitize::html($r['status']); ?></td>
                            </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div><!-- /.col-lg-12 -->
</div>

<script type="text/javascript">
var myLabel = myLabel || {};
myLabel.code_exists = <?php x__encode('lblVoucherCodeExists'); ?>;
myLabel.code_format = <?php x__encode('lblVoucherErrFormat'); ?>;
</script>
