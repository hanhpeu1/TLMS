<?php

require("resource.inc");
$sql = "update t7_course_result set temp=0";
$database->excute_non_query($sql);
$sql = "update t7_course_result t1, fu_group_member t2 set t1.temp=1 where t1.student_login=t2.member_login and t1.groupid=t2.groupid";
$database->excute_non_query($sql);
?>
