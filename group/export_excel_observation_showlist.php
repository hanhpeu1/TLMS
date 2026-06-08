<?php
include "observation.processor.php";
//$sql = "SELECT c.campus_name AS campus, COUNT(*) AS `Number_of_observation_reports`, SUM(CASE WHEN o.teacher_feedback_status = 1 THEN 1 ELSE 0 END) AS Approve, SUM(CASE WHEN o.teacher_feedback_status = 3 THEN 1 ELSE 0 END) AS Waiting, SUM(CASE WHEN o.teacher_feedback_status = 2 THEN 1 ELSE 0 END) AS Reject FROM observation_teacher o INNER JOIN fu_campus c ON c.id = o.campus_id GROUP BY c.campus_name ORDER BY c.campus_name";
//$campus_report = $database->excute_query_return_array_list($sql);
//$campus_report;
//var_dump($campus_report);die;
// Thiết lập header Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Observation_List.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Thêm BOM cho UTF-8 (tránh lỗi font tiếng Việt)
echo "\xEF\xBB\xBF";

$aut = getAuthorised();
checkPermissionAndExit("group_view_list");
observation_list::pageload(1000000);
echo <<<XML

<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">

 <!-- Định nghĩa Style -->
 <Styles>
   <!-- Style cho header -->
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

   <!-- Style cho các ô dữ liệu -->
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

 <!-- Sheet 1: Observation List -->
 <Worksheet ss:Name="Observation List">
  <Table>
   <Row ss:StyleID="HeaderStyle">
      <Cell><Data ss:Type="String">NO</Data></Cell>
      <Cell><Data ss:Type="String">Teacher Name</Data></Cell>
      <Cell><Data ss:Type="String">Teacher Email</Data></Cell>
      <Cell><Data ss:Type="String">Teacher Code</Data></Cell>
      <Cell><Data ss:Type="String">Observer</Data></Cell>
      <Cell><Data ss:Type="String">Observation Template</Data></Cell>
      <Cell><Data ss:Type="String">Class Name</Data></Cell>
      <Cell><Data ss:Type="String">Campus</Data></Cell>
      <Cell><Data ss:Type="String">Date Observed</Data></Cell>
      <Cell><Data ss:Type="String">Report Status</Data></Cell>
      <Cell><Data ss:Type="String">Teacher's confirmation</Data></Cell>
      <Cell><Data ss:Type="String">Actual Score</Data></Cell>
      <Cell><Data ss:Type="String">RANKING</Data></Cell>
      <Cell><Data ss:Type="String">Professional demeanor and attitude</Data></Cell>
      <Cell><Data ss:Type="String">Class preparation and readiness</Data></Cell>
      <Cell><Data ss:Type="String">Language proficiency</Data></Cell>
      <Cell><Data ss:Type="String">Lesson aim achievement</Data></Cell>
      <Cell><Data ss:Type="String">Class management</Data></Cell>
      <Cell><Data ss:Type="String">Class engagement</Data></Cell>
      <Cell><Data ss:Type="String">Time management</Data></Cell>
      <Cell><Data ss:Type="String">Giving instruction</Data></Cell>
      <Cell><Data ss:Type="String">Elicitation techniques</Data></Cell>
      <Cell><Data ss:Type="String">Feedback and error correction</Data></Cell>
    </Row>


XML;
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
    $stt = $i + 1;

    echo '<Row>';

    echo '<Cell><Data ss:Type="Number">' . $stt . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $aryUser[$obj->teacher_login] . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->teacher_login . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $aryCode[$obj->teacher_login] . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->observer_name . '</Data></Cell>';

    // Observation Template
    $template = '';
    switch ($obj->observation_template) {
        case '1': $template = 'Offline'; break;
        case '0': $template = 'Online'; break;
        case '2': $template = 'FLEX-TIME'; break;
    }
    echo '<Cell><Data ss:Type="String">' . $template . '</Data></Cell>';

    echo '<Cell><Data ss:Type="String">' . htmlspecialchars($obj->group_name) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $aryCampus[$obj->campus_id] . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->date_observed . '</Data></Cell>';

    echo '<Cell><Data ss:Type="String">' . ($obj->status == 1 ? 'Sent' : 'Save as draft') . '</Data></Cell>';

    // Feedback status
    $feedback = '';
    if ($obj->teacher_feedback_status == 1) $feedback = 'Approve';
    elseif ($obj->teacher_feedback_status == 2) $feedback = 'Reject';
    elseif ($obj->teacher_feedback_status == 3) $feedback = 'Waiting';
    echo '<Cell><Data ss:Type="String">' . $feedback . '</Data></Cell>';

    echo '<Cell><Data ss:Type="String">' . $obj->actual_score . '/' . $obj->total_score . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->ranking . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->professional_demeanor_and_attitude . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->class_preparation_and_readiness . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->language_proficiency . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->lesson_aim_achievement . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->class_management . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->class_engagement . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->time_management . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->giving_instruction . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->elicitation_techniques . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . $obj->feedback_and_error_correction . '</Data></Cell>';

    echo '</Row>';
}


echo <<<XML
  </Table>
 </Worksheet>

 <!-- SHEET 2: Summary -->
<Worksheet ss:Name="Summary Report">
  <Table>

    <!-- Tiêu đề chính -->
    <Row>
      <Cell ss:MergeAcross="5" ss:StyleID="HeaderStyle">
        <Data ss:Type="String">Report Summary</Data>
      </Cell>
    </Row>
XML;
    echo '<Row>';
    echo '  <Cell ss:MergeAcross="5" ss:StyleID="DataCell">';
    echo '    <Data ss:Type="String">Date: ' . date('d-m-Y') . '</Data>';
    echo '  </Cell>';
    echo '</Row>';
echo <<<XML
    <!-- Header chính -->
    <Row>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">No</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Number of observation reports</Data></Cell>
      <Cell ss:MergeAcross="2" ss:StyleID="HeaderStyle">
        <Data ss:Type="String">Detail</Data>
      </Cell>
    </Row>

    <!-- Header con -->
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

