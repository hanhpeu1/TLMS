<?php
include "core/config.inc.php";
include "core/functions.inc";
require_once "core/grab_globals.inc.php";
include "core/dbsys.inc";
include "core/fu_auth.inc";
$config = dirname(__FILE__) . '/hybridauth/config.php';
require_once("hybridauth/Hybrid/Auth.php");
include_once 'resource.inc';
$hybridauth = new Hybrid_Auth($config);
if (!$hybridauth->isConnectedWith($provider) && $_SESSION['log_type'] == "hybrid") {
    $_SESSION['UserName'] = null;
}

if (empty($_SESSION['UserName'])) {
    header("Location: login.php");
}
if ($_POST['search']) {
    header("Location: index.php?search=" . $_POST['search']);
    exit;
}

$aut = getAuthorised();
if ($aut[0] == 1) {
    $userAlias = strtolower(get_form_var("loginAlias", "string"));
    if ($userAlias != "" && $_SESSION["UserName"]) {
        if (!isset($_SESSION["UserNameBak"]) || $_SESSION["UserNameBak"] == "") {
            $_SESSION["UserNameBak"] = $_SESSION["UserName"];
            $_SESSION["UserName"]    = $userAlias;
            $aut                     = array(userLevel($userAlias), $userAlias);
        }
    }
}

$logoutAlias = strtolower(get_form_var("logoutAlias", "string"));
if ($logoutAlias != "" && $logoutAlias == $_SESSION["UserName"]) {
    $_SESSION["UserName"]    = $_SESSION["UserNameBak"];
    $aut                     = array(userLevel($_SESSION["UserName"]), $_SESSION["UserName"]);
    $_SESSION["UserNameBak"] = "";
}

if ($aut[0] != 0)
    $_SESSION["is_login"] = 1;
else
    $_SESSION["is_login"] = 0;

$UserName       = $_SESSION['UserName'];
$sql            = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser       = $database->excute_query_return_record($sql);
$is_change_pass = $infoUser['is_change_pass'];
if (empty($is_change_pass) && $_SESSION['log_type'] !== 'microsoft') {
    header("Location: user/change_pass_staff.php");
}

switch ($aut[0]) {
    case 1://admin
        header("Location: index_admin.php");
        break;
    case 2:////teacher
        header("Location: index_teacher.php");
        break;
    default :
        header("Location: login.php");
        break;
}
?>
