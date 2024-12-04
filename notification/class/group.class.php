<?php

class group
{

    //Buoc 1: Liet Ke Ten Bang va Khoa
    var $tbl_name = "fu_group";
    var $key = "id";
    var $isInsert = "1";
    var $lastmodifier_login = null;
    var $id = null;
    var $type = null;
    var $body_id = null;
    var $group_name = null;
    var $psubject_id = null;
    var $psubject_name = null;
    var $pterm_id = null;
    var $pterm_name = null;
    var $psubject_code = null;
    var $start_date = null;
    var $end_date = null;
    var $syllabus_id = null;
    var $attendance_required = null;
    var $number_student = null;
    var $finished = null;
    var $is_lock = null;
    var $lock_type = null;
    var $lock_deadline = null;
    var $grade_lock_list = null;
    var $approved = null;
    var $approved_grade_list;
    var $is_started = null;
    var $availability = null;
    var $campus_id = null;
    var $group_created = null;
    // Mang Danh sach cac truong khong chua khoa tu tang
    var $fieldList = array("lastmodifier_login", "id", "campus_id", "type", "body_id", "group_name", "psubject_name", "pterm_name", "psubject_code", "start_date", "end_date", "syllabus_id", "attendance_required", "number_student", "finished", "is_lock", "lock_type", "lock_deadline", "grade_lock_list", "approved", "approved_grade_list", "psubject_id", "pterm_id", "is_started", "availability", "group_created");

    function group($id = 0)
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
            //$loginID=$this->user_login;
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
        $strsql = "delete from fu_group_member where groupid=" . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
        $strsql = "delete from fu_activity where id in (select fu_activity_groups.activity_id from fu_activity_groups  where fu_activity_groups.groupid=" . $db->Quote($keyValue) . ")";
        $db->excute_non_query($strsql);
        $strsql = "delete from fu_activity where groupid=" . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
        $strsql = "delete from fu_activity_groups where groupid=" . $db->Quote($keyValue);
        $db->excute_non_query($strsql);
        $strsql = "delete from fu_group_teacher where groupid=" . $db->Quote($keyValue);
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
        $strsql   = "SELECT * FROM $fu_group WHERE $strwhere LIMIT 1";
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
        $strsql       = " FROM fu_group WHERE 1=1 ";

        $teacher = $_REQUEST["teacher"];
        if (!empty($teacher)) {
            $strsql = " FROM fu_group , fu_group_teacher  WHERE fu_group.id = fu_group_teacher.groupid and fu_group_teacher.teacher_login = '$teacher' ";
        }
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
            $strFields = "fu_group.*";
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

    function GetGroupList($strWhere, &$ds, &$db)
    {
        $ds     = array();
        $strsql = " SELECT * FROM fu_group WHERE 1=1 AND $strWhere";
        $ds     = $db->excute_query_return_array_list($strsql);
    }

    static function UpdateCache(&$database, $id)
    {
        $sql = "INSERT INTO t7_course_result (syllabus_id,course_id, groupid, student_login,val, term_id,pterm_name,subject_id,pgroup_name) select t3.syllabus_id,t1.body_id,t1.id, t2.member_login,0,t3.term_id,t3.pterm_name,t3.subject_id,t1.group_name from fu_group t1,fu_group_member t2,fu_course t3 where t1.id=t2.groupid and t1.id='$id' and t1.type=1 and t1.body_id=t3.id on duplicate key update t7_course_result.source=1, t7_course_result.subject_id=t3.subject_id, t7_course_result.term_id=t3.term_id,t7_course_result.pgroup_name=t1.group_name,t7_course_result.syllabus_id=t3.syllabus_id ";
        $database->excute_non_query($sql);
    }

    static function RemoveCache(&$database, $id)
    {
        $sql = "update t7_course_result set temp=10 where groupid='$id'";
        $database->excute_non_query($sql);
        $sql = "update t7_course_result a, fu_group_member b set a.temp=1 where a.groupid=b.groupid and b.member_login=a.student_login and a.groupid='$id'";
        $database->excute_non_query($sql);
        $sql = "delete from t7_course_result where groupid='$id' and temp=10";
        $database->excute_non_query($sql);
    }

    static function UpdateMemberFeeCode(&$database, $id)
    {
        $sql = "update fu_group a, fu_subject b set a.skill_code=b.skill_code where a.type=1 and a.psubject_id=b.id and a.id='$id'";
        //echo $sql;//exit;
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a, fu_group b set a.subject_id=b.psubject_id, a.skill_code=b.skill_code, a.term_id=b.pterm_id where a.groupid='$id' and a.groupid=b.id";
        $database->excute_non_query($sql);
        //exit;
        $sql = "update fu_group_member a, fu_user b set a.curriculum_id=b.curriculum_id where a.groupid='$id' and a.member_login=b.user_login ";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a, dra_student_subject b set a.period_id=b.period_id where a.groupid='$id' and a.skill_code=b.skill_code and  b.curriculum_id=b.curriculum_id";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a,dra_student_subject b set a.attend_time=b.no_attemp where a.member_login=b.student_login and a.skill_code=b.skill_code and b.last_course_status>=1 and b.is_start=1 and a.groupid='$id'";
        $database->excute_non_query($sql);
        //$sql="update fu_group_member a, fu_subject b set a.skill_code=b.skill_code where a.subject_id=b"
        $sql = "update fu_group_member set fee_code= concat(skill_code,'_',attend_time) where groupid='$id'";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member set fee_status=0 where groupid='$id'";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a, dra_student_fee b set a.fee_status=1 where a.fee_code=b.fee_code and a.member_login=b.student_login and a.groupid='$id' and b.fee_status=1";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a , fu_term b set a.fee_due_date=DATE_ADD(b.startday, INTERVAL -7 DAY) where a.term_id=b.id ";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a, dra_student_fee b set a.period_fee_status=b.fee_status where a.member_login=b.student_login and a.period_id=b.object_id_l1 and b.fee_type='HK' and b.fee_status=1 and a.groupid='$id'";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member set fee_status=1 where attend_time=0 and period_fee_status=1";
        $database->excute_non_query($sql);
    }

    static function UpdateOneMemberFeeCode(&$database, $member_login)
    {

        $sql = "update fu_group_member a, dra_student_fee b set a.fee_status=1 where a.fee_code=b.fee_code and a.member_login=b.student_login  and b.fee_status=1 and  a.member_login='$member_login'";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a , fu_term b set a.fee_due_date=DATE_ADD(b.startday, INTERVAL -7 DAY) where a.term_id=b.id ";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a, dra_student_fee b set a.period_fee_status=b.fee_status where a.member_login=b.student_login and a.period_id=b.object_id_l1 and b.fee_type='HK' and b.fee_status=1 and a.member_login='$member_login'";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member set fee_status=1 where attend_time=0 and period_fee_status=1";
        $database->excute_non_query($sql);
    }

    static function UpdateFeeCode(&$database, $id)
    {
        $sql = "update t7_course_result a, fu_subject b set a.skill_code=b.skill_code where a.subject_id=b.id";
        $database->excute_non_query($sql);
        $sql = "update fu_group a, fu_subject b set a.skill_code=b.skill_code where a.psubject_code=b.subject_code and a.id='$id'";
        $database->excute_non_query($sql);

        $sql = "update fu_group_member a, fu_group b set a.skill_code=b.skill_code where a.groupid=b.id and a.groupid='$id'";
        $database->excute_non_query($sql);
        //$sql="select skill_code from fu_group where id='$id'";
        //$skill_code=$database->execute_query_get_one_result($sql);

        $sql = "update fu_group_member a, dra_period_subject b set a.period_id=b.period_id where a.skill_code=b.skill_code";
        $database->excute_non_query($sql);
        $sql = "select * from fu_group_member where groupid='$id'";
        $ds  = $database->excute_query_return_array_list($sql);
        for ($i = 0; $i < count($ds); $i++) {
            $obj           = &$ds[$i];
            $student_login = $obj->member_login;
            $skill_code    = $obj->skill_code;
            $sql           = "select count(groupid) as dem from t7_course_result where student_login='$student_login' and groupid!='$id' and skill_code='$skill_code'";
            $total         = $database->excute_query_get_one_result($sql);
            $new_fee_code  = $skill_code . "_" . $total;
            $sql           = "update fu_group_member set fee_code='$new_fee_code', attend_time='$total' where member_login='$student_login' and groupid='$id'";
            $database->excute_non_query($sql);
        }
        $sql = "update fu_group_member set a.fee_status=0 where groupid='$id'";
        $database->excute_non_query($sql);
        $sql = "update fu_group_member a, dra_student_fee b set a.fee_status=1 where a.fee_code=b.fee_code and a.member_login=b.student_login and a.groupid='$id' and b.fee_status=1";
        $database->excute_non_query($sql);
        //$sql="Update fu_group_member a, select count(groupid) as dem, student_login, skill_code from t7_course_result where groupid <>'$id' and skill_code";
    }
}

?>
