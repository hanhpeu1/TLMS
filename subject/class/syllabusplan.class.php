<?php

class syllabusplan
{
    var $tbl_name = "t7_syllabus_plan";
    var $key = "id";
    var $isInsert = "1";
    var $id = null;
    var $syllabus_id = null;
    var $syllabus_name = null;
    var $subject_name = null;
    var $subject_id = null;
    var $subject_code = null;
    var $course_session = null;
    var $lecture_name = null;
    var $description = null;
    var $guide = null;
    var $campus_id = null;
    var $session_type = null;
    var $tutor_required = null;
    var $noi_dung = null;
    var $nv_sinh_vien = null;
    var $hoc_lieu_mon = null;
    var $nv_giang_vien = null;
    var $tai_lieu_tk = null;
    var $tu_hoc = null;
    var $tl_buoi_hoc = null;
    var $muc_tieu = null;
    var $unit = null;
    var $fieldList = array("syllabus_id", "syllabus_name", "subject_name", "subject_id", "subject_code", "course_session", "lecture_name", "unit", "description", "guide", "campus_id", "session_type", "tutor_required", "noi_dung", "nv_sinh_vien", "hoc_lieu_mon", "nv_giang_vien", "tai_lieu_tk", "tu_hoc", "tl_buoi_hoc", "muc_tieu");

    function save(&$db)
    {
        global $db_common_database;
        $tbl_name    = $db_common_database . "." . $this->tbl_name;
        $key         = $this->key;
        $strInsValue = "(";
        $strInsField = "(";
        $strUpdate   = "";

        $strSQL = "";
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = $this->$fieldName;
            $fieldValue = mysql_real_escape_string($fieldValue);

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
        $db->excute_non_query($strSQL);
        if ($this->isInsert) {
            $this->id = mysql_insert_id();
        }
    }

    function delete(&$db)
    {
        global $db_common_database;
        $tbl_name = $db_common_database . "." . $this->tbl_name;
        $key      = $this->key;
        $keyValue = $this->$key;
        $strsql   = "DELETE FROM $tbl_name WHERE `$key` = " . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
    }

    function Load(&$db)
    {
        global $db_common_database;
        $tbl_name = $db_common_database . "." . $this->tbl_name;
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
        global $db_common_database;
        $tbl_name = $db_common_database . "." . $this->tbl_name;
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

    function GetList($strFields = "*", $tbl_name = "t7_grade_syllabus", $Cretiria = "", $Cretiria_OR = "", $OrderBy = 'id', $NumOfItemsPerPage = 10, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number)
    {
        $aliasOfPages = 0;
        $ds           = array();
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
        $ds     = $db->excute_query_return_array_list($strsql);
    }

    function GetListbyWhere($getFields, $strWhere = '', $OrderBy = '', &$ds, &$db)
    {
        $ds = array();
        global $db_common_database;
        $tbl_name = $db_common_database . "." . $this->tbl_name;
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