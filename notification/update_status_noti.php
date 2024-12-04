<?php
include "resource.inc";
$UserName       = $_SESSION['UserName'];
$notificationID = mysql_real_escape_string(trim($_REQUEST['notificationID']));
$current_time   = date("Y-m-d h:m:i");

$sql = "update notification set read_count=read_count+1 WHERE id='$notificationID'";
$database->excute_non_query($sql);

$sql = "update notification_teacher a, notification b set a.read_count=b.read_count WHERE a.notification_id=b.id";
$database->excute_non_query($sql);

$sql = "update notification_teacher set status=1 WHERE  user_login='$UserName' and notification_id='$notificationID'";
$database->excute_non_query($sql);

$sql           = "select count(1) from notification_teacher where user_login='$UserName' and status = 0";
$number_notice = $database->excute_query_get_one_result($sql);

$sql                     = "select read_count from notification where id='$notificationID'";
$number_readcount_notice = $database->excute_query_get_one_result($sql);
echo $number_notice . "_" . $number_readcount_notice;
?>