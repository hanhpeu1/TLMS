<?php

include "resource.inc";
$group_id = trim($_REQUEST["group_id"]);
if($group_id != ""){
    $sql = "SELECT
            g.id AS group_id,
            g.campus_id,
            c.campus_name AS campus_name
        FROM fu_group g
        JOIN fu_campus c ON g.campus_id = c.id
        WHERE g.id = '$group_id'";
    $group = $database->excute_query_return_record($sql);
}
echo json_encode($group);
?>
