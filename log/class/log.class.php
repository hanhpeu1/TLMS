<?php

// function getIp() {
// $ip = $_SERVER['REMOTE_ADDR'];
// if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
// $ip = $_SERVER['HTTP_CLIENT_IP'];
// } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
// $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
// }
// return $ip;
// }

class log {

    //Buoc 1: Liet Ke Ten Bang va Khoa
    var $tbl_name = "system_log";
    var $key = "id";
    var $isInsert = "1";
    var $id = null;
    var $object_name = null;
    var $actor = null;
    var $log_time = null;
    var $action = null;
    var $description = null;
    var $object_id = null;
    var $brief = null;
    var $from_ip = null;
    var $relation_login = null;
    var $relation_id = null;
    var $fieldList = array("id", "object_name", "actor", "log_time", "action", "description", "object_id", "brief", "from_ip", "relation_login", "relation_id");

    function log() {
        
    }

    function save(&$db) {
        $tbl_name = $this->tbl_name;
        $key = $this->key;
        $strInsValue = "(";
        $strInsField = "(";
        $strUpdate = "";
        $strSQL = "";
        $log_time = date("Y-m-d H:i:s");
        //$from_ip=getIp();
        $from_ip = '';
        $this->from_ip = $from_ip;
        $this->log_time = $log_time;
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;

            if ($i == $n - 1) {
                $strInsField .= $fieldName . ")";
                $strInsValue .= "'$fieldValue')";
                $strUpdate .= "$fieldName='$fieldValue'";
                break;
            }

            $strInsField .= $fieldName . ",";
            $strInsValue .= "'$fieldValue',";
            $strUpdate .= "$fieldName='$fieldValue',";
        }

        if ($this->isInsert != 1) {
            $loginID = $this->$key;
            $strSQL = "Update $tbl_name set $strUpdate WHERE $key='$loginID'";
        } else {
            $strSQL = "INSERT INTO $tbl_name $strInsField values $strInsValue";
        }

        $db->excute_non_query($strSQL);
        if ($this->isInsert) {
            $this->id = mysql_insert_id();
        }
    }

    function delete(&$db) {
        $tbl_name = $this->tbl_name;
        $key = $this->key;
        $keyValue = $this->$key;
        $strsql = "DELETE FROM $tbl_name WHERE `$key` = " . $db->Quote($keyValue);
        return $db->excute_non_query($strsql);
    }

    function log_this($object_name, $actor, $action, $description, $object_id, $brief, $relation_login = '', $relation_id = '', $database) {
        $alias = $_SESSION["UserNameBak"];
        if (!empty($alias)) {
            $actor = $actor . " (alias of $alias)";
        }
        $log_time = date("Y-m-d H:i:s");
        // $from_ip=getIp();
        $from_ip = '';
        $sql = "insert system_log(`object_name`, `actor`, `log_time`, `action`, `description`, `object_id`, `brief`, `from_ip`, `relation_login`, `relation_id`) values('$object_name', '$actor', '$log_time', '$action', '$description', '$object_id', '$brief', '$from_ip', '$relation_login', '$relation_id')";
        $database->excute_non_query($sql);
    }

    function Load(&$db) {
        $tbl_name = $this->tbl_name;
        $key = $this->key;
        $keyValue = $this->$key;
        if (!$keyValue)
            return;
        $strsql = "SELECT * FROM $tbl_name WHERE `$key` =" . $db->Quote($keyValue);
        $ds = array();
        $ds = $db->excute_query_return_record($strsql);
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            if (isset($ds[$fieldName]))
                $this->$fieldName = $ds[$fieldName];
        }
    }

    function LoadbyWhere($strwhere, &$db) {
        $tbl_name = $this->tbl_name;
        $strsql = "SELECT * FROM $tbl_name WHERE $strwhere LIMIT 1";
        $ds = array();
        $ds = $db->excute_query_return_record($strsql);
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            if (isset($ds[$fieldName]))
                $this->$fieldName = $ds[$fieldName];
        }
    }

    function GetList($strFields = "*", $tbl_name = "log_info", $Cretiria = "", $Cretiria_OR = "", $OrderBy = '', $NumOfItemsPerPage = 0, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number) {
        $aliasOfPages = 0;
        $ds = array();

        $strsql = " FROM $tbl_name WHERE 1=1 ";
        if (is_array($Cretiria)) {
            for ($i = 0, $n = count($Cretiria); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria[$i];
                $Type = $obj_Cretiria->Type;
                $Fieldtitle = $obj_Cretiria->FieldName;
                $FieldValue = $obj_Cretiria->FieldValue;
                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql .= " AND  `$Fieldtitle`  = '$FieldValue' ";
                    if ($Type == "gt")
                        $strsql .= " AND  `$Fieldtitle`  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql .= " AND  `$Fieldtitle`  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql .= " AND  `$Fieldtitle`  like N'%$FieldValue%' ";
                    if ($Type == "IN")
                        $strsql .= " AND  `$Fieldtitle`  IN ($FieldValue) ";
                    if ($Type == "NOT IN")
                        $strsql .= " AND  `$Fieldtitle`  NOT IN ($FieldValue) ";
                    if ($Type == "<>")
                        $strsql .= " AND  `$Fieldtitle`  <> '$FieldValue' ";
                }
            }
        }

        if ((is_array($Cretiria_OR) && count($Cretiria_OR) > 0)) {
            //$strsql.= " ";
            $strsql_OR = "";
            for ($i = 0, $n = count($Cretiria_OR); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria_OR[$i];
                $Type = $obj_Cretiria->Type;
                $Fieldtitle = $obj_Cretiria->FieldName;
                $FieldValue = $obj_Cretiria->FieldValue;

                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if ($i > 0)
                        $strsql_OR .= " OR ";
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql_OR .= "  `$Fieldtitle`  = $FieldValue ";
                    if ($Type == "gt")
                        $strsql_OR .= " `$Fieldtitle`  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql_OR .= "  `$Fieldtitle`  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql_OR .= " `$Fieldtitle`  like N'%$FieldValue%' ";
                }
            }
            if ($strsql_OR)
                $strsql .= " AND ($strsql_OR) ";
        }

        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy ";
        }
        $NumberOfPages = $db->excute_query_get_one_result("SELECT Count(*)" . $strsql);
        $total_number = $NumberOfPages;
        if ($NumOfItemsPerPage > 0) {
            $NumberOfPages = floor($NumberOfPages / $NumOfItemsPerPage) + 1;

            $offset = ($PageNo <= 0 ? 0 : ($PageNo - 1)) * $NumOfItemsPerPage;
            $limit = $NumOfItemsPerPage;
            if ($offset == 0)
                $strsql .= " LIMIT $limit";
            else
                $strsql .= " LIMIT $offset, $limit";
        }
        if (!$strFields)
            $strFields = "*";
        $strsql = "SELECT $strFields " . $strsql;
//echo $strsql;
        $ds = $db->excute_query_return_array_list($strsql);
    }

    function GetListbyWhere($getFields, $strWhere = '', $OrderBy = '', &$ds, &$db) {
        $ds = array();
        $tbl_name = $this->tbl_name;
        $strsql = " SELECT $getFields FROM `$tbl_name` WHERE 1=1 ";
        if ($strWhere != '') {
            $strsql .= " AND $strWhere";
        }


        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy";
        }

        $ds = $db->excute_query_return_array_list($strsql);
    }

}

?>
