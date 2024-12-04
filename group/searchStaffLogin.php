<?php

include "resource.inc";
header('Content-type: text/html; charset=UTF-8');
$query      = trim($_REQUEST["term"]);
$campusList = implode(",", $_SESSION['campus_code']);

if ($checkPermissionConnectAllData) {
    $sql = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=1 and  (user_surname like '%$query%' or user_middlename like '%$query%' or user_givenname like '%$query%' or  user_login like '%$query%' or user_code like '%$query%')";
} else {
    $sql = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=1 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($campusList)) and  (user_surname like '%$query%' or user_middlename like '%$query%' or user_givenname like '%$query%' or  user_login like '%$query%' or user_code like '%$query%')";
}
$ds        = $database->excute_query_return_array_list($sql);
$strResult = array();
for ($i = 0; $i < count($ds); $i++) {
    $user_surname    = !empty($ds[$i]->user_surname) ? $ds[$i]->user_surname : "";
    $user_middlename = !empty($ds[$i]->user_middlename) ? $ds[$i]->user_middlename : "";
    $user_givenname  = !empty($ds[$i]->user_givenname) ? $ds[$i]->user_givenname : "";
    $user_login      = !empty($ds[$i]->user_login) ? $ds[$i]->user_login : "";
    $id              = $user_login;
    $value              = $user_login;
//    $value           = trim($user_surname) . ' ' . trim($user_middlename) . ' ' . trim($user_givenname);
    array_push($strResult, array("id" => $id, 'value' => $value));
}

echo json_encode($strResult);
?>