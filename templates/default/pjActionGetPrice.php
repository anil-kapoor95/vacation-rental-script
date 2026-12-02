<?php
if (isset($tpl['p_arr']))
{
	if (isset($tpl['p_arr']['deposit_f']))
	{
		$p = $tpl['p_arr'];
		$has_discount = isset($p['discount']) && $p['discount'] > 0;
		$v_req = $controller->_post->check('voucher_code') && pjVoucherModel::normalize($controller->_post->toString('voucher_code')) !== '';
		if ($v_req)
		{
			$v_status = !empty($p['voucher_status']) ? $p['voucher_status'] : 'invalid';
			?>
			<div class="pjVrVoucherState" style="display:none;" data-status="<?php echo pjSanitize::html($v_status); ?>" data-code="<?php echo pjSanitize::html((string) $p['voucher_code']); ?>" data-discount="<?php echo pjSanitize::html((string) $p['discount_f']); ?>" data-message="<?php echo $v_status == 'OK' ? '' : pjSanitize::html(pjVoucherModel::message($v_status, '')); ?>"></div>
			<?php
		}
		?>
		<div class="pjVrPriceList">
			<div class="pjVrPriceRow">
				<span class="pjVrPriceLabel"><?php __('front_price_per_selected_range'); ?></span>
				<span class="pjVrPriceValue"><?php echo $has_discount ? pjCurrency::formatPrice($p['amount_orig']) : $p['amount_f']; ?></span>
			</div>
			<?php
			if ($has_discount)
			{
				?>
				<div class="pjVrPriceRow pjVrVoucherDiscount">
					<span class="pjVrPriceLabel"><?php __('front_voucher_discount'); ?> <em class="pjVrPriceCode"><?php echo pjSanitize::html($p['voucher_code']); ?></em></span>
					<span class="pjVrPriceValue text-success">-<?php echo $p['discount_f']; ?></span>
				</div>
				<div class="pjVrPriceRow">
					<span class="pjVrPriceLabel"><?php __('front_price_after_discount'); ?></span>
					<span class="pjVrPriceValue"><?php echo $p['amount_f']; ?></span>
				</div>
				<?php
			}
			?>
			<div class="pjVrPriceRow">
				<span class="pjVrPriceLabel"><?php __('front_booking_price_tax'); ?></span>
				<span class="pjVrPriceValue"><?php echo $p['tax_f']; ?></span>
			</div>
			<?php
			if ($p['security'] > 0)
			{
				?>
				<div class="pjVrPriceRow">
					<span class="pjVrPriceLabel"><?php __('front_booking_price_security'); ?></span>
					<span class="pjVrPriceValue"><?php echo $p['security_f']; ?></span>
				</div>
				<?php
			}
			if ($p['total'] > 0)
			{
				?>
				<div class="pjVrPriceRow pjVrPriceTotal">
					<span class="pjVrPriceLabel"><?php __('front_booking_total_price'); ?></span>
					<span class="pjVrPriceValue"><?php echo $p['total_f']; ?></span>
				</div>
				<?php
			}
			?>
			<div class="pjVrPriceRow">
				<span class="pjVrPriceLabel"><?php __('front_booking_price_deposit'); ?></span>
				<span class="pjVrPriceValue"><?php
				echo $p['deposit_f'] . ' (' . $p['deposit_p'] . '%';
				if ($p['deposit_p'] > 0 && $p['total'] > 0)
				{
					echo ' ' . __('front_price_of', true) . ' ' . $p['total_f'] . ($p['security'] > 0 ? ' + ' . $p['security_f'] . ' ' . __('front_booking_price_security', true) : '');
				}
				echo ')';
				?></span>
			</div>
		</div>
		<?php
	} else {
		?>
		<div class="form-group">
			<label class="col-lg-5 col-md-5 col-sm-5 col-xs-12 control-label"><?php __('front_booking_price'); ?></label>

			<div class="col-lg-7 col-md-7 col-sm-7 col-xs-12">
				<label class="control-label"><?php echo $tpl['p_arr']['amount_f']; ?></label>
			</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
		</div><!-- /.form-group -->
		<?php
	}
}elseif(isset($tpl['stay_status']) || $controller->_get->toString('action') == 'pjActionGetPrice'){
	$pstatus = isset($tpl['stay_status']) ? $tpl['stay_status'] : (isset($tpl['status']) ? $tpl['status'] : NULL);
	if(!empty($pstatus))
	{
		$front_bs = __('front_booking_status', true);
		$status = __('status', true);
		$listing_b_dn = __('listing_b_dn', true);
		?>
		<div class="form-group">
			<label class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label">&nbsp;</label>
	
			<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
				<label id="pjVrProperyReservedMsg" class="control-label">
					<?php
					switch ($pstatus)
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
						case 13:
							?><span class="text-danger"><?php echo isset($front_bs[13]) ? $front_bs[13] : ''; ?></span><?php
							break;
						case 7:
							?><span class="text-danger"><?php echo $status[7]; ?></span><?php
							break;
					} 
					?>
				</label>
			</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
		</div><!-- /.form-group -->
		<?php
	}else{
		?>
		<div class="form-group">
			<label class="col-lg-3 col-md-3 col-sm-3 col-xs-12 control-label">&nbsp;</label>
	
			<div class="col-lg-9 col-md-9 col-sm-9 col-xs-12">
				<label id="pjVrProperyReservedMsg" class="control-label"><span class="text-danger"><?php __('front_property_reserved');?></span></label>
			</div><!-- /.col-lg-9 col-md-9 col-sm-9 col-xs-12 -->
		</div><!-- /.form-group -->
		<?php
	}
}
?>