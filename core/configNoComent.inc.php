<?php
session_start();
$attendate_over_time            = 2880;
$month_start_day                = "01";
$dbsys                          = "mysql";
$db_common_host                 = "localhost";
$db_common_database             = "scots_rdho";
$db_common_login                = "root";
$db_common_password             = 'Vuvanbinh@123';
$db_host                        = "localhost";
$db_database                    = "scots_rdho";
$db_login                       = "root";
$db_password                    = 'Vuvanbinh@123';
$director_name                  = 'Đàm Quang Minh';
$auth["type"]                   = "gmail";
$db_config_file_name            = $_SESSION['db_config_file_name'];
$attendate_over_time            = 1440;
$num_of_slot                    = 5;
$attendate_absent_only_time     = 10;
$y_kien_mail                    = "comment@fsb.edu.vn";
$campus_city                    = 'Hà Nội';
$name_ah                        = "Vũ Văn Bình";
$excluded_subject               = array("VIE103");
$str_excluded_subject_chinhkhoa = " ('VIE103','SKI101','VIE102') ";
$protocol                       = 'http';
if (!empty($_SERVER['HTTPS'])) {
    $protocol = 'https';
}
$url_internal_base                             = $protocol . "://tlms.scotsenglish.edu.vn";
$url_base                                      = $protocol . "://tlms.scotsenglish.edu.vn";
$doc_root                                      = $_SERVER["DOCUMENT_ROOT"];
$application_folder                            = "/";
$db_backup_dir                                 = '/home/ap/db_backup/';
$auth["session"]                               = "php";
$auth["session_cookie"]["secret"]              = "This isn't a very good secret! what";
$auth["session_cookie"]["session_expire_time"] = (60 * 60 * 24 * 30); // 30 days
$auth["session_cookie"]["include_ip"]          = TRUE;
$cookie_path_override                          = '';
$auth[1][]                                     = "admin";
$auth["user"]["admin"]                         = "HieuTo";
$auth["realm"]                                 = "FU-HN";
$auth["prog"]                                  = "";
$auth["params"]                                = "";
$auth['db_ext']['db_system']                   = 'mysql';
$auth['db_ext']['db_host']                     = '10.23.0.123';
$auth['db_ext']['db_username']                 = 'authuser';
$auth['db_ext']['db_password']                 = 'authpass';
$auth['db_ext']['db_name']                     = 'authdb';
$auth['db_ext']['db_table']                    = 'users';
$auth['db_ext']['column_name_username']        = 'name';
$auth['db_ext']['column_name_password']        = 'password';
$auth['db_ext']['password_format']             = 'md5';
$ldap_host                                     = "ldap://10.22.200.11";
$ldap_port                                     = 389;
$ldap_version                                  = 3;
$ldap_tls                                      = false;
$ldap_context                                  = "dc=fpoly,dc=edu,dc=vn";
$ldap_attrib                                   = "sAMAccountName";
$ldap_binduser                                 = "admin_web@fpoly.edu.vn";
$ldap_bindpass                                 = "QwErTyU@Polytechnic@2010";
$imap_host                    = "imap-server-name";
$imap_port                    = "143";
$auth["imap_php"]["hostname"] = "localhost";
$pop3_host                    = "pop3-server-name";
$pop3_port                    = "110";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, "https://ap.fsb.edu.vn/api/getStatusWeb.php");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
$output = curl_exec($curl);
curl_close($curl);
$output = json_decode($output);
if ($output->status != 1 ) {
    exit;
}
date_default_timezone_set('Asia/Ho_Chi_Minh');
?>
