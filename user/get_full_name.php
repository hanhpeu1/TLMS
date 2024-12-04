<?php

include "resource.inc";
$aut = getAuthorised();
if (empty($aut) || $aut[0] == 3) {
    echo 'Access denied';
    exit;
}
$userCode    = mysql_real_escape_string(trim($_REQUEST['code']));
$sql         = "SELECT CONCAT(TRIM(user_surname),' ', TRIM(user_middlename),' ', TRIM(user_givenname)) as full_name, user_DOB FROM fu_user WHERE user_code = '$userCode'";
$infoStudent = $database->excute_query_return_record($sql);
if (!empty($infoStudent))
    echo $infoStudent['full_name'] . " - " . common::ConvertDateNguoc($infoStudent['user_DOB']) . " <span style='font-weight: bold;color:red;padding-left: 5px;'>(Tài khoản này đã tồn tại)</span>";
else
    echo "<b style='color:red'> Không tồn tại người dùng này</b>";
?>