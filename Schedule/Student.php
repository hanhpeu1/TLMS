<?php

include_once $doc_root . '/Schedule/resource.inc';
include_once $doc_root . '/Schedule/autoload.php';
include_once $doc_root . '/TimeConfig/TimeConfig.php';
include_once '../groupmember/groupmember.php';
include_once 'StudentSubjectStatus.php';
include_once 'StudentGroupTimeConflictException.php';
include_once 'FunctionNotOpenException.php';
include_once 'InsufficientBalanceException.php';
include_once $doc_root . '/Receipt/Receipt.php';
include_once 'Session.php';
include_once $doc_root . '/Schedule/GroupExt.php';
include_once $doc_root . "/log/logging.class.php";

class Student {

    public $login;
    public $code;
    public $fullName;
    public $balance;

    // private $_database;
    public function __construct($studentLogin) {
        $this->login = $studentLogin;
    }

    public function getSessionsInTerm($term_id, $excludeGroup = array()) {
        global $database, $db_host, $db_login, $db_password, $db_database;
        $studentLogin = $this->login;
        $groupList = implode(',', $excludeGroup);
        $exclude = ' AND 1=1 ';
        if (count($excludeGroup) > 0)
            $exclude = " AND a.groupid NOT IN ($groupList) ";
        $sql = "SELECT a.id as activity_id, a.start_time, a.end_time,a.* FROM `fu_activity` a, `fu_group_member` b WHERE (a.groupid = b.groupid OR a.groupid = -b.groupid) AND b.member_login = '$studentLogin' AND b.term_id = '$term_id' $exclude";

        $result = $database->excute_query_return_array_list($sql);
        
        $list = array();
        foreach ($result as $record) {
            $session = new Session();
            $session->date = $record->day;
            $session->slot = $record->slot;
            $session->subjectCode = $record->psubject_code;
            $session->id = $record->activity_id;
            $session->startTime = $record->start_time;
            $session->endTime = $record->end_time;
            $list[] = $session;
        }
        // echo "<pre>";
        // print_r($list);
        // echo "</pre>";
        return $list;
    }

    public function getRepeatSubjects() {
        global $database;
    }

    public function getNotPassedSubjects() {
        global $database;
        $sql = "SELECT * FROM dra_student_subject WHERE status<0 and is_start=1 and student_login='$this->login'";
        //echo $sql;
        $list_hoclai = $database->excute_query_return_array_list($sql);
        $subject_list = array();
        foreach ($list_hoclai as $record) {
            $subject = new Subject();
            $subject->id = $record->subject_id;
            $subject->code = $record->subject_code;
            $subject->skillCode = $record->skill_code;
            $subject_list[] = $subject;
        }
        return $subject_list;
    }

    public function addRepeatedSubject($groupId) {
        global $database;
        // Kiểm tra xem lớp đã mở chưa?
        $group = new GroupExt($groupId);
        if (!$group->isOpen())
            throw new ClassNotOpenException('Lớp học chưa được mở');
        // Kiểm tra xem chức năng đã được mở chưa?
        $timeConfig = new TimeConfig();
        $code = 'R52';
        if (!$timeConfig->isOpen($code))
            throw new FunctionNotOpenException('Chức năng này chưa được mở');

        // Kiểm tra số dư tài khoản của sinh viên
        $subject = $group->getSubjectCode();
        $fee = new Fee();
        $subjectFee = $fee->getBisFee($this->login, $subject);
        $balance = $this->getStudentBalance();
        // Nếu là sinh viên bị đình chỉ môn thì thu 100% học phí
        //echo "subject ".$subject;
        $status = $this->checkSubjectStatus($subject);
        //echo "status ".$status;
        $percent = 50;
        if ($status == StudentSubjectStatus::SUSPENDED)
            $percent = 100;
        $charge = $percent * 0.01 * $subjectFee;
        if ($balance <= 0 || $balance < $charge)
            throw new InsufficientBalanceException('Số dư tài khoản của sinh viên không đủ');

        // Kiểm tra xem lớp còn trống không?
        $groupMeber = new groupmember();
        if (!$groupMeber->checkAcivityConstraints($groupId, false))
            throw new UnavailableGroupException('Lớp học không còn chỗ trống');

        //  Kiểm tra xem có trùng lịch học hay không?
        $ss = new StudentSchedule();
        $cancelledBisGroupList = $this->getCancelledBisGroup();
        $conflict = $ss->checkStudentGroupConflict($this->login, $groupId, $cancelledBisGroupList);
        if ($conflict)
            throw new StudentGroupTimeConflictException('Lịch học của sinh viên và lịch học của lớp bị trùng');

        // Tiến hành tạo và lưu hóa đơn
        $userCode = $this->getUserCode();
        $receiptNo = 'A-' . $groupId . '-' . $userCode;
        $receipt = new Receipt();
        $receipt->studentLogin = $this->login;
        $receipt->no = $receiptNo;
        $receipt->action = 'đăng ký học lại';
        $receipt->description = '';
        $receipt->groupId = $groupId;
        $feeType = 'HOC_LAI';
        $receipt->setValue($userCode, $receiptNo, $feeType, -$charge, 'đăng ký học lại', '', $groupId);
        $groupName = $group->getName();
        $skillCode = $group->getSkillCode();
        $subjectCode = $group->getSubjectCode();
        $studyStatus = 1;
        $startDate = $group->getStartDate();
        $fullName = $this->getFullName();
        $termId = $group->getTermId();
        $isRepeated = 1;
        $note = 'đăng ký học lại';
        $sql = "INSERT INTO `fu_group_member` (`groupid`,member_login,`skill_code`, `group_name`, `subject_code`, `full_name`, `study_status`, `start_date`, `is_hoc_lai`, `term_id`, `TypeCode`, `date`, `note`) VALUES ('$groupId','$this->login','$skillCode', '$groupName','$subjectCode', '$fullName', '$studyStatus', '$startDate', '$isRepeated', '$termId', '$code', now(), '$note') ON DUPLICATE KEY UPDATE IsCancelled = 0, `date` = NOW()";
        $database->excute_non_query($sql);
        $logging = new logging();
        $logging->log('đăng ký học lại', 'group', $groupId, $studentLogin . ' đăng ký học lại môn ' . $subjectCode, $studentLogin, $database);
        return true;
    }

    function getBranchCode() {
        global $database;
        $sql = "SELECT brand_code FROM fu_user WHERE user_login = '$this->login'";
        $result = $database->excute_query_get_one_result($sql);
        if (!empty($result))
            return $result;
        return false;
    }

    public function getStatus() {
        global $database;
        $sql = "SELECT study_status FROM fu_user WHERE student_login = '$this->login'";
        $status = $database->execute_query_get_one_result($sql);
        if (FALSE === $status)
            throw new NotExistUserException('Không tồn tại sinh viên có tên đăng nhập ' . $this->login);
        if ($status == 1)
            return StudentStatus::AC;
        if ($status == 2)
            return StudentStatus::SO;
        if ($status == 3)
            return StudentStatus::SS;
        if ($status == 8)
            return StudentStatus::FG;
        if ($status == 4)
            return StudentStatus::FO;
        if ($status == 9)
            return StudentStatus::FS;
    }

    public function getCancelledBisGroup() {
        global $database;
        $term = new Term();
        $latest_term_id = $term->getLatest()->id;
        $sql = "SELECT groupid FROM fu_group_member WHERE IsCancelled = 1 AND member_login = '$this->login' AND term_id = '$latest_term_id' AND groupid < 0";
        $result = $database->excute_query_return_array_list($sql);
        $groupList = array();
        foreach ($result as $record) {
            $groupId = $record->groupid;
            $groupList[] = $groupId;
        }
        return $groupList;
    }

    public function checkSubjectStatus($subjectCode) {
        global $database;
        $sql_subject = "Select skill_code from fu_subject where subject_code='$subjectCode'";
        $subject_skill = $database->excute_query_get_one_result($sql_subject);


        $sql = "SELECT id, type, status, is_start, in_result, last_course_status FROM dra_student_subject 
		WHERE (skill_code = '$subject_skill' or subject_code='$subject_skill') AND student_login = '$this->login'";
        // if($_SESSION['UserName']=='DatVT')
        // {
        // echo $sql ; exit;
        // }

        $info = $database->excute_query_return_record($sql);
        if (!$info)
            return false;
        $type = $info['type'];
        $status = $info['status'];
        //echo "status trong ham ".$status;
        $is_start = $info['is_start'];
        $in_result = $info['in_result'];
        $last_course_status = $info['last_course_status'];
        if ($status == -13)
            return StudentSubjectStatus::SUSPENDED;
        if ($status == 0 && $is_start == 0)
            return StudentSubjectStatus::NOT_STARTED; // -2
        if ($status == 0 && $last_course_status == 0 && $is_start == 1)
            return StudentSubjectStatus::IN_PROGRESS; // -1 hoặc 2
        if ($status < 0 && $last_course_status > 0 && $is_start == 1)
            return StudentSubjectStatus::NOT_PASSED; // 0
        if ($status == 1)
            return StudentSubjectStatus::PASSED; // 1
        if ($status == 2 && $type == 'cd')
            return StudentSubjectStatus::CREDIT_TRANSFERED; // 3

        return false;
    }

    public function getSubjectStatusInTerm($subjectCode, $term_id) {
        global $database;
        $sql = "SELECT * FROM t7_course_result WHERE psubject_code = '$subjectCode' AND student_login = '$this->login' AND term_id = '$term_id'";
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

    public function getStudentBalance() {
        global $database;
        $sql = "Select Fee_Resit from accounts  where user_login='$this->login'";
        $result = $database->excute_query_get_one_result($sql);
        //if($_SESSION['UserName']=='trongncse04998') 
        //	echo $sql;				


        if (intval($result) > 0) {
            $this->balance = $result;
            return $result;
        } else {
            $this->balance = 0;
            return 0;
        }
    }

    public function getFullName() {
        global $database;
        if (!empty($this->fullName))
            return $this->fullName;
        $sql = "SELECT CONCAT(TRIM(user_surname),' ', TRIM(user_middlename), ' ',TRIM(user_givenname)) FROM fu_user WHERE user_login = '" . $this->login . "'";
        $fullName = $database->excute_query_get_one_result($sql);
        $this->fullName = $fullName;
        return $fullName;
    }

    public function getUserCode() {
        global $database;
        if (!empty($this->code))
            return $this->code;
        $sql = "SELECT user_code FROM fu_user WHERE user_login = '" . $this->login . "'";
        $userCode = $database->excute_query_get_one_result($sql);
        $this->code = $userCode;
        return $userCode;
    }

    public function getId() {
        global $database;
        if (!empty($this->id))
            return $this->id;
        $sql = "SELECT id FROM fu_user WHERE id = '" . $this->login . "'";
        $id = $database->excute_query_get_one_result($sql);
        $this->id = $id;
        return $id;
    }

}

?>