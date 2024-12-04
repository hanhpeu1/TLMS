<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of loggingclass
 *
 * @author TruongNB
 */
function GetIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        //check ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        //to check ip is pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

class student_logging {

    function log($action, $description, $student_login, &$database) {
        $time = date("Y-m-d H:m:i");
        $brief = $description;
        $from_ip = GetIp();
        $user_login = $_SESSION['UserName'];
        $campus_code = $_SESSION['campus_code'];
        $sql = "insert into dra_student_history (`action_name`, `actor`, `date_taken`, `student_login`, `description`,`campus_code`)" .
                "values('$action','$user_login','$time','$student_login','$description','$campus_code')";
        $database->excute_non_query($sql);
        return;
    }

    function getList($object_type, $obj_id, &$database, &$ds) {
        $sql = "Select * from system_log where 1=1 ";
        if ($object_type)
            $sql_where = " object_name='$object_type'";
        if ($obj_id) {
            $sql_where .= " and obj_id='$obj_id'";
        }
        $sql .= $sql_where;
        $ds = $database->excute_query_return_array_list($sql);
    }

}

?>
