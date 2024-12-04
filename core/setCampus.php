<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
require_once "resource.inc";

$campus_id = $_POST['campus_id'];
$sql = "select * from $db_common_database.fu_campus where id='$campus_id'";
$campus_select = $database->excute_query_return_record($sql);
$campus_name = $campus_select['campus_name'];
$campus_code = $campus_select['campus_code'];
$db_config_file_name = $campus_select['db_config_file_name'];
$database_name = $campus_select['database_name'];


$_SESSION['campus_id'] = $campus_id;
$_SESSION['campus_name'] = $campus_name;
$_SESSION['campus_code'] = $campus_code;
$_SESSION['db_config_file_name'] = $db_config_file_name;
$_SESSION['database_name'] = $database_name;

header("Location: ../index.php");
?>
