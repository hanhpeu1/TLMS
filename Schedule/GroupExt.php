<?php

include_once $doc_root . '/Schedule/resource.inc';

class GroupExt {

    public $id;
    public $name;
    public $subjectId;
    public $subjectCode;
    public $skillCode;
    public $startDate;
    public $termId;

    public function __construct($groupId) {
        $this->id = $groupId;
    }

    public function getId() {
        return $this->id;
    }

    public function hasStudent($studentLogin) {
        global $database;
        $sql = "SELECT COUNT(*) FROM fu_group_member WHERE member_login = '$studentLogin' AND (groupid = '$this->id')";
        $result = $database->excute_query_get_one_result($sql);
        if ($result > 0)
            return true;
        return false;
    }

    public function getSessions() {
        global $database;
        $sql = "SELECT * FROM `fu_activity` WHERE groupid = '$this->id'";
        $result = $database->excute_query_return_array_list($sql);
        //$session = new Session();
        $list = array();
        foreach ($result as $record) {
            $session = new Session();
            $session->id = $record->id;
            $session->slot = $record->slot;
            $session->date = $record->day;
            $session->subjectCode = $record->psubject_code;
            $session->startTime = $record->start_time;
            $session->endTime = $record->end_time;
            $list[] = $session;
        }
        return $list;
    }

    public function isOpen() {
        global $database;
        $sql = "SELECT availability FROM fu_group WHERE id = " . $this->id;
        $isOpen = $database->excute_query_get_one_result($sql);

        if ($isOpen == 1)
            return true;
        else
            return false;
    }

    public function getName() {
        global $database;
        if (!empty($this->name))
            return $this->name;
        $sql = "SELECT group_name FROM fu_group WHERE id = '" . $this->getId() . "'";
        $groupName = $database->excute_query_get_one_result($sql);
        $this->name = $groupName;
        return $groupName;
    }

    public function getSkillCode() {
        global $database;
        if (!empty($this->skillCode))
            return $this->skillCode;
        $sql = "SELECT skill_code FROM fu_group WHERE id = '" . $this->getId() . "'";
        $skillCode = $database->excute_query_get_one_result($sql);
        $this->skillCode = $skillCode;
        return $skillCode;
    }

    public function getSubjectId() {
        global $database;
        if (!empty($this->subjectId))
            return $this->subjectId;
        $sql = "SELECT psubject_id FROM fu_group WHERE id = '" . $this->getId() . "'";
        $subjectId = $database->excute_query_get_one_result($sql);
        $this->subjectId = $subjectId;
        return $subjectId;
    }

    public function getSubjectCode() {
        global $database;
        if (!empty($this->subjectCode))
            return $this->subjectCode;
        $sql = "SELECT psubject_code FROM fu_group WHERE id = '" . $this->getId() . "'";
        $subjectCode = $database->excute_query_get_one_result($sql);
        $this->subjectCode = $subjectCode;
        return $subjectCode;
    }

    public function getStartDate() {
        global $database;
        if (!empty($this->startDate))
            return $this->startDate;
        $sql = "SELECT start_date FROM fu_group WHERE id = '" . $this->getId() . "'";
        $startDate = $database->excute_query_get_one_result($sql);
        $this->startDate = $startDate;
        return $startDate;
    }

    public function getTermId() {
        global $database;
        if (!empty($this->termId))
            return $this->termId;
        $sql = "SELECT pterm_id FROM fu_group WHERE id = '" . $this->getId() . "'";
        $termId = $database->excute_query_get_one_result($sql);
        $this->termId = $termId;
        return $termId;
    }

}
