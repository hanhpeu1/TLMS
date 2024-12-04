<?php
include "../log/class/log.class.php";
include 'class/notification.class.php';
include 'class/qa.class.php';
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

if ($checkPermissionConnectAllData) {
    $arySendType = array(
        (object)array('name' => 'Teachers of all campuses', 'value' => 100),
        (object)array('name' => 'All teachers of a campus', 'value' => 1),
        (object)array('name' => 'A specific teacher', 'value' => 2),
    );
} else {
    $arySendType = array(
        (object)array('name' => 'Select', 'value' => ''),
        (object)array('name' => 'All teachers of a campus', 'value' => 1),
        (object)array('name' => 'A specific teacher', 'value' => 2),
    );
}

$aryValueSendType = array(
    '100' => 'Teachers of all campuses',
    '1' => 'All teachers of a campus',
    '2' => 'A specific teacher',
);

$aryQASendType = array(
    (object)array('name' => 'Head Office', 'value' => 0),
    (object)array('name' => 'Select Campus Teaching', 'value' => 1),
);

$aryQAValueSendType = array(
    '0' => 'Head Office',
    '1' => 'Select Campus Teaching',
);

class notification_list
{

    function pageload()
    {
        global $database, $msg, $action;

        $obj_notification     = new notification();
        $obj_notification->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $obj_notification->Load($database);
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));
        switch ($action) {
            case 'dodelete':
                $obj_notification->delete($database);
                $sql = "delete from notification_document where notification_id=" . $_REQUEST["id"];
                $database->excute_non_query($sql);
                $sql = "delete from notification_teacher where notification_id=" . $_REQUEST["id"];
                $database->excute_non_query($sql);
                $msg = "<span style='color: red;'>Delete Notice Success.</span>";
            default :
                break;
        }
        notification_list::loadDS();
    }

    function loadDS()
    {
        global $database, $total_number, $search_value, $ds, $objpagenav, $checkPermissionConnectAllData;
        $userLogin = $_SESSION['UserName'];

        $OrderBy           = "id desc ";
        $NumOfItemsPerPage = 50;
        $search_value      = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $campus_id         = $_REQUEST["campus_id"];
        $created_by        = $_REQUEST["created_by"];
        $title             = $_REQUEST["title"];
        $from_date         = $_REQUEST["from_date"];
        $to_date           = $_REQUEST["to_date"];

        $creteria_or  = array();
        $creteria_and = array();


        if ($created_by) {
            $creteria_and[] = (object)array("FieldName" => "created_by", "FieldValue" => $created_by, "Type" => "eq");
        }

        if (!empty($campus_id)) {
            $creteria_and[] = (object)array("FieldName" => "campus", "FieldValue" => $campus_id, "Type" => "like");
        }
        if ($title) {
            $creteria_and[] = (object)array("FieldName" => "title", "FieldValue" => $title, "Type" => "like");
        }

        if (!empty($from_date)) {
            $creteria_and[] = (object)array("FieldName" => "created_at", "FieldValue" => "'" . common::ConvertDateXuoi($from_date) . "'", "Type" => 'gt');
        }

        if (!empty($to_date)) {
            $creteria_and[] = (object)array("FieldName" => "created_at", "FieldValue" => "'" . common::ConvertDateXuoi($to_date) . "'", "Type" => 'lt');
        }

        $PageNo        = $_POST["group_pageno"] ? $_POST["group_pageno"] : ($_REQUEST["group_pageno"] ? $_REQUEST["group_pageno"] : 1);
        $NumberOfPages = null;

        notification::GetList("", "", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "group");
        $res        = $database->_cursor;
    }
}

class qa_list
{

    function pageload()
    {
        global $database, $msg, $action;

        $obj_qa     = new qa();
        $obj_qa->id = $_POST["id"] ? $_POST["id"] : ($_REQUEST["id"] ? $_REQUEST["id"] : '');
        $obj_qa->Load($database);
        $action = trim(strtolower($_POST["action"] ? $_POST["action"] : ($_REQUEST["action"] ? $_REQUEST["action"] : '')));
        switch ($action) {
            case 'dodelete':
                $obj_qa->delete($database);
                $sql = "delete from question_anwer_document where qa_id=" . $_REQUEST["id"];
                $database->excute_non_query($sql);
                $msg = "<span style='color: red;'>Delete Q&A Success.</span>";
            default :
                break;
        }
        qa_list::loadDS();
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

        $title = $_REQUEST["title"];

        if ($title) {
            $creteria_and[] = (object)array("FieldName" => "title", "FieldValue" => $title, "Type" => "like");
        }

        $PageNo        = $_POST["group_pageno"] ? $_POST["group_pageno"] : ($_REQUEST["group_pageno"] ? $_REQUEST["group_pageno"] : 1);
        $NumberOfPages = null;

        qa::GetList("", "", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number);

        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "group");
        $res        = $database->_cursor;
    }
}

$arr_addnew = array();

class notification_edit
{

    function pageload()
    {
        global $action;

        $action = isset($_REQUEST['action']) ? $_REQUEST['action'] : ($_POST['action'] ? $_POST['action'] : $action);

        switch ($action) {
            case 'notification_draff':
                notification_edit::notification_draff();
                break;
            case 'notification_add':
                notification_edit::notification_add();
                break;
            case 'question_anwer_add':
                notification_edit::question_anwer_add();
                break;
            case 'question_anwer_reply':
                notification_edit::question_anwer_reply();
                break;
        }
    }

    function notification_draff()
    {
        global $database, $msg;
        $notificationId       = mysql_real_escape_string(trim($_REQUEST['id']));
        $send_type            = mysql_real_escape_string(trim($_REQUEST['send_type']));
        $teacher_name         = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login        = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $title                = mysql_real_escape_string(trim($_REQUEST['title']));
        $content              = mysql_real_escape_string(trim($_REQUEST['content']));
        $send_mail_to_teacher = !empty($_REQUEST['send_mail_to_teacher']) ? 1 : 0;
        $send_mail_to_af      = !empty($_REQUEST['send_mail_to_af']) ? 1 : 0;
        $send_mail_to_cm      = !empty($_REQUEST['send_mail_to_cm']) ? 1 : 0;
        $campus               = $_REQUEST['campus'];
        $strCampus            = implode(",", $campus);
        $created_by           = $_SESSION['UserName'];
        $date                 = date('Y-m-d H:i:s');
        if (empty($send_type) || empty($title) || empty($content)) {
            $msg = "<h4 style='color:red; text-align:center;'>Bạn phải nhập đầy đủ thông tin</h4>";
            return false;
        }

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `notification` (`title`, `content`, `created_by`, `teacher_name`, `teacher_login`, `send_type`, `campus`, `created_at`, `read_count`, `is_send_mail`, `send_mail_to_teacher`, `send_mail_to_af`, `send_mail_to_cm`, `status`)
            VALUES
                ('$title', '$content', '$created_by', '$teacher_name', '$teacher_login', '$send_type', '$strCampus', '$date', '0', '$send_mail_to_teacher', '$send_mail_to_teacher', '$send_mail_to_af', '$send_mail_to_cm', '0') ON DUPLICATE KEY UPDATE title= '$title', content = '$content';";
            $database->excute_non_query($sql);
            $notificationId = mysql_insert_id();

            if (!empty($_POST["document_name"])) {
                $total_files = count($_POST["document_name"]);
                $target_dir  = 'document/';
                for ($key = 0; $key < $total_files; $key++) {
                    $original_filename = $_FILES['fileUpload']['name'][$key];
                    $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $new_filename      = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
                    $new_filename      = str_replace(" ", "_", $new_filename);
                    $new_filename      = str_replace("'", "", $new_filename);
                    $maxFileSize       = 200 * 1024 * 1024; //20MB
                    $errors            = array();
                    if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                        $errors[$key] = 'File size is greater than allowed size';
                        echo 'File size is greater than allowed size';
                        exit;
                    }

                    $document_name = mysql_real_escape_string($_POST["document_name"][$key]);
                    $document_link = mysql_real_escape_string($_POST["document_link"][$key]);
                    $document_file = "";

                    if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                        move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                        if ($_FILES['fileUpload']['size'][$key] > 0) {
                            $document_file = $new_filename;
                        }
                    }
                    if (!empty($notificationId)) {
                        $sql = "INSERT INTO notification_document(notification_id, document_name, document_link, document_file, document_type,create_by) "
                            . "VALUES ('" . $notificationId . "', '$document_name', '$document_link', '$document_file'"
                            . ", '1', '$created_by')  ON DUPLICATE KEY UPDATE notification_id='$notificationId'";
                        $database->excute_non_query($sql);
                        $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                    } else {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                    }
                }
            }
        } else {
            $sql
                = "update notification set title= '$title', content = '$content' where id='$notificationId'";
            $database->excute_non_query($sql);
        }

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_notification.php?insert=true&id=' . $notificationId);
        }
    }

    function notification_add()
    {
        global $database, $msg;
        $notificationId       = mysql_real_escape_string(trim($_REQUEST['id']));
        $send_type            = mysql_real_escape_string(trim($_REQUEST['send_type']));
        $teacher_name         = mysql_real_escape_string(trim($_REQUEST['teacher_name']));
        $teacher_login        = mysql_real_escape_string(trim($_REQUEST['teacher_login']));
        $title                = mysql_real_escape_string(trim($_REQUEST['title']));
        $content              = mysql_real_escape_string(trim($_REQUEST['content']));
        $send_mail_to_teacher = !empty($_REQUEST['send_mail_to_teacher']) ? 1 : 0;
        $send_mail_to_af      = !empty($_REQUEST['send_mail_to_af']) ? 1 : 0;
        $send_mail_to_cm      = !empty($_REQUEST['send_mail_to_cm']) ? 1 : 0;
        $campus               = $_REQUEST['campus'];
        $strCampus            = implode(",", $campus);
        $created_by           = $_SESSION['UserName'];
        $date                 = date('Y-m-d H:i:s');
        if (empty($send_type) || empty($title) || empty($content)) {
            $msg = "<h4 style='color:red; text-align:center;'>Bạn phải nhập đầy đủ thông tin</h4>";
            return false;
        }
        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `notification` (`title`, `content`, `created_by`, `teacher_name`, `teacher_login`, `send_type`, `campus`, `created_at`, `read_count`, `is_send_mail`, `send_mail_to_teacher`, `send_mail_to_af`, `send_mail_to_cm`, `status`)
            VALUES
                ('$title', '$content', '$created_by', '$teacher_name', '$teacher_login', '$send_type', '$strCampus', '$date', '0', '$send_mail_to_teacher', '$send_mail_to_teacher', '$send_mail_to_af', '$send_mail_to_cm', '1');";
            $database->excute_non_query($sql);
            $notificationId = mysql_insert_id();

            if (!empty($_POST["document_name"])) {
                $total_files = count($_POST["document_name"]);
                $target_dir  = 'document/';
                for ($key = 0; $key < $total_files; $key++) {
                    $original_filename = $_FILES['fileUpload']['name'][$key];
                    $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $new_filename      = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
                    $new_filename      = str_replace(" ", "_", $new_filename);
                    $new_filename      = str_replace("'", "", $new_filename);
                    $maxFileSize       = 200 * 1024 * 1024; //20MB
                    $errors            = array();
                    if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                        $errors[$key] = 'File size is greater than allowed size';
                        echo 'File size is greater than allowed size';
                        exit;
                    }

                    $document_name = mysql_real_escape_string($_POST["document_name"][$key]);
                    $document_link = mysql_real_escape_string($_POST["document_link"][$key]);
                    $document_file = "";

                    if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                        move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                        if ($_FILES['fileUpload']['size'][$key] > 0) {
                            $document_file = $new_filename;
                        }
                    }
                    if (!empty($notificationId)) {
                        $sql = "INSERT INTO notification_document(notification_id, document_name, document_link, document_file, document_type,create_by) "
                            . "VALUES ('" . $notificationId . "', '$document_name', '$document_link', '$document_file'"
                            . ", '1', '$created_by')  ON DUPLICATE KEY UPDATE notification_id='$notificationId'";
                        $database->excute_non_query($sql);
                        $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                    } else {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                    }
                }
            }

            if ($send_type == 100) {
                $sqlListTeacher = "SELECT * FROM fu_user WHERE user_level = 2";
                $listTeacher    = $database->excute_query_return_array_list($sqlListTeacher);
                if (count($listTeacher) > 0) {
                    foreach ($listTeacher as $objTeacher) {
                        $teacherLogin = !empty($objTeacher->user_login) ? $objTeacher->user_login : "";
                        $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '$send_mail_to_teacher') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                        $database->excute_non_query($sql);
                    }
                }

                if ($send_mail_to_af == 1) {
                    $sqlListStaffAF = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 1";
                    $listStaffAF    = $database->excute_query_return_array_list($sqlListStaffAF);
                    if (count($listStaffAF) > 0) {
                        foreach ($listStaffAF as $objStaffAF) {
                            $teacherLogin = !empty($objStaffAF->user_login) ? $objStaffAF->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                            $database->excute_non_query($sql);
                        }
                    }
                }

                if ($send_mail_to_cm == 1) {
                    $sqlListStaffCM = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 3";
                    $listStaffCM    = $database->excute_query_return_array_list($sqlListStaffCM);
                    if (count($listStaffCM) > 0) {
                        foreach ($listStaffCM as $objStaffCM) {
                            $teacherLogin = !empty($objStaffCM->user_login) ? $objStaffCM->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                            $database->excute_non_query($sql);
                        }
                    }
                }
            }

            if ($send_type == 1) {
                $sqlListTeacher = "select user_surname,user_middlename,user_givenname,user_login from fu_user where user_level = 2 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($strCampus))";
                $listTeacher    = $database->excute_query_return_array_list($sqlListTeacher);
                if (count($listTeacher) > 0) {
                    foreach ($listTeacher as $objTeacher) {
                        $teacherLogin = !empty($objTeacher->user_login) ? $objTeacher->user_login : "";
                        $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '$send_mail_to_teacher') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                        $database->excute_non_query($sql);
                    }
                }

                if ($send_mail_to_af == 1) {
                    $sqlListStaffAF = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 1 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($strCampus))";
                    $listStaffAF    = $database->excute_query_return_array_list($sqlListStaffAF);
                    if (count($listStaffAF) > 0) {
                        foreach ($listStaffAF as $objStaffAF) {
                            $teacherLogin = !empty($objStaffAF->user_login) ? $objStaffAF->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                            $database->excute_non_query($sql);
                        }
                    }
                }

                if ($send_mail_to_cm == 1) {
                    $sqlListStaffCM = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 3 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($strCampus))";
                    $listStaffCM    = $database->excute_query_return_array_list($sqlListStaffCM);
                    if (count($listStaffCM) > 0) {
                        foreach ($listStaffCM as $objStaffCM) {
                            $teacherLogin = !empty($objStaffCM->user_login) ? $objStaffCM->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                            $database->excute_non_query($sql);
                        }
                    }
                }
            }

            if ($send_type == 2) {
                $sql = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                VALUES  ('$notificationId', '$teacher_login', '$title', '$content', '$created_by', '$date', '0', '$send_mail_to_teacher') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                $database->excute_non_query($sql);

                if ($send_mail_to_af == 1) {
                    $sqlListAS = "SELECT DISTINCT u.user_login FROM fu_user_campus b,fu_user u WHERE b.user_login=u.user_login AND (u.user_level=1 AND staff_type=1) AND b.campus_id IN (
SELECT campus_id FROM fu_campus a,fu_user_campus b WHERE a.id=b.campus_id AND b.user_login='$teacher_login')";
                    $listAS    = $database->excute_query_return_array_list($sqlListAS);
                    if (count($listAS) > 0) {
                        foreach ($listAS as $objAS) {
                            $teacherLogin = !empty($objAS->user_login) ? $objAS->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }

                if ($send_mail_to_cm == 1) {
                    $sqlListStaffCM = "SELECT DISTINCT u.user_login FROM fu_user_campus b,fu_user u WHERE b.user_login=u.user_login AND (u.user_level=1 AND staff_type=3) AND b.campus_id IN (
SELECT campus_id FROM fu_campus a,fu_user_campus b WHERE a.id=b.campus_id AND b.user_login='$teacher_login')";
                    $listStaffCM    = $database->excute_query_return_array_list($sqlListStaffCM);
                    if (count($listStaffCM) > 0) {
                        foreach ($listStaffCM as $objStaffCM) {
                            $teacherLogin = !empty($objStaffCM->user_login) ? $objStaffCM->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }
            }
        } else {
            $sql
                = "update notification set title= '$title', content = '$content', send_type = '$send_type', campus = '$strCampus', teacher_name = '$teacher_name', teacher_login = '$teacher_login', send_mail_to_teacher ='$send_mail_to_teacher', send_mail_to_af ='$send_mail_to_af', send_mail_to_cm ='$send_mail_to_cm', status = 1 where id='$notificationId'";
            $database->excute_non_query($sql);

            $sql
                = "update notification_teacher a, notification b set a.title= b.title, a.content = b.content, a.is_send_mail = b.send_mail_to_teacher  where a.notification_id = b.id and a.notification_id='$notificationId'";
            $database->excute_non_query($sql);

            if (!empty($_POST["document_name"])) {
                $total_files
                    = count($_POST["document_name"]);
                $target_dir
                    = 'document/';
                for ($key
                         = 0;
                     $key < $total_files;
                     $key++) {
                    $original_filename
                        = $_FILES['fileUpload']['name'][$key];
                    $ext
                        = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $new_filename
                        = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
                    $new_filename
                        = str_replace(" ", "_", $new_filename);
                    $new_filename
                        = str_replace("'", "", $new_filename);
                    $maxFileSize
                        = 200 * 1024 * 1024; //20MB
                    $errors
                        = array();
                    if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                        $errors[$key]
                            = 'File size is greater than allowed size';
                        echo 'File size is greater than allowed size';
                        exit;
                    }

                    $document_name = mysql_real_escape_string($_POST["document_name"][$key]);
                    $document_link = mysql_real_escape_string($_POST["document_link"][$key]);
                    $document_file = "";

                    if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                        move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                        if ($_FILES['fileUpload']['size'][$key] > 0) {
                            $document_file = $new_filename;
                        }
                    }
                    if (!empty($notificationId)) {
                        $sql = "INSERT INTO notification_document(notification_id, document_name, document_link, document_file, document_type,create_by) "
                            . "VALUES ('" . $notificationId . "', '$document_name', '$document_link', '$document_file'"
                            . ", '1', '$created_by')  ON DUPLICATE KEY UPDATE notification_id='$notificationId'";
                        $database->excute_non_query($sql);
                        $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                    } else {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                    }
                }
            }
            if ($send_type == 100) {
                $sql = "delete from notification_teacher where notification_id='$notificationId'";
                $database->excute_non_query($sql);
                $sqlListTeacher = "SELECT * FROM fu_user WHERE user_level = 2";
                $listTeacher    = $database->excute_query_return_array_list($sqlListTeacher);
                if (count($listTeacher) > 0) {
                    foreach ($listTeacher as $objTeacher) {
                        $teacherLogin = !empty($objTeacher->user_login) ? $objTeacher->user_login : "";
                        $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '$send_mail_to_teacher') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                        $database->excute_non_query($sql);
                    }
                }

                if ($send_mail_to_af == 1) {
                    $sqlListStaffAF = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 1";
                    $listStaffAF    = $database->excute_query_return_array_list($sqlListStaffAF);
                    if (count($listStaffAF) > 0) {
                        foreach ($listStaffAF as $objStaffAF) {
                            $teacherLogin = !empty($objStaffAF->user_login) ? $objStaffAF->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }

                if ($send_mail_to_cm == 1) {
                    $sqlListStaffCM = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 3";
                    $listStaffCM    = $database->excute_query_return_array_list($sqlListStaffCM);
                    if (count($listStaffCM) > 0) {
                        foreach ($listStaffCM as $objStaffCM) {
                            $teacherLogin = !empty($objStaffCM->user_login) ? $objStaffCM->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }
            }

            if ($send_type == 1) {
                $sql = "delete from notification_teacher where notification_id='$notificationId'";
                $database->excute_non_query($sql);
                $sqlListTeacher = "select user_surname,user_middlename,user_givenname,user_login from fu_user where (user_level = 2 or (user_level = 1 and staff_type = 1))  and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($strCampus))";
                $listTeacher    = $database->excute_query_return_array_list($sqlListTeacher);
                if (count($listTeacher) > 0) {
                    foreach ($listTeacher as $objTeacher) {
                        $teacherLogin = !empty($objTeacher->user_login) ? $objTeacher->user_login : "";
                        $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '$send_mail_to_teacher') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                        $database->excute_non_query($sql);
                    }
                }

                if ($send_mail_to_af == 1) {
                    $sqlListStaffAF = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 1 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($strCampus))";
                    $listStaffAF    = $database->excute_query_return_array_list($sqlListStaffAF);
                    if (count($listStaffAF) > 0) {
                        foreach ($listStaffAF as $objStaffAF) {
                            $teacherLogin = !empty($objStaffAF->user_login) ? $objStaffAF->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }

                if ($send_mail_to_cm == 1) {
                    $sqlListStaffCM = "SELECT * FROM fu_user WHERE user_level = 1 and staff_type = 3 and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($strCampus))";
                    $listStaffCM    = $database->excute_query_return_array_list($sqlListStaffCM);
                    if (count($listStaffCM) > 0) {
                        foreach ($listStaffCM as $objStaffCM) {
                            $teacherLogin = !empty($objStaffCM->user_login) ? $objStaffCM->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }
            }

            if ($send_type == 2) {
                $sql = "delete from notification_teacher where notification_id='$notificationId'";
                $database->excute_non_query($sql);
                $sql = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                VALUES  ('$notificationId', '$teacher_login', '$title', '$content', '$created_by', '$date', '0', '$send_mail_to_teacher') ON DUPLICATE KEY UPDATE notification_id = $notificationId;";
                $database->excute_non_query($sql);

                if ($send_mail_to_af == 1) {
                    $sqlListAS = "SELECT DISTINCT u.user_login FROM fu_user_campus b,fu_user u WHERE b.user_login=u.user_login AND (u.user_level=1 AND staff_type=1) AND b.campus_id IN (
SELECT campus_id FROM fu_campus a,fu_user_campus b WHERE a.id=b.campus_id AND b.user_login='$teacher_login')";
                    $listAS    = $database->excute_query_return_array_list($sqlListAS);
                    if (count($listAS) > 0) {
                        foreach ($listAS as $objAS) {
                            $teacherLogin = !empty($objAS->user_login) ? $objAS->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }

                if ($send_mail_to_cm == 1) {
                    $sqlListStaffCM = "SELECT DISTINCT u.user_login FROM fu_user_campus b,fu_user u WHERE b.user_login=u.user_login AND (u.user_level=1 AND staff_type=3) AND b.campus_id IN (
SELECT campus_id FROM fu_campus a,fu_user_campus b WHERE a.id=b.campus_id AND b.user_login='$teacher_login')";
                    $listStaffCM    = $database->excute_query_return_array_list($sqlListStaffCM);
                    if (count($listStaffCM) > 0) {
                        foreach ($listStaffCM as $objStaffCM) {
                            $teacherLogin = !empty($objStaffCM->user_login) ? $objStaffCM->user_login : "";
                            $sql          = "INSERT INTO `notification_teacher` (`notification_id`, `user_login`, `title`,  `content`, `created_by`, `created_at`, `status`, `is_send_mail`)
                                        VALUES  ('$notificationId', '$teacherLogin', '$title', '$content', '$created_by', '$date', '0', '1') ON DUPLICATE KEY UPDATE notification_id = $notificationId, title= '$title', content = '$content';";
                            $database->excute_non_query($sql);
                        }
                    }
                }
            }
            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_notification.php?insert=true&id=' . $notificationId);
        }
    }

    function question_anwer_add()
    {
        global $database, $msg;

        $qAId       = mysql_real_escape_string(trim($_REQUEST['id']));
        $send_type  = mysql_real_escape_string(trim($_REQUEST['send_type']));
        $title      = mysql_real_escape_string(trim($_REQUEST['title']));
        $content    = mysql_real_escape_string(trim($_REQUEST['content']));
        $campus     = ($_REQUEST['campus']);
        $strCampus  = implode(",", $campus);
        $created_by = $_SESSION['UserName'];
        $date       = date('Y-m-d H:i:s');

        if ($_REQUEST[isInsert] == 1) {
            $sql = "INSERT INTO `question_anwer` (`title`, `content`, `created_by`,   `send_type`, `campus`, `created_at`, `read_count`)
            VALUES
                ('$title', '$content', '$created_by', '$send_type', '$strCampus', '$date', '0');";
            $database->excute_non_query($sql);
            $qAId = mysql_insert_id();

            if (!empty($_POST["document_name"])) {
                $total_files = count($_POST["document_name"]);
                $target_dir  = 'document/';
                for ($key = 0; $key < $total_files; $key++) {
                    $original_filename = $_FILES['fileUpload']['name'][$key];
                    $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $new_filename      = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
                    $new_filename      = str_replace(" ", "_", $new_filename);
                    $new_filename      = str_replace("'", "", $new_filename);
                    $maxFileSize       = 200 * 1024 * 1024; //20MB
                    $errors            = array();
                    if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                        $errors[$key] = 'File size is greater than allowed size';
                        echo 'File size is greater than allowed size';
                        exit;
                    }

                    $document_name = mysql_real_escape_string($_POST["document_name"][$key]);
                    $document_link = mysql_real_escape_string($_POST["document_link"][$key]);
                    $document_file = "";

                    if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                        move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                        if ($_FILES['fileUpload']['size'][$key] > 0) {
                            $document_file = $new_filename;
                        }
                    }
                    if (!empty($qAId)) {
                        $sql = "INSERT INTO question_anwer_document(qa_id, document_name, document_link, document_file, document_type,create_by) "
                            . "VALUES ('" . $qAId . "', '$document_name', '$document_link', '$document_file'"
                            . ", '1', '$created_by')  ON DUPLICATE KEY UPDATE qa_id='$qAId'";
                        $database->excute_non_query($sql);
                        $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                    } else {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                    }
                }
            }
        } else {
            $sql = "update question_anwer set title= '$title', content = '$content', send_type = '$send_type', campus = '$strCampus'  where id='$qAId'";
            $database->excute_non_query($sql);

            if (!empty($_POST["document_name"])) {
                $total_files = count($_POST["document_name"]);
                $target_dir  = 'document/';
                for ($key = 0; $key < $total_files; $key++) {
                    $original_filename = $_FILES['fileUpload']['name'][$key];
                    $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $new_filename      = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
                    $new_filename      = str_replace(" ", "_", $new_filename);
                    $new_filename      = str_replace("'", "", $new_filename);
                    $maxFileSize       = 200 * 1024 * 1024; //20MB
                    $errors            = array();
                    if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                        $errors[$key] = 'File size is greater than allowed size';
                        echo 'File size is greater than allowed size';
                        exit;
                    }

                    $document_name = mysql_real_escape_string($_POST["document_name"][$key]);
                    $document_link = mysql_real_escape_string($_POST["document_link"][$key]);
                    $document_file = "";

                    if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                        move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                        if ($_FILES['fileUpload']['size'][$key] > 0) {
                            $document_file = $new_filename;
                        }
                    }
                    if (!empty($qAId)) {
                        $sql = "INSERT INTO question_anwer_document(qa_id, document_name, document_link, document_file, document_type,create_by) "
                            . "VALUES ('" . $qAId . "', '$document_name', '$document_link', '$document_file'"
                            . ", '1', '$created_by')  ON DUPLICATE KEY UPDATE qa_id='$qAId'";
                        $database->excute_non_query($sql);
                        $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                    } else {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                    }
                }
            }

            $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
        }

        if ($_REQUEST[isInsert] == 1) {
            header('Location: add_qa.php?insert=true&id=' . $qAId);
        }
    }

    function question_anwer_reply()
    {
        global $database, $msg;

        $qAId       = mysql_real_escape_string(trim($_REQUEST['id']));
        $content    = mysql_real_escape_string(trim($_REQUEST['content']));
        $created_by = $_SESSION['UserName'];
        $date       = date('Y-m-d H:i:s');

        $sql = "INSERT INTO `question_anwer_reply` (`qa_id`, `content`, `created_by`, `created_at`, `read_count`)
            VALUES
                ('$qAId', '$content', '$created_by', '$date', '0');";
        $database->excute_non_query($sql);

        header('Location: reply_qa.php?insert=true&id=' . $qAId);
    }
}

?>