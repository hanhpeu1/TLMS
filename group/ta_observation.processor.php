<?php
include "../log/class/log.class.php";
include 'class/observation.class.php';
include 'resource.inc';

$total_number = 0;
$aut = getAuthorised();
$ds = array();
$msg = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$action = $_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '');

$search_value = "";
$table = "";
$ds = array();
$res = null;
$login = get_form_var('login', 'string');

class observation_list
{

    function pageload($numberOfPage = 50)
    {
        global $database, $msg, $action;

        $obj_observation = new observation();
        $obj_observation->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $obj_observation->Load($database);
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));
        switch ($action) {
            case 'dodelete':
                $teacher_login = $obj_observation->teacher_login;
                $obj_observation->delete($database);
                $avg_ranking = 1;
                $sql = "select (sum(actual_score)/count(*)) from observation_ta where teacher_login = '$teacher_login'";
                $avg_score = $database->excute_query_get_one_result($sql);
                $avg_score = round($avg_score);
                if ($avg_score < 14) {
                    $avg_ranking = 1;
                } else if ($avg_score >= 15 && $avg_score <= 18) {
                    $avg_ranking = 2;
                } else if ($avg_score >= 19 && $avg_score <= 22) {
                    $avg_ranking = 3;
                } else if ($avg_score >= 23 && $avg_score <= 26) {
                    $avg_ranking = 4;
                } else if ($avg_score >= 27) {
                    $avg_ranking = 5;
                }

                $sql = "update observation_ta set avg_ranking = '$avg_ranking' where teacher_login = '$teacher_login'";
                $database->excute_non_query($sql);
                $msg = "<span style='color: red;'>Delete Observation Success.</span>";
            default :
                break;
        }
        observation_list::loadDS($numberOfPage);
    }

    function loadDS($numberOfPage)
    {
        global $database, $total_number, $search_value, $ds, $objpagenav, $checkPermissionConnectAllData;
        $userLogin = $_SESSION['UserName'];
        $NumOfItemsPerPage = $numberOfPage;
        $OrderBy = "id desc ";
        $search_value = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or = array();
        $creteria_and = array();

        $group_id = $_REQUEST["group_id"];
        $campus_id = $_REQUEST["campus_id"];
        $teacher = $_REQUEST["teacher"];
        $ranking = $_REQUEST["ranking"];
        $from_date = $_REQUEST["from_date"];
        $to_date = $_REQUEST["to_date"];
        $observer_login = $_REQUEST["observer_login"];
        $status = $_REQUEST["status"];

        if (!$checkPermissionConnectAllData) {
            $creteria_and[] = (object)array("FieldName" => "observation_ta.campus_id", "FieldValue" => "SELECT a.id FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' ", "Type" => 'IN');
        }

        if ($campus_id) {
            $creteria_and[] = (object)array("FieldName" => "observation_ta.campus_id", "FieldValue" => $campus_id, "Type" => "eq");
        }

        if ($group_id) {
            $creteria_and[] = (object)array("FieldName" => "group_id", "FieldValue" => $group_id, "Type" => 'eq');
        }

        if ($teacher) {
            $creteria_and[] = (object)array("FieldName" => "teacher_login", "FieldValue" => $teacher, "Type" => 'eq');
        }

        if ($ranking) {
            $creteria_and[] = (object)array("FieldName" => "ranking", "FieldValue" => $ranking, "Type" => 'eq');
        }

        if (isset($_REQUEST["status"])) {
            $creteria_and[] = (object)array("FieldName" => "status", "FieldValue" => $status, "Type" => 'eq');
        }

//        if (!empty($from_date)) {
//            $creteria_and[] = (object)array("FieldName" => "STR_TO_DATE( date_observed, '%d/%m/%Y' )", "FieldValue" => "'" . common::ConvertDateXuoi($from_date) . "'", "Type" => 'gt');
//        }
//
//        if (!empty($to_date)) {
//            $creteria_and[] = (object)array("FieldName" => "STR_TO_DATE( date_observed, '%d/%m/%Y' )", "FieldValue" => "'" . common::ConvertDateXuoi($to_date) . "'", "Type" => 'lt');
//        }
        if (!empty($from_date)) {
            $creteria_and[] = (object)array(
                "FieldName" => "STR_TO_DATE(LEFT(date_observed, 10), '%d/%m/%Y')",
                "FieldValue" => "'" . common::ConvertDateXuoi($from_date) . "'",
                "Type" => 'gt'
            );
        }

        if (!empty($to_date)) {
            $creteria_and[] = (object)array(
                "FieldName" => "STR_TO_DATE(LEFT(date_observed, 10), '%d/%m/%Y')",
                "FieldValue" => "'" . common::ConvertDateXuoi($to_date) . "'",
                "Type" => 'lt'
            );
        }

        if (!empty($observer_login)) {
            $creteria_and[] = (object)array("FieldName" => "observer_login", "FieldValue" => $observer_login, "Type" => 'eq');
        }

        $PageNo = $_POST["group_pageno"] ? $_POST["group_pageno"] : ($_REQUEST["group_pageno"] ? $_REQUEST["group_pageno"] : 1);
        $NumberOfPages = null;

        observation::GetList("", "observation_ta", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "group");

        $res = $database->_cursor;
    }

}

$arr_addnew = array();

class observation_edit
{
    function pageload()
    {
        global $action;

        $action = $_REQUEST['action'] ? $_REQUEST['action'] : ($_POST['action'] ? $_POST['action'] : $action);
        switch ($action) {
            case 'ta_observation_add_new_2025':
                observation_edit::ta_observation_add_new_2025('draft');
                break;
            case 'ta_observation_add_send_new_2025':
                observation_edit::ta_observation_add_new_2025('send');
                break;
        }
    }

    function ta_observation_add_new_2025($btn_status)
    {
        global $database, $msg;
        // Lấy dữ liệu từ form
        if($btn_status == 'draft') {
            $status = 1;
        }elseif ($btn_status == 'send') {
            $status = 2;
        }
        $observationId          = mysql_real_escape_string(trim($_REQUEST['id']));
        $ta_name                = mysql_real_escape_string(trim($_REQUEST['ta_name']));
        $observer_name          = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observation_type       = mysql_real_escape_string(trim($_REQUEST['observation_type']));
        $date_observed          = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $campus_id                 = mysql_real_escape_string(trim($_REQUEST['campus_id']));
        $group_id               = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $student_attendance     = mysql_real_escape_string(trim($_REQUEST['student_attendance']));
        $video_link             = mysql_real_escape_string(trim($_REQUEST['video_link']));

        $ta_staffing_control    = mysql_real_escape_string(trim($_REQUEST['ta_staffing_control']));
        $professionalism        = mysql_real_escape_string(trim($_REQUEST['professionalism']));
        $attitude_communication = mysql_real_escape_string(trim($_REQUEST['attitude_communication']));
        $language_proficiency   = mysql_real_escape_string(trim($_REQUEST['language_proficiency']));
        $support_cooperation    = mysql_real_escape_string(trim($_REQUEST['support_cooperation']));
        $student_support        = mysql_real_escape_string(trim($_REQUEST['student_support']));

        $strengths              = mysql_real_escape_string(trim($_REQUEST['strengths']));
        $areas_of_improvement   = mysql_real_escape_string(trim($_REQUEST['areas_of_improvement']));

        $ta_login   = mysql_real_escape_string(trim($_REQUEST['ta_login']));
        $ta_code   = mysql_real_escape_string(trim($_REQUEST['ta_code']));
        $observation_template = 1;
        $is_read = 0;
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));

        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $ta_email = mysql_real_escape_string(trim($_REQUEST['ta_email']));
        $version = 1;


        // Nếu isInsert == 1 → INSERT
        if ($_REQUEST['isInsert'] == 1) {
            $sql = "INSERT INTO `observation_ta` (
                    ta_name, observer_name, date_observed, campus_id, group_id,observation_type,
                    student_attendance, video_link, ta_staffing_control,
                    professionalism, attitude_communication, language_proficiency,
                    support_cooperation, student_support, strengths,
                    areas_of_improvement,
                              observation_template,
                              ta_login,
                              ta_code,
                              status,
                              observer_login,
                              total_score,
                              actual_score,
                              rating,
                              ranking,
                              is_read,
                              version,
                              ta_email
                    
                ) VALUES (
                    '$ta_name','$observer_name','$date_observed','$campus_id','$group_id',$observation_type,
                    '$student_attendance','$video_link', '$ta_staffing_control',
                    '$professionalism', '$attitude_communication','$language_proficiency',
                    '$support_cooperation', '$student_support', '$strengths',
                    '$areas_of_improvement','$observation_template','$ta_login','$ta_code','$status',
                    '$observer_login','$total_score','$actual_score','$rating','$ranking','$is_read','$version','$ta_email'
                )";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_ta a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Insert successful.</span>";
//            xử lý ranking
            $avg_ranking = 1;
            $sql = "select (sum(actual_score)/count(*)) from observation_ta where ta_login = '$ta_login'";
            $avg_score = $database->excute_query_get_one_result($sql);
            $avg_score = round($avg_score);
            if ($avg_score <= 2) {
                $avg_ranking = 2;
            } else if ($avg_score >= 3 && $avg_score <= 5) {
                $avg_ranking = 3;
            } else if ($avg_score >= 6 && $avg_score <= 8) {
                $avg_ranking = 4;
            } else if ($avg_score >= 9) {
                $avg_ranking = 5;
            }
            $sql = "update observation_ta set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where ta_login = '$ta_login'";
            $database->excute_non_query($sql);
            header('Location: add_ta_observation_new_2025.php?insert=true&id=' . $observationId);
            exit;
        }else {// Ngược lại → UPDATE
            $sql = "UPDATE `observation_ta` SET
                    ta_name='$ta_name',
                    observer_name='$observer_name',
                    date_observed='$date_observed',
                    campus_id='$campus_id',
                    group_id='$group_id',
                    observation_type='$observation_type',
                    student_attendance='$student_attendance',
                    video_link='$video_link',
                    ta_staffing_control='$ta_staffing_control',
                    professionalism='$professionalism',
                    attitude_communication='$attitude_communication',
                    language_proficiency='$language_proficiency',
                    support_cooperation='$support_cooperation',
                    student_support='$student_support',
                    strengths='$strengths',
                    areas_of_improvement='$areas_of_improvement',
                    observation_template='$observation_template',
                    ta_login='$ta_login',
                    ta_code='$ta_code',
                    status='$status',
                    observer_login='$observer_login',
                    total_score='$total_score',
                    actual_score='$actual_score',
                    rating='$rating',
                    ranking='$ranking',
                    is_read='$is_read',
                    version='$version'

                WHERE id='$observationId'";

            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

    }
}
?>
