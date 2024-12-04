<?php
include "observation.processor.php";
header('Content-type: text/html; charset=UTF-8');
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Observation_List.xls");
$aut        = getAuthorised();
checkPermissionAndExit("group_view_list");
observation_list::pageload(1000000);

?>
<table class='sortable table table-striped' id='id' border="1">
    <thead>
    <tr>
        <th><?php echo $title_no; ?> </th>
        <th><?php echo $title_teacher; ?></th>
        <th><?php echo $title_observer; ?></th>
        <th><?php echo $title_observation_template; ?></th>
        <th><?php echo $title_class_name; ?> </th>
        <th><?php echo $title_campus; ?></th>
        <th><?php echo $title_observation_date_observed; ?></th>
        <th><?php echo $title_observation_actual_score; ?></th>
        <th><?php echo $title_observation_rating; ?></th>
        <th><?php echo "RANKING"; ?></th>
        <th><?php echo $title_observation_average_ranking; ?></th>
        
	<th><?php echo "No.1"; ?></th>
        <th><?php echo "No.2"; ?></th>
        <th><?php echo "No.3"; ?></th>
        <th><?php echo "No.4"; ?></th>
        <th><?php echo "No.5"; ?></th>
        <th><?php echo "No.6"; ?></th>
        <th><?php echo "No.7"; ?></th>
        <th><?php echo "No.8"; ?></th>
        <th><?php echo "No.9"; ?></th>
        <th><?php echo "No.10"; ?></th>
        <th><?php echo "No.11"; ?></th>
	<th><?php echo $title_report_status; ?></th>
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
        foreach ($dataUserList as $iUser) {
            $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
        }

        $stt = 0;
        for ($i = 0, $n = count($ds); $i < $n; $i++) {
            $obj = &$ds[$i];
            ?>
            <tr>
                <td class="center"><?php echo ++$stt; ?></td>
                <td><?php echo $obj->teacher_login . " (" . $aryUser[$obj->teacher_login] . ")"; ?></td>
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
                <td style="text-align: center"><?php echo $obj->actual_score . "/" . $obj->total_score;; ?></td>
                <td style="text-align: center"><?php echo $obj->rating; ?></td>
                <td class="icon" style="text-align: center"><?php echo $obj->ranking . " "; ?>
                <td class="icon" style="text-align: center"><?php echo $obj->avg_ranking . " "; ?>
		<td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_1) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_2) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_3) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_4) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_5) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_6) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_7) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_8) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_9) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_10) ?></td>
                <td class="icon" style="text-align: center"><?php echo($obj->online_cau_hoi_11) ?></td>
		
                <td> <?php echo($obj->status == 1 ? "Sent" : "Save as draft") ?>
                </td>
            </tr>
            <?php
        }
        ?>
    </form>
    </tbody>
</table>
</center>
