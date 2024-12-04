<?php
set_time_limit(0);
ini_set("memory_limit", -1);
include_once "/var/www/html/batch/resource.inc";
//$db_host_moodle     = "103.176.179.248";
//$db_login_moodle    = "root";
//$db_password_moodle = "123@123a";

$db_host_moodle     = "103.176.147.156";
$db_login_moodle    = "lms_user";
$db_password_moodle = "ScotsenglishPwd#21";

$db_database_moodle = "lms_scot_db";

$database_moodle    = new dbmodule($db_host_moodle, $db_login_moodle, $db_password_moodle, $db_database_moodle);
$sql                = "select id,idnumber,fullname from mdl_course ";
$courseListMoodle   = $database_moodle->excute_query_return_array_list($sql);
$current_time       = date("Y-m-d h:m:i");

if (count($courseListMoodle) > 0) {
    $stt = 1;
    foreach ($courseListMoodle as $courseMoodle) {
        $class_code     = $courseMoodle->idnumber;
        $class_name     = $courseMoodle->fullname;
        $courseIdMoodle = $courseMoodle->id;


        $sql      = "SELECT
                u.id,
                u.email,
                u.picture,
                u.firstname,
                u.lastname,
                u.firstnamephonetic,
                u.lastnamephonetic,
                u.middlename,
                u.alternatename,
                u.imagealt 
            FROM
                mdl_user u
                JOIN (
                SELECT DISTINCT
                    eu3_u.id 
                FROM
                    mdl_user eu3_u
                    JOIN mdl_user_enrolments ej3_ue ON ej3_ue.userid = eu3_u.id
                    JOIN mdl_enrol ej3_e ON (
                        ej3_e.id = ej3_ue.enrolid 
                        AND ej3_e.courseid = '$courseIdMoodle' 
                    ) 
                WHERE
                    1 = 1 
                    AND ej3_ue.STATUS = '0' 
                    AND ej3_e.STATUS = '0' 
                     
                    AND eu3_u.deleted = 0 
                ) je ON je.id = u.id
                                JOIN (
                SELECT DISTINCT
                ra.userid 
            FROM
                mdl_role_assignments ra 
            WHERE
                ra.roleid = 5 
                AND ra.userid NOT IN (
                SELECT DISTINCT
                    ra.userid 
                FROM
                    mdl_role_assignments ra 
                WHERE
                ra.roleid != 5 
                )
                ) rainner ON rainner.userid = u.id 
                AND u.deleted = 0 
            ORDER BY
                u.lastname ASC,
                u.firstname ASC,
                u.idnumber,
                u.email 
             ";
        $dataUser = $database_moodle->excute_query_return_array_list($sql);

        $sql           = "SELECT * FROM mdl_grade_items WHERE courseid='$courseIdMoodle' and itemtype!='course' ORDER BY sortorder asc";
        $dataItemGrade = $database_moodle->excute_query_return_array_list($sql);


        $gradeFlowItem       = array();
        $gradeFlowStudent    = array();
        $activityFlowStudent = array();

        for ($i = 0; $i < count($dataUser); $i++) {
            $obj         = &$dataUser[$i];
            $userId      = $obj->id;
            $courseTotal = 0;
            foreach ($dataItemGrade as $objItemGrade) {
                $gradeItemID     = $objItemGrade->id;
                $dataGradeDetail = $database_moodle->excute_query_return_record("select * from mdl_grade_grades where userid='$userId' and itemid = '$gradeItemID'");
                if (!empty($dataGradeDetail) && !empty($dataGradeDetail["finalgrade"])) {
                    $courseTotal = $courseTotal + round($dataGradeDetail["finalgrade"], 2);
                    if (!isset($gradeFlowItem[$gradeItemID])) {
                        $gradeFlowItem[$gradeItemID]["total"] = round($dataGradeDetail["finalgrade"], 2);
                        $gradeFlowItem[$gradeItemID]["count"] = 1;
                    } else {
                        $gradeFlowItem[$gradeItemID]["total"] = $gradeFlowItem[$gradeItemID]["total"] + round($dataGradeDetail["finalgrade"], 2);
                        $gradeFlowItem[$gradeItemID]["count"] = $gradeFlowItem[$gradeItemID]["count"] + 1;
                    }

                    if (!isset($gradeFlowStudent[$userId])) {
                        $gradeFlowStudent[$userId]["total"] = round($dataGradeDetail["finalgrade"], 2);
                        $gradeFlowStudent[$userId]["count"] = 1;
                    } else {
                        $gradeFlowStudent[$userId]["total"] = $gradeFlowStudent[$userId]["total"] + round($dataGradeDetail["finalgrade"], 2);
                        $gradeFlowStudent[$userId]["count"] = $gradeFlowStudent[$userId]["count"] + 1;
                    }

                    $activityFlowStudent[$userId]["complelete"] = $activityFlowStudent[$userId]["complelete"] + 1;
                } else {
                    $activityFlowStudent[$userId]["notcomplelete"] = $activityFlowStudent[$userId]["notcomplelete"] + 1;
                }
            }

            $totalActivityCompleteFlowStudent    = 0;
            $totalActivityNotCompleteFlowStudent = 0;
            foreach ($activityFlowStudent as $keyUserID => $detailActivityGrade) {
                $totalActivityCompleteFlowStudent    = $totalActivityCompleteFlowStudent + $detailActivityGrade["complelete"];
                $totalActivityNotCompleteFlowStudent = $totalActivityNotCompleteFlowStudent + $detailActivityGrade["notcomplelete"];
            }

            $student_average_score = $activity_complete = $activity_not_complete = 0;
            $totalAVGGradeFlowItem = 0;
            foreach ($gradeFlowStudent as $keyUserID => $detailGrade) {
                $avgGradeFlowStudent   = round($detailGrade["total"] / $detailGrade["count"], 2);
                $totalAVGGradeFlowItem = $totalAVGGradeFlowItem + $avgGradeFlowStudent;
            }
            if (count($gradeFlowStudent) > 0) {
                $student_average_score = round($totalAVGGradeFlowItem / count($gradeFlowStudent), 2);
            } else {
                $student_average_score = 0;
            }


            if (count($activityFlowStudent) > 0) {
                $activity_not_complete = round($totalActivityNotCompleteFlowStudent / count($activityFlowStudent), 0);
            } else {
                $activity_not_complete = 0;
            }


            if (count($activityFlowStudent) > 0) {
                $activity_complete = round($totalActivityCompleteFlowStudent / count($activityFlowStudent), 0);
            } else {
                $activity_complete = 0;
            }

            $sql = "insert into class_escot(escot_class_id,class_code,class_name,student_average_score,activity_complete,activity_not_complete,created_at)
                values('$courseIdMoodle','$class_code','$class_name','$student_average_score','$activity_complete','$activity_not_complete','$current_time') 
                ON DUPLICATE KEY UPDATE 
                    student_average_score = '$student_average_score',
                    activity_complete = '$activity_complete',
                    activity_not_complete = '$activity_not_complete',
                    created_at = '$current_time',
                    escot_class_id = '$courseIdMoodle'";
            $database->excute_non_query($sql);

        }
        echo "$stt craw " . $class_name . " Done </br>";
        $stt++;
    }
}
?>
