<?php
include "resource.inc";
header('Content-type: text/html; charset=UTF-8');
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=ObservationReport.xls");

$campus_id = $_REQUEST['campus_id'];
$group_id  = $_REQUEST['group_id'];
$ranking   = $_REQUEST['ranking'];
$teacher   = $_REQUEST['teacher'];

$where = "1 = 1 ";

if (!empty($campus_id)) {
    $where .= " and campus_id = $campus_id ";
}
if (!empty($group_id)) {
    $where .= " and group_id = $group_id ";
}
if (!empty($ranking)) {
    $where .= " and avg_ranking = $ranking ";
}
if (!empty($teacher)) {
    $where .= " and teacher = $teacher ";
}

$sql = "select * from observation_teacher where $where ORDER BY id ASC";
$ds  = $database->excute_query_return_array_list($sql);

?>
<table>
    <thead>
    <tr>
        <th><?php echo _("No"); ?> </th>
        <th><?php echo _("Teacher"); ?></th>
        <th><?php echo _("Observation Template"); ?></th>
        <th><?php echo _("Class Name"); ?> </th>
        <th><?php echo _("Campus"); ?></th>
        <th><?php echo _("<?php echo $title_observation_date_observed; ?>"); ?></th>
        <th><?php echo _("Actual Score"); ?></th>
        <th><?php echo _("Rating"); ?></th>
        <th><?php echo _("Ranking"); ?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    $stt            = 0;
    $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
    $dataCampusList = $database->excute_query_return_array_list($sql);
    $aryCampus      = array();
    foreach ($dataCampusList as $iCampus) {
        $aryCampus[$iCampus->id] = $iCampus->campus_name;
    }
    for ($i = 0; $i < count($ds); $i++) {
        $obj  = $ds[$i];
        ?>
        <tr>
            <td class="center"><?php echo ++$stt; ?></td>
            <td><?php echo $obj->teacher_login; ?></td>
            <td> <?php echo($obj->observation_template == 1 ? "Offline" : "Online") ?></td>
            <td>
               <?php echo htmlspecialchars($obj->group_name) ?>
            </td>
            <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
            <td style="text-align: center"><?php echo $obj->date_observed; ?></td>
            <td style="text-align: center"><?php echo $obj->actual_score . "/" . $obj->total_score;; ?></td>
            <td style="text-align: center"><?php echo $obj->rating; ?></td>
            <td style="text-align: center"><?php echo $obj->avg_ranking . " sao"; ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
