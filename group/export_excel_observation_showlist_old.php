<?php
include "observation.processor.php";

// HTTP headers for Excel export
header('Content-type: text/html; charset=UTF-8');
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Observation_List.xls");
header("Pragma: public");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Expires: 0");

// Add UTF-8 BOM to ensure Excel detects encoding correctly (fixes Vietnamese font issues)
echo "\xEF\xBB\xBF";

$aut        = getAuthorised();
checkPermissionAndExit("group_view_list");
observation_list::pageload(1000000);

?>
<table class='sortable table table-striped' id='id' border="1">
    <thead>
    <tr>
        <th><?php echo $title_no; ?> </th>
        <th><?php echo $title_teacher.' Name'; ?></th>
        <th><?php echo $title_teacher.' Email'; ?></th>
        <th><?php echo $title_teacher.' Code'; ?></th>
        <th><?php echo $title_observer; ?></th>
        <th><?php echo $title_observation_template; ?></th>
        <th><?php echo $title_class_name; ?> </th>
        <th><?php echo $title_campus; ?></th>
        <th><?php echo $title_observation_date_observed; ?></th>
        <th><?php echo $title_report_status; ?></th>
        <th>Teacher's confirmation</th>
        <th><?php echo $title_observation_actual_score; ?></th>
<!--        <th>--><?php //echo $title_observation_rating; ?><!--</th>-->
        <th><?php echo "RANKING"; ?></th>
<!--        <th>--><?php //echo $title_observation_average_ranking; ?><!--</th>-->

	<th><?php echo "Professional demeanor and attitude"; ?></th>
        <th><?php echo "Class preparation and readiness"; ?></th>
        <th><?php echo "Language proficiency"; ?></th>
        <th><?php echo "Lesson aim achievement"; ?></th>
        <th><?php echo "Class management"; ?></th>
        <th><?php echo "Class engagement"; ?></th>
        <th><?php echo "Time management"; ?></th>
        <th><?php echo "Giving instruction"; ?></th>
        <th><?php echo "elicitation techniques"; ?></th>
        <th><?php echo "Feedback and error correction"; ?></th>
<!--        <th>--><?php //echo "No.11"; ?><!--</th>-->
    </tr>
    </thead>
    <tbody>
    <form action="observation_showlist.php" method="POST">
        <?php

        $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
        $dataCampusList = $database->excute_query_return_array_list($sql);
        $aryCampus      = array();
        foreach ($dataCampusList as $iCampus) {
            $aryCampus[$iCampus->id] = $iCampus->campus_name;
        }

        $sql          = "SELECT * FROM fu_user";
        $dataUserList = $database->excute_query_return_array_list($sql);
        $aryUser      = array();
        $aryCode      = array();
        foreach ($dataUserList as $iUser) {
            $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
            $aryCode[$iUser->user_login] = $iUser->ma_nguoi_dung;
        }

        $stt = 0;
        for ($i = 0, $n = count($ds); $i < $n; $i++) {
            $obj = &$ds[$i];

            ?>
            <tr>
                <td class="center"><?php echo ++$stt; ?></td>
                <td><?php echo $aryUser[$obj->teacher_login]; ?> - <?php echo $aryUser[$obj->teacher_login]; ?></td>
                <td><?php echo $obj->teacher_login; ?></td>
                <td><?php echo $aryCode[$obj->teacher_login]; ?></td>
                <td><?php echo $obj->observer_name; ?></td>
                <td> <?php
                    switch ($obj->observation_template) {
                        case '1':
                            echo "Offline";
                            break;
                        case '0':
                            echo "Online";
                            break;
                        case '2':
                            echo "FLEX-TIME";
                            break;
                    }
                    ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($obj->group_name) ?>
                </td>
                <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
                <td style="text-align: center"><?php echo $obj->date_observed; ?></td>
                <td> <?php echo($obj->status == 1 ? "Sent" : "Save as draft") ?>
                <td style="text-align: center">
                    <?php if($obj->teacher_feedback_status == 1) { ?>
                        <span class="status_feedback">Approve</span>
                    <?php } ?>

                    <?php if($obj->teacher_feedback_status == 2) { ?>
                        <span class="status_feedback" style="color: red">Reject</span>
                    <?php } ?>

                    <?php if($obj->teacher_feedback_status == 3) { ?>
                        <span class="status_feedback" style="color: blue">Waiting</span>
                    <?php } ?>
                </td>
                <td style="text-align: center"><?php echo $obj->actual_score . "/" . $obj->total_score;; ?></td>
<!--                <td style="text-align: center">--><?php //echo $obj->rating; ?><!--</td>-->
                <td class="icon" style="text-align: center"><?php echo $obj->ranking . " "; ?>
<!--                <td class="icon" style="text-align: center">--><?php //echo $obj->avg_ranking . " "; ?>
		        <td class="icon" style="text-align: center"><?php echo($obj->professional_demeanor_and_attitude) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->class_preparation_and_readiness) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->language_proficiency) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->lesson_aim_achievement) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->class_management) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->class_engagement) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->time_management) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->giving_instruction) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->elicitation_techniques) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->feedback_and_error_correction) ?></td>
<!--                <td class="icon" style="text-align: center">--><?php //echo($obj->online_cau_hoi_11) ?><!--</td>-->


                </td>
            </tr>
            <?php
        }
        ?>
    </form>
    </tbody>
</table>
</center>
