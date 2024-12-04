<?php

include "resource.inc";


$list_usercode = ($_GET['q']);
$mang_usercode = explode(",", $list_usercode);
$ds_usercode = "";
for ($i = 0; $i < count($mang_usercode); $i++) {
    if ($ds_usercode == "") {
        $ds_usercode = $ds_usercode . "\"$mang_usercode[$i]\"";
    } else {
        $ds_usercode = $ds_usercode . "," . "\"$mang_usercode[$i]\"";
    }
}
//$sql = "SELECT `user_login`, CONCAT(TRIM(`user_surname`),' ', TRIM(`user_middlename`),' ', TRIM(`user_givenname`)) as user_fullname, `user_code`, `user_DOB`, `study_status`, user_address FROM `fu_user` WHERE `user_level` = 3 AND user_login = '$username' ORDER BY user_code ASC";
//$sql="select * from fu_user where user_level = 3 AND user_code in ($ds_usercode)";
$sql = "SELECT * FROM fu_graduation WHERE student_code IN($ds_usercode)";
$student_list = $database->excute_query_return_array_list($sql);
//echo $sql;
if (count($student_list) > 0) {
    echo "<table border='0'>
    <tr>
    <th>STT</th>
    <th>Mã sinh viên</th>
    <th>Tên sinh viên</th>
    <th>Email</th>
    <th>Nơi sinh</th>
    <th>Chuyên nghành</th>
    
    
    </tr>";
    $stt = 1;
    foreach ($student_list as $row) {
        echo "<tr>";
        echo "<td>" . $stt . "</td>";
        echo "<td>" . $row->student_code . "</td>";
        echo "<td>" . $row->student_name . "</td>";
        echo "<td>" . $row->student_login . "@FSB.edu.vn </td>";

        echo "<td>" . $row->place_of_birth_vi . "</td>"; //
        echo "<td>" . $row->chuyen_nganh_vi . "</td>"; //
        echo "</tr>";
        $stt++;
    }
    echo "</table>";
}
?>