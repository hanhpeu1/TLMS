<?php
session_start();
include "resource.inc";

if (empty($_SESSION['pending_user_email']) || $_SESSION['pending_sso'] !== 'microsoft') {
    header('Location: /login.php');
    exit;
}

$email = mysql_real_escape_string($_SESSION['pending_user_email']);
$needRole = !empty($_SESSION['pending_need_role']);
$needCampus = !empty($_SESSION['pending_need_campus']);
$userLevel = isset($_POST['user_level']) ? (int)$_POST['user_level'] : (isset($_SESSION['pending_user_level']) ? (int)$_SESSION['pending_user_level'] : 0);
$staffType = isset($_POST['staff_type']) ? (int)$_POST['staff_type'] : (isset($_SESSION['pending_staff_type']) ? (int)$_SESSION['pending_staff_type'] : 0);
$campusId = isset($_POST['campus_id']) ? (int)$_POST['campus_id'] : 0;

if (!$needRole) {
    $currentUser = $database->excute_query_return_record("SELECT user_level, staff_type FROM fu_user WHERE user_login='" . $email . "' LIMIT 1");
    $currentUserLevel = isset($currentUser['user_level']) ? trim($currentUser['user_level']) : '';
    if ($currentUserLevel === '' || !in_array($currentUserLevel, array('1', '2', '3'))) {
        $needRole = true;
    }
}

if ($needRole) {
    if ($userLevel !== 1 && $userLevel !== 2) {
        header('Location: /choose_campus_microsoft.php?error=' . urlencode('Vui lòng chọn quyền.'));
        exit;
    }

    if ($userLevel !== 1) {
        $staffType = 0;
    }

    $sql = "UPDATE fu_user SET user_level='" . $userLevel . "', staff_type='" . $staffType . "' WHERE user_login='" . $email . "' LIMIT 1";
    $database->excute_non_query($sql);

    if ($userLevel === 1 && in_array($staffType, array(1, 2))) {
        $roleAlias = 'vai-tro-tai-chi-nhanh';
        $sql = "SELECT COUNT(*) FROM dra_t1_user_role WHERE user_login='" . $email . "' AND role_alias='" . $roleAlias . "'";
        $existsRole = (int)$database->excute_query_get_one_result($sql);
        if ($existsRole <= 0) {
            $sql = "INSERT INTO dra_t1_user_role(user_login, role_alias) VALUES('" . $email . "', '" . $roleAlias . "')";
            $database->excute_non_query($sql);
        }
    }
}

if ($needCampus) {
    if ($campusId <= 0) {
        header('Location: /choose_campus_microsoft.php?error=' . urlencode('Vui lòng chọn một chi nhánh.'));
        exit;
    }

    $sql = "SELECT COUNT(*) FROM fu_campus WHERE id='" . $campusId . "' AND is_deleted = 0";
    $isValidCampus = (int)$database->excute_query_get_one_result($sql);
    if ($isValidCampus <= 0) {
        header('Location: /choose_campus_microsoft.php?error=' . urlencode('Chi nhánh không hợp lệ.'));
        exit;
    }

    $sql = "DELETE FROM fu_user_campus WHERE user_login='" . $email . "'";
    $database->excute_non_query($sql);

    $sql = "INSERT INTO fu_user_campus(campus_id,user_login) VALUES('" . $campusId . "','" . $email . "') ON DUPLICATE KEY UPDATE campus_id='" . $campusId . "'";
    $database->excute_non_query($sql);
}

$dataCampusOfUser = $database->excute_query_return_array_list("SELECT campus_id FROM fu_user_campus WHERE user_login='" . $email . "' ORDER BY campus_id ASC");
$aryCampusID = array();
foreach ($dataCampusOfUser as $campusOfUser) {
    $aryCampusID[] = $campusOfUser->campus_id;
}

$_SESSION['UserName'] = $_SESSION['pending_user_email'];
$_SESSION['log_type'] = 'microsoft';
$_SESSION['campus_code'] = $aryCampusID;
unset($_SESSION['pending_user_email']);
unset($_SESSION['pending_sso']);
unset($_SESSION['UserPermission']);
unset($_SESSION['UserPermissionCheck']);
header('Location: /index.php');
exit;
