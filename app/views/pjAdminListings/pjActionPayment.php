<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-sm-12">
        <div class="row">
            <div class="col-lg-9 col-md-8 col-sm-6">
                <h2><?php __('infoListingExtendTitle');?></h2>
            </div>
        </div><!-- /.row -->

        <p class="m-b-none"><i class="fa fa-info-circle"></i> <?php __('infoListingExtendBody');?></p>
    </div><!-- /.col-md-12 -->
</div>

<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox float-e-margins">
                <div class="ibox-content form-horizontal">
                	<div id="pjVrPaymentWrapper"></div>
                	<?php
                	$tmp_arr = array();
                	if(!empty($tpl['arr']['listing_title']))
                	{
                	    $tmp_arr[] = pjSanitize::html($tpl['arr']['listing_title']);
                	}
                	if(!empty($tpl['arr']['listing_refid']))
                	{
                	    if(pjAuth::factory('pjAdminListings', 'pjActionUpdate')->hasAccess())
                	    {
                	        $tmp_arr[] = '<a href="'.PJ_INSTALL_URL.'index.php?controller=pjAdminListings&amp;action=pjActionUpdate&amp;id='.$controller->_get->toInt('id').'">' . pjSanitize::html($tpl['arr']['listing_refid']) . '</a>';
                	    }else{
                	        $tmp_arr[] = pjSanitize::html($tpl['arr']['listing_refid']);
                	    }
                	}
                	?>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingProperty'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                        	<p class="form-control-static"><?php echo join(' / ', $tmp_arr);?></p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><?php __('lblListingExpire'); ?></label>
                        <div class="col-lg-5 col-sm-7">
                        	<p class="form-control-static"><?php echo date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['expire']));?></p>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                    		<thead>
                    			<tr>
                    				<th><?php __('listing_payment_period'); ?></th>
                    				<th><?php __('listing_payment_price'); ?></th>
                    				<th><?php __('listing_payment_payment_method'); ?></th>
                    				<th></th>
                    			</tr>
                    		</thead>
                    		<tbody>
                    		<?php
                    		foreach ($tpl['period_arr'] as $period)
                    		{
                    			if ((int) $period['days'] > 0)
                    			{
                    				if ((float) $period['price'] > 0)
                    				{
                    				    $plugins_payment_methods = pjObject::getPlugin('pjPayments') !== NULL? pjPayments::getPaymentMethods(): array();
                    				    $haveOnline = $haveOffline = false;
                    				    foreach ($tpl['payment_titles'] as $k => $v)
                    				    {
                    				        if( $k != 'cash' && $k != 'bank' )
                    				        {
                    				            if( (int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
                    				            {
                    				                $haveOnline = true;
                    				                break;
                    				            }
                    				        }
                    				    }
                    				    foreach ($tpl['payment_titles'] as $k => $v)
                    				    {
                    				        if( $k == 'cash' || $k == 'bank' )
                    				        {
                    				            if( isset($tpl['payment_option_arr'][$k]) && (int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
                    				            {
                    				                $haveOffline = true;
                    				                break;
                    				            }
                    				        }
                    				    }
                    					?>
                    					<tr>
                    						<td><?php echo $period['days']; ?> <?php __('lblDays'); ?></td>
                    						<td><?php echo $period['price']; ?> <?php echo $tpl['option_arr']['o_currency']; ?></td>
                    						<td>
                    							<select name="payment_method" class="form-control required" data-msg-required="<?php __('pj_field_required', false, true);?>">
                                                	<option value="">-- <?php __('lblChoose'); ?>--</option>
                                                	<?php
                                                	if ($haveOnline && $haveOffline)
                                                	{
                                                	    ?><optgroup label="<?php __('script_online_payment_gateway', false, true); ?>"><?php
                                                    }
                                                    foreach ($tpl['payment_titles'] as $k => $v)
                                                    {
                                                        if($k == 'cash' || $k == 'bank' ){
                                                            continue;
                                                        }
                                                        if (array_key_exists($k, $plugins_payment_methods))
                                                        {
                                                            if(!isset($tpl['payment_option_arr'][$k]['is_active']) || (isset($tpl['payment_option_arr']) && $tpl['payment_option_arr'][$k]['is_active'] == 0) )
                                                            {
                                                                continue;
                                                            }
                                                        }
                                                        ?><option value="<?php echo $k; ?>"><?php echo $v; ?></option><?php
                                                    }
                                                    if ($haveOnline && $haveOffline)
                                                    {
                                                        ?>
                                                    	</optgroup>
                                                    	<optgroup label="<?php __('script_offline_payment', false, true); ?>">
                                                    	<?php 
                                                    }
                                                    foreach ($tpl['payment_titles'] as $k => $v)
                                                    {
                                                        if( $k == 'cash' || $k == 'bank' )
                                                        {
                                                            if( (int) $tpl['payment_option_arr'][$k]['is_active'] == 1)
                                                            {
                                                                ?><option value="<?php echo $k; ?>"><?php echo $v; ?></option><?php
                                                            }
                                                        }
                                                    }
                                                    if ($haveOnline && $haveOffline)
                                                    {
                                                        ?></optgroup><?php
                                                    }
                                                	?>
                                                </select>
                    						</td>
                    						<td>
                    							<button type="button" class="btn btn-primary btn-outline btnPaymentRenew" data-listing_id="<?php echo $tpl['arr']['id'];?>" data-period_id="<?php echo $period['id'];?>"><?php __('listing_payment_renew_paypal');?></button>
                    						</td>
                    					</tr>
                    					<?php
                    				} else {
                    					?>
                    					<tr>
                    						<td><?php echo $period['days']; ?> <?php __('lblDays'); ?></td>
                    						<td><?php __('listing_payment_free'); ?></td>
                    						<td>&nbsp;</td>
                    						<td>
                    							<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjAdminListings&amp;action=pjActionExtend" method="post">
                    								<input type="hidden" name="extend" value="1" />
                    								<input type="hidden" name="csrf_token" value="<?php echo pjAppController::getCsrfToken(); ?>" />
                    								<input type="hidden" name="id" value="<?php echo $tpl['arr']['id']; ?>" />
                    								<input type="hidden" name="period_id" value="<?php echo $period['id']; ?>" />
                    								<input type="submit" value="<?php __('listing_payment_renew_free'); ?>" class="btn btn-primary btn-outline" />
                    							</form>
                    						</td>
                    					</tr>
                    					<?php
                    				}
                    			}
                    		}
                    		?>
                    		</tbody>
                    	</table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">	
var myLabel = myLabel || {};

</script>