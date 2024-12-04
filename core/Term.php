<?php

include_once 'resource.inc';

class Term
{

    public $id;
    public $name;
    public $startDate;
    public $endDate;

    public function getCurrent()
    {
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

    public function getLatest()
    {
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
