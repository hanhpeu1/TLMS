<?php
include "resource.inc";
$database_ho   = new dbmodule($db_common_host, $db_common_login, $db_common_password, $db_common_database);
$count_update  = 0;
$count_insert  = 0;
$count_subject = 0;


$arrayDatSubject = array(
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_1C', newSyllabusCode => 'KINDY 2024_1C'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_1B', newSyllabusCode => 'KINDY 2024_1B'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_1A', newSyllabusCode => 'KINDY 2024_1A'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_2C', newSyllabusCode => 'KINDY 2024_2C'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_2B', newSyllabusCode => 'KINDY 2024_2B'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_2A', newSyllabusCode => 'KINDY 2024_2A'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_3C', newSyllabusCode => 'KINDY 2024_3C'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_3B', newSyllabusCode => 'KINDY 2024_3B'),
    array("subjectID" => 149, subjectName => 'KINDY 2024', oldSyllabusCode => 'KINDY 2023_3A', newSyllabusCode => 'KINDY 2024_3A'),

    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDDO B_OFF', newSyllabusCode => 'KIDDO B'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDDO A_OFF', newSyllabusCode => 'KIDDO A'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 1C_OFF', newSyllabusCode => 'KIDS 1C'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 1B_OFF', newSyllabusCode => 'KIDS 1B'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 1A_OFF', newSyllabusCode => 'KIDS 1A'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 2C_OFF', newSyllabusCode => 'KIDS 2C'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 2B_OFF', newSyllabusCode => 'KIDS 2B'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 2A_OFF', newSyllabusCode => 'KIDS 2A'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 3C_OFF', newSyllabusCode => 'KIDS 3C'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 3B_OFF', newSyllabusCode => 'KIDS 3B'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 3A_OFF', newSyllabusCode => 'KIDS 3A'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 4C_OFF', newSyllabusCode => 'KIDS 4C'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 4B_OFF', newSyllabusCode => 'KIDS 4B'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 4A_OFF', newSyllabusCode => 'KIDS 4A'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 5C_OFF', newSyllabusCode => 'KIDS 5C'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 5B_OFF', newSyllabusCode => 'KIDS 5B'),
    array("subjectID" => 150, subjectName => 'KIDS 2024', oldSyllabusCode => 'KIDS 5A_OFF', newSyllabusCode => 'KIDS 5A'),
);
echo "<pre>";

for ($i = 0; $i < count($arrayDatSubject); $i++) {
    $objDatSubject = $arrayDatSubject[$i];

    $subjectID         = $objDatSubject["subjectID"];
    $subjectName       = $objDatSubject["subjectName"];
    $oldSyllabusCode   = $objDatSubject["oldSyllabusCode"];
    $newSyllabusCode   = $objDatSubject["newSyllabusCode"];
    $sql               = "SELECT * FROM t7_grade_syllabus where syllabus_code = '$oldSyllabusCode'";
    $ds_grade_syllabus = $database_ho->excute_query_return_array_list($sql);

    for ($m = 0; $m < count($ds_grade_syllabus); $m++) {
        $obj_grade_syll           = $ds_grade_syllabus[$m];
        $subject_id               = $subjectID;
        $syllabus_code            = $newSyllabusCode;
        $syllabus_name            = $newSyllabusCode;
        $subject_name             = $subjectName;
        $created_date             = $obj_grade_syll->created_date;
        $last_modified            = $obj_grade_syll->last_modified;
        $number_grade             = $obj_grade_syll->number_grade;
        $number_group             = $obj_grade_syll->number_group;
        $attendance_cutoff        = $obj_grade_syll->attendance_cutoff;
        $attendance_number_cutoff = $obj_grade_syll->attendance_number_cutoff;
        $num_of_session           = $obj_grade_syll->num_of_session;
        $minimum_required         = $obj_grade_syll->minimum_required;
        $num_of_credit            = $obj_grade_syll->num_of_credit;
        $subject_code             = $subjectName;
        $status                   = $obj_grade_syll->status;
        $last_modified            = date('Y-m-d H:i:s');
        $countSyllabus            = $database_ho->excute_query_get_one_result("SELECT count(*) from t7_grade_syllabus WHERE syllabus_code='$newSyllabusCode'");
        if ($countSyllabus == 0) {
            $sql = "INSERT INTO t7_grade_syllabus (`subject_id`,`syllabus_name`, `subject_name`, `created_date`, `last_modified`,  `num_of_session`, `minimum_required`, `num_of_credit`, `subject_code`, `status`, `syllabus_code`) 
values('$subject_id','$syllabus_name','$subject_name','$created_date','$last_modified', '$num_of_session','$minimum_required','$num_of_credit','$subject_code','$status','$syllabus_code')";
            $database_ho->excute_non_query($sql);
            $new_id          = $database_ho->excute_query_get_one_result("select LAST_INSERT_ID() from t7_grade_syllabus");
            $sql             = "SELECT * FROM t7_syllabus_plan where syllabus_code='$oldSyllabusCode'";
            $ds_syllabusPlan = $database_ho->excute_query_return_array_list($sql);
            echo " _ Create Syllabus Code $newSyllabusCode";
            echo "</br>";
            for ($p = 0; $p < count($ds_syllabusPlan); $p++) {
                $obj_plan          = $ds_syllabusPlan[$p];
                $oldIDsyllabusPlan = $obj_plan->id;;
                $syllabus_id    = $new_id;
                $syllabus_name  = $newSyllabusCode;
                $subject_name   = $subjectName;
                $subject_code   = $subjectName;
                $course_session = $obj_plan->course_session;
                $lecture_name   = mysql_real_escape_string($obj_plan->lecture_name);
                $description    = mysql_real_escape_string($obj_plan->description);
                $guide          = mysql_real_escape_string($obj_plan->guide);
                $unit           = mysql_real_escape_string($obj_plan->unit);
                $campus_id      = $obj_plan->campus_id;
                $session_type   = $obj_plan->session_type;
                $tutor_required = $obj_plan->tutor_required;
                $syllabus_code  = $newSyllabusCode;
                $noi_dung       = mysql_real_escape_string($obj_plan->noi_dung);
                $nv_sinh_vien   = mysql_real_escape_string($obj_plan->nv_sinh_vien);
                $hoc_lieu_mon   = mysql_real_escape_string($obj_plan->hoc_lieu_mon);
                $nv_giang_vien  = mysql_real_escape_string($obj_plan->nv_giang_vien);
                $tai_lieu_tk    = mysql_real_escape_string($obj_plan->tai_lieu_tk);
                $tu_hoc         = mysql_real_escape_string($obj_plan->tu_hoc);
                $tl_buoi_hoc    = mysql_real_escape_string($obj_plan->tl_buoi_hoc);
                $muc_tieu       = mysql_real_escape_string($obj_plan->muc_tieu);
                $sql            = "INSERT INTO t7_syllabus_plan(`subject_id`,`unit`,`syllabus_id`,`syllabus_name`, `subject_name`, `subject_code`, `course_session`, `lecture_name`, `description`, `guide`, `session_type`, `tutor_required`, `syllabus_code`, `noi_dung`, `nv_sinh_vien`, `hoc_lieu_mon`, `nv_giang_vien`, `tai_lieu_tk`, `tu_hoc`, `tl_buoi_hoc`, `muc_tieu`) 
values('$subject_id','$unit','$syllabus_id', '$syllabus_name', '$subject_name', '$subject_code', '$course_session', '$lecture_name', '$description', '$guide', '$session_type', '$tutor_required', '$syllabus_code', '$noi_dung', '$nv_sinh_vien', '$hoc_lieu_mon', '$nv_giang_vien', '$tai_lieu_tk', '$tu_hoc', '$tl_buoi_hoc', '$muc_tieu')";
                $database_ho->excute_non_query($sql);
                echo " ___ Create Syllabus Plan $subject_code $syllabus_code $course_session";
                echo "</br>";
                $new_id_plan = $database_ho->excute_query_get_one_result("select LAST_INSERT_ID() from t7_syllabus_plan");

                $sql                      = "SELECT * FROM syllabus_plan_document where syllabus_plan_id = '$oldIDsyllabusPlan'";
                $listSyllabusPlanDocument = $database_ho->excute_query_return_array_list($sql);
                foreach ($listSyllabusPlanDocument as $iSyllabusPlanDocument) {
                    $document_name   = mysql_real_escape_string($iSyllabusPlanDocument->document_name);
                    $document_link   = $iSyllabusPlanDocument->document_link;
                    $document_order  = $iSyllabusPlanDocument->document_order;
                    $document_file   = $iSyllabusPlanDocument->document_file;
                    $folder_ebook    = $iSyllabusPlanDocument->folder_ebook;
                    $is_ebook        = $iSyllabusPlanDocument->is_ebook;
                    $document_type   = $iSyllabusPlanDocument->document_type;
                    $create_by       = $iSyllabusPlanDocument->create_by;
                    $document_status = $iSyllabusPlanDocument->document_status;

                    $sql = "INSERT INTO `scots_rdho`.`syllabus_plan_document`(`subject_id`, `syllabus_id`, `syllabus_code`, `syllabus_plan_id`, `document_name`, `document_link`, `document_order`, `document_file`, `folder_ebook`, `is_ebook`, `document_type`, `create_by`, `document_status`) 
VALUES ('$subject_id', '$syllabus_id', '$syllabus_code', '$new_id_plan', '$document_name', '$document_link', '$document_order', '$document_file', '$folder_ebook', '$is_ebook', '$document_type', '$create_by', '$document_status');";

                    echo " _____ Create Syllabus Plan Document $subject_code $syllabus_code $course_session $document_name";
                    echo "</br>";
                    $database_ho->excute_non_query($sql);
                }
            }


            $sql                 = "SELECT * FROM syllabus_document where syllabus_code='$oldSyllabusCode'";
            $ds_syllabusDocument = $database_ho->excute_query_return_array_list($sql);
            foreach ($ds_syllabusDocument as $isyllabusDocument) {
                $syllabus_id     = $new_id;
                $syllabus_code   = $newSyllabusCode;
                $document_name   = mysql_real_escape_string($isyllabusDocument->document_name);
                $document_link   = $isyllabusDocument->document_link;
                $document_order  = $isyllabusDocument->document_order;
                $document_file   = $isyllabusDocument->document_file;
                $folder_ebook    = $isyllabusDocument->folder_ebook;
                $is_ebook        = $isyllabusDocument->is_ebook;
                $document_type   = $isyllabusDocument->document_type;
                $create_by       = $isyllabusDocument->create_by;
                $document_status = $isyllabusDocument->document_status;
                $created_at      = date('Y-m-d H:i:s');
                $updated_at      = date('Y-m-d H:i:s');
                $sql             = "INSERT INTO `syllabus_document`(`subject_id`, `syllabus_id`, `syllabus_code`, `document_name`, `document_link`, `document_file`, `document_order`, `document_type`, `create_by`, `document_status`, `created_at`, `updated_at`)
VALUES ('$subject_id', '$syllabus_id', '$syllabus_code', '$document_name', '$document_link', '$document_file', '$document_order', '$document_type', '$create_by', '$document_status', '$created_at', '$updated_at');";
                $database_ho->excute_non_query($sql);
                echo " ___ Create Syllabus Document $subject_code $syllabus_name $document_name";
                echo "</br>";
            }
        }
    }
}
echo "</pre>";
?>
