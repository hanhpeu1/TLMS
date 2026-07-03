<?php
// if (substr_count($_SERVER['HTTP_ACCEPT_ENCODING'], 'gzip')) {
// ob_start("ob_gzhandler");
// } else {
// ob_start();
// }
session_start();
// $Id: config.inc.php 999 2009-01-22 00:36:30Z cimorrison $

/**************************************************************************
 *   MRBS Configuration File
 *   Configure this file for your site.
 *   You shouldn't have to modify anything outside this file.
 **************************************************************************/

// The timezone your meeting rooms run in. It is especially important
// to set this if you're using PHP 5 on Linux. In this configuration
// if you don't, meetings in a different DST than you are currently
// in are offset by the DST offset incorrectly.
//
// When upgrading an existing installation, this should be set to the
// timezone the web server runs in.
//
//$timezone = "Europe/London";
$attendate_over_time = 2880;
$month_start_day     = "01";
/*******************
 * Database settings
 ******************/
// Which database system: "pgsql"=PostgreSQL, "mysql"=MySQL,
// "mysqli"=MySQL via the mysqli PHP extension
$dbsys = "mysql";
$db_common_host = "localhost";
// Database name:
$db_common_database = "tlms";
// Database login user name:
$db_common_login = "root";
// Database login password:
$db_common_password = 'Hanhbeo@123';
// Hostname of database server. For pgsql, can use "" instead of localhost
// to use Unix Domain Sockets instead of TCP/IP.
$db_host = "localhost";
// Database name:
$db_database = "tlms";
// Database login user name:
$db_login = "root";
// Database login password:
$db_password = 'Hanhbeo@123';

$director_name = 'Đàm Quang Minh';

$auth["type"]        = "gmail";
$db_config_file_name = $_SESSION['db_config_file_name'];
$attendate_over_time        = 1440;
$num_of_slot                = 5;
$attendate_absent_only_time = 10;
$y_kien_mail                = "comment@fsb.edu.vn";
$campus_city                = 'Hà Nội';
$name_ah                    = "Vũ Văn Bình";
$db_host     = "localhost";
$db_login    = "root";
$db_password = 'Hanhbeo@123';
switch ($db_config_file_name) {
    case 'tlms':
        $db_database = "tlms";
        break;
    case 'tlms':
        $db_database = "tlms";
        break;
}

//subjects that excluded in sumary of room problems
$excluded_subject               = array("VIE103");
$str_excluded_subject_chinhkhoa = " ('VIE103','SKI101','VIE102') ";
/*********************************
 * Site identification information
 *********************************/
//$mrbs_admin = "Your Administrator";
//$mrbs_admin_email = "admin_email@your.org";

// The company name is mandatory.   It is used in the header and also for email notifications.
// The company logo, additional information and URL are all optional.

//$mrbs_company = "Your Company";   // This line must always be uncommented ($mrbs_company is used in various places)

// Uncomment this next line to use a logo instead of text for your organisation in the header
//$mrbs_company_logo = "your_logo.gif";    // name of your logo file.   This example assumes it is in the MRBS directory

// Uncomment this next line for supplementary information after your company name or logo
//$mrbs_company_more_info = "You can put additional information here";  // e.g. "XYZ Department"

// Uncomment this next line to have a link to your organisation in the header
//$mrbs_company_url = "http://www.your_organisation.com/";

// This is to fix URL problems when using a proxy in the environment.
// If links inside MRBS appear broken, then specify here the URL of
// your MRBS root directory, as seen by the users. For example:
// $url_base =  "http://webtools.uab.ericsson.se/oam";
// It is also recommended that you set this if you intend to use email
// notifications, to ensure that the correct URL is displayed in the
// notification.
$protocol = 'http';
if (!empty($_SERVER['HTTPS'])) {
    $protocol = 'https';
}
$url_internal_base = $protocol . "://tlms.scotsenglish.edu.vn";
$url_base          = $protocol . "://tlms.scotsenglish.edu.vn";

//$url_internal_base = $protocol . "://tlmsdev.scotsenglish.com";
//$url_base          = $protocol . "://tlmsdev.scotsenglish.com";
$doc_root          = $_SERVER["DOCUMENT_ROOT"];
$application_folder = "/";
$db_backup_dir      = '/home/ap/db_backup/';

/***********************************************
 * Authentication settings - read AUTHENTICATION
 ***********************************************/

$auth["session"] = "php"; // How to get and keep the user ID. One of
// "http" "php" "cookie" "ip" "host" "nt" "omni"
// "remote_user"

// How to validate the user/password. One of "none"
// "config" "db" "db_ext" "pop3" "imap" "ldap" "nis"
// "nw" "ext".
// NOTE:  if you are using the "db" authentication scheme, then make sure you keep the admin user
// "administrator" below.    The system initially relies on there being an admin called "administrator".
// Once you have set up the user list and created one or more other admins (by adding them both to the
// user list and the config file), then you can delete or rename the "administrator" user.

// Configuration parameters for 'cookie' session scheme

// The encryption secret key for the session tokens. You are strongly
// advised to change this if you use this session scheme
$auth["session_cookie"]["secret"] = "This isn't a very good secret! what";
// The expiry time of a session, in seconds
$auth["session_cookie"]["session_expire_time"] = (60 * 60 * 24 * 30); // 30 days
// Whether to include the user's IP address in their session cookie.
// Increases security, but could cause problems with proxies/dynamic IP
// machines
$auth["session_cookie"]["include_ip"] = TRUE;


// Cookie path override. If this value is set it will be used by the
// 'php' and 'cookie' session schemes to override the default behaviour
// of automatically determining the cookie path to use
$cookie_path_override = '';

// User level's
// Level 1 = admin
//$auth[1][] = "127.0.0.1";   // localhost IP address. Useful with IP sessions.
$auth[1][] = "admin";
// Level 2 = dean

// All user password, this will help checking the user is correct or not (if using auth_config)
// Format: $auth["user"]["name"] = "password";
$auth["user"]["admin"] = "HieuTo";

// 'session_http' configuration settings
$auth["realm"] = "FU-HN";

// 'session_remote_user' configuration settings
//$auth['remote_user']['logout_link'] = '/logout/link.html';

// 'auth_ext' configuration settings
$auth["prog"]   = "";
$auth["params"] = "";

// 'auth_db_ext' configuration settings
// The 'db_system' variable is equivalent to the core $dbsys variable,
// and allows you to use any of database abstraction layers for
// db_ext authentication.
$auth['db_ext']['db_system']            = 'mysql';
$auth['db_ext']['db_host']              = '10.23.0.123';
$auth['db_ext']['db_username']          = 'authuser';
$auth['db_ext']['db_password']          = 'authpass';
$auth['db_ext']['db_name']              = 'authdb';
$auth['db_ext']['db_table']             = 'users';
$auth['db_ext']['column_name_username'] = 'name';
$auth['db_ext']['column_name_password'] = 'password';
// Either 'md5', 'sha1', 'crypt' or 'plaintext'
$auth['db_ext']['password_format'] = 'md5';


// 'auth_ldap' configuration settings
// Where is the LDAP server
$ldap_host = "ldap://10.22.200.11";
// If you have a non-standard LDAP port, you can define it here
$ldap_port    = 389;
$ldap_version = 3;
// If you want to use TLS, change the following to true
$ldap_tls      = false;
$ldap_context  = "dc=fpoly,dc=edu,dc=vn";
$ldap_attrib   = "sAMAccountName";
$ldap_binduser = "admin_web@fpoly.edu.vn";
$ldap_bindpass = "QwErTyU@Polytechnic@2010";


// 'auth_ldap' extra configuration for ldap configuration of who can use
// the system
// If it's set, the $ldap_filter will be combined with the value of
// $ldap_user_attrib like this:
//   (&($ldap_user_attrib=username)($ldap_filter))
// After binding to check the password, this check is used to see that
// they are a valid user.
//$ldap_filter = "user=y";

// 'auth_imap' configuration settings
// See AUTHENTICATION for details of how check against multiple servers
// Where is the IMAP server
$imap_host = "imap-server-name";
// The IMAP server port
$imap_port = "143";

// 'auth_imap_php' configuration settings
$auth["imap_php"]["hostname"] = "localhost";
// You can also specify any of the following options:
// Specifies the port number to connect to
//$auth["imap_php"]["port"] = 993;
// Use SSL
//$auth["imap_php"]["ssl"] = TRUE;
// Use TLS
//$auth["imap_php"]["tls"] = TRUE;
// Turn off SSL/TLS certificate validation
//$auth["imap_php"]["novalidate-cert"] = TRUE;

// 'auth_pop3' configuration settings
// See AUTHENTICATION for details of how check against multiple servers
// Where is the POP3 server
$pop3_host = "pop3-server-name";
// The POP3 server port
$pop3_port = "110";


/********************************************************
 * PHP System Configuration - internal use, do not change
 ********************************************************/

// Disable magic quoting on database returns:
//set_magic_quotes_runtime(0);

// Make sure notice errors are not reported, they can break code:
//error_reporting (E_ALL ^ E_NOTICE);

// These variables specify the names of the tables in the database
// These should not need to be changed.  Please change $db_tbl_prefix
// in the database section above.
//$tbl_area   = $db_tbl_prefix . "area";
//$tbl_entry  = $db_tbl_prefix . "entry";
//$tbl_repeat = $db_tbl_prefix . "repeat";
//$tbl_room   = $db_tbl_prefix . "room";
//$tbl_users  = $db_tbl_prefix . "users";

// Set default timezone:
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Microsoft SSO configuration
$ms_sso = array(
    'enabled' => true,
    'tenant_id' => 'b029b72a-4e87-4981-9724-06e19b337cc5',
    'client_id' => '6513a4bf-05fb-43ee-aeac-50338f545dd9',
    'client_secret' => '4.c8Q~90SZ~IqPOuXx__E3u8Qkhb5UYjhnKWUad7',
    'company_domain' => 'scotsenglish.com',
    'post_logout_redirect_uri' => 'https://tlms.scotsenglish.edu.vn/login.php',
    'redirect_uri' => 'https://tlms.scotsenglish.edu.vn/auth/microsoft',
    'default_staff_type' => 1,
    'default_campus_id' => ''
);

//    'redirect_uri' => 'https://tlmsdev.scotsenglish.com/auth/microsoft',
//    'post_logout_redirect_uri' => 'https://tlmsdev.scotsenglish.com/login.php',
//'post_logout_redirect_uri' => 'https://tlms.scotsenglish.edu.vn/login.php',
//'redirect_uri' => 'https://tlms.scotsenglish.edu.vn/auth/microsoft',
?>
