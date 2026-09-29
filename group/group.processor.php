
<?php
include "../log/class/log.class.php";
include 'class/group.class.php';
include "../optimization/database_refine_cached_field.php";
include '../core/student_status.php';
include '../activity/conflict.php';
include '../Schedule/Subject.php';
include 'resource.inc';
include '../curriculum/user.processor.php';

$total_number  = 0;
$aut           = getAuthorised();
$obj           = new group();
$obj_group     = new group();
$obj_group->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
$obj_group->Load($database);
$ds     = array();
$msg    = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$action = $_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '');

$current_term    = 0;
$subject         = new sclass();
$syllabus        = new sclass();
$course          = new sclass();
$subjectClass    = new sclass();
$syllabusClass   = new sclass();
$department      = new sclass();
$group           = new sclass();
$search_value    = "";
$department_id   = null;
$table           = "";
$ds              = array();
$res             = null;
$login           = get_form_var('login', 'string');
$slot_list       = null;
$group_slot_list = array();
$list_group_id   = $_REQUEST['list_group_id'];

class group_list
{

    function pageload($numberOfPage = 50)
    {
        global $subjectClass, $department, $database, $msg, $obj_group, $action, $syllabusClass, $db_common_database, $aut;

        $department->tableName  = "$db_common_database.fu_department";
        $department->fieldName  = "department_name,department_code";
        $department->fieldValue = "id";
        $department->strOrder   = "ord asc";
        $department->getList($database);

        $subjectClass                 = new sclass();
        $subjectClass->tableName      = "$db_common_database.fu_subject";
        $subjectClass->fieldName      = "subject_name";
        $subjectClass->aliasFieldName = "subject_name";
        $subjectClass->fieldValue     = "id";
        $subjectClass->strWhere       = " 1=1 ";
        $subjectClass->strOrder       = 'subject_code asc';
        if (!empty($_REQUEST['department_id'])) {
            $subjectClass->strWhere .= " and department_id ='" . ($_REQUEST['department_id']) . "'";
        }
        $subjectClass->getList($database);

        $syllabusClass                 = new sclass();
        $syllabusClass->tableName      = "$db_common_database.t7_grade_syllabus";
        $syllabusClass->fieldName      = "syllabus_name";
        $syllabusClass->aliasFieldName = "syllabus_name";
        $syllabusClass->fieldValue     = "id";
        $syllabusClass->strWhere       = " 1=1 ";
        $syllabusClass->strOrder       = 'subject_code asc';
        if (!empty($_REQUEST['subject_id'])) {
            $syllabusClass->strWhere .= " and subject_id ='" . ($_REQUEST['subject_id']) . "'";
        }
        $syllabusClass->getList($database);


        $obj_group     = new group();
        $obj_group->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $obj_group->Load($database);
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));
        switch ($action) {
            case 'dodelete':
                if (!$obj->is_started) {
                    $obj_group->delete($database);
                    log::log_this("group", $aut[1], "delete", "delete group " . $obj_group->group_name, $obj_group->id, "add group ", "", "0", $database);
                    $msg = "<span style='color: red;'>Delete Class Success.</span>";
                } else {
                    $msg = _("Đây là lớp đang học vì vậy không thể xóa");
                }
            default :
                break;
        }
        group_list::loadDS($numberOfPage);
        update_cache_group();
    }

    function loadDS($numberOfPage)
    {
        global $database, $total_number, $search_value, $ds, $objpagenav, $group_slot_list, $group_teacher_list, $db_common_database, $checkPermissionConnectAllData;
        $userLogin = $_SESSION['UserName'];

        $OrderBy           = "id desc ";
        $NumOfItemsPerPage = $numberOfPage;
        $search_value      = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or       = array();
        $creteria_and      = array();

        $department_id        = $_REQUEST["department_id"];
        $group_name           = $_REQUEST["group_name"];
        $subject_id           = $_REQUEST["subject_id"];
        $syllabus_id          = $_REQUEST["syllabus_id"];
        $campus_id            = $_REQUEST["campus_id"];
        $group_status         = $_REQUEST["group_status"];
        $group_mode           = $_REQUEST["group_mode"];
        $teacher              = $_REQUEST["teacher"];
        $academic_facilitator = $_REQUEST["academic_facilitator"];
        $class_observation    = $_REQUEST["class_observation"];
        $current_date         = date("Y-m-d");
        $current_date_add_30  = date('Y-m-d', strtotime($current_date . ' + 30 days'));

        if (!$checkPermissionConnectAllData) {
            $creteria_and[] = (object)array("FieldName" => "fu_group.campus_id", "FieldValue" => "SELECT a.id FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' ", "Type" => 'IN');
        }

        if ($department_id) {
            $creteria_and[] = (object)array("FieldName" => "psubject_id", "FieldValue" => "Select id from $db_common_database.fu_subject where department_id='$department_id'", "Type" => 'IN');
        }

        if ($subject_id) {
            $creteria_and[] = (object)array("FieldName" => "psubject_id", "FieldValue" => $subject_id, "Type" => 'eq');
        }

        if ($syllabus_id) {
            $creteria_and[] = (object)array("FieldName" => "syllabus_id", "FieldValue" => $syllabus_id, "Type" => 'eq');
        }

        if ($group_name) {
            $creteria_and[] = (object)array("FieldName" => "group_name", "FieldValue" => $group_name, "Type" => "like");
        }

        if ($campus_id) {
            $creteria_and[] = (object)array("FieldName" => "fu_group.campus_id", "FieldValue" => $campus_id, "Type" => "eq");
        }

        if ($group_status != '') {
            $creteria_and[] = (object)array("FieldName" => "group_status", "FieldValue" => $group_status, "Type" => "eq");
        }

        if ($group_mode != '') {
            $creteria_and[] = (object)array("FieldName" => "group_mode", "FieldValue" => $group_mode, "Type" => "eq");
        }

        if (!empty($academic_facilitator)) {
            $creteria_and[] = (object)array("FieldName" => "academic_facilitator_email", "FieldValue" => $academic_facilitator, "Type" => "eq");
        }

        if ($class_observation != '') {
            if ($class_observation == 1) {
                $creteria_and[] = (object)array("FieldName" => "fu_group.id", "FieldValue" => "SELECT id FROM `fu_group` where STR_TO_DATE(group_end_date, '%d/%m/%Y') <='$current_date_add_30' ", "Type" => 'IN');
                $creteria_and[] = (object)array("FieldName" => "fu_group.id", "FieldValue" => "SELECT group_id FROM `observation_teacher`  ", "Type" => 'NOT IN');
            } else if ($class_observation == 0) {
                $creteria_and[] = (object)array("FieldName" => "fu_group.id", "FieldValue" => "SELECT id FROM `fu_group` where STR_TO_DATE(group_end_date, '%d/%m/%Y') >='$current_date_add_30' ", "Type" => 'IN');
            }
        }

        $creteria_and[] = (object)array("FieldName" => "group_created", "FieldValue" => 1, "Type" => "eq");

        $PageNo        = $_POST["group_pageno"] ? $_POST["group_pageno"] : ($_REQUEST["group_pageno"] ? $_REQUEST["group_pageno"] : 1);
        $NumberOfPages = null;

        group::GetList("", "group_info", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "group");
        $res        = $database->_cursor;
    }

}

$arr_addnew = array();

class group_edit
{

    function pageload()
    {
        global $action, $ds, $obj_group, $database, $department, $subjectClass, $syllabusClass, $department_id, $db_common_database;

        $obj_group     = new group();
        $obj_group->id = $_POST['id'] ? $_POST['id'] : ($_REQUEST['id'] ? $_REQUEST['id'] : "");
        $obj_group->Load($database);
        if ($obj_group->psubject_id) {
            $sql           = "select department_id from $db_common_database.fu_subject where id='" . $obj_group->psubject_id . "'";
            $department_id = $database->excute_query_get_one_result($sql);
        }

        $department->tableName  = "$db_common_database.fu_department";
        $department->fieldName  = "department_name,department_code";
        $department->fieldValue = "id";
        $department->strOrder   = "ord asc";
        $department->strWhere = "inactive = 0";
        $department->getList($database);

        $selected_department_id = $_REQUEST['department_id'] > 0 ? $_REQUEST['department_id'] : $department_id;
        $selected_subject_id    = $_REQUEST['subject_id'] > 0 ? $_REQUEST['subject_id'] : $obj_group->psubject_id;
        if ($selected_department_id > 0 && $selected_subject_id > 0) {
            $subject_department_id = $database->excute_query_get_one_result("select department_id from $db_common_database.fu_subject where id='" . $selected_subject_id . "'");
            if ($subject_department_id != $selected_department_id) {
                $selected_subject_id = 0;
                $_REQUEST['subject_id'] = '';
            }
        }

        $subjectClass                 = new sclass();
        $subjectClass->tableName      = "$db_common_database.fu_subject";
        $subjectClass->fieldName      = "subject_name";
        $subjectClass->aliasFieldName = "subject_name";
        $subjectClass->fieldValue     = "id";
        $subjectClass->strWhere       = " inactive=0 ";
        $subjectClass->strOrder       = 'subject_code asc';
        if ($selected_department_id > 0) {
            $subjectClass->strWhere .= " and department_id ='" . $selected_department_id . "'";
        } else {
            $subjectClass->strWhere .= " and 1=0";
        }

        $subjectClass->getList($database);

        $syllabusClass                 = new sclass();
        $syllabusClass->tableName      = "$db_common_database.t7_grade_syllabus";
        $syllabusClass->fieldName      = "syllabus_name";
        $syllabusClass->aliasFieldName = "syllabus_name";
        $syllabusClass->fieldValue     = "id";
        $syllabusClass->strWhere       = " inactive=0 ";
        $syllabusClass->strOrder       = 'subject_code asc';
        if ($selected_subject_id > 0) {
            $syllabusClass->strWhere .= " and subject_id ='" . $selected_subject_id . "'";
        } else {
            $syllabusClass->strWhere .= " and 1=0";
        }

        $syllabusClass->getList($database);

        $action = $_REQUEST['action'] ? $_REQUEST['action'] : ($_POST['action'] ? $_POST['action'] : $action);

        switch ($action) {
            case 'dosave':
                $obj_group->Load($database);
                group_edit::dosave();
                update_cache_group();
                break;
            case 'dosaveClassInfo':
                group_edit::dosaveClassInfo();
                break;
            case 'confirmClass':
                group_edit::confirmClass();
                break;
            case 'doadd':
                group_edit::do_add_teacher();
                break;
            case 'doadd_ta':
                group_edit::do_add_ta();
                break;
        }

    }

    function do_add_teacher()
    {
        global $database, $msg;
        $msg           = "";
        $teacher_login = $_POST['teacher_login'];
        $group_id      = trim($_POST['group_id']);
        $teacher_login = trim($teacher_login);
        $sql           = "select count(1) from fu_user where user_login='$teacher_login'";
        $teacher_count = $database->excute_query_get_one_result($sql);
        if ($teacher_count == 0 || empty($teacher_count)) { //có tồn tại tài khoản sinh viên này
            $msg .= "Không tìm thấy teacher nào có Userlogin là <font color=red>$teacher_login</font>.<br>";
        } else {
            $sql = "insert into fu_group_teacher (groupid, teacher_login,date) value ('$group_id', '$teacher_login', now())";
            $database->excute_non_query($sql);
            $sql = "update  fu_group_teacher a, fu_group b set a.campus_id = b.campus_id where a.groupid = b.id and a.groupid = '$group_id'";
            $database->excute_non_query($sql);
        }
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }

    function do_add_ta()
    {
        global $database, $msg;

        $msg = "";
        $ta_login = trim($_POST['ta_login']);
        $group_id = trim($_POST['group_id']);
        $sql = "SELECT COUNT(1) FROM fu_user WHERE user_login='$ta_login'";
        $ta_count = $database->excute_query_get_one_result($sql);
        if ($ta_count == 0 || empty($ta_count)) {
            $msg .= "Không tìm thấy TA nào có Userlogin là <font color=red>$ta_login</font>.<br>";
        } else {

            $sql = "INSERT INTO fu_group_ta (groupid, ta_login, date)
                VALUES ('$group_id', '$ta_login', NOW())";
            $database->excute_non_query($sql);
            $sql = "UPDATE fu_group_ta a, fu_group b 
                SET a.campus_id = b.campus_id 
                WHERE a.groupid = b.id 
                AND a.groupid = '$group_id'";
            $database->excute_non_query($sql);
        }
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }

    function dosave()
    {
        global $database, $obj_group, $msg, $aut;
        $campus_id   = $_REQUEST['campus_id'];
        $syllabus_id = $_REQUEST['syllabus_id'];
        if ($_REQUEST[isInsert] == 1) {
            $group_name = trim($_REQUEST['group_name']);
            if ($group_name != "" && !empty($syllabus_id) && !empty($campus_id)) {
                $sql         = "select count(1) from fu_group where group_name='$group_name' and group_created = 1";
                $group_count = $database->excute_query_get_one_result($sql);
                if ($group_count == 0 || empty($group_count)) {
                    $group                     = new group();
                    $group->isInsert           = 1;
                    $group->lastmodifier_login = $aut[1];
                    $group->type               = 1;
                    $group->body_id            = 0;
                    $group->campus_id          = $campus_id;
                    $group->syllabus_id        = $syllabus_id;
                    $group->group_name         = $group_name;
                    $group->group_created      = -1;
                    $group->save($database);
                    update_cache_group();
                    log::log_this("group", $aut[1], "add", "add group " . $group->group_name, $group->id, "add group ", "", "0", $database);
                    header('Location: add_step2.php?id=' . $group->id);
                } else {
                    $msg = "<span style='display: block;color: red;text-align: center;font-size: 18px;'>This class name already exists on the system.</span>";
                }
            } else {
                $msg = "<span style='color: red;'>Class info and teacher info must be filled out to add a new class successfully.</span>";
            }
            return;
        }
        $group_id       = mysql_real_escape_string($_REQUEST['id']);
        $last_modifier  = mysql_real_escape_string($aut[1]);
        $new_group_name = mysql_real_escape_string($_REQUEST['group_name']);
        $subject_id     = mysql_real_escape_string($_REQUEST['subject_id']);
        $syllabus_id    = mysql_real_escape_string($_REQUEST['syllabus_id']);
        $sql            = "UPDATE fu_group set lastmodifier_login = '$last_modifier', group_name = '$new_group_name', syllabus_id = '$syllabus_id', psubject_id = '$subject_id' WHERE id = $group_id";
        $database->excute_non_query($sql);
        $obj_group->id = $_REQUEST['id'];
        $obj_group->Load($database);
        update_cache_group();
        log::log_this("group", $aut[1], "edit", "edit group " . $new_group_name, $group_id, "edit group ", "", "0", $database);
        $msg = "<span style='color:green;'>Update successful.</span>";
        echo "<script type='text/javascript'> setTimeout(function(){
    window.top.location='group_add.php?id=$group_id&action_class=edit';
}, 2000);</script>";
    }

    function dosaveClassInfo()
    {
        global $database;
        $groupid                    = mysql_real_escape_string(trim($_REQUEST['groupid']));
        $group_time_learn           = mysql_real_escape_string(trim($_REQUEST['group_time_learn']));
        $group_start_date           = mysql_real_escape_string(trim($_REQUEST['group_start_date']));
        $group_end_date             = mysql_real_escape_string(trim($_REQUEST['group_end_date']));
        $group_status               = mysql_real_escape_string(trim($_REQUEST['group_status']));
        $group_mode                 = mysql_real_escape_string(trim($_REQUEST['group_mode']));
        $group_num_of_student       = mysql_real_escape_string(trim($_REQUEST['group_num_of_student']));
        $zoom_link                  = mysql_real_escape_string(trim($_REQUEST['zoom_link']));
        $zoom_id                    = mysql_real_escape_string(trim($_REQUEST['zoom_id']));
        $zoom_password              = mysql_real_escape_string(trim($_REQUEST['zoom_password']));
        $zoom_link2                 = mysql_real_escape_string(trim($_REQUEST['zoom_link2']));
        $zoom_id2                   = mysql_real_escape_string(trim($_REQUEST['zoom_id2']));
        $zoom_password2             = mysql_real_escape_string(trim($_REQUEST['zoom_password2']));
        $academic_facilitator       = mysql_real_escape_string(trim($_REQUEST['academic_facilitator']));
        $academic_facilitator_email = mysql_real_escape_string(trim($_REQUEST['academic_facilitator_email']));
        $academic_facilitator_phone = mysql_real_escape_string(trim($_REQUEST['academic_facilitator_phone']));
        $academic_supervisor        = mysql_real_escape_string(trim($_REQUEST['academic_supervisor']));
        $academic_supervisor_email  = mysql_real_escape_string(trim($_REQUEST['academic_supervisor_email']));
        $academic_supervisor_phone  = mysql_real_escape_string(trim($_REQUEST['academic_supervisor_phone']));
        $sql                        = "update fu_group set group_created = 0, group_mode= '$group_mode', group_status= '$group_status', group_time_learn='$group_time_learn', group_start_date='$group_start_date', group_end_date='$group_end_date', group_num_of_student='$group_num_of_student', 
                    zoom_link='$zoom_link',zoom_id='$zoom_id',zoom_password='$zoom_password',zoom_link2='$zoom_link2',zoom_id2='$zoom_id2',zoom_password2='$zoom_password2',academic_facilitator='$academic_facilitator',academic_facilitator_email='$academic_facilitator_email',academic_facilitator_phone='$academic_facilitator_phone',
                    academic_supervisor='$academic_supervisor',academic_supervisor_email='$academic_supervisor_email',academic_supervisor_phone='$academic_supervisor_phone'
                     where id='$groupid'";
        $database->excute_non_query($sql);
        header('Location: add_step3.php?id=' . $groupid);
    }

    function confirmClass()
    {
        global $database;
        $groupid = mysql_real_escape_string(trim($_REQUEST['groupid']));
        $sql     = "update fu_group set group_created = 1 where id='$groupid' and group_created = 0";
        $database->excute_non_query($sql);
        header('Location: add_step5.php?id=' . $groupid);
    }
}

?>