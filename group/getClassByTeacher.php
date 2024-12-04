<?php

include "resource.inc";
$teacherLogin = trim($_REQUEST["teacherLogin"]);
$ds           = $database->excute_query_return_array_list("SELECT g.id, g.group_name FROM fu_group g inner join fu_group_teacher gt on g.id=gt.groupid WHERE gt.teacher_login = '$teacherLogin' and g.group_status = 0");
$resultArray  = array();
for ($i = 0; $i < count($ds); $i++) {
    $id            = $ds[$i]->id;
    $groupName     = trim($ds[$i]->group_name);
    $resultArray[] = array("id" => $id, "groupName" => $groupName);
}
echo json_encode($resultArray);
?>