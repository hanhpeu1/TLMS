<?php
	ini_set('display_errors', 1);
	error_reporting(E_ALL);
	include "../../core/dbmodule.php";
	include "../../core/config.inc.php";
	$database = new dbmodule( $db_host, $db_login, $db_password, $db_database);
	include_once 'FirePHP.class.php';
	$firephp = FirePHP::getInstance(true);
	$sql = "SELECT * FROM fu_group";
	$group_list = $database->excute_query_return_array_list($sql);
	$firephp->log($group_list);
	var_dump($group_list);
?>