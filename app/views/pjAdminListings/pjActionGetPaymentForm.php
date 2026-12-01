<?php
if (isset($tpl['payment'], $tpl['params']['plugin']) && !empty($tpl['params']['plugin']) && $tpl['payment']['price'])
{
    if (pjObject::getPlugin($tpl['params']['plugin']) !== NULL)
    {
        
        ?>
   		<div class="alert alert-success">
   			<i class="fa fa-spinner m-r-xs"></i>
   			<strong><?php in_array($tpl['payment']['payment_method'], array('cash','bank')) ? __('error_titles_ARRAY_PM01') : __('error_titles_ARRAY_PM02'); ?></strong>
   			<?php in_array($tpl['payment']['payment_method'], array('cash','bank')) ? __('error_bodies_ARRAY_PM01') : __('error_bodies_ARRAY_PM02'); ?>
       	</div>
       	<?php
   		$controller->requestAction(array(
   			'controller' => $tpl['params']['plugin'],
   			'action' => 'pjActionForm',
   			'params' => $tpl['params'],
   		));
   	}
}else{
    ?>
	<div class="alert alert-success">
		<i class="fa fa-check m-r-xs"></i>
		<strong><?php in_array($tpl['payment']['payment_method'], array('cash','bank')) ? __('error_titles_ARRAY_PM01') : __('error_titles_ARRAY_PM02'); ?></strong>
		<?php in_array($tpl['payment']['payment_method'], array('cash','bank')) ? __('error_bodies_ARRAY_PM01') : __('error_bodies_ARRAY_PM02'); ?>
   	</div>
   	<?php
}
?>