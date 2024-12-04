<?php

include "resource.inc";
$aut = getAuthorised();
if (empty($aut) || $aut[0] == 3) {
    echo 'Access denied';
    exit;
}
$user_surname    = mysql_real_escape_string(trim($_REQUEST['user_surname']));
$user_middlename = mysql_real_escape_string(trim($_REQUEST['user_middlename']));
$user_givenname  = mysql_real_escape_string(trim($_REQUEST['user_givenname']));
$sql             = "SELECT CONCAT(TRIM(user_surname),' ', TRIM(user_middlename),' ', TRIM(user_givenname)) as full_name, user_DOB FROM fu_user WHERE user_surname = '$user_surname' and user_middlename = '$user_middlename' and user_givenname = '$user_givenname'";
$infoStudent     = $database->excute_query_return_record($sql);
if (!empty($infoStudent))
    echo "<span style='color:red'> Tên người dùng <span style='color:blue'>" . $infoStudent['full_name'] . "</span> đã có, bạn cần bổ sung Nick name để phân biệt</span>";
else
    echo "";
?>