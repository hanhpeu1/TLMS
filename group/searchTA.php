<?php

include "resource.inc";
header('Content-type: text/html; charset=UTF-8');
$checkPermissionConnectAllData = checkPermission("conect_all_data");
$campusList                    = implode(",", $_SESSION['campus_code']);
$query                         = trim($_REQUEST["term"]);

if ($checkPermissionConnectAllData) {
    $sql         = "select user_surname,user_middlename,user_givenname,user_login, user_code,user_email from fu_user where  user_level=3  and  (user_surname like '%$query%' or user_middlename like '%$query%' or user_givenname like '%$query%' or  user_login like '%$query%' or user_code like '%$query%') order by user_login asc";
    $teacherList = $database->excute_query_return_array_list($sql);
} else {
    $sql         = "select user_surname,user_middlename,user_givenname,user_login, user_code,user_email from fu_user where  user_level=3 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($campusList))  and  (user_surname like '%$query%' or user_middlename like '%$query%' or user_givenname like '%$query%' or  user_login like '%$query%' or user_code like '%$query%') order by user_login asc";
    $teacherList = $database->excute_query_return_array_list($sql);
}

$strResult = array();
for ($i = 0; $i < count($teacherList); $i++) {
    $user_surname    = !empty($teacherList[$i]->user_surname) ? $teacherList[$i]->user_surname : "";
    $user_middlename = !empty($teacherList[$i]->user_middlename) ? $teacherList[$i]->user_middlename : "";
    $user_givenname  = !empty($teacherList[$i]->user_givenname) ? $teacherList[$i]->user_givenname : "";
    $user_login = !empty($teacherList[$i]->user_login) ? $teacherList[$i]->user_login : "";
    $id         = $user_login;
    $user_code         = !empty($teacherList[$i]->user_code) ? $teacherList[$i]->user_code : "";
    $user_email         = !empty($teacherList[$i]->user_email) ? $teacherList[$i]->user_email : "";
    $value      = trim($user_surname) . ' ' . trim($user_middlename) . ' ' . trim($user_givenname);;
    array_push($strResult, array("id" => $id, 'value' => $value,'user_code' => $user_code,'user_email' => $user_email));
}

echo json_encode($strResult);
?>