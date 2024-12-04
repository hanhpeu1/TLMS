<?php

class Slot {

    public $id;
    public $number;
    public $startTime;
    public $endTime;

    public function __construct($id) {
        $this->id = $id;
    }

    public function getId() {
        if (!empty($this->id))
            return $this->id;
    }

    public function getNumber() {
        if (!empty($this->id))
            return $this->id;
    }

    public function getStartTime($subject_code) {
        global $database;
        if (!empty($this->startTime))
            return $this->startTime;
        $slotId = $this->getId();
        $sql = "SELECT variable_value FROM t7_configuration WHERE variable_name = 'physical_subject'";
        $result = $database->excute_query_get_one_result($sql);
        $physical_subject_list = explode(',', strtoupper($result));
        $slot_table = 'fu_slot';
        if (in_array($subject_code, $physical_subject_list)) {
            $slot_table = 'fu_physical_slot';
        }
        $sql = "SELECT slot_start FROM $slot_table WHERE id = '$slotId'";
        $result = $database->excute_query_get_one_result($sql);
        if (!empty($result)) {
            return $result;
        }
        return false;
    }

    public function getEndTime($subject_code) {
        global $database;
        if (!empty($this->endTime))
            return $this->endTime;
        $slotId = $this->getId();
        $sql = "SELECT variable_value FROM t7_configuration WHERE variable_name = 'physical_subject'";
        $result = $database->excute_query_get_one_result($sql);
        $physical_subject_list = explode(',', strtoupper($result));
        $slot_table = 'fu_slot';
        if (in_array($subject_code, $physical_subject_list)) {
            $slot_table = 'fu_physical_slot';
        }
        $sql = "SELECT slot_end FROM $slot_table WHERE id = '$slotId'";
        $result = $database->excute_query_get_one_result($sql);
        if (!empty($result)) {
            return $result;
        }
        return false;
    }

}

?>