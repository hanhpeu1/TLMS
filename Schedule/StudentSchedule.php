<?php

include_once $_SERVER["DOCUMENT_ROOT"] . '/core/config.inc.php';
include_once $doc_root . '/Schedule/autoload.php';
include_once $doc_root . '/Schedule/resource.inc';

class StudentSchedule {

    public $studentLogin;
    public $enrolledCourses;
    public $sessions;
    public $groups;
    public $lastConflicts;

    public function getGroupsInTerm($termId) {
        
    }

    public function checkStudentGroupConflict($studentLogin, $groupId, $excludeGroup = array()) {
        global $database;

        $group = new GroupExt($groupId);
        if (!in_array($groupId, $excludeGroup)) {
            if ($group->hasStudent($studentLogin))
                return true;
        }
        $student = new Student($studentLogin);
        $term = new Term();
        $latest_term_id = $term->getLatest()->id;
        $studentSessions = $student->getSessionsInTerm($latest_term_id, $excludeGroup);
        $groupSessions = $group->getSessions();
        $conflict = false;
        $conflict_check = false;
        foreach ($studentSessions as $studentSession) {
            foreach ($groupSessions as $groupSession) {
                $conflict = $this->checkTimeConflict($studentSession, $groupSession);
                if ($conflict) {
                    $conflict_check = true;
                    if (empty($this->lastConflicts))
                        $this->lastConflicts = array();
                    $this->lastConflicts[] = array($studentSession, $groupSession);
                }
            }
        }
        if ($conflict_check)
            return true;
        return false;
    }

    public function getLastConflicts() {
        return $this->lastConflicts;
    }

    public function showStudentGroupConflict($studentLogin, $groupId, $excludeGroup = array()) {
        global $database;

        $group = new GroupExt($groupId);
        if (!in_array($groupId, $excludeGroup)) {
            if ($group->hasStudent($studentLogin))
                return true;
        }
        $student = new Student($studentLogin);
        $term = new Term();
        $latest_term_id = $term->getLatest()->id;
        $studentSessions = $student->getSessionsInTerm($latest_term_id, $excludeGroup);
        var_dump($latest_term_id);
        $groupSessions = $group->getSessions();
        foreach ($studentSessions as $studentSession) {
            foreach ($groupSessions as $groupSession) {
                $conflict = $this->checkTimeConflict($studentSession, $groupSession);
                if ($conflict) {
                    var_dump($studentSession);
                    var_dump($groupSession);
                }
            }
        }
//		return false;
        echo 'Not conflict!';
    }

    public function checkStudentNewGroupConflict($studentLogin, $oldGroupId, $newGroupId) {
        $group = new GroupExt($newGroupId);
        if ($group->hasStudent($studentLogin))
            return true;
        $student = new Student($studentLogin);
        $term = new Term();
        $current_term_id = $term->getLatest()->id;
        $studentSessions = $student->getSessionsInTerm($current_term_id, $groupId);
        $groupSessions = $group->getSessions();
        $conflict = false;
        $conflict_check = false;
        foreach ($studentSessions as $studentSession) {
            foreach ($groupSessions as $groupSession) {
                $conflict = $this->checkTimeConflict($studentSession, $groupSession);
                if ($conflict) {
                    $conflict_check = true;
                    if (empty($this->lastConflicts))
                        $this->lastConflicts = array();
                    $this->lastConflicts[] = array($studentSession, $groupSession);
                }
            }
        }
        if ($conflict_check)
            return true;
        return false;
    }

    public function checkTimeConflict($activity1, $activity2) {
        $day1_slot = new Slot($activity1->slot);
        $day2_slot = new Slot($activity2->slot);
        $date1_start = $activity1->date . ' ' . $day1_slot->getStartTime($activity1->subjectCode);
        $day1_start_time = strtotime($date1_start);
        $date1_end = $activity1->date . ' ' . $day1_slot->getEndTime($activity1->subjectCode);
        $day1_end_time = strtotime($date1_end);
        $day2_start_time = strtotime($activity2->date . ' ' . $day2_slot->getStartTime($activity2->subjectCode));
        $day2_end_time = strtotime($activity2->date . ' ' . $day2_slot->getEndTime($activity2->subjectCode));
        if ($activity1->date != $activity2->date)
            return false;
        if ($day1_start_time >= $day2_start_time && $day1_start_time <= $day2_end_time) {
            return true;
        }
        if ($day2_start_time >= $day1_start_time && $day2_start_time <= $day1_end_time) {
            return true;
        }
        return false;
    }

}
