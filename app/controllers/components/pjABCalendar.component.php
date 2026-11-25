<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjABCalendar extends pjCalendar
{
	protected $priceBasedOn = 1;
	
	public static function factory($opts=array())
	{
		return new pjABCalendar($opts);
	}
	
	public function getMonthView($month, $year, $reservation_arr = array(), $price_arr = array())
    {
        return '<div class="table-responsive pull-left">' . $this->getMonthHTML($month, $year, 1, $reservation_arr, $price_arr) . '</div>';
    }
    
    public function setPriceBasedOn($content)
    {
    	if (in_array($content, array(1,2)))
    	{
    		$this->priceBasedOn = $content;
    	}
    	return $this;
    }
}
?>