<?php
include "resource.inc";
$UserName     = $_SESSION['UserName'];
$qaId         = mysql_real_escape_string(trim($_REQUEST['qaID']));
$current_time = date("Y-m-d h:m:i");

$sql = "update question_anwer_reply set status = 1 where qa_id = '$qaId'";
$database->excute_non_query($sql);

$sql       = "select count(1) from question_anwer a, question_anwer_reply b where a.id =  b.qa_id and a.created_by='$UserName' and b.status = 0";
$number_qa = $database->excute_query_get_one_result($sql);
echo $number_qa;
?>