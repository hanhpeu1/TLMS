<?php
include "resource.inc";
$ds = array();
$msg = "";
$selected_permission = new permission();

class permission_add {

    function pageload() {
        global $database, $msg, $selected_permission, $db_common_host, $db_common_login, $db_common_password, $db_common_database;


        $action = $_POST["action"] ? $_POST["action"] : $_REQUEST["action"] ? $_REQUEST["action"] : "";
        switch ($action) {
            case "delete":
                $id = $_POST["id"];
                $permission = new permission();
                $permission->id = $_POST["id"];
                $permission->Delete($database);
                $msg = _("Đã xóa quyền hạn");
                break;
            case "save":
                $permission_name = $_POST['permission_name'];
                $permission_name_old = $_POST['permission_name_old'];
                $permission_title = $_POST['permission_title'];
                $permission_description = $_POST['permission_description'];
                //check empty
                if ($permission_name == "") {
                    $msg = _("Tên quyền hạn không đúng");
                    break;
                }
                if ($permission_title == "") {
                    $msg = _("Tiêu đề quyền hạn không đúng");
                    break;
                }

                $permission = new permission();
                $permission->permission_name = $permission_name;
                //if add new, check thiss permission is exist
                if ($_POST["id"] < 1) {
                    $permission->LoadbyWhere(" permission_name='$permission_name'", $database);
                    if ($permission->id > 0) {
                        $msg = _("Đã tồn tại quyền hạn này");
                        break;
                    }
                }
                $permission->permission_title = $permission_title;
                $permission->permission_description = $permission_description;
                if ($_POST["id"]) {
                    $permission->id = $_POST["id"];
                    $permission->isInsert = 0;
                    $sql = "update dra_t1_role_permission set permission_name='$permission_name' where permission_name ='$permission_name_old'";
                    $database->excute_non_query($sql);
                }
                $permission->save($database);
                
                $msg = _("Đã lưu quyền hạn");
                
                break;
        }
        $id = $_REQUEST['id'] ? $_REQUEST['id'] : $permission->id;
        if ($id) {
            $selected_permission->id = $id;
            $selected_permission->Load($database);
        }
        permission_list::getList();
    }

}

class permission_list {

    function getList() {
        global $database, $ds;
        $permission = new permission();
        $order_by = "permission_title";
        $permission->GetList("", "dra_t1_permission", $cretiria_AND, $cretiria_OR, $order_by, $num_of_item_per_page, $page_no, $num_of_page, $ds, $database, $total_number);
    }

}

?>
