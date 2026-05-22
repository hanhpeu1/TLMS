<?php
session_start();
include_once "resource.inc";
include_once "user/class/user.class.php";

function ms_sso_redirect_error($code)
{
    header("Location: /login.php?statusMicrosoft=" . urlencode($code));
    exit;
}

function ms_sso_parse_name($displayName)
{
    $displayName = trim($displayName);
    if ($displayName === '') {
        return array('', '', '');
    }

    $parts = preg_split('/\s+/', $displayName);
    $given = array_pop($parts);
    $surname = count($parts) > 0 ? array_shift($parts) : $given;
    $middlename = count($parts) > 0 ? implode(' ', $parts) : '';

    if ($surname === $given && $middlename === '') {
        $surname = '';
    }

    return array($surname, $middlename, $given);
}

function ms_sso_get_user_campus_ids($email, $database)
{
    $emailEsc = mysql_real_escape_string($email);
    $dataCampusOfUser = $database->excute_query_return_array_list("SELECT campus_id FROM fu_user_campus WHERE user_login='" . $emailEsc . "' ORDER BY campus_id ASC");
    $aryCampusID = array();
    foreach ($dataCampusOfUser as $campusOfUser) {
        $aryCampusID[] = $campusOfUser->campus_id;
    }
    return $aryCampusID;
}

function ms_sso_login_user($email, $database, $isNewUser = false)
{
    $emailEsc = mysql_real_escape_string($email);

    $userInfo = $database->excute_query_return_record("SELECT user_level, staff_type FROM fu_user WHERE user_login='" . $emailEsc . "' LIMIT 1");
    $userLevel = isset($userInfo['user_level']) ? trim($userInfo['user_level']) : '';
    $staffType = isset($userInfo['staff_type']) ? (int)$userInfo['staff_type'] : 0;

    $needRole = ($userLevel === '' || !in_array($userLevel, array('1', '2', '3')));
    $needStaffType = false;

    $aryCampusID = ms_sso_get_user_campus_ids($emailEsc, $database);
    $needCampus = empty($aryCampusID);

    if ($needRole || $needStaffType || $needCampus) {
        unset($_SESSION['UserName']);
        unset($_SESSION['campus_code']);
        unset($_SESSION['UserPermission']);
        unset($_SESSION['UserPermissionCheck']);
        $_SESSION['pending_user_email'] = $emailEsc;
        $_SESSION['pending_sso'] = 'microsoft';
        $_SESSION['pending_need_role'] = ($needRole || $needStaffType) ? 1 : 0;
        $_SESSION['pending_need_campus'] = $needCampus ? 1 : 0;
        $_SESSION['pending_user_level'] = $userLevel;
        $_SESSION['pending_staff_type'] = $staffType;
        header("Location: /choose_campus_microsoft.php");
        exit;
    }

    $_SESSION['UserName'] = $emailEsc;
    $_SESSION['log_type'] = 'microsoft';
    $_SESSION['campus_code'] = $aryCampusID;
    unset($_SESSION['pending_user_email']);
    unset($_SESSION['pending_sso']);
    unset($_SESSION['pending_need_role']);
    unset($_SESSION['pending_need_campus']);
    unset($_SESSION['pending_user_level']);
    unset($_SESSION['pending_staff_type']);
    header("Location: /index.php");
    exit;
}

if (empty($ms_sso['enabled'])) {
    ms_sso_redirect_error('disabled');
}

if (!isset($_GET['state']) || empty($_SESSION['ms_sso_state']) || $_GET['state'] !== $_SESSION['ms_sso_state']) {
    ms_sso_redirect_error('state');
}
unset($_SESSION['ms_sso_state']);
unset($_SESSION['ms_sso_nonce']);

if (isset($_GET['error'])) {
    ms_sso_redirect_error($_GET['error']);
}

$code = isset($_GET['code']) ? trim($_GET['code']) : '';
if ($code === '') {
    ms_sso_redirect_error('code');
}

$tokenUrl = 'https://login.microsoftonline.com/' . urlencode($ms_sso['tenant_id']) . '/oauth2/v2.0/token';
$postFields = http_build_query(array(
    'client_id' => $ms_sso['client_id'],
    'scope' => 'openid profile email User.Read',
    'code' => $code,
    'redirect_uri' => $ms_sso['redirect_uri'],
    'grant_type' => 'authorization_code',
    'client_secret' => $ms_sso['client_secret']
));

$ch = curl_init($tokenUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
$tokenResponse = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($tokenResponse === false || $httpCode >= 400) {
    ms_sso_redirect_error('token');
}

$tokenData = json_decode($tokenResponse, true);
if (empty($tokenData['access_token'])) {
    ms_sso_redirect_error('access_token');
}

$ch = curl_init('https://graph.microsoft.com/v1.0/me?$select=displayName,givenName,surname,mail,userPrincipalName');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Authorization: Bearer ' . $tokenData['access_token'],
    'Accept: application/json'
));
$profileResponse = curl_exec($ch);
$profileHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($profileResponse === false || $profileHttpCode >= 400) {
    ms_sso_redirect_error('profile');
}

$profile = json_decode($profileResponse, true);
$email = '';
if (!empty($profile['mail'])) {
    $email = trim($profile['mail']);
} elseif (!empty($profile['userPrincipalName'])) {
    $email = trim($profile['userPrincipalName']);
}
$email = strtolower($email);

if ($email === '') {
    ms_sso_redirect_error('email');
}

$companyDomain = strtolower(trim($ms_sso['company_domain']));
if ($companyDomain !== '' && substr($email, -strlen('@' . $companyDomain)) !== '@' . $companyDomain) {
    ms_sso_redirect_error('domain');
}

$sql = "select * from fu_user where user_login='" . mysql_real_escape_string($email) . "' limit 1";
$infoUserLogin = $database->excute_query_return_record($sql);

if (empty($infoUserLogin)) {
    $obj_user = new user();
    $obj_user->isInsert = 1;
    $obj_user->user_login = $email;
    $obj_user->user_pass = md5("Scots@9999!");
    $obj_user->user_level = '';
    $obj_user->user_email = $email;
    $obj_user->user_code = $email;
    $obj_user->is_delete = 0;

    $displayName = !empty($profile['displayName']) ? $profile['displayName'] : '';
    $givenName = !empty($profile['givenName']) ? trim($profile['givenName']) : '';
    $surname = !empty($profile['surname']) ? trim($profile['surname']) : '';
    $middlename = '';

    if ($givenName === '' && $surname === '') {
        list($surname, $middlename, $givenName) = ms_sso_parse_name($displayName);
    }

    $obj_user->user_surname = $surname;
    $obj_user->user_middlename = $middlename;
    $obj_user->user_givenname = $givenName;
    $obj_user->staff_type = '';
    $obj_user->gender = '';
    $obj_user->user_image = '';
    $obj_user->user_telephone = '';
    $obj_user->nick_name = '';
    $obj_user->nationality = '';
    $obj_user->passport_no = '';
    $obj_user->qegree_qualification = '';
    $obj_user->major = '';
    $obj_user->type_of_contract = '';
    $obj_user->legal_documents = '';
    $obj_user->teaching_apability = '';
    $obj_user->available_teaching_days = '';
    $obj_user->type_of_teaching_contract = '';
    $obj_user->start_of_work = '';
    $obj_user->teaching_certificate = '';
    $obj_user->campus_in_charge = '';
    $obj_user->ma_nguoi_dung = '';
    $obj_user->save_user_staff($database);
    ms_sso_login_user($email, $database, true);
}

if (!empty($infoUserLogin['is_delete']) && $infoUserLogin['is_delete'] != 0) {
    ms_sso_redirect_error('deleted');
}

ms_sso_login_user($email, $database, false);
?>