<div id="pjWrapperVacationRental">
	<div class="container-fluid pjVrContainer">
		<?php
		$cancel_err = __('cancel_err', true, false);
		if (isset($tpl['status']))
		{
		    ?>
		    <p class="alert alert-warning"><?php echo $cancel_err[$tpl['status']];?></p>
		    <?php
    	} else {
    	    if ($controller->_get->check('err'))
    	    {
    	        ?>
    		    <p class="alert alert-success"><?php echo $cancel_err[200];?></p>
    		    <?php
		    }
		    if (isset($tpl['arr']))
		    {
		        ?>
		        <table class="table">
		        	<thead>
    					<tr>
    						<th colspan="2" style="text-transform: uppercase;"><?php __('front_cancel_heading'); ?></th>
    					</tr>
    				</thead>
    				<tbody>	
    					<tr>
    						<td><?php __('res_uuid'); ?></td>
    						<td><?php echo $tpl['arr']['uuid']; ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationListing'); ?></td>
    						<td><?php echo $tpl['arr']['listing_title']; ?></td>
    					</tr>
    					<tr>
    						<td><?php __('front_booking_pm');?></td>
    						<td><?php echo $tpl['payment_titles'][$tpl['arr']['payment_method']]; ?></td>
    					</tr>
    					
    					<tr>
    						<td><?php __('lblReservationFrom'); ?></td>
    						<td><?php echo date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['date_from'])); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationTo'); ?></td>
    						<td><?php echo date($tpl['option_arr']['o_date_format'], strtotime($tpl['arr']['date_to'])); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationAmount'); ?></td>
    						<td><?php echo pjCurrency::formatPrice($tpl['arr']['amount']); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationDeposit'); ?></td>
    						<td><?php echo pjCurrency::formatPrice($tpl['arr']['deposit']); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationSecurity'); ?></td>
    						<td><?php echo pjCurrency::formatPrice($tpl['arr']['security']); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationTax'); ?></td>
    						<td><?php echo pjCurrency::formatPrice($tpl['arr']['tax']); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationName'); ?></td>
    						<td><?php echo htmlspecialchars(stripslashes($tpl['arr']['name'])); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationEmail'); ?></td>
    						<td><?php echo htmlspecialchars(stripslashes($tpl['arr']['email'])); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationPhone'); ?></td>
    						<td><?php echo htmlspecialchars(stripslashes($tpl['arr']['phone'])); ?></td>
    					</tr>
    					<tr>
    						<td><?php __('lblReservationNotes'); ?></td>
    						<td><?php echo nl2br(stripslashes($tpl['arr']['notes'])); ?></td>
    					</tr>
    				</tbody>
    				<tfoot>
    					<tr>
    						<td>&nbsp;</td>
    						<td>
    							<form action="<?php echo $_SERVER['PHP_SELF']; ?>?controller=pjListings&amp;action=pjActionCancel" method="post">
    								<input type="hidden" name="reservation_cancel" value="1" />
    								<input type="hidden" name="id" value="<?php echo $controller->_get->toInt('id'); ?>" />
    								<input type="hidden" name="hash" value="<?php echo $controller->_get->toString('hash'); ?>" />
    								<input type="submit" class="btn btn-primary" value="<?php __('front_button_cancel'); ?>" />
    							</form>
    						</td>
    					</tr>
    				</tfoot>
		        </table>
		        <?php
		    }
    	}
		?>
	</div>
</div>