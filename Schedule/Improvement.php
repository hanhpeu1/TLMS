<?php

include_once $doc_root . '/Schedule/StudentSubjectStatus.php';
include_once $doc_root . "/log/logging.class.php";

class Improvement {

    public $studentLogin;
    public $groupId;

    public function getCancelledBisGroup() {
        global $database;
        $term = new Term();
        $latest_term_id = $term->getLatest()->id;
        $sql = "SELECT groupid FROM fu_group_member WHERE IsCancelled = 1 AND member_login = '$this->studentLogin' AND term_id = '$latest_term_id'";
        $result = $database->excute_query_return_array_list($sql);
        $groupList = array();
        foreach ($result as $record) {
            $groupId = $record->groupid;
            $groupList[] = $groupId;
        }
        return $groupList;
    }

    public function register($studentLogin, $groupId) {
        global $database;
        // Kiểm tra xem lớp đã mở chưa?
        $group = new GroupExt($groupId);
        if (!$group->isOpen())
            throw new ClassNotOpenException('Lớp học chưa được mở');
        // Kiểm tra xem chức năng đã được mở chưa?
        $timeConfig = new TimeConfig();
        $typeCode = 'R42';
        if (!$timeConfig->isOpen($typeCode))
            throw new FunctionNotOpenException('Chức năng này chưa được mở');

        // Kiểm tra số dư tài khoản của sinh viên
        $student = new Student();
        $student->login = $studentLogin;
        $balance = $student->getStudentBalance();
        $fee = new Fee();
        $subject = $group->getSubjectCode();
        $subjectFee = $fee->getBisFee($studentLogin, $subject);
        // Nếu là sinh viên bị đình chỉ môn thì thu 100% học phí
        $status = $student->checkSubjectStatus($subject);
        $percent = 50;
        if ($status == StudentSubjectStatus::SUSPENDED)
            $percent = 100;
        $charge = $percent * 0.01 * $subjectFee;

        if ($balance <= 0 || $balance < $charge)
            throw new InsufficientBalanceException('Số dư tài khoản của sinh viên không đủ');

        // Kiểm tra xem lớp còn trống không?
        $groupMember = new groupmember();
        if (!$groupMember->checkAcivityConstraints($groupId, false))
            throw new UnavailableGroupException('Lớp học không còn chỗ trống');

        //  Kiểm tra xem có trùng lịch học hay không?
        $ss = new StudentSchedule();
        $cancelledBisGroupList = $this->getCancelledBisGroup();
        $conflict = $ss->checkStudentGroupConflict($studentLogin, $groupId, $cancelledBisGroupList);
        if ($conflict)
            throw new StudentGroupTimeConflictException('Lịch học của sinh viên và lịch học của lớp bị trùng');

        // Tiến hành tạo và lưu hóa đơn
        $userCode = $student->getUserCode();
        $receiptNo = 'A-' . $groupId . '-' . $userCode;
        $receipt = new Receipt();
        $receipt->studentLogin = $studentLogin;
        $receipt->no = $receiptNo;
        $receipt->action = 'đăng ký học cải thiện';
        $receipt->description = '';
        $receipt->groupId = $groupId;
        $feeType = 'HOC_LAI';

        $receipt->setValue($userCode, $receiptNo, $feeType, -$charge, 'đăng ký học cải thiện', '', $groupId);
        $groupName = $group->getName();
        $skillCode = $group->getSkillCode();
        $subjectCode = $group->getSubjectCode();
        $studyStatus = 1;
        $startDate = $group->getStartDate();
        $fullName = $student->getFullName();
        $termId = $group->getTermId();
        $isRepeated = 1;
        $note = 'đăng ký học cải thiện';
        $sql = "INSERT INTO `fu_group_member` (`groupid`,member_login,`skill_code`, `group_name`, `subject_code`, `full_name`, `study_status`, `start_date`, `is_hoc_lai`, `term_id`, `TypeCode`, `date`, `note`) VALUES ('$groupId','$studentLogin','$skillCode', '$groupName','$subjectCode', '$fullName', '$studyStatus', '$startDate', '$isRepeated', '$termId', '$typeCode', now(), '$note') ON DUPLICATE KEY UPDATE IsCancelled = 0, `date` = NOW()";
        $database->excute_non_query($sql);
        $logging = new logging();
        $logging->log('đăng ký học cải thiện', 'group', $groupId, $studentLogin . ' đăng ký học cải thiện môn ' . $subjectCode, $studentLogin, $database);
        return true;
    }

}
