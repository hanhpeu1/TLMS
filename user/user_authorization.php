<?php

include "class/role.class.php";
include "class/permission.class.php";
include "class/user.class.php";

$database = new dbmodule($db_host, $db_login, $db_password, $db_database);

function getPermission()
{
    global $database;
    if (isset($_SESSION["UserPermission"])) {
//        return;
    }
    $userPermission = array();
    $username       = $_SESSION["UserName"];
    if ($username) {
        //get all role of this user
        $ds         = array();
        $sql        = "select * from dra_t1_user_role where user_login='$username'";
        $ds         = $database->excute_query_return_array_list($sql);
        $permission = array();
        for ($i = 0; $i < count($ds); $i++) {//get all permission
            $userRole           = $ds[$i];
            $roleId             = $userRole->role_id;
            $role_alias         = $userRole->role_alias;
            $rolePermissionList = array();
            $sql                = "select * from dra_t1_role_permission rp,dra_t1_permission p where rp.permission_name=p.permission_name and rp.role_alias='$role_alias'";
            $rolePermissionList = $database->excute_query_return_array_list($sql);
            for ($j = 0; $j < count($rolePermissionList); $j++) {//get all permission name and put it into Session
                $objRolePermission = $rolePermissionList[$j];
                $userPermission[]  = $objRolePermission->permission_name;
            }
        }
        $_SESSION["UserPermission"] = $userPermission;
    }
}

function checkPermission($permission)
{
    global $database;
    getPermission();
    $userPermission = $_SESSION["UserPermission"];

    $n = count($userPermission);
    for ($i = 0; $i < $n; $i++) {
        if ($permission == $userPermission[$i] . "")
            return true;
    }
    return false;
}

function checkPermissionOfUser($permissionName, $username)
{
    global $database;

    if ($username) {
        //get all role of this user
        $sql = "select * from dra_t1_user_role where user_login='$username'";
        $ds  = $database->excute_query_return_array_list($sql);

        $userPermission = array();
        for ($i = 0; $i < count($ds); $i++) {//get all permission
            $userRole           = $ds[$i];
            $role_alias         = $userRole->role_alias;
            $sql                = "select * from dra_t1_role_permission rp,dra_t1_permission p where rp.permission_name=p.permission_name and rp.role_alias='$role_alias'";
            $rolePermissionList = $database->excute_query_return_array_list($sql);
            for ($j = 0; $j < count($rolePermissionList); $j++) {//get all permission name and put it into Session
                $objRolePermission = $rolePermissionList[$j];
                $userPermission[]  = $objRolePermission->permission_name;
            }
        }
        $_SESSION["UserPermissionCheck"] = $userPermission;
    }

    $userPermissionCheck = $_SESSION["UserPermissionCheck"];
    $n                   = count($userPermissionCheck);
    for ($i = 0; $i < $n; $i++) {
        if ($permissionName == $userPermissionCheck[$i] . "")
            return true;
    }

    return false;
}

function checkPermissionAndExit($permission)
{
    global $database;
    if ($_SESSION["UserName"] == "superadmin")
        return;
    getPermission();
    $userPermission = $_SESSION["UserPermission"];
    $n              = count($userPermission);
    for ($i = 0; $i < $n; $i++) {
        if ($permission == $userPermission[$i] . "")
            return;
    }
    header("Location: ../access_denied.php");
}

?>
