<?php
// Shared server-side validation alert (codes VAL01..VAL06); labels come from the error_titles / error_bodies arrays.
$val_err = $controller->_get->toString('err');
if (in_array($val_err, array('VAL01', 'VAL02', 'VAL03', 'VAL04', 'VAL05', 'VAL06'), true))
{
	$val_titles = __('error_titles', true);
	$val_bodies = __('error_bodies', true);
	?><div class="alert alert-danger"><i class="fa fa-exclamation-triangle m-r-xs"></i> <strong><?php echo @$val_titles[$val_err]; ?></strong> <?php echo @$val_bodies[$val_err]; ?></div><?php
}
?>
