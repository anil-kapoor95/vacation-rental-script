<?php
$titles = __('error_titles', true);
$bodies = __('error_bodies', true);
?>
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <h2><?php echo __('infoSubmissionsTitle', true); ?></h2>
            </div>
        </div>

        <p class="m-b-none"><i class="fa fa-info-circle"></i><?php echo __('infoSubmissionsBody', true); ?></p>
    </div>
</div>
<div class="row wrapper wrapper-content animated fadeInRight">
    <div class="col-lg-12">
    	<?php
    	$error_code = $controller->_get->toString('err');
    	if (!empty($error_code))
        {
        	switch (true)
        	{
        		case in_array($error_code, array('AO02')):
        			?>
        			<div class="alert alert-success">
        				<i class="fa fa-check m-r-xs"></i>
        				<strong><?php echo @$titles[$error_code]; ?></strong>
        				<?php echo @$bodies[$error_code]?>
        			</div>
        			<?php
        			break;
        		case in_array($error_code, array('')):
        			?>
        			<div class="alert alert-danger">
        				<i class="fa fa-exclamation-triangle m-r-xs"></i>
        				<strong><?php echo @$titles[$error_code]; ?></strong>
        				<?php echo @$bodies[$error_code]?>
        			</div>
        			<?php
        			break;
        	}
        }
        $paypal_address = pjSanitize::html($tpl['payment_option']['merchant_email']);
        if(PJ_TEST_MODE)
        {
            $paypal_address = pjSanitize::html($tpl['payment_option']['test_merchant_email']);
        }
        ?>
    	<div class="ibox float-e-margins">
            <div class="ibox-content">
            	<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminOptions&amp;action=pjActionUpdate" method="post" id="frmUpdateOptions">
                    <input type="hidden" name="options_update" value="1" />
                    <input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
                    <input type="hidden" name="tab" value="2" />
                    <input type="hidden" name="next_action" value="pjActionSubmissions" />
                    
                    <div class="row">
                        
                        <div class="col-md-6 col-xs-12">
                            <div class="alert alert-info"><?php __('opt_period_note'); ?></div>
                            
                            <div class="table-responsive">
                                <table class="table table-striped table-hover" id="tblPrices">
                                    <thead>
                                        <tr>
                                            <th><?php __('listing_payment_period'); ?></th>
                                            <th><?php __('listing_payment_price'); ?></th>
                                            <th> </th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    	<?php
                                    	foreach ($tpl['period_arr'] as $period)
                                    	{
                                    	    ?>
                                    	    <tr>
                                                <td>
                                                    <input type="text" name="days[<?php echo $period['id']; ?>]" class="form-control smallint digits" value="<?php echo $period['days']; ?>" />
                                                </td>
                                                <td>
                                                    <div class="form-group m-n">
                                                        <div class="input-group">
                                                            <input type="text" name="price[<?php echo $period['id']; ?>]" class="form-control required number decimal text-right" value="<?php echo $period['price']; ?>" aria-required="true" data-msg-number="<?php __('pj_field_number', false, true);?>">
                                                            <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="text-right">
                                                        <button type="button" class="btn btn-danger btn-outline btn-sm btn-delete btnDeletePeriod" data-id="<?php echo $period['id']; ?>"><i class="fa fa-trash"></i></button>
                                                    </div>
                                                </td>
                                            </tr>
                                    	    <?php
                                    	}
                                    	?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="m-b-md">
                                <button type="button" class="btn btn-primary btn-outline btnAddPeriod"><i class="fa fa-plus"></i> <?php __('btnAddPeriod'); ?></button>
                            </div>
                        </div>
                        <div class="col-md-6 col-xs-12">
                            
                            <div class="row">
                                <div class="col-lg-6 col-xs-12">
                                    <div class="form-group">
                                        <label class="control-label"><?php __('opt_o_allow_add_property')?></label>

                                        <div class="clearfix">
                                            <div class="switch onoffswitch-data pull-left">
                                                <div class="onoffswitch">
                                                    <input id="o_allow_add_property" name="o_allow_add_property" class="onoffswitch-checkbox" type="checkbox"<?php echo $tpl['o_arr']['o_allow_add_property'] == 'Yes' ? ' checked="checked"' : NULL;?>>
                                                    <label class="onoffswitch-label" for="o_allow_add_property">
                                                    <span class="onoffswitch-inner" data-on="<?php __('plugin_base_yesno_ARRAY_T', false, true); ?>" data-off="<?php __('plugin_base_yesno_ARRAY_F', false, true); ?>"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <input type="hidden" name="value-enum-o_allow_add_property" value="<?php echo 'Yes|No::' . $tpl['o_arr']['o_allow_add_property'];?>">
                                        </div>
                                    </div><!-- /.form-group -->
                                </div>

                                <div class="col-lg-6 col-xs-12">
                                    <div class="form-group">
                                        <label class="control-label"><?php __('opt_o_is_active_owner')?></label>

                                        <div class="clearfix">
                                            <div class="switch onoffswitch-data pull-left">
                                                <div class="onoffswitch">
                                                    <input name="o_is_active_owner" class="onoffswitch-checkbox" id="o_is_active_owner" type="checkbox"<?php echo $tpl['o_arr']['o_is_active_owner'] == 'Yes' ? ' checked="checked"' : NULL;?>>
                                                    <label class="onoffswitch-label" for="o_is_active_owner">
                                                    <span class="onoffswitch-inner" data-on="<?php __('plugin_base_yesno_ARRAY_T', false, true); ?>" data-off="<?php __('plugin_base_yesno_ARRAY_F', false, true); ?>"></span>
                                                    <span class="onoffswitch-switch"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <input type="hidden" name="value-enum-o_is_active_owner" value="<?php echo 'Yes|No::' . $tpl['o_arr']['o_is_active_owner'];?>">
                                        </div>
                                    </div><!-- /.form-group -->
                                </div>
                            </div>

                            
                        </div>
                        
                    </div>
                    
                    <div class="hr-line-dashed"></div>

                    <div class="clearfix">
                        <button class="ladda-button btn btn-primary btn-lg pull-left btn-phpjabbers-loader" data-style="zoom-in">
                            <span class="ladda-label"><?php __('plugin_base_btn_save'); ?></span>
                            <?php include $controller->getConstant('pjBase', 'PLUGIN_VIEWS_PATH') . 'pjLayouts/elements/button-animation.php'; ?>
                        </button>
                    </div><!-- /.clearfix -->
               	</form>
            </div><!-- /.ibox-content -->
        </div><!-- /.ibox float-e-margins -->
    </div><!-- /.col-lg-12 -->
</div><!-- /.row wrapper wrapper-content animated fadeInRight -->

<table id="tblPeriodClone" style="display: none">
	<tbody>
		<tr>
            <td>
                <input type="text" name="days[{INDEX}]" class="form-control smallint digits"/>
            </td>
            <td>
                <div class="form-group m-n">
                    <div class="input-group">
                        <input type="text" name="price[{INDEX}]" class="form-control required number decimal text-right" aria-required="true" data-msg-number="<?php __('pj_field_number', false, true);?>">
                        <span class="input-group-addon"><?php echo pjCurrency::getCurrencySign($tpl['option_arr']['o_currency']);?></span>
                    </div>
                </div>
            </td>
            <td>
                <div class="text-right">
                    <button type="button" class="btn btn-danger btn-outline btn-sm btn-delete btnRemovePeriod"><i class="fa fa-trash"></i></button>
                </div>
            </td>
        </tr>
	</tbody>
</table>

<script type="text/javascript">
var pjGrid = pjGrid || {};
var myLabel = myLabel || {};
myLabel.alert_del_period_title = <?php x__encode('alert_del_period_title'); ?>;
myLabel.alert_del_period_text = <?php x__encode('alert_del_period_text'); ?>;
myLabel.valid_price_msg = <?php x__encode('vr_valid_price_msg'); ?>;
</script>