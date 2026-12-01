<?php
if ($controller->_get->check('date') && preg_match('/\d{4}-\d{1,2}-\d{1,2}/', $controller->_get->toString('date')))
{
    list($startYear, $startMonth,) = explode("-", $controller->_get->toString('date'));
} else {
    list($startYear, $startMonth,) = explode("-", date("Y-n-j"));
}
$months = 1;

$month[1] = intval($startMonth);
$month[2] = ($month[1] + 1) > 12 ? $month[1] + 1 - 12 : $month[1] + 1;
$month[3] = ($month[1] + 2) > 12 ? $month[1] + 2 - 12 : $month[1] + 2;

$year[1] = intval($startYear);
$year[2] = ($month[1] + 1) > 12 ? $year[1] + 1 : $year[1];
$year[3] = ($month[1] + 2) > 12 ? $year[1] + 1 : $year[1];

echo $tpl['calendar']->getMonthView($month[1], $year[1], $tpl['reservation_arr'], $tpl['price_raw_arr']);
?>