<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function all_vacation_status() {
    $array = array(
        (object) array('name' => 'Ngày nghỉ có cảnh báo', 'value' => 1, 'join_group' => true),
        (object) array('name' => 'Ngày nghỉ không cho insert', 'value' => 2, 'join_group' => true)
    );
    return $array;
}

?>