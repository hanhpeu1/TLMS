<?php

include "resource.inc";
header('Content-type: text/html; charset=UTF-8');
$query     = trim($_REQUEST["term"]);
$type      = trim($_REQUEST["type"]);
$term_id   = $_REQUEST["term_id"];
$userLogin = $_SESSION['UserName'];
$sql       = "";
$checkPermissionConnectAllData = checkPermission("conect_all_data");
switch ($type) {
    case "user":
        $level = $_REQUEST['level'];
        if ($level == "") {
            $level = "'-1'";
        }
        if ($level == "all") {
            $sql = "select trim(user_login) as id,concat(trim(concat(trim(user_surname),' ',trim(user_middlename))),' ',trim(user_givenname),' - ',user_login) as value from fu_user where user_login like '%$query%' or (concat(trim(concat(trim(user_surname),' ',trim(user_middlename))),' ',trim(user_givenname))) like '%$query%'";
        } else {
            $sql = "select trim(user_login) as id,concat(trim(concat(trim(user_surname),' ',trim(user_middlename))),' ',trim(user_givenname),' - ',user_login) as value from fu_user where (user_login like '%$query%' or (concat(trim(concat(trim(user_surname),' ',trim(user_middlename))),' ',trim(user_givenname))) like '%$query%' ) and user_level in($level) ";
        }
        break;
    case "group":
        if ($checkPermissionConnectAllData) {
            $sql = "select id as id, concat(trim(group_name),' - [',psubject_code,'] - ',trim(psubject_name)) as value from fu_group where group_name like '%$query%'";
        } else {
            $sql = "select id as id, concat(trim(group_name),' - [',psubject_code,'] - ',trim(psubject_name)) as value from fu_group where group_name like '%$query%' and campus_id in (SELECT a.id FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' )";
        }
        break;
    case "subject":
        $sql = "select id as id, concat(trim(subject_name),' - ',trim(subject_code)) as value from fu_subject where subject_name like '%$query%' or subject_code like '%$query%'";
        break;
}
$ds = $database->excute_query_return_array_list($sql);

$strResult = "[";
for ($i = 0; $i < count($ds) - 1; $i++) {
    $id        = $ds[$i]->id;
    $value     = $ds[$i]->value;
    $strResult .= "{\"id\":\"$id\",\"value\":\"$value\"},";
}
$id        = $ds[count($ds) - 1]->id;
$value     = $ds[count($ds) - 1]->value;
$strResult .= "{\"id\":\"$id\",\"value\":\"$value\"}]";
echo $strResult;
?>