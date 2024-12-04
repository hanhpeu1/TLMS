<?php

require_once "../core/grab_globals.inc.php";
include "../core/config.inc.php";
include "../core/dbsys.inc";
include "../core/functions.inc";
include "../core/fu_auth.inc";
include "../core/dbmodule.php";
include "../log/class/log.class.php";
$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
include "../optimization/database_refine_cached_field.php";
//echo "abc";

$aut = getAuthorised();
print_header(array($title_scots, 'Điểm danh', 'Điểm danh'), "", $aut[1]);
$today = date("Y-m-d");
$time = date('Y-m-d H:i:s');
?>
    <style type="text/css">
        .clocktime {
            font-size: 25px;
            font-weight: bold;
            font-family: Courier;
        }

        div#clock {
            position: fixed;
            bottom: 5px;
            right: 5px;
        }
    </style>
    <script type="text/javascript" src="../core/jquery_core/jquery-1.6.2.min.js"></script>
    <script type="text/javascript" src="../lib/jqClock/jqClock.min.js"></script>
    <script type="text/javascript">
        $(function () {
            $.ajax({
                url: "../time.php",
                cache: false
            }).done(function (html) {
                $("div#clock").clock({"calendar": "false", "timestamp": html});
            });
        });
    </script>
    <div id='clock' style="color: red;"></div>
<?php

$attendance_time_limit_for_distance_teacher = "P7D";
if ($aut[0] == 2 or $aut[0] == 11 or $aut[0] == 1) {
    $id = get_form_var('id', 'int');
    if ($_POST['id']) {
        $id = $_POST['id'];
    }
    if (isset($id) and is_numeric($id)) {

        $res = sql_query("select A.course_slot as course_slot, A.day as day, A.leader_login as leader_login, A.done as done, A.groupid as groupid, A.group_name as group_name, A.slot as slot, A.room_name as room_name,A.psubject_code as subject_code,  A.psubject_name as subject_name, A.course_id as course_id, SL.slot_start as slot_start, SL.slot_end as slot_end, A.description as slot_description 
	from  fu_activity A,  fu_area AR,fu_slot SL
	where A.id=$id and A.slot=SL.slot_id
	group by A.groupid");
        $groupid = 0;
        if (sql_count($res) > 0) {
            $str = "";
            for ($i = 0; ($rr = sql_row_keyed($res, $i)); $i++) {
                if ($i == 0)
                    $row = $rr;
                $stgr[$rr['groupid']] = $rr['group_name'];
                $str .= "," . $rr['groupid'];
                $groupid = $rr['groupid'];
            }
            $str = substr($str, 1);
            // to see the students
            if (strtolower($row['leader_login']) == strtolower($aut[1]) || $aut[0] == 1) { // only for first leader of the activity
                if ($row['day'] == $today || $aut[0] == 11 || $aut[0] == 1) { // allow teacher to change the attendance within the day
                    // if($row['slot_start']<=date("H:i:s") && $row['slot_end']>=date("H:i:s",time()-1800))
                    // echo date("H:i:s",$row['slot_start']); echo $row['slot_start']+10;
                    // echo date("H:i:s",time()-10); echo time(); echo "<br>"; echo date("H:i:s",time()); echo date("H:i:s");
                    // Tính toán giới hạn bắt đầu và kết thúc đối với trường hợp giảng viên từ xa (giáo viên giáo dục thể chất)
                    $start_date = $row['day'] . ' ' . $row['slot_start'];
                    $start_date_object = new DateTime($start_date);
                    $start_date_object->setTimezone(new DateTimeZone('Asia/Saigon'));
                    $end_date_object = $start_date_object->add(new DateInterval($attendance_time_limit_for_distance_teacher));
                    $end_date = $end_date_object->format('Y-m-d H:i:s');
                    $start_date_time = strtotime($start_date);
                    $end_date_time = strtotime($end_date);
                    $today_object = date_create('now', new DateTimeZone('Asia/Saigon'));
                    $today_time = strtotime($today_object->format('Y-m-d H:i:s'));
                    if (($row['slot_start'] <= date("H:i:s") && $row['slot_start'] >= date("H:i:s", time() - $attendate_absent_only_time * 60)) || ($aut[0] == 11 && $start_date_time <= $today_time && $today_time <= $end_date_time) || $aut[0] == 1) {
                        if ($row['done'] == 0) {
                            // process the add parameter; add attendance student; for show the student list of this activity for re-edit
                            if (isset($_POST['add'])) {
                                $sql = "";
                                $res2 = sql_query("select member_login, groupid from fu_group_member,fu_user  where fu_group_member.member_login=fu_user.user_login AND groupid in ($str)");
                                $log_description = "";
                                for ($i = 0; ($row = sql_row_keyed($res2, $i)); $i++) {
                                    // (lastmodifier_login,activity_id,groupid,user_login,val,description,lastmodified_time)
                                    $sql .= ",('" . strtolower($aut[1]) . "'," . $id . "," . $row['groupid'] . ",'" . $row['member_login'] . "',"
                                        . $_POST['attend_' . $row['member_login']] . ",'"
                                        . $_POST['comment_' . $row['member_login']] . "','$time')";
                                    $student_login = $row['member_login'];
                                    $val = $_POST['attend_' . $row['member_login']];
                                    $comment = $_POST['comment_' . $row['member_login']];
                                    $log_description .= " add attendance id = $id for student $student_login with value: $val $comment<br>";
                                }
                                //echo "insert into fu_attendance (lastmodifier_login,activity_id,groupid,user_login,val,description,lastmodified_time) values ".(substr($sql,1));
                                //echo "<br>";
                                $sql_str = "insert into fu_attendance (lastmodifier_login,activity_id,groupid,user_login,val,description,lastmodified_time) values " . substr($sql, 1);
                                // ECHO $sql_str;
                                $res = (sql_query($sql_str) ? 1 : 0);
                                if ($res) {
                                    log::log_this("group", $aut[1], "add", "$log_description", $groupid, "attendance", $student_login, "0", $database);
                                }
                                update_cache_group_is_started($groupid);
                                update_cache_subject_day_in_attendance();
                                //update_cache_short_subject_name();
                                // change the value of activity into happened (as scheduled)
                                if ($res == 1) {
                                    $res = $res * ((sql_query("update fu_activity set done=1 where id=$id")) ? 1 : 0);
                                }
                                // echo "<br>update fu_activity set done=1 where id=$id";
                                if ($res == 1) {
                                    echo "<p><font color='green'>Dữ liệu điểm danh đã được lưu thành công!</font></p>";
                                } else {
                                    echo "<p><font color='red'>Không thể lưu dữ liệu điểm danh! Vui lòng nhấn nút Back trên trình duyệt để thử Lưu lại. Trong trường hợp vẫn thất bại vui lòng điểm danh giấy và liên hệ với cán bộ giáo vụ cơ sở.</font></p>";
                                }
                                $groupids = $str;
                                update_cache_attendance($groupids);
                            } else {
                                // form

                                $course_id = $row['course_id'];
                                echo "<h2>Điểm danh</h2>"
                                    . '<p style=\'font-weight: bold; color: red; margin: 0px;\'>- Điểm danh 1 lần bất kỳ trong vòng ' . $attendate_absent_only_time . ' phút đầu giờ. <br />- Sau đó giảng viên có quyền điểm danh từ có mặt thành vắng mặt các trường hợp vi phạm: mất trật tự, ra ngoài quá 15 phút không quay lại…</p>'
                                    . "<p>Tình hình điểm danh <a href='../subject/index.php?id=" . $row['subject_id'] . "'>" . $row['subject_code'] . "</a> (" . $row['subject_name'] . ") giáo viên <a href='../user/view.php?login=" . $row['leader_login'] . "'>" . $row['leader_login'] . "</a> ca " . $row['slot'] . " " . strftime('%A %d/%m/%Y', strtotime($row['day'])) . " phòng " . $row['room_name'] . ".</p>\n"
                                    . "<form action='add.php' method='post'>\n"
                                    . "<table summary='Take attendance'>\n<thead><tr>"
                                    . "<th scope='column'>Lớp</th>"
                                    . "<th scope='column'>Mã SV</th>"
                                    . "<th scope='column'>Họ & tên</th>"
                                    . "<th scope='column'>Ảnh</th>"
                                    . "<th scope='column'>Vắng mặt</th>"
                                    . "<th scope='column'>Có mặt</th>"
                                    . "<th scope='column'>Ghi chú</th>"
                                    . "</tr></thead><tbody>\n";
                                $sql1 = "select M.member_login as member_login, M.groupid as groupid,
	   U.user_code as user_code, U.user_surname as user_surname, U.user_middlename as user_middlename, U.user_givenname as user_givenname
       from fu_group_member M, fu_user U 
	   where M.groupid in ($str) and U.user_login=M.member_login  
	   order by U.user_code";
                                $res2 = sql_query($sql1);


                                for ($i = 0; ($row = sql_row_keyed($res2, $i)); $i++) {
                                    if (($i + 1) % 2 > 0) {
                                        $bgcolor = "bgcolor='#FFFFFF'";
                                    } else {
                                        $bgcolor = "bgcolor='#F4F4F4'";
                                    }
                                    echo "<tr>"
                                        . "<td " . $bgcolor . ">" . $row['group_name'] . "</td>"
                                        . "<td " . $bgcolor . ">" . $row['user_code'] . "</td>"
                                        . "<td " . $bgcolor . "><a href='../user/view.php?login=" . $row['member_login'] . "'>" . $row['user_surname'] . " " . $row['user_middlename'] . " " . $row['user_givenname'] . "</a></td>"
                                        . "<td " . $bgcolor . "><center><image src='" . get_user_image_patch($row['user_code']) . "' width='80px' height='100px' border='1'/></center></td>"
                                        . "<td " . $bgcolor . "><div align='center'><input type='radio' name='attend_" . $row['member_login'] . "' value='0' " . ($attendance_default == 1 ? "" : "CHECKED") . "/></div></td>"
                                        . "<td " . $bgcolor . "><div align='center'><input type='radio' name='attend_" . $row['member_login'] . "' value='1' " . ($attendance_default == 1 ? "checked" : "") . "/></div></td>"
                                        . "<td " . $bgcolor . "><input type='text' name='comment_" . $row['member_login'] . "'/></td>"
                                        . "</tr>\n";
                                }
                                echo "</tbody></table><input type='hidden' name='id' value='" . $id . "'/><input type='submit' name='add' value='Lưu'/></form></center>";
                            }
                        } else {
                            echo "<p>Attendance was taken. You can <a href='edit.php?id=$id'>edit</a> this attendance within today.</p>";
                        }
                    } else {
                        echo "<p>Đã hết thời gian điểm danh cho ca học này.</p><p>Thời hạn điểm danh là $attendate_absent_only_time phút để từ thời điểm bắt đầu ca học.</p><p>Vui lòng điểm danh giấy và liên hệ với cán bộ giáo vụ để sửa điểm danh.</p>";
                    }
                } else {
                    echo "<p>This activity does not occur today. Please contact your administration staff to edit attendance for this activity.</p>";
                }
            } else {
                echo "<p>You are not the teacher of this activity. Please contact your head of department or administration staff to edit attendance for this activity.</p>";
            }
        } else {
            echo "<p><font color=red>Activity does not exist.</font></p>";
        }
    } else {
        // if no parameter passed, then show a list of activity taught by the teacher today
        $res = sql_query("select A.id as id, A.done as done, A.slot as slot, R.room_name as room_name, S.subject_name as subject_name, AR.area_name as area_name, S.id as subject_id, SL.slot_start as slot_start, SL.slot_end as slot_end, G.id as groupid, G.group_name as group_name
	from fu_activity A, fu_activity_groups AG, fu_room R,  fu_area AR, fu_course C, fu_subject S, fu_group G, fu_slot SL, fu_activity_leaders L
	where AG.activity_id=A.id and R.id=A.room_id and AR.id=R.area_id and G.id=AG.groupid and G.type=1 and C.id=G.body_id and S.id=C.subject_id and A.id=L.activity_id and L.leader_login='" . strtolower($aut[1]) . "' and A.day='" . $today . "' and A.slot=SL.slot_id  
	order by A.slot");
        $start = date("H:i:s");
        $end = date("H:i:s", time() - 1800);
        echo "<h2>Today activity</h2>\n"
            . "<center><p><a href='view.php'>View attendance reports</a> | <a href='/group/attendance.php'>View and print manual roll-call book</a> | Access time $start</p>";
        if (sql_row_keyed($res, 0)) {
            echo "<table summary='List of activity today'>\n<thead><tr>"
                . "<th scope='column'>Ca học</th>"
                . "<th scope='column'>Start</th>"
                . "<th scope='column'>End</th>"
                . "<th scope='column'>Môn</th>"
                . "<th scope='column'>Student</th>"
                . "<th scope='column'>Room</th>"
                . "<th scope='column'>Area</th>"
                . "<th scope='column'>Take attendance</th>"
                . "<th scope='column'>View attendance</th>"
                . "<th scope='column'>Edit attendance</th>"
                . "</tr></thead><tbody>\n";
            $start = date("H:i:s");

            //$end = date("H:i:s",time()-1800);

            $end_new = date("H:i:s", time() - $attendate_over_time * 60);

            //echo $attendate_over_time.$end_new;
            for ($i = 0; ($row = sql_row_keyed($res, $i)); $i++) {
                if (!isset($store[$row['id']]['slot']))
                    $store[$row['id']]['slot'] = $row['slot'];
                if (!isset($store[$row['id']]['slot_start']))
                    $store[$row['id']]['slot_start'] = $row['slot_start'];
                if (!isset($store[$row['id']]['slot_end']))
                    $store[$row['id']]['slot_end'] = $row['slot_end'];
                if (!isset($store[$row['id']]['subject_id']))
                    $store[$row['id']]['subject_id'] = $row['subject_id'];
                if (!isset($store[$row['id']]['subject_name']))
                    $store[$row['id']]['subject_name'] = $row['subject_name'];
                if (!isset($store[$row['id']]['room_name']))
                    $store[$row['id']]['room_name'] = $row['room_name'];
                if (!isset($store[$row['id']]['area_name']))
                    $store[$row['id']]['area_name'] = $row['area_name'];
                if (!isset($store[$row['id']]['done']))
                    $store[$row['id']]['done'] = $row['done'];
                $store[$row['id']]['group'] .= "<a href='../group/index.php?id=" . $row['groupid'] . "'>" . $row['group_name'] . "</a> ";
            }
            foreach ($store as $id => $row) {
                echo "<tr>"
                    . "<td>" . $row['slot'] . "</td>"
                    . "<td>" . $row['slot_start'] . "</td>"
                    . "<td>" . $row['slot_end'] . "</td>"
                    . "<td><a href='../subject/index.php?id=" . $row['subject_id'] . "'>" . $row['subject_name'] . "</a></td>"
                    . "<td>" . $row['group'] . "</td>"
                    . "<td>" . $row['room_name'] . "</td>"
                    . "<td>" . $row['area_name'] . "</td>";

                echo "<td>" . (($row['done'] == 0) ? (($row['slot_start'] <= $start && $row['slot_start'] >= $end_new) ? "<a href='add.php?id=$id'><b>Take</b></a>" : "Closing") : "Taken") . "</td>";
                if ($row['slot_start'] <= $start) {
                    echo "<td>" . (($row['done'] == 1) ? "<a href='view.php?id=$id' title='View this attendance'>View</a>" : "") . "</td>"
                        . "<td>" . (($row['done'] == 1) ? "<a href='edit.php?id=$id' title='Edit this attendance'>Edit</a>" : "") . "</td>";
                } else {
                    echo "<td></td><td></td>";
                }
                echo "</tr>\n";
            }
            echo "<tbody></table></center>";
        } else {
            echo "<p>There is no activity for you today.</p>";
        }
    }
} else {
    echo "<h2>Truy cập bị từ chối!</h2>";
}
print_footer();
?>