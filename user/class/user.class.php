<?php

class user
{

    //Buoc 1: Liet Ke Ten Bang va Khoa
    var $tbl_name = "fu_user";
    var $key = "user_login";
    var $isInsert = "1";
    // Danh Sach cac truong
    var $user_login = null;
    var $user_pass = null;
    var $user_level = null;
    var $user_surname = null;
    var $user_middlename = null;
    var $user_givenname = null;
    var $user_code = null;
    var $user_DOB = null;
    var $user_email = null;
    var $user_address = null;
    var $user_telephone = null;
    var $campus_id = null;
    var $created_date = null;
    var $gender = null;
    var $nick_name = null;
    var $nationality = null;
    var $passport_no = null;
    var $qegree_qualification = null;
    var $major = null;
    var $type_of_contract = null;
    var $legal_documents = null;
    var $bank_account = null;
    var $individual_taxpayer = null;
    var $teaching_apability = null;
    var $available_teaching_days = null;

    // Mang Danh sach cac truong khong chua khoa tu tang
    var $fieldList
        = array(
            "user_login", "staff_type", "user_pass", "user_level", "user_surname", "user_middlename", "user_givenname", "user_code", "user_DOB", "user_email", "user_address", "gender", 'user_image', 'user_telephone',
            "is_delete", "nick_name", "nationality", "passport_no", "qegree_qualification", "major", "type_of_contract", "legal_documents",  "teaching_apability", "available_teaching_days",
            "type_of_teaching_contract", "start_of_work", "teaching_certificate", "campus_in_charge","ma_nguoi_dung"
        );

    function user($user_login = 0)
    {
        $this->user_login = $user_login;
    }

    function save(&$db)
    {
        $tbl_name    = $this->tbl_name;
        $key         = $this->key;
        $strInsValue = "(";
        $strInsField = "(";
        $strUpdate   = "";
        $strSQL      = "";
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = mysql_real_escape_string($this->$fieldName);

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
            $loginID = $this->user_login;
            $strSQL  = "Update $tbl_name set $strUpdate WHERE `$key`='$loginID'";
        } else {
            $strSQL = "INSERT INTO $tbl_name $strInsField values $strInsValue";
        }

        $db->excute_non_query($strSQL);
    }

    function save_user_staff(&$db)
    {
        $tbl_name    = $this->tbl_name;
        $strInsValue = "(";
        $strInsField = "(";
        $onDuplicate = " ON DUPLICATE KEY UPDATE ";
        for ($i = 0, $n = count($this->fieldList); $i < $n; $i++) {
            $fieldName  = $this->fieldList[$i];
            $fieldValue = mysql_real_escape_string($this->$fieldName);

            if ($i == $n - 1) {
                $strInsField .= $fieldName . ")";
                $strInsValue .= "'$fieldValue')";
                if (!in_array($fieldName, array("user_login"))) {
                    $onDuplicate .= "$fieldName='$fieldValue'";
                }

                break;
            }

            $strInsField .= $fieldName . ",";
            $strInsValue .= "'$fieldValue',";

            if (!in_array($fieldName, array("user_login"))) {
                $onDuplicate .= "$fieldName='$fieldValue',";
            }
        }

        $strSQL = "INSERT INTO $tbl_name $strInsField values $strInsValue  $onDuplicate";
        $db->excute_non_query($strSQL);
    }

    function Delete(&$db)
    {
        $tbl_name = $this->tbl_name;
        $key      = $this->key;
        $keyValue = $this->$key;
        $strsql   = "DELETE FROM $tbl_name WHERE `$key` = " . $db->Quote($keyValue);
        return $db->excute_non_query($strsql);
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

    function GetList($strFields = "*", $tbl_name = "fu_user", $Cretiria = "", $Cretiria_OR = "", $OrderBy = '', $NumOfItemsPerPage = 0, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number, $user_type = null)
    {
        $ds = array();

        $strsql = " FROM $tbl_name WHERE 1=1 ";
//        if (!empty($user_type)) {
//            $strsql = " FROM $tbl_name WHERE 1=1 and (is_delete != 1 and is_delete != 2 ) ";
//        }
        if (is_array($Cretiria)) {
            for ($i = 0, $n = count($Cretiria); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;

                if (($FieldValue !== null) && ($FieldValue !== "") && ($FieldValue !== "null")) {
                    if (($Type == '') || ($Type == 'eq'))
                        $strsql .= " AND  `$Fieldtitle`  = $FieldValue ";
                    if ($Type == "gt")
                        $strsql .= " AND  `$Fieldtitle`  >= $FieldValue ";
                    if ($Type == "lt")
                        $strsql .= " AND  `$Fieldtitle`  <= $FieldValue ";
                    if ($Type == "like")
                        $strsql .= " AND  `$Fieldtitle`  like '%$FieldValue%' ";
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
            $strsql_OR = " ";
            for ($i = 0, $n = count($Cretiria_OR); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria_OR[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;
                $FieldValue   = ($FieldValue);
                if ((($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null"))) {
                    if ($i > 0 && !empty(trim($strsql_OR)))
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
            if (!empty(trim($strsql_OR)))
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

    function GetListDeactive($strFields = "*", $tbl_name = "fu_user", $Cretiria = "", $Cretiria_OR = "", $OrderBy = '', $NumOfItemsPerPage = 0, $PageNo = 0, &$NumberOfPages, &$ds, &$db, &$total_number)
    {
        $ds = array();

        $strsql = " FROM $tbl_name WHERE 1=1 and (is_delete = 1)";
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
                        $strsql .= " AND  `$Fieldtitle`  like '%$FieldValue%' ";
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
            $strsql_OR = " ";
            for ($i = 0, $n = count($Cretiria_OR); $i < $n; $i++) {
                $obj_Cretiria = &$Cretiria_OR[$i];
                $Type         = $obj_Cretiria->Type;
                $Fieldtitle   = $obj_Cretiria->FieldName;
                $FieldValue   = $obj_Cretiria->FieldValue;
                $FieldValue   = ($FieldValue);
                if ((($FieldValue != null) && ($FieldValue != "") && ($FieldValue != "null"))) {
                    if ($i > 0 && !empty(trim($strsql_OR)))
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
            if (!empty(trim($strsql_OR)))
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
        $ds       = array();
        $tbl_name = $this->tbl_name;
        $strsql   = " SELECT $getFields FROM $tbl_name WHERE (is_delete != 1 and is_delete != 2 ) ";
        if ($strWhere != '') {
            $strsql .= " AND $strWhere";
        }


        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy";
        }

        $ds = $db->excute_query_return_array_list($strsql);
    }

    function GetListbyWhereAllDelete($getFields, $strWhere = '', $OrderBy = '', &$ds, &$db)
    {
        $ds       = array();
        $tbl_name = $this->tbl_name;
        $strsql   = " SELECT $getFields FROM $tbl_name WHERE  1=1 ";
        if ($strWhere != '') {
            $strsql .= " and $strWhere";
        }


        if ($OrderBy != '') {
            $strsql .= " ORDER BY $OrderBy";
        }

//        echo $strsql;
        $ds = $db->excute_query_return_array_list($strsql);
    }

}

?>
