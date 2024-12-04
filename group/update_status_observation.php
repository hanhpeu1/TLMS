<?php
include "resource.inc";
$UserName      = $_SESSION['UserName'];
$observationID = mysql_real_escape_string(trim($_REQUEST['observationID']));
$current_time  = date("Y-m-d h:m:i");

$sql = "update observation_teacher set is_read=1 WHERE id='$observationID'";
$database->excute_non_query($sql);

$sql                         = "select count(1) from observation_teacher where teacher_login='$UserName' and is_read != 1";
$number_observation_not_read = $database->excute_query_get_one_result($sql);
echo $number_observation_not_read;
?>