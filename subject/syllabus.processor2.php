<?php

include 'resource.inc';
include 'class/syllabus.class.php';
include 'class/gradegroup.class.php';
include 'class/grade.class.php';
include 'class/syllabusplan.class.php';
include 'class/session.class.php';
include '../group/class/group.class.php';

$total_number     = 0;
$obj_syllabus     = new syllabus();
$obj_gradegroup   = new gradegroup();
$obj_grade        = new grade();
$obj_syllabusplan = new syllabusplan();
$obj_session      = new session();
$ds               = array();
$dsGradeGroup     = array();
$dsGrade          = array();

$action = null;
$res    = null;

class syllabus_edit
{

    function pageload()
    {
        global $_POST, $action, $database, $obj_syllabus, $obj_gradegroup, $obj_grade, $obj_syllabusplan, $db_common_database;
        $obj_syllabus     = new syllabus();
        $obj_gradegroup   = new gradegroup();
        $obj_syllabusplan = new syllabusplan();
        $obj_grade        = new grade();

        $obj_syllabus->id = $_POST["syllabus_id"] ? $_POST["syllabus_id"] : ($_REQUEST["syllabus_id"] ? $_REQUEST["syllabus_id"] : '');

        $action   = trim(strtolower($_POST["syllabus_action"] ? $_POST["syllabus_action"] : ($_REQUEST["syllabus_action"] ? $_REQUEST["syllabus_action"] : '')));
        $back_url = $_REQUEST['subject_id'];
        switch ($action) {
            case 'dosavesyllabus':
                $obj_syllabus->Load($database);
                syllabus_edit::dosave();
                break;

            case 'dodeletesyllabus':
                $obj_syllabus->delete($database);
                echo "<script>location.href='subject.add.php?id=$back_url';</script>";
                break;

            default :
                $obj_syllabus->Load($database);
                break;
        }


        /** If syllabusplan for was submitted, run thiz function * */
        if (isset($_POST['updateSyllabusPlan']) && $_POST['updateSyllabusPlan'] == 1) {
            $obj_syllabusplan->Load($database);
            syllabus_edit::dosaveSyllabusPlan();
        }
        /** If gradegroup form was submitted, run this function * */
        if (isset($_POST['updateType']) && $_POST['updateType'] == 1) {
            $obj_syllabus->Load($database);
            syllabus_edit::dosaveGradeGroup();
        }

        /** If gradegroup form was submitted, run this function * */
        if (isset($_POST['updateGrade']) && $_POST['updateGrade'] == 1) {
            $obj_syllabus->Load($database);
            syllabus_edit::dosaveGrade();
        }

        if (isset($_GET['validate'])) {
            $obj_syllabus->Load($database);
            syllabus_edit::doValidate();
        }
    }

    /** When save syllabus, then create gradegroup, syllabus plan * */
    function dosave()
    {
        global $database, $obj_syllabus, $obj_gradegroup, $obj_syllabusplan, $dsGradeGroup, $dsSyllabusPlan, $dsGrade, $db_common_database;
        $syllabus_code_post = $_POST['syllabus_code'];
        $syllabus_id_post   = $_POST['syllabus_id'];

        $sql           = "Select syllabus_code from $db_common_database.t7_grade_syllabus where syllabus_code='$syllabus_code_post' and id != '$syllabus_id_post'";
        $syllabus_code = $database->excute_query_get_one_result($sql);

        if (!empty($syllabus_code)) {
            echo "<script type='text/javascript'>location.href='subject.add.php?existsyllabus=1'</script>";
        } else {
            $arrayField             = $obj_syllabus->fieldList;
            $obj_syllabus->isInsert = $_POST["isInsert"];

            /** Check for Save or Update */
            if ($obj_syllabus->isInsert == 0)
                $add = 0;
            else
                $add = 1;
            /**
             * Save syllabus to database
             */
            for ($i = 0, $n = count($arrayField); $i < $n; $i++) {
                $name                = $arrayField[$i];
                $obj_syllabus->$name = $_POST[$name];
            }
            if ($obj_syllabus->created_date == "" || $obj_syllabus->created_date == "0000-00-00" || $obj_syllabus->created_date == NULL)
                $obj_syllabus->created_date = date("Y-m-d");

            if ($_POST['inactive'] == "on")
                $obj_syllabus->inactive = 1;
            else
                $obj_syllabus->inactive = 0;

            if ($_POST['disable_view_file_staff'] == "on")
                $obj_syllabus->disable_view_file_staff = 1;
            else
                $obj_syllabus->disable_view_file_staff = 0;

            $subject = sql_row_keyed(sql_query("SELECT * FROM $db_common_database.fu_subject WHERE id='" . $obj_syllabus->subject_id . "'"), 0);

            $obj_syllabus->subject_name = $subject['subject_name'];
            $obj_syllabus->subject_code = $subject['subject_code'];

            $obj_syllabus->save($database);
            $syllabus_id = $obj_syllabus->id;

            //If update, then update all it child.
            if ($add == 0) {
                /** Load current gradegroup * */
                $_GET['syllabus_id'] = $obj_syllabus->id;
                gradegroup_list::loadDS();

                /** Load current syllabus plan * */
                syllabusplan_list::loadDS();

                /** Load all grade * */
                $creteria_and[] = (object)array("FieldName" => "syllabus_id", "FieldValue" => "$obj_syllabus->id", "Type" => 'eq');
                grade::GetList("*", "t7_grade", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGrade, $database, $total_number);

                sql_query("Update $db_common_database.t7_grade_group SET syllabus_name = '" . $obj_syllabus->syllabus_name . "' WHERE syllabus_id = " . $obj_syllabus->id);
                sql_query("Update $db_common_database.t7_grade SET syllabus_name = '" . $obj_syllabus->syllabus_name . "' WHERE syllabus_id = " . $obj_syllabus->id);
                sql_query("Update $db_common_database.t7_syllabus_plan SET syllabus_name = '" . $obj_syllabus->syllabus_name . "' WHERE syllabus_id = " . $obj_syllabus->id);

                // Create new grade groups, syllabus plans if user change num of gradegroup
                $j   = count($dsGradeGroup);
                $k   = count($dsSyllabusPlan);
                $add = 1;
            }

            $numOfGradeGroup = $obj_syllabus->number_group;
            $numOfSession    = $obj_syllabus->num_of_session;


            if ($add == 1) {
				$j   = count($dsGradeGroup);
                $k   = count($dsSyllabusPlan);
                while ($j < $numOfGradeGroup) {
                    $j++;
                    $obj_gradegroup->isInsert         = 1;
                    $obj_gradegroup->syllabus_id      = $obj_syllabus->id;
                    $obj_gradegroup->syllabus_name    = $obj_syllabus->syllabus_name;
                    $obj_gradegroup->grade_group_name = "Gradegroup " . $j;
                    $obj_gradegroup->subject_name     = $obj_syllabus->subject_name;
                    $obj_gradegroup->subject_id       = $obj_syllabus->subject_id;

                    $obj_gradegroup->save($database);
                }
                while ($k < $numOfSession) {
                    $k++;

                    $obj_syllabusplan->isInsert       = 1;
                    $obj_syllabusplan->syllabus_id    = $obj_syllabus->id;
                    $obj_syllabusplan->syllabus_name  = $obj_syllabus->syllabus_name;
                    $obj_syllabusplan->subject_name   = $obj_syllabus->subject_name;
                    $obj_syllabusplan->subject_id     = $obj_syllabus->subject_id;
                    $obj_syllabusplan->course_session = $k;
                    //$obj_syllabusplan->subject_code = $obj_syllabus->subject_code;

                    $obj_syllabusplan->session_type = 0;
                    $obj_syllabusplan->description  = "";

                    $obj_syllabusplan->save($database);
                }
            }


            echo "<script>location.href='subject.add.php?id=" . $obj_syllabus->subject_id . "&syllabus_id=" . $obj_syllabus->id . "';</script>";
        }

    }

    function dosaveGradeGroup()
    {
        global $database, $obj_syllabus, $db_common_database, $obj_gradegroup, $obj_grade;

        $obj_syllabus     = new syllabus();
        $obj_syllabus->id = $_POST['syllabus_id'];
        $obj_syllabus->Load($database);

        $count_deleted = 0;
        for ($j = 0; $j < $obj_syllabus->number_group; $j++) {

            $obj_gradegroup->id = $_POST['id' . $j];
            $skip               = 0;
            if ($_POST['deleteGradeGroup' . $j] == "on") {
                sql_query("DELETE FROM $db_common_database.t7_grade WHERE grade_group_id = " . $obj_gradegroup->id);
                $obj_gradegroup->delete($database);
                $count_deleted++;
                $skip = 1;
            }
            //Alway update
            $obj_gradegroup->isInsert = 0;
            $gradegroupFields         = $obj_gradegroup->fieldList;
            for ($k = 0; $k < count($gradegroupFields); $k++) {
                $fieldName                     = $gradegroupFields[$k];
                $obj_gradegroup->$fieldName    = $_POST[$fieldName . $j];
                $obj_gradegroup->syllabus_id   = $obj_syllabus->id;
                $obj_gradegroup->syllabus_name = $obj_syllabus->syllabus_name;
                $obj_gradegroup->subject_name  = $obj_syllabus->subject_name;
                $obj_gradegroup->subject_id    = $obj_syllabus->subject_id;
            }
            $obj_gradegroup->save($database);

            if ($skip == 0) {
                /** Count num of grade * */
                $creteria_and[] = (object)array("FieldName" => "grade_group_id", "FieldValue" => "$obj_gradegroup->id", "Type" => 'eq');
                grade::GetList("*", "t7_grade", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGrade, $database, $total_number);
                //Reset...
                $creteria_and = array();

                $numOfGrade[$j] = $obj_gradegroup->number_grade;
                $l              = count($dsGrade);
                while ($l < $numOfGrade[$j]) {
                    $l++;
                    $obj_grade->isInsert       = 1;
                    $obj_grade->syllabus_id    = $obj_gradegroup->syllabus_id;
                    $obj_grade->syllabus_name  = $obj_gradegroup->syllabus_name;
                    $obj_grade->grade_name     = $obj_gradegroup->grade_group_name . ' ' . $l;
                    $obj_grade->subject_name   = $obj_gradegroup->subject_name;
                    $obj_grade->subject_id     = $obj_gradegroup->subject_id;
                    $obj_grade->grade_group_id = $obj_gradegroup->id;
                    $obj_grade->weight         = round(($obj_gradegroup->weight / $obj_gradegroup->number_grade), 2);
                    $obj_grade->save($database);
                }
            }
        }
        $obj_syllabus->isInsert     = 0;
        $obj_syllabus->number_group = $obj_syllabus->number_group - $count_deleted;
        $obj_syllabus->save($database);
        echo "<script>location.href='subject.add.php?id=" . $_REQUEST['id'] . "&syllabus_id=" . $_REQUEST['syllabus_id'] . "&task=2';</script>";
    }

    function dosaveGrade()
    {
        global $database, $obj_syllabus, $obj_gradegroup, $obj_grade;

        /** Load syllabus * */
        $obj_syllabus     = new syllabus();
        $obj_syllabus->id = $_REQUEST['syllabus_id'];
        $obj_syllabus->Load($database);

        /** Load Grade Group * */
        $obj_gradegroup     = new gradegroup();
        $obj_gradegroup->id = $_REQUEST['gradegroupID'];
        $obj_gradegroup->Load($database);

        /** Loop through all grade * */
        for ($j = 0; $j < $obj_gradegroup->number_grade; $j++) {

            $obj_grade->id = $_POST['gradeID' . $j];
            $root_weight   = $_POST['weight' . $j];

            // If allow resit equal to on and it have't sub grade, create new subgrade
            if ($_POST['allow_resit' . $j] == "on" && $_POST['substitute_grade' . $j] == 0) {
                $obj_gradegroup->isInsert     = 0;
                $obj_gradegroup->number_grade = $obj_gradegroup->number_grade + 1;
                $obj_gradegroup->save($database);

                /** Double * */
                $obj_grade->isInsert         = 1;
                $obj_grade->syllabus_id      = $obj_syllabus->id;
                $obj_grade->syllabus_name    = $obj_syllabus->syllabus_name;
                $obj_grade->grade_group_id   = $obj_gradegroup->id;
                $obj_grade->grade_group_name = $obj_gradegroup->grade_group_name . $j;

                $obj_grade->minimum_required = $_POST['minimum_required' . $j];

                $obj_grade->grade_name    = $_POST['grade_name' . $j] . " (2nd)";
                $obj_grade->master_grade  = $_POST['gradeID' . $j];
                $obj_grade->is_final_exam = 1;


                $obj_grade->grade_type       = $_POST['grade_type' . $j];
                $obj_grade->duration         = $_POST['duration' . $j];
                $obj_grade->subject_name     = $obj_gradegroup->subject_name;
                $obj_grade->subject_id       = $obj_gradegroup->subject_id;
                $obj_grade->weight           = $root_weight;
                $obj_grade->allow_resit      = 0;
                $obj_grade->substitute_grade = 0;
                $obj_grade->grade_type       = 2;
                /** End Double * */
                $obj_grade->save($database);

                $sub_grade = $obj_grade->id;

                /** Then Update Master * */
                $obj_grade->isInsert         = 0;
                $obj_grade->id               = $_POST['gradeID' . $j];
                $obj_grade->grade_name       = $_POST['grade_name' . $j];
                $obj_grade->master_grade     = "";
                $obj_grade->allow_resit      = 1;
                $obj_grade->is_final_exam    = 1;
                $obj_grade->substitute_grade = $sub_grade;

                $obj_grade->syllabus_id      = $obj_syllabus->id;
                $obj_grade->syllabus_name    = $obj_syllabus->syllabus_name;
                $obj_grade->grade_group_name = $obj_gradegroup->grade_group_name . $j;
                $obj_grade->subject_name     = $obj_gradegroup->subject_name;
                $obj_grade->subject_id       = $obj_gradegroup->subject_id;
                $obj_grade->grade_type       = 0;
                $obj_grade->save($database);

                $doubled = 1;
            } else {

                //Alway update
                $obj_grade->isInsert = 0;

                $gradeFields = $obj_grade->fieldList;

                for ($k = 0; $k < count($gradeFields); $k++) {

                    $fieldName = $gradeFields[$k];

                    $obj_grade->$fieldName = $_POST[$fieldName . $j];

                    $obj_grade->grade_group_id = $obj_gradegroup->id;

                    //Save 0 or 1 to database
                    $obj_grade->allow_resit   = $_POST['allow_resit' . $j];
                    $obj_grade->is_final_exam = $_POST['is_final_exam' . $j];

                    if ($obj_grade->allow_resit == "on")
                        $obj_grade->allow_resit = 1;
                    else
                        $obj_grade->allow_resit = 0;
                    if ($obj_grade->is_final_exam == "on")
                        $obj_grade->is_final_exam = 1;
                    else
                        $obj_grade->is_final_exam = 0;

                    $obj_grade->syllabus_id      = $obj_syllabus->id;
                    $obj_grade->syllabus_name    = $obj_syllabus->syllabus_name;
                    $obj_grade->grade_group_name = $obj_gradegroup->grade_group_name . $j;
                    $obj_grade->subject_name     = $obj_gradegroup->subject_name;
                    $obj_grade->subject_id       = $obj_gradegroup->subject_id;
                }
                $obj_grade->save($database);
            }
        }
        echo "<script>location.href='subject.add.php?id=" . $_REQUEST['id'] . "&syllabus_id=" . $_REQUEST['syllabus_id'] . "&gradegroup=" . $obj_gradegroup->id . "&task=2';</script>";
    }

// End doSaveGrade

    /** Save Syllabus Plan * */
    function dosaveSyllabusPlan()
    {
        global $database, $obj_syllabus, $obj_syllabusplan, $db_common_database;
        $obj_syllabus     = new syllabus();
        $obj_syllabus->id = $_REQUEST['syllabus_id'];
        $obj_syllabus->Load($database);
        $count_deleted = 0;
        for ($j = 0; $j < $obj_syllabus->num_of_session; $j++) {

            $obj_syllabusplan->id = $_POST['syllabusPlanID' . $j];

            if ($_POST['deleteSyllabusPlan' . $j] == "on") {
                $obj_syllabusplan->delete($database);
                $count_deleted++;
            }
            //Alway update
            $obj_syllabusplan->isInsert = 0;

            $syllabusPlanFields = $obj_syllabusplan->fieldList;

            for ($k = 0; $k < count($syllabusPlanFields); $k++) {
                $fieldName                       = $syllabusPlanFields[$k];
                $obj_syllabusplan->$fieldName    = $_POST[$fieldName . $j];
                $obj_syllabusplan->syllabus_id   = $obj_syllabus->id;
                $obj_syllabusplan->syllabus_name = $obj_syllabus->syllabus_name;
                $obj_syllabusplan->subject_name  = $obj_syllabus->subject_name;
                $obj_syllabusplan->subject_id    = $obj_syllabus->subject_id;

                $obj_syllabusplan->tutor_required = $_POST['tutor_required' . $j];
                if ($obj_syllabusplan->tutor_required == "on")
                    $obj_syllabusplan->tutor_required = 1;
                else
                    $obj_syllabusplan->tutor_required = 0;
            }
            $obj_syllabusplan->save($database);
        }
        $obj_syllabus->isInsert       = 0;
        $obj_syllabus->num_of_session = $obj_syllabus->num_of_session - $count_deleted;
        $obj_syllabus->save($database);
        $sql = "UPDATE $db_common_database.t7_syllabus_plan a, $db_common_database.fu_subject b SET a.subject_code = b.subject_code WHERE a.subject_id = b.id";
        $database->excute_non_query($sql);

        $sql = "UPDATE $db_common_database.t7_syllabus_plan a, $db_common_database.session_type b SET a.description = b.session_type WHERE a.session_type = b.id AND a.session_type != 0";
        $database->excute_non_query($sql);

        $sql = "UPDATE $db_common_database.t7_syllabus_plan a, $db_common_database.t7_grade_syllabus b SET a.syllabus_code = b.syllabus_code WHERE a.syllabus_id = b.id";
        $database->excute_non_query($sql);

        echo "<script>location.href='subject.add.php?id=" . $_REQUEST['id'] . "&syllabus_id=" . $_REQUEST['syllabus_id'] . "&task=1';</script>";
    }

    /** Validate method * */
    function doValidate()
    {

        global $database, $obj_syllabus, $res, $obj_gradegroup, $color, $obj_grade, $obj_syllabusplan, $dsGradeGroup, $dsSyllabusPlan, $dsGrade, $totalGradeWeight, $total_err, $level, $err;

        /** Load current syllabus * */
        $obj_syllabus     = new syllabus();
        $obj_syllabus->id = $_REQUEST['syllabus_id'];
        $obj_syllabus->Load($database);

        /** Load current gradegroup * */
        gradegroup_list::loadDS();

        /** Load current syllabus plan * */
        syllabusplan_list::loadDS();

        /** Load all grade * */
        $creteria_and[] = (object)array("FieldName" => "syllabus_id", "FieldValue" => "$obj_syllabus->id", "Type" => 'eq');
        grade::GetList("*", "t7_grade", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGrade, $database, $total_number);

        /** For showing the result purpose * */
        $err       = "";
        $total_err = 0;
        $level     = 0;

        /** Kiểm tra điểm tối thiểu của syllabus * */
        if ($obj_syllabus->minimum_required < 0 || $obj_syllabus->minimum_required > 10) {
            $err .= _("Điểm tối thiểu của syllabus không hợp lệ. <br />");
            $total_err++;
        }
        /** Comparing gradegroup * */
        if (count($dsGradeGroup) != $obj_syllabus->number_group) {
            $err .= _("Gradegroups are not equal. <br />");
            $total_err++;
            /** Check the level * */
            if (count($dsGradeGroup) > $obj_syllabus->numbergroup) {
                $level += 2;
            } else {
                $level++;
            }
            $total_err++;
        }
        /** Comparing session * */
        if (count($dsSyllabusPlan) != $obj_syllabus->num_of_session) {
            $err .= _("Sessions are not equal. <br />");
            /** Check the level * */
            if (count($dsSyllabusPlan) > $obj_syllabus->num_of_session) {
                $level += 2;
            } else {
                $level++;
            }
            $total_err++;
        }

        /** Checking weight * */
        $totalWeight = 0;
        for ($i = 0; $i <= $obj_syllabus->number_group; $i++) {
            $totalWeight += $dsGradeGroup[$i]->weight;
        }
        if ($totalWeight != 100) {
            $err   .= _("Tổng trọng số của các nhóm đầu điểm không bằng 100%. <br />");
            $level += 2;
            $total_err++;
        }

        /** Checking grade weight * */
        for ($j = 0; $j <= count($dsGradeGroup); $j++) {
            $totalGradeWeight[$j] = 0;
            if ($dsGradeGroup[$j]->minimum_required < 0 || $dsGradeGroup[$j]->minimum_required > 10) {
                $err .= sprintf(_("Điểm tối thiểu của nhóm đầu điểm <strong>%s</strong> không hợp lệ. <br />"), $dsGradeGroup[$j]->grade_group_name);
                $total_err++;
            }
            for ($k = 0; $k <= count($dsGrade); $k++) {
                if ($dsGrade[$k]->grade_group_id == $dsGradeGroup[$j]->id) {
                    if ($dsGrade[$k]->master_grade == 0) {
                        $totalGradeWeight[$j] += $dsGrade[$k]->weight;
                        // Kiểm tra điểm tối thiểu của từng đầu điểm
                        if ($dsGrade[$k]->minimum_required < 0 || $dsGrade[$k]->minimum_required > 10) {
                            $err .= sprintf(_("Điểm tối thiểu của đầu điểm <strong>%s</strong> không hợp lệ. <br />"), $dsGrade[$k]->grade_name);
                            $total_err++;
                        }
                    }
                }
            }
            if ($totalGradeWeight[$j] != $dsGradeGroup[$j]->weight) {
                $err .= sprintf(_("Tổng trọng số của các điểm trong một nhóm <strong>%s</strong> cộng lại không bằng trọng số của nhóm. <br />"), $dsGradeGroup[$j]->grade_group_name);
                if ($totalGradeWeight[$j] > $dsGradeGroup[$j]->weight) {
                    $level += 2;
                } else {
                    $level++;
                }
                $total_err++;
            }
        }
        /** Print the error color result * */
        $color = "#6b90da";
        if ($level > 0 && $level <= 4)
            $color = "orange";
        if ($level > 4)
            $color = "red";
    }

}

/* * ******************* EOF *********************************************************** */
?><?php

class gradegroup_list
{

    function pageload()
    {
        //Describe global variables first
        global $database, $msg, $obj_gradegroup, $action;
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
            default :
                break;
        }
        gradegroup_list::loadDS();
    }

    function loadDS()
    {
        global $database, $total_number, $search_value, $dsGradeGroup, $objpagenav;
        $OrderBy           = "";
        $NumOfItemsPerPage = 100;
        //Get search value to show the result
        $search_value = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        //Creteria AND OR
        $creteria_or  = array();
        $creteria_and = array();
        $syllabus_id  = $_GET['syllabus_id'];

        if ($syllabus_id == "" || $syllabus_id == null)
            return;

        $creteria_and[] = (object)array("FieldName" => "syllabus_id", "FieldValue" => "$syllabus_id", "Type" => 'eq');
        $PageNo         = $_POST["gradegroup_pageno"] ? $_POST["gradegroup_pageno"] : ($_REQUEST["gradegroup_pageno"] ? $_REQUEST["gradegroup_pageno"] : 1);
        $NumberOfPages  = null;
        gradegroup::GetList("*", "t7_grade_group", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGradeGroup, $database, $total_number);
        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "gradegroup");
    }

}

?><?php

class grade_list
{

    function pageload()
    {
        //Describe global variables first
        global $database, $msg, $obj_grade, $obj_grade_group, $action, $grade_group_name;
        $obj_grade_group     = new gradegroup();
        $obj_grade_group->id = $_REQUEST['gradegroup'];
        $obj_grade_group->Load($database);
        $grade_group_name = $obj_grade_group->grade_group_name;
        $obj_grade        = new grade();
        $obj_grade->id    = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $action           = trim(strtolower($_POST["gradeAction"] ? $_POST["gradeAction"] : ($_REQUEST["gradeAction"] ? $_REQUEST["gradeAction"] : '')));

        switch ($action) {
            case 'dodelete':
                $obj_grade->delete($database);
                $msg = "Delete completed";
                break;
            default :
                break;
        }
        grade_list::loadDS();
    }

    function loadDS()
    {
        global $database, $total_number, $search_value, $dsGrade;
        $OrderBy           = "grade_name";
        $NumOfItemsPerPage = 100;
        $search_value      = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or       = array();
        $creteria_and      = array();
        $grade_group_id    = $_GET['gradegroup'];

        if ($grade_group_id == "" || $grade_group_id == null)
            return;

        $creteria_and[]    = (object)array("FieldName" => "grade_group_id", "FieldValue" => "$grade_group_id", "Type" => 'eq');
        $PageNo            = $_POST["grade_pageno"] ? $_POST["grade_pageno"] : ($_REQUEST["grade_pageno"] ? $_REQUEST["grade_pageno"] : 1);
        $NumberOfPages     = null;
        $NumOfItemsPerPage = 30;

        grade::GetList("*", "t7_grade", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsGrade, $database, $total_number);
    }
}

?>
<?php

class syllabusplan_list
{
    function pageload()
    {
        //Describe global variables first
        global $database, $msg, $obj_syllabusplan, $action;
        //Load class syllabus
        $obj_syllabusplan = new syllabusplan();
        //Load ID of obj_syllabus
        $obj_syllabusplan->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        //Load action
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));

        //Switch action
        switch ($action) {
            case 'dodelete':
                $obj_syllabusplan->delete($database);
                $msg = "Deleted successfully";
                break;
            default :
                break;
        }
        syllabusplan_list::loadDS();
    }

    function loadDS()
    {
        global $database, $total_number, $search_value, $dsSyllabusPlan, $objpagenav;
        $OrderBy           = "course_session";
        $NumOfItemsPerPage = 100;
        $search_value      = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or       = array();
        $creteria_and      = array();
        $syllabus_id       = $_GET['syllabus_id'];
        $creteria_and[]    = (object)array("FieldName" => "syllabus_id", "FieldValue" => "$syllabus_id", "Type" => 'eq');
        $PageNo            = $_POST["syllabus_pageno"] ? $_POST["syllabus_pageno"] : ($_REQUEST["syllabus_pageno"] ? $_REQUEST["syllabus_pageno"] : 1);
        $NumberOfPages     = null;
        $test              = syllabusplan::GetList("*", "t7_syllabus_plan", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $dsSyllabusPlan, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "syllabusplan");
    }
}

?>