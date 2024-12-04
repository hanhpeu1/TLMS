<?php
include "resource.inc";
$aut = getAuthorised();
if (empty($aut) || $aut[0] == 3) {
    echo 'Access denied';
    exit;
}
$is_delete  = mysql_real_escape_string(trim($_REQUEST['is_delete']));
$user_login = mysql_real_escape_string(trim($_REQUEST['user_login']));

$sql = "update fu_user set is_delete = '" . $is_delete . "'  WHERE user_login = '$user_login' and user_level != 3";
$database->excute_non_query($sql);

echo "Done";
?>
