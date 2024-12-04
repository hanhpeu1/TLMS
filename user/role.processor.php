<?php
     
include "resource.inc";
$msg = "";
$msgSyn= "";
$ds_permission = array();
$selected_role = new role();
$array_role_permission = array();
$ds_role = array();
$ds_user_in_role = array();

class role_showlist {

    function page_load() {
        global $database, $msg, $selected_role, $ds_role, $ds_user_in_role, $db_common_host, $db_common_login,$db_common_password, $msgSyn;
        //get role list
        role_showlist::get_list();
        //get the selected role
        $id = $_REQUEST['id'];
        if ($id > 0) {
            $selected_role = new role();
            $selected_role->id = $id;
            $selected_role->Load($database);
        } else {
            if (count($ds_role) > 0) {
                $selected_role = $ds_role[0];
            }
        }
        //add user to role
        $action = $_POST['action'];
        switch ($action) {
            case "add":
                role_showlist::add_user_to_role();
                break;
            case "remove":
                role_showlist::remove_user_from_role();
                break;
            case "delete":
                role_showlist::delete_role();
                //refresh the role list
                role_showlist::get_list();
                break;
            case "synCampus":
               if (!empty($_POST["campus"])) {
                   
                $sql = "SELECT * FROM `dra_t1_role`";
                $dra_t1_role = $database->excute_query_return_array_list($sql); 
                
                $sql = "SELECT * FROM `dra_t1_permission` ORDER BY `permission_title` ASC";
                $dra_t1_permission = $database->excute_query_return_array_list($sql);
                
                $sql = "SELECT * FROM `dra_t1_role_permission`";
                $dra_t1_role_permission = $database->excute_query_return_array_list($sql);
                
                foreach ($_POST["campus"] as $databaseCampus) {
                    $objDatabaseCampus = new dbmodule($db_common_host, $db_common_login, $db_common_password, $databaseCampus);
                    $sql = "TRUNCATE dra_t1_user_role_history";
                    $objDatabaseCampus->excute_non_query($sql);
                    $sql = "INSERT INTO dra_t1_user_role_history SELECT * FROM dra_t1_user_role";
                    $objDatabaseCampus->excute_non_query($sql);
                    
                    $sql = "TRUNCATE dra_t1_user_role";
                    $objDatabaseCampus->excute_non_query($sql);
                    
                    $sql = "TRUNCATE dra_t1_permission";
                    $objDatabaseCampus->excute_non_query($sql);
                    
                    $sql = "TRUNCATE dra_t1_role";
                    $objDatabaseCampus->excute_non_query($sql);
                    
                    $sql = "TRUNCATE dra_t1_role_permission";
                    $objDatabaseCampus->excute_non_query($sql);
                    
                    foreach ($ds_role as $ids_role) {
                        $sql = "INSERT INTO dra_t1_role(role_name, role_alias, role_description, is_active) VALUES ('".$ids_role->role_name."','".$ids_role->role_alias."','".$ids_role->role_description."','".$ids_role->is_active."')";
                        $objDatabaseCampus->excute_non_query($sql);
                    }
                    
                    foreach ($dra_t1_permission as $idra_t1_permission) {
                        $sql = "INSERT INTO dra_t1_permission( permission_name, permission_title, permission_description) VALUES ('".$idra_t1_permission->permission_name."','".$idra_t1_permission->permission_title."','".$idra_t1_permission->permission_description."')";
                        $objDatabaseCampus->excute_non_query($sql);
                    }
                    
                    foreach ($dra_t1_role_permission as $idra_t1_role_permission) {
                        $sql = "insert into dra_t1_role_permission(role_alias,permission_name)values('".$idra_t1_role_permission->role_alias."','".$idra_t1_role_permission->permission_name."')";
                        $objDatabaseCampus->excute_non_query($sql);
                    }
                    
                    $sql = "INSERT INTO dra_t1_user_role SELECT * FROM dra_t1_user_role_history";
                    $objDatabaseCampus->excute_non_query($sql);
                    $msgSyn = _("Đã đồng bộ thành công");
                }
               }
                break;
        }
        //get list of user in selected role
        if ($selected_role->id) {
            $sql = "select concat(trim(u.user_surname),' ',trim(concat(trim(u.user_middlename),' ',trim(u.user_givenname)))) as fullname, u.user_login as user_login, u.user_email from fu_user u,dra_t1_user_role ur where u.user_login=ur.user_login and ur.role_alias='$selected_role->role_alias'";
            $ds_user_in_role = $database->excute_query_return_array_list($sql);
        }
    }

    function delete_role() {
        global $database;
        $selected_role = new role();
        $selected_role->id = $_POST['selected_role_id'];
        $selected_role->Delete($database);
        if (mysql_affected_rows($database->_connection)) {
            $msg = _("Đã xóa vai trò");
        }
    }

    function remove_user_from_role() {
        global $database, $msg, $selected_role;
        $user_login = $_POST['selected_user_login'];
        $role_id = $selected_role->id;
        $role_alias = $selected_role->role_alias;
        $sql = "delete from dra_t1_user_role where user_login='$user_login' and role_alias = '$role_alias'";
        $exist = $database->excute_non_query($sql);
        if (mysql_affected_rows($database->_connection)) {
            $msg = _("Đã xóa người dùng khỏi vai trò");
        } else {
            $msg = _("Không tìm thấy người dùng ") . $user_login;
        }
    }

    function add_user_to_role() {
        global $database, $msg, $selected_role;
        $user_login = $_POST['user_login'];
        $role_alias = $selected_role->role_alias;
        //check if user has in the role
        $sql = "select count(*) from dra_t1_user_role where user_login='$user_login' and role_alias='$role_alias'";
        $exist = $database->excute_query_get_one_result($sql);
        if ($exist) {
            $msg = _("Người dùng đã có vai trò này.");
            return;
        }
        $sql = "insert into dra_t1_user_role(user_login,role_alias) values('$user_login','$role_alias')";
        $exist = $database->excute_non_query($sql);
        if (mysql_insert_id($database->_connection)) {
            $msg = _("Đã thêm người dùng vào vai trò");
        } else {
            $msg = _("Đã có lỗi xảy ra");
        }
    }

    function get_list() {
        global $database, $ds_role;
        $role = new role();
        $order_by = "role_name";
        $role->GetList("", "dra_t1_role", $cretiria_AND, $cretiria_OR, $order_by, $num_of_item_per_page, $page_no, $num_of_page, $ds_role, $database, $total_number);
    }

}

class role_add {

    function page_load() {
        global $database, $msg, $selected_role, $array_role_permission;
        $id = $_POST['id'] ? $_POST['id'] : $_REQUEST['id'];

        if ($id > 0) {
            $selected_role->id = $id;
            $selected_role->load($database);
        }
        $action = $_POST['action'];
        switch ($action) {
            case "save":
                $role_name = $_POST['role_name'];
                $role_name_old = $_POST['role_name_old'];
                $role_description = $_POST['role_description'];
                //check empty
                if ($role_name == "") {
                    $msg = _("Tên vai trò không được để trống");
                    break;
                }
                if ($role_description == "") {
                    $msg = _("Mô tả vai trò không được để trống");
                    break;
                }
                $is_active = $_POST['is_active'];

                $selected_role->role_name = $role_name;
                $selected_role->role_alias = alias($role_name);
                $selected_role->role_description = $role_description;
                $selected_role->is_active = $is_active == 1 ? 1 : 0;
                if ($id > 0) {//edit
                    $selected_role->isInsert = 0;
                }
                $selected_role->save($database);
                if ($selected_role->id) {
                    //save cac permission cua role nay
                    $sql = "delete from dra_t1_role_permission where role_alias='".alias($role_name_old)."'";
                    $database->excute_non_query($sql);
                    $sql = "delete from dra_t1_role_permission where role_alias='".alias($role_name)."'";
                    $database->excute_non_query($sql);
                    $sql = "update dra_t1_user_role set role_alias = '".alias($role_name)."' where role_alias='".alias($role_name_old)."'";
                    $database->excute_non_query($sql);
                    
                    $list_permission_names = $_POST['list_permission_names'];
                    for ($i = 0; $i < count($list_permission_names); $i++) {
                        $permission_name = $list_permission_names[$i];
                        $post_permission_name = $_POST['permission_name_' . $permission_name];
                        if (!empty($post_permission_name)) {
                            $sql = "insert into dra_t1_role_permission(role_alias,permission_name)values('".alias($role_name)."','$post_permission_name')";
                            $database->excute_non_query($sql);
                        }
                    }
                }
                $msg = _("Đã lưu vai trò");
                break;
        }
        permission_list::getList();
        $sql = "select permission_id, permission_name from dra_t1_role_permission where role_alias='$selected_role->role_alias'";
        $permission_list = $database->excute_query_return_array_list($sql);
        $array_role_permission = array();
        for ($i = 0; $i < count($permission_list); $i++) {
            $permission_name = $permission_list[$i]->permission_name;
            $array_role_permission[$permission_name] = 1;
        }
    }

}

class permission_list {

    function getList() {
        global $database, $ds_permission;
        $permission = new permission();
        $order_by = "permission_title";
        $permission->GetList("", "dra_t1_permission", $cretiria_AND, $cretiria_OR, $order_by, $num_of_item_per_page, $page_no, $num_of_page, $ds_permission, $database, $total_number);
    }

}

?>