<?php
session_start();
include "resource.inc";
include "core/functions.inc";

function ms_graph_get_app_access_token($ms_sso)
{
    if (empty($ms_sso['tenant_id']) || empty($ms_sso['client_id']) || empty($ms_sso['client_secret'])) {
        return false;
    }

    $tokenUrl = 'https://login.microsoftonline.com/' . urlencode($ms_sso['tenant_id']) . '/oauth2/v2.0/token';
    $postFields = http_build_query(array(
            'client_id' => $ms_sso['client_id'],
            'client_secret' => $ms_sso['client_secret'],
            'scope' => 'https://graph.microsoft.com/.default',
            'grant_type' => 'client_credentials'
    ));

    $ch = curl_init($tokenUrl);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/x-www-form-urlencoded'));
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false || $httpCode >= 400) {
        return false;
    }

    $data = json_decode($response, true);
    return !empty($data['access_token']) ? $data['access_token'] : false;
}

function ms_graph_check_company_account_status($email, $ms_sso)
{
    $email = strtolower(trim($email));

    if ($email === '') {
        return array('allowed' => false, 'reason' => 'empty_email');
    }

    $companyDomain = !empty($ms_sso['company_domain']) ? strtolower(trim($ms_sso['company_domain'])) : '';
    if ($companyDomain === '' || substr($email, -strlen('@' . $companyDomain)) !== '@' . $companyDomain) {
        return array('allowed' => true, 'reason' => 'non_company_domain');
    }

    $accessToken = ms_graph_get_app_access_token($ms_sso);

    if (empty($accessToken)) {
        return array('allowed' => false, 'reason' => 'token_error');
    }

    $graphUrl = 'https://graph.microsoft.com/v1.0/users/' . rawurlencode($email) . '?$select=id,mail,userPrincipalName,accountEnabled';

    $ch = curl_init($graphUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Authorization: Bearer ' . $accessToken,
            'Accept: application/json'
    ));
    $response = curl_exec($ch);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
//    echo "<pre>";
//    print_r($httpCode);
//    echo "</pre>";
//    die();
    curl_close($ch);

    if ($response === false) {
        return array('allowed' => false, 'reason' => 'graph_unreachable');
    }

    $data = json_decode($response, true);

    if ($httpCode == 404) {
        return array('allowed' => false, 'reason' => 'not_found');
    }


    if (isset($data['accountEnabled']) && !$data['accountEnabled']) {
        return array('allowed' => false, 'reason' => 'disabled');
    }

    return array('allowed' => true, 'reason' => 'active');
}

$statusGoogle = isset($_REQUEST["statusGoogle"]) ? mysql_real_escape_string($_REQUEST["statusGoogle"]) : '';
$statusMicrosoft = isset($_REQUEST["statusMicrosoft"]) ? mysql_real_escape_string($_REQUEST["statusMicrosoft"]) : '';
if (!empty($_SESSION['UserName'])) {
    $login            = $_SESSION['UserName'];
    $sql              = "SELECT * FROM fu_user_campus where user_login='$login' ";
    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
    $aryCampusID      = array();
    foreach ($dataCampusOfUser as $campusOfUser) {
        array_push($aryCampusID, $campusOfUser->campus_id);
    }
    $_SESSION['campus_code'] = $aryCampusID;
    echo "<script> parent.self.location = \"index.php\";</script>";
}

$databaseCampusSelect = $_SESSION['db_config_file_name'];
$statusError          = false;
$msgError             = "";
if (isset($_REQUEST['action'])) {
    $username   = mysql_real_escape_string($_REQUEST['username']);
    $pass       = mysql_real_escape_string($_REQUEST['password']);
    $language   = mysql_real_escape_string($_REQUEST['language']);
    $pass       = stripslashes($pass);
    $password   = md5($pass);
    $sql        = "SELECT * FROM fu_user WHERE user_login='$username' AND user_pass = '$password' and is_delete = 0";

    $dataLogin  = $database->excute_query_return_record($sql);

    $user_login = !empty($dataLogin) ? $dataLogin['user_login'] : "";

    if (!empty($user_login)) {
        $msCheck = ms_graph_check_company_account_status($user_login, $ms_sso);
//        echo "<pre>";
//        print_r($msCheck);
//        echo "</pre>";
//        die();
        if (empty($msCheck['allowed'])) {
            $statusError = true;
            if ($msCheck['reason'] === 'disabled' || $msCheck['reason'] === 'not_found') {
                $msgError = "Bạn chưa có tài khoản";
            } else {
                $msgError = "Đăng nhập không thành công";
            }
            session_destroy();
        } else {
            $_SESSION['UserName'] = $user_login;
            $sql                  = "SELECT * FROM fu_user_campus where user_login='$user_login' ";
            $dataCampusOfUser     = $database->excute_query_return_array_list($sql);
            $aryCampusID          = array();
            foreach ($dataCampusOfUser as $campusOfUser) {
                array_push($aryCampusID, $campusOfUser->campus_id);
            }
            $_SESSION['campus_code'] = $aryCampusID;
            $_SESSION['lang']        = $language;
            $linkRedirect = $_SESSION["link_href_redirect"];
            if (!empty($_SESSION["link_href_redirect"])) {
                $_SESSION["link_href_redirect"] = null;
                header("Location: $linkRedirect");
            } else {
                echo "<script> parent.self.location = \"index.php\";</script>";
            }
        }
    } else {
        $statusError = true;
        $msgError    = "Đăng nhập không thành công.";
        session_destroy();
    }
}
if (!empty($statusGoogle)) {
    $statusError = true;
    $msgError    = "Không tồn tại tài khoản này.";
    session_destroy();
}
if (!empty($statusMicrosoft)) {
    $statusError = true;
    $msgError    = "Đăng nhập Microsoft không thành công.";
    session_destroy();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>TLMS Scots English</title>
    <meta name="description" content="tlms scots english">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="./css/login/login-3.css" rel="stylesheet" type="text/css">
    <link href="./css/login/vendors.bundle.css" rel="stylesheet" type="text/css">
    <link href="./css/login/style.bundle.css" rel="stylesheet" type="text/css">
    <link href="./css/login/web.css" rel="stylesheet">
    <link rel="shortcut icon" href="https://tlms.scotsenglish.edu.vn/logoicon.png" type="image/x-icon"/>
    <meta name="robots" content="index,follow"/>
    <meta name="author" content="tlms scots english"/>
    <meta name="keywords" content="tlms scotsenglish, scotsenglish, tlms scots english">
    <meta name="copyright" content="tlms scots english"/>
    <meta name="description" charset="UTF-8" content=""/>
    <link rel="canonical" href="https://tlms.scotsenglish.edu.vn/"/>
    <meta property="og:locale" content="vi_VN"/>
    <meta property="og:title" content="tlms scots english"/>
    <meta property="og:type" content="website"/>
    <meta property="og:url" content="https://tlms.scotsenglish.edu.vn/"/>
    <meta property="og:description" content=""/>
    <meta property="og:site_name" content="tlms scots english"/>
    <meta property="fb:admins" content=""/>
    <meta property="fb:app_id" content=""/>
    <meta name="twitter:card" content="summary"/>
    <meta name="twitter:title" content="tlms scots english"/>
    <meta name="twitter:description" content=""/>
    <meta property="og:url" content="https://tlms.scotsenglish.edu.vn/"/>
    <style>
        .ms-login-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            width: 100%;
            padding: 10px 24px;
            background: #ffffff;
            border: 1px solid #d9d9d9;
            color: #4a4a4a;
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
            transition: all 0.2s ease;
        }

        .ms-login-btn:hover {
            color: #333333;
            background: #ffffff;
            border-color: #cfcfcf;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            transform: translateY(-1px);
        }

        .ms-login-btn:focus,
        .ms-login-btn:active {
            color: #333333 !important;
            background: #ffffff !important;
            border-color: #cfcfcf !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important;
            outline: none !important;
        }

        .ms-login-btn .ms-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ms-login-btn .ms-text {
            display: inline-block;
            font-weight: 600;
        }
    </style>
</head>
<body class="kt-quick-panel--right kt-demo-panel--right kt-offcanvas-panel--right kt-header--fixed kt-header-mobile--fixed kt-subheader--enabled kt-subheader--fixed kt-subheader--solid kt-aside--enabled kt-aside--fixed">
<div class="kt-grid kt-grid--ver kt-grid--root">
    <div class="kt-grid kt-grid--hor kt-grid--root  kt-login kt-login--v3 kt-login--signin" id="kt_login">
        <div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor"
             style="background-image: url('./css/login/bg-3.jpg');">
            <div class="kt-grid__item kt-grid__item--fluid kt-login__wrapper">
                <div class="kt-login__container"
                     style="box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; padding:50px">
                    <div class="kt-login__logo" style="margin: 0 auto">
                        <a href="#">
                            <img alt="Logo" src="./logoLogin.png" width="200">
                        </a>
                    </div>
                    <div class="kt-login__signin">
                        <div class="kt-login__head" style="margin-bottom: 0">
                            <h3 class="kt-login__title">Teaching Learning Management System</h3>
                        </div>
                        <form class="kt-form" action="#" method="post"
                              novalidate="novalidate">
                            <div class="input-group">
                                <select placeholder="Language" class="form-control is-invalid" id="language"
                                        name="language">
                                    <option value="en">English</option>
                                    <option value="vi">Vietnamese</option>
                                </select>
                            </div>
                            <div class="input-group">
                                <input type="text" class="form-control is-invalid" id="username" name="username"
                                       placeholder="Email" autocomplete="off"
                                       aria-describedby="username-error">
                                <div id="username-error" class="error invalid-feedback"></div>
                            </div>
                            <div class="input-group">
                                <input type="password" class="form-control is-invalid" id="password" name="password"
                                       placeholder="Password" autocomplete="off"
                                       aria-describedby="password-error">
                                <input type="hidden" id="action" name="action" value="submit">
                                <div id="password-error" class="error invalid-feedback"></div>
                                <? if ($statusError) { ?>
                                    <div id="password-error"
                                         class="error invalid-feedback"><?php echo $msgError; ?></div>
                                <? } ?>
                            </div>
                            <div class="kt-login__actions">
                                <button type="button" id="btn_login" class="btn btn-primary btn-block">Login
                                </button>
                            </div>
                            <!--                            <div class="kt-login__divider" style="margin: 15px 0">-->
                            <!--                                <div class="kt-divider">-->
                            <!--                                    <span></span>-->
                            <!--                                    <span>OR</span>-->
                            <!--                                    <span></span>-->
                            <!--                                </div>-->
                            <!--                            </div>-->
                            <!--                            <div class="kt-login__options text-center">-->
                            <!--                                <button type="button" id="btn_login_microsoft" class="btn kt-btn btn-block ms-login-btn">-->
                            <!--                                    <span class="ms-logo" aria-hidden="true">-->
                            <!--                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true">-->
                            <!--                                            <rect x="1" y="1" width="10" height="10" fill="#f25022"></rect>-->
                            <!--                                            <rect x="13" y="1" width="10" height="10" fill="#7fba00"></rect>-->
                            <!--                                            <rect x="1" y="13" width="10" height="10" fill="#00a4ef"></rect>-->
                            <!--                                            <rect x="13" y="13" width="10" height="10" fill="#ffb900"></rect>-->
                            <!--                                        </svg>-->
                            <!--                                    </span>-->
                            <!--                                    <span class="ms-text">Đăng nhập với Microsoft</span>-->
                            <!--                                </button>-->
                            <!--                            </div>-->
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<center>
    <a href="http://scotsenglish.edu.vn/"><?php echo _("SCOTS ENGLISH. ALL RIGHTS RESERVED."); ?></a>
</center>
<script>
    var KTAppOptions = {
        "colors": {
            "state": {
                "brand": "#5d78ff",
                "dark": "#282a3c",
                "light": "#ffffff",
                "primary": "#5867dd",
                "success": "#34bfa3",
                "info": "#36a3f7",
                "warning": "#ffb822",
                "danger": "#fd3995"
            },
            "base": {
                "label": ["#c5cbe3", "#a1a8c3", "#3d4465", "#3e4466"],
                "shape": ["#f0f3ff", "#d9dffa", "#afb4d4", "#646c9a"]
            }
        }
    };
</script>
<script src="./css/login/vendors.bundle.js.download" type="text/javascript"></script>
<script src="./css/login/scripts.bundle.js.download" type="text/javascript"></script>
<script src="./css/login/login-general.js.download" type="text/javascript"></script>
<script>
    $(document).ready(function () {
        $('#password').keyup(function (event) {
            if (event.which === 13) {
                event.preventDefault();
                let t = $(this), r = $(this).closest("form");
                r.validate({
                    rules: {
                        username: {required: !0,},
                        password: {required: !0,},
                    },
                    messages: {
                        username: {required: 'Bạn phải nhập tài khoản',},
                        password: {required: 'Bạn phải nhập mật khẩu',},
                    },
                });
                r.valid() && (r.submit());
            }
        });
    });
    $(document).ready(function () {
        $('#username').keyup(function (event) {
            if (event.which === 13) {
                event.preventDefault();
                let t = $(this), r = $(this).closest("form");
                r.validate({
                    rules: {
                        username: {required: !0,},
                        password: {required: !0,},
                    },
                    messages: {
                        username: {required: 'Bạn phải nhập tài khoản',},
                        password: {required: 'Bạn phải nhập mật khẩu',},
                    },
                });
                r.valid() && (r.submit());
            }
        });
    });
    $('#btn_login').click(function (e) {
        e.preventDefault();
        let t = $(this), r = $(this).closest("form");
        r.validate({
            rules: {
                username: {required: !0,},
                password: {required: !0,},
            },
            messages: {
                username: {required: 'Bạn phải nhập tài khoản',},
                password: {required: 'Bạn phải nhập mật khẩu',},
            },
        });
        r.valid() && (r.submit());
    });
    $('#btn_login_google').click(function (e) {
        let t = $(this), r = $(this).closest("form");
        r.validate({
            rules: {},
            messages: {},
        });
        r.valid() && (location.href = '/hlogin.php?provider=Google');

    });
    $('#btn_login_microsoft').click(function (e) {
        let t = $(this), r = $(this).closest("form");
        r.validate({
            rules: {},
            messages: {},
        });
        r.valid() && (location.href = '/microsoft_login.php');

    });
</script>
</body>
</html>