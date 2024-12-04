<?php

include_once 'resource.inc';

class Course
{

    public $subjectCode;
    public $subjectName;
    public $sessions;
    public $groupId;

    public function __construct($groupId)
    {
        $this->groupId = $groupId;
    }

}

?>