<?php
if (!defined("ROOT_PATH"))
{
	header("HTTP/1.1 403 Forbidden");
	exit;
}
class pjRatingModel extends pjAppModel
{
	protected $primaryKey = 'id';
	
	protected $table = 'ratings';
	
	protected $schema = array(
		array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'listing_id', 'type' => 'int', 'default' => ':NULL'),
	    array('name' => 'name', 'type' => 'varchar', 'default' => ':NULL'),
	    array('name' => 'email', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'overall', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'pros', 'type' => 'text', 'default' => ':NULL'),
		array('name' => 'cons', 'type' => 'text', 'default' => ':NULL'),
		array('name' => 'likes', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'dislikes', 'type' => 'int', 'default' => ':NULL'),
		array('name' => 'ip', 'type' => 'varchar', 'default' => ':NULL'),
		array('name' => 'created', 'type' => 'datetime', 'default' => ':NOW()'),
		array('name' => 'modified', 'type' => 'datetime', 'default' => ':NULL'),
		array('name' => 'status', 'type' => 'enum', 'default' => 'T')
	);
	
	public static function factory($attr=array())
	{
		return new pjRatingModel($attr);
	}
}
?>