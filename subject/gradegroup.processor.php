<?php

//all global variable to prepare data for html page
include 'resource.inc';
include 'class/gradegroup.class.php';
include 'class/grade.class.php';

$total_number = 0;
$obj_gradegroup = new gradegroup();
$obj_grade = new grade();


$Lbunit = array();

$dsGradeGroup = array();
$dsGrade = array();

$msg = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');

$action = null;

$res = null;

class gradegroup_list {

    function pageload() {
        //Describe global variables first
        global $role, $database, $msg, $obj_gradegroup, $action, $Lbunit, $strIDs, $DonVi, $res;

        //Load class syllabus
        $obj_gradegroup = new gradegroup();

        //Load ID of obj_syllabus
        $obj_gradegroup->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');

        //Load action
        $action = trim(strtolower($_POST["gradeGroupAction"] ? $_POST["gradeGroupAction"] : ($_REQUEST["gradeGroupAction"] ? $_REQUEST["gradeGroupAction"] : '')));

        //Switch action
        switch ($action) {

            //If Delete then do immediately
            case 'dodelete':
                $obj_gradegroup->delete($database);
                $msg = "Delete completed";
                break;

            //If donew then
            case 'donew':
                $obj_gradegroup->id = 0;

            case 'doedit':
                $obj_gradegroup->Load($database);
                break;

            case 'dosave':
                break;

            case 'docancel':
                $obj_gradegroup->id = 0;

            default :
                break;
        }
        gradegroup_list::loadDS();

        if (isset($_GET['num']))
            echo gradegroup_list::loadGrade('syllabus');
    }

    function loadDS() {

        global $database, $total_number, $search_value, $dsGradeGroup, $obj_grade_group, $objpagenav, $strIDs, $DonVi;

        $OrderBy = "";
        $NumOfItemsPerPage = 30;

        //I don't know what does thiz mean...
        ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');

        //Get search value to show the result
        $search_value = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');

        //Creteria AND OR
        $creteria_or = array();
        $creteria_and = array();

        $syllabus_id = $_GET['id'];

        if ($syllabus_id == "" || $syllabus_id == null)
            return;

        $creteria_and[] = (object) array("FieldName" => "syllabus_id", "FieldValue" => "$syllabus_id", "Type" => 'eq');

        $PageNo = $_POST["gradegroup_pageno"] ? $_POST["gradegroup_pageno"] : ($_REQUEST["gradegroup_pageno"] ? $_REQUEST["gradegroup_pageno"] : 1);

        $NumberOfPages = null;

        $test = gradegroup::GetList("*", "t7_grade_group", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGradeGroup, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "gradegroup");
    }

    function loadGrade($page) {

        global $database, $total_number, $search_value, $dsGrade, $obj_grade_group, $objpagenav, $strIDs, $DonVi;

        $OrderBy = "";

        $NumOfItemsPerPage = 10;

        ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');

        $search_value = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');

        $creteria_or = array();

        $creteria_and = array();

        if ($page == "gradegroup") {
            $grade_group_id = $_GET['id'];
        } else {
            $grade_group_id = $_GET['gradegroup'];
        }

        if ($grade_group_id == "" || $grade_group_id == null)
            return;

        $creteria_and[] = (object) array("FieldName" => "grade_group_id", "FieldValue" => "$grade_group_id", "Type" => 'eq');

        $PageNo = $_POST["grade_pageno"] ? $_POST["grade_pageno"] : ($_REQUEST["grade_pageno"] ? $_REQUEST["grade_pageno"] : 1);

        $NumberOfPages = null;

        $test = gradegroup::GetList("*", "t7_grade", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGrade, $database, $total_number);
    }

}

class gradegroup_edit {

    function pageload() {

        global $ds_user, $res, $aut, $subject, $total_record, $campus_ids, $login, $role, $aut, $database, $obj_gradegroup, $controlname, $Lbunit, $LbLoai, $DonVi, $Lbvu;

        $obj_gradegroup = new gradegroup();

        // $obj_grade = new grade();

        $obj_gradegroup->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');

        $action = trim(strtolower($_POST["gradeGroupAction"] ? $_POST["gradeGroupAction"] : ($_REQUEST["gradeGroupAction"] ? $_REQUEST["gradeGroupAction"] : '')));

        switch ($action) {

            case 'dosave':

                $obj_gradegroup->Load($database);

                gradegroup_edit::dosave();

                break;

            case 'doupdate':

                $obj_gradegroup->Load($database);
                gradegroup_edit::doUpdate();
                break;
            default :
                $obj_gradegroup->Load($database);
                break;
        }

        if (isset($_GET['num']))
            echo gradegroup_list::loadGrade('gradegroup');
    }

    /**
     * Just insert
     */
    function dosave() {

        global $database, $obj_gradegroup, $obj_grade, $msg, $res;

        $arrayField = $obj_gradegroup->fieldList;

        $obj_gradegroup->isInsert = $_POST["isInsert"];

        $checkInsert = $obj_gradegroup->isInsert;

        for ($i = 0, $n = count($arrayField); $i < $n; $i++) {

            $name = $arrayField[$i];
            $obj_gradegroup->$name = $_POST[$name];
        }

        $subject = sql_row_keyed(sql_query("SELECT * FROM fu_subject WHERE id='" . $obj_gradegroup->subject_id . "'"), 0);

        $obj_gradegroup->subject_name = $subject['subject_name'];

        $syllabus = sql_row_keyed(sql_query("SELECT * FROM t7_grade_syllabus WHERE id='" . $obj_gradegroup->syllabus_id . "'"), 0);

        $obj_gradegroup->syllabus_name = $syllabus['syllabus_name'];

        $obj_gradegroup->save($database);


        $numOfGrade = $_REQUEST['number_grade'];

        while ($j < $numOfGrade) {
            $j++;
            $obj_grade->isInsert = 1;

            $obj_grade->grade_group_id = $obj_gradegroup->id;

            $obj_grade->grade_name = $obj_gradegroup->grade_group_name . $j;

            $obj_grade->weight = floor($obj_gradegroup->weight / $obj_gradegroup->number_grade);

            $obj_grade->minimum_required = $obj_gradegroup->minimum_required;

            $obj_grade->save($database);
        }

        //echo round($obj_gradegroup->weight / $obj_gradegroup->number_grade);
        //echo $obj_gradegroup->grade_group_name;

        $msg = "<script type='text/javascript'>
                    location.href= 'gradegroup.add.php?id=" . trim($obj_gradegroup->id) . "&syllabus_id=" . trim($obj_gradegroup->syllabus_id) . "&num=$numOfGrade';
                </script>";
    }

    /**
     *  Just update
     */
    function doUpdate() {
        global $database, $obj_gradegroup, $obj_grade, $msg, $res;

        $arrayField = $obj_gradegroup->fieldList;

        $obj_gradegroup->isInsert = 0;

        for ($i = 0, $n = count($arrayField); $i < $n; $i++) {

            $name = $arrayField[$i];
            $obj_gradegroup->$name = $_POST[$name];
        }

        $subject = sql_row_keyed(sql_query("SELECT * FROM fu_subject WHERE id='" . $obj_gradegroup->subject_id . "'"), 0);

        $obj_gradegroup->subject_name = $subject['subject_name'];

        $syllabus = sql_row_keyed(sql_query("SELECT * FROM t7_grade_syllabus WHERE id='" . $obj_gradegroup->syllabus_id . "'"), 0);

        $obj_gradegroup->syllabus_name = $syllabus['syllabus_name'];

        $obj_gradegroup->save($database);

        $numOfGrade = $_REQUEST['number_grade'];

        for ($j = 0; $j < $numOfGrade; $j++) {

            if ($_POST['grade_name' . $j] != "") {

                $obj_grade->id = $_POST['gradeId' . $j];
                //Alway update
                $obj_grade->isInsert = 0;

                $gradeFields = $obj_grade->fieldList;

                for ($k = 0; $k < count($gradeFields); $k++) {

                    $fieldName = $gradeFields[$k];

                    $obj_grade->$fieldName = $_POST[$fieldName . $j];

                    $obj_grade->grade_group_id = $obj_gradegroup->id;
                }
                $obj_grade->save($database);
            } else {
                $obj_grade->isInsert = 1;

                $obj_grade->grade_group_id = $obj_gradegroup->id;

                $obj_grade->grade_name = $obj_gradegroup->grade_group_name . ($j + 1);

                $obj_grade->weight = floor($obj_gradegroup->weight / $obj_gradegroup->number_grade);

                $obj_grade->minimum_required = $obj_gradegroup->minimum_required;

                $obj_grade->save($database);
            }
        }

        $msg = "<script type='text/javascript'>
                    location.href= 'gradegroup.add.php?id=" . trim($obj_gradegroup->id) . "&syllabus_id=" . trim($obj_gradegroup->syllabus_id) . "&num=$numOfGrade';
                </script>";
    }

    /**
     * This function was deprecated!
     */
    function dosaveGrade() {

        $numOfGrade = $_REQUEST['number_grade'];

        for ($j = 0; $j < $numOfGrade; $j++) {

            if ($_POST['grade_name' . $j] != "") {

                $obj_grade->id = $_POST['gradeId' . $j];
                //Alway update
                $obj_grade->isInsert = 0;

                $gradeFields = $obj_grade->fieldList;

                for ($k = 0; $k < count($gradeFields); $k++) {

                    $fieldName = $gradeFields[$k];

                    $obj_grade->$fieldName = $_POST[$fieldName . $j];

                    $obj_grade->grade_group_id = $obj_gradegroup->id;
                }
                $obj_grade->save($database);
            }
        }
    }

}

?>