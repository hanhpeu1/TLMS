<?php

include "resource.inc";
include_once "../user/user_authorization.php";
$area_id     = 0;
$area_list   = null;
$campus_list = array();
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
        $sql         = "select * from fu_campus where is_deleted < 1 order by id asc";
        $campus_list = $database->excute_query_return_array_list($sql);
    }
}

class campus_add
{

    function pageload()
    {
        global $database, $msg;

        $btnSave = $_POST['btnSave'];
        if ($btnSave) {
            $campus_code = $_POST['campus_code'];
            $campus_name = $_POST['campus_name'];
            $phone       = $_POST['phone'];
            $email       = $_POST['email'];
            $address     = $_POST['address'];
            $description = $_POST['description'];
            $sql         = "insert into fu_campus(campus_code,campus_name,phone,email,address,description)
                values('$campus_code','$campus_name','$phone','$email','$address','$description')";
            $database->excute_non_query($sql);
            $msg = _("Saved");
        }
    }

}


class campus_update
{

    function pageload()
    {
        global $database, $msg;

        $btnSave = $_POST['btnSave'];
        if ($btnSave) {
            $id          = intval($_REQUEST['id']);
            $campus_code = $_POST['campus_code'];
            $campus_name = $_POST['campus_name'];
            $phone       = $_POST['phone'];
            $email       = $_POST['email'];
            $address     = $_POST['address'];
            $description = $_POST['description'];
            $sql         = "update fu_campus set campus_code = '$campus_code',campus_name = '$campus_name',phone = '$phone',email = '$email',address = '$address',description = '$description' where id = '$id'";
            $database->excute_non_query($sql);
            $msg = _("Saved");
        }
    }

}
?>
