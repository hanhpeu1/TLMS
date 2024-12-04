<?php
include "../log/class/log.class.php";
include 'class/attend_teacher.class.php';
include 'resource.inc';

$total_number = 0;
$aut          = getAuthorised();
$ds           = array();
$msg          = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$action       = $_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '');

$search_value = "";
$table        = "";
$ds           = array();
$res          = null;
$login        = get_form_var('login', 'string');
$syllabusClass   = new sclass();

class attend_teacher_list
{

    function pageload()
    {
        global $database, $msg, $action;

        $obj_attend_teacher     = new attend_teacher();
        $obj_attend_teacher->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $obj_attend_teacher->Load($database);
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));
        switch ($action) {
            case 'dodelete':
                $obj_attend_teacher->delete($database);
                $msg = "<span style='color: red;'>Delete Success.</span>";
            default :
                break;
        }
        attend_teacher_list::loadDS();
    }

    function loadDS()
    {
        global $database, $total_number, $search_value, $ds, $objpagenav, $checkPermissionConnectAllData;
        $userLogin = $_SESSION['UserName'];

        $OrderBy           = "id desc ";
        $NumOfItemsPerPage = 50;
        $search_value      = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or       = array();
        $creteria_and      = array();

        $group_id       = $_REQUEST["group_id"];
        $campus_id      = $_REQUEST["campus_id"];
        $teacher        = $_REQUEST["teacher"];

        if (!$checkPermissionConnectAllData) {
            $creteria_and[] = (object)array("FieldName" => "attend_teacher.campus_id", "FieldValue" => "SELECT a.id FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' ", "Type" => 'IN');
        }

        if ($campus_id) {
            $creteria_and[] = (object)array("FieldName" => "observation_teacher.campus_id", "FieldValue" => $campus_id, "Type" => "eq");
        }

        if ($group_id) {
            $creteria_and[] = (object)array("FieldName" => "group_id", "FieldValue" => $group_id, "Type" => 'eq');
        }

        if ($teacher) {
            $creteria_and[] = (object)array("FieldName" => "teacher_login", "FieldValue" => $teacher, "Type" => 'eq');
        }

        $PageNo        = $_POST["group_pageno"] ? $_POST["group_pageno"] : ($_REQUEST["group_pageno"] ? $_REQUEST["group_pageno"] : 1);
        $NumberOfPages = null;

        attend_teacher::GetList("", "attend_teacher", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "group");
        $res        = $database->_cursor;
    }

}

class attend_teacher_edit
{
    function pageload()
    {
        global $action, $syllabusClass, $db_common_database, $database;

        $syllabusClass                 = new sclass();
        $syllabusClass->tableName      = "$db_common_database.t7_grade_syllabus";
        $syllabusClass->fieldName      = "syllabus_name";
        $syllabusClass->aliasFieldName = "syllabus_name";
        $syllabusClass->fieldValue     = "id";
        $syllabusClass->strWhere       = " 1=1 ";
        $syllabusClass->strOrder       = 'subject_code asc';
        $syllabusClass->getList($database);

        $action = $_REQUEST['action'] ? $_REQUEST['action'] : ($_POST['action'] ? $_POST['action'] : $action);
        switch ($action) {
            case 'attend_teacher_add':
                attend_teacher_edit::attend_teacher_add();
                break;
        }
    }

    function attend_teacher_add()
    {
        global $database, $msg;
        $observationId        = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id             = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $teacher_name         = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login        = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed        = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name        = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login       = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link         = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson               = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $strength_comment     = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment  = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));


        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (`observation_template`, `group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `offline_cau_hoi_1`, 
                       `offline_cau_hoi_2`, `offline_cau_hoi_3`, `offline_cau_hoi_4`, `offline_cau_hoi_5`, `offline_cau_hoi_6`, `offline_cau_hoi_7`, `offline_cau_hoi_8`, `offline_cau_hoi_9`, `offline_cau_hoi_10`, `offline_cau_hoi_11`, `offline_cau_hoi_12`, 
                       `offline_cau_hoi_13`, `offline_cau_hoi_14`, `offline_cau_hoi_15`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `online_cau_hoi_12`, 
                       `online_cau_hoi_13`, `online_cau_hoi_14`, `online_cau_hoi_15` ,`strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`)
            VALUES
                ('$observation_template', '$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step', '$offline_cau_hoi_1', 
                                   '$offline_cau_hoi_2', '$offline_cau_hoi_3', '$offline_cau_hoi_4', '$offline_cau_hoi_5', '$offline_cau_hoi_6', '$offline_cau_hoi_7', '$offline_cau_hoi_8', '$offline_cau_hoi_9', '$offline_cau_hoi_10', '$offline_cau_hoi_11', '$offline_cau_hoi_12', 
                                   '$offline_cau_hoi_13', '$offline_cau_hoi_14', '$offline_cau_hoi_15', '$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11', '$online_cau_hoi_12', 
                                   '$online_cau_hoi_13', '$online_cau_hoi_14', '$online_cau_hoi_15' ,'$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '0');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql           = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set observation_template= '$observation_template', group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step',offline_cau_hoi_1='$offline_cau_hoi_1',offline_cau_hoi_2='$offline_cau_hoi_2',offline_cau_hoi_3='$offline_cau_hoi_3',offline_cau_hoi_4='$offline_cau_hoi_4',offline_cau_hoi_5='$offline_cau_hoi_5',
                    offline_cau_hoi_6='$offline_cau_hoi_6',offline_cau_hoi_7='$offline_cau_hoi_7',offline_cau_hoi_8='$offline_cau_hoi_8',offline_cau_hoi_9='$offline_cau_hoi_9',offline_cau_hoi_10='$offline_cau_hoi_10',offline_cau_hoi_11='$offline_cau_hoi_11',offline_cau_hoi_12='$offline_cau_hoi_12'
                     ,offline_cau_hoi_13='$offline_cau_hoi_13',offline_cau_hoi_14='$offline_cau_hoi_14',offline_cau_hoi_15='$offline_cau_hoi_15',online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11',online_cau_hoi_12='$online_cau_hoi_12'
                     ,online_cau_hoi_13='$online_cau_hoi_13',online_cau_hoi_14='$online_cau_hoi_14',online_cau_hoi_15='$online_cau_hoi_15',strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking'
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_attend_teacher.php?insert=true&id=' . $observationId);
        }
    }

}

?>