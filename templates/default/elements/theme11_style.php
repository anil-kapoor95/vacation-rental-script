<?php
/* Theme 11 - prints the saved design variables (only when Theme 11 is the active theme). */
$t11_active = $controller->getTheme();
if (!$t11_active && isset($tpl['option_arr']['o_theme'])) { $t11_active = $tpl['option_arr']['o_theme']; }
if ($t11_active === 'theme11')
{
	require_once PJ_CONFIG_PATH . 'theme11.inc.php';
	echo t11_style_block($tpl['option_arr']);
}
