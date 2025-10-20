<?php

include 'resource.inc';
include "label.php";
include_once "../core/student_status.php";
require_once('../cmsEmail/phpmailer/class.phpmailer.php');
require_once '../cmsEmail/phpmailer/PHPMailerAutoload.php';
$total_number   = 0;
$aut            = getAuthorised();
$obj            = new user();
$ds             = array();
$msg            = $_POST["msg"] ? $_POST["msg"] : ($_REQUEST["msg"] ? $_REQUEST["msg"] : '');
$action         = null;
$role           = new sclass();
$user_curri_arr = new sclass();
$user_level     = 1;
$obj_user       = null;
$search_value   = "";
$res            = null;
$login          = get_form_var('login', 'string');
$class_code     = $_REQUEST['class_code'] ? $_REQUEST['class_code'] : 'all';;

class user_list
{

    function pageload($user_type = null)
    {
        global $role, $database, $msg, $objdoe, $action;
        $role->tableName  = "fu_user_level";
        $role->fieldName  = "name";
        $role->fieldValue = "number";
        $role->getList($database);

        $action = trim(($_POST["user_action"] ? $_POST["user_action"] : ($_REQUEST["user_action"] ? $_REQUEST["user_action"] : '')));
        switch ($action) {
            case 'dodelete':
                $objdoe->delete($database);
                $msg = "Delete completed";
                common::Redirect(common::refineParamenter('', ''));
            default :
                break;
        }
        user_list::loadDS($user_type);
    }

    function pageloadTeacher($user_type = null)
    {
        global $database, $total_number, $user_level, $search_value, $ds, $objpagenav, $checkPermissionConnectAllData, $role, $database, $msg, $objdoe, $action;
        $role->tableName  = "fu_user_level";
        $role->fieldName  = "name";
        $role->fieldValue = "number";
        $role->getList($database);

        $OrderBy                   = "user_code asc";
        $NumOfItemsPerPage         = 30;
        $search_value              = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or               = array();
        $creteria_and              = array();
        $campus_id                 = $_REQUEST["campus_id"];
        $campus_in_charge          = $_REQUEST['campus_in_charge'];
        $type_of_teaching_contract = $_REQUEST['type_of_teaching_contract'];
        $department                = $_REQUEST['department'];
        $is_delete                 = $_REQUEST['is_delete'];
        $qegree_qualification      = $_REQUEST['qegree_qualification'];
        $teaching_apability        = $_REQUEST['teaching_apability'];
        $available_teaching_days   = $_REQUEST['available_teaching_days'];
        $teacher                   = $_REQUEST['teacher'];
        $nationality               = $_REQUEST['nationality'];
        $export                    = $_REQUEST['export'];


        $campusList = implode(",", $_SESSION['campus_code']);

        if (!$checkPermissionConnectAllData) {
            $creteria_and[] = (object)array("FieldName" => "user_login", "FieldValue" => "SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($campusList) ", "Type" => 'IN');
        }
        if ($campus_id) {
            $creteria_and[] = (object)array("FieldName" => "user_login", "FieldValue" => "SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id='$campus_id'", "Type" => 'IN');
        }
        if ($campus_in_charge) {
            $creteria_and[] = (object)array("FieldName" => "campus_in_charge", "FieldValue" => $campus_in_charge, "Type" => 'eq');
        }
        if ($type_of_teaching_contract) {
            $creteria_and[] = (object)array("FieldName" => "type_of_teaching_contract", "FieldValue" => $type_of_teaching_contract, "Type" => 'eq');
        }
        if ($nationality) {
            $creteria_and[] = (object)array("FieldName" => "nationality", "FieldValue" => $nationality, "Type" => 'eq');
        }
        if ($is_delete && $is_delete != '') {
            $creteria_and[] = (object)array("FieldName" => "is_delete", "FieldValue" => $is_delete, "Type" => 'eq');
        } else {
            $creteria_and[] = (object)array("FieldName" => "is_delete", "FieldValue" => 0, "Type" => 'eq');
        }
        if ($qegree_qualification) {
            $creteria_and[] = (object)array("FieldName" => "qegree_qualification", "FieldValue" => $qegree_qualification, "Type" => 'like');
        }
        if ($teaching_apability) {
            $creteria_and[] = (object)array("FieldName" => "teaching_apability", "FieldValue" => $teaching_apability, "Type" => 'like');
        }
        if ($available_teaching_days) {
            $creteria_and[] = (object)array("FieldName" => "available_teaching_days", "FieldValue" => $available_teaching_days, "Type" => 'like');
        }
        if ($available_teaching_days) {
            $creteria_and[] = (object)array("FieldName" => "available_teaching_days", "FieldValue" => $available_teaching_days, "Type" => 'eq');
        }

        $creteria_and[] = (object)array("FieldName" => "user_level", "FieldValue" => 2, "Type" => 'eq');
        if ($teacher) {
            $creteria_and[] = (object)array("FieldName" => "user_login", "FieldValue" => "'" . $teacher . "'", "Type" => 'eq');
        }

        $PageNo = $_POST["user_pageno"] ? $_POST["user_pageno"] : ($_REQUEST["user_pageno"] ? $_REQUEST["user_pageno"] : 1);
        if ($export == 1) {
            $PageNo            = 0;
            $NumOfItemsPerPage = 10000;
        }
        $NumberOfPages = null;
        user::GetList("", "fu_user", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number, $user_type);
        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "user");
        $res        = $database->_cursor;
    }

    function loadDS($user_type = null)
    {
        global $database, $total_number, $user_level, $search_value, $ds, $objpagenav, $checkPermissionConnectAllData;

        $OrderBy           = "user_code asc";
        $NumOfItemsPerPage = 30;
        $user_level        = $_POST['user_level'] ? $_POST['user_level'] : ($_REQUEST["user_level"] ? $_REQUEST["user_level"] : '');
        $is_delete         = $_REQUEST['is_delete'];
        $staff_type        = $_REQUEST['staff_type'];
        $search_value      = $_POST['search_value'] ? $_POST['search_value'] : ($_REQUEST["search_value"] ? $_REQUEST["search_value"] : '');
        $creteria_or       = array();
        $creteria_and      = array();
        $campus_id         = $_REQUEST["campus_id"];
        $campusList        = implode(",", $_SESSION['campus_code']);

        if (!isset($_REQUEST['is_delete'])) {
            $creteria_and[] = (object)array("FieldName" => "is_delete", "FieldValue" => 0, "Type" => 'eq');
        } else {
            $creteria_and[] = (object)array("FieldName" => "is_delete", "FieldValue" => $is_delete, "Type" => 'eq');
        }
        if (!$checkPermissionConnectAllData) {
            $creteria_and[] = (object)array("FieldName" => "user_login", "FieldValue" => "SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($campusList) ", "Type" => 'IN');
        }

        $creteria_and[] = (object)array("FieldName" => "user_level", "FieldValue" => $user_level, "Type" => 'eq');
        if ($campus_id) {
            $creteria_and[] = (object)array("FieldName" => "user_login", "FieldValue" => "SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id='$campus_id'", "Type" => 'IN');
        }
        if ($staff_type) {
            $creteria_and[] = (object)array("FieldName" => "staff_type", "FieldValue" => $staff_type, "Type" => 'eq');
        }
        $creteria_and[] = (object)array("FieldName" => "is_delete", "FieldValue" => $is_delete, "Type" => 'eq');
        $creteria_or[0] = (object)array("FieldName" => "user_code", "FieldValue" => $search_value, "Type" => 'like');
        $creteria_or[1] = (object)array("FieldName" => "user_givenname", "FieldValue" => $search_value, "Type" => 'like');
        $creteria_or[2] = (object)array("FieldName" => "user_surname", "FieldValue" => $search_value, "Type" => 'like');
        $creteria_or[3] = (object)array("FieldName" => "user_middlename", "FieldValue" => $search_value, "Type" => 'like');
        $creteria_or[4] = (object)array("FieldName" => "user_login", "FieldValue" => $search_value, "Type" => 'like');
        $creteria_or[5] = (object)array("FieldName" => "user_email", "FieldValue" => $search_value, "Type" => 'like');

        $PageNo        = $_POST["user_pageno"] ? $_POST["user_pageno"] : ($_REQUEST["user_pageno"] ? $_REQUEST["user_pageno"] : 1);
        $NumberOfPages = null;
        user::GetList("", "fu_user", $creteria_and, $creteria_or, $OrderBy, $NumOfItemsPerPage, $PageNo, $NumberOfPages, $ds, $database, $total_number, $user_type);
        $objpagenav = new pagenav($NumberOfPages, $PageNo, $NumOfItemsPerPage, "user");
        $res        = $database->_cursor;
    }

}

class user_edit
{

    function pageload($user_type = null)
    {
        global $login, $role, $database, $obj_user, $msg;
        $role->tableName  = "fu_user_level";
        $role->fieldName  = "name";
        $role->fieldValue = "number";
        $role->getList($database);
        $obj_user = new user();
        $login = get_form_var('login', 'string');

        if (!isset($login) || strlen($login) == 0) {
            $login = isset($_POST['user_login']) ? $_POST['user_login'] : '';
        }
        $obj_user->user_login = $login;

        $action = trim(isset($_POST["action"]) ? $_POST["action"] : (isset($_REQUEST["action"]) ? $_REQUEST["action"] : ''));

        if (isset($_GET['msg'])) {
            $msg = $_GET['msg'];
        } elseif (isset($_POST['msg'])) {
            $msg = $_POST['msg'];
        }

        switch ($action) {
            case 'check_staff_code':
                $ma_nguoi_dung = isset($_POST["ma_nguoi_dung"]) ? trim($_POST["ma_nguoi_dung"]) : '';
                if (empty($ma_nguoi_dung)) {
                    $msg = "<span style='color:red; font-size: 12px'>Vui lòng nhập mã để kiểm tra.</span>";
                } else {
                    $escaped_ma = addslashes($ma_nguoi_dung);
                    $sql = "SELECT * FROM fu_user WHERE ma_nguoi_dung = '" . $escaped_ma . "'";
                    $userInfo = $database->excute_query_return_record($sql);

                    if (!empty($userInfo)) {
                        $msg = "<span style='color:red; font-size: 12px'>Mã người dùng đã tồn tại.</span>";
                    } else {
                        $msg = "<span style='color:green; font-size: 12px'>Mã người dùng hợp lệ.</span>";
                    }
                }


                $xhr = isset($_SERVER['HTTP_X_REQUESTED_WITH']) ? strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) : '';
                if ($xhr === 'xmlhttprequest') {

                    if (ob_get_level()) ob_end_clean();
                    header('Content-Type: text/html; charset=utf-8');
                    echo $msg;
                    exit;
                }
                break;

            case 'change_pass_staff':
                if (!empty($login)) {
                    $obj_user->Load($database);
                }
                user_edit::change_pass_staff($user_type);
                break;
            case 'dosave_user_staff':
                if (!empty($login)) {
                    $obj_user->Load($database);
                }
                user_edit::dosave_user_staff($user_type);
                break;
            case 'doedit':
                if (!empty($login)) {
                    $obj_user->Load($database);
                }
                break;
            default :
                if (empty($login)) {
                } else {
                    $obj_user->Load($database);
                }
                break;
        }
        if (empty($login) && $_SERVER['REQUEST_METHOD'] === 'POST' && $action !== 'dosave_user_staff') {
            $arrayField = isset($obj_user->fieldList) ? $obj_user->fieldList : [];
            foreach ($arrayField as $field) {
                if (isset($_POST[$field])) {
                    $postValue = $_POST[$field];
                    if ($field !== 'user_pass' && !is_array($postValue)) {
                        $obj_user->$field = trim($postValue);
                    } elseif (is_array($postValue)) {
                        $obj_user->$field = $postValue;
                    }
                }
            }
            if (isset($_POST['teaching_apability']) && is_array($_POST['teaching_apability'])) {
                $obj_user->teaching_apability = implode(',', $_POST['teaching_apability']);
            }
            if (isset($_POST['available_teaching_days']) && is_array($_POST['available_teaching_days'])) {
                $obj_user->available_teaching_days = implode(',', $_POST['available_teaching_days']);
            }
            if (isset($_POST['qegree_qualification']) && is_array($_POST['qegree_qualification'])) {
                $obj_user->qegree_qualification = implode(',', $_POST['qegree_qualification']);
            }
            if (isset($_POST['campus']) && is_array($_POST['campus'])) {
            }
        }
    }

    function dosave_user_staff($user_type = null)
    {
        global $database, $obj_user, $msg;
        $login         = get_form_var('user_login', 'string');
        $imageFileLink = "";
        $file          = $_FILES['user_image'];
        $allowed       = array('gif', 'png', 'jpg');
        $ext           = pathinfo($file['name'], PATHINFO_EXTENSION);
        if ($file["tmp_name"] && in_array($ext, $allowed)) {
            move_uploaded_file($file["tmp_name"], "images/" . $file['name']);
            $imageFileLink = "images/" . $file['name'];
        }
        $user_email = $_POST["user_email"];
        $ma_nguoi_dung = $_POST["ma_nguoi_dung"];
        $sql        = "select * from fu_user where user_login='$login' or user_email = '$user_email' or ma_nguoi_dung = '$ma_nguoi_dung'";
        $userInfo   = $database->excute_query_return_record($sql);
        if (!empty($userInfo) && $_POST["isInsert"] == 1) {
            $msg = _("<span style='color:red'>Tài khoản này đã tồn tại, không thể tạo mới</span>");
            return false;
        }
        $arrayField         = $obj_user->fieldList;
        $obj_user->isInsert = $_POST["isInsert"];
        for ($i = 0, $n = count($arrayField); $i < $n; $i++) {
            if ($arrayField[$i] == "user_pass") {
                if ($_POST["user_pass"] != null and $_POST["user_pass"] != "") {
                    $pass                = md5($_POST["user_pass"]);
                    $obj_user->user_pass = $pass;
                }
                continue;
            }

            if ($arrayField[$i] == "user_DOB") {
                $obj_user->user_DOB = common::ConvertDateXuoi($_POST["user_DOB"]);
                continue;
            }

            if ($arrayField[$i] == "teaching_apability") {
                $obj_user->teaching_apability = implode(",", $_POST["teaching_apability"]);
                continue;
            }

            if ($arrayField[$i] == "available_teaching_days") {
                $obj_user->available_teaching_days = implode(",", $_POST["available_teaching_days"]);
                continue;
            }

            if ($arrayField[$i] == "qegree_qualification") {
                $obj_user->qegree_qualification = implode(",", $_POST["qegree_qualification"]);
                continue;
            }

            if ($arrayField[$i] == "user_image" && !empty($imageFileLink)) {
                $obj_user->user_image = $imageFileLink;
                continue;
            }

            if ($arrayField[$i] == "user_image" && empty($imageFileLink)) {
                continue;
            }

            if ($arrayField[$i] == "user_code") {
                $obj_user->user_code = $_POST["user_login"];
                continue;
            }

            $name            = $arrayField[$i];
            $obj_user->$name = trim($_POST[$name]);
        }

        $obj_user->save_user_staff($database);

        $aryCampus = get_form_var('campus', 'array');
        if (!empty($aryCampus)) {
            $sql = "delete from fu_user_campus where user_login = '$login'";
            $database->excute_non_query($sql);
            foreach ($aryCampus as $campusID) {
                $sql = "insert into fu_user_campus(campus_id,user_login)
                values('$campusID','$login') ON DUPLICATE KEY UPDATE campus_id = $campusID";
                $database->excute_non_query($sql);
            }
        }

        $sql               = "select * from teacher_resources";
        $teacher_resources = $database->excute_query_return_array_list($sql);
        foreach ($teacher_resources as $obj_teacher_resources) {
            $idTeacherResources = $obj_teacher_resources->id;
            $document_name      = $obj_teacher_resources->document_name;
            $document_link      = $obj_teacher_resources->document_link;
            $document_file      = $obj_teacher_resources->document_file;
            $create_by          = $obj_teacher_resources->create_by;
            $document_des       = $obj_teacher_resources->document_des;
            $document_order     = $obj_teacher_resources->document_order;
            $sql                = "INSERT INTO teacher_resources_detail(resource_id, teacher_login, document_name, document_link, document_file,create_by,document_des,document_order) "
                . "VALUES ('$idTeacherResources', '$login', '$document_name', '$document_link', '$document_file'"
                . ",'$create_by','$document_des','$document_order') ON DUPLICATE KEY UPDATE document_name='$document_name', document_link='$document_link', document_file='$document_file'";
            $database->excute_non_query($sql);
        }

        if ($obj_user->isInsert != 1) {
            $msg = _("Update Success.");
        } else {


            $fullName        = $_POST["user_surname"] . " " . $_POST["user_middlename"] . " " . $_POST["user_givenname"];
            $emailStaff      = $_POST["user_email"];
            $contentSendmail = "Dear $fullName,<br/><br/>
Your account has been created/changed in TLMS system. Use following steps to login toTLMS:<br/>
&nbsp;&nbsp;&nbsp;●&nbsp; Step 1: Browse https://tlms.scotsenglish.edu.vn/login.php<br/>
&nbsp;&nbsp;&nbsp;●&nbsp; Step 2: Use below username and password<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Username: " . $_POST["user_login"] . "<br/>
&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Password: " . $_POST["user_pass"] . "<br/><br/>
 
Thank you and Best regards,<br/>
<b>This email is sent automatically, please don't reply.</b>

            ";
            $msg             = _("Add Success.");
            $mail            = new PHPMailer();
            $mail->IsSMTP();
            $mail->SMTPDebug  = false;
            $mail->SMTPAuth   = true;
            $mail->SMTPSecure = "ssl";
            $mail->Host       = "smtp.gmail.com";
            $mail->Port       = 465;
            $mail->Username   = 'academic_notice@scotsenglish.vn';
            $mail->Password   = 'Vuvanbinh@123';
            $mail->SetFrom("academic_notice@scotsenglish.vn", 'Notice From TLMS ScotsEnglish');
            $mail->IsHTML(true);
            $mail->Subject = "[Scots English Australia] TLMS website Account Setting Alert";
            $mail->addAddress("$emailStaff", "Notice From TLMS ScotsEnglish");
            $mail->CharSet = "utf-8";
            $mail->Body    = $contentSendmail;
            $mail->Send();
        }

        header("Location: edit_staff.php?login=" . $_POST["user_login"] . "&msg=" . $msg);
    }

    function change_pass_staff($user_type = null)
    {
        global $database, $msg;
        $login = $_SESSION['UserName'];

        $old_password         = $_POST["old_password"];
        $new_password         = $_POST["new_password"];
        $confirm_new_password = $_POST["confirm_new_password"];
        if ($new_password != $confirm_new_password) {
            $msg = _("Confirm New Password and New Password must be the same.");
        } else {
            $oldpass  = md5($old_password);
            $sql      = "select * from fu_user where user_login='$login' and user_pass = '$oldpass'";
            $userInfo = $database->excute_query_return_record($sql);
            if (empty($userInfo)) {
                $msg = _("Old password is incorrect.");
            } else {
                $newpassword = md5($new_password);
                $sql         = "update fu_user set user_pass = '$newpassword', is_change_pass = 1 where user_login='$login' ";
                $database->excute_non_query($sql);
                $msg = _("Update Success.");
            }
        }
    }
}

?>