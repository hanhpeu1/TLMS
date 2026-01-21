<?php

include 'resource.inc';
include 'class/subject.class.php';
include "../optimization/database_refine_cached_field.php";

$total_number = 0;
$obj_subject  = new subject();
$ds           = array();
$msg          = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$DonVi        = "";
$action       = null;
$res          = null;

class subject_list
{

    function pageload()
    {
        global $database, $msg, $action, $db_common_database;

        $obj_subject     = new subject();
        $obj_subject->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $action          = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));

        switch ($action) {
            case 'dodelete':
                $sql                    = "select * FROM $db_common_database.t7_grade_syllabus where subject_id=" . $obj_subject->id;
                $checkSyllabusInSubject = $database->excute_query_return_record($sql);
                if (!empty($checkSyllabusInSubject)) {
                    $msg = "Đã tồn tại Syllabus trong môn học, phải xoá Syllabus trước khi xoá môn học.";
                    break;
                } else {
                    $obj_subject->delete($database);
                    $msg = "Deleted successfully!!!";
                    break;
                }
            default :
                break;
        }
        subject_list::loadDS();
    }

    function loadDS()
    {

        global $database, $total_number, $search_value, $ds, $objpagenav, $s_id, $dsLevel, $db_common_database;
        $checkPermissionConnectAllData = checkPermission("conect_all_data");

        $OrderBy           = "ordering asc";
        $NumOfItemsPerPage = 50;
        $creteria_or       = array();
        $creteria_and      = array();

        /** When Get Subject ID * */
        $s_id = $_POST["subject_id"] ? $_POST["subject_id"] : ($_REQUEST["subject_id"] ? $_REQUEST["subject_id"] : '');
        if (isset($s_id)) {
            $creteria_and[] = (object)array("FieldName" => "id", "FieldValue" => "$s_id", "Type" => 'eq');
        }

        /** When get filter * */
        $department_id = $_REQUEST['department'];
        $level_list    = $_REQUEST['level'];

        if (isset($department_id) && $department_id != 0) {
            $creteria_and[] = (object)array("FieldName" => "department_id", "FieldValue" => "$department_id", "Type" => 'eq');
        }
        if (isset($level_list) && $level_list != 0) {
            $creteria_and[] = (object)array("FieldName" => "level", "FieldValue" => "$level_list", "Type" => 'eq');
        }
        if ($checkPermissionConnectAllData) {

        } else {
            $creteria_and[] = (object)array("FieldName" => "inactive", "FieldValue" => "1", "Type" => '<>');
        }
        /** When get Search Value * */
        if (isset($_REQUEST['svalue'])) {
            $search_value = $_REQUEST["svalue"] ? trim($_REQUEST["svalue"]) : '';
            if (!empty($search_value)) {
                $creteria_and[] = (object)array("FieldName" => "subject_code ", "FieldValue" => "$search_value", "Type" => 'like');
            }
        }
        $PageNo = $_POST["subject_pageno"] ? $_POST["subject_pageno"] : ($_REQUEST["subject_pageno"] ? $_REQUEST["subject_pageno"] : 1);

        $NumberOfPages = null;

        subject::GetList("*", "fu_subject", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        subject::GetLevelList($dsLevel, $database);

        function get_total_syllabus($subject_id)
        {
            global $db_common_database;
            $syllabus = sql_query("SELECT syllabus_name, id, status, syllabus_code FROM $db_common_database.t7_grade_syllabus WHERE subject_id='" . $subject_id . "' order by id desc");
            for ($i = 0; ($row = sql_row_keyed($syllabus, $i)); $i++) {
                $syllabus_code = trim($row['syllabus_code']);
                echo "<a href='subject.add.php?id=$subject_id&syllabus_id=" . $row['id'] . "'>" . $syllabus_code . "</a>";
//                if (!empty($syllabus_code)) {
//                    echo " <strong>(" . $syllabus_code . ')</strong>';
//                }
                echo "<br />";
            }
        }

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "subject");
    }

}

class subject_edit
{

    function pageload()
    {

        global $obj_subject, $database;

        $obj_subject = new subject();

        $obj_subject->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $action          = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));

        switch ($action) {
            case 'dosave':
                $obj_subject->Load($database);
                subject_edit::dosave();
                break;
            case 'dosave_document':
            default :
                $obj_subject->Load($database);
                break;
        }
    }

    function dosave()
    {
        global $database, $obj_subject, $msg;

        $subject_code       = $_POST['subject_code'];
        $sql_select_subject = "Select id,subject_name,num_of_credit from fu_subject where subject_code='$subject_code'";
        $infoSubject        = $database->excute_query_return_record($sql_select_subject);
        if (!empty($infoSubject) && $_POST["isInsert"] == 1) {
            echo "<script type='text/javascript'>location.href='subject.add.php?exist=1'</script>";
        } else {
            $arrayField            = $obj_subject->fieldList;
            $obj_subject->isInsert = $_POST["isInsert"];
            for ($i = 0, $n = count($arrayField); $i < $n; $i++) {
                $name               = $arrayField[$i];
                $obj_subject->$name = $_POST[$name];
            }

            $obj_subject->subject_name       = $_POST['subject_name'];
            $obj_subject->subject_name_en    = $_POST['subject_name'];
            $obj_subject->short_name         = $_POST['short_name'];
            $obj_subject->skill_code         = $_POST['skill_code'];
            $obj_subject->num_of_credit      = $_POST['num_of_credit'];
            $obj_subject->ordering           = $_POST['ordering'];
            if ($_POST['inactive'] == "on")
                $obj_subject->inactive = 1;
            else
                $obj_subject->inactive = 0;

            if ($_POST['is_public'] == "on")
                $obj_subject->is_public = 1;
            else
                $obj_subject->is_public = 0;

            $obj_subject->lastmodifier_login = $_SESSION['UserName'];
            $obj_subject->save($database);

            /** Also save syllabus, syllabus plan, gradegroup, grade * */
            $subject_name = $obj_subject->subject_name;
            $subject_id   = $obj_subject->id;

            $strSQL  = "UPDATE t7_grade SET subject_name = '" . $subject_name . "' WHERE subject_id = " . $subject_id;
            $strSQL2 = "UPDATE t7_grade_group SET subject_name = '" . $subject_name . "' WHERE subject_id = " . $subject_id;
            $strSQL3 = "UPDATE t7_syllabus_plan SET subject_name = '" . $subject_name . "' WHERE subject_id = " . $subject_id;
            $strSQL4 = "UPDATE t7_grade_syllabus SET subject_name = '" . $subject_name . "' WHERE subject_id = " . $subject_id;

            sql_query($strSQL);
            sql_query($strSQL2);
            sql_query($strSQL3);
            sql_query($strSQL4);

            $msg = "<script type='text/javascript'>location.href='subject.add.php?id=" . $obj_subject->id . "&save=1'</script>";
        }
    }

}
class subject_list_public
{

    function pageload()
    {
        global $database, $msg, $action, $db_common_database;

        $obj_subject     = new subject();
        $obj_subject->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $action          = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));

        switch ($action) {
            case 'dodelete':
                $sql                    = "select * FROM $db_common_database.t7_grade_syllabus where subject_id=" . $obj_subject->id;
                $checkSyllabusInSubject = $database->excute_query_return_record($sql);
                if (!empty($checkSyllabusInSubject)) {
                    $msg = "Đã tồn tại Syllabus trong môn học, phải xoá Syllabus trước khi xoá môn học.";
                    break;
                } else {
                    $obj_subject->delete($database);
                    $msg = "Deleted successfully!!!";
                    break;
                }
            default :
                break;
        }
        subject_list_public::loadDS();
    }

    function loadDS()
    {

        global $database, $total_number, $search_value, $ds, $objpagenav, $s_id, $dsLevel, $db_common_database;
        $checkPermissionConnectAllData = checkPermission("conect_all_data");

        $OrderBy           = "ordering asc";
        $NumOfItemsPerPage = 50;
        $creteria_or       = array();
        $creteria_and      = array();

        /** When Get Subject ID * */
        $s_id = $_POST["subject_id"] ? $_POST["subject_id"] : ($_REQUEST["subject_id"] ? $_REQUEST["subject_id"] : '');
        $creteria_and[] = (object)array("FieldName" => "is_public", "FieldValue" => 1, "Type" => 'eq');
        if (isset($s_id)) {
            $creteria_and[] = (object)array("FieldName" => "id", "FieldValue" => "$s_id", "Type" => 'eq');
        }

        /** When get filter * */
        $department_id = $_REQUEST['department'];
        $level_list    = $_REQUEST['level'];

        if (isset($department_id) && $department_id != 0) {
            $creteria_and[] = (object)array("FieldName" => "department_id", "FieldValue" => "$department_id", "Type" => 'eq');
        }
        if (isset($level_list) && $level_list != 0) {
            $creteria_and[] = (object)array("FieldName" => "level", "FieldValue" => "$level_list", "Type" => 'eq');
        }
        if ($checkPermissionConnectAllData) {

        } else {
            $creteria_and[] = (object)array("FieldName" => "inactive", "FieldValue" => "1", "Type" => '<>');
        }
        /** When get Search Value * */
        if (isset($_REQUEST['svalue'])) {
            $search_value = $_REQUEST["svalue"] ? trim($_REQUEST["svalue"]) : '';
            if (!empty($search_value)) {
                $creteria_and[] = (object)array("FieldName" => "subject_code ", "FieldValue" => "$search_value", "Type" => 'like');
            }
        }
        $PageNo = $_POST["subject_pageno"] ? $_POST["subject_pageno"] : ($_REQUEST["subject_pageno"] ? $_REQUEST["subject_pageno"] : 1);

        $NumberOfPages = null;

        subject::GetList("*", "fu_subject", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        subject::GetLevelListPublic($dsLevel, $database);

        function get_total_syllabus($subject_id)
        {
            global $db_common_database;
            $syllabus = sql_query("SELECT syllabus_name, id, status, syllabus_code FROM $db_common_database.t7_grade_syllabus WHERE subject_id='" . $subject_id . "' order by id desc");
            for ($i = 0; ($row = sql_row_keyed($syllabus, $i)); $i++) {
                $syllabus_code = trim($row['syllabus_code']);
                echo "<a href='subject.add.php?id=$subject_id&syllabus_id=" . $row['id'] . "'>" . $syllabus_code . "</a>";
//                if (!empty($syllabus_code)) {
//                    echo " <strong>(" . $syllabus_code . ')</strong>';
//                }
                echo "<br />";
            }
        }

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "subject");
    }

}
?>