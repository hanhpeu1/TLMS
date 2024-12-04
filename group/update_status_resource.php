<?php
include "resource.inc";
$UserName     = $_SESSION['UserName'];
$teacherLogin = mysql_real_escape_string(trim($_REQUEST['teacherLogin']));

$sql = "update teacher_resources_detail set is_read=1 WHERE teacher_login='$teacherLogin'";
$database->excute_non_query($sql);

$sql                       = "select count(1) from teacher_resources_detail where teacher_login='$teacherLogin' and is_read != 1";
$number_resources_not_read = $database->excute_query_get_one_result($sql);
echo $number_resources_not_read;
?>