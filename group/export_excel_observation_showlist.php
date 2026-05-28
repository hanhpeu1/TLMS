<?php
include "observation.processor.php";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Observation_List.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "\xEF\xBB\xBF";

$aut = getAuthorised();
checkPermissionAndExit("group_view_list");
observation_list::pageload(1000000);

$isPhonicReport = (isset($_REQUEST['type_report']) && $_REQUEST['type_report'] == 'phonic');

$sql = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
$dataCampusList = $database->excute_query_return_array_list($sql);
$aryCampus = array();
foreach ($dataCampusList as $iCampus) {
    $aryCampus[$iCampus->id] = $iCampus->campus_name;
}

$sql = "SELECT * FROM fu_user";
$dataUserList = $database->excute_query_return_array_list($sql);
$aryUser = array();
$aryCode = array();
foreach ($dataUserList as $iUser) {
    $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
    $aryCode[$iUser->user_login] = $iUser->ma_nguoi_dung;
}

$type_of_teaching_contract_list = array(
    0 => '----',
    1 => 'Full-time Foreign Teacher (Package 80h)',
    2 => 'Full-time Foreign Teacher (Package 90h)',
    3 => 'Full-time Foreign Teacher (Min 50h)',
    4 => 'Part-time Foreign Teacher',
    5 => 'Part-Time Viet Teacher Aca-IELTS',
    6 => 'Full-Time Viet Teacher Aca-IELTS',
    7 => 'Full-Time Grammar Teacher',
);

echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
 <Styles>
   <Style ss:ID="HeaderStyle">
     <Font ss:Bold="1"/>
     <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
     <Borders>
       <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
     </Borders>
     <Interior ss:Color="#DCE6F1" ss:Pattern="Solid"/>
   </Style>
   <Style ss:ID="DataCell">
     <Borders>
       <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
     </Borders>
     <Alignment ss:Vertical="Center"/>
   </Style>
 </Styles>
 <Worksheet ss:Name="Observation List">
  <Table>
XML;

echo '<Row ss:StyleID="HeaderStyle">';
echo '<Cell><Data ss:Type="String">NO</Data></Cell>';
echo '<Cell><Data ss:Type="String">Teacher Name</Data></Cell>';
echo '<Cell><Data ss:Type="String">Teacher Role</Data></Cell>';
echo '<Cell><Data ss:Type="String">Onboard date</Data></Cell>';
echo '<Cell><Data ss:Type="String">Teacher Email</Data></Cell>';
echo '<Cell><Data ss:Type="String">Teacher Code</Data></Cell>';
echo '<Cell><Data ss:Type="String">Observer</Data></Cell>';
echo '<Cell><Data ss:Type="String">Observer Role</Data></Cell>';
echo '<Cell><Data ss:Type="String">Class Name</Data></Cell>';
echo '<Cell><Data ss:Type="String">Level of class</Data></Cell>';
echo '<Cell><Data ss:Type="String">Region</Data></Cell>';
echo '<Cell><Data ss:Type="String">Campus</Data></Cell>';
echo '<Cell><Data ss:Type="String">Date Observed</Data></Cell>';
echo '<Cell><Data ss:Type="String">Month Observed</Data></Cell>';
echo '<Cell><Data ss:Type="String">Report Status</Data></Cell>';
echo '<Cell><Data ss:Type="String">Action</Data></Cell>';
echo '<Cell><Data ss:Type="String">Actual Score</Data></Cell>';
echo '<Cell><Data ss:Type="String">Ranking</Data></Cell>';
echo '<Cell><Data ss:Type="String">Avg Ranking</Data></Cell>';

if ($isPhonicReport) {
    echo '<Cell><Data ss:Type="String">Professionalism</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Technology and Resources</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Class Management</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Teaching Methodology</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Communication and Instructions</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Elicitation Techniques</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Feedback and Error correction</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Student Engagement</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Time Management</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Lesson goal Achievement</Data></Cell>';
} else {
    echo '<Cell><Data ss:Type="String">Professional Demeanor and Attitude</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Class Preparation and Readiness</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Language Proficiency</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Lesson Aim Achievement</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Class Management</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Class Engagement</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Time Management</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Giving Instructions</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Elicitation Techniques</Data></Cell>';
    echo '<Cell><Data ss:Type="String">Feedback and Error correction</Data></Cell>';
}

echo '</Row>';

$stt = 0;
for ($i = 0, $n = count($ds); $i < $n; $i++) {
    $obj = &$ds[$i];
    $stt = $i + 1;

    $teacherName = !empty($aryUser[$obj->teacher_login]) ? $aryUser[$obj->teacher_login] : $obj->teacher_name;
    $teacherCode = !empty($aryCode[$obj->teacher_login]) ? $aryCode[$obj->teacher_login] : '';
    $campusName = !empty($aryCampus[$obj->campus_id]) ? $aryCampus[$obj->campus_id] : '';
    $teacherRole = isset($type_of_teaching_contract_list[$obj->teacher_role]) ? $type_of_teaching_contract_list[$obj->teacher_role] : '';
    $observerRole = isset($obj->observer_role) ? $obj->observer_role : '';
    $levelOfClass = isset($obj->syllabus_name) ? $obj->syllabus_name : '';
    $regionName = isset($obj->region_name) ? $obj->region_name : '';
    $onboardDate = isset($obj->onboard_date) ? $obj->onboard_date : '';
    $monthObserved = '';

    if (!empty($obj->date_observed)) {
        $date = DateTime::createFromFormat('d/m/Y H:i', $obj->date_observed);
        if (!$date) {
            $date = DateTime::createFromFormat('d/m/Y', $obj->date_observed);
        }
        if ($date) {
            $monthObserved = $date->format('m/Y');
        }
    }

    $actionText = '';
    if ($obj->teacher_feedback_status == 1) {
        $actionText = 'Approve';
    } elseif ($obj->teacher_feedback_status == 2) {
        $actionText = 'Edit/Delete';
    } elseif ($obj->teacher_feedback_status == 3) {
        $actionText = 'Edit/Delete';
    } else {
        $actionText = 'Edit/Delete';
    }

    echo '<Row>';
    echo '<Cell><Data ss:Type="Number">' . $stt . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($teacherName) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($teacherRole) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($onboardDate) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->teacher_login) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($teacherCode) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->observer_name) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($observerRole) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->group_name) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($levelOfClass) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($regionName) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($campusName) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->date_observed) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($monthObserved) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->status == 1 ? 'Sent' : 'Save as draft') . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($actionText) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->actual_score . '/20') . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->ranking) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->avg_ranking) ? $obj->avg_ranking : '') . '</Data></Cell>';

    if ($isPhonicReport) {
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->professional_demeanor_and_attitude) ? $obj->professional_demeanor_and_attitude : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->technology_and_resources) ? $obj->technology_and_resources : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->class_management) ? $obj->class_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->teaching_methodology) ? $obj->teaching_methodology : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->communication_and_instructions) ? $obj->communication_and_instructions : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->elicitation_techniques) ? $obj->elicitation_techniques : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->feedback_and_error_correction) ? $obj->feedback_and_error_correction : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->student_engagement) ? $obj->student_engagement : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->time_management) ? $obj->time_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->lesson_goal_achievement) ? $obj->lesson_goal_achievement : '') . '</Data></Cell>';
    } else {
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->professional_demeanor_and_attitude) ? $obj->professional_demeanor_and_attitude : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->class_preparation_and_readiness) ? $obj->class_preparation_and_readiness : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->language_proficiency) ? $obj->language_proficiency : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->lesson_aim_achievement) ? $obj->lesson_aim_achievement : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->class_management) ? $obj->class_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->class_engagement) ? $obj->class_engagement : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->time_management) ? $obj->time_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->giving_instruction) ? $obj->giving_instruction : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->elicitation_techniques) ? $obj->elicitation_techniques : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . htmlspecialchars(isset($obj->feedback_and_error_correction) ? $obj->feedback_and_error_correction : '') . '</Data></Cell>';
    }

    echo '</Row>';
}

echo <<<XML
  </Table>
 </Worksheet>
 <Worksheet ss:Name="Summary Report">
  <Table>
    <Row>
      <Cell ss:MergeAcross="5" ss:StyleID="HeaderStyle">
        <Data ss:Type="String">Report Summary</Data>
      </Cell>
    </Row>
XML;

echo '<Row>';
echo '<Cell ss:MergeAcross="5" ss:StyleID="DataCell"><Data ss:Type="String">Date: ' . date('d-m-Y') . '</Data></Cell>';
echo '</Row>';

echo <<<XML
    <Row>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">No</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Number of observation reports</Data></Cell>
      <Cell ss:MergeAcross="2" ss:StyleID="HeaderStyle"><Data ss:Type="String">Detail</Data></Cell>
    </Row>
    <Row>
      <Cell ss:Index="4" ss:StyleID="HeaderStyle"><Data ss:Type="String">Approve</Data></Cell>
      <Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Waiting</Data></Cell>
      <Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Reject</Data></Cell>
    </Row>
XML;

$sql = "SELECT c.campus_name AS campus, COUNT(*) AS `Number_of_observation_reports`, SUM(CASE WHEN o.teacher_feedback_status = 1 THEN 1 ELSE 0 END) AS Approve, SUM(CASE WHEN o.teacher_feedback_status = 3 THEN 1 ELSE 0 END) AS Waiting, SUM(CASE WHEN o.teacher_feedback_status = 2 THEN 1 ELSE 0 END) AS Reject FROM observation_teacher o INNER JOIN fu_campus c ON c.id = o.campus_id GROUP BY c.campus_name ORDER BY c.campus_name";
$campus_report = $database->excute_query_return_array_list($sql);
foreach ($campus_report as $key => $obj) {
    $stt = $key + 1;
    echo '<Row>';
    echo '<Cell><Data ss:Type="Number">' . $stt . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->campus) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->Number_of_observation_reports) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->Approve) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->Waiting) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->Reject) . '</Data></Cell>';
    echo '</Row>';
}

echo <<<XML
  </Table>
 </Worksheet>
</Workbook>
XML;
