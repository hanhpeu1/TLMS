<?php

class Subject {

    public $id;
    public $name;
    public $code;
    public $skillCode;

    const NOT_STARTED = 0;
    const PASSED = 9;
    const IN_PROGRESS = 1;
    const NOT_PASSED = -1;
    const SUSPENDED = -9;
    const CREDIT_TRANSFERED = 2; // chuyển đổi tín chỉ
    const CREDIT_BYPASSED = 3; // miễn giảm tín chỉ

    public function __construct($id) {
        
    }

    public function getFee() {
        return 1000;
    }

}

?>