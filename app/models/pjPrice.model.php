<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjPriceModel extends pjAppModel
{
	protected $primaryKey = 'id';
	
	protected $table = 'prices';
	
	protected $schema = array(
		array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'listing_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'date_from', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'date_to', 'type' => 'date', 'default' => ':NULL'),
		array('name' => 'price', 'type' => 'decimal', 'default' => ':NULL'),
	    array('name' => 'weekend_price', 'type' => 'decimal', 'default' => ':NULL'),
	    array('name' => 'weekly_price', 'type' => 'decimal', 'default' => ':NULL')
	);
	
	public $i18n = array('price_notes');
	
	public static function factory($attr=array())
	{
		return new pjPriceModel($attr);
	}
	
	/**
	 * Rate of one calendar day, using the same rule everywhere (stay price, calendar tooltip, validation).
	 * Weekend days use the weekend rate; when no weekend rate is set (empty/0) the regular rate applies.
	 * Returns array('rate' => float, 'weekend' => bool); rate is 0 when no usable rate exists for the day.
	 */
	public static function rateForDay($period_arr, $iso, $based_on = 1)
	{
		$dow = (int) date('w', strtotime($iso . ' 12:00:00'));
		$is_weekend = (int) $based_on === 1 ? in_array($dow, array(0, 6)) : in_array($dow, array(5, 6));
		foreach ($period_arr as $item)
		{
			if ($item['date_from'] <= $iso && $item['date_to'] >= $iso)
			{
				$regular = (float) $item['price'];
				$weekend = (float) $item['weekend_price'];
				if ($is_weekend && $weekend > 0)
				{
					return array('rate' => $weekend, 'weekend' => true);
				}
				return array('rate' => $regular, 'weekend' => false);
			}
		}
		return array('rate' => 0, 'weekend' => $is_weekend);
	}
	
	/**
	 * Price of a stay with the list of days that have no usable rate.
	 * A stay that has any such day must not be sold: the amount would be incomplete.
	 */
	public function getQuote($from_ts, $to_ts, $listing_id, $days = 1)
	{
	    $arr = $this->reset()->where('t1.listing_id', $listing_id)->findAll()->getData();
	    $amount = 0;
	    $missing = array();
	    $seconds = abs($to_ts - $from_ts);
	    $booking_days = floor($seconds / 86400);
	    if ($days == 1)
	    {
	        $booking_days++;
	    }
	    $from_iso = date('Y-m-d', $from_ts);
	    $to_iso = date('Y-m-d', $to_ts);
	    $start_iso = $from_iso;
	    if ($booking_days >= 7)
	    {
	        $week_price_arr = $this
	        ->reset()
	        ->where('t1.listing_id', $listing_id)
	        ->where(sprintf("( ('%s' BETWEEN date_from AND date_to) AND ('%s' BETWEEN date_from AND date_to) )", $from_iso, $to_iso))
	        ->where('t1.weekly_price > 0')
	        ->limit(1)
	        ->findAll()
	        ->getDataIndex(0);
	        if ($week_price_arr)
	        {
	            $number_of_weeks = floor($booking_days / 7);
	            $amount += (float) $week_price_arr['weekly_price'] * $number_of_weeks;
	            $start_iso = date('Y-m-d', strtotime($from_iso . ' + ' . ($number_of_weeks * 7) . ' days'));
	        }
	    }
	    # last billed day: the check-out day is billed only when pricing is per day
	    $end_iso = (int) $days === 1 ? $to_iso : date('Y-m-d', strtotime($to_iso . ' - 1 day'));
	    for ($iso = $start_iso; $iso <= $end_iso; $iso = date('Y-m-d', strtotime($iso . ' + 1 day')))
	    {
	        $day = self::rateForDay($arr, $iso, $days);
	        if ($day['rate'] > 0)
	        {
	            $amount += $day['rate'];
	        } else {
	            $missing[] = $iso;
	        }
	    }
	    return array('amount' => $amount, 'missing' => $missing);
	}
	
	public function getPrice($from_ts, $to_ts, $listing_id, $days = 1)
	{
	    $quote = $this->getQuote($from_ts, $to_ts, $listing_id, $days);
	    return $quote['amount'];
	}
}
