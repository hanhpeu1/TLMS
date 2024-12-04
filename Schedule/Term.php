<?php

include_once $doc_root . '/Schedule/resource.inc';

class Term {

    public $id;
    public $name;
    public $startDate;
    public $endDate;

    public function getId() {
        return $this->id;
    }

    public function getName() {
        global $database;
        if (!empty($this->name))
            return $this->name;
        $sql = "SELECT term_name FROM `fu_term` WHERE id = '" . $this->getId() . "'";
        $name = $database->excute_query_get_one_result($sql);
        if (!empty($name))
            return $name;
        else
            return NULL;
    }

    public function getStartDate() {
        global $database;
        if (!empty($this->startDate))
            return $this->startDate;
        $sql = "SELECT startday FROM `fu_term` WHERE id = '" . $this->getId() . "'";
        $startDate = $database->excute_query_get_one_result($sql);
        if (!empty($startDate))
            return $startDate;
        else
            return NULL;
    }

    public function getEndDate() {
        global $database;
        if (!empty($this->endDate))
            return $this->endDate;
        $sql = "SELECT endday FROM `fu_term` WHERE id = '" . $this->getId() . "'";
        $endDate = $database->excute_query_get_one_result($sql);
        if (!empty($endDate))
            return $endDate;
        else
            return NULL;
    }

    public function getCurrent() {
        global $database;
        $sql = "SELECT * FROM `fu_term` WHERE `startday` <= curdate() and curdate() <= `endday` AND is_locked = 0";
        $result = $database->excute_query_return_array_list($sql);
        if (!empty($result)) {
            $record = $result[0];
            $term = new Term();
            $term->id = $record->id;
            $term->name = $record->term_name;
            $term->startDate = $record->startday;
            $term->endDate = $record->endday;
            return $term;
        }
    }

    public function getLatest() {
        global $database;
        $sql = "SELECT * FROM `fu_term` WHERE is_locked = 0 ORDER BY startday DESC";
        $result = $database->excute_query_return_array_list($sql);
        if (!empty($result)) {
            $record = $result[0];
            $term = new Term();
            $term->id = $record->id;
            $term->name = $record->term_name;
            $term->startDate = $record->startday;
            $term->endDate = $record->endday;
            return $term;
        }
    }

}
