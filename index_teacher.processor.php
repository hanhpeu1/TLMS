<?php
require_once "core/grab_globals.inc.php";
include_once "core/functions.inc";
include_once "core/config.inc.php";
include_once "core/dbsys.inc";
include_once "core/fu_auth.inc";
include_once "resource.inc";
include_once 'optimization/database_refine_cached_field.php';
//ini_set('display_errors', 1);
//ini_set('display_startup_errors', 1);
//error_reporting(E_ALL);
$aryQAValueSendType = array(
    '0' => 'Head Office',
    '1' => 'Select Campus Teaching',
);

$user_login = $_SESSION['UserName'];
$sql        = "update  fu_group set group_status = 1 WHERE DATE_ADD( STR_TO_DATE( group_end_date, '%d/%m/%Y' ), INTERVAL 3 DAY ) < CURDATE()";
$database->excute_non_query($sql);

$sql          = "SELECT g.*, gt.date,fd.department_code FROM fu_user u , fu_group g, fu_group_teacher gt, fu_subject s, fu_department fd WHERE u.user_login=gt.teacher_login and g.id =gt.groupid and g.psubject_id = s.id and s.department_id = fd.id and u.user_login = '$user_login' and g.group_status = 0 and DATE_ADD( STR_TO_DATE( group_end_date, '%d/%m/%Y' ), INTERVAL 3 DAY ) >= CURDATE()";
$ds_mycourses = $database->excute_query_return_array_list($sql);

$sql       = "select * from notification_teacher where user_login='$user_login' order by id desc";
$ds_notice = $database->excute_query_return_array_list($sql);

$sql           = "select count(1) from notification_teacher where user_login='$user_login' and status = 0";
$number_notice = $database->excute_query_get_one_result($sql);

$sql               = "select * from question_anwer where created_by='$user_login' order by id desc";
$ds_question_anwer = $database->excute_query_return_array_list($sql);

$sql         = "select count(1) from question_anwer a, question_anwer_reply b where a.id =  b.qa_id and a.created_by='$user_login' and b.status = 0";
$number_qa   = $database->excute_query_get_one_result($sql);
$dataTeacher = array();
$sql         = "select * from fu_user where user_level='2'";
$ds_teacher  = $database->excute_query_return_array_list($sql);
foreach ($ds_teacher as $teacher) {
    $dataTeacher[$teacher->user_login] = $teacher->user_login;
}

$sql           = "SELECT * FROM teacher_resources_detail where teacher_login ='$user_login' order by document_order asc";
$listResourses = $database->excute_query_return_array_list($sql);

$sql           = "SELECT count(1) FROM teacher_resources_detail where teacher_login ='$user_login' and is_read = 0";
$number_resourses_not_read = $database->excute_query_get_one_result($sql);

$sql             = "SELECT * FROM `observation_teacher` where teacher_login ='$user_login' and status = 1 and is_delete =0 ";
$observationlist = $database->excute_query_return_array_list($sql);

$sql           = "select count(1) from observation_teacher where teacher_login='$user_login' and status = 1 and is_read != 1 and is_delete =0 ";
$number_observation_not_read = $database->excute_query_get_one_result($sql);

?>
