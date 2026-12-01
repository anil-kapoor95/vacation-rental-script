<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjRatingUserTypeModel extends pjAppModel
{
	protected $primaryKey = NULL;
	
	protected $table = 'ratings_user_types';
	
	protected $schema = array(
		array('name' => 'rating_id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'user_type_id', 'type' => 'int', 'default' => ':NULL')
	);
	
	public static function factory($attr=array())
	{
		return new pjRatingUserTypeModel($attr);
	}
}
?>