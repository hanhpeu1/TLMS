<?php

include "resource.inc";
header('Content-type: text/html; charset=UTF-8');
$query     = trim($_REQUEST["term"]);
$type      = trim($_REQUEST["type"]);
$term_id   = $_REQUEST["term_id"];
$userLogin = $_SESSION['UserName'];
$sql       = "";
switch ($type) {
    case "group":
        $sql = "select id as id, concat(trim(group_name),' - [',psubject_code,'] - ',trim(psubject_name)) as value from fu_group where group_name like '%$query%' and id in (SELECT groupid FROM fu_group_teacher where teacher_login = '$userLogin' )";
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