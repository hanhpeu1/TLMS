<?php
$db_common_host = "localhost";
// Database name:
$db_common_database = "scots_rdho";
// Database login user name:
$db_common_login = "root";
// Database login password:
$db_common_password = 'Vuvanbinh@123';
include_once "/var/www/html/core/dbmodule.php";
include_once "/var/www/html/core/common.php";

$database = new dbmodule($db_common_host, $db_common_login, $db_common_password, $db_common_database);
?>