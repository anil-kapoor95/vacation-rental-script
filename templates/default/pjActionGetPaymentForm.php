<?php
if (isset($tpl['post']['payment_method']))
{
	$status = __('front_booking_status', true);
	
	if(isset($tpl['params']['plugin']) && !empty($tpl['params']['plugin']))
	{
	    $payment_messages = __('payment_plugin_messages');
	    ?>
        <p class="text-center text-success"><?php echo isset($payment_messages[$tpl['booking_arr']['payment_method']]) ? $payment_messages[$tpl['booking_arr']['payment_method']]: ''; ?></p>
        <?php
        if (pjObject::getPlugin($tpl['params']['plugin']) !== NULL)
        {
            $controller->requestAction(array('controller' => $tpl['params']['plugin'], 'action' => 'pjActionForm', 'params' => $tpl['params']));
        }
	}else{
	    ?>
	    <p class="ext-center text-success"><?php echo $status[1]; ?></p>
	    <?php
	    if($tpl['post']['payment_method'] == 'bank')
	    {
    	    ?>
    	    <p><?php echo pjSanitize::html($tpl['bank_account']); ?></p>
    	    <?php
	    }
	}
}
?>