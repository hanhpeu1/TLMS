<?php
include "group.processor.php";
header('Content-type: text/html; charset=UTF-8');
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=MANAGE_CLASS.xls");
include_once '../optimization/database_refine_cached_field.php';
$aut        = getAuthorised();
group_list::pageload(1000000);

?>
<table class='sortable table table-striped' id='id' border="1">
    <thead>
    <tr>
        <th><?php echo $title_no; ?> </th>
        <th><?php echo $title_class_name; ?> </th>
        <th><?php echo $title_level; ?></th>
        <th><?php echo $title_campus; ?></th>
        <th><?php echo $title_teacher; ?></th>
        <th><?php echo $title_academic_facilitator; ?></th>
        <th><?php echo $title_start_date; ?></th>
        <th><?php echo $title_expected_end_date; ?></th>
        <th><?php echo $title_class_status; ?></th>
    </tr>
    </thead>
    <tbody>
    <form action="group_showlist.php" method="POST">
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
                        $teacher                           = &$lístTeacher[$j];
                        $group_end_date                    = common::ConvertDateXuoi($obj->group_end_date);
                        $current_date                      = date("Y-m-d");
                        $current_date_add_30               = date('Y-m-d', strtotime($current_date . ' + 30 days'));
                        $group_end_dateTimestamp           = strtotime($group_end_date);
                        $current_date_add_30_dateTimestamp = strtotime($current_date_add_30);

                        echo $teacher->user_login . " (" . $teacher->user_surname . ' ' . $teacher->user_middlename . ' ' . $teacher->user_givenname . ")";
                        echo "<br/>";
                    }
                    ?>
                </td>
                <td> <?php echo $obj->academic_facilitator_email . " (" . $obj->academic_facilitator . ")"; ?></td>
                <td style="text-align: center"><?php echo $obj->group_start_date; ?></td>
                <td style="text-align: center"><?php echo $obj->group_end_date; ?>
                    <?
                    $group_end_date          = common::ConvertDateXuoi($obj->group_end_date);
                    $current_date            = date("Y-m-d");
                    $group_end_dateTimestamp = strtotime($group_end_date);
                    $current_dateTimestamp   = strtotime($current_date);
                    if (!empty($group_end_date) && $group_end_dateTimestamp < $current_dateTimestamp && $obj->group_status == 0) {
                        ?>
                        <img src="icon_warning.png" width="20" height="20" style="margin-left: 10px"/>
                    <? } ?>
                </td>
                <td style="text-align: center"><?php
                    echo $obj->group_status == 0 ? "On-going" : "Closed";
                    echo "</br>";
                    if ($obj->group_mode == 0) {
                        echo "Online";
                    } else if ($obj->group_mode == 1) {
                        echo "Convert to Online";
                    } else if ($obj->group_mode == 2) {
                        echo "Offline";
                    }
                    ?></td>
            </tr>
            <?php
        }
        ?>
    </form>
    </tbody>
</table>
</center>
