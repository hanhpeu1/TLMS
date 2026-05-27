<?php

include "resource.inc";
include_once "../user/user_authorization.php";
$area_id     = 0;
$area_list   = null;
$campus_list = array();
$region_list = array();
$msg         = "";

class index
{

    function pageload()
    {
        global $database,$campus_list, $msg;

        $action = $_POST['action'] ? $_POST['action'] : $_REQUEST['action'];
        $id     = $_POST['id'] ? $_POST['id'] : $_REQUEST["id"];
        switch ($action) {
            case "delete":
                $sql = "UPDATE fu_campus SET is_deleted = 1 where id='$id'";
                $database->excute_non_query($sql);
                if (mysql_affected_rows($database->_connection)) {
                    $msg = _("Đã vô hiệu hóa");
                } else {
                    $msg = _("Không xóa được");
                }
                break;
        }
        $sql         = "SELECT c.*, r.region_name, r.region_code FROM fu_campus c LEFT JOIN fu_region r ON r.id = c.region_id WHERE c.is_deleted < 1 ORDER BY c.id ASC";
        $campus_list = $database->excute_query_return_array_list($sql);
    }
}

class campus_add
{

    function pageload()
    {
        global $database, $msg, $region_list;
        // Lấy danh sách vùng
        $regionHelper = new region_helper();
        $region_list = $regionHelper->get_region_list();

        $btnSave = $_POST['btnSave'];
        if ($btnSave) {
            $campus_code = $_POST['campus_code'];
            $campus_name = $_POST['campus_name'];
            $phone       = $_POST['phone'];
            $region_id   = $_POST['region_id'];
            $email       = $_POST['email'];
            $address     = $_POST['address'];
            $description = $_POST['description'];
            $sql         = "insert into fu_campus(campus_code,campus_name, region_id, phone,email,address,description)
                values('$campus_code','$campus_name', '$region_id', '$phone','$email','$address','$description')";
            $database->excute_non_query($sql);
            $msg = _("Saved");
        }
    }

}


class campus_update
{

    function pageload()
    {
        global $database, $msg, $region_list;
        // Lấy danh sách vùng
        $regionHelper = new region_helper();
        $region_list = $regionHelper->get_region_list();

        $btnSave = $_POST['btnSave'];
        if ($btnSave) {
            $id          = intval($_REQUEST['id']);
            $campus_code = $_POST['campus_code'];
            $campus_name = $_POST['campus_name'];
            $region_id   = $_POST['region_id'];
            $phone       = $_POST['phone'];
            $email       = $_POST['email'];
            $address     = $_POST['address'];
            $description = $_POST['description'];
            $sql         = "update fu_campus set region_id = '$region_id',campus_code = '$campus_code',campus_name = '$campus_name',phone = '$phone',email = '$email',address = '$address',description = '$description' where id = '$id'";
            $database->excute_non_query($sql);
            $msg = _("Saved");
        }
    }

}
class region_helper
{
    function get_region_list()
    {
        global $database;

        $sql = "SELECT id, region_name, region_code 
                FROM fu_region 
                WHERE is_delete = 0 
                ORDER BY id ASC";

        return $database->excute_query_return_array_list($sql);
    }
}

?>
