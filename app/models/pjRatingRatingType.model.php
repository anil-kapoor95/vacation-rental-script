<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjRatingRatingTypeModel extends pjAppModel
{
	protected $primaryKey = NULL;
	
	protected $table = 'ratings_rating_types';
	
	protected $schema = array(
		array('name' => 'rating_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'rating_type_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'rate', 'type' => 'int', 'default' => '0')
	);
	
	public static function factory($attr=array())
	{
		return new pjRatingRatingTypeModel($attr);
	}
}
?>