<?php
include "../log/class/log.class.php";
include 'class/observation.class.php';
include 'resource.inc';

$total_number = 0;
$aut = getAuthorised();
$ds = array();
$region_list = array();
$msg = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$action = $_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '');

$search_value = "";
$table = "";
$ds = array();
$res = null;
$login = get_form_var('login', 'string');
if (isset($_POST['teacher_feedback_content']) && !empty($_POST['teacher_feedback_content'])) {
    $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
    $feedback = $_POST['teacher_feedback_content'];
    $sql = "update observation_teacher set teacher_feedback_content = '$feedback' where id = $observationId";
    $database->excute_non_query($sql);
}
if (isset($_POST['observer_feedback_content']) && !empty($_POST['observer_feedback_content'])) {
    $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
    $feedback = $_POST['observer_feedback_content'];
    $sent_start_date = $_POST['sent_start_date'];
    $sql = "update observation_teacher set observer_feedback_content = '$feedback', sent_start_date = '$sent_start_date' where id = $observationId";
    $database->excute_non_query($sql);
}
if (isset($_POST['teacher_feedback_status']) && !empty($_POST['teacher_feedback_status'])) {
    $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
    $status = $_POST['teacher_feedback_status'];
    $sql = "update observation_teacher set teacher_feedback_status = '$status' where id = $observationId";
    $database->excute_non_query($sql);
}


class observation_list
{
    function pageload($numberOfPage = 50)
    {
        global $database, $msg, $action, $region_list;
        $regionHelper = new region_helper();
        $region_list = $regionHelper->get_region_list();
        $obj_observation = new observation();
        $obj_observation->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $obj_observation->Load($database);
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));
        switch ($action) {
            case 'dorestore':
                if (basename($_SERVER['PHP_SELF']) == 'observation_show_delete.php') {
                    $observationId = intval($_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : 0));
                    if ($observationId <= 0) {
                        $msg = "<span style='color: red;'>Observation not found.</span>";
                        break;
                    }

                    $userLoginRole = mysql_real_escape_string($_SESSION['UserName']);
                    $isAdminOrTlqm = false;
                    if ($userLoginRole == 'superadmin') {
                        $isAdminOrTlqm = true;
                    } else {
                        $sqlCheckRole = "SELECT role_alias FROM dra_t1_user_role WHERE user_login = '$userLoginRole' AND LOWER(role_alias) = 'tlqm' LIMIT 1";
                        $checkRole = $database->excute_query_return_record($sqlCheckRole);
                        if ($checkRole) {
                            $isAdminOrTlqm = true;
                        }
                    }

                    if ($isAdminOrTlqm && (checkPermission("group_delete") || checkPermission("group_delete_abs_approve"))) {
                        $userLoginRestore = mysql_real_escape_string($_SESSION['UserName']);
                        $sql = "SELECT CONCAT(TRIM(user_surname),' ',TRIM(user_middlename),' ',TRIM(user_givenname)) FROM fu_user WHERE user_login = '$userLoginRestore'";
                        $user_restore = trim($database->excute_query_get_one_result($sql));
                        if (empty($user_restore)) {
                            $user_restore = $_SESSION['UserName'];
                        }
                        $user_restore = mysql_real_escape_string($user_restore);

                        $sql = "update observation_teacher set is_delete = 0, user_restores = '$user_restore' where id = '$observationId' and is_delete = 1";
                        $database->excute_non_query($sql);
                        $msg = "<span style='color: red;'>Restore Observation Success.</span>";
                        unset($_GET['action'], $_GET['id'], $_REQUEST['action'], $_REQUEST['id']);
                        $redirectUrl = 'observation_show_delete.php';
                        if (!empty($_GET)) {
                            $redirectUrl .= '?' . http_build_query($_GET);
                        }
                        header("Location: " . $redirectUrl);
                        exit;
                    } else {
                        $msg = "<span style='color: red;'>You do not have permission to restore observation.</span>";
                    }
                    break;
                }
            case 'dodelete':
                $observationId = intval($_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : 0));
                $userLoginDelete = mysql_real_escape_string($_SESSION['UserName']);
                $sql = "SELECT CONCAT(TRIM(user_surname),' ',TRIM(user_middlename),' ',TRIM(user_givenname)) FROM fu_user WHERE user_login = '$userLoginDelete'";
                $user_delete = trim($database->excute_query_get_one_result($sql));
                if (empty($user_delete)) {
                    $user_delete = $_SESSION['UserName'];
                }
                $user_delete = mysql_real_escape_string($user_delete);

                $sql = "select teacher_login from observation_teacher where id = '$observationId' and (is_delete = 0 or is_delete is null)";
                $teacher_login = mysql_real_escape_string($database->excute_query_get_one_result($sql));

                $sql = "select teacher_feedback_status from observation_teacher where id = '$observationId' and (is_delete = 0 or is_delete is null)";
                $teacher_feedback_status = $database->excute_query_get_one_result($sql);

                if ($observationId <= 0 || empty($teacher_login)) {
                    $msg = "<span style='color: red;'>Observation not found.</span>";
                    break;
                }

                if ($teacher_feedback_status == 1) {
                    if (checkPermission("group_delete_abs_approve")) {
                        $sql = "update observation_teacher set is_delete = 1, date_delete = NOW(), user_delete = '$user_delete' where id = '$observationId' and (is_delete = 0 or is_delete is null)";
                        $database->excute_non_query($sql);
                        $msg = "<span style='color: red;'>Delete Observation Success.</span>";
                    } else {
                        $msg = "<span style='color: red;'>You do not have permission to delete approved observation.</span>";
                        break;
                    }
                } else {
                    if (checkPermission("group_delete")) {
                        $sql = "update observation_teacher set is_delete = 1, date_delete = NOW(), user_delete = '$user_delete' where id = '$observationId' and (is_delete = 0 or is_delete is null)";
                        $database->excute_non_query($sql);
                        $msg = "<span style='color: red;'>Delete Observation Success.</span>";
                    } else {
                        $msg = "<span style='color: red;'>You do not have permission to delete observation.</span>";
                        break;
                    }
                }

                $avg_ranking = 1;
                $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login' and (is_delete = 0 or is_delete is null)";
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

                $sql = "update observation_teacher set avg_ranking = '$avg_ranking' where teacher_login = '$teacher_login' and (is_delete = 0 or is_delete is null)";
                $database->excute_non_query($sql);
                break;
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

        $region_id = $_REQUEST["region_id"];
        $group_id = $_REQUEST["group_id"];
        $campus_id = $_REQUEST["campus_id"];
        $teacher = $_REQUEST["teacher"];
        $ranking = $_REQUEST["ranking"];
        $from_date = $_REQUEST["from_date"];
        $to_date = $_REQUEST["to_date"];
        $observer_login = $_REQUEST["observer_login"];
        $status = $_REQUEST["status"];
        $from_date_sent = !empty($_REQUEST['from_date_sent']) ? $_REQUEST['from_date_sent'] : '';
        $to_date_sent = !empty($_REQUEST['to_date_sent']) ? $_REQUEST['to_date_sent'] : '';
        $type_report = $_REQUEST["type_report"] ? $_REQUEST["type_report"] :'phonic';
        if (basename($_SERVER['PHP_SELF']) == 'observation_show_delete.php') {
            $creteria_and[] = (object)array("FieldName" => "observation_teacher.is_delete", "FieldValue" => "1", "Type" => 'eq');
        } else {
            $creteria_and[] = (object)array("FieldName" => "observation_teacher.is_delete", "FieldValue" => "0", "Type" => 'eq');
        }

        if (!$checkPermissionConnectAllData) {
            $creteria_and[] = (object)array("FieldName" => "observation_teacher.campus_id", "FieldValue" => "SELECT a.id FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' ", "Type" => 'IN');
        }

        if ($region_id) {
            $creteria_and[] = (object)array("FieldName" => "observation_teacher.region_id", "FieldValue" => $region_id, "Type" => "eq");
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
        if ($type_report) {
            $creteria_and[] = (object)array("FieldName" => "type_report", "FieldValue" => $type_report, "Type" => 'eq');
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
        if (!empty($from_date_sent)) {
            $parts = explode('/', $from_date_sent);
            $from_date_sent = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $creteria_and[] = (object)[
                "FieldName" => "sent_start_date",
                "FieldValue" => "'" . $from_date_sent . "'", // YYYY-MM-DD
                "Type" => 'gt'
            ];
        }

        if (!empty($to_date_sent)) {
            $parts = explode('/', $to_date_sent);
            $to_date_sent = $parts[2] . '-' . $parts[1] . '-' . $parts[0];
            $creteria_and[] = (object)[
                "FieldName" => "sent_start_date",
                "FieldValue" => "'" . $to_date_sent . "'", // YYYY-MM-DD
                "Type" => 'lt'
            ];
        }


        if (!empty($observer_login)) {
            $creteria_and[] = (object)array("FieldName" => "observer_login", "FieldValue" => $observer_login, "Type" => 'eq');
        }
        $PageNo = $_POST["group_pageno"] ? $_POST["group_pageno"] : ($_REQUEST["group_pageno"] ? $_REQUEST["group_pageno"] : 1);
        $NumberOfPages = null;

        observation::GetList("", "observation_teacher", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "group");

        $res = $database->_cursor;
    }

}
class region_helper
{
    function get_region_list()
    {
        global $database;

        $sql = "SELECT id, region_name, region_code 
                FROM fu_region 
                WHERE is_delete = 0 
                ORDER BY id ASC";

        return $database->excute_query_return_array_list($sql);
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
            case 'observation_add':
                observation_edit::observation_add();
                break;
            case 'observation_add_new':
                observation_edit::observation_add_new();
                break;
            case 'observation_add_new_2024':
                observation_edit::observation_add_new_2024();
                break;
            case 'observation_add_send':
                observation_edit::observation_add_send();
                break;
            case 'observation_add_send_new':
                observation_edit::observation_add_send_new();
                break;
            case 'observation_add_send_new_2024':
                observation_edit::observation_add_send_new_2024();
                break;
            case 'observation_add_new_2025':
                observation_edit::observation_add_new_2025();
                break;
            case 'observation_add_send_new_2025':
                observation_edit::observation_add_send_new_2025();
                break;
        }
    }

    function observation_add()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $observation_template = mysql_real_escape_string(trim($_REQUEST['observation_template']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $summary_time = mysql_real_escape_string(trim($_REQUEST['summary_time']));
        $summary_main_step = mysql_real_escape_string(trim($_REQUEST['summary_main_step']));
        $offline_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_1']));
        $offline_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_2']));
        $offline_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_3']));
        $offline_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_4']));
        $offline_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_5']));
        $offline_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_6']));
        $offline_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_7']));
        $offline_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_8']));
        $offline_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_9']));
        $offline_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_10']));
        $offline_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_11']));
        $offline_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_12']));
        $offline_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_13']));
        $offline_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_14']));
        $offline_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_15']));
        $online_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_1']));
        $online_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_2']));
        $online_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_3']));
        $online_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_4']));
        $online_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_5']));
        $online_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_6']));
        $online_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_7']));
        $online_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_8']));
        $online_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_9']));
        $online_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_10']));
        $online_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_11']));
        $online_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_12']));
        $online_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_13']));
        $online_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_14']));
        $online_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_15']));
        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));


        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (`observation_template`, `group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `offline_cau_hoi_1`, 
                       `offline_cau_hoi_2`, `offline_cau_hoi_3`, `offline_cau_hoi_4`, `offline_cau_hoi_5`, `offline_cau_hoi_6`, `offline_cau_hoi_7`, `offline_cau_hoi_8`, `offline_cau_hoi_9`, `offline_cau_hoi_10`, `offline_cau_hoi_11`, `offline_cau_hoi_12`, 
                       `offline_cau_hoi_13`, `offline_cau_hoi_14`, `offline_cau_hoi_15`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `online_cau_hoi_12`, 
                       `online_cau_hoi_13`, `online_cau_hoi_14`, `online_cau_hoi_15` ,`strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`, teacher_type)
            VALUES
                ('$observation_template', '$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step', '$offline_cau_hoi_1', 
                                   '$offline_cau_hoi_2', '$offline_cau_hoi_3', '$offline_cau_hoi_4', '$offline_cau_hoi_5', '$offline_cau_hoi_6', '$offline_cau_hoi_7', '$offline_cau_hoi_8', '$offline_cau_hoi_9', '$offline_cau_hoi_10', '$offline_cau_hoi_11', '$offline_cau_hoi_12', 
                                   '$offline_cau_hoi_13', '$offline_cau_hoi_14', '$offline_cau_hoi_15', '$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11', '$online_cau_hoi_12', 
                                   '$online_cau_hoi_13', '$online_cau_hoi_14', '$online_cau_hoi_15' ,'$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '0', '$teacher_type');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set observation_template= '$observation_template', group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step',offline_cau_hoi_1='$offline_cau_hoi_1',offline_cau_hoi_2='$offline_cau_hoi_2',offline_cau_hoi_3='$offline_cau_hoi_3',offline_cau_hoi_4='$offline_cau_hoi_4',offline_cau_hoi_5='$offline_cau_hoi_5',
                    offline_cau_hoi_6='$offline_cau_hoi_6',offline_cau_hoi_7='$offline_cau_hoi_7',offline_cau_hoi_8='$offline_cau_hoi_8',offline_cau_hoi_9='$offline_cau_hoi_9',offline_cau_hoi_10='$offline_cau_hoi_10',offline_cau_hoi_11='$offline_cau_hoi_11',offline_cau_hoi_12='$offline_cau_hoi_12'
                     ,offline_cau_hoi_13='$offline_cau_hoi_13',offline_cau_hoi_14='$offline_cau_hoi_14',offline_cau_hoi_15='$offline_cau_hoi_15',online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11',online_cau_hoi_12='$online_cau_hoi_12'
                     ,online_cau_hoi_13='$online_cau_hoi_13',online_cau_hoi_14='$online_cau_hoi_14',online_cau_hoi_15='$online_cau_hoi_15',strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking', teacher_type = '$teacher_type' 
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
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

        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_teacher_observation.php?insert=true&id=' . $observationId);
        }
    }

    function observation_add_new()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $observation_template = mysql_real_escape_string(trim($_REQUEST['observation_template']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $summary_time = mysql_real_escape_string(trim($_REQUEST['summary_time']));
        $summary_main_step = mysql_real_escape_string(trim($_REQUEST['summary_main_step']));
        $offline_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_1']));
        $offline_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_2']));
        $offline_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_3']));
        $offline_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_4']));
        $offline_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_5']));
        $offline_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_6']));
        $offline_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_7']));
        $offline_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_8']));
        $offline_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_9']));
        $offline_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_10']));
        $offline_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_11']));
        $offline_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_12']));
        $offline_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_13']));
        $offline_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_14']));
        $offline_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_15']));
        $offline_cau_hoi_16 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_16']));
        $offline_cau_hoi_17 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_17']));
        $online_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_1']));
        $online_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_2']));
        $online_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_3']));
        $online_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_4']));
        $online_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_5']));
        $online_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_6']));
        $online_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_7']));
        $online_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_8']));
        $online_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_9']));
        $online_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_10']));
        $online_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_11']));
        $online_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_12']));
        $online_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_13']));
        $online_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_14']));
        $online_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_15']));
        $online_cau_hoi_16 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_16']));
        $online_cau_hoi_17 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_17']));
        $flex_time_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_1']));
        $flex_time_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_2']));
        $flex_time_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_3']));
        $flex_time_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_4']));
        $flex_time_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_5']));
        $flex_time_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_6']));
        $flex_time_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_7']));
        $flex_time_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_8']));
        $flex_time_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_9']));
        $flex_time_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_10']));
        $flex_time_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_11']));
        $flex_time_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_12']));
        $flex_time_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_13']));
        $flex_time_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_14']));
        $flex_time_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_15']));
        $flex_time_cau_hoi_16 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_16']));
        $flex_time_cau_hoi_17 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_17']));
        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (`observation_template`, `group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `offline_cau_hoi_1`, 
                       `offline_cau_hoi_2`, `offline_cau_hoi_3`, `offline_cau_hoi_4`, `offline_cau_hoi_5`, `offline_cau_hoi_6`, `offline_cau_hoi_7`, `offline_cau_hoi_8`, `offline_cau_hoi_9`, `offline_cau_hoi_10`, `offline_cau_hoi_11`, `offline_cau_hoi_12`, 
                       `offline_cau_hoi_13`, `offline_cau_hoi_14`, `offline_cau_hoi_15`,`offline_cau_hoi_16`,`offline_cau_hoi_17`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `online_cau_hoi_12`, 
                       `online_cau_hoi_13`, `online_cau_hoi_14`, `online_cau_hoi_15`, `online_cau_hoi_16`, `online_cau_hoi_17`, `flex_time_cau_hoi_1`, 
                       `flex_time_cau_hoi_2`, `flex_time_cau_hoi_3`, `flex_time_cau_hoi_4`, `flex_time_cau_hoi_5`, `flex_time_cau_hoi_6`, `flex_time_cau_hoi_7`, `flex_time_cau_hoi_8`, `flex_time_cau_hoi_9`, `flex_time_cau_hoi_10`, `flex_time_cau_hoi_11`, `flex_time_cau_hoi_12`, 
                       `flex_time_cau_hoi_13`, `flex_time_cau_hoi_14`, `flex_time_cau_hoi_15`, `flex_time_cau_hoi_16`, `flex_time_cau_hoi_17` ,`strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`, `version`, teacher_type)
            VALUES
                ('$observation_template', '$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step', '$offline_cau_hoi_1', 
                                   '$offline_cau_hoi_2', '$offline_cau_hoi_3', '$offline_cau_hoi_4', '$offline_cau_hoi_5', '$offline_cau_hoi_6', '$offline_cau_hoi_7', '$offline_cau_hoi_8', '$offline_cau_hoi_9', '$offline_cau_hoi_10', '$offline_cau_hoi_11', '$offline_cau_hoi_12', 
                                   '$offline_cau_hoi_13', '$offline_cau_hoi_14', '$offline_cau_hoi_15', '$offline_cau_hoi_16', '$offline_cau_hoi_17', '$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11', '$online_cau_hoi_12', 
                                   '$online_cau_hoi_13', '$online_cau_hoi_14', '$online_cau_hoi_15', '$online_cau_hoi_16', '$online_cau_hoi_17', '$flex_time_cau_hoi_1', 
                                   '$flex_time_cau_hoi_2', '$flex_time_cau_hoi_3', '$flex_time_cau_hoi_4', '$flex_time_cau_hoi_5', '$flex_time_cau_hoi_6', '$flex_time_cau_hoi_7', '$flex_time_cau_hoi_8', '$flex_time_cau_hoi_9', '$flex_time_cau_hoi_10', '$flex_time_cau_hoi_11', '$flex_time_cau_hoi_12', 
                                   '$flex_time_cau_hoi_13', '$flex_time_cau_hoi_14', '$flex_time_cau_hoi_15', '$flex_time_cau_hoi_16', '$flex_time_cau_hoi_17' ,'$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '0', '2', '$teacher_type');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set observation_template= '$observation_template', group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step',offline_cau_hoi_1='$offline_cau_hoi_1',offline_cau_hoi_2='$offline_cau_hoi_2',offline_cau_hoi_3='$offline_cau_hoi_3',offline_cau_hoi_4='$offline_cau_hoi_4',offline_cau_hoi_5='$offline_cau_hoi_5',
                    offline_cau_hoi_6='$offline_cau_hoi_6',offline_cau_hoi_7='$offline_cau_hoi_7',offline_cau_hoi_8='$offline_cau_hoi_8',offline_cau_hoi_9='$offline_cau_hoi_9',offline_cau_hoi_10='$offline_cau_hoi_10',offline_cau_hoi_11='$offline_cau_hoi_11',offline_cau_hoi_12='$offline_cau_hoi_12'
                     ,offline_cau_hoi_13='$offline_cau_hoi_13',offline_cau_hoi_14='$offline_cau_hoi_14',offline_cau_hoi_15='$offline_cau_hoi_15',offline_cau_hoi_16='$offline_cau_hoi_16',offline_cau_hoi_17='$offline_cau_hoi_17',online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11',online_cau_hoi_12='$online_cau_hoi_12'
                     ,online_cau_hoi_13='$online_cau_hoi_13',online_cau_hoi_14='$online_cau_hoi_14',online_cau_hoi_15='$online_cau_hoi_15',online_cau_hoi_16='$online_cau_hoi_16',online_cau_hoi_17='$online_cau_hoi_17',flex_time_cau_hoi_1='$flex_time_cau_hoi_1',flex_time_cau_hoi_2='$flex_time_cau_hoi_2',flex_time_cau_hoi_3='$flex_time_cau_hoi_3',flex_time_cau_hoi_4='$flex_time_cau_hoi_4',flex_time_cau_hoi_5='$flex_time_cau_hoi_5',
                    flex_time_cau_hoi_6='$flex_time_cau_hoi_6',flex_time_cau_hoi_7='$flex_time_cau_hoi_7',flex_time_cau_hoi_8='$flex_time_cau_hoi_8',flex_time_cau_hoi_9='$flex_time_cau_hoi_9',flex_time_cau_hoi_10='$flex_time_cau_hoi_10',flex_time_cau_hoi_11='$flex_time_cau_hoi_11',flex_time_cau_hoi_12='$flex_time_cau_hoi_12'
                     ,flex_time_cau_hoi_13='$flex_time_cau_hoi_13',flex_time_cau_hoi_14='$flex_time_cau_hoi_14',flex_time_cau_hoi_15='$flex_time_cau_hoi_15',flex_time_cau_hoi_16='$flex_time_cau_hoi_16',flex_time_cau_hoi_17='$flex_time_cau_hoi_17',strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking', version = '2', teacher_type ='$teacher_type'
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
        $avg_score = $database->excute_query_get_one_result($sql);
        $avg_score = round($avg_score);
        if ($avg_score < 14) {
            $avg_ranking = 1;
        } else if ($avg_score >= 15 && $avg_score <= 19) {
            $avg_ranking = 2;
        } else if ($avg_score >= 20 && $avg_score <= 24) {
            $avg_ranking = 3;
        } else if ($avg_score >= 25 && $avg_score <= 28) {
            $avg_ranking = 4;
        } else if ($avg_score >= 29) {
            $avg_ranking = 5;
        }

        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_teacher_observation_new.php?insert=true&id=' . $observationId);
        }
    }


    function observation_add_send()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $observation_template = mysql_real_escape_string(trim($_REQUEST['observation_template']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $summary_time = mysql_real_escape_string(trim($_REQUEST['summary_time']));
        $summary_main_step = mysql_real_escape_string(trim($_REQUEST['summary_main_step']));
        $offline_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_1']));
        $offline_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_2']));
        $offline_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_3']));
        $offline_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_4']));
        $offline_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_5']));
        $offline_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_6']));
        $offline_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_7']));
        $offline_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_8']));
        $offline_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_9']));
        $offline_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_10']));
        $offline_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_11']));
        $offline_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_12']));
        $offline_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_13']));
        $offline_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_14']));
        $offline_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_15']));
        $online_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_1']));
        $online_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_2']));
        $online_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_3']));
        $online_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_4']));
        $online_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_5']));
        $online_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_6']));
        $online_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_7']));
        $online_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_8']));
        $online_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_9']));
        $online_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_10']));
        $online_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_11']));
        $online_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_12']));
        $online_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_13']));
        $online_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_14']));
        $online_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_15']));
        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (`observation_template`, `group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `offline_cau_hoi_1`, 
                       `offline_cau_hoi_2`, `offline_cau_hoi_3`, `offline_cau_hoi_4`, `offline_cau_hoi_5`, `offline_cau_hoi_6`, `offline_cau_hoi_7`, `offline_cau_hoi_8`, `offline_cau_hoi_9`, `offline_cau_hoi_10`, `offline_cau_hoi_11`, `offline_cau_hoi_12`, 
                       `offline_cau_hoi_13`, `offline_cau_hoi_14`, `offline_cau_hoi_15`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `online_cau_hoi_12`, 
                       `online_cau_hoi_13`, `online_cau_hoi_14`, `online_cau_hoi_15` ,`strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`, teacher_type)
            VALUES
                ('$observation_template', '$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step', '$offline_cau_hoi_1', 
                                   '$offline_cau_hoi_2', '$offline_cau_hoi_3', '$offline_cau_hoi_4', '$offline_cau_hoi_5', '$offline_cau_hoi_6', '$offline_cau_hoi_7', '$offline_cau_hoi_8', '$offline_cau_hoi_9', '$offline_cau_hoi_10', '$offline_cau_hoi_11', '$offline_cau_hoi_12', 
                                   '$offline_cau_hoi_13', '$offline_cau_hoi_14', '$offline_cau_hoi_15', '$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11', '$online_cau_hoi_12', 
                                   '$online_cau_hoi_13', '$online_cau_hoi_14', '$online_cau_hoi_15' ,'$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '1', '$teacher_type');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set observation_template= '$observation_template', group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step',offline_cau_hoi_1='$offline_cau_hoi_1',offline_cau_hoi_2='$offline_cau_hoi_2',offline_cau_hoi_3='$offline_cau_hoi_3',offline_cau_hoi_4='$offline_cau_hoi_4',offline_cau_hoi_5='$offline_cau_hoi_5',
                    offline_cau_hoi_6='$offline_cau_hoi_6',offline_cau_hoi_7='$offline_cau_hoi_7',offline_cau_hoi_8='$offline_cau_hoi_8',offline_cau_hoi_9='$offline_cau_hoi_9',offline_cau_hoi_10='$offline_cau_hoi_10',offline_cau_hoi_11='$offline_cau_hoi_11',offline_cau_hoi_12='$offline_cau_hoi_12'
                     ,offline_cau_hoi_13='$offline_cau_hoi_13',offline_cau_hoi_14='$offline_cau_hoi_14',offline_cau_hoi_15='$offline_cau_hoi_15',online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11',online_cau_hoi_12='$online_cau_hoi_12'
                     ,online_cau_hoi_13='$online_cau_hoi_13',online_cau_hoi_14='$online_cau_hoi_14',online_cau_hoi_15='$online_cau_hoi_15',strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking', status='1', teacher_type='$teacher_type' 
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Observation report has been sent successfully.</span>";
        }

        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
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

        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_teacher_observation.php?type=send&insert=true&id=' . $observationId);
        }
    }

    function observation_add_send_new()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $observation_template = mysql_real_escape_string(trim($_REQUEST['observation_template']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $summary_time = mysql_real_escape_string(trim($_REQUEST['summary_time']));
        $summary_main_step = mysql_real_escape_string(trim($_REQUEST['summary_main_step']));
        $offline_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_1']));
        $offline_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_2']));
        $offline_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_3']));
        $offline_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_4']));
        $offline_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_5']));
        $offline_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_6']));
        $offline_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_7']));
        $offline_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_8']));
        $offline_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_9']));
        $offline_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_10']));
        $offline_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_11']));
        $offline_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_12']));
        $offline_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_13']));
        $offline_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_14']));
        $offline_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_15']));
        $offline_cau_hoi_16 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_16']));
        $offline_cau_hoi_17 = mysql_real_escape_string(trim($_REQUEST['offline_cau_hoi_17']));
        $online_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_1']));
        $online_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_2']));
        $online_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_3']));
        $online_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_4']));
        $online_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_5']));
        $online_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_6']));
        $online_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_7']));
        $online_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_8']));
        $online_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_9']));
        $online_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_10']));
        $online_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_11']));
        $online_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_12']));
        $online_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_13']));
        $online_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_14']));
        $online_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_15']));
        $online_cau_hoi_16 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_16']));
        $online_cau_hoi_17 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_17']));
        $flex_time_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_1']));
        $flex_time_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_2']));
        $flex_time_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_3']));
        $flex_time_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_4']));
        $flex_time_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_5']));
        $flex_time_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_6']));
        $flex_time_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_7']));
        $flex_time_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_8']));
        $flex_time_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_9']));
        $flex_time_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_10']));
        $flex_time_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_11']));
        $flex_time_cau_hoi_12 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_12']));
        $flex_time_cau_hoi_13 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_13']));
        $flex_time_cau_hoi_14 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_14']));
        $flex_time_cau_hoi_15 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_15']));
        $flex_time_cau_hoi_16 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_16']));
        $flex_time_cau_hoi_17 = mysql_real_escape_string(trim($_REQUEST['flex_time_cau_hoi_17']));
        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (`observation_template`, `group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `offline_cau_hoi_1`, 
                       `offline_cau_hoi_2`, `offline_cau_hoi_3`, `offline_cau_hoi_4`, `offline_cau_hoi_5`, `offline_cau_hoi_6`, `offline_cau_hoi_7`, `offline_cau_hoi_8`, `offline_cau_hoi_9`, `offline_cau_hoi_10`, `offline_cau_hoi_11`, `offline_cau_hoi_12`, 
                       `offline_cau_hoi_13`, `offline_cau_hoi_14`, `offline_cau_hoi_15`,`offline_cau_hoi_16`,`offline_cau_hoi_17`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `online_cau_hoi_12`, 
                       `online_cau_hoi_13`, `online_cau_hoi_14`, `online_cau_hoi_15`, `online_cau_hoi_16`, `online_cau_hoi_17`, `flex_time_cau_hoi_1`, 
                       `flex_time_cau_hoi_2`, `flex_time_cau_hoi_3`, `flex_time_cau_hoi_4`, `flex_time_cau_hoi_5`, `flex_time_cau_hoi_6`, `flex_time_cau_hoi_7`, `flex_time_cau_hoi_8`, `flex_time_cau_hoi_9`, `flex_time_cau_hoi_10`, `flex_time_cau_hoi_11`, `flex_time_cau_hoi_12`, 
                       `flex_time_cau_hoi_13`, `flex_time_cau_hoi_14`, `flex_time_cau_hoi_15`, `flex_time_cau_hoi_16`, `flex_time_cau_hoi_17` ,`strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`, `version`, teacher_type)
            VALUES
                ('$observation_template', '$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step', '$offline_cau_hoi_1', 
                                   '$offline_cau_hoi_2', '$offline_cau_hoi_3', '$offline_cau_hoi_4', '$offline_cau_hoi_5', '$offline_cau_hoi_6', '$offline_cau_hoi_7', '$offline_cau_hoi_8', '$offline_cau_hoi_9', '$offline_cau_hoi_10', '$offline_cau_hoi_11', '$offline_cau_hoi_12', 
                                   '$offline_cau_hoi_13', '$offline_cau_hoi_14', '$offline_cau_hoi_15', '$offline_cau_hoi_16', '$offline_cau_hoi_17', '$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11', '$online_cau_hoi_12', 
                                   '$online_cau_hoi_13', '$online_cau_hoi_14', '$online_cau_hoi_15', '$online_cau_hoi_16', '$online_cau_hoi_17', '$flex_time_cau_hoi_1', 
                                   '$flex_time_cau_hoi_2', '$flex_time_cau_hoi_3', '$flex_time_cau_hoi_4', '$flex_time_cau_hoi_5', '$flex_time_cau_hoi_6', '$flex_time_cau_hoi_7', '$flex_time_cau_hoi_8', '$flex_time_cau_hoi_9', '$flex_time_cau_hoi_10', '$flex_time_cau_hoi_11', '$flex_time_cau_hoi_12', 
                                   '$flex_time_cau_hoi_13', '$flex_time_cau_hoi_14', '$flex_time_cau_hoi_15', '$flex_time_cau_hoi_16', '$flex_time_cau_hoi_17' ,'$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '1', '2', '$teacher_type');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set observation_template= '$observation_template', group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step',offline_cau_hoi_1='$offline_cau_hoi_1',offline_cau_hoi_2='$offline_cau_hoi_2',offline_cau_hoi_3='$offline_cau_hoi_3',offline_cau_hoi_4='$offline_cau_hoi_4',offline_cau_hoi_5='$offline_cau_hoi_5',
                    offline_cau_hoi_6='$offline_cau_hoi_6',offline_cau_hoi_7='$offline_cau_hoi_7',offline_cau_hoi_8='$offline_cau_hoi_8',offline_cau_hoi_9='$offline_cau_hoi_9',offline_cau_hoi_10='$offline_cau_hoi_10',offline_cau_hoi_11='$offline_cau_hoi_11',offline_cau_hoi_12='$offline_cau_hoi_12'
                     ,offline_cau_hoi_13='$offline_cau_hoi_13',offline_cau_hoi_14='$offline_cau_hoi_14',offline_cau_hoi_15='$offline_cau_hoi_15',offline_cau_hoi_16='$offline_cau_hoi_16',offline_cau_hoi_17='$offline_cau_hoi_17',online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11',online_cau_hoi_12='$online_cau_hoi_12'
                     ,online_cau_hoi_13='$online_cau_hoi_13',online_cau_hoi_14='$online_cau_hoi_14',online_cau_hoi_15='$online_cau_hoi_15',online_cau_hoi_16='$online_cau_hoi_16',online_cau_hoi_17='$online_cau_hoi_17',flex_time_cau_hoi_1='$flex_time_cau_hoi_1',flex_time_cau_hoi_2='$flex_time_cau_hoi_2',flex_time_cau_hoi_3='$flex_time_cau_hoi_3',flex_time_cau_hoi_4='$flex_time_cau_hoi_4',flex_time_cau_hoi_5='$flex_time_cau_hoi_5',
                    flex_time_cau_hoi_6='$flex_time_cau_hoi_6',flex_time_cau_hoi_7='$flex_time_cau_hoi_7',flex_time_cau_hoi_8='$flex_time_cau_hoi_8',flex_time_cau_hoi_9='$flex_time_cau_hoi_9',flex_time_cau_hoi_10='$flex_time_cau_hoi_10',flex_time_cau_hoi_11='$flex_time_cau_hoi_11',flex_time_cau_hoi_12='$flex_time_cau_hoi_12'
                     ,flex_time_cau_hoi_13='$flex_time_cau_hoi_13',flex_time_cau_hoi_14='$flex_time_cau_hoi_14',flex_time_cau_hoi_15='$flex_time_cau_hoi_15',flex_time_cau_hoi_16='$flex_time_cau_hoi_16',flex_time_cau_hoi_17='$flex_time_cau_hoi_17',strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking', version = '2', status='1' , teacher_type = '$teacher_type' 
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
        $avg_score = $database->excute_query_get_one_result($sql);
        $avg_score = round($avg_score);
        if ($avg_score < 14) {
            $avg_ranking = 1;
        } else if ($avg_score >= 15 && $avg_score <= 19) {
            $avg_ranking = 2;
        } else if ($avg_score >= 20 && $avg_score <= 24) {
            $avg_ranking = 3;
        } else if ($avg_score >= 25 && $avg_score <= 28) {
            $avg_ranking = 4;
        } else if ($avg_score >= 29) {
            $avg_ranking = 5;
        }

        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_teacher_observation_new.php?insert=true&id=' . $observationId);
        }
    }

    function observation_add_new_2024()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $summary_time = mysql_real_escape_string(trim($_REQUEST['summary_time']));
        $summary_main_step = mysql_real_escape_string(trim($_REQUEST['summary_main_step']));
        $online_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_1']));
        $online_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_2']));
        $online_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_3']));
        $online_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_4']));
        $online_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_5']));
        $online_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_6']));
        $online_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_7']));
        $online_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_8']));
        $online_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_9']));
        $online_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_10']));
        $online_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_11']));
        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (`group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`, `version`, teacher_type)
            VALUES
                ('$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step', '$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11','$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '0', '3', '$teacher_type');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step', online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11', strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking', version = '3', teacher_type ='$teacher_type'
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
        $avg_score = $database->excute_query_get_one_result($sql);
        $avg_score = round($avg_score);
        if ($avg_score <= 12) {
            $avg_ranking = 2;
        } else if ($avg_score >= 13 && $avg_score <= 15) {
            $avg_ranking = 3;
        } else if ($avg_score >= 16 && $avg_score <= 18) {
            $avg_ranking = 4;
        } else if ($avg_score >= 19) {
            $avg_ranking = 5;
        }

        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_teacher_observation_new_2024.php?insert=true&id=' . $observationId);
        }
    }

    function observation_add_send_new_2024()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));
        $summary_time = mysql_real_escape_string(trim($_REQUEST['summary_time']));
        $summary_main_step = mysql_real_escape_string(trim($_REQUEST['summary_main_step']));
        $online_cau_hoi_1 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_1']));
        $online_cau_hoi_2 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_2']));
        $online_cau_hoi_3 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_3']));
        $online_cau_hoi_4 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_4']));
        $online_cau_hoi_5 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_5']));
        $online_cau_hoi_6 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_6']));
        $online_cau_hoi_7 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_7']));
        $online_cau_hoi_8 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_8']));
        $online_cau_hoi_9 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_9']));
        $online_cau_hoi_10 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_10']));
        $online_cau_hoi_11 = mysql_real_escape_string(trim($_REQUEST['online_cau_hoi_11']));
        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));
        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $total_score = mysql_real_escape_string(trim($_REQUEST['total_score']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` ( `group_id`, `teacher_login`, `teacher_name`, `date_observed`, `observer_name`, `observer_login`, `lession_link`, `lesson`, `summary_time`, `summary_main_step`, `online_cau_hoi_1`, 
                       `online_cau_hoi_2`, `online_cau_hoi_3`, `online_cau_hoi_4`, `online_cau_hoi_5`, `online_cau_hoi_6`, `online_cau_hoi_7`, `online_cau_hoi_8`, `online_cau_hoi_9`, `online_cau_hoi_10`, `online_cau_hoi_11`, `strength_comment`, `improvement_comment`, `actual_score`, `total_score`, `rating`, `ranking`, `status`, `version`, teacher_type)
            VALUES
                ('$group_id', '$teacher_login', '$teacher_name', '$date_observed', '$observer_name', '$observer_login', '$lession_link', '$lesson', '$summary_time', '$summary_main_step','$online_cau_hoi_1', 
                                   '$online_cau_hoi_2', '$online_cau_hoi_3', '$online_cau_hoi_4', '$online_cau_hoi_5', '$online_cau_hoi_6', '$online_cau_hoi_7', '$online_cau_hoi_8', '$online_cau_hoi_9', '$online_cau_hoi_10', '$online_cau_hoi_11','$strength_comment', '$improvement_comment', '$actual_score', '$total_score', '$rating', '$ranking', '1', '3', '$teacher_type');";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set group_id= '$group_id', teacher_name= '$teacher_name', teacher_login='$teacher_login', date_observed='$date_observed', observer_name='$observer_name', observer_login='$observer_login',
                    lession_link='$lession_link',lesson='$lesson',summary_time='$summary_time',summary_main_step='$summary_main_step', online_cau_hoi_1='$online_cau_hoi_1',online_cau_hoi_2='$online_cau_hoi_2',online_cau_hoi_3='$online_cau_hoi_3',online_cau_hoi_4='$online_cau_hoi_4',online_cau_hoi_5='$online_cau_hoi_5',
                    online_cau_hoi_6='$online_cau_hoi_6',online_cau_hoi_7='$online_cau_hoi_7',online_cau_hoi_8='$online_cau_hoi_8',online_cau_hoi_9='$online_cau_hoi_9',online_cau_hoi_10='$online_cau_hoi_10',online_cau_hoi_11='$online_cau_hoi_11',strength_comment='$strength_comment',improvement_comment='$improvement_comment',total_score='$total_score',actual_score='$actual_score',rating='$rating', ranking='$ranking', version = '3', status='1' , teacher_type = '$teacher_type' 
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
        $avg_score = $database->excute_query_get_one_result($sql);
        $avg_score = round($avg_score);
        if ($avg_score <= 12) {
            $avg_ranking = 2;
        } else if ($avg_score >= 13 && $avg_score <= 15) {
            $avg_ranking = 3;
        } else if ($avg_score >= 16 && $avg_score <= 18) {
            $avg_ranking = 4;
        } else if ($avg_score >= 19) {
            $avg_ranking = 5;
        }

        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_teacher_observation_new_2024.php?insert=true&id=' . $observationId);
        }
    }

    function observation_add_new_2025()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));

        //FOR OBSERVERS OF TEACHERS ONLY
        $professional_demeanor_and_attitude = mysql_real_escape_string(trim(isset($_REQUEST['professional_demeanor_and_attitude']) ? $_REQUEST['professional_demeanor_and_attitude'] : 0));
        $class_preparation_and_readiness = mysql_real_escape_string(trim(isset($_REQUEST['class_preparation_and_readiness']) ? $_REQUEST['class_preparation_and_readiness'] : 0));
        $language_proficiency = mysql_real_escape_string(trim(isset($_REQUEST['language_proficiency']) ? $_REQUEST['language_proficiency'] : 0));
        $lesson_aim_achievement = mysql_real_escape_string(trim(isset($_REQUEST['lesson_aim_achievement']) ? $_REQUEST['lesson_aim_achievement'] : 0));
        $class_management = mysql_real_escape_string(trim(isset($_REQUEST['class_management']) ? $_REQUEST['class_management'] : 0));
        $class_engagement = mysql_real_escape_string(trim(isset($_REQUEST['class_engagement']) ? $_REQUEST['class_engagement'] : 0));
        $time_management = mysql_real_escape_string(trim(isset($_REQUEST['time_management']) ? $_REQUEST['time_management'] : 0));
        $giving_instruction = mysql_real_escape_string(trim(isset($_REQUEST['giving_instruction']) ? $_REQUEST['giving_instruction'] : 0));
        $elicitation_techniques = mysql_real_escape_string(trim(isset($_REQUEST['elicitation_techniques']) ? $_REQUEST['elicitation_techniques'] : 0));
        $feedback_and_error_correction = mysql_real_escape_string(trim(isset($_REQUEST['feedback_and_error_correction']) ? $_REQUEST['feedback_and_error_correction'] : 0));

        // ck phonic
        $technology_and_resources = mysql_real_escape_string(trim(isset($_REQUEST['technology_and_resources']) ? $_REQUEST['technology_and_resources'] : 0));
        $teaching_methodology = mysql_real_escape_string(trim(isset($_REQUEST['teaching_methodology']) ? $_REQUEST['teaching_methodology'] : 0));
        $communication_and_instructions = mysql_real_escape_string(trim(isset($_REQUEST['communication_and_instructions']) ? $_REQUEST['communication_and_instructions'] : 0));
        $student_engagement = mysql_real_escape_string(trim(isset($_REQUEST['student_engagement']) ? $_REQUEST['student_engagement'] : 0));
        $lesson_goal_achievement = mysql_real_escape_string(trim(isset($_REQUEST['lesson_goal_achievement']) ? $_REQUEST['lesson_goal_achievement'] : 0));

        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));

        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $rd_only_core = mysql_real_escape_string(trim($_REQUEST['rd_only_core']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));
        $observation_type = mysql_real_escape_string(trim($_REQUEST['observation_type']));
        $teacher_feedback_status = 3;
        $sent_start_date = mysql_real_escape_string(trim($_REQUEST['sent_start_date']));
        $type_report = mysql_real_escape_string(trim(isset($_REQUEST['type_report']) ? $_REQUEST['type_report'] : 'default'));

        $onboard_date = null;
        $teacher_role = 0;
        $observer_role = 'HO';
        $teacherSql = "select * from fu_user where user_login = '$teacher_login'";
        $teacher = $database->excute_query_return_record($teacherSql);
        if (!empty($teacher)) {
            $onboard_date = $teacher['start_of_work'];
            $teacher_role = $teacher['type_of_teaching_contract'];
        }
        $observerSql = "select * from fu_user where user_login = '$observer_login'";
        $observer = $database->excute_query_return_record($observerSql);

        $dra_t1_user_role_sql = "select * from dra_t1_user_role where user_login = '$observer_login'";
        $dra_t1_user_role = $database->excute_query_return_record($dra_t1_user_role_sql);
        if (!empty($dra_t1_user_role) && $dra_t1_user_role['role_alias'] != 'vai-tro-tai-ho') {
            if ($observer['staff_type'] == 1) {
                $observer_role = 'AS';
            } elseif ($observer['staff_type'] == 2) {
                $observer_role = 'AF';
            }
        }
        $group_sql = "
            SELECT 
                fg.campus_id as campus_id,
                fg.group_name as group_name,
                fg.syllabus_id as syllabus_id,
                tgs.syllabus_name AS syllabus_name,
                fc.campus_name as campus_name,
                fc.region_id as region_id,
                fr.region_name as region_name
            FROM fu_group as fg
            LEFT JOIN t7_grade_syllabus as tgs 
                ON fg.syllabus_id = tgs.id 
             LEFT JOIN fu_campus as fc
            ON fg.campus_id = fc.id and fc.is_deleted = 0
            LEFT JOIN fu_region as fr
            ON fc.region_id = fr.id and fr.is_delete = 0
            WHERE fg.id = '$group_id'
        ";
        $group = $database->excute_query_return_record($group_sql);
        $campus_id = $group['campus_id']?$group['campus_id']:0;
        $group_name = $group['group_name']?$group['group_name']:'';
        $syllabus_id = $group['syllabus_id']?$group['syllabus_id']:0;
        $syllabus_name = $group['syllabus_name']?$group['syllabus_name']:0;
        $region_id = $group['region_id']?$group['region_id']:0;
        $region_name = $group['region_name']?$group['region_name']:'';
        if ($_REQUEST[isInsert] == 1) {

            $sql = "INSERT INTO `observation_teacher` (
                                   `group_id`, 
                                   `group_name`, 
                                   `region_id`, 
                                   `region_name`, 
                                   `campus_id`, 
                                   `syllabus_id`, 
                                   `syllabus_name`, 
                                   `teacher_login`, 
                                   `teacher_name`, 
                                   `date_observed`, 
                                   `observer_name`, 
                                   `observer_login`, 
                                   `lession_link`, 
                                   `lesson`,
                           
                                   `professional_demeanor_and_attitude`, 
                                   `class_preparation_and_readiness`, 
                                   `language_proficiency`, 
                                   `lesson_aim_achievement`, 
                                   `class_management`, 
                                   `class_engagement`,
                                   `time_management`,
                                   `giving_instruction`,
                                   `elicitation_techniques`,
                                   `feedback_and_error_correction`,
                                   
                                   `technology_and_resources`,
                                   `teaching_methodology`,
                                   `communication_and_instructions`,
                                   `student_engagement`,
                                   `lesson_goal_achievement`,
                                   
                                   `strength_comment`, 
                                   `improvement_comment`, 
                                   `actual_score`,
                                   `rating`, 
                                   `ranking`,
                                   `status`, 
                                   `version`, 
                                   `total_score`,
                                   `rd_only_core`,
                                   `observation_type`,
                                   `teacher_feedback_status`,
                                   `sent_start_date`, 
                                   `type_report`,
                                   `teacher_role`,
                                   `onboard_date`,
                                   `observer_role`
                                   )VALUES(
                                           '$group_id', 
                                           '$group_name', 
                                           '$region_id',
                                           '$region_name',
                                           '$campus_id', 
                                           '$syllabus_id', 
                                           '$syllabus_name',
                                           '$teacher_login', 
                                           '$teacher_name', 
                                           '$date_observed', 
                                           '$observer_name', 
                                           '$observer_login', 
                                           '$lession_link', 
                                           '$lesson', 
                                           
                                           '$professional_demeanor_and_attitude', 
                                           '$class_preparation_and_readiness', 
                                           '$language_proficiency', 
                                           '$lesson_aim_achievement', 
                                           '$class_management', 
                                           '$class_engagement',
                                           '$time_management',
                                           '$giving_instruction',
                                           '$elicitation_techniques',
                                           '$feedback_and_error_correction',
                                           
                                           '$technology_and_resources',
                                           '$teaching_methodology',
                                           '$communication_and_instructions',
                                           '$student_engagement',
                                           '$lesson_goal_achievement',
                                           
                                           '$strength_comment', 
                                           '$improvement_comment', 
                                           '$actual_score',
                                           '$rating',
                                           '$ranking',
                                           '0', 
                                           '4', 
                                           '20',
                                           '$rd_only_core', 
                                           '$observation_type',
                                           '$teacher_feedback_status',
                                           '$sent_start_date', 
                                           '$type_report',
                                           '$teacher_role',
                                           '$onboard_date',
                                           '$observer_role'
                                           );";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
//            $sql = "update observation_teacher a, fu_campus b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
//            $database->excute_non_query($sql);
        } else {
            $sql = "update observation_teacher set 
                               group_id= '$group_id', 
                               group_name= '$group_name',
                                region_id = '$region_id',
                                region_name ='$region_name',
                               campus_id = '$campus_id', 
                               syllabus_id = '$syllabus_id',
                               syllabus_name = '$syllabus_name',
                               teacher_name= '$teacher_name', 
                               teacher_login='$teacher_login', 
                               date_observed='$date_observed', 
                               observer_name='$observer_name', 
                               observer_login='$observer_login',
                                lession_link='$lession_link',
                                lesson='$lesson',
                               
                               professional_demeanor_and_attitude = '$professional_demeanor_and_attitude', 
                               class_preparation_and_readiness = '$class_preparation_and_readiness', 
                               language_proficiency = '$language_proficiency', 
                               lesson_aim_achievement = '$lesson_aim_achievement', 
                               class_management = '$class_management', 
                               class_engagement = '$class_engagement',
                               time_management = '$time_management',
                               giving_instruction = '$giving_instruction',
                               elicitation_techniques = '$elicitation_techniques',
                               feedback_and_error_correction = '$feedback_and_error_correction',
                               
                               technology_and_resources = '$technology_and_resources',
                               teaching_methodology = '$teaching_methodology',
                               communication_and_instructions = '$communication_and_instructions',
                               student_engagement = '$student_engagement',
                               lesson_goal_achievement = '$lesson_goal_achievement',
                               
                                strength_comment='$strength_comment',
                                improvement_comment='$improvement_comment',
                                actual_score='$actual_score',
                                rating = '$rating', 
                                ranking = '$ranking', 
                                version = '4', 
                                status='0' , 
                                rd_only_core = '$rd_only_core',
                                observation_type = '$observation_type',
                                teacher_feedback_status = '$teacher_feedback_status',
                                sent_start_date = '$sent_start_date',
                                teacher_role = '$teacher_role',
                                onboard_date = '$onboard_date',
                                observer_role = '$observer_role'
                     where id='$observationId'";
            $database->excute_non_query($sql);
//            $sql = "update observation_teacher a, fu_group b set a.campus_id = b.campus_id, a.group_name = b.group_name where a.group_id = b.id";
//            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }
        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
        $avg_score = $database->excute_query_get_one_result($sql);
        $avg_score = round($avg_score);
        if ($avg_score <= 12) {
            $avg_ranking = 2;
        } else if ($avg_score >= 13 && $avg_score <= 15) {
            $avg_ranking = 3;
        } else if ($avg_score >= 16 && $avg_score <= 18) {
            $avg_ranking = 4;
        } else if ($avg_score >= 19) {
            $avg_ranking = 5;
        }
        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);

        if ($type_report == 'default') {
            header('Location: add_teacher_observation_new_2025.php?insert=true&id=' . $observationId);
        } else {
            header('Location: add_teacher_observation_ck_phonic_new_2025.php?insert=true&id=' . $observationId);
        }
    }

    function observation_add_send_new_2025()
    {
        global $database, $msg;
        $observationId = mysql_real_escape_string(trim($_REQUEST['id']));
        $group_id = mysql_real_escape_string(trim($_REQUEST['group_id']));
        $teacher_name = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $date_observed = mysql_real_escape_string(trim($_REQUEST['date_observed']));
        $observer_name = mysql_real_escape_string(trim($_REQUEST['observer_name']));
        $observer_login = mysql_real_escape_string(trim($_REQUEST['observer_login']));
        $lession_link = mysql_real_escape_string(trim($_REQUEST['lession_link']));
        $lesson = mysql_real_escape_string(trim($_REQUEST['lesson']));

        //FOR OBSERVERS OF TEACHERS ONLY
        $professional_demeanor_and_attitude = mysql_real_escape_string(trim(isset($_REQUEST['professional_demeanor_and_attitude']) ? $_REQUEST['professional_demeanor_and_attitude'] : 0));
        $class_preparation_and_readiness = mysql_real_escape_string(trim(isset($_REQUEST['class_preparation_and_readiness']) ? $_REQUEST['class_preparation_and_readiness'] : 0));
        $language_proficiency = mysql_real_escape_string(trim(isset($_REQUEST['language_proficiency']) ? $_REQUEST['language_proficiency'] : 0));
        $lesson_aim_achievement = mysql_real_escape_string(trim(isset($_REQUEST['lesson_aim_achievement']) ? $_REQUEST['lesson_aim_achievement'] : 0));
        $class_management = mysql_real_escape_string(trim(isset($_REQUEST['class_management']) ? $_REQUEST['class_management'] : 0));
        $class_engagement = mysql_real_escape_string(trim(isset($_REQUEST['class_engagement']) ? $_REQUEST['class_engagement'] : 0));
        $time_management = mysql_real_escape_string(trim(isset($_REQUEST['time_management']) ? $_REQUEST['time_management'] : 0));
        $giving_instruction = mysql_real_escape_string(trim(isset($_REQUEST['giving_instruction']) ? $_REQUEST['giving_instruction'] : 0));
        $elicitation_techniques = mysql_real_escape_string(trim(isset($_REQUEST['elicitation_techniques']) ? $_REQUEST['elicitation_techniques'] : 0));
        $feedback_and_error_correction = mysql_real_escape_string(trim(isset($_REQUEST['feedback_and_error_correction']) ? $_REQUEST['feedback_and_error_correction'] : 0));

        // ck phonic
        $technology_and_resources = mysql_real_escape_string(trim(isset($_REQUEST['technology_and_resources']) ? $_REQUEST['technology_and_resources'] : 0));
        $teaching_methodology = mysql_real_escape_string(trim(isset($_REQUEST['teaching_methodology']) ? $_REQUEST['teaching_methodology'] : 0));
        $communication_and_instructions = mysql_real_escape_string(trim(isset($_REQUEST['communication_and_instructions']) ? $_REQUEST['communication_and_instructions'] : 0));
        $student_engagement = mysql_real_escape_string(trim(isset($_REQUEST['student_engagement']) ? $_REQUEST['student_engagement'] : 0));
        $lesson_goal_achievement = mysql_real_escape_string(trim(isset($_REQUEST['lesson_goal_achievement']) ? $_REQUEST['lesson_goal_achievement'] : 0));

        $strength_comment = mysql_real_escape_string(trim($_REQUEST['strength_comment']));
        $improvement_comment = mysql_real_escape_string(trim($_REQUEST['improvement_comment']));

        $actual_score = mysql_real_escape_string(trim($_REQUEST['actual_score']));
        $rd_only_core = mysql_real_escape_string(trim($_REQUEST['rd_only_core']));
        $rating = mysql_real_escape_string(trim($_REQUEST['rating']));
        $ranking = mysql_real_escape_string(trim($_REQUEST['ranking']));
        $teacher_type = mysql_real_escape_string(trim($_REQUEST['teacher_type']));
        $observation_type = mysql_real_escape_string(trim($_REQUEST['observation_type']));
        $teacher_feedback_status = 3;
        $sent_start_date = mysql_real_escape_string(trim($_REQUEST['sent_start_date']));
        $type_report = mysql_real_escape_string(trim(isset($_REQUEST['type_report']) ? $_REQUEST['type_report'] : 'default'));

        $onboard_date = null;
        $teacher_role = 0;
        $observer_role = 'HO';
        $teacherSql = "select * from fu_user where user_login = '$teacher_login'";
        $teacher = $database->excute_query_return_record($teacherSql);
        if (!empty($teacher)) {
            $onboard_date = $teacher['start_of_work'];
            $teacher_role = $teacher['type_of_teaching_contract'];
        }
        $observerSql = "select * from fu_user where user_login = '$observer_login'";
        $observer = $database->excute_query_return_record($observerSql);

        $dra_t1_user_role_sql = "select * from dra_t1_user_role where user_login = '$observer_login'";
        $dra_t1_user_role = $database->excute_query_return_record($dra_t1_user_role_sql);
        if (!empty($dra_t1_user_role) && $dra_t1_user_role['role_alias'] != 'vai-tro-tai-ho') {
            if ($observer['staff_type'] == 1) {
                $observer_role = 'AS';
            } elseif ($observer['staff_type'] == 2) {
                $observer_role = 'AF';
            }
        }
        $group_sql = "
            SELECT 
                fg.campus_id as campus_id,
                fg.group_name as group_name,
                fg.syllabus_id as syllabus_id,
                tgs.syllabus_name AS syllabus_name,
                fc.campus_name as campus_name,
                fc.region_id as region_id,
                fr.region_name as region_name
            FROM fu_group as fg
            LEFT JOIN t7_grade_syllabus as tgs 
                ON fg.syllabus_id = tgs.id 
             LEFT JOIN fu_campus as fc
            ON fg.campus_id = fc.id and fc.is_deleted = 0
            LEFT JOIN fu_region as fr
            ON fc.region_id = fr.id and fr.is_delete = 0
            WHERE fg.id = '$group_id'
        ";
        $group = $database->excute_query_return_record($group_sql);
        $campus_id = $group['campus_id']?$group['campus_id']:0;
        $group_name = $group['group_name']?$group['group_name']:'';
        $syllabus_id = $group['syllabus_id']?$group['syllabus_id']:0;
        $syllabus_name = $group['syllabus_name']?$group['syllabus_name']:0;
        $region_id = $group['region_id']?$group['region_id']:0;
        $region_name = $group['region_name']?$group['region_name']:'';
        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `observation_teacher` (
                                    `group_id`, 
                                   `group_name`, 
                                   `region_id`, 
                                   `region_name`, 
                                   `campus_id`, 
                                   `syllabus_id`, 
                                   `syllabus_name`, 
                                   `teacher_login`, 
                                   `teacher_name`, 
                                   `date_observed`, 
                                   `observer_name`, 
                                   `observer_login`, 
                                   `lession_link`, 
                                   `lesson`,
                                
                                   `professional_demeanor_and_attitude`, 
                                   `class_preparation_and_readiness`, 
                                   `language_proficiency`, 
                                   `lesson_aim_achievement`, 
                                   `class_management`, 
                                   `class_engagement`,
                                   `time_management`,
                                   `giving_instruction`,
                                   `elicitation_techniques`,
                                   `feedback_and_error_correction`,
                                   
                                   `technology_and_resources`,
                                   `teaching_methodology`,
                                   `communication_and_instructions`,
                                   `student_engagement`,
                                   `lesson_goal_achievement`,
                                   
                                   `strength_comment`, 
                                   `improvement_comment`, 
                                   `actual_score`,
                                   `rating`, 
                                   `ranking`,
                                   `status`, 
                                   `version`, 
                                   `total_score`,
                                   `rd_only_core`,
                                   `observation_type`,
                                   `teacher_feedback_status`,
                                   `sent_start_date`,
                                   `type_report`,
                                   `teacher_role`,
                                   `onboard_date`,
                                   `observer_role`
                                   )VALUES(
                                           '$group_id', 
                                           '$group_name', 
                                           '$region_id',
                                           '$region_name',
                                           '$campus_id', 
                                           '$syllabus_id', 
                                           '$syllabus_name',
                                           '$teacher_login', 
                                           '$teacher_name', 
                                           '$date_observed', 
                                           '$observer_name', 
                                           '$observer_login', 
                                           '$lession_link', 
                                           '$lesson', 
                                           
                                           '$professional_demeanor_and_attitude', 
                                           '$class_preparation_and_readiness', 
                                           '$language_proficiency', 
                                           '$lesson_aim_achievement', 
                                           '$class_management', 
                                           '$class_engagement',
                                           '$time_management',
                                           '$giving_instruction',
                                           '$elicitation_techniques',
                                           '$feedback_and_error_correction',
                                           
                                           '$technology_and_resources',
                                           '$teaching_methodology',
                                           '$communication_and_instructions',
                                           '$student_engagement',
                                           '$lesson_goal_achievement',
                                           
                                           '$strength_comment', 
                                           '$improvement_comment', 
                                           '$actual_score',
                                           '$rating',
                                           '$ranking',
                                           '1', 
                                           '4', 
                                           '20',
                                           '$rd_only_core',
                                           '$observation_type',
                                           '$teacher_feedback_status',
                                           '$sent_start_date',
                                           '$type_report',
                                           '$teacher_role',
                                           '$onboard_date',
                                           '$observer_role'
                                           );";
            $database->excute_non_query($sql);
            $observationId = mysql_insert_id();
        } else {
            $sql = "update observation_teacher set 
                                group_id= '$group_id', 
                               group_name= '$group_name',
                                region_id = '$region_id',
                                region_name ='$region_name',
                               campus_id = '$campus_id', 
                               syllabus_id = '$syllabus_id',
                               syllabus_name = '$syllabus_name',
                               teacher_name= '$teacher_name', 
                               teacher_login='$teacher_login', 
                               date_observed='$date_observed', 
                               observer_name='$observer_name', 
                               observer_login='$observer_login',
                                lession_link='$lession_link',
                                lesson='$lesson',
                                
                               professional_demeanor_and_attitude = '$professional_demeanor_and_attitude', 
                               class_preparation_and_readiness = '$class_preparation_and_readiness', 
                               language_proficiency = '$language_proficiency', 
                               lesson_aim_achievement = '$lesson_aim_achievement', 
                               class_management = '$class_management', 
                               class_engagement = '$class_engagement',
                               time_management = '$time_management',
                               giving_instruction = '$giving_instruction',
                               elicitation_techniques = '$elicitation_techniques',
                               feedback_and_error_correction = '$feedback_and_error_correction',
                               
                               technology_and_resources = '$technology_and_resources',
                               teaching_methodology = '$teaching_methodology',
                               communication_and_instructions = '$communication_and_instructions',
                               student_engagement = '$student_engagement',
                               lesson_goal_achievement = '$lesson_goal_achievement',
                               
                                strength_comment='$strength_comment',
                                improvement_comment='$improvement_comment',
                                actual_score='$actual_score',
                                rating = '$rating', 
                                ranking = '$ranking', 
                                version = '4', 
                                status='1' , 
                                rd_only_core = '$rd_only_core',
                                observation_type = '$observation_type',
                                teacher_feedback_status = 3,
                                sent_start_date = '$sent_start_date',
                                    teacher_role = '$teacher_role',
                                onboard_date = '$onboard_date',
                                observer_role = '$observer_role'
                     where id='$observationId'";
            $database->excute_non_query($sql);
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }
        $avg_ranking = 1;
        $sql = "select (sum(actual_score)/count(*)) from observation_teacher where teacher_login = '$teacher_login'";
        $avg_score = $database->excute_query_get_one_result($sql);
        $avg_score = round($avg_score);
        if ($avg_score <= 12) {
            $avg_ranking = 2;
        } else if ($avg_score >= 13 && $avg_score <= 15) {
            $avg_ranking = 3;
        } else if ($avg_score >= 16 && $avg_score <= 18) {
            $avg_ranking = 4;
        } else if ($avg_score >= 19) {
            $avg_ranking = 5;
        }
        $sql = "update observation_teacher set avg_ranking = '$avg_ranking', avg_score = '$avg_score' where teacher_login = '$teacher_login'";
        $database->excute_non_query($sql);
        if ($type_report == 'default') {
            header('Location: add_teacher_observation_new_2025.php?insert=true&id=' . $observationId);
        } else {
            header('Location: add_teacher_observation_ck_phonic_new_2025.php?insert=true&id=' . $observationId);
        }
    }
}

?>
