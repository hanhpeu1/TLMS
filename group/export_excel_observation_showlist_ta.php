<?php
/**
 * Export Observation List for TA to Excel (.xls) with UTF-8 support for Vietnamese fonts.
 * Fixes garbled characters by adding BOM and using Tahoma font.
 */

$title_ta = 'TA';
include "observation_ta.processor.php";

// HTTP headers for Excel export
header('Content-type: text/html; charset=UTF-8');
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Observation_List.xls");
header("Pragma: public");
header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
header("Expires: 0");

// Add UTF-8 BOM to ensure Excel detects encoding correctly (fixes Vietnamese font issues)
echo "\xEF\xBB\xBF";

$aut = getAuthorised();
checkPermissionAndExit("group_view_list");
observation_list_ta::pageload(1000000);
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Observation List</title>
    <style>
        body {
            font-family: 'Tahoma', 'Times New Roman', Arial, sans-serif;
            font-size: 11px;
        }
        table {
            font-family: 'Tahoma', 'Times New Roman', Arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            font-family: 'Tahoma', 'Times New Roman', Arial, sans-serif;
            padding: 5px;
            text-align: left;
            border: 1px solid #000;
        }
        .center { text-align: center; }
        .icon { text-align: center; }
        thead th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
    </style>
</head>
<body>
<table border="1">
    <thead>
    <tr>
        <th>No</th>
        <th>TA NAME</th>
        <th>TA EMAIL</th>
        <th>TA CODE</th>
        <th>OBSERVER</th>
        <th>OBSERVATION TEMPLATE</th>
        <th>CLASS NAME</th>
        <th>CAMPUS</th>
        <th>DATE OBSERVED</th>
        <th>ACTUAL SCORE</th>
        <th>RATING</th>
        <th>RANKING</th>
        <th>AVG RANKING</th>
        <th>STAFFING CONTROL</th>
        <th>PROFESSIONALISM</th>
        <th>ATTITUDE & COMMUNICATION</th>
        <th>LANGUAGE PROFICIENCY</th>
        <th>SUPPORT & COOPERATION WITH TEACHERS & AF</th>
        <th>STUDENT SUPPORT & INTERACTION</th>
        <th>REPORT STATUS</th>
    </tr>
    </thead>
    <tbody>
    <?php
    // Fetch campus data
    $sql = "SELECT id, campus_name FROM fu_campus WHERE is_deleted < 1";
    $dataCampusList = $database->excute_query_return_array_list($sql);
    $aryCampus = array();
    foreach ($dataCampusList as $iCampus) {
        $aryCampus[$iCampus->id] = $iCampus->campus_name;
    }

    // Fetch user data
    $sql = "SELECT * FROM fu_user";
    $dataUserList = $database->excute_query_return_array_list($sql);
    $aryUser = array();
    $aryCode = array();
    foreach ($dataUserList as $iUser) {
        $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
        $aryCode[$iUser->user_login] = $iUser->ma_nguoi_dung;
    }

    // Output data rows
    $stt = 0;
    for ($i = 0, $n = count($ds); $i < $n; $i++) {
        $obj = $ds[$i];
        $campus_name = isset($aryCampus[$obj->campus_id]) ? $aryCampus[$obj->campus_id] : '';

        // Determine observation template
        $template = '';
        switch ($obj->observation_template) {
            case '1': $template = 'Offline'; break;
            case '0': $template = 'Online'; break;
            case '2': $template = 'FLEX-TIME'; break;
            default: $template = ''; break;
        }

        $status = ($obj->status == 1 ? 'Sent' : 'Save as draft');
        ?>
        <tr>
            <td class="center"><?php echo ++$stt; ?></td>
            <td><?php echo htmlspecialchars($obj->ta_name, ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($obj->ta_email, ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($aryCode[$obj->ta_login], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($obj->observer_name, ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo $template; ?></td>
            <td><?php echo htmlspecialchars($obj->group_name, ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?php echo htmlspecialchars($campus_name, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="center"><?php echo htmlspecialchars($obj->date_observed, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="center"><?php echo htmlspecialchars($obj->actual_score . '/' . $obj->total_score, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->rating, ENT_QUOTES, 'UTF-8'); ?></td>

            <td class="icon"><?php echo htmlspecialchars($obj->ranking, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->avg_ranking, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->ta_staffing_control, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->professionalism, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->attitude_communication, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->language_proficiency, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->support_cooperation, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="icon"><?php echo htmlspecialchars($obj->student_support, ENT_QUOTES, 'UTF-8'); ?></td>
            <td class="center"><?php echo $status; ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</body>
</html>