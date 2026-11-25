<table id="tblPricesClone" style="display: none">
	<tbody>
		<tr>
			<td>{INDEX}</td>
			<td>
                <div class="form-group m-n">
                    <div class="input-group">
                        <input type="text" id="date_from_{INDEX}" name="date_from[{INDEX}]" data-idx="{INDEX}" class="form-control required datepick" readonly="readonly" data-msg-required="<?php __('pj_field_required', false, true);?>">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>
            </td>
            <td>
                <div class="form-group m-n">
                    <div class="input-group">
                        <input type="text" id="date_to_{INDEX}" name="date_to[{INDEX}]" data-idx="{INDEX}" class="form-control required datepick" readonly="readonly" data-msg-required="<?php __('pj_field_required', false, true);?>">
                        <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                    </div>
                </div>
            </td>
            <td>
                <div class="form-group m-n">
                    <div class="input-group">
                        <input type="text" name="price[{INDEX}]" class="form-control required number decimal" maxlength="17" aria-required="true" data-msg-required="<?php __('pj_field_required', false, true);?>" data-msg-number="<?php __('pj_field_number', false, true);?>">
                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                    </div>
                </div>
            </td>
            <td>
                <div class="form-group m-n">
                    <div class="input-group">
                        <input type="text" name="weekend_price[{INDEX}]" class="form-control required number decimal" maxlength="17" data-msg-required="<?php __('pj_field_required', false, true);?>" data-msg-number="<?php __('pj_field_number', false, true);?>">
                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                    </div>
                </div>
            </td>
            <td>
                <div class="form-group m-n">
                    <div class="input-group">
                        <input type="text" name="weekly_price[{INDEX}]" class="form-control required number decimal" maxlength="17" data-msg-required="<?php __('pj_field_required', false, true);?>" data-msg-number="<?php __('pj_field_number', false, true);?>">
                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                    </div>
                </div>
            </td>
            <td>
               <div class="form-group m-n">
               		<?php
               		foreach ($tpl['lp_arr'] as $v)
               		{
               		    ?>
                        <div class="form-group pj-multilang-wrap" data-index="<?php echo $v['id']; ?>" style="display: <?php echo (int) $v['is_default'] === 1 ? NULL : 'none'; ?>">
                            <div class="<?php echo $tpl['is_flag_ready'] ? 'input-group' : '';?>" data-index="<?php echo $v['id']; ?>">
            					<textarea class="form-control" name="i18n[<?php echo $v['id']; ?>][price_notes][{INDEX}]" data-msg-required="<?php __('pj_field_required', false, true);?>" rows="3"></textarea>	
            					<?php if ($tpl['is_flag_ready']) : ?>
            					<span class="input-group-addon pj-multilang-input"><img src="<?php echo PJ_INSTALL_URL . PJ_FRAMEWORK_LIBS_PATH . 'pj/img/flags/' . $v['file']; ?>" alt="<?php echo pjSanitize::html($v['name']); ?>"></span>
            					<?php endif; ?>
            				</div>
                        </div>
                        <?php
                    }
               		?>
                </div>  
            </td>
            <td>
                <div class="text-right">
                    <a href="#" class="btn btn-danger btn-outline btn-sm btn-delete btnRemovePrice"><i class="fa fa-trash"></i></a>
                </div>
            </td>
		</tr>
	</tbody>
</table>