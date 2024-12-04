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

class logging {

    function log1($action, $objectName, $objectId, $oldValues, $newValues) {
        $fileName = "../../logs/crm_log.txt";
        $mode = "a+";
        $logFile = fopen($fileName, $mode);
        if ($logFile == null) {
            return;
        }
        $strChanges = "";
        for ($i = 0; $i < count($oldValues); $i++) {
            $itemOld = $oldValues[$i];
            $itemNew = $newValues[$i];
            $strChanges .= $itemOld->name . ": " . $itemOld->value . "=>" . $itemNew->value . "; ";
        }
        $username = $_SESSION["UserName"];
        $ip = $_SERVER['REMOTE_ADDR'];
        $string = date('h:m:s, d/m/Y') . ", " . $username . ", from ip: " . $ip . ", " . $action . ", " . $objectName . ", " . $objectId . ", " . $strChanges;
        @fwrite($logFile, $string . "\r\n");
        fclose($logFile);
    }

    function writeLog() {
        $fileName = "../../logs/crm_log.txt";
        $mode = "r";
        $logFile = fopen($fileName, $mode);
        echo "<table style='font-size: 13px;'>";
        while (!feof($logFile)) {
            $buf = fgets($logFile);
            if ($buf === FALSE) {
                fclose($logFile);
                break;
            }
            echo "<tr><td>" . $buf . "<td></tr>";
        }
        echo "</table>";
    }

    function log_object($obj_type, &$obj, $action, $user_login, &$database) {
        return;
    }

    function log($action, $obj_type, $obj_id, $description, $user_login, &$database) {
        $time = date("Y-m-d H:m:i");
        $brief = "$user_login $action object type: $obj_type with id:$obj_id ";
        $from_ip = GetIp();
        $sql = "insert into system_log (`object_name`, `actor`, `log_time`, `action`, `description`, `object_id`, `brief`, `from_ip`)" .
                "values('$obj_type','$user_login','$time','$action','$description','$obj_id','$brief','$from_ip')";
        $database->excute_non_query();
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
