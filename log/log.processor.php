<?php

//all global variable to prepare data for html page
include 'class/log.class.php';
include 'resource.inc';
/* List initial */
$total_number = 0;
$aut = getAuthorised();
$obj = new log();
$Lbunit = array();
$ds = array();
$msg = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$DonVi = "";
$action = null;
$role = new sclass();
$user_level = 1;
$obj_user = null;
$search_value = "";
$res = null;
$login = get_form_var('login', 'string');

//-------------------------------------------------


class log_list {

    function pageload() {
        global $role, $database, $msg, $objdoe, $action, $Lbunit, $strIDs, $DonVi, $res;
        $passive = $_REQUEST["passive"] ? $_REQUEST["passive"] : 0;
        $obj_log = new log();
        $action = trim(strtolower($_POST["log_action"] ? $_POST["log_action"] : ($_REQUEST["log_action"] ? $_REQUEST["log_action"] : '')));
        switch ($action) {
            case 'dodelete':
                $objdoe->delete($database);
                $msg = "Delete completed";
                common::Redirect(common::refineParamenter('', ''));
            case 'donew':
                $objdoe->id = 0;
            case 'doedit':
                $objdoe->Load($database);
                break;
            case 'dosave':
                break;
            case 'docancel':
                $objdoe->id = 0;
            default :
                break;
        }
        if (!$passive)
            log_list::loadDS();
        else
            log_list::loadDSPassive();
    }

    function loadDS() {
        global $database, $total_number, $log_level, $search_value, $ds, $obj_log, $objpagenav, $strIDs, $DonVi, $login;
        $OrderBy = " log_time desc ";
        $NumOfItemsPerPage = 500;
        $object_name = $_POST['object_name'] ? $_POST['object_name'] : ($_REQUEST["object_name"] ? $_REQUEST["object_name"] : '');
        $object_id = $_POST['object_id'] ? $_POST['object_id'] : ($_REQUEST["object_id"] ? $_REQUEST["object_id"] : '');
        $log_time = $_POST['log_time'] ? $_POST['log_time'] : ($_REQUEST["log_time"] ? $_REQUEST["log_time"] : '');
        $actor = $_POST['actor'] ? $_POST['actor'] : ($_REQUEST["actor"] ? $_REQUEST["actor"] : '');
        $action = $_POST['action'] ? $_POST['action'] : ($_REQUEST["action"] ? $_REQUEST["action"] : '');
        $creteria_or = array();
        $creteria_and = array();
        $creteria_and[] = (object) array("FieldName" => "object_name", "FieldValue" => $object_name, "Type" => 'eq');
        $creteria_and[] = (object) array("FieldName" => "object_id", "FieldValue" => $object_id, "Type" => 'eq');
        $creteria_and[] = (object) array("FieldName" => "log_time", "FieldValue" => $log_time, "Type" => 'like');
        $creteria_and[] = (object) array("FieldName" => "actor", "FieldValue" => $actor, "Type" => 'eq');
        $creteria_and[] = (object) array("FieldName" => "action", "FieldValue" => $action, "Type" => 'eq');

        $PageNo = $_POST["log_pageno"] ? $_POST["log_pageno"] : ($_REQUEST["log_pageno"] ? $_REQUEST["log_pageno"] : 1);
        $NumberOfPages = null;
        log::GetList("", "system_log", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);
        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "log");
    }

    function loadDSPassive() {
        global $database, $total_number, $log_level, $search_value, $ds, $obj_log, $objpagenav, $strIDs, $DonVi, $login;
        $OrderBy = "log_time desc";
        $NumOfItemsPerPage = 500;

        $relation_login = $_POST['relation_login'] ? $_POST['relation_login'] : ($_REQUEST["relation_login"] ? $_REQUEST["relation_login"] : '1');

        $creteria_or = array();
        $creteria_and = array();
        $creteria_and[] = (object) array("FieldName" => "relation_login", "FieldValue" => $relation_login, "Type" => 'eq');

        $PageNo = $_POST["log_pageno"] ? $_POST["log_pageno"] : ($_REQUEST["log_pageno"] ? $_REQUEST["log_pageno"] : 1);
        $NumberOfPages = null;
        log::GetList("", "system_log", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);
        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "log");
    }

}

?>