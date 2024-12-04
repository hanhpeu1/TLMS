<?php

class Branch
{
    public $id;
    public $code;
    public $name;

    public function  __construct($code) {
        $this->code = $code;
    }

    public function getName()
    {
        global $database;
        $sql = "SELECT name FROM brand WHERE code = '" . $this->getCode() . "'";
        $result = $database->excute_query_get_one_result($sql);
        if (!empty($result))
            return $result;
        return false;
    }

    public function getCode()
    {
        global $database;
        if (!empty($this->code != 0))
            return $this->code;
        if ($this->id > 0) {
            $sql = "SELECT code FROM brand WHERE id = '$this->id'";
            $result = $database->excute_query_get_one_result($sql);
            if ($result > 0)
                return $result;
        }
        return false;
    }

    public function getId()
    {
        global $database;
        if ($this->id != 0)
            return $this->id;
        if (!empty($this->code)) {
            $sql = "SELECT id FROM brand WHERE code = '$this->code'";
            $result = $database->excute_query_get_one_result($sql);
            if ($result > 0)
                return $result;
        }
        return false;
    }
}