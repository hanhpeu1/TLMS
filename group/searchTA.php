<?php
include "resource.inc";
header('Content-type: text/html; charset=UTF-8');

// Escape input để tránh SQL injection
$query = mysql_real_escape_string(trim($_REQUEST["term"] ?? ''));
$campusID = mysql_real_escape_string(trim($_REQUEST["campusID"] ?? ''));

if (empty($query)) {
    echo json_encode([]);
    exit;
}

$sql = "SELECT user_surname, user_middlename, user_givenname, user_login 
        FROM fu_user 
        WHERE user_level = 3 
        AND user_login IN (
            SELECT b.user_login 
            FROM fu_campus a, fu_user_campus b 
            WHERE a.id = b.campus_id AND b.campus_id = '$campusID'
        ) 
        AND (user_surname LIKE '%$query%' 
             OR user_middlename LIKE '%$query%' 
             OR user_givenname LIKE '%$query%' 
             OR user_login LIKE '%$query%' 
             OR user_code LIKE '%$query%') 
        LIMIT 10";

$ds = $database->excute_query_return_array_list($sql);
$strResult = array();

for ($i = 0; $i < count($ds); $i++) {
    $user_surname = !empty($ds[$i]->user_surname) ? trim($ds[$i]->user_surname) : "";
    $user_middlename = !empty($ds[$i]->user_middlename) ? trim($ds[$i]->user_middlename) : "";
    $user_givenname = !empty($ds[$i]->user_givenname) ? trim($ds[$i]->user_givenname) : "";
    $user_login = !empty($ds[$i]->user_login) ? trim($ds[$i]->user_login) : "";

    // Full name sạch, loại space thừa
    $full_name_parts = array_filter([$user_surname, $user_middlename, $user_givenname]);
    $full_name = implode(' ', $full_name_parts);

    if (!empty($full_name)) {
        array_push($strResult, array("id" => $user_login, "full_name" => $full_name));  // Sử dụng 'full_name' để match JS
    }
}

echo json_encode($strResult);
?>