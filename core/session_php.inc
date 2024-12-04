<?php
/* * ***************************************************************************\
 *                                                                             *
 *   File name       session_php.inc                                           *
 *                                                                             *
 *   Description     Use PHP built-in sessions handling                        *
 *                                                                             *
 *   Notes           To use this authentication scheme, set in                 *
 *                   config.inc.php:                                           *
 *                       $auth["session"]  = "php";                            *
 *                                                                             *
 *                                                                             *
 *   History                                                                   *
 *    2003/11/09 JFL Created this file                                         *
 *    Remaining history in ChangeLog and CVS logs                              *
 *                                                                             *
  \**************************************************************************** */

// $Id: session_php.inc 926 2008-09-26 08:25:04Z cimorrison $
// require authValidateUser($user, $pass) from auth_***.inc

global $PHP_SELF;

// Get form variables
$Action = get_form_var('Action', 'string');
$NewUserName = get_form_var('NewUserName', 'string');
$NewUserPassword = get_form_var('NewUserPassword', 'string');
$TargetURL = get_form_var('TargetURL', 'string');
$returl = get_form_var('returl', 'string');

if (isset($cookie_path_override)) {
    $cookie_path = $cookie_path_override;
} else {
    $cookie_path = $PHP_SELF;
    $cookie_path = ereg_replace('[^/]*$', '', $cookie_path);
}
session_set_cookie_params(0, $cookie_path);
session_start();

/*
  Target of the form with sets the URL argument "Action=SetName".
  Will eventually return to URL argument "TargetURL=whatever".
 */
if (isset($Action) && ($Action == "SetName")) {
    /* First make sure the password is valid */
    if ($NewUserName == "") {

        // Unset the session variables
        if (isset($_SESSION)) {
            $_SESSION = array();
        } else {
            global $HTTP_SESSION_VARS;
            $HTTP_SESSION_VARS = array();
        }
    } else {
        $result_validate = db_authValidateUser($NewUserName, $NewUserPassword);
        $pre_fix = "db";
        if (!$result_validate) {
            $result_validate = authValidateUser($NewUserName, $NewUserPassword);
            $pre_fix = "ldap";
        }
        if (!$result_validate) {
            print_header(array(), FALSE, '');
            echo "<center>Đăng nhập không thành công! Các bạn lưu ý sử dụng <font color='red' size='5'>tài khoản email FSB</font> để đăng nhập.<br>Trong trường hợp sử dụng tài khoản email FSB đăng nhập không thành công các bạn vui lòng mở khóa <font color='red' size='5'><a href='https://www.google.com/a/FSB.edu.vn/UnlockCaptcha'>Captcha</a></font>. </center>\n";
            printLoginForm($TargetURL);
            exit();
        }

        if (isset($_SESSION)) {
            $_SESSION["UserName"] = $NewUserName;
        } else {
            global $HTTP_SESSION_VARS;
            $HTTP_SESSION_VARS["UserName"] = $NewUserName;
        }
    }
    // preserve the original $HTTP_REFERER by sending it as a GET parameter
    if (!empty($returl)) {
        // check to see whether there's a query string already
        if (strpos($TargetURL, '?') === false) {
            $TargetURL .= "?returl=" . urlencode($returl);
        } else {
            $TargetURL .= "&returl=" . urlencode($returl);
        }
    }
    header("Location: $TargetURL"); /* Redirect browser to initial page */
    /* Note HTTP 1.1 mandates an absolute URL. Most modern browsers support relative URLs,
      which allows to work around problems with DNS inconsistencies in the server name.
      Anyway, if the browser cannot redirect automatically, the manual link below will work. */
    print_header(array(), FALSE, '');
    echo "<br>\n";
    echo "<p>Please click <a href=\"" . htmlspecialchars($TargetURL) . "\">here</a> if you're not redirected automatically to the page you requested.</p>\n";
    print_footer();
    exit();
}

/*
  Display the login form. Used by two routines below.
  Will eventually return to $TargetURL.
 */

function printLoginForm($TargetURL) {
    global $PHP_SELF, $HTTP_REFERER;
    global $returl, $url_base;
//check all session variable
    if ($_SESSION['campus_name'] == '' || $_SESSION['campus_id'] == '' || $_SESSION['db_config_file_name'] == '') {
        header("Location: $url_base/deletecookie.php");
    }
    ?>
    <br>
    <style type="text/css">
        .label {
            width: 130px;
            display: inline-block;
            text-align: left;
            margin: 5px;
        }
        .input {
            text-align: left;
            width: 200px;
            display: inline-block;
            margin: 5px;
        }
        .customGPlusSignIn {
            background: #f26f25  none repeat scroll 0% 0%;
            float: left;
            font-weight: bold;
            font-size: 14px;
            width: 250px;
            text-align: center;
            vertical-align: text-top;
            color:white;
            padding: 6px 0px;
            margin-left: 60px;
        }
        #auth_local{
            display:none;
        }
    </style>
    <div style="margin-left: 35%;">
        <form class="form_general" id="logon" name="logon" method="post" action="<?php echo htmlspecialchars(basename($PHP_SELF)) ?>">
            <fieldset style="width:400px"  align="center">
                <legend><b><?php echo $_SESSION['campus_name']; ?></b></legend>
                <div style="text-align: center;margin-top: 25px!important;">
                    <a href="<?php echo $url_base; ?>/hlogin.php?provider=Google" id="customBtn" class="customGPlusSignIn">
                        Đăng nhập với email FSB
                    </a> 
                </div>

                <br><br>
                <div class="label"><a href="<?php echo $url_base; ?>/deletecookie.php">Chọn cơ sở</a></div>

                <br>
                <div style="text-align: center;float: left;">
                    <ul>
                        <li>Lưu ý: Sử dụng <font color="red">tài khoản email fsb </font>để đăng nhập</li>

                    </ul>
                    <a id="select_auth_local">Đăng nhập với tài khoản local.</a>
                </div>
                <br />
                <br />
                <br />
                <div id="auth_local" style="margin-top: 25px;">
                    <div class ="label"><?php echo _("Tên đăng nhập"); ?></div>
                    <div class="input"><input type="text" id="NewUserName" name="NewUserName"></div><br />
                    <div class ="label"><?php echo _("Mật khẩu"); ?></div>
                    <div class="input"><input type="password" id="NewUserPassword" name="NewUserPassword"></div><br />
                    <div class="input">
                        <?php
                        echo "<input type=\"hidden\" name=\"returl\" value=\"" .
                        htmlspecialchars((isset($returl)) ? $returl : $HTTP_REFERER) . "\">\n";
                        ?>
                        <input type="hidden" name="TargetURL" value="<?php echo htmlspecialchars($TargetURL) ?>">
                        <input type="hidden" name="Action" value="SetName">
                        <input class="submit" type="submit" value=" Đăng nhập ">
                    </div>
                </div>
            </fieldset>
        </form>
    </div>

    <br>
    <script type="text/javascript" src="js/jquery-1.10.0.min.js"></script>

    <script language="javascript">
        <!--
        document.logon.NewUserName.focus()
        //-->
        $("#select_auth_local").click(function () {
            $("#auth_local").toggle();
        });
    </script>
    <?php
    print_footer();
}

/*
  Target of the form with sets the URL argument "Action=QueryName".
  Will eventually return to URL argument "TargetURL=whatever".
 */
if (isset($Action) && ($Action == "QueryName")) {
    print_header(array(), FALSE);
    printLoginForm($TargetURL);
    exit();
}

/* authGet()
 * 
 * Request the user name/password
 * 
 * Returns: Nothing
 */

function authGet() {
    global $PHP_SELF, $QUERY_STRING;

    print_header(array(), FALSE, '');

    $TargetURL = basename($PHP_SELF);
    if (isset($QUERY_STRING)) {
        $TargetURL = $TargetURL . "?" . $QUERY_STRING;
    }
    printLoginForm($TargetURL);
    exit();
}

function getUserName() {
    if (isset($_SESSION) && isset($_SESSION["UserName"]) && ($_SESSION["UserName"] != "")) {
        return $_SESSION["UserName"];
    } else {
        global $HTTP_SESSION_VARS;
        if (isset($HTTP_SESSION_VARS["UserName"]) && ($HTTP_SESSION_VARS["UserName"] != "")) {
            return $HTTP_SESSION_VARS["UserName"];
        }
    }
}
?>
