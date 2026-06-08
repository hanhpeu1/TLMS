<?php

include "resource.inc";
include_once "../user/user_authorization.php";

$region_list = array();
$msg = "";

class index
{
    function pageload()
    {
        global $database, $region_list, $msg;

        $action = $_POST['action'] ? $_POST['action'] : $_REQUEST['action'];
        $id = $_POST['id'] ? $_POST['id'] : $_REQUEST["id"];

        switch ($action) {
            case "delete":
                $id = intval($id);
                $sql = "UPDATE fu_region SET is_delete = 1, updated_at = NOW() WHERE id='$id'";
                $database->excute_non_query($sql);
                if (mysql_affected_rows($database->_connection)) {
                    $msg = _("Đã vô hiệu hóa");
                } else {
                    $msg = _("Không xóa được");
                }
                break;
        }

        $sql = "SELECT id, region_name, region_code, status, created_at, updated_at, is_delete
                FROM fu_region
                WHERE is_delete = 0
                ORDER BY id ASC";
        $region_list = $database->excute_query_return_array_list($sql);
    }
}

class region_add
{
    function pageload()
    {
        global $database, $msg;

        $btnSave = $_POST['btnSave'];
        if ($btnSave) {
            $region_code = mysql_real_escape_string(trim($_POST['region_code']));
            $region_name = mysql_real_escape_string(trim($_POST['region_name']));
            $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

            $sql = "INSERT INTO fu_region(region_name, region_code, status, created_at, updated_at, is_delete)
                    VALUES('$region_name', '$region_code', '$status', NOW(), NOW(), 0)";
            $database->excute_non_query($sql);
            $msg = _("Saved");
        }
    }
}

class region_update
{
    function pageload()
    {
        global $database, $msg;

        $btnSave = $_POST['btnSave'];
        if ($btnSave) {
            $id = intval($_REQUEST['id']);
            $region_code = mysql_real_escape_string(trim($_POST['region_code']));
            $region_name = mysql_real_escape_string(trim($_POST['region_name']));
            $status = isset($_POST['status']) ? intval($_POST['status']) : 1;

            $sql = "UPDATE fu_region
                    SET region_name = '$region_name',
                        region_code = '$region_code',
                        status = '$status',
                        updated_at = NOW()
                    WHERE id = '$id'";
            $database->excute_non_query($sql);
            $msg = _("Saved");
        }
    }
}

?>
