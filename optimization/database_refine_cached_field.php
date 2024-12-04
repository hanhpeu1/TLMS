<?php

$session_type_exclude = "8,9,10,11";
function update_cache_subject_day_in_attendance()
{
    global $database;
    $sql = "update fu_attendance at,fu_activity a set at.day=a.day where at.activity_id=a.id";
    $database->excute_non_query($sql);
    $sql = "update fu_attendance at,fu_group g set at.group_name=g.group_name,at.psubject_name=g.psubject_name,at.psubject_code=g.psubject_code where at.groupid=g.id";
    $database->excute_non_query($sql);
}

function cache_activity_metadata()
{
    global $database, $db_common_database;
    $sql = "UPDATE fu_activity a, $db_common_database.t7_syllabus_plan b SET 
			a.noi_dung = b.noi_dung,
			a.nv_sinh_vien = b.nv_sinh_vien,
			a.hoc_lieu_mon = b.hoc_lieu_mon,
			a.nv_giang_vien = b.nv_giang_vien,
			a.tai_lieu_tk = b.tai_lieu_tk,
			a.tu_hoc = b.tu_hoc,
			a.tl_buoi_hoc = b.tl_buoi_hoc,
			a.muc_tieu = b.muc_tieu
			WHERE a.psyllabus_id = b.syllabus_id
			AND a.course_slot = b.course_session 
			AND custom_edit = 0";
    $database->excute_non_query($sql);
}

//update the status of student
//ACT: students has start learning day 
//DEACT: students has no start learning day
function update_student_status()
{
    global $database;
    $sql = "update fu_user set user_status='ACT' where user_level=3 and learn_start_day!='0000-00-00'";
    $database->excute_non_query($sql);
    $SQL = "update fu_user set user_status='DEACT' where user_level=3 and learn_start_day='0000-00-00'";
    $database->excute_non_query($sql);
}

// cache lại tên phòng sau khi đổi phòng bằng công cụ Đổi lịch thông thường
function update_cache_change_room_name()
{
    global $database;
    $sql = "UPDATE fu_activity a, fu_room r
			SET a.room_name = r.`room_name`
			WHERE r.id = a.`room_id`
			AND r.room_name != a.`room_name`";
    $database->excute_non_query($sql);
}

//update the start learning day for students
function update_student_start_learning_day($str_excluded_subject_chinhkhoa)
{//ma cac mon khong tinh la hoc chinh khoa
    global $database;
    $sql = "update fu_user,(select u.user_login,min(a.day)as ngaynhaphoc from fu_user u,fu_activity a,fu_group_member m where u.user_login=m.member_login and a.groupid=m.groupid  and a.done=1 and a.psubject_code not in $str_excluded_subject_chinhkhoa group by u.user_login)t1 set fu_user.learn_start_day=t1.ngaynhaphoc where fu_user.user_login=t1.user_login";
    $database->excute_non_query($sql);
}

function update_to_lowwer_leader_login()
{
    global $database;
    $sql = "update fu_user u set u.user_login=LCASE(u.user_login)";
    $database->excute_non_query($sql);
    $sql = "update fu_activity set leader_login=LCASE(leader_login)";
    $database->excute_non_query($sql);
    $sql = "update fu_activity_leaders set leader_login=LCASE(leader_login)";
    $database->excute_non_query($sql);
    $sql = "update fu_attendance set lastmodifier_login=LCASE(lastmodifier_login)";
    $database->excute_non_query($sql);
    $sql = "update fu_feedback set teacher_login=LCASE(teacher_login)";
    $database->excute_non_query($sql);
}

function update_cache_course_result_start_end_date()
{
    global $database;
    $sql = "update t7_course_result r, (select user_login as student_login,groupid, min(day) as start_date, max(day) as end_date from fu_attendance where day!='0000-00-00' group by user_login,groupid)b set r.start_date=b.start_date, r.end_date=b.end_date where r.student_login=b.student_login and r.groupid=b.groupid";
    $database->excute_non_query($sql);
    $sql = "update t7_course_result_delete r, (select user_login as student_login,groupid, min(day) as start_date, max(day) as end_date from fu_attendance where day!='0000-00-00' group by user_login,groupid)b set r.start_date=b.start_date, r.end_date=b.end_date where r.student_login=b.student_login and r.groupid=b.groupid";
    $database->excute_non_query($sql);
}

function update_cache_group_is_started($groupid)
{
    global $database;
    $sql = "update fu_group g set is_started=1 where g.id in ($groupid)";
    $database->excute_non_query($sql);
}

function updateCalendaSlot()
{
    global $database;
    $sql       = "SELECT id,day,slot,psubject_code,start_time,end_time FROM `fu_activity`";
    $list_lich = $database->excute_query_return_array_list($sql);

    $sql    = "SELECT variable_value FROM t7_configuration WHERE variable_name = 'physical_subject'";
    $result = $database->excute_query_get_one_result($sql);

    $physical_subject_list = explode(',', strtoupper($result));
    foreach ($list_lich as $kq_list_lich) {
        $id            = $kq_list_lich->id;
        $day           = $kq_list_lich->day;
        $slot          = $kq_list_lich->slot;
        $psubject_code = $kq_list_lich->psubject_code;
        $start_time    = $kq_list_lich->start_time;
        $end_time      = $kq_list_lich->end_time;

        $slot_table = 'fu_slot';
        if (in_array($psubject_code, $physical_subject_list)) {
            $slot_table = 'fu_physical_slot';
        }
        $sql             = "SELECT slot_start,slot_end FROM $slot_table WHERE id = '$slot'";
        $time_slot       = $database->excute_query_return_record($sql);
        $time_slot_start = trim($day) . " " . trim($time_slot['slot_start']);
        $time_slot_end   = trim($day) . " " . trim($time_slot['slot_end']);
        $sql             = "update fu_activity
					set start_time ='$time_slot_start' , end_time ='$time_slot_end'  
					where id='$id'";
        $database->excute_non_query($sql);
    }
}

function update_cache_activity()
{
    global $database, $db_common_database;

    $sql = "UPDATE fu_activity_groups a, fu_group b SET a.group_name = b.group_name WHERE a.groupid = b.id";
    $database->excute_non_query($sql);

    $sql = "update fu_activity,fu_activity_leaders,fu_room,(select activity_id,group_concat(groupid) as group_ids,group_concat(fu_activity_groups.group_name) as 
            group_name,count(*) as number_group, body_id as course_id from 
            fu_activity_groups,fu_group where fu_activity_groups.groupid=fu_group.id group by fu_activity_groups.activity_id) a set 
            fu_activity.leader_login=fu_activity_leaders.leader_login,
			fu_activity.room_name=fu_room.room_name,fu_activity.groupid=a.group_ids, 
            fu_activity.groupid2=a.number_group,fu_activity.group_name=a.group_name,fu_activity.course_id=a.course_id  where 
            fu_activity.id=fu_activity_leaders.activity_id and fu_activity.room_id=fu_room.id and fu_activity.id=a.activity_id";
    $database->excute_non_query($sql);

    //update activity
    $sql = "update fu_activity,fu_group set  fu_activity.psubject_id=fu_group.psubject_id,
             fu_activity.psubject_name=fu_group.psubject_name,fu_activity.psubject_code=fu_group.psubject_code, fu_activity.psyllabus_id = fu_group.syllabus_id
            where fu_group.id = (fu_activity.groupid)";
    $database->excute_non_query($sql);

    $sql = "UPDATE $db_common_database.t7_syllabus_plan a, $db_common_database.session_type b SET a.description = b.session_type WHERE a.session_type = b.id AND a.session_type != 0";
    $database->excute_non_query($sql);
    $sql = "UPDATE fu_activity a, $db_common_database.session_type b SET a.session_description = b.session_type WHERE a.session_type = b.id AND a.session_type != 0";
    $database->excute_non_query($sql);
    $sql = "update fu_activity t1, $db_common_database.t7_syllabus_plan t2 set t1.session_type=t2.session_type,t1.session_description=t2.description,t1.description = t2.description    
            where t1.psyllabus_id=t2.syllabus_id and t1.course_slot=t2.course_session";
    $database->excute_non_query($sql);


    $sql = "update fu_activity,fu_room set fu_activity.area_id = fu_room.area_id where fu_activity.room_id=fu_room.id ";
    $database->excute_non_query($sql);
    $sql = "update fu_activity,fu_area set fu_activity.area_name = fu_area.area_name where fu_activity.area_id=fu_area.id ";
    $database->excute_non_query($sql);
}

function update_cache_attendance($groupids)
{
    global $database, $session_type_exclude, $db_common_database;
    //dat lai do dai mac dinh cua lenh group_concat
    $sql = "SET SESSION group_concat_max_len = 12000 ";
    $database->excute_non_query($sql);

    $sql = "INSERT INTO t7_course_result (syllabus_id,course_id, groupid, student_login,val, term_id,pterm_name,subject_id,pgroup_name) select t3.syllabus_id,t1.body_id,t1.id, t2.member_login,0,t3.term_id,t3.pterm_name,t3.subject_id,t1.group_name from fu_group t1,fu_group_member t2,fu_course t3 where t1.id=t2.groupid and t1.id in($groupids) and t1.type=1 and t1.body_id=t3.id on duplicate key update t7_course_result.source=1, t7_course_result.subject_id=t3.subject_id, t7_course_result.term_id=t3.term_id,t7_course_result.pgroup_name=t1.group_name,t7_course_result.syllabus_id=t3.syllabus_id ";
    $database->excute_non_query($sql);

    $sql = "Update t7_course_result a, fu_subject b set a.psubject_name=b.subject_name, a.psubject_code=b.subject_code, a.skill_code=b.skill_code where a.subject_id=b.id";
    $database->excute_non_query($sql);

    //set total session
    $sql = "Update t7_course_result a, (select count(id) as tong, syllabus_id from t7_syllabus_plan where session_type NOT IN ($session_type_exclude) and course_session<150 and session_type<8 group by syllabus_id) b set a.total_session=b.tong where a.syllabus_id=b.syllabus_id and a.groupid in($groupids)";
    $database->excute_non_query($sql);

    $sql = "update t7_course_result a, (select t1.groupid, group_concat(t2.day,':', course_slot,':',slot,':',t1.lastmodifier_login,':',val,':',IFNULL(t1.description,'') order by t2.day) as detail,sum(if(val=0,1,0)) as number_absent,sum(if(val=1,1,0)) as number_attended, sum(if(datediff(t2.day,CURDATE()<0),0,1)) as done_activity, user_login as login from fu_attendance t1,fu_activity t2 where t1.groupid in($groupids) and t1.activity_id=t2.id and t2.course_slot<150 and t2.session_type<8 group by t1.groupid,t1.user_login) b set a.attendance_detail=b.detail, a.attendance_absent=b.number_absent,a.done_activity=b.done_activity, a.attendance = b.number_attended where a.student_login=b.login and a.groupid=b.groupid ";
    $database->excute_non_query($sql);

//    $sql = "update t7_course_result a set a.val=-1 where (a.attendance_absent *100/a.total_session)>(100-a.attendance_cutoff ) AND a.ignore_attendance = 0  and a.done!=1";
//    $database->excute_non_query($sql);
//
//    $sql = "update t7_course_result a set a.val=0 where (((a.attendance_absent *100/a.total_session)<=(100-a.attendance_cutoff )) OR a.ignore_attendance = 1) and a.val=-1  and a.done!=1";
//    $database->excute_non_query($sql);

    $sql = "Update t7_course_result a,t7_grade_syllabus b set a.attendance_cutoff=b.attendance_cutoff, a.minimum_required=b.minimum_required where a.syllabus_id=b.id and a.groupid in($groupids)  and a.done!=1 ";
    $database->excute_non_query($sql);
}

function update_cache_grade_group()
{
    global $database, $db_common_database;
    $sql = "update $db_common_database.t7_grade a, $db_common_database.t7_grade_group b set a.pgrade_group_name=b.grade_group_name where a.grade_group_id=b.id";
    $database->excute_non_query($sql);
}

function update_cache_group()
{

    global $database, $db_common_database;
    $sql = "update fu_group a, (select count(*) as number_student,groupid from fu_group_member group by groupid) b set a.number_student=b.number_student where a.id=b.groupid";
    $database->excute_non_query($sql);
    $sql = "update fu_group g, $db_common_database.t7_grade_syllabus c set g.psubject_name=c.subject_name,g.psubject_code=c.subject_code,g.attendance_required=c.attendance_cutoff,g.psubject_id=c.subject_id where g.syllabus_id=c.id";
    $database->excute_non_query($sql);
}

function update_cache_start_end_for_group($group_id)
{
    global $database;
    $sql        = "SELECT b.groupid, min( a.DAY ) AS start_date, max( a.DAY ) AS end_date
			FROM `fu_activity` a, fu_activity_groups b
			WHERE a.`course_slot` > 0
			AND a.`course_slot` < 150 and a.session_type<8
			AND a.id = b.activity_id
			AND b.groupid ='$group_id'";
    $group      = $database->excute_query_return_record($sql);
    $start_date = trim($group['start_date']);
    $end_date   = trim($group['end_date']);
    $sql        = "UPDATE fu_group g SET g.start_date = '$start_date', g.end_date = '$end_date' WHERE g.id = " . trim($group_id);
    $database->excute_non_query($sql);
}

function update_cache_student_code_in_group($group_id)
{
    global $database;
    $sql = "UPDATE `fu_group_member` a,
            fu_user b SET a.`user_code` = b.`user_code` WHERE a.`member_login` = b.`user_login` AND groupid = '$group_id'";
    $database->excute_non_query($sql);
}

function update_cache_slot_start_end_time($leader_login)
{
    global $database, $doc_root;
    include_once $doc_root . '/Schedule/Slot.php';
    $sql    = "SELECT * FROM fu_activity WHERE leader_login = '$leader_login'";
    $result = $database->excute_query_return_array_list($sql);
    foreach ($result as $record) {
        $id          = $record->id;
        $slotId      = $record->slot;
        $slot        = new Slot();
        $slot->id    = $slotId;
        $startTime   = $record->day . ' ' . $slot->getStartTime();
        $endTime     = $record->day . ' ' . $slot->getEndTime();
        $sql         = "UPDATE fu_activity SET start_time = '$startTime', end_time = '$endTime' WHERE id = '$id'";
        $database->excute_non_query($sql);
    }
}

function update_cache_group_member($studentLogin)
{
    global $database;
    $sql = "UPDATE fu_group_member a, fu_group b SET a.group_name = b.group_name, a.subject_code = b.psubject_code, a.term_id = b.pterm_id WHERE (a.groupid = b.id OR a.groupid = -b.id) AND a.member_login = '$studentLogin'";
    $database->excute_non_query($sql);
    $sql = "UPDATE fu_group_member a, fu_user b SET a.user_code = b.user_code WHERE a.member_login = b.user_login AND a.member_login = '$studentLogin'";
    $database->excute_non_query($sql);
}

function update_cache_members_in_group($groupId)
{
    global $database;
    $sql = "UPDATE fu_group_member a, fu_group b SET a.group_name = b.group_name, a.subject_code = b.psubject_code, a.term_id = b.pterm_id WHERE (a.groupid = b.id OR a.groupid = -b.id) AND b.id = '$groupId'";
    $database->excute_non_query($sql);
    $sql = "UPDATE fu_group_member a, fu_user b SET a.user_code = b.user_code WHERE a.member_login = b.user_login AND a.groupid = '$groupId'";
    $database->excute_non_query($sql);
}

?>
