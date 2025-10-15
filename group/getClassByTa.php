<?php

include "resource.inc";
$taLogin = trim($_REQUEST["taLogin"]);
$ds           = $database->excute_query_return_array_list("SELECT g.id, g.group_name FROM fu_group g inner join fu_group_ta gt on g.id=gt.groupid WHERE gt.ta_login = '$taLogin' and g.group_status = 0");
$resultArray  = array();
for ($i = 0; $i < count($ds); $i++) {
    $id            = $ds[$i]->id;
    $groupName     = trim($ds[$i]->group_name);
    $resultArray[] = array("id" => $id, "groupName" => $groupName);
}
echo json_encode($resultArray);
?>