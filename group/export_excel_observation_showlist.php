<?php
include "observation.processor.php";

// Export production data can be large. Prevent the XML response from being cut
// before </Workbook>, which makes Excel report the file as corrupt.
set_time_limit(0);
ini_set('memory_limit', '1024M');
ignore_user_abort(true);

$aut = getAuthorised();
checkPermissionAndExit("group_view_list");

function xmlSafe($value) {
    $value = (string)$value;

    if ($value === '') {
        return '';
    }

    if (function_exists('mb_convert_encoding')) {
        $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
    }

    // XML Spreadsheet is XML 1.0; remove characters Excel/XML cannot parse.
    $value = preg_replace('/[^\x09\x0A\x0D\x20-\x7E\x{80}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $value);

    return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function safeLower($value) {
    $value = trim((string)$value);
    if ($value === '') {
        return '';
    }
    if (function_exists('mb_strtolower')) {
        return mb_strtolower($value, 'UTF-8');
    }
    return strtolower($value);
}

function ensureList($value) {
    return (is_array($value) || $value instanceof Traversable) ? $value : array();
}

function renderColumns($widths) {
    foreach ($widths as $width) {
        echo '<Column ss:AutoFitWidth="0" ss:Width="' . (float)$width . '"/>';
    }
}

ob_start();

// Export must always start from the first page. If user exports while standing on
// page 2, 3, ... the current group_pageno would otherwise create a huge offset
// because export uses a very large page size below.
$_REQUEST['group_pageno'] = 1;
$_POST['group_pageno'] = 1;

observation_list::pageload(1000000);

$ds = isset($ds) ? ensureList($ds) : array();
$region_list = isset($region_list) ? ensureList($region_list) : array();

$isPhonicReport = (isset($_REQUEST['type_report']) && $_REQUEST['type_report'] == 'phonic');

$sql = "SELECT id, campus_name, region_id FROM fu_campus where is_deleted < 1";
$dataCampusList = ensureList($database->excute_query_return_array_list($sql));
$aryCampus = array();
$aryCampusRegionId = array();
foreach ($dataCampusList as $iCampus) {
    $aryCampus[$iCampus->id] = $iCampus->campus_name;
    $aryCampusRegionId[$iCampus->id] = isset($iCampus->region_id) ? $iCampus->region_id : '';
}

$sql = "SELECT * FROM fu_user";
$dataUserList = ensureList($database->excute_query_return_array_list($sql));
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
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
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
   <Style ss:ID="PlainHeaderStyle">
     <Font ss:Bold="1"/>
     <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
     <Borders>
       <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
     </Borders>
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

renderColumns(array(
    35, 160, 170, 90, 170, 85, 150, 75, 175, 180,
    95, 140, 100, 90, 100, 120, 80, 70, 85, 170,
    170, 135, 150, 120, 120, 115, 125, 130, 130
));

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
echo '<Cell><Data ss:Type="String">Teacher\'s confirmation</Data></Cell>';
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
    $obj = $ds[$i];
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
    $teacherConfirmation = '';

    if (!empty($obj->date_observed)) {
        $date = DateTime::createFromFormat('d/m/Y H:i', $obj->date_observed);
        if (!$date) {
            $date = DateTime::createFromFormat('d/m/Y', $obj->date_observed);
        }
        if ($date) {
            $monthObserved = $date->format('m/Y');
        }
    }

    if (isset($obj->teacher_feedback_status)) {
        if ($obj->teacher_feedback_status == 1) {
            $teacherConfirmation = 'Approved';
        } elseif ($obj->teacher_feedback_status == 2) {
            $teacherConfirmation = 'Rejected';
        } elseif ($obj->teacher_feedback_status == 3) {
            $teacherConfirmation = 'Waiting';
        }
    }

    echo '<Row>';
    echo '<Cell><Data ss:Type="Number">' . $stt . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($teacherName) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($teacherRole) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($onboardDate) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->teacher_login) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($teacherCode) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->observer_name) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($observerRole) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->group_name) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($levelOfClass) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($regionName) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($campusName) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->date_observed) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($monthObserved) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->status == 1 ? 'Sent' : 'Save as draft') . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($teacherConfirmation) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->actual_score . '/' . (isset($obj->total_score) && $obj->total_score !== '' ? $obj->total_score : '20')) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj->ranking) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->avg_ranking) ? $obj->avg_ranking : '') . '</Data></Cell>';

    if ($isPhonicReport) {
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->professional_demeanor_and_attitude) ? $obj->professional_demeanor_and_attitude : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->technology_and_resources) ? $obj->technology_and_resources : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->class_management) ? $obj->class_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->teaching_methodology) ? $obj->teaching_methodology : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->communication_and_instructions) ? $obj->communication_and_instructions : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->elicitation_techniques) ? $obj->elicitation_techniques : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->feedback_and_error_correction) ? $obj->feedback_and_error_correction : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->student_engagement) ? $obj->student_engagement : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->time_management) ? $obj->time_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->lesson_goal_achievement) ? $obj->lesson_goal_achievement : '') . '</Data></Cell>';
    } else {
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->professional_demeanor_and_attitude) ? $obj->professional_demeanor_and_attitude : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->class_preparation_and_readiness) ? $obj->class_preparation_and_readiness : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->language_proficiency) ? $obj->language_proficiency : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->lesson_aim_achievement) ? $obj->lesson_aim_achievement : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->class_management) ? $obj->class_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->class_engagement) ? $obj->class_engagement : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->time_management) ? $obj->time_management : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->giving_instruction) ? $obj->giving_instruction : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->elicitation_techniques) ? $obj->elicitation_techniques : '') . '</Data></Cell>';
        echo '<Cell><Data ss:Type="String">' . xmlSafe(isset($obj->feedback_and_error_correction) ? $obj->feedback_and_error_correction : '') . '</Data></Cell>';
    }

    echo '</Row>';
}

echo <<<XML
  </Table>
 </Worksheet>
 <Worksheet ss:Name="Summary Report">
  <Table>
XML;

renderColumns(array(
    40, 100, 95, 150, 145, 145, 160, 150, 90, 90, 90
));

echo <<<XML
    <Row>
      <Cell ss:MergeAcross="10" ss:StyleID="HeaderStyle">
        <Data ss:Type="String">Report Summary</Data>
      </Cell>
    </Row>
XML;

echo '<Row>';
echo '<Cell ss:MergeAcross="10" ss:StyleID="DataCell"><Data ss:Type="String">Date: ' . date('d-m-Y') . '</Data></Cell>';
echo '</Row>';

echo <<<XML
    <Row>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">No</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Region</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Date Export</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Numbers of teachers observed</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Number of observation reports</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Number of teachers observed by campus</Data></Cell>
      <Cell ss:MergeDown="1" ss:StyleID="HeaderStyle"><Data ss:Type="String">Number of teachers observed by TLQM</Data></Cell>
  
      <Cell ss:MergeAcross="2" ss:StyleID="HeaderStyle"><Data ss:Type="String">Detail</Data></Cell>
    </Row>
   <Row>
  <Cell ss:Index="9" ss:StyleID="HeaderStyle"><Data ss:Type="String">Approve</Data></Cell>
  <Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Waiting</Data></Cell>
  <Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Reject</Data></Cell>
</Row>
XML;

$campus_report = array();
foreach ($ds as $item) {
    $regionKey = isset($item->region_name) ? $item->region_name : '';
    $campusKey = !empty($aryCampus[$item->campus_id]) ? $aryCampus[$item->campus_id] : '';
    $reportKey = $regionKey . '||' . $campusKey;

    if (!isset($campus_report[$reportKey])) {
        $campus_report[$reportKey] = array(
            'region_name' => $regionKey,
            'campus' => $campusKey,
            'teachers_observed' => array(),
            'teachers_by_campus' => array(),
            'teachers_by_tlqm' => array(),
            'number_of_observation_reports' => 0,
            'approve' => 0,
            'waiting' => 0,
            'reject' => 0,
        );
    }

    $teacherLogin = isset($item->teacher_login) ? $item->teacher_login : '';
    if ($teacherLogin !== '') {
        $campus_report[$reportKey]['teachers_observed'][$teacherLogin] = true;
    }

    $campus_report[$reportKey]['number_of_observation_reports']++;

    if (isset($item->observer_role) && in_array($item->observer_role, array('AS', 'AF')) && $teacherLogin !== '') {
        $campus_report[$reportKey]['teachers_by_campus'][$teacherLogin] = true;
    }

    if (isset($item->observer_role) && $item->observer_role == 'HO' && $teacherLogin !== '') {
        $campus_report[$reportKey]['teachers_by_tlqm'][$teacherLogin] = true;
    }

    if (isset($item->teacher_feedback_status)) {
        if ($item->teacher_feedback_status == 1) {
            $campus_report[$reportKey]['approve']++;
        } elseif ($item->teacher_feedback_status == 2) {
            $campus_report[$reportKey]['reject']++;
        } elseif ($item->teacher_feedback_status == 3) {
            $campus_report[$reportKey]['waiting']++;
        }
    }
}

ksort($campus_report);
$stt = 0;
foreach ($campus_report as $obj) {
    $stt++;
    echo '<Row>';
    echo '<Cell><Data ss:Type="Number">' . $stt . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['region_name']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe(date('d/m/Y')) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['campus']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe(count($obj['teachers_observed'])) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['number_of_observation_reports']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe(count($obj['teachers_by_campus'])) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe(count($obj['teachers_by_tlqm'])) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['approve']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['waiting']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['reject']) . '</Data></Cell>';
    echo '</Row>';
}

echo <<<XML
  </Table>
 </Worksheet>
 <Worksheet ss:Name="BC chất lượng giáo viên">
  <Table>
XML;

renderColumns(array(130, 105, 105, 120, 100, 90));

echo <<<XML
    <Row>
      <Cell ss:MergeAcross="5" ss:StyleID="HeaderStyle">
        <Data ss:Type="String">BC ch&#7845;t l&#432;&#7907;ng gi&#225;o vi&#234;n</Data>
      </Cell>
    </Row>
    <Row>
      <Cell ss:MergeAcross="5" ss:StyleID="DataCell">
        <Data ss:Type="String">Ng&#224;y xu&#7845;t: 
XML;

echo xmlSafe(date('d/m/Y'));
echo <<<XML
        </Data>
      </Cell>
    </Row>
XML;

$regionNameToIdMap = array();
foreach ($region_list as $regionObj) {
    if (!empty($regionObj->id) && !empty($regionObj->region_name)) {
        $regionNameToIdMap[safeLower($regionObj->region_name)] = $regionObj->id;
    }
}

$buildQualityReportBucket = function () use ($region_list) {
    $bucket = array();
    foreach ($region_list as $regionObj) {
        if (!empty($regionObj->id)) {
            $bucket[$regionObj->id] = array(
                'region_id' => $regionObj->id,
                'region_name' => $regionObj->region_name,
                'xuat_sac' => 0,
                'gioi' => 0,
                'trung_binh' => 0,
                'kem' => 0,
                'tong' => 0,
            );
        }
    }
    return $bucket;
};

$resolveQualityRegionId = function ($item) use ($aryCampusRegionId, $regionNameToIdMap, $region_list) {
    $validRegionIds = array();
    foreach ($region_list as $regionObj) {
        if (!empty($regionObj->id)) {
            $validRegionIds[(string)$regionObj->id] = true;
        }
    }

    $regionId = isset($item->region_id) ? trim((string)$item->region_id) : '';
    if ($regionId !== '' && isset($validRegionIds[$regionId])) {
        return $regionId;
    }

    $campusId = isset($item->campus_id) ? trim((string)$item->campus_id) : '';
    if ($campusId !== '' && isset($aryCampusRegionId[$campusId])) {
        $campusRegionId = trim((string)$aryCampusRegionId[$campusId]);
        if ($campusRegionId !== '' && isset($validRegionIds[$campusRegionId])) {
            return $campusRegionId;
        }
    }

    $regionName = isset($item->region_name) ? trim($item->region_name) : '';
    $regionNameKey = $regionName !== '' ? safeLower($regionName) : '';
    if ($regionNameKey !== '' && isset($regionNameToIdMap[$regionNameKey])) {
        return (string)$regionNameToIdMap[$regionNameKey];
    }

    return '';
};

$parseQualityDate = function ($value) {
    $value = trim((string)$value);
    if ($value === '') {
        return null;
    }

    $formats = array('d/m/Y H:i', 'd/m/Y', 'Y-m-d H:i:s', 'Y-m-d');
    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $value);
        if ($date instanceof DateTime) {
            return $date;
        }
    }

    $timestamp = strtotime($value);
    if ($timestamp !== false) {
        $date = new DateTime();
        $date->setTimestamp($timestamp);
        return $date;
    }

    return null;
};

$normalQualityReport = $buildQualityReportBucket();
$onboardFirstMonthReport = $buildQualityReportBucket();
$onboardFirstMonthItems = array();
$distinctQualityTeachers = array();
foreach ($ds as $item) {
    $teacherLogin = isset($item->teacher_login) ? trim((string)$item->teacher_login) : '';
    if ($teacherLogin !== '') {
        $distinctQualityTeachers[$teacherLogin] = true;
    }
}

$qualityReferenceDateValue = '';
if (!empty($_REQUEST['to_date_sent'])) {
    $qualityReferenceDateValue = $_REQUEST['to_date_sent'];
} elseif (!empty($_REQUEST['to_date'])) {
    $qualityReferenceDateValue = $_REQUEST['to_date'];
}

$qualityReferenceDate = $qualityReferenceDateValue !== ''
    ? $parseQualityDate($qualityReferenceDateValue)
    : new DateTime(date('Y-m-d'));

if (!$qualityReferenceDate) {
    $qualityReferenceDate = new DateTime(date('Y-m-d'));
}

foreach ($ds as $item) {
    $regionId = $resolveQualityRegionId($item);
    if ($regionId === '') {
        continue;
    }

    $onboardDate = isset($item->onboard_date) ? $parseQualityDate($item->onboard_date) : null;

    if (!$onboardDate) {
        continue;
    }

    $daysFromOnboard = (int)$onboardDate->diff($qualityReferenceDate)->format('%r%a');
    $isFirstMonthOnboard = ($daysFromOnboard >= 0 && $daysFromOnboard <= 60);
    if ($isFirstMonthOnboard) {
        $onboardFirstMonthItems[] = $item;
    }
    $reportBucket = $isFirstMonthOnboard ? $onboardFirstMonthReport : $normalQualityReport;

    $rankingRaw = isset($item->ranking) ? trim((string)$item->ranking) : '';

    if ($rankingRaw === '' || !is_numeric($rankingRaw)) {
        if ($isFirstMonthOnboard) {
            $onboardFirstMonthReport[$regionId]['tong']++;
        } else {
            $normalQualityReport[$regionId]['tong']++;
        }
        continue;
    }

    $ranking = (float)$rankingRaw;
    if ($isFirstMonthOnboard) {
        if ($ranking == 5) {
            $onboardFirstMonthReport[$regionId]['xuat_sac']++;
        } elseif ($ranking == 4) {
            $onboardFirstMonthReport[$regionId]['gioi']++;
        } elseif ($ranking == 3) {
            $onboardFirstMonthReport[$regionId]['trung_binh']++;
        } elseif ($ranking < 3) {
            $onboardFirstMonthReport[$regionId]['kem']++;
        }
        $onboardFirstMonthReport[$regionId]['tong']++;
    } else {
        if ($ranking == 5) {
            $normalQualityReport[$regionId]['xuat_sac']++;
        } elseif ($ranking == 4) {
            $normalQualityReport[$regionId]['gioi']++;
        } elseif ($ranking == 3) {
            $normalQualityReport[$regionId]['trung_binh']++;
        } elseif ($ranking < 3) {
            $normalQualityReport[$regionId]['kem']++;
        }
        $normalQualityReport[$regionId]['tong']++;
    }
}

$totalTeachersObserved = count($distinctQualityTeachers);

echo '<Row><Cell ss:MergeAcross="5" ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">T&#7892;NG GI&#193;O VI&#202;N</Data></Cell></Row>';
echo '<Row><Cell ss:MergeAcross="5" ss:StyleID="DataCell"><Data ss:Type="Number">' . xmlSafe($totalTeachersObserved) . '</Data></Cell></Row>';
echo '<Row><Cell ss:MergeAcross="5" ss:StyleID="DataCell"><Data ss:Type="String">(trong kho&#7843;ng th&#7901;i gian l&#7885;c bao g&#7891;m c&#7843; onboard trong 60 ng&#224;y &#273;&#7847;u ti&#234;n v&#224; c&#242;n l&#7841;i)</Data></Cell></Row>';
echo '<Row></Row>';

echo '<Row><Cell ss:MergeAcross="5" ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">B&#225;o c&#225;o d&#7921; gi&#7901; GV (kh&#244;ng t&#237;nh nh&#7919;ng d&#7921; gi&#7901; c&#7911;a GV m&#7899;i onboard trong 60 ng&#224;y &#273;&#7847;u ti&#234;n)</Data></Cell></Row>';
echo '<Row>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">V&#249;ng</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Xu&#7845;t s&#7855;c (5 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Gi&#7887;i (4 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Trung b&#236;nh (3 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">K&#233;m (&lt; 3 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">T&#7893;ng</Data></Cell>';
echo '</Row>';

$normalTotals = array('xuat_sac' => 0, 'gioi' => 0, 'trung_binh' => 0, 'kem' => 0, 'tong' => 0);
foreach ($region_list as $regionObj) {
    if (empty($regionObj->id) || !isset($normalQualityReport[$regionObj->id])) {
        continue;
    }

    $obj = $normalQualityReport[$regionObj->id];
    if ($obj['tong'] <= 0) {
        continue;
    }

    $normalTotals['xuat_sac'] += $obj['xuat_sac'];
    $normalTotals['gioi'] += $obj['gioi'];
    $normalTotals['trung_binh'] += $obj['trung_binh'];
    $normalTotals['kem'] += $obj['kem'];
    $normalTotals['tong'] += $obj['tong'];

    echo '<Row>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['region_name']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['xuat_sac']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['gioi']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['trung_binh']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['kem']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['tong']) . '</Data></Cell>';
    echo '</Row>';
}

echo '<Row>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">T&#7893;ng</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($normalTotals['xuat_sac']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($normalTotals['gioi']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($normalTotals['trung_binh']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($normalTotals['kem']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($normalTotals['tong']) . '</Data></Cell>';
echo '</Row>';
echo '<Row></Row>';

echo '<Row><Cell ss:MergeAcross="5" ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Gi&#225;o vi&#234;n onboard trong 60 ng&#224;y &#273;&#7847;u ti&#234;n</Data></Cell></Row>';
echo '<Row>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">V&#249;ng</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Xu&#7845;t s&#7855;c (5 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Gi&#7887;i (4 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">Trung b&#236;nh (3 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">K&#233;m (&lt; 3 sao)</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">T&#7893;ng</Data></Cell>';
echo '</Row>';

$onboardTotals = array('xuat_sac' => 0, 'gioi' => 0, 'trung_binh' => 0, 'kem' => 0, 'tong' => 0);
foreach ($region_list as $regionObj) {
    if (empty($regionObj->id) || !isset($onboardFirstMonthReport[$regionObj->id])) {
        continue;
    }

    $obj = $onboardFirstMonthReport[$regionObj->id];
    if ($obj['tong'] <= 0) {
        continue;
    }

    $onboardTotals['xuat_sac'] += $obj['xuat_sac'];
    $onboardTotals['gioi'] += $obj['gioi'];
    $onboardTotals['trung_binh'] += $obj['trung_binh'];
    $onboardTotals['kem'] += $obj['kem'];
    $onboardTotals['tong'] += $obj['tong'];

    echo '<Row>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($obj['region_name']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['xuat_sac']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['gioi']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['trung_binh']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['kem']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($obj['tong']) . '</Data></Cell>';
    echo '</Row>';
}

echo '<Row>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="String">T&#7893;ng</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($onboardTotals['xuat_sac']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($onboardTotals['gioi']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($onboardTotals['trung_binh']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($onboardTotals['kem']) . '</Data></Cell>';
echo '<Cell ss:StyleID="PlainHeaderStyle"><Data ss:Type="Number">' . xmlSafe($onboardTotals['tong']) . '</Data></Cell>';
echo '</Row>';
$distinctTeachers = array();
foreach ($ds as $item) {
    if (!empty($item->teacher_login)) {
        $distinctTeachers[$item->teacher_login] = true;
    }
}

$criteriaSheetName = $isPhonicReport
    ? html_entity_decode('B&#225;o c&#225;o theo ti&#234;u ch&#237; CK', ENT_QUOTES, 'UTF-8')
    : html_entity_decode('B&#225;o c&#225;o theo ti&#234;u ch&#237; Other', ENT_QUOTES, 'UTF-8');
$criteriaConfig = $isPhonicReport
    ? array(
        array('label' => 'Professionalism', 'field' => 'professional_demeanor_and_attitude'),
        array('label' => 'Technology and Resources', 'field' => 'technology_and_resources'),
        array('label' => 'Class Management', 'field' => 'class_management'),
        array('label' => 'Teaching Methodology', 'field' => 'teaching_methodology'),
        array('label' => 'Communication and Instructions', 'field' => 'communication_and_instructions'),
        array('label' => 'Elicitation Techniques', 'field' => 'elicitation_techniques'),
        array('label' => 'Feedback and Error correction', 'field' => 'feedback_and_error_correction'),
        array('label' => 'Student Engagement', 'field' => 'student_engagement'),
        array('label' => 'Time Management', 'field' => 'time_management'),
        array('label' => 'Lesson goal Achievement', 'field' => 'lesson_goal_achievement'),
    )
    : array(
        array('label' => 'Professional demeanor and attitude', 'field' => 'professional_demeanor_and_attitude'),
        array('label' => 'Class preparation and readiness', 'field' => 'class_preparation_and_readiness'),
        array('label' => 'Language proficiency', 'field' => 'language_proficiency'),
        array('label' => 'Lesson aim achievement', 'field' => 'lesson_aim_achievement'),
        array('label' => 'Class management', 'field' => 'class_management'),
        array('label' => 'Class engagement', 'field' => 'class_engagement'),
        array('label' => 'Time management', 'field' => 'time_management'),
        array('label' => 'Giving instruction', 'field' => 'giving_instruction'),
        array('label' => 'Elicitation techniques', 'field' => 'elicitation_techniques'),
        array('label' => 'Feedback and error correction', 'field' => 'feedback_and_error_correction'),
    );

$eligibleCriteriaTeachers = array();
foreach ($ds as $item) {
    $teacherLogin = isset($item->teacher_login) ? trim((string)$item->teacher_login) : '';
    if ($teacherLogin === '') {
        continue;
    }

    $hasAllCriteria = true;
    foreach ($criteriaConfig as $criterion) {
        $criteriaValue = isset($item->{$criterion['field']}) ? trim((string)$item->{$criterion['field']}) : '';
        if ($criteriaValue === '') {
            $hasAllCriteria = false;
            break;
        }
    }

    if ($hasAllCriteria) {
        $eligibleCriteriaTeachers[$teacherLogin] = true;
    }
}
$totalCriteriaTeachersObserved = count($eligibleCriteriaTeachers);

$criteriaReport = array();
foreach ($criteriaConfig as $criterion) {
    $latestLowScoreByTeacher = array();

    foreach ($ds as $item) {
        $teacherLogin = isset($item->teacher_login) ? trim((string)$item->teacher_login) : '';
        $rawValue = isset($item->{$criterion['field']}) ? trim((string)$item->{$criterion['field']}) : '';

        if ($teacherLogin === '' || $rawValue === '' || !is_numeric($rawValue)) {
            continue;
        }

        $score = (float)$rawValue;
        if ($score >= 2) {
            continue;
        }

        $dateObserved = isset($item->date_observed) ? $parseQualityDate($item->date_observed) : null;
        $dateObservedTimestamp = $dateObserved ? $dateObserved->getTimestamp() : 0;
        $itemId = isset($item->id) && is_numeric($item->id) ? (int)$item->id : 0;

        if (!isset($latestLowScoreByTeacher[$teacherLogin])
            || $dateObservedTimestamp > $latestLowScoreByTeacher[$teacherLogin]['timestamp']
            || ($dateObservedTimestamp == $latestLowScoreByTeacher[$teacherLogin]['timestamp'] && $itemId > $latestLowScoreByTeacher[$teacherLogin]['id'])
        ) {
            $latestLowScoreByTeacher[$teacherLogin] = array(
                'score' => $score,
                'timestamp' => $dateObservedTimestamp,
                'id' => $itemId,
            );
        }
    }

    $onePointTeachers = 0;
    $zeroPointTeachers = 0;
    foreach ($latestLowScoreByTeacher as $teacherLowScore) {
        if ($teacherLowScore['score'] == 1) {
            $onePointTeachers++;
        } elseif ($teacherLowScore['score'] == 0) {
            $zeroPointTeachers++;
        }
    }

    $lowScoreTeacherCount = count($latestLowScoreByTeacher);
    $rate = $totalCriteriaTeachersObserved > 0
        ? ($lowScoreTeacherCount / $totalCriteriaTeachersObserved) * 100
        : 0;

    $criteriaReport[] = array(
        'criteria' => $criterion['label'],
        'one_point_teachers' => $onePointTeachers,
        'zero_point_teachers' => $zeroPointTeachers,
        'low_score_teacher_count' => $lowScoreTeacherCount,
        'rate' => $rate,
    );
}

usort($criteriaReport, function ($a, $b) {
    if ($a['low_score_teacher_count'] == $b['low_score_teacher_count']) {
        if ($a['rate'] == $b['rate']) {
            return strcmp($a['criteria'], $b['criteria']);
        }
        return ($a['rate'] < $b['rate']) ? 1 : -1;
    }
    return ($a['low_score_teacher_count'] < $b['low_score_teacher_count']) ? 1 : -1;
});
echo '</Table></Worksheet>';
echo '<Worksheet ss:Name="' . xmlSafe($criteriaSheetName) . '"><Table>';
renderColumns(array(45, 240, 170, 170, 100));
echo '<Row><Cell ss:MergeAcross="4" ss:StyleID="HeaderStyle"><Data ss:Type="String">' . xmlSafe($criteriaSheetName) . '</Data></Cell></Row>';
echo '<Row><Cell ss:MergeAcross="4" ss:StyleID="DataCell"><Data ss:Type="String">Ng&#224;y xu&#7845;t: ' . xmlSafe(date('d/m/Y')) . '</Data></Cell></Row>';
echo '<Row>';
echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Rank</Data></Cell>';
echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Criteria</Data></Cell>';
echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Low Score Teachers (1 point)</Data></Cell>';
echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Low Score Teachers (0 point)</Data></Cell>';
echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">% Rate</Data></Cell>';
echo '</Row>';

$rank = 1;
foreach ($criteriaReport as $row) {
    echo '<Row>';
    echo '<Cell><Data ss:Type="Number">' . $rank . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe($row['criteria']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($row['one_point_teachers']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="Number">' . xmlSafe($row['zero_point_teachers']) . '</Data></Cell>';
    echo '<Cell><Data ss:Type="String">' . xmlSafe(number_format($row['rate'], 2) . '%') . '</Data></Cell>';
    echo '</Row>';
    $rank++;
}

echo '<Row>';
echo '</Row>';
echo <<<XML
  </Table>
 </Worksheet>
</Workbook>
XML;

$excelContent = ob_get_clean();

if (strpos($excelContent, '</Workbook>') === false) {
    error_log('Observation export failed: generated XML is incomplete.');
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Export failed: generated Excel XML is incomplete. Please contact admin.';
    exit;
}

if (function_exists('simplexml_load_string')) {
    $previousUseErrors = libxml_use_internal_errors(true);
    $xmlCheck = simplexml_load_string($excelContent);
    if ($xmlCheck === false) {
        $messages = array();
        foreach (libxml_get_errors() as $error) {
            $messages[] = trim($error->message) . ' at line ' . $error->line;
        }
        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);
        error_log('Observation export failed: invalid XML. ' . implode(' | ', $messages));
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Export failed: generated Excel XML is invalid. Please contact admin.';
        exit;
    }
    libxml_use_internal_errors($previousUseErrors);
}

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
header("Content-Disposition: attachment; filename=Observation_List.xls");
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF";
echo $excelContent;
exit;
