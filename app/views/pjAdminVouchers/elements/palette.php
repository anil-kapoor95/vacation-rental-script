<?php
// Voucher screens follow the active admin theme (Options > Visual branding), so their colours are not hardcoded.
$vch_theme = isset($tpl['option_arr']['o_base_theme']) ? $tpl['option_arr']['o_base_theme'] : 'theme1';
$vch_palettes = array(
	'theme1' => array('b' => '#11511a', 'bd' => '#11511a', 'bl' => '#2f8a3a', 'rgb' => '17,81,26',  'tint' => '#eaf5ee', 'tintbd' => '#cfe6d7', 'chip' => '#e8f1e8', 'hover' => '#f3f7f3'),
	'theme2' => array('b' => '#621a77', 'bd' => '#431151', 'bl' => '#8a2fa6', 'rgb' => '98,26,119', 'tint' => '#f5ecf8', 'tintbd' => '#e0c9e8', 'chip' => '#f0e4f4', 'hover' => '#f8f2fa'),
	'theme3' => array('b' => '#dd3d25', 'bd' => '#232c2b', 'bl' => '#3d4a48', 'rgb' => '221,61,37', 'tint' => '#fdefec', 'tintbd' => '#f6cdc6', 'chip' => '#fbe6e2', 'hover' => '#fdf4f2')
);
$vch_p = isset($vch_palettes[$vch_theme]) ? $vch_palettes[$vch_theme] : $vch_palettes['theme1'];
?>
<style>
:root { --vch-b: <?php echo $vch_p['b']; ?>; --vch-bd: <?php echo $vch_p['bd']; ?>; --vch-bl: <?php echo $vch_p['bl']; ?>; --vch-rgb: <?php echo $vch_p['rgb']; ?>; --vch-tint: <?php echo $vch_p['tint']; ?>; --vch-tint-bd: <?php echo $vch_p['tintbd']; ?>; --vch-chip: <?php echo $vch_p['chip']; ?>; --vch-hover: <?php echo $vch_p['hover']; ?>; }
</style>
