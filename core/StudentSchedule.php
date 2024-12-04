<?php

include_once 'autoload.php';

class StudentSchedule {

    public $studentLogin;
    public $enrolledCourses;
    public $sessions;
    public $groups;

    public function getGroupsInTerm($termId) {
        
    }

    public function checkStudentGroupConflict($studentLogin, $groupId, $excludeGroup = array()) {

        $group = new Group($groupId);
        if (!in_array($groupId, $excludeGroup)) {
            if ($group->hasStudent($studentLogin))
                return true;
        }
        $student = new Student($studentLogin);
        $term = new Term();
        $latest_term_id = $term->getLatest()->id;
        $studentSessions = $student->getSessionsInTerm($latest_term_id, $excludeGroup);
        $groupSessions = $group->getSessions();
        foreach ($studentSessions as $studentSession) {
            foreach ($groupSessions as $groupSession) {
                $conflict = $this->checkTimeConflict($studentSession, $groupSession);
                if ($conflict) {
                    return true;
                }
            }
        }
        return false;
    }

    public function checkStudentNewGroupConflict($studentLogin, $oldGroupId, $newGroupId) {
        $group = new Group($newGroupId);
        if ($group->hasStudent($studentLogin))
            return true;
        $student = new Student($studentLogin);
        $term = new Term();
        $current_term_id = $term->getCurrent()->id;
        $studentSessions = $student->getSessionsInTermExcludeGroup($current_term_id, $groupId);
        $group = new Group($newGroupId);
        $groupSessions = $group->getSessions();
        $conflict = false;
        foreach ($studentSessions as $studentSession) {
            foreach ($groupSessions as $groupSession) {
                $conflict = $this->checkTimeConflict($studentSession, $groupSession);
                if ($conflict) {
                    return true;
                }
            }
        }
        return false;
    }

    public function checkTimeConflict($activity1, $activity2) {
        $day1_start_time = strtotime($activity1->startTime);
        $day1_end_time = strtotime($activity1->endTime);
        $day2_start_time = strtotime($activity2->startTime);
        $day2_end_time = strtotime($activity2->endTime);
        // echo 'Date 1:<br />start: ', $day1_start_time, '<br />end: ', $day1_end_time, '<br />';
        // echo 'Date 2:<br />start: ', $day2_start_time, '<br />end: ', $day2_start_time, '<br />';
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
