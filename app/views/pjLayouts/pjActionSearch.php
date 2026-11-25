<?php
if (!isset($_GET['iframe']))
{
	$content = ob_get_contents();
	ob_end_clean();
	ob_start();
}
if (!isset($_GET['controller']) || empty($_GET['controller']))
{
	$_GET["controller"] = "pjListings";
}
if (!isset($_GET['action']) || empty($_GET['action']))
{
	$_GET["action"] = "pjActionSearch";
}
$_GET['params'] = array();
$_GET['params']['menu'] = false;
$_GET['params']['search_form'] = true;

if (isset($VRL_Locale) && (int) $VRL_Locale > 0)
{
	$_GET['params']['default_locale'] = (int) $VRL_Locale;
}
if (isset($VRL_Hide ) && $VRL_Hide == true)
{
    $_GET['params']['hide'] = true;
}
$_REQUEST = array_merge($_GET, $_POST, $_COOKIE);
$dirname = str_replace("\\", "/", dirname(__FILE__));
include str_replace("app/views/pjLayouts", "", $dirname) . '/ind'.'ex.php';
if (!isset($_GET['iframe']))
{
	$app = ob_get_contents();
	ob_end_clean();
	ob_start();
	$app = str_replace('$','&#36;',$app);
	echo preg_replace('/\{VRL_SEARCH\}/', $app, $content);
}
?>