<div id="prices" class="tab-pane<?php echo $active_tab == 'prices' ? ' active' : NULL;?>">
    <div class="panel-body">
        <div class="panel-body-inner">
            
            <?php
        	if(!empty($tpl['listing_arr']))
        	{
        	    ?>
                <div class="form-group">
                    <div class="input-group">
                        <select class="form-control" id="from_price_id" name="from_price_id">
                            <option value="">-- <?php __('lblCopyPricesFrom');?> --</option>
                            <?php
                            foreach($tpl['listing_arr'] as $listing)
                            {
                                ?>
                                <option value="<?php echo $listing['id'];?>"><?php echo pjSanitize::html($listing['title']);?> / <?php echo pjSanitize::html($listing['listing_refid']);?></option>
                                <?php
                            }
                            ?>
                        </select>
                        <span class="input-group-addon">
                        	<a href="#" class="copy-prices"><i class="fa fa-copy"></i><?php __('btnCopy');?> </a>
                        </span>
                    </div>
                </div>
                <?php
            }
        	?>
        	
            <div class="alert alert-info"><?php __('infoPricesNotes')?></div>
            
            <?php
            $err = array();
            if (isset($tpl['price_arr']) && !empty($tpl['price_arr']))
            {
                foreach ($tpl['price_arr'] as $range)
                {
                    $from = strtotime($range['date_from']);
                    $to = strtotime($range['date_to']);
                    
                    foreach ($tpl['price_arr'] as $tmp)
                    {
                        if ($range['id'] == $tmp['id'])
                        {
                            continue;
                        }
                        if (strtotime($tmp['date_from']) <= $to && strtotime($tmp['date_to']) >= $from)
                        {
                            $err[] = array($range, $tmp);
                        }
                    }
                }
            }
            if (!empty($err))
            {
                ?><div class="alert alert-warning"><strong><?php __('error_titles_ARRAY_AL20')?></strong> <?php __('error_bodies_ARRAY_AL20')?></div><?php
            }
            ?>
            
            <div class="table-responsive">
            	<table class="table table-striped table-hover" id="tblPrices">
            		<thead>
            			<tr>
            				<th>&nbsp;</th>
            				<th><?php __('lblListingPriceFrom'); ?></th>
            				<th><?php __('lblListingPriceTo'); ?></th>
            				<th><?php __('lblListingPricePerDay'); ?></th>
            				<th><?php __('lblListingPriceWeekendDay'); ?></th>
            				<th><?php __('lblListingPriceSpecialWeekly'); ?></th>
            				<th><?php __('lblListingPriceNotes'); ?></th>
            				<th>&nbsp;</th>
            			</tr>
            		</thead>
            		<tbody>
            			<?php
            			if(!empty($tpl['price_arr']))
            			{
            			    foreach($tpl['price_arr'] as $key => $price)
            			    {
            			        $idx = $key + 1;
            			        ?>
            			        <tr>
                        			<td><?php echo $idx;?></td>
                        			<td>
                                        <div class="form-group m-n">
                                            <div class="input-group">
                                                <input type="text" id="date_from_<?php echo $idx;?>" name="date_from[<?php echo $idx;?>]" data-idx="<?php echo $idx;?>" value="<?php echo !empty($price['date_from']) ? date($tpl['option_arr']['o_date_format'], strtotime($price['date_from'])) : NULL;?>" class="form-control required datepick" readonly="readonly" data-msg-required="<?php __('pj_field_required', false, true);?>">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group m-n">
                                            <div class="input-group">
                                                <input type="text" id="date_to_<?php echo $idx;?>" name="date_to[<?php echo $idx;?>]" data-idx="<?php echo $idx;?>" value="<?php echo !empty($price['date_to']) ? date($tpl['option_arr']['o_date_format'], strtotime($price['date_to'])) : NULL;?>" class="form-control required datepick" readonly="readonly" data-msg-required="<?php __('pj_field_required', false, true);?>">
                                                <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group m-n">
                                            <div class="input-group">
                                                <input type="text" name="price[<?php echo $idx;?>]" class="form-control required number decimal" value="<?php echo $price['price'];?>" maxlength="17" data-msg-required="<?php __('pj_field_required', false, true);?>" data-msg-number="<?php __('pj_field_number', false, true);?>">
                                                <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group m-n">
                                            <div class="input-group">
                                                <input type="text" name="weekend_price[<?php echo $idx;?>]" class="form-control required number decimal" value="<?php echo $price['weekend_price'];?>" maxlength="17" data-msg-required="<?php __('pj_field_required', false, true);?>" data-msg-number="<?php __('pj_field_number', false, true);?>">
                                                <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group m-n">
                                            <div class="input-group">
                                                <input type="text" name="weekly_price[<?php echo $idx;?>]" class="form-control required number decimal" value="<?php echo $price['weekly_price'];?>" maxlength="17" data-msg-required="<?php __('pj_field_required', false, true);?>" data-msg-number="<?php __('pj_field_number', false, true);?>">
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
                                    					<textarea class="form-control" name="i18n[<?php echo $v['id']; ?>][price_notes][<?php echo $idx;?>]" data-msg-required="<?php __('pj_field_required', false, true);?>" rows="3"><?php echo pjSanitize::html(@$price['i18n'][$v['id']]['price_notes']); ?></textarea>	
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
            			        <?php
            			    }
            			}else{
                			?>
                			<tr class="notFound">
                				<td colspan="8"><?php __('lblListingPriceNotFound'); ?></td>
                			</tr>
                			<?php
            			}
                		?>
            		</tbody>
            	</table>
            </div>
            
            <button type="button" class="btn btn-primary btn-outline btnAddPrice"><i class="fa fa-plus"></i> <?php __('btnAddPrice');?></button>
            
            <div class="hr-line-dashed"> </div> 
            
            <div class="clearfix">
                <button type="submit" class="ladda-button btn btn-primary btn-lg btn-phpjabbers-loader pull-left" data-style="zoom-in" style="margin-right: 15px;">
                    <span class="ladda-label"><?php __('btnSave'); ?></span>
                    <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                </button>
                <a type="button" class="btn btn-white btn-lg pull-right" href="<?php echo PJ_INSTALL_URL; ?>index.php?controller=pjAdminListings&action=pjActionIndex"><?php __('btnCancel'); ?></a>
            </div>
            <!-- /.clearfix -->
        </div>
    </div>
</div>