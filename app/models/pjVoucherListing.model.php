<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
/**
 * Link between a voucher and the properties it can be used for (one voucher can have many properties).
 */
class pjVoucherListingModel extends pjAppModel
{
	protected $primaryKey = NULL;
	
	protected $table = 'vouchers_listings';
	
	protected $schema = array(
		array('name' => 'voucher_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'listing_id', 'type' => 'int', 'default' => ':NULL')
	);
	
	public static function factory($attr=array())
	{
		return new pjVoucherListingModel($attr);
	}
}
?>
