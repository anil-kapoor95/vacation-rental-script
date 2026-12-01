<?php
# Voucher block of the admin reservation form (create + update). Needs $tpl['option_arr']; $tpl['arr'] only on update.
$v_arr = isset($tpl['arr']) ? $tpl['arr'] : array();
$v_code = !empty($v_arr['voucher_code']) ? $v_arr['voucher_code'] : '';
$v_discount = !empty($v_arr['discount']) ? (float) $v_arr['discount'] : 0;
$v_orig = $v_code !== '' ? (float) @$v_arr['amount'] + $v_discount : 0;
?>
<style type="text/css">
.vch-box .vch-card { border: 1px solid #e5e9e7; border-radius: 6px; background: #fff; padding: 12px 14px; }
.vch-box .vch-card-head { display: flex; align-items: center; gap: 10px; margin-bottom: 10px; }
.vch-box .vch-card-ico { flex: 0 0 30px; height: 30px; border-radius: 6px; background: #eaf5ee; color: #1ab394; display: flex; align-items: center; justify-content: center; }
.vch-box .vch-card-head label { margin: 0; font-weight: 600; }
.vch-box .vch-entry { display: flex; align-items: stretch; border: 1px solid #d8dedb; border-radius: 6px; background: #fff; padding: 3px; }
.vch-box .vch-entry:focus-within { border-color: #1a5632; box-shadow: 0 0 0 3px rgba(26, 86, 50, .12); }
.vch-box .vch-entry .vch-code { flex: 1 1 auto; min-width: 0; border: 0; box-shadow: none; outline: 0; background: transparent; text-transform: uppercase; letter-spacing: .05em; font-weight: 600; height: 32px; padding: 0 10px; }
.vch-box .vch-entry .vch-apply { border-radius: 4px; padding: 0 18px; }
.vch-box .vch-applied { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 8px 12px; border: 1px dashed #9fd1b2; background: #eaf7ee; border-radius: 6px; color: #1e6b3a; }
.vch-box .vch-applied-main { display: flex; align-items: center; flex-wrap: wrap; gap: 8px; min-width: 0; }
.vch-box .vch-applied-code { letter-spacing: .06em; }
.vch-box .vch-applied-disc { background: #fff; border: 1px solid #b9e3cc; border-radius: 10px; padding: 1px 8px; font-weight: 600; font-size: 12px; }
.vch-box .vch-applied a { color: #c0392b; font-weight: 600; white-space: nowrap; cursor: pointer; }
.vch-box .vch-feedback { margin-top: 8px; color: #c0392b; font-size: 12px; }
.vch-box .vch-feedback:empty { display: none; }
.vch-box.has-error .vch-card { border-color: #f0c1c8; }
.vch-box.has-error .vch-entry { border-color: #ed5565; box-shadow: 0 0 0 3px rgba(237, 85, 101, .12); }
.vch-box .vch-static { min-height: 34px; margin: 0; padding: 7px 0; font-weight: 600; }
.vch-box .vch-static.vch-minus { color: #1e6b3a; }
.vch-box .vch-sum .form-group { margin-bottom: 0; }
</style>
<div class="hr-line-dashed"></div>
<div class="row vch-box" id="vch-box"
    data-msg-empty="<?php echo pjSanitize::html(__('lblReservationVoucherEmpty', true)); ?>"
    data-msg-dates="<?php echo pjSanitize::html(__('lblReservationVoucherNeedDates', true)); ?>"
    data-msg-invalid="<?php echo pjSanitize::html(__('front_voucher_err_invalid', true)); ?>"
    data-msg-unapplied="<?php echo pjSanitize::html(__('lblReservationVoucherUnapplied', true)); ?>">
    <div class="col-lg-6 col-sm-12">
        <div class="form-group">
            <div class="vch-card">
                <div class="vch-card-head">
                    <span class="vch-card-ico"><i class="fa fa-ticket"></i></span>
                    <label class="control-label" for="vch-code"><?php __('lblReservationVoucher'); ?></label>
                </div>
                <div class="vch-entry"<?php echo $v_code !== '' ? ' style="display:none;"' : ''; ?>>
                    <input type="text" id="vch-code" class="vch-code" maxlength="50" autocomplete="off" value="">
                    <button type="button" class="btn btn-primary vch-apply"><?php __('lblReservationVoucherApply'); ?></button>
                </div>
                <div class="vch-applied"<?php echo $v_code === '' ? ' style="display:none;"' : ''; ?>>
                    <span class="vch-applied-main"><i class="fa fa-check-circle"></i> <strong class="vch-applied-code"><?php echo pjSanitize::html($v_code); ?></strong> <span class="vch-applied-disc"><?php echo $v_code !== '' ? '-' . pjCurrency::formatPrice($v_discount) : ''; ?></span></span>
                    <a class="vch-remove"><?php __('lblReservationVoucherRemove'); ?></a>
                </div>
                <input type="hidden" name="voucher_code" id="voucher_code" value="<?php echo pjSanitize::html($v_code); ?>">
                <div class="vch-feedback" role="alert"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 vch-sum"<?php echo $v_code === '' ? ' style="display:none;"' : ''; ?>>
        <div class="form-group">
            <label class="control-label"><?php __('lblReservationOriginalAmount'); ?></label>
            <p class="vch-static" id="vch-orig"><?php echo $v_code !== '' ? pjCurrency::formatPrice($v_orig) : ''; ?></p>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 vch-sum"<?php echo $v_code === '' ? ' style="display:none;"' : ''; ?>>
        <div class="form-group">
            <label class="control-label"><?php __('lblReservationDiscount'); ?></label>
            <p class="vch-static vch-minus" id="vch-discount"><?php echo $v_code !== '' ? '-' . pjCurrency::formatPrice($v_discount) : ''; ?></p>
        </div>
    </div>
</div>
