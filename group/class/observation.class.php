<?php

class observation
{

    //Buoc 1: Liet Ke Ten Bang va Khoa
    var $tbl_name = "observation_teacher";
    var $tbl_ta = "observation_ta";
    var $key = "id";
    var $isInsert = "1";
    var $id = null;
    // Mang Danh sach cac truong khong chua khoa tu tang
    var $fieldList = array("id", "observation_template", "teacher_login", "teacher_name", "date_observed", "observer_name", "observer_login", "lession_link", "lesson", "summary_time", "summary_main_step", "offline_cau_hoi_1", "offline_cau_hoi_2", "offline_cau_hoi_3", "offline_cau_hoi_4", "offline_cau_hoi_5", "offline_cau_hoi_6", "offline_cau_hoi_7", "offline_cau_hoi_8", "offline_cau_hoi_9", "offline_cau_hoi_10", "offline_cau_hoi_11", "offline_cau_hoi_12", "offline_cau_hoi_13", "offline_cau_hoi_14", "offline_cau_hoi_15", "online_cau_hoi_1", "online_cau_hoi_2", "online_cau_hoi_3", "online_cau_hoi_4", "online_cau_hoi_5", "online_cau_hoi_6", "online_cau_hoi_7", "online_cau_hoi_8", "online_cau_hoi_9", "online_cau_hoi_10", "online_cau_hoi_11", "online_cau_hoi_12", "online_cau_hoi_13", "online_cau_hoi_14", "online_cau_hoi_15", "strength_comment", "improvement_comment", "actual_score", "total_score", "rating", "ranking"
    );

    function observation($id = 0)
    {
        if ($this->isInsert == 1)
            $this->id = mysql_insert_id();
    }

    function save(&$db)
    {
        $key         = $this->key;
        $tbl_name    = $this->tbl_name;
        $strInsValue = "(";
        $strInsField = "(";
        $strUpdate   = "";
        $strSQL      = "";
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            if ($fieldName == "id")
                continue;
            if ($i == $n - 1) {
                $strInsField .= $fieldName . ")";
                $strInsValue .= "'$fieldValue')";
                $strUpdate   .= "$fieldName='$fieldValue'";
                break;
            }

            $strInsField .= $fieldName . ",";
            $strInsValue .= "'$fieldValue',";
            $strUpdate   .= "$fieldName='$fieldValue',";
        }
        if ($this->isInsert != 1) {
            $idValue = $this->$key;
            $strSQL  = "Update $tbl_name set $strUpdate WHERE `$key`='$idValue'";
        } else {
            $strSQL = "INSERT INTO $tbl_name $strInsField values $strInsValue";
        }
        // echo $strSQL;
        $db->excute_non_query($strSQL);

        if ($this->isInsert) {
            $this->id       = mysql_insert_id();
            $this->isInsert = 0;
        }
    }

    function Delete(&$db)
    {
        $tbl_name = $this->tbl_name;
        $key      = $this->key;
        $keyValue = $this->$key;
        $strsql   = "DELETE FROM $tbl_name WHERE `$key` = " . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
    }
    function Delete_ta(&$db)
    {
        $tbl_ta = $this->tbl_ta;
        $key      = $this->key;
        $keyValue = $this->$key;
        $strsql   = "DELETE FROM $tbl_ta WHERE `$key` = " . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
    }

    function Load(&$db)
    {
        $tbl_name = $this->tbl_name;
        $key      = $this->key;
        $keyValue = $this->$key;
        if (!$keyValue)
            return;
        $strsql = "SELECT * FROM $tbl_name WHERE `$key` =" . $db->Quote($keyValue);
        $ds     = array();
        $ds     = $db->excute_query_return_record($strsql);
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            if (isset($ds[$fieldName]))
                $this->$fieldName = $ds[$fieldName];
        }
    }

    function LoadbyWhere($strwhere, &$db)
    {
        $tbl_name = $this->tbl_name;
        $strsql   = "SELECT * FROM $tbl_name WHERE $strwhere LIMIT 1";
        $ds       = array();
        $ds       = $db->excute_query_return_record($strsql);
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            if (isset($ds[$fieldName]))
                $this->$fieldName = $ds[$fieldName];
        }
    }

    function GetList($strFields = "*", $fu_group = "fu_user", $Cretiria = "", $Cretiria_OR = "", $OrderBy = '', $NumOfItemsPerPage = 0, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number)
    {
        global $aut;
        $aliasOfPages = 0;
        $ds           = array();
        $strsql       = " FROM observation_teacher WHERE 1=1 ";

        if (is_array($Cretiria)) {
            for ($i = 0, $n = count($Cretiria); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;
                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql .= " AND  $Fieldtitle  = '$FieldValue' ";
                    if ($Type == "gt")
                        $strsql .= " AND  $Fieldtitle  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql .= " AND  $Fieldtitle  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql .= " AND  $Fieldtitle  like '%$FieldValue%' ";
                    if ($Type == "IN")
                        $strsql .= " AND  $Fieldtitle  IN ($FieldValue) ";
                    if ($Type == "NOT IN")
                        $strsql .= " AND  $Fieldtitle  NOT IN ($FieldValue) ";
                    if ($Type == "<>")
                        $strsql .= " AND  $Fieldtitle  <> '$FieldValue' ";
                }
            }
        }

        if ((is_array($Cretiria_OR) && count($Cretiria_OR) > 0)) {
            $strsql_OR = "";
            for ($i = 0, $n = count($Cretiria_OR); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria_OR[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;

                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if ($i > 0)
                        $strsql_OR .= " OR ";
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql_OR .= "  $Fieldtitle  = $FieldValue ";
                    if ($Type == "gt")
                        $strsql_OR .= " $Fieldtitle  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql_OR .= "  $Fieldtitle  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql_OR .= " $Fieldtitle  like N'%$FieldValue%' ";
                }
            }
            if ($strsql_OR)
                $strsql .= " AND ($strsql_OR) ";
        }


        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy ";
        }
        $NumberOfPages = $db->excute_query_get_one_result("SELECT Count(*)" . $strsql);
        $total_number  = $NumberOfPages;
        if ($NumOfItemsPerPage > 0) {
            $NumberOfPages = floor($NumberOfPages / $NumOfItemsPerPage) + 1;

            $offset = ($PageNo <= 0 ? 0 : ($PageNo - 1)) * $NumOfItemsPerPage;
            $limit  = $NumOfItemsPerPage;
            if ($offset == 0)
                $strsql .= " LIMIT $limit";
            else
                $strsql .= " LIMIT $offset, $limit";
        }
        if (!$strFields)
            $strFields = "*";
        if (!empty($teacher)) {
            $strFields = "observation_teacher.*";
        }
        $strsql = "SELECT $strFields " . $strsql;
        $ds     = $db->excute_query_return_array_list($strsql);
    }
    function GetListTa($strFields = "*", $fu_group = "fu_user", $Cretiria = "", $Cretiria_OR = "", $OrderBy = '', $NumOfItemsPerPage = 0, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number)
    {
        global $aut;
        $aliasOfPages = 0;
        $ds           = array();
        $strsql       = " FROM observation_ta WHERE 1=1 ";

        if (is_array($Cretiria)) {
            for ($i = 0, $n = count($Cretiria); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;
                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql .= " AND  $Fieldtitle  = '$FieldValue' ";
                    if ($Type == "gt")
                        $strsql .= " AND  $Fieldtitle  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql .= " AND  $Fieldtitle  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql .= " AND  $Fieldtitle  like '%$FieldValue%' ";
                    if ($Type == "IN")
                        $strsql .= " AND  $Fieldtitle  IN ($FieldValue) ";
                    if ($Type == "NOT IN")
                        $strsql .= " AND  $Fieldtitle  NOT IN ($FieldValue) ";
                    if ($Type == "<>")
                        $strsql .= " AND  $Fieldtitle  <> '$FieldValue' ";
                }
            }
        }

        if ((is_array($Cretiria_OR) && count($Cretiria_OR) > 0)) {
            $strsql_OR = "";
            for ($i = 0, $n = count($Cretiria_OR); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria_OR[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;

                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if ($i > 0)
                        $strsql_OR .= " OR ";
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql_OR .= "  $Fieldtitle  = $FieldValue ";
                    if ($Type == "gt")
                        $strsql_OR .= " $Fieldtitle  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql_OR .= "  $Fieldtitle  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql_OR .= " $Fieldtitle  like N'%$FieldValue%' ";
                }
            }
            if ($strsql_OR)
                $strsql .= " AND ($strsql_OR) ";
        }


        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy ";
        }
        $NumberOfPages = $db->excute_query_get_one_result("SELECT Count(*)" . $strsql);
        $total_number  = $NumberOfPages;
        if ($NumOfItemsPerPage > 0) {
            $NumberOfPages = floor($NumberOfPages / $NumOfItemsPerPage) + 1;

            $offset = ($PageNo <= 0 ? 0 : ($PageNo - 1)) * $NumOfItemsPerPage;
            $limit  = $NumOfItemsPerPage;
            if ($offset == 0)
                $strsql .= " LIMIT $limit";
            else
                $strsql .= " LIMIT $offset, $limit";
        }
        if (!$strFields)
            $strFields = "*";
        if (!empty($teacher)) {
            $strFields = "observation_teacher.*";
        }
        $strsql = "SELECT $strFields " . $strsql;
        $ds     = $db->excute_query_return_array_list($strsql);
    }

    function GetListbyWhere($getFields, $strWhere = '', $OrderBy = '', &$ds, &$db)
    {
        $ds       = array();
        $tbl_name = $this->tbl_name;
        $strsql   = " SELECT $getFields FROM `$tbl_name` WHERE 1=1 ";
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
