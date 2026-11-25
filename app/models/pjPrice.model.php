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
	
	public function getPrice($from_ts, $to_ts, $listing_id, $days = 1)
	{
	    $arr = $this->where('t1.listing_id', $listing_id)->findAll()->getData();
	    foreach ($arr as $key => $value) {
	        $arr[$key]['from_ts'] = strtotime($value['date_from']);
	        $arr[$key]['to_ts'] = strtotime($value['date_to']);
	    }
	    $offset = $days == 1 ? 86400 : 0;
	    $amount = 0;
	    $seconds = abs($to_ts - $from_ts);
	    $booking_days = floor($seconds / 86400);
	    $weekend_days = array('Friday', 'Saturday');
	    if($days == 1)
	    {
	        $booking_days++;
	        $weekend_days = array('Sunday', 'Saturday');
	    }
	    $new_from_ts = $from_ts;
	    if($booking_days >= 7)
	    {
	        $from_date = date('Y-m-d', $from_ts);
	        $to_date = date('Y-m-d', $to_ts);
	        $week_price_arr = $this
	        ->reset()
	        ->where('t1.listing_id', $listing_id)
	        ->where(sprintf("( ('%s' BETWEEN date_from AND date_to) AND ('%s' BETWEEN date_from AND date_to) )", $from_date, $to_date))
	        ->where('t1.weekly_price > 0')
	        ->limit(1)
	        ->findAll()
	        ->getDataIndex(0);
	        if ($week_price_arr)
	        {
	            $number_of_weeks = floor($booking_days / 7);
	            $amount += (float) $week_price_arr['weekly_price'] * $number_of_weeks;
	            $new_from_ts = $from_ts + ($number_of_weeks * 7 * 86400 );
	        }
	    }
	    for ($i = $new_from_ts; $i < $to_ts + $offset; $i += 86400) {
	        $week_day = date('l', $i);
	        foreach ($arr as $item) {
	            if ($item['from_ts'] <= $i && $item['to_ts'] >= $i) {
	                if(in_array($week_day, $weekend_days))
	                {
	                    $amount += (float) $item['weekend_price'];
	                }else{
	                    $amount += (float) $item['price'];
	                }
	                break;
	            }
	        }
	    }
	    return $amount;
	}
}
?>