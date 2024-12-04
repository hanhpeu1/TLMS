<?php
include "group.processor.php";
include_once '../optimization/database_refine_cached_field.php';
$aut        = getAuthorised();
group_list::pageload(1000000);
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=MANAGE_ESCOTS_GRADES.xls");
header('Content-type: text/html; charset=UTF-8');
?>
<table class='sortable table table-striped' id='id' border="1">
    <thead>
    <tr>
        <th><?php echo _("No"); ?> </th>
        <th><?php echo _("Class Name"); ?> </th>
        <th><?php echo _("Level"); ?></th>
        <th><?php echo _("Campus"); ?></th>
        <th><?php echo _("Teacher"); ?></th>
        <th><?php echo _("STUDENT AVERAGE SCORE"); ?></th>
        <th><?php echo _("NO. OF NOT COMPLETED ACTIVITY"); ?></th>
        <th><?php echo _("NO. OF COMPLETED ACTIVITY"); ?></th>
    </tr>
    </thead>
    <tbody>
        <?php

        $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
        $dataCampusList = $database->excute_query_return_array_list($sql);
        $aryCampus      = array();
        foreach ($dataCampusList as $iCampus) {
            $aryCampus[$iCampus->id] = $iCampus->campus_name;
        }

        $stt = 0;
        for ($i = 0, $n = count($ds); $i < $n; $i++) {
            $obj         = &$ds[$i];
            $lístTeacher = $database->excute_query_return_array_list("SELECT * FROM fu_user u inner join fu_group_teacher g on u.user_login=g.teacher_login WHERE g.groupid = '$obj->id'");

            ?>
            <tr>
                <td class="center"><?php echo ++$stt; ?></td>
                <td>
                    <?php echo htmlspecialchars($obj->group_name) ?>
                </td>
                <td> <?php echo htmlspecialchars($obj->psubject_name) ?></td>
                <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
                <td>
                    <?
                    for ($j = 0; $j < count($lístTeacher); $j++) {
                        $teacher = &$lístTeacher[$j];
                        echo $teacher->user_login . " (" . $teacher->user_surname . ' ' . $teacher->user_middlename . ' ' . $teacher->user_givenname . ")";
                        echo "<br/>";
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($obj->student_average_score >= 7.5) {
                        echo $obj->student_average_score;
                    } else {
                        echo "<span style='color:red;'>" . $obj->student_average_score . "</span>";
                    }
                    ?>
                </td>
                <td style="text-align: center"><?php echo $obj->activity_not_complete; ?></td>
                <td style="text-align: center"><?php echo $obj->activity_complete; ?></td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
</center>
