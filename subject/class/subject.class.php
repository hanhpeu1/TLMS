<?php

/*
 * Class subject.
 * Date created: 09/08/2011
 * Package July
 */

class subject
{
    var $tbl_name = "fu_subject";
    var $key = "id";
    var $isInsert = "1";
    var $id = null;
    var $lastmodifier_login = null;
    var $department_id = null;
    var $subject_name = null;
    var $subject_name_en = null;
    var $subject_code = null;
    var $short_name = null;
    var $num_of_credit = null;
    var $skill_code = null;
    var $level = null;
    var $fieldList = array("lastmodifier_login", "department_id", "subject_name", "subject_name_en", "subject_code", "short_name", "skill_code", "level", "num_of_credit", "ordering", "inactive", "is_public");

    function save(&$db)
    {
        global $db_common_database;
        $tbl_name    = $db_common_database . "." . $this->tbl_name;
        $key         = $this->key;
        $strInsValue = "(";
        $strInsField = "(";
        $strUpdate   = "";
        $strSQL      = "";
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;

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
            $loginID = $this->$key;
            $strSQL  = "Update $tbl_name set $strUpdate WHERE `$key`='$loginID'";
        } else {
            $strSQL = "INSERT INTO $tbl_name $strInsField values $strInsValue";
        }
        //echo $strSQL;exit;
        $db->excute_non_query($strSQL);
        if ($this->isInsert) {
            $this->id = mysql_insert_id();
        }
    }


    function delete(&$db)
    {
        global $db_common_database;
        $tbl_name    = $db_common_database . "." . $this->tbl_name;
        $key      = $this->key;
        $keyValue = $this->$key;
        $strsql   = "DELETE FROM $tbl_name WHERE `$key` = " . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
        $sql  = "DELETE FROM $db_common_database.t7_grade_syllabus where subject_id=" . $db->Quote($keyValue);
        $sql2 = "DELETE FROM $db_common_database.t7_grade_group where subject_id=" . $db->Quote($keyValue);
        $sql3 = "DELETE FROM $db_common_database.t7_syllabus_plan where subject_id=" . $db->Quote($keyValue);
        $sql4 = "DELETE FROM $db_common_database.t7_grade where subject_id=" . $db->Quote($keyValue);
        $db->excute_non_query($sql);
        $db->excute_non_query($sql2);
        $db->excute_non_query($sql3);
        $db->excute_non_query($sql4);
    }

    function Load(&$db)
    {
        global $db_common_database;
        $tbl_name    = $db_common_database . "." . $this->tbl_name;
        $key      = $this->key;
        $keyValue = $this->$key;
        if (!$keyValue)
            return;
        $strsql = "SELECT * FROM $tbl_name WHERE `$key` =" . $db->Quote($keyValue);
        $ds = array();
        $ds = $db->excute_query_return_record($strsql);
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            if (isset($ds[$fieldName]))
                $this->$fieldName = $ds[$fieldName];
        }
    }

    function LoadbyWhere($strwhere, &$db)
    {
        global $db_common_database;
        $tbl_name    = $db_common_database . "." . $this->tbl_name;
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

    function GetList($strFields = "*", $tbl_name = "fu_subject", $Cretiria = "", $Cretiria_OR = "", $OrderBy = 'id', $NumOfItemsPerPage = 10, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number)
    {
        $aliasOfPages = 0;
        $ds = array();
        global $db_common_database;
        $strsql = " FROM $db_common_database.$tbl_name WHERE 1=1 ";
        if (is_array($Cretiria)) {
            for ($i = 0, $n = count($Cretiria); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;
                if (($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null")) {
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql .= " AND  `$Fieldtitle`  = $FieldValue ";
                    if ($Type == "gt")
                        $strsql .= " AND  `$Fieldtitle`  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql .= " AND  `$Fieldtitle`  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql .= " AND  $Fieldtitle  like N'%$FieldValue%' ";
                    if ($Type == "IN")
                        $strsql .= " AND  `$Fieldtitle`  IN ($FieldValue) ";
                    if ($Type == "NOT IN")
                        $strsql .= " AND  `$Fieldtitle`  NOT IN ($FieldValue) ";
                    if ($Type == "<>")
                        $strsql .= " AND  $Fieldtitle  <> '$FieldValue' ";
                }
            }
        }

        if ((is_array($Cretiria_OR) && count($Cretiria_OR) > 0)) {
            //$strsql.= " ";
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
                        $strsql_OR .= "  `$Fieldtitle`  = $FieldValue ";
                    if ($Type == "gt")
                        $strsql_OR .= " `$Fieldtitle`  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql_OR .= "  `$Fieldtitle`  <= $FieldValue ";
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
        $strsql = "SELECT $strFields " . $strsql;
        $ds = $db->excute_query_return_array_list($strsql);
    }

    function GetListbyWhere($getFields, $strWhere = '', $OrderBy = '', &$ds, &$db)
    {
        $ds       = array();
        global $db_common_database;
        $tbl_name    = $db_common_database . "." . $this->tbl_name;
        $strsql   = " SELECT $getFields FROM `$tbl_name` WHERE 1=1 ";
        if ($strWhere != '') {
            $strsql .= " AND $strWhere";
        }

        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy";
        }
        //echo $strsql;
        $ds = $db->excute_query_return_array_list($strsql);
    }

    function GetLevelList(&$ds, &$db) {
        $ds = array();
        global $db_common_database;
        $strsql = " SELECT DISTINCT level FROM $db_common_database.fu_subject WHERE 1=1 ORDER BY level";
        $ds = $db->excute_query_return_array_list($strsql);
    }
    function GetLevelListPublic(&$ds, &$db) {
        $ds = array();
        global $db_common_database;
        $strsql = " SELECT DISTINCT level FROM $db_common_database.fu_subject WHERE 1=1 and is_public = 1 ORDER BY level";
        $ds = $db->excute_query_return_array_list($strsql);
    }
}

?>