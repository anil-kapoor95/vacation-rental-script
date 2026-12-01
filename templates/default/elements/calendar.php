<?php
// Theme 11: display-only markers (today / past dates) are added to the calendar markup. Availability logic is untouched.
$vr_cal_theme = $controller->getTheme();
if (!$vr_cal_theme && isset($tpl['option_arr']['o_theme'])) { $vr_cal_theme = $tpl['option_arr']['o_theme']; }
$vr_cal_t11 = ($vr_cal_theme === 'theme11');
if ($vr_cal_t11) { ob_start(); }
if ($controller->_get->check('date') && preg_match('/\d{4}-\d{1,2}-\d{1,2}/', $controller->_get->toString('date')))
{
    list($startYear, $startMonth,) = explode("-", $controller->_get->toString('date'));
} else {
	list($startYear, $startMonth,) = explode("-", date("Y-n-j"));
}
$months = 4;

$month[1] = intval($startMonth);
$month[2] = ($month[1] + 1) > 12 ? $month[1] + 1 - 12 : $month[1] + 1;
$month[3] = ($month[1] + 2) > 12 ? $month[1] + 2 - 12 : $month[1] + 2;
$month[4] = ($month[1] + 3) > 12 ? $month[1] + 3 - 12 : $month[1] + 3;

$year[1] = intval($startYear);
$year[2] = ($month[1] + 1) > 12 ? $year[1] + 1 : $year[1];
$year[3] = ($month[1] + 2) > 12 ? $year[1] + 1 : $year[1];
$year[4] = ($month[1] + 3) > 12 ? $year[1] + 1 : $year[1];

echo $tpl['calendar']->getMonthView($month[1], $year[1], $tpl['reservation_arr'], $tpl['price_raw_arr']);
if ($months > 1)
{
	echo $tpl['calendar']->getMonthView($month[2], $year[2], $tpl['reservation_arr'], $tpl['price_raw_arr']);
}
if ($months > 2)
{
    echo $tpl['calendar']->getMonthView($month[3], $year[3], $tpl['reservation_arr'], $tpl['price_raw_arr']);
}
if ($months == 4)
{
    echo $tpl['calendar']->getMonthView($month[4], $year[4], $tpl['reservation_arr'], $tpl['price_raw_arr']);
}
if ($vr_cal_t11)
{
	$vr_cal_html = ob_get_clean();
	$vr_cal_today = strtotime('today');
	echo preg_replace_callback('/<td class="([^"]*)" id="td_(\d+)"/', function ($m) use ($vr_cal_today) {
		$cls = $m[1];
		$ts = (int) $m[2];
		if ($cls !== 'calendarPast')
		{
			if ($ts === $vr_cal_today) { $cls .= ' t11-today'; }
			elseif ($ts < $vr_cal_today && $cls === 'calendar') { $cls .= ' t11-unavail'; }
		}
		return '<td class="' . $cls . '" id="td_' . $m[2] . '"';
	}, $vr_cal_html);
}
?>
