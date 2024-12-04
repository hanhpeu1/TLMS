<?php

class attend_teacher
{

    //Buoc 1: Liet Ke Ten Bang va Khoa
    var $tbl_name = "attend_teacher";
    var $key = "id";
    var $isInsert = "1";
    var $id = null;
    // Mang Danh sach cac truong khong chua khoa tu tang
    var $fieldList
        = array(
            "id", "group_id", "group_name", "campus_id", "teacher_login", "teacher_name", "level", "date_observed", "lesson", "number_of_student", "academic_facilitator", "academic_supervisor", "homework_checking", "students_need_support", "teacher_proficiency_in_using", "class_flow", "teaching_material_feedback", "other_comments"
        );

    function attend_teacher($id = 0)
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
        $strsql       = " FROM attend_teacher WHERE 1=1 ";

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
            $strFields = "attend_teacher.*";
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
