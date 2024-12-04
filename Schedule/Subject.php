<?php

include_once'../Schedule/Student.php';

class Subject {

    public $id;
    public $name;
    public $code;
    public $skillCode;

    const NOT_STARTED = 0;
    const PASSED = 9;
    const IN_PROGRESS = 1;
    const NOT_PASSED = -1;
    const SUSPENDED = -9;
    const CREDIT_TRANSFERED = 2; // chuyển đổi tín chỉ
    const CREDIT_BYPASSED = 3; // miễn giảm tín chỉ

    public function __construct($id) {
        
    }

    public function getFee() {
        return 1000;
    }

    public function getSubjectId() {
        global $database;
        if (!empty($this->id))
            return $this->id;
        $subjectCode = $this->getSubjectCode();
        $sql = "SELECT id FROM fu_subject WHERE subject_code = '$subjectCode'";
        $result = $database->excute_query_get_one_result($sql);
        if ($result > 0) {
            $this->id = $result;
            return $result;
        }
        return false;
    }

    public function getSubjectCode() {
        global $database;
        if (!empty($this->code))
            return $this->code;
        $subjectId = $this->id;
        $sql = "SELECT subject_code FROM fu_subject WHERE id = '$subjectId'";
        //echo "sql subject  $sql";
        $result = $database->excute_query_get_one_result($sql);
        if (!empty($result)) {
            $this->code = $result;
            return $result;
        }
        return false;
    }

    public function getSkillCode() {
        global $database;
        if (!empty($this->code))
            return $this->code;
        $subjectCode = $this->getSubjectCode();
        $sql = "SELECT skill_code FROM fu_subject WHERE subject_code = '$subjectCode'";
        $result = $database->excute_query_get_one_result($sql);
        if (!empty($result)) {
            $this->skillCode = $result;
            return $result;
        }
        return false;
    }

    public function checkPrerequisitesCompleted($studentLogin) {
        global $database;
        //echo $id; exit;
        $student = new Student($studentLogin);
        $branchCode = $student->getBranchCode();
        $splitted = $this->checkIfSplitted($studentLogin);
        $sql_user = "select curriculum_id from fu_user where user_login='$student_login'";
        $curriculum_id = $database->excute_query_get_one_result($sql_user);

        $list = $this->getPrerequisiteSubjects($branchCode, $curriculum_id);
        if ($splitted) {
            $splittedSubjects = $this->getSplittedSubjects();
        }

        $chekdung = false;


        $sql_user = "select curriculum_id from fu_user where user_login='$studentLogin'";
        $curriculum_id = $database->excute_query_get_one_result($sql_user);


        if (count($list) == 0) {
            $chekdung = true;
        }
        foreach ($list as $preSubject) {
            $preSubjectCode = $preSubject->getSubjectCode();

            $su_code = $this->getSubjectCode();
            if ($this->checkPrerequisiteSubjectMustPassed($su_code, $preSubjectCode, $branchCode, $curriculum_id)) {

                //echo $preSubjectCode; exit;
                $status = $student->checkSubjectStatus($preSubjectCode);

                if ($status != StudentSubjectStatus::PASSED) {
                    $chekdung = false;
                } else {
                    $chekdung = true;
                }

                if ($_SESSION['UserName'] == 'DatVT') {

                    echo $status;
                    exit;
                    exit;
                }
            } else {


                $sql = "SELECT id, type, status, is_start, in_result, last_course_status FROM dra_student_subject 
				WHERE skill_code = '$preSubjectCode' AND student_login = '$studentLogin'";
                //echo $sql; exit;
                $info = $database->excute_query_return_record($sql);

                $status = $info['is_start'];

                if ($status == 1) {
                    $chekdung = true;
                } else {
                    $chekdung = false;
                }
            }
        }

        return $chekdung;
    }

    public function getSplittedSubjects() {
        global $database;
        $sql = "SELECT * FROM sna_subject_split WHERE subject_code = '$this->code'";
        $result = $database->excute_query_return_array_list($sql);
        $list = array();
        foreach ($result as $record) {
            $subject = new Subject($record->sub_subject_id);
            $subject->code = $record->sub_subject_code;
            $subject->name = $record->sub_subject_name;
            $list[] = $subject;
        }
        return $list;
    }

    public function checkIfSplitted($studentLogin) {
        global $database;
        $sql = "SELECT has_sub FROM dra_student_subject WHERE subject_code = '$this->code' AND student_login = '$studentLogin'";
        $result = $database->excute_query_get_one_result($sql);
        if ($result > 0)
            return true;
        return false;
    }



    public function getPrerequisiteSubjects($branchCode, $curriculum_id) {
        global $database;
        $subjectCode = $this->getSubjectCode();
        $sql = "SELECT subject_code_require FROM fu_prerequisite WHERE subject_code = '$subjectCode' AND brand_code = '$branchCode' and curriculum_id='$curriculum_id'";
        //echo "sql $sql";
        $result = $database->excute_query_return_array_list($sql);
        $subjectList = array();
        foreach ($result as $record) {
            $subject = new Subject();
            $subject->code = $record->subject_code_require;
            $subjectList[] = $subject;
        }
        return $subjectList;
    }

    public function getSubjectStatus($studentCode) {
        global $database;
        $sql = "SELECT * FROM t7_course_result WHERE psubject_code = '$this->code' AND student_login = '$studentCode'";
        //echo $sql;
        $info = $database->excute_query_return_record($sql);
        if (!$info)
            return false;
        $val = $info['val'];
        $isFinish = $info['isFinish'];
        if ($val == 0 && $isFinish == 0)
            return StudentSubjectStatus::NOT_STARTED; // -2
        if ($val == 0 && $isFinish == 2)
            return StudentSubjectStatus::NOT_PASSED; // 0
        if ($val == 1)
            return StudentSubjectStatus::PASSED; // 1
        if ($val == -13)
            return StudentSubjectStatus::SUSPENDED;
        return false;
    }

}

?>