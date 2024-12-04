<?php
include "resource.inc";
$user_login = ($_POST['user_login']);
$sql        = "select user_telephone,user_email from fu_user where user_login = '$user_login'";
$UserInfo   = $database->excute_query_return_record($sql);
$dataUser   = array();
if (!empty($UserInfo)) {
    $user_telephone = $UserInfo['user_telephone'];
    $user_email     = $UserInfo['user_email'];
    $dataUser       = array("user_telephone" => $user_telephone, "user_email" => $user_email);
}
echo json_encode($dataUser);
?>