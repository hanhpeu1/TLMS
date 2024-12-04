<?php

/**
 * New pagination class for Twitter Bootstrap
 *
 * @author TanNT <tannt@FSB.edu.vn>
 * @version 0.1
 */
class Pagination {

    public $perpage;
    public $items;
    public $current;
    public $object;

    public function __construct($items, $current, $perpage, $object) {
        $this->items = $items;
        $this->current = $current;
        $this->perpage = $perpage;
        $this->object = $object;
    }

    public function __construct($args = array()) {
        $defaults = array(
        );
    }

    public function show($echo = false) {

        $output = '';




        if ($echo)
            return $output;

        echo $output;
    }

}

?>