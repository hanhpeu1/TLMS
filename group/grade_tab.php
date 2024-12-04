<?php
include "resource.inc";
include "../grade/class/grade.class.php";
include "../log/class/log.class.php";
$aut = getAuthorised();
$id = get_form_var('id', 'int');
$time = date('Y-m-d H:i:s');
//require("../grade/check_ip.php");
$comment = get_form_var('comment', 'int');
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);

function echo_status($k) {
    if ($k == 0)
        return "<font color=red>Not Passed</font>";
    if ($k == -1)
        return "<font color=red>Attendance failed</font>";
    if ($k == 1)
        return "<font color=green>Passed</font>";
}

$teach = ((sql_query1("select count(*) from fu_activity_leaders L, fu_activity_groups A, fu_activity AC 
	 where L.activity_id=A.activity_id and AC.id=A.activity_id and AC.course_slot<150 and A.groupid=$id and L.leader_login='" . strtolower($aut[1]) . "'") > 0) ? 1 : 0);

$res = sql_query("SELECT U.user_login as login, U.user_code as code, U.user_surname as surname, U.user_middlename as middlename, U.user_givenname as givenname
FROM fu_group_member M, fu_user U
WHERE M.member_login = U.user_login
AND M.groupid =$id
ORDER BY code");
for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
    $student[$i] = $row;
}
$str_sql = "SELECT body_id from fu_group where id='$id' and type=1";
$course_id = $database->excute_query_get_one_result($str_sql);
if ($_POST['SaveLock']) {
    $lock_id = $_POST['lock_ids'];
    $hide_id = $_POST['hide_ids'];
    $str_lock = "";
    $str_hide = "";
    for ($i = 0; $i < count($lock_id); $i++) {
        if ($i == 0)
            $str_lock .= $lock_id[$i];
        else
            $str_lock .= "," . $lock_id[$i];
    }

    for ($i = 0; $i < count($hide_id); $i++) {
        if ($i == 0)
            $str_hide .= $hide_id[$i];
        else
            $str_hide .= "," . $hide_id[$i];
    }
    if ($_POST['lock_all_course']) {
        $str_sql = "UPDATE fu_group set grade_lock_list='$str_lock', grade_hide_list='$str_hide' where body_id='$course_id' and type=1";
    } else {
        $str_sql = "UPDATE fu_group set grade_lock_list='$str_lock', grade_hide_list='$str_hide' where id='$id'";
    }
    $database->excute_non_query($str_sql);
}

$str_sql = "SELECT * from fu_group where id='$id'";
$ds_group = $database->excute_query_return_array_list($str_sql);
$syllabus_id = $ds_group[0]->syllabus_id;
$lock_list = $ds_group[0]->grade_lock_list;
$hide_list = $ds_group[0]->grade_hide_list;
$arr_lock = explode(',', $lock_list);
$arr_hide = explode(',', $hide_list);
$lock_list = array();
$hide_list = array();
for ($i = 0; $i < count($arr_lock); $i++) {
    $lock_list[$arr_lock[$i]] = 1;
}
for ($i = 0; $i < count($arr_hide); $i++) {
    $hide_list[$arr_hide[$i]] = 1;
}




$sql_grade = "select *,t7_grade.id as grade_id, t7_grade_group.weight as gweight, t7_grade.weight as weight  from t7_grade_group, t7_grade where t7_grade_group.id=t7_grade.grade_group_id and t7_grade_group.syllabus_id='$syllabus_id' order by t7_grade_group.id,t7_grade.id";
$ds_grade = $database->excute_query_return_array_list($sql_grade);
$t = 0;
$k = 0;
$grade_arr_label = array();
$grade_is_final = array();
for ($i = 0; $i < count($ds_grade); $i++) {
    $obj = &$ds_grade[$i];
    $this_label = $obj->grade_group_name;

    if ($k == 0) {
        if ($group_label[$k - 1] != $this_label) {
            $k = $k + 1;
        }
        $group_label[$k - 1] = $obj->grade_group_name;
        $group_weight[$k - 1] = $obj->gweight;
    }


    if ($group_label[$k - 1] != $this_label) {
        $k = $k + 1;

        $group_label[$k - 1] = $this_label;
        $group_weight[$k - 1] = $obj->gweight;
        $t = 0;
    }


    $group_label_detail[$k - 1][$t] = (object) array("name" => $obj->grade_name, "id" => $obj->grade_id, "weight" => $obj->weight);
    ;
    $t = $t + 1;
    $grade_arr_label[$obj->grade_id] = $obj->grade_name;
    $grade_is_final[$obj->grade_id] = $obj->is_final_exam;
}

$style = array();

if ($_POST['Save']) {
    $diem_chitiet_old = array();
    $sql = "Select * from t7_course_grade where groupid='$id'";
    $ds_course_grade_old = $database->excute_query_return_array_list($sql);
    for ($k = 0; $k < count($ds_course_grade_old); $k++) {
        $obj_diem_chi_tiet = &$ds_course_grade_old[$k];
        $diem_chitiet_old[$obj_diem_chi_tiet->login][$obj_diem_chi_tiet->grade_id] = $obj_diem_chi_tiet->val;
    }

    $student_arr = $_POST['students'];
    $grade_arr = $_POST['grades'];
    $gen_result = 0;
    for ($i = 0; $i < count($grade_arr); $i++) {

        $this_grade_id = $grade_arr[$i];
        for ($k = 0; $k < count($student_arr); $k++) {
            $this_student_login = $student_arr[$k];
            $control = $id . "_" . $this_student_login . "_" . $this_grade_id;
            if ($_POST[$control] === null || $_POST[$control] === NULL)
                continue;
            if ($_POST[$control] === null || $_POST[$control] === NULL)
                continue;

            if (empty($_POST[$control]) && $_POST[$control] !== "0") {

                $sql_delete = "Delete from t7_course_grade where grade_id='$this_grade_id' and groupid='$id' and login='$this_student_login'";
                $database->excute_non_query($sql_delete);
                if ($diem_chitiet_old[$this_student_login][$this_grade_id]) {
                    $style[$this_student_login][$this_grade_id] = "<font color='RED'>DELETED!" . mysql_affected_rows($database->_connection) . "</font>";
                    log::log_this("group", $aut[1], "delete", "DELETE grade $grade_name  student $this_student_login with old value: $val", $id, "grade", $this_student_login, "0", $database);
                }
            } else {

                $val = $_POST[$control];
                $comment = "";
                $grade_arr_in = "";
                if (strpos($val, ":")) {
                    $grade_arr_in = explode(":", $val);
                    $val = $grade_arr_in[0];
                    $comment = $grade_arr_in[1];

                    echo $val . "<br>" . $comment;
                }

                if ($val >= 0 && $val <= 10 && is_numeric($val)) {
                    $sql_insert = "INSERT INTO t7_course_grade (grade_id,groupid,login,val,comment,creator_login,create_time)" .
                            "VALUES (" . $this_grade_id . ",$id,'" . $this_student_login . "',$val,'$comment','" . strtolower($aut[1]) . "','$time')" .
                            "ON DUPLICATE KEY UPDATE val=$val,comment='$comment',modifier_login='" . strtolower($aut[1]) . "', lastmodified_time = '$time'";

                    if ($diem_chitiet_old[$this_student_login][$this_grade_id] != $_POST[$control]) {
                        // echo $sql_insert;
                        $database->excute_non_query($sql_insert);
                        $style[$this_student_login][$this_grade_id] = "<font color='blue'>updated!" . mysql_affected_rows($database->_connection) . "</font>";
                        $grade_name = $grade_arr_label[$this_grade_id];
                        log::log_this("group", $aut[1], "insert,update", "insert or update grade $grade_name for student $this_student_login with value: $val", $id, "grade", $this_student_login, "0", $database);
                    }
                } else {
                    $msg .= "<br>Student $this_student_login has invalid grade $grade_arr_label[$this_grade_id] ";
                    $style[$this_student_login][$this_grade_id] = "<font color='red'>invalid!</font>";
                }
            }
        }
    }

    grade::UpdateGrade($database, 5, $id);
}

print_blank_header();
?>

<head>
    <link rel='StyleSheet' href='../core/fu.css' type='text/css'>
    <link rel='StyleSheet' href='../css/style.css' type='text/css'>
    <meta http-equiv="Content-type" value="text/html; charset=UTF-8" />
    <script type="text/javascript">
        function checkAll(field)
        {
            for (i = 0; i < field.length; i++)
                if (field[i].name == 'check_ids[]')
                    field[i].checked = true;
        }

        function CheckAll(fmobj) {

            for (var i = 0; i < fmobj.elements.length; i++) {

                var e = fmobj.elements[i];

                if ((e.name != 'check_all') && (e.type == 'checkbox') && (e.name == 'lock_ids[]')) {

                    e.checked = fmobj.check_all.checked;

                }

            }

        }
        //  End -->
    </script>
</head>

<div id="grade_list">
    <center>
        <div class="<?php echo $msg == "" ? "" : "notification_message" ?>">
            <?php echo $msg;
            $msg = ""
            ?>
        </div>
    </center>
    <form method='post' name="look" action='grade_tab.php?id=<?php echo $id ?>&campus=<?php echo $campus_id ?>&term=<?php echo $term_id ?>&department=<?php echo $department_id ?>&course=<?php echo $course_id ?>&show=<?php echo $show0 ?>&comment=<?php echo $comment ?>'>
        <table class='sortable' id='id' border="0"  >

            <tr>
                <th width="90px"><?php echo _("DS khóa"); ?> <br> <input type="checkbox" name="lock_all_course" value="1"> <?php echo _("Tất cả các lớp"); ?><br> <input type="checkbox" name="check_all" value="1" onclick="CheckAll(this.form)"> <?php echo _("Tất cả") ?></th>
                <?php
                $check = 0;
                for ($i = 0; $i < count($ds_grade); $i++) {
                    $obj = &$ds_grade[$i];

                    if ($lock_list[$obj->grade_id] == 1) {
                        $check = "checked";
                    } else {
                        $check = "";
                    }
                    ?>
                    <td>
                    <?php echo $obj->grade_name ?>:  <input <?php echo $check ?> type="checkbox" name="lock_ids[]" value="<?php echo $obj->grade_id ?>"  /> </td>
                    <?php
                }
                ?>

            </tr>
            <tr>
                <th><?php echo _("DS ẩn"); ?></th>
                <?php
                for ($i = 0; $i < count($ds_grade); $i++) {
                    $obj = &$ds_grade[$i];
                    $checked = "";
                    if ($hide_list[$obj->id] == 1) {
                        $checked = "checked";
                    }
                    ?>
                    <td>    <?php echo $obj->grade_name ?>:  <input type="checkbox" name="hide_ids[]" value="<?php echo $obj->grade_id ?>" <?php echo $checked ?>/> </td>

                    <?php
                }
                ?>

            </tr>
            <tr>
                <td>
                    <?php
                    if (checkPermission("grade_lock_unlock")) {
                        ?>
                        <input type="submit" value="<?php echo _("Lưu") ?>" name="SaveLock" >
                        <?php
                    }
                    ?>
                </td>
                <td>
                    <a target="_parent" href="../grade/import.php?id=<?php echo $id ?>"><?php echo _("Nhập từ CSV"); ?></a>
                </td>
            </tr>
        </table>
    </form>

    <form method='post' action='grade_tab.php?id=<?php echo $id ?>&campus=<?php echo $campus_id ?>&term=<?php echo $term_id ?>&department=<?php echo $department_id ?>&course=<?php echo $course_id ?>&show=<?php echo $show0 ?>&comment=<?php echo $comment ?>'>


        <table class='sortable' id='id' style="font-size: 11px!important">

            <thead><tr>
                    <th rowspan='2' width="10%"><?php echo _("Mã") ?></th><th th rowspan='2' width="20%"><?php echo _("Tên") ?></th>
                    <?php
                    $sql = "select grade_group_name,grade_group_id, sum(grade_weight*val)/max(grade_group_weight) as group_value, login from t7_course_grade where groupid='$id' group by  grade_group_name,grade_group_id, login";
                    $ds_group = $database->excute_query_return_array_list($sql);

                    $sql = "Select * from t7_course_grade where groupid='$id'";

                    $ds_course_grade = $database->excute_query_return_array_list($sql);
                    $sql = "Select * from t7_course_result where groupid='$id'";
                    $ds_result = $database->excute_query_return_array_list($sql);
                    for ($k = 0; $k < count($ds_result); $k++) {
                        $obj_sv = &$ds_result[$k];
                        $tong_ket[$obj_sv->student_login] = (object) array("grade" => $obj_sv->grade, "val" => $obj_sv->val);
                    }


                    $comment_arr = array();

                    for ($k = 0; $k < count($ds_course_grade); $k++) {
                        $obj_diem_chi_tiet = &$ds_course_grade[$k];
                        $diem_chitiet[$obj_diem_chi_tiet->login][$obj_diem_chi_tiet->grade_id] = $obj_diem_chi_tiet->val;
                        $comment_arr[$obj_diem_chi_tiet->login][$obj_diem_chi_tiet->grade_id] = $obj_diem_chi_tiet->comment;
                    }





                    for ($i = 0; $i < count($group_label); $i++) {
                        ?>
                        <th colspan="<?php echo count($group_label_detail[$i]) ?>"><?php echo $group_label[$i] ?><br>(<?php echo $group_weight[$i] ?>%)

                        </th>
<?php } ?>

                    <th rowspan='2' width="5%"><?php echo _("Tổng") ?></th><th rowspan='2' width="10%"><?php echo _("Trạng thái") ?></th></tr>
                <tr>
                    <?php
                    for ($i = 0; $i < count($group_label); $i++) {
                        for ($j = 0; $j < count($group_label_detail[$i]); $j++) {
                            $obj_grade_detail = &$group_label_detail[$i][$j];
                            $this_id = $obj_grade_detail->id;
                            echo "<input type='hidden' name='grades[]' value='$this_id'>";
                            ?>
                            <th width="30px"><?php echo $obj_grade_detail->name ?><br>(<?php echo $obj_grade_detail->weight ?>%)</th>
                            <?php
                        }
                    }
                    ?>

                </tr>
            </thead>
            <input type='hidden' name='tick' value='1'/><tbody>
                <?php
                for ($i = 0; $student[$i]; $i++) {
                    ?>  <input type="hidden" name="students[]" value="<?php echo $student[$i]['login'] ?>">
                <tr>
                    <td><a href='../user/view.php?login=<?php echo $student[$i]['login'] ?>'><?php echo $student[$i]['code'] ?></a></td>
                    <td><a target="_parent" href='../index_student.php?login=<?php echo $student[$i]['login'] ?>'>
                    <?php echo htmlspecialchars($student[$i]['surname']) . " " . htmlspecialchars($student[$i]['middlename']) . " " . htmlspecialchars($student[$i]['givenname']); ?>
                        </a></td>
                    <?php
                    for ($t = 0; $t < count($group_label); $t++) {
                        for ($h = 0; $h < count($group_label_detail[$t]); $h++) {
                            $tmp_obj = &$group_label_detail[$t][$h];
                            $this_id = $tmp_obj->id;

                            $value = $diem_chitiet[$student[$i]['login']][$tmp_obj->id];

                            $control_name = $id . "_" . $student[$i]['login'] . "_" . $tmp_obj->id;
                            if (!$value)
                                $value = $_POST[$control_name];
                            echo "<td>";
                            $edit = 'edit';
                            if ($lock_list[$tmp_obj->id] == 1)
                                $edit = 'view';
                            if ($hide_list[$tmp_obj->id] == 1) {
                                $value = "--";
                                $edit = 'view';
                            }
                            if ($grade_is_final[$tmp_obj->id] == 1 && $aut[0] == 2) {
                                $edit = 'view';
                            }
                            baseHTMLcontrol::genInputTextbox("$control_name", $value, 'style="width:30px"', '', $edit);
                            echo $style[$student[$i]['login']][$tmp_obj->id] . "<br>";
                            echo $comment_arr[$student[$i]['login']][$tmp_obj->id];
                            echo "</td>";
                        }
                    }
                    ?>

                    <?php
                    $category_id = $grade[0]['category_id'];
                    for ($j = 0; $grade[$j]; $j++) {
                        if ($category_id != $grade[$j]['category_id']) {
                            if (!($show[$k] == 1)) {
                                echo "<td>" . (($category[$category_id][1] > 0) ? round($t / ($category[$category_id][1]) + 0.00001, 1) : "-") . "</td>";
                                $y += 1;
                                $tt = (($category[$category_id][1] > 0) ? round($t / ($category[$category_id][1]) + 0.00001, 1) : 0);
                                $ave[$y] += $tt;
                                if ($tt >= 5)
                                    $ge5[$y] += 1;
                                if ($tt >= 4)
                                    $ge4[$y] += 1;
                                if ($tt > 0)
                                    $tot[$y] += 1;
                            }
                            $k += 1;
                            $category_id = $grade[$j]['category_id'];
                            $t = 0;
                        }
                        if ($show[$k] == 1) { // category $k is shown
                            echo "<td>" . ($up[$i][$j] ? "<font color='green'>Updated!</font><br>" : "");
                            if ((($teach == 1 and $grade[$j]['type'] == 1) or checkPermission("grade_save") or ( $teach == 1 and checkPermission("grade_save"))) and ( $grade[$j]['lock'] == 0)) {
                                echo "<input size='3' name='val_" . $grade[$j]['id'] . "_" . $student[$i]['login']
                                . "' value='" . (($store[$student[$i]['login']][$grade[$j]['id']][0] < 0) ? $store[$student[$i]['login']][$grade[$j]['id']][0] + 11 : $store[$student[$i]['login']][$grade[$j]['id']][0]) . "'" . (($store[$student[$i]['login']][$grade[$j]['id']][0] < 0) ? " STYLE='color:grey; font-style: italic'" : "") . "><br/>"
                                . (($comment == 1) ? "<input size='3' name='comment_" . $grade[$j]['id'] . "_" . $student[$i]['login'] . "' value='" . $store[$student[$i]['login']][$grade[$j]['id']][1] . "'>" : $store[$student[$i]['login']][$grade[$j]['id']][1]);
                            } else {
                                echo (($store[$student[$i]['login']][$grade[$j]['id']][0] < 0) ?
                                        ((checkPermission("grade_save")) ? "<font color='grey'><i>" . ($store[$student[$i]['login']][$grade[$j]['id']][0] + 11) . "<br/>" . $store[$student[$i]['login']][$grade[$j]['id']][1] . "</i></font>" : "") : $store[$student[$i]['login']][$grade[$j]['id']][0] . "<br/>" . $store[$student[$i]['login']][$grade[$j]['id']][1]);
                            }
                            echo "</td>";

                            if (isset($store[$student[$i]['login']][$grade[$j]['id']][0]) and ( $store[$student[$i]['login']][$grade[$j]['id']][0] >= 0))
                                $tot[$y] += 1;
                        }
                        else {
                            $t += (($store[$student[$i]['login']][$grade[$j]['id']][0] < 0) ? 0 : $store[$student[$i]['login']][$grade[$j]['id']][0]) * $grade[$j]['weight'];
                        }
                    }
                    if (!($show[$k] == 1)) {
                        echo "<td>" . $tong_ket[$student[$i]['login']]->grade . "</td>";
                    }


                    echo "<td>" . echo_status($tong_ket[$student[$i]['login']]->val) . "</td>";


                    echo "</tr>";
                }
                echo "</tbody><tfoot>
	<tr><td colspan='3'>" . _("Trung bình") . " (" . _("Tổng") . " $i " . _("sinh viên") . ")</td>";
                $str5 = "<tr><td colspan='3'>Equal or above 5</td>";
                $str4 = "<tr><td colspan='3'>Equal or above 4</td>";

                echo "<td>" . $ave[$y] . "</td><td>" . ($total ? round($pass * 100 / $total, 1) . " % passed ($pass/$total)" : "-") . "</td><td></td></tr></tfoot></table>\n"
                . (($teach == 1 or checkPermission("grade_save")) ? "<p><center></center></p>" : "")
                . "<div width=100% style='text-align:center'>";
                if (($teach == 1 or checkPermission("grade_save"))) {
                    echo "<input type='submit' name='Save' value='" . _("Lưu") . "'/>";
                }
                echo "</div></form><a name='1'><p>";
                echo "</div>";
                /* if($aut[1] = 'lindx')
                  {
                  echo "AAAADD";
                  } */
                print_blank_footer();
                ?>
            <script type="text/javascript">
                self.parent.document.getElementById("tabpanel").height = document.getElementById("grade_list").offsetHeight + 20;
                self.parent.document.getElementById("tabpanel").scrolling = "no";
            </script>