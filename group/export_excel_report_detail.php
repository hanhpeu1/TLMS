<?php
include "observation.processor.php";

set_time_limit(0);
ini_set('memory_limit', '512M');
ignore_user_abort(true);

checkPermissionAndExit("group_view_list");

function report_detail_export_xml_safe($value)
{
    $value = (string)$value;
    if ($value === '') {
        return '';
    }

    if (function_exists('mb_convert_encoding')) {
        $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');
    }

    $value = preg_replace('/[^\x09\x0A\x0D\x20-\x7E\x{80}-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $value);
    return htmlspecialchars($value, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function report_detail_export_parse_date($value)
{
    $value = trim((string)$value);
    if ($value === '') {
        return null;
    }

    $formats = array('d/m/Y', 'Y-m-d');
    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $value);
        if ($date instanceof DateTime && $date->format($format) === $value) {
            $date->setTime(0, 0, 0);
            return $date;
        }
    }

    return null;
}

function report_detail_export_number($value)
{
    return number_format((float)$value, 0, ',', '.');
}

function report_detail_export_percent_value($value, $total)
{
    if ((float)$total <= 0) {
        return 0;
    }

    return round((((float)$value / (float)$total) * 100), 2);
}

function report_detail_export_percent($value, $total)
{
    return number_format(report_detail_export_percent_value($value, $total), 2, ',', '.') . '%';
}

function report_detail_export_render_columns($widths)
{
    foreach ($widths as $width) {
        echo '<Column ss:AutoFitWidth="0" ss:Width="' . (float)$width . '"/>';
    }
}

function report_detail_export_build_empty_criteria_counts($criteriaConfig)
{
    $counts = array();
    foreach ($criteriaConfig as $criterion) {
        $criterionField = isset($criterion['field']) ? (string)$criterion['field'] : '';
        if ($criterionField === '') {
            continue;
        }
        $counts[$criterionField] = 0;
    }

    return $counts;
}

$fromDateObject = report_detail_export_parse_date(isset($_REQUEST['from_date']) ? $_REQUEST['from_date'] : '');
$toDateObject = report_detail_export_parse_date(isset($_REQUEST['to_date']) ? $_REQUEST['to_date'] : '');
$fromDateSendRequest = isset($_REQUEST['from_date_send'])
    ? $_REQUEST['from_date_send']
    : (isset($_REQUEST['from_date_sent']) ? $_REQUEST['from_date_sent'] : '');
$toDateSendRequest = isset($_REQUEST['to_date_send'])
    ? $_REQUEST['to_date_send']
    : (isset($_REQUEST['to_date_sent']) ? $_REQUEST['to_date_sent'] : '');
$fromDateSendObject = report_detail_export_parse_date($fromDateSendRequest);
$toDateSendObject = report_detail_export_parse_date($toDateSendRequest);

if ($fromDateObject instanceof DateTime && $toDateObject instanceof DateTime && $fromDateObject > $toDateObject) {
    $swapDate = $fromDateObject;
    $fromDateObject = $toDateObject;
    $toDateObject = $swapDate;
}
if ($fromDateSendObject instanceof DateTime && $toDateSendObject instanceof DateTime && $fromDateSendObject > $toDateSendObject) {
    $swapDate = $fromDateSendObject;
    $fromDateSendObject = $toDateSendObject;
    $toDateSendObject = $swapDate;
}

$fromDateValue = ($fromDateObject instanceof DateTime) ? $fromDateObject->format('d/m/Y') : '';
$toDateValue = ($toDateObject instanceof DateTime) ? $toDateObject->format('d/m/Y') : '';
$fromDateSql = ($fromDateObject instanceof DateTime) ? $fromDateObject->format('Y-m-d') : '';
$toDateSql = ($toDateObject instanceof DateTime) ? $toDateObject->format('Y-m-d') : '';
$toDateExclusiveSql = '';
if ($toDateObject instanceof DateTime) {
    $toDateExclusiveObject = clone $toDateObject;
    $toDateExclusiveObject->modify('+1 day');
    $toDateExclusiveSql = $toDateExclusiveObject->format('Y-m-d');
}
$fromDateSendValue = ($fromDateSendObject instanceof DateTime) ? $fromDateSendObject->format('d/m/Y') : '';
$toDateSendValue = ($toDateSendObject instanceof DateTime) ? $toDateSendObject->format('d/m/Y') : '';
$fromDateSendSql = ($fromDateSendObject instanceof DateTime) ? $fromDateSendObject->format('Y-m-d') : '';
$toDateSendSql = ($toDateSendObject instanceof DateTime) ? $toDateSendObject->format('Y-m-d') : '';
$selectedCampusId = isset($_REQUEST['campus_id']) ? (int)$_REQUEST['campus_id'] : 0;
$selectedReportView = isset($_REQUEST['report_view']) ? trim((string)$_REQUEST['report_view']) : 'observer_detail';
if (!in_array($selectedReportView, array('observer_detail', 'observer_program_summary', 'system_summary', 'probation_detail', 'weak_criteria_detail', 'weak_criteria_ck_detail'))) {
    $selectedReportView = 'observer_detail';
}
$probationReferenceDateObject = ($toDateObject instanceof DateTime)
    ? clone $toDateObject
    : new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
$probationReferenceDateSql = $probationReferenceDateObject->format('Y-m-d');
$userLogin = $_SESSION['UserName'];

if ($checkPermissionConnectAllData) {
    $campusSql = "SELECT id, campus_name FROM fu_campus WHERE is_deleted < 1 ORDER BY campus_name ASC";
    $dataCampusOfUser = $database->excute_query_return_array_list($campusSql);
} else {
    $campusSql = "SELECT a.id, a.campus_name
                  FROM fu_campus a
                  INNER JOIN fu_user_campus b ON a.id = b.campus_id
                  WHERE b.user_login = '$userLogin' AND a.is_deleted < 1
                  ORDER BY a.campus_name ASC";
    $dataCampusOfUser = $database->excute_query_return_array_list($campusSql);
}

if (!is_array($dataCampusOfUser)) {
    $dataCampusOfUser = array();
}

$campusNameMap = array();
$allowedCampusIds = array();
foreach ($dataCampusOfUser as $campus) {
    $campusId = (int)$campus->id;
    $campusNameMap[$campusId] = $campus->campus_name;
    $allowedCampusIds[] = $campusId;
}

if (!$checkPermissionConnectAllData && $selectedCampusId > 0 && !in_array($selectedCampusId, $allowedCampusIds)) {
    $selectedCampusId = 0;
}

$accessibleCampusIds = array();
if ($selectedCampusId > 0) {
    $accessibleCampusIds[] = $selectedCampusId;
} elseif (!$checkPermissionConnectAllData) {
    $accessibleCampusIds = $allowedCampusIds;
}

$observedDateExpression = "COALESCE(
    STR_TO_DATE(TRIM(ot.date_observed), '%d/%m/%Y %H:%i:%s'),
    STR_TO_DATE(TRIM(ot.date_observed), '%d/%m/%Y %H:%i'),
    STR_TO_DATE(TRIM(ot.date_observed), '%d/%m/%Y'),
    STR_TO_DATE(TRIM(ot.date_observed), '%Y-%m-%d %H:%i:%s'),
    STR_TO_DATE(TRIM(ot.date_observed), '%Y-%m-%d %H:%i'),
    STR_TO_DATE(TRIM(ot.date_observed), '%Y-%m-%d')
)";
$onboardDateExpression = "COALESCE(
    STR_TO_DATE(ot.onboard_date, '%Y-%m-%d'),
    STR_TO_DATE(ot.onboard_date, '%Y-%m-%d %H:%i:%s'),
    STR_TO_DATE(ot.onboard_date, '%d/%m/%Y')
)";
$sentStartDateExpression = "DATE(ot.sent_start_date)";
$weakCriteriaDefaultDetailConfig = array(
    array('field' => 'professional_demeanor_and_attitude', 'label' => 'Professional demeanor and attitude', 'percent_label' => '% (C/W)'),
    array('field' => 'class_preparation_and_readiness', 'label' => 'Class preparation and readiness', 'percent_label' => '% (E/W)'),
    array('field' => 'language_proficiency', 'label' => 'Language proficiency', 'percent_label' => '% (G/W)'),
    array('field' => 'lesson_aim_achievement', 'label' => 'Lesson aim achievement', 'percent_label' => '% (I/W)'),
    array('field' => 'class_management', 'label' => 'Class management', 'percent_label' => '% (L/W)'),
    array('field' => 'class_engagement', 'label' => 'Class engagement', 'percent_label' => '% (M/W)'),
    array('field' => 'time_management', 'label' => 'Time management', 'percent_label' => '% (O/W)'),
    array('field' => 'giving_instruction', 'label' => 'Giving instruction', 'percent_label' => '% (Q/W)'),
    array('field' => 'elicitation_techniques', 'label' => 'Elicitation techniques', 'percent_label' => '% (S/W)'),
    array('field' => 'feedback_and_error_correction', 'label' => 'Feedback and error correction', 'percent_label' => '% (U/W)'),
);
$weakCriteriaCkDetailConfig = array(
    array('field' => 'student_engagement', 'label' => 'Student Engagement', 'percent_label' => '%'),
    array('field' => 'elicitation_techniques', 'label' => 'Elicitation Techniques', 'percent_label' => '%'),
    array('field' => 'feedback_and_error_correction', 'label' => 'Feedback and Error correction', 'percent_label' => '%'),
    array('field' => 'teaching_methodology', 'label' => 'Teaching Methodology', 'percent_label' => '%'),
    array('field' => 'communication_and_instructions', 'label' => 'Communication and Instructions', 'percent_label' => '%'),
    array('field' => 'class_management', 'label' => 'Class Management', 'percent_label' => '%'),
    array('field' => 'time_management', 'label' => 'Time Management', 'percent_label' => '%'),
    array('field' => 'lesson_goal_achievement', 'label' => 'Lesson goal Achievement', 'percent_label' => '%'),
    array('field' => 'professional_demeanor_and_attitude', 'label' => 'Professionalism', 'percent_label' => '%'),
    array('field' => 'technology_and_resources', 'label' => 'Technology and Resources', 'percent_label' => '%'),
);
$weakCriteriaDetailViews = array('weak_criteria_detail', 'weak_criteria_ck_detail');
$isWeakCriteriaDetailView = in_array($selectedReportView, $weakCriteriaDetailViews, true);
$weakCriteriaDetailConfig = $weakCriteriaDefaultDetailConfig;
$weakCriteriaDetailTypeReport = 'default';
$weakCriteriaDetailExportTitle = 'TỔNG HỢP ĐIỂM YẾU CỦA GIÁO VIÊN THEO CHƯƠNG TRÌNH CŨ (DEFAULT)';
$weakCriteriaDetailEmptyMessage = 'Không có dữ liệu theo bộ lọc đã chọn.';
if ($selectedReportView === 'weak_criteria_ck_detail') {
    $weakCriteriaDetailConfig = $weakCriteriaCkDetailConfig;
    $weakCriteriaDetailTypeReport = 'phonic';
    $weakCriteriaDetailExportTitle = 'TỔNG HỢP ĐỂM YẾU CỦA GIÁO VIÊN THEO CHƯƠNG TRÌNH MỚI (CK)';
    $weakCriteriaDetailEmptyMessage = 'Không có dữ liệu theo bộ lọc đã chọn.';
}

$detailWhere = array(
    "ot.type_report IN ('default', 'phonic')",
    "$observedDateExpression IS NOT NULL"
);
if ($selectedReportView === 'observer_detail') {
    $detailWhere[] = "ot.observer_role = 'HO'";
}

if ($fromDateSql !== '') {
    $detailWhere[] = "$observedDateExpression >= '$fromDateSql'";
}
if ($toDateExclusiveSql !== '') {
    $detailWhere[] = "$observedDateExpression < '$toDateExclusiveSql'";
}
if ($fromDateSendSql !== '') {
    $detailWhere[] = "$sentStartDateExpression >= '$fromDateSendSql'";
}
if ($toDateSendSql !== '') {
    $detailWhere[] = "$sentStartDateExpression <= '$toDateSendSql'";
}
if ($selectedCampusId > 0) {
    $detailWhere[] = "ot.campus_id = " . $selectedCampusId;
} elseif (!$checkPermissionConnectAllData) {
    if (!empty($accessibleCampusIds)) {
        $detailWhere[] = "ot.campus_id IN (" . implode(',', $accessibleCampusIds) . ")";
    } else {
        $detailWhere[] = "1 = 0";
    }
}

$detailSql = "SELECT
                CASE
                    WHEN ot.region_id IS NOT NULL
                         AND ot.region_id <> ''
                         AND ot.region_id <> 0 THEN ot.region_id
                    WHEN fc.region_id IS NOT NULL
                         AND fc.region_id <> 0 THEN fc.region_id
                    ELSE 999999
                END AS region_sort,
                COALESCE(
                    NULLIF(TRIM(ot.region_name), ''),
                    NULLIF(TRIM(fr.region_name), ''),
                    'Chưa xác định'
                ) AS region_name,
                IFNULL(fc.id, 999999) AS campus_sort,
                COALESCE(NULLIF(TRIM(fc.campus_name), ''), 'Chưa xác định') AS campus_name,
                COALESCE(
                    NULLIF(TRIM(ot.observer_name), ''),
                    NULLIF(TRIM(ot.observer_login), ''),
                    'Chưa xác định'
                ) AS observer_name,
                SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 13 THEN 1 ELSE 0 END) AS star2_count,
                SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 13 AND CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 16 THEN 1 ELSE 0 END) AS star3_count,
                SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 16 AND CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 19 THEN 1 ELSE 0 END) AS star4_count,
                SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 19 THEN 1 ELSE 0 END) AS star5_count,
                COUNT(*) AS total_records
             FROM observation_teacher ot
             LEFT JOIN fu_campus fc ON ot.campus_id = fc.id
             LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
             WHERE " . implode(' AND ', $detailWhere) . "
             GROUP BY
                CASE
                    WHEN ot.region_id IS NOT NULL
                         AND ot.region_id <> ''
                         AND ot.region_id <> 0 THEN ot.region_id
                    WHEN fc.region_id IS NOT NULL
                         AND fc.region_id <> 0 THEN fc.region_id
                    ELSE 999999
                END,
                COALESCE(
                    NULLIF(TRIM(ot.region_name), ''),
                    NULLIF(TRIM(fr.region_name), ''),
                    'Chưa xác định'
                ),
                IFNULL(fc.id, 999999),
                COALESCE(NULLIF(TRIM(fc.campus_name), ''), 'Chưa xác định'),
                COALESCE(
                    NULLIF(TRIM(ot.observer_name), ''),
                    NULLIF(TRIM(ot.observer_login), ''),
                    'Chưa xác định'
                )
             ORDER BY
                CAST(region_sort AS UNSIGNED) ASC,
                campus_sort ASC,
                observer_name ASC";

$detailRows = $database->excute_query_return_array_list($detailSql);
if (!is_array($detailRows)) {
    $detailRows = array();
}

$reportData = array();
$grandTotals = array(
    'star2_count' => 0,
    'star3_count' => 0,
    'star4_count' => 0,
    'star5_count' => 0,
    'total_records' => 0,
);
foreach ($detailRows as $detailRow) {
    $regionSort = isset($detailRow->region_sort) ? trim((string)$detailRow->region_sort) : '999999';
    $regionName = isset($detailRow->region_name) ? trim((string)$detailRow->region_name) : 'Chưa xác định';
    $campusSort = isset($detailRow->campus_sort) ? (int)$detailRow->campus_sort : 999999;
    $campusName = isset($detailRow->campus_name) ? trim((string)$detailRow->campus_name) : 'Chưa xác định';
    $observerName = isset($detailRow->observer_name) ? trim((string)$detailRow->observer_name) : 'Chưa xác định';

    $regionKey = $regionSort . '||' . $regionName;
    $campusKey = $campusSort . '||' . $campusName;

    if (!isset($reportData[$regionKey])) {
        $reportData[$regionKey] = array(
            'region_sort' => $regionSort,
            'region_name' => $regionName,
            'campuses' => array()
        );
    }

    if (!isset($reportData[$regionKey]['campuses'][$campusKey])) {
        $reportData[$regionKey]['campuses'][$campusKey] = array(
            'campus_sort' => $campusSort,
            'campus_name' => $campusName,
            'observers' => array(),
            'totals' => array(
                'star2_count' => 0,
                'star3_count' => 0,
                'star4_count' => 0,
                'star5_count' => 0,
                'total_records' => 0,
            ),
        );
    }

    $star2Count = isset($detailRow->star2_count) ? (int)$detailRow->star2_count : 0;
    $star3Count = isset($detailRow->star3_count) ? (int)$detailRow->star3_count : 0;
    $star4Count = isset($detailRow->star4_count) ? (int)$detailRow->star4_count : 0;
    $star5Count = isset($detailRow->star5_count) ? (int)$detailRow->star5_count : 0;
    $totalRecords = isset($detailRow->total_records) ? (int)$detailRow->total_records : 0;

    $reportData[$regionKey]['campuses'][$campusKey]['observers'][] = array(
        'observer_name' => $observerName,
        'star2_count' => $star2Count,
        'star3_count' => $star3Count,
        'star4_count' => $star4Count,
        'star5_count' => $star5Count,
        'total_records' => $totalRecords,
    );

    $reportData[$regionKey]['campuses'][$campusKey]['totals']['star2_count'] += $star2Count;
    $reportData[$regionKey]['campuses'][$campusKey]['totals']['star3_count'] += $star3Count;
    $reportData[$regionKey]['campuses'][$campusKey]['totals']['star4_count'] += $star4Count;
    $reportData[$regionKey]['campuses'][$campusKey]['totals']['star5_count'] += $star5Count;
    $reportData[$regionKey]['campuses'][$campusKey]['totals']['total_records'] += $totalRecords;
    $grandTotals['star2_count'] += $star2Count;
    $grandTotals['star3_count'] += $star3Count;
    $grandTotals['star4_count'] += $star4Count;
    $grandTotals['star5_count'] += $star5Count;
    $grandTotals['total_records'] += $totalRecords;
}

$reportData = array_values($reportData);
usort($reportData, function ($left, $right) {
    $leftSort = isset($left['region_sort']) ? (int)$left['region_sort'] : 999999;
    $rightSort = isset($right['region_sort']) ? (int)$right['region_sort'] : 999999;
    if ($leftSort === $rightSort) {
        return strcmp($left['region_name'], $right['region_name']);
    }
    return ($leftSort < $rightSort) ? -1 : 1;
});

foreach ($reportData as $regionIndex => $regionItem) {
    $campuses = array_values($regionItem['campuses']);
    usort($campuses, function ($left, $right) {
        $leftSort = isset($left['campus_sort']) ? (int)$left['campus_sort'] : 999999;
        $rightSort = isset($right['campus_sort']) ? (int)$right['campus_sort'] : 999999;
        if ($leftSort === $rightSort) {
            return strcmp($left['campus_name'], $right['campus_name']);
        }
        return ($leftSort < $rightSort) ? -1 : 1;
    });
    $reportData[$regionIndex]['campuses'] = $campuses;
}

$systemSummaryData = array();
foreach ($reportData as $regionItem) {
    $systemRegionTotals = array(
        'star2_count' => 0,
        'star3_count' => 0,
        'star4_count' => 0,
        'star5_count' => 0,
        'total_records' => 0,
    );
    $systemCampuses = array();
    foreach ($regionItem['campuses'] as $campusItem) {
        $campusTotals = $campusItem['totals'];
        $systemCampuses[] = array(
            'campus_name' => $campusItem['campus_name'],
            'totals' => $campusTotals,
        );
        $systemRegionTotals['star2_count'] += isset($campusTotals['star2_count']) ? (int)$campusTotals['star2_count'] : 0;
        $systemRegionTotals['star3_count'] += isset($campusTotals['star3_count']) ? (int)$campusTotals['star3_count'] : 0;
        $systemRegionTotals['star4_count'] += isset($campusTotals['star4_count']) ? (int)$campusTotals['star4_count'] : 0;
        $systemRegionTotals['star5_count'] += isset($campusTotals['star5_count']) ? (int)$campusTotals['star5_count'] : 0;
        $systemRegionTotals['total_records'] += isset($campusTotals['total_records']) ? (int)$campusTotals['total_records'] : 0;
    }
    $systemSummaryData[] = array(
        'region_name' => $regionItem['region_name'],
        'campuses' => $systemCampuses,
        'totals' => $systemRegionTotals,
    );
}

$probationWhere = array(
    "$observedDateExpression IS NOT NULL",
    "$onboardDateExpression IS NOT NULL",
    "DATEDIFF('$probationReferenceDateSql', $onboardDateExpression) >= 0",
    "DATEDIFF('$probationReferenceDateSql', $onboardDateExpression) <= 60"
);
if ($fromDateSql !== '') {
    $probationWhere[] = "$observedDateExpression >= '$fromDateSql'";
}
if ($toDateExclusiveSql !== '') {
    $probationWhere[] = "$observedDateExpression < '$toDateExclusiveSql'";
}
if ($fromDateSendSql !== '') {
    $probationWhere[] = "$sentStartDateExpression >= '$fromDateSendSql'";
}
if ($toDateSendSql !== '') {
    $probationWhere[] = "$sentStartDateExpression <= '$toDateSendSql'";
}
if ($selectedCampusId > 0) {
    $probationWhere[] = "ot.campus_id = " . $selectedCampusId;
} elseif (!$checkPermissionConnectAllData) {
    if (!empty($accessibleCampusIds)) {
        $probationWhere[] = "ot.campus_id IN (" . implode(',', $accessibleCampusIds) . ")";
    } else {
        $probationWhere[] = "1 = 0";
    }
}

$probationDetailSql = "SELECT
                ot.id,
                TRIM(IFNULL(ot.teacher_login, '')) AS teacher_login,
                $observedDateExpression AS observed_date_sort,
                CASE
                    WHEN ot.region_id IS NOT NULL
                         AND ot.region_id <> ''
                         AND ot.region_id <> 0 THEN ot.region_id
                    WHEN fc.region_id IS NOT NULL
                         AND fc.region_id <> 0 THEN fc.region_id
                    ELSE 999999
                END AS region_sort,
                COALESCE(
                    NULLIF(TRIM(ot.region_name), ''),
                    NULLIF(TRIM(fr.region_name), ''),
                    'Chưa xác định'
                ) AS region_name,
                IFNULL(fc.id, 999999) AS campus_sort,
                COALESCE(NULLIF(TRIM(fc.campus_name), ''), 'Chưa xác định') AS campus_name,
                COALESCE(NULLIF(TRIM(fu.ma_nguoi_dung), ''), '') AS teacher_code,
                COALESCE(
                    NULLIF(TRIM(CONCAT_WS(' ',
                        NULLIF(TRIM(fu.user_surname), ''),
                        NULLIF(TRIM(fu.user_middlename), ''),
                        NULLIF(TRIM(fu.user_givenname), '')
                    )), ''),
                    NULLIF(TRIM(ot.teacher_name), ''),
                    ''
                ) AS teacher_name,
                DATEDIFF('$probationReferenceDateSql', $onboardDateExpression) AS probation_days,
                CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 13 THEN 1 ELSE 0 END AS star2_count,
                CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 13 AND CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 16 THEN 1 ELSE 0 END AS star3_count,
                CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 16 AND CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 19 THEN 1 ELSE 0 END AS star4_count,
                CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 19 THEN 1 ELSE 0 END AS star5_count,
                1 AS total_records
             FROM observation_teacher ot
             LEFT JOIN fu_campus fc ON ot.campus_id = fc.id
             LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
             LEFT JOIN fu_user fu
                ON fu.user_login COLLATE utf8_unicode_ci = ot.teacher_login COLLATE utf8_unicode_ci
             WHERE " . implode(' AND ', $probationWhere) . "
             ORDER BY
                TRIM(IFNULL(ot.teacher_login, '')) ASC,
                $observedDateExpression DESC,
                ot.id DESC";
$probationDetailRows = $database->excute_query_return_array_list($probationDetailSql);
if (!is_array($probationDetailRows)) {
    $probationDetailRows = array();
}

$probationTeachersByCampus = array();
foreach ($probationDetailRows as $probationDetailRow) {
    $teacherLogin = isset($probationDetailRow->teacher_login) ? trim((string)$probationDetailRow->teacher_login) : '';
    if ($teacherLogin === '') {
        continue;
    }

    $campusSortKey = isset($probationDetailRow->campus_sort) ? (int)$probationDetailRow->campus_sort : 999999;
    $probationTeacherKey = $teacherLogin . '||' . $campusSortKey;
    if (!isset($probationTeachersByCampus[$probationTeacherKey])) {
        $probationTeachersByCampus[$probationTeacherKey] = array(
            'teacher_login' => $teacherLogin,
            'region_sort' => isset($probationDetailRow->region_sort) ? trim((string)$probationDetailRow->region_sort) : '999999',
            'region_name' => isset($probationDetailRow->region_name) ? trim((string)$probationDetailRow->region_name) : 'Chưa xác định',
            'campus_sort' => $campusSortKey,
            'campus_name' => isset($probationDetailRow->campus_name) ? trim((string)$probationDetailRow->campus_name) : 'Chưa xác định',
            'teacher_code' => isset($probationDetailRow->teacher_code) ? trim((string)$probationDetailRow->teacher_code) : '',
            'teacher_name' => isset($probationDetailRow->teacher_name) ? trim((string)$probationDetailRow->teacher_name) : '',
            'probation_days' => isset($probationDetailRow->probation_days) ? (int)$probationDetailRow->probation_days : 0,
            'star2_count' => 0,
            'star3_count' => 0,
            'star4_count' => 0,
            'star5_count' => 0,
            'total_records' => 0,
        );
    }

    $probationTeachersByCampus[$probationTeacherKey]['star2_count'] += isset($probationDetailRow->star2_count) ? (int)$probationDetailRow->star2_count : 0;
    $probationTeachersByCampus[$probationTeacherKey]['star3_count'] += isset($probationDetailRow->star3_count) ? (int)$probationDetailRow->star3_count : 0;
    $probationTeachersByCampus[$probationTeacherKey]['star4_count'] += isset($probationDetailRow->star4_count) ? (int)$probationDetailRow->star4_count : 0;
    $probationTeachersByCampus[$probationTeacherKey]['star5_count'] += isset($probationDetailRow->star5_count) ? (int)$probationDetailRow->star5_count : 0;
    $probationTeachersByCampus[$probationTeacherKey]['total_records'] += isset($probationDetailRow->total_records) ? (int)$probationDetailRow->total_records : 0;
}

$probationTeacherRows = array_values($probationTeachersByCampus);
usort($probationTeacherRows, function ($left, $right) {
    $leftRegionSort = isset($left['region_sort']) ? (int)$left['region_sort'] : 999999;
    $rightRegionSort = isset($right['region_sort']) ? (int)$right['region_sort'] : 999999;
    if ($leftRegionSort !== $rightRegionSort) {
        return ($leftRegionSort < $rightRegionSort) ? -1 : 1;
    }

    $leftCampusSort = isset($left['campus_sort']) ? (int)$left['campus_sort'] : 999999;
    $rightCampusSort = isset($right['campus_sort']) ? (int)$right['campus_sort'] : 999999;
    if ($leftCampusSort !== $rightCampusSort) {
        return ($leftCampusSort < $rightCampusSort) ? -1 : 1;
    }

    $leftCode = isset($left['teacher_code']) ? trim((string)$left['teacher_code']) : '';
    $rightCode = isset($right['teacher_code']) ? trim((string)$right['teacher_code']) : '';
    if ($leftCode !== $rightCode) {
        return strcmp($leftCode, $rightCode);
    }

    $leftName = isset($left['teacher_name']) ? trim((string)$left['teacher_name']) : '';
    $rightName = isset($right['teacher_name']) ? trim((string)$right['teacher_name']) : '';
    if ($leftName !== $rightName) {
        return strcmp($leftName, $rightName);
    }

    return strcmp($left['teacher_login'], $right['teacher_login']);
});

$probationDisplayData = array();
$probationGrandTotals = array(
    'star2_count' => 0,
    'star3_count' => 0,
    'star4_count' => 0,
    'star5_count' => 0,
    'total_records' => 0,
);
foreach ($probationTeacherRows as $probationTeacherRow) {
    $probationRegionKey = $probationTeacherRow['region_sort'] . '||' . $probationTeacherRow['region_name'];
    if (!isset($probationDisplayData[$probationRegionKey])) {
        $probationDisplayData[$probationRegionKey] = array(
            'region_sort' => $probationTeacherRow['region_sort'],
            'region_name' => $probationTeacherRow['region_name'],
            'rows' => array(),
            'totals' => array(
                'star2_count' => 0,
                'star3_count' => 0,
                'star4_count' => 0,
                'star5_count' => 0,
                'total_records' => 0,
            ),
        );
    }

    $probationDisplayData[$probationRegionKey]['rows'][] = $probationTeacherRow;
    $probationDisplayData[$probationRegionKey]['totals']['star2_count'] += isset($probationTeacherRow['star2_count']) ? (int)$probationTeacherRow['star2_count'] : 0;
    $probationDisplayData[$probationRegionKey]['totals']['star3_count'] += isset($probationTeacherRow['star3_count']) ? (int)$probationTeacherRow['star3_count'] : 0;
    $probationDisplayData[$probationRegionKey]['totals']['star4_count'] += isset($probationTeacherRow['star4_count']) ? (int)$probationTeacherRow['star4_count'] : 0;
    $probationDisplayData[$probationRegionKey]['totals']['star5_count'] += isset($probationTeacherRow['star5_count']) ? (int)$probationTeacherRow['star5_count'] : 0;
    $probationDisplayData[$probationRegionKey]['totals']['total_records'] += isset($probationTeacherRow['total_records']) ? (int)$probationTeacherRow['total_records'] : 0;

    $probationGrandTotals['star2_count'] += isset($probationTeacherRow['star2_count']) ? (int)$probationTeacherRow['star2_count'] : 0;
    $probationGrandTotals['star3_count'] += isset($probationTeacherRow['star3_count']) ? (int)$probationTeacherRow['star3_count'] : 0;
    $probationGrandTotals['star4_count'] += isset($probationTeacherRow['star4_count']) ? (int)$probationTeacherRow['star4_count'] : 0;
    $probationGrandTotals['star5_count'] += isset($probationTeacherRow['star5_count']) ? (int)$probationTeacherRow['star5_count'] : 0;
    $probationGrandTotals['total_records'] += isset($probationTeacherRow['total_records']) ? (int)$probationTeacherRow['total_records'] : 0;
}
$probationDisplayData = array_values($probationDisplayData);
usort($probationDisplayData, function ($left, $right) {
    $leftSort = isset($left['region_sort']) ? (int)$left['region_sort'] : 999999;
    $rightSort = isset($right['region_sort']) ? (int)$right['region_sort'] : 999999;
    if ($leftSort === $rightSort) {
        return strcmp($left['region_name'], $right['region_name']);
    }
    return ($leftSort < $rightSort) ? -1 : 1;
});

$selectedCampusName = ($selectedCampusId > 0 && isset($campusNameMap[$selectedCampusId])) ? $campusNameMap[$selectedCampusId] : 'Tất cả campus';
$dateRangeLabel = 'Tất cả thời gian';
if ($fromDateValue !== '' && $toDateValue !== '') {
    $dateRangeLabel = 'Từ ' . $fromDateValue . ' đến ' . $toDateValue;
} elseif ($fromDateValue !== '') {
    $dateRangeLabel = 'Từ ngày ' . $fromDateValue;
} elseif ($toDateValue !== '') {
    $dateRangeLabel = 'Đến ngày ' . $toDateValue;
}
$sentDateRangeLabel = '';
if ($fromDateSendValue !== '' && $toDateSendValue !== '') {
    $sentDateRangeLabel = 'Sent: ' . $fromDateSendValue . ' - ' . $toDateSendValue;
} elseif ($fromDateSendValue !== '') {
    $sentDateRangeLabel = 'Sent from ' . $fromDateSendValue;
} elseif ($toDateSendValue !== '') {
    $sentDateRangeLabel = 'Sent until ' . $toDateSendValue;
}
if ($sentDateRangeLabel !== '') {
    $dateRangeLabel = ($dateRangeLabel !== '' ? $dateRangeLabel . ' | ' : '') . $sentDateRangeLabel;
}
$observerProgramRows = array();
$observerProgramGrandTotals = array(
    'am_count' => 0,
    'ck_count' => 0,
    'gas_count' => 0,
    'kid_count' => 0,
    'kindy_count' => 0,
    'total_records' => 0,
);
if ($selectedReportView === 'observer_program_summary') {
    $observerProgramWhere = array(
        "ot.observer_role = 'HO'",
        "((ot.region_id IS NOT NULL AND ot.region_id <> '' AND ot.region_name IS NOT NULL AND TRIM(ot.region_name) <> '') OR ot.region_id = 0)"
    );
    if ($fromDateSql !== '') {
        $observerProgramWhere[] = "$observedDateExpression >= '$fromDateSql'";
    }
    if ($toDateExclusiveSql !== '') {
        $observerProgramWhere[] = "$observedDateExpression < '$toDateExclusiveSql'";
    }
    if ($fromDateSendSql !== '') {
        $observerProgramWhere[] = "$sentStartDateExpression >= '$fromDateSendSql'";
    }
    if ($toDateSendSql !== '') {
        $observerProgramWhere[] = "$sentStartDateExpression <= '$toDateSendSql'";
    }
    if ($selectedCampusId > 0) {
        $observerProgramWhere[] = "ot.campus_id = " . $selectedCampusId;
    } elseif (!$checkPermissionConnectAllData) {
        if (!empty($accessibleCampusIds)) {
            $observerProgramWhere[] = "ot.campus_id IN (" . implode(',', $accessibleCampusIds) . ")";
        } else {
            $observerProgramWhere[] = "1 = 0";
        }
    }

    $observerProgramSql = "SELECT
                base.observer_name,
                base.region_name,
                base.region_sort,
                SUM(CASE WHEN base.program_bucket = 'AM' THEN 1 ELSE 0 END) AS am_count,
                SUM(CASE WHEN base.program_bucket = 'CK' THEN 1 ELSE 0 END) AS ck_count,
                SUM(CASE WHEN base.program_bucket = 'GAS' THEN 1 ELSE 0 END) AS gas_count,
                SUM(CASE WHEN base.program_bucket = 'Kid' THEN 1 ELSE 0 END) AS kid_count,
                SUM(CASE WHEN base.program_bucket = 'Kindy' THEN 1 ELSE 0 END) AS kindy_count,
                COUNT(*) AS total_records
             FROM (
                SELECT
                    COALESCE(
                        NULLIF(TRIM(ot.observer_name), ''),
                        NULLIF(TRIM(ot.observer_login), ''),
                        'Chưa xác định'
                    ) AS observer_name,
                    CASE
                        WHEN ot.region_id IS NOT NULL
                             AND ot.region_id <> ''
                             AND ot.region_id = 0 THEN 'Chưa xác định'
                        ELSE COALESCE(
                            NULLIF(TRIM(ot.region_name), ''),
                            NULLIF(TRIM(fr.region_name), ''),
                            'Chưa xác định'
                        )
                    END AS region_name,
                    CASE
                        WHEN ot.region_id IS NOT NULL 
                             AND ot.region_id <> ''
                             AND ot.region_id = 0 THEN 999999
                        WHEN ot.region_id IS NOT NULL
                             AND ot.region_id <> ''
                             AND ot.region_id <> 0 THEN ot.region_id
                        WHEN fc.region_id IS NOT NULL
                             AND fc.region_id <> 0 THEN fc.region_id
                        ELSE 999999
                    END AS region_sort,
                    CASE
                        WHEN LOWER(IFNULL(ot.syllabus_name, '')) LIKE '%ck%' THEN 'CK'
                        WHEN LOWER(IFNULL(ot.syllabus_name, '')) LIKE '%kindy%' THEN 'Kindy'
                        WHEN LOWER(IFNULL(ot.syllabus_name, '')) LIKE '%kids%'
                             OR LOWER(IFNULL(ot.syllabus_name, '')) LIKE '%kid%' THEN 'Kid'
                        WHEN LOWER(IFNULL(ot.syllabus_name, '')) LIKE '%grammar%' THEN 'GAS'
                        WHEN LOWER(IFNULL(ot.syllabus_name, '')) LIKE '%aca%' THEN 'AM'
                        ELSE 'Other'
                    END AS program_bucket
                FROM observation_teacher ot
                LEFT JOIN fu_campus fc ON ot.campus_id = fc.id
                LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
                WHERE " . implode(' AND ', $observerProgramWhere) . "
             ) base
             GROUP BY
                base.observer_name,
                base.region_sort,
                base.region_name
             ORDER BY
                base.observer_name ASC,
                CAST(base.region_sort AS UNSIGNED) ASC,
                base.region_name ASC";
    $observerProgramRows = $database->excute_query_return_array_list($observerProgramSql);
    if (!is_array($observerProgramRows)) {
        $observerProgramRows = array();
    }
    foreach ($observerProgramRows as $observerProgramRow) {
        $observerProgramGrandTotals['am_count'] += isset($observerProgramRow->am_count) ? (int)$observerProgramRow->am_count : 0;
        $observerProgramGrandTotals['ck_count'] += isset($observerProgramRow->ck_count) ? (int)$observerProgramRow->ck_count : 0;
        $observerProgramGrandTotals['gas_count'] += isset($observerProgramRow->gas_count) ? (int)$observerProgramRow->gas_count : 0;
        $observerProgramGrandTotals['kid_count'] += isset($observerProgramRow->kid_count) ? (int)$observerProgramRow->kid_count : 0;
        $observerProgramGrandTotals['kindy_count'] += isset($observerProgramRow->kindy_count) ? (int)$observerProgramRow->kindy_count : 0;
        $observerProgramGrandTotals['total_records'] += isset($observerProgramRow->total_records) ? (int)$observerProgramRow->total_records : 0;
    }
}

$weakCriteriaDetailData = array();
$weakCriteriaDetailGrandTotals = array(
    'observed_teachers' => 0,
    'criteria_counts' => report_detail_export_build_empty_criteria_counts($weakCriteriaDetailConfig),
);
if ($isWeakCriteriaDetailView) {
    $weakCriteriaDetailWhere = array(
        "ot.type_report = '" . $weakCriteriaDetailTypeReport . "'",
        "$observedDateExpression IS NOT NULL",
        "TRIM(IFNULL(ot.teacher_login, '')) <> ''"
    );
    if ($fromDateSql !== '') {
        $weakCriteriaDetailWhere[] = "$observedDateExpression >= '$fromDateSql'";
    }
    if ($toDateExclusiveSql !== '') {
        $weakCriteriaDetailWhere[] = "$observedDateExpression < '$toDateExclusiveSql'";
    }
    if ($fromDateSendSql !== '') {
        $weakCriteriaDetailWhere[] = "$sentStartDateExpression >= '$fromDateSendSql'";
    }
    if ($toDateSendSql !== '') {
        $weakCriteriaDetailWhere[] = "$sentStartDateExpression <= '$toDateSendSql'";
    }
    if ($selectedCampusId > 0) {
        $weakCriteriaDetailWhere[] = "ot.campus_id = " . $selectedCampusId;
    } elseif (!$checkPermissionConnectAllData) {
        if (!empty($accessibleCampusIds)) {
            $weakCriteriaDetailWhere[] = "ot.campus_id IN (" . implode(',', $accessibleCampusIds) . ")";
        } else {
            $weakCriteriaDetailWhere[] = "1 = 0";
        }
    }

    $weakCriteriaDetailFields = array();
    foreach ($weakCriteriaDetailConfig as $criterion) {
        $weakCriteriaDetailFields[] = 'ot.' . $criterion['field'];
    }
    $weakCriteriaDetailFieldSql = '';
    if (!empty($weakCriteriaDetailFields)) {
        $weakCriteriaDetailFieldSql = ",
                " . implode(",
                ", $weakCriteriaDetailFields);
    }

    $weakCriteriaDetailSql = "SELECT
                ot.id AS observation_id,
                TRIM(IFNULL(ot.teacher_login, '')) AS teacher_login,
                CASE
                    WHEN ot.region_id IS NOT NULL
                         AND ot.region_id <> ''
                         AND ot.region_id <> 0 THEN ot.region_id
                    WHEN fc.region_id IS NOT NULL
                         AND fc.region_id <> 0 THEN fc.region_id
                    ELSE 999999
                END AS region_sort,
                COALESCE(
                    NULLIF(TRIM(ot.region_name), ''),
                    NULLIF(TRIM(fr.region_name), ''),
                    'Chưa xác định'
                ) AS region_name,
                IFNULL(fc.id, 999999) AS campus_sort,
                COALESCE(NULLIF(TRIM(fc.campus_name), ''), 'Chưa xác định') AS campus_name" . $weakCriteriaDetailFieldSql . "
             FROM observation_teacher ot
             LEFT JOIN fu_campus fc ON ot.campus_id = fc.id
             LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
             WHERE " . implode(' AND ', $weakCriteriaDetailWhere) . "
             ORDER BY
                TRIM(IFNULL(ot.teacher_login, '')) ASC,
                $observedDateExpression DESC,
                ot.id DESC";
    $weakCriteriaDetailRows = $database->excute_query_return_array_list($weakCriteriaDetailSql);
    if (!is_array($weakCriteriaDetailRows)) {
        $weakCriteriaDetailRows = array();
    }

    $latestWeakCriteriaTeacherRows = array();
    $latestWeakCriteriaRegionTeacherRows = array();
    foreach ($weakCriteriaDetailRows as $weakCriteriaDetailRow) {
        $teacherLogin = isset($weakCriteriaDetailRow->teacher_login) ? trim((string)$weakCriteriaDetailRow->teacher_login) : '';
        if ($teacherLogin === '') {
            continue;
        }

        $regionSort = isset($weakCriteriaDetailRow->region_sort) ? trim((string)$weakCriteriaDetailRow->region_sort) : '999999';
        if ($regionSort === '') {
            $regionSort = '999999';
        }
        $regionName = isset($weakCriteriaDetailRow->region_name) ? trim((string)$weakCriteriaDetailRow->region_name) : 'Chưa xác định';
        if ($regionName === '') {
            $regionName = 'Chưa xác định';
        }

        if (!isset($latestWeakCriteriaTeacherRows[$teacherLogin])) {
            $latestWeakCriteriaTeacherRows[$teacherLogin] = $weakCriteriaDetailRow;
        }

        $regionTeacherKey = $regionSort . '||' . $regionName . '||' . $teacherLogin;
        if (isset($latestWeakCriteriaRegionTeacherRows[$regionTeacherKey])) {
            continue;
        }
        $latestWeakCriteriaRegionTeacherRows[$regionTeacherKey] = $weakCriteriaDetailRow;
    }

    foreach ($latestWeakCriteriaTeacherRows as $weakCriteriaDetailRow) {
        $teacherLogin = isset($weakCriteriaDetailRow->teacher_login) ? trim((string)$weakCriteriaDetailRow->teacher_login) : '';
        if ($teacherLogin === '') {
            continue;
        }

        $weakCriteriaDetailGrandTotals['observed_teachers']++;

        foreach ($weakCriteriaDetailConfig as $criterion) {
            $criterionField = $criterion['field'];
            $criterionRawValue = isset($weakCriteriaDetailRow->{$criterionField}) ? trim((string)$weakCriteriaDetailRow->{$criterionField}) : '';
            if ($criterionRawValue === '' || !is_numeric($criterionRawValue) || (float)$criterionRawValue >= 2) {
                continue;
            }

            if (isset($weakCriteriaDetailGrandTotals['criteria_counts'][$criterionField])) {
                $weakCriteriaDetailGrandTotals['criteria_counts'][$criterionField]++;
            }
        }
    }

    $weakCriteriaCampusMap = array();
    $weakCriteriaRegionMap = array();
    foreach ($latestWeakCriteriaRegionTeacherRows as $weakCriteriaDetailRow) {
        $teacherLogin = isset($weakCriteriaDetailRow->teacher_login) ? trim((string)$weakCriteriaDetailRow->teacher_login) : '';
        if ($teacherLogin === '') {
            continue;
        }

        $regionSort = isset($weakCriteriaDetailRow->region_sort) ? trim((string)$weakCriteriaDetailRow->region_sort) : '999999';
        if ($regionSort === '') {
            $regionSort = '999999';
        }
        $regionName = isset($weakCriteriaDetailRow->region_name) ? trim((string)$weakCriteriaDetailRow->region_name) : 'Chưa xác định';
        if ($regionName === '') {
            $regionName = 'Chưa xác định';
        }
        $campusSort = isset($weakCriteriaDetailRow->campus_sort) ? (int)$weakCriteriaDetailRow->campus_sort : 999999;
        $campusName = isset($weakCriteriaDetailRow->campus_name) ? trim((string)$weakCriteriaDetailRow->campus_name) : 'Chưa xác định';
        if ($campusName === '') {
            $campusName = 'Chưa xác định';
        }

        $regionKey = $regionSort . '||' . $regionName;
        $campusKey = $regionKey . '||' . $campusSort . '||' . $campusName;

        if (!isset($weakCriteriaRegionMap[$regionKey])) {
            $weakCriteriaRegionMap[$regionKey] = array(
                'region_sort' => $regionSort,
                'region_name' => $regionName,
                'observed_teachers' => 0,
                'criteria_counts' => report_detail_export_build_empty_criteria_counts($weakCriteriaDetailConfig),
            );
        }
        if (!isset($weakCriteriaCampusMap[$campusKey])) {
            $weakCriteriaCampusMap[$campusKey] = array(
                'region_sort' => $regionSort,
                'region_name' => $regionName,
                'campus_sort' => $campusSort,
                'campus_name' => $campusName,
                'observed_teachers' => 0,
                'criteria_counts' => report_detail_export_build_empty_criteria_counts($weakCriteriaDetailConfig),
            );
        }

        $weakCriteriaRegionMap[$regionKey]['observed_teachers']++;
        $weakCriteriaCampusMap[$campusKey]['observed_teachers']++;

        foreach ($weakCriteriaDetailConfig as $criterion) {
            $criterionField = $criterion['field'];
            $criterionRawValue = isset($weakCriteriaDetailRow->{$criterionField}) ? trim((string)$weakCriteriaDetailRow->{$criterionField}) : '';
            if ($criterionRawValue === '' || !is_numeric($criterionRawValue) || (float)$criterionRawValue >= 2) {
                continue;
            }

            if (isset($weakCriteriaRegionMap[$regionKey]['criteria_counts'][$criterionField])) {
                $weakCriteriaRegionMap[$regionKey]['criteria_counts'][$criterionField]++;
            }
            if (isset($weakCriteriaCampusMap[$campusKey]['criteria_counts'][$criterionField])) {
                $weakCriteriaCampusMap[$campusKey]['criteria_counts'][$criterionField]++;
            }
        }
    }

    $weakCriteriaCampusRows = array();
    foreach ($weakCriteriaCampusMap as $campusItem) {
        $weakCriteriaCampusRows[] = array(
            'region_sort' => $campusItem['region_sort'],
            'region_name' => $campusItem['region_name'],
            'campus_sort' => $campusItem['campus_sort'],
            'campus_name' => $campusItem['campus_name'],
            'observed_teachers' => $campusItem['observed_teachers'],
            'criteria_counts' => $campusItem['criteria_counts'],
        );
    }
    usort($weakCriteriaCampusRows, function ($left, $right) {
        $leftRegionSort = isset($left['region_sort']) ? (int)$left['region_sort'] : 999999;
        $rightRegionSort = isset($right['region_sort']) ? (int)$right['region_sort'] : 999999;
        if ($leftRegionSort !== $rightRegionSort) {
            return ($leftRegionSort < $rightRegionSort) ? -1 : 1;
        }
        $leftCampusSort = isset($left['campus_sort']) ? (int)$left['campus_sort'] : 999999;
        $rightCampusSort = isset($right['campus_sort']) ? (int)$right['campus_sort'] : 999999;
        if ($leftCampusSort !== $rightCampusSort) {
            return ($leftCampusSort < $rightCampusSort) ? -1 : 1;
        }
        return strcmp($left['campus_name'], $right['campus_name']);
    });

    foreach ($weakCriteriaCampusRows as $campusRow) {
        $regionKey = $campusRow['region_sort'] . '||' . $campusRow['region_name'];
        if (!isset($weakCriteriaDetailData[$regionKey])) {
            $weakCriteriaDetailData[$regionKey] = array(
                'region_sort' => $campusRow['region_sort'],
                'region_name' => $campusRow['region_name'],
                'campuses' => array(),
                'totals' => isset($weakCriteriaRegionMap[$regionKey])
                    ? array(
                        'observed_teachers' => $weakCriteriaRegionMap[$regionKey]['observed_teachers'],
                        'criteria_counts' => $weakCriteriaRegionMap[$regionKey]['criteria_counts'],
                    )
                    : array(
                        'observed_teachers' => 0,
                        'criteria_counts' => report_detail_export_build_empty_criteria_counts($weakCriteriaDetailConfig),
                    ),
            );
        }
        $weakCriteriaDetailData[$regionKey]['campuses'][] = $campusRow;
    }
    $weakCriteriaDetailData = array_values($weakCriteriaDetailData);
    usort($weakCriteriaDetailData, function ($left, $right) {
        $leftSort = isset($left['region_sort']) ? (int)$left['region_sort'] : 999999;
        $rightSort = isset($right['region_sort']) ? (int)$right['region_sort'] : 999999;
        if ($leftSort === $rightSort) {
            return strcmp($left['region_name'], $right['region_name']);
        }
        return ($leftSort < $rightSort) ? -1 : 1;
    });
}

ob_start();

echo <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:html="http://www.w3.org/TR/REC-html40">
 <Styles>
   <Style ss:ID="TitleStyle">
     <Font ss:Bold="1" ss:Size="14"/>
     <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
     <Borders>
       <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
     </Borders>
     <Interior ss:Color="#8FD7DE" ss:Pattern="Solid"/>
   </Style>
   <Style ss:ID="HeaderStyle">
     <Font ss:Bold="1" ss:Color="#FFFFFF"/>
     <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
     <Borders>
       <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
       <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
     </Borders>
     <Interior ss:Color="#2F75B5" ss:Pattern="Solid"/>
   </Style>
  <Style ss:ID="DataCell">
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
    </Borders>
    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="BoldCell">
    <Font ss:Bold="1"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
    </Borders>
    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
  </Style>
  <Style ss:ID="TotalCell">
    <Font ss:Bold="1"/>
    <Borders>
      <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1"/>
      <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1"/>
    </Borders>
    <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
    <Interior ss:Color="#F7F9FC" ss:Pattern="Solid"/>
  </Style>
 </Styles>
 <Worksheet ss:Name="Report Detail">
  <Table>
XML;

if ($selectedReportView === 'observer_program_summary') {
    report_detail_export_render_columns(array(180, 140, 70, 70, 70, 70, 70, 95));
    echo '<Row><Cell ss:MergeAcross="7" ss:StyleID="TitleStyle"><Data ss:Type="String">Số lượng GV dự giờ (theo chuyên viên/ST)</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="7" ss:StyleID="DataCell"><Data ss:Type="String">Campus: ' . report_detail_export_xml_safe($selectedCampusName) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="7" ss:StyleID="DataCell"><Data ss:Type="String">Thời gian: ' . report_detail_export_xml_safe($dateRangeLabel) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="7" ss:StyleID="DataCell"><Data ss:Type="String">Ngày xuất: ' . report_detail_export_xml_safe(date('d/m/Y ')) . '</Data></Cell></Row>';
    echo '<Row>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Observer</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Vùng phụ trách</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">AM</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">CK</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">GAS</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Kid</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Kindy</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Tổng SL bản ghi</Data></Cell>';
    echo '</Row>';

    if (!empty($observerProgramRows)) {
        foreach ($observerProgramRows as $observerProgramRow) {
            echo '<Row>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(isset($observerProgramRow->observer_name) ? $observerProgramRow->observer_name : '') . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(isset($observerProgramRow->region_name) ? $observerProgramRow->region_name : '') . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)(isset($observerProgramRow->am_count) ? $observerProgramRow->am_count : 0) . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)(isset($observerProgramRow->ck_count) ? $observerProgramRow->ck_count : 0) . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)(isset($observerProgramRow->gas_count) ? $observerProgramRow->gas_count : 0) . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)(isset($observerProgramRow->kid_count) ? $observerProgramRow->kid_count : 0) . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)(isset($observerProgramRow->kindy_count) ? $observerProgramRow->kindy_count : 0) . '</Data></Cell>';
            echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)(isset($observerProgramRow->total_records) ? $observerProgramRow->total_records : 0) . '</Data></Cell>';
            echo '</Row>';
        }

        echo '<Row>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="TotalCell"><Data ss:Type="String">Grand Total</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$observerProgramGrandTotals['am_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$observerProgramGrandTotals['ck_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$observerProgramGrandTotals['gas_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$observerProgramGrandTotals['kid_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$observerProgramGrandTotals['kindy_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$observerProgramGrandTotals['total_records'] . '</Data></Cell>';
        echo '</Row>';
    } else {
        echo '<Row><Cell ss:MergeAcross="7" ss:StyleID="DataCell"><Data ss:Type="String">Không có dữ liệu cho bộ lọc đang chọn.</Data></Cell></Row>';
    }
} elseif ($selectedReportView === 'system_summary') {
    report_detail_export_render_columns(array(120, 170, 80, 80, 80, 80, 80, 80, 80, 80, 95));
    echo '<Row><Cell ss:MergeAcross="10" ss:StyleID="TitleStyle"><Data ss:Type="String">BC DỰ GIỜ TỔNG HỢP CẢ HỆ THỐNG (CK + chương trình cũ)</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="10" ss:StyleID="DataCell"><Data ss:Type="String">Campus: ' . report_detail_export_xml_safe($selectedCampusName) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="10" ss:StyleID="DataCell"><Data ss:Type="String">Thời gian: ' . report_detail_export_xml_safe($dateRangeLabel) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="10" ss:StyleID="DataCell"><Data ss:Type="String">Ngày xuất: ' . report_detail_export_xml_safe(date('d/m/Y')) . '</Data></Cell></Row>';
    echo '<Row>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Region</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">2*(&lt;13)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">3*(13-15)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">4*(16-18)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">5*(&gt;=19)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Tổng SL bản ghi</Data></Cell>';
    echo '</Row>';

    if (!empty($systemSummaryData)) {
        foreach ($systemSummaryData as $systemRegionItem) {
            $isFirstSystemRegionRow = true;
            foreach ($systemRegionItem['campuses'] as $systemCampusItem) {
                $systemCampusTotals = $systemCampusItem['totals'];
                echo '<Row>';
                echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($isFirstSystemRegionRow ? $systemRegionItem['region_name'] : '') . '</Data></Cell>';
                echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($systemCampusItem['campus_name']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$systemCampusTotals['star2_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemCampusTotals['star2_count'], $systemCampusTotals['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$systemCampusTotals['star3_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemCampusTotals['star3_count'], $systemCampusTotals['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$systemCampusTotals['star4_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemCampusTotals['star4_count'], $systemCampusTotals['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$systemCampusTotals['star5_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemCampusTotals['star5_count'], $systemCampusTotals['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$systemCampusTotals['total_records'] . '</Data></Cell>';
                echo '</Row>';
                $isFirstSystemRegionRow = false;
            }

            echo '<Row>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe($systemRegionItem['region_name'] . ' Total') . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$systemRegionItem['totals']['star2_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemRegionItem['totals']['star2_count'], $systemRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$systemRegionItem['totals']['star3_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemRegionItem['totals']['star3_count'], $systemRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$systemRegionItem['totals']['star4_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemRegionItem['totals']['star4_count'], $systemRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$systemRegionItem['totals']['star5_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($systemRegionItem['totals']['star5_count'], $systemRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$systemRegionItem['totals']['total_records'] . '</Data></Cell>';
            echo '</Row>';
        }

        echo '<Row>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="TotalCell"><Data ss:Type="String">Grand Total</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star2_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star2_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star3_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star3_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star4_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star4_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star5_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star5_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['total_records'] . '</Data></Cell>';
        echo '</Row>';
    } else {
        echo '<Row><Cell ss:MergeAcross="10" ss:StyleID="DataCell"><Data ss:Type="String">Không có dữ liệu cho bộ lọc đang chọn.</Data></Cell></Row>';
    }
} elseif ($isWeakCriteriaDetailView) {
    $weakCriteriaColumnWidths = array(120, 170);
    foreach ($weakCriteriaDetailConfig as $criterion) {
        $weakCriteriaColumnWidths[] = 95;
        $weakCriteriaColumnWidths[] = 75;
    }
    $weakCriteriaColumnWidths[] = 95;

    report_detail_export_render_columns($weakCriteriaColumnWidths);
    echo '<Row><Cell ss:MergeAcross="22" ss:StyleID="TitleStyle"><Data ss:Type="String">' . report_detail_export_xml_safe($weakCriteriaDetailExportTitle) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="22" ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe($weakCriteriaDetailLogicLine) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="22" ss:StyleID="DataCell"><Data ss:Type="String">Campus: ' . report_detail_export_xml_safe($selectedCampusName) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="22" ss:StyleID="DataCell"><Data ss:Type="String">Thời gian: ' . report_detail_export_xml_safe($dateRangeLabel) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="22" ss:StyleID="DataCell"><Data ss:Type="String">Ngày xuất: ' . report_detail_export_xml_safe(date('d/m/Y')) . '</Data></Cell></Row>';
    echo '<Row>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Region</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>';
    foreach ($weakCriteriaDetailConfig as $criterion) {
        echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">' . report_detail_export_xml_safe($criterion['label']) . '</Data></Cell>';
        echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">' . report_detail_export_xml_safe($criterion['percent_label']) . '</Data></Cell>';
    }
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Tổng GV được dự giờ</Data></Cell>';
    echo '</Row>';

    if (!empty($weakCriteriaDetailData)) {
        foreach ($weakCriteriaDetailData as $weakCriteriaRegionItem) {
            foreach ($weakCriteriaRegionItem['campuses'] as $weakCriteriaCampusItem) {
                echo '<Row>';
                echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($weakCriteriaCampusItem['region_name']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($weakCriteriaCampusItem['campus_name']) . '</Data></Cell>';
                foreach ($weakCriteriaDetailConfig as $criterion) {
                    $criterionField = $criterion['field'];
                    $weakCount = isset($weakCriteriaCampusItem['criteria_counts'][$criterionField]) ? (int)$weakCriteriaCampusItem['criteria_counts'][$criterionField] : 0;
                    $observedTeacherCount = isset($weakCriteriaCampusItem['observed_teachers']) ? (int)$weakCriteriaCampusItem['observed_teachers'] : 0;
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . $weakCount . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($weakCount, $observedTeacherCount)) . '</Data></Cell>';
                }
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$weakCriteriaCampusItem['observed_teachers'] . '</Data></Cell>';
                echo '</Row>';
            }

            echo '<Row>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe($weakCriteriaRegionItem['region_name'] . ' Total') . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
            foreach ($weakCriteriaDetailConfig as $criterion) {
                $criterionField = $criterion['field'];
                $regionWeakCount = isset($weakCriteriaRegionItem['totals']['criteria_counts'][$criterionField]) ? (int)$weakCriteriaRegionItem['totals']['criteria_counts'][$criterionField] : 0;
                $regionObservedTeacherCount = isset($weakCriteriaRegionItem['totals']['observed_teachers']) ? (int)$weakCriteriaRegionItem['totals']['observed_teachers'] : 0;
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . $regionWeakCount . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($regionWeakCount, $regionObservedTeacherCount)) . '</Data></Cell>';
            }
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$weakCriteriaRegionItem['totals']['observed_teachers'] . '</Data></Cell>';
            echo '</Row>';
        }

        echo '<Row>';
        echo '<Cell ss:MergeAcross="1" ss:StyleID="TotalCell"><Data ss:Type="String">Tong he thong</Data></Cell>';
        foreach ($weakCriteriaDetailConfig as $criterion) {
            $criterionField = $criterion['field'];
            $grandWeakCount = isset($weakCriteriaDetailGrandTotals['criteria_counts'][$criterionField]) ? (int)$weakCriteriaDetailGrandTotals['criteria_counts'][$criterionField] : 0;
            $grandObservedTeacherCount = isset($weakCriteriaDetailGrandTotals['observed_teachers']) ? (int)$weakCriteriaDetailGrandTotals['observed_teachers'] : 0;
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . $grandWeakCount . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandWeakCount, $grandObservedTeacherCount)) . '</Data></Cell>';
        }
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$weakCriteriaDetailGrandTotals['observed_teachers'] . '</Data></Cell>';
        echo '</Row>';
    } else {
        echo '<Row><Cell ss:MergeAcross="22" ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe($weakCriteriaDetailEmptyMessage) . '</Data></Cell></Row>';
    }
} elseif ($selectedReportView === 'probation_detail') {
    report_detail_export_render_columns(array(110, 170, 100, 170, 90, 80, 80, 80, 80, 80, 80, 80, 80, 95));
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="TitleStyle"><Data ss:Type="String">BC DỰ GIỜ GIÁO VIÊN TRONG THỜI GIAN THỬ VIỆC</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Lấy theo SL bản ghi</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Trong 2 tháng (60 ngày) tính từ ngày onboard</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Campus: ' . report_detail_export_xml_safe($selectedCampusName) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Thời gian lọc OB: ' . report_detail_export_xml_safe($dateRangeLabel) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Ngày đối chiếu onboard: ' . report_detail_export_xml_safe($probationReferenceDateObject->format('d/m/Y')) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Ngày xuất: ' . report_detail_export_xml_safe(date('d/m/Y')) . '</Data></Cell></Row>';
    echo '<Row>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Region</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Mã GV</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Tên GV</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Số ngày OB</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">2*(&lt;13)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">% (CN/CW)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">3*(13-15)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">% (CQ/CW)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">4*(16-18)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">% (CS/CW)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">5*(&gt;=19)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">% (CU/CW)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Tổng SL bản ghi</Data></Cell>';
    echo '</Row>';

    if (!empty($probationDisplayData)) {
        foreach ($probationDisplayData as $probationRegionItem) {
            $isFirstProbationRegionRow = true;
            foreach ($probationRegionItem['rows'] as $probationTeacherRow) {
                echo '<Row>';
                echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($isFirstProbationRegionRow ? $probationRegionItem['region_name'] : '') . '</Data></Cell>';
                echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($probationTeacherRow['campus_name']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe($probationTeacherRow['teacher_code']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe($probationTeacherRow['teacher_name']) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$probationTeacherRow['probation_days'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$probationTeacherRow['star2_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationTeacherRow['star2_count'], $probationTeacherRow['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$probationTeacherRow['star3_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationTeacherRow['star3_count'], $probationTeacherRow['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$probationTeacherRow['star4_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationTeacherRow['star4_count'], $probationTeacherRow['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$probationTeacherRow['star5_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationTeacherRow['star5_count'], $probationTeacherRow['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$probationTeacherRow['total_records'] . '</Data></Cell>';
                echo '</Row>';
                $isFirstProbationRegionRow = false;
            }

            echo '<Row>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe($probationRegionItem['region_name'] . ' Total') . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationRegionItem['totals']['star2_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationRegionItem['totals']['star2_count'], $probationRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationRegionItem['totals']['star3_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationRegionItem['totals']['star3_count'], $probationRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationRegionItem['totals']['star4_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationRegionItem['totals']['star4_count'], $probationRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationRegionItem['totals']['star5_count'] . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationRegionItem['totals']['star5_count'], $probationRegionItem['totals']['total_records'])) . '</Data></Cell>';
            echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationRegionItem['totals']['total_records'] . '</Data></Cell>';
            echo '</Row>';
        }

        echo '<Row>';
        echo '<Cell ss:MergeAcross="4" ss:StyleID="TotalCell"><Data ss:Type="String">Grand Total</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationGrandTotals['star2_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationGrandTotals['star2_count'], $probationGrandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationGrandTotals['star3_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationGrandTotals['star3_count'], $probationGrandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationGrandTotals['star4_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationGrandTotals['star4_count'], $probationGrandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationGrandTotals['star5_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($probationGrandTotals['star5_count'], $probationGrandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$probationGrandTotals['total_records'] . '</Data></Cell>';
        echo '</Row>';
    } else {
        echo '<Row><Cell ss:MergeAcross="13" ss:StyleID="DataCell"><Data ss:Type="String">Không có dữ liệu cho bộ lọc đang chọn.</Data></Cell></Row>';
    }
} else {
    report_detail_export_render_columns(array(110, 170, 170, 70, 80, 70, 80, 70, 80, 70, 80, 95));
    echo '<Row><Cell ss:MergeAcross="11" ss:StyleID="TitleStyle"><Data ss:Type="String">BC DỰ GIỜ THEO CHUYÊN VIÊN/ST (CK + chương trình cũ)</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="11" ss:StyleID="DataCell"><Data ss:Type="String">Campus: ' . report_detail_export_xml_safe($selectedCampusName) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="11" ss:StyleID="DataCell"><Data ss:Type="String">Thời gian: ' . report_detail_export_xml_safe($dateRangeLabel) . '</Data></Cell></Row>';
    echo '<Row><Cell ss:MergeAcross="11" ss:StyleID="DataCell"><Data ss:Type="String">Ngày xuất: ' . report_detail_export_xml_safe(date('d/m/Y')) . '</Data></Cell></Row>';
    echo '<Row>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Region</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Campus</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Observer</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">2*(&lt;13)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">3*(13-15)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">4*(16-18)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">5*(&gt;=19)</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">%</Data></Cell>';
    echo '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">Tổng SL bản ghi</Data></Cell>';
    echo '</Row>';

    if (!empty($reportData)) {
        foreach ($reportData as $regionItem) {
            $isFirstRegionRow = true;
            foreach ($regionItem['campuses'] as $campusItem) {
                $isFirstCampusRow = true;
                foreach ($campusItem['observers'] as $observerItem) {
                    echo '<Row>';
                    echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($isFirstRegionRow ? $regionItem['region_name'] : '') . '</Data></Cell>';
                    echo '<Cell ss:StyleID="BoldCell"><Data ss:Type="String">' . report_detail_export_xml_safe($isFirstCampusRow ? $campusItem['campus_name'] : '') . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe($observerItem['observer_name']) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$observerItem['star2_count'] . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($observerItem['star2_count'], $observerItem['total_records'])) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$observerItem['star3_count'] . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($observerItem['star3_count'], $observerItem['total_records'])) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$observerItem['star4_count'] . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($observerItem['star4_count'], $observerItem['total_records'])) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$observerItem['star5_count'] . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($observerItem['star5_count'], $observerItem['total_records'])) . '</Data></Cell>';
                    echo '<Cell ss:StyleID="DataCell"><Data ss:Type="Number">' . (int)$observerItem['total_records'] . '</Data></Cell>';
                    echo '</Row>';
                    $isFirstRegionRow = false;
                    $isFirstCampusRow = false;
                }

                echo '<Row>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe($campusItem['campus_name'] . ' Total') . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String"></Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$campusItem['totals']['star2_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($campusItem['totals']['star2_count'], $campusItem['totals']['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$campusItem['totals']['star3_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($campusItem['totals']['star3_count'], $campusItem['totals']['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$campusItem['totals']['star4_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($campusItem['totals']['star4_count'], $campusItem['totals']['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$campusItem['totals']['star5_count'] . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($campusItem['totals']['star5_count'], $campusItem['totals']['total_records'])) . '</Data></Cell>';
                echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$campusItem['totals']['total_records'] . '</Data></Cell>';
                echo '</Row>';
            }
        }

        echo '<Row>';
        echo '<Cell ss:MergeAcross="2" ss:StyleID="TotalCell"><Data ss:Type="String">Grand Total</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star2_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star2_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star3_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star3_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star4_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star4_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['star5_count'] . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="String">' . report_detail_export_xml_safe(report_detail_export_percent($grandTotals['star5_count'], $grandTotals['total_records'])) . '</Data></Cell>';
        echo '<Cell ss:StyleID="TotalCell"><Data ss:Type="Number">' . (int)$grandTotals['total_records'] . '</Data></Cell>';
        echo '</Row>';
    } else {
        echo '<Row><Cell ss:MergeAcross="11" ss:StyleID="DataCell"><Data ss:Type="String">Không có dữ liệu cho bộ lọc đang chọn.</Data></Cell></Row>';
    }
}

echo <<<XML
  </Table>
 </Worksheet>
</Workbook>
XML;

$excelContent = ob_get_clean();

if (strpos($excelContent, '</Workbook>') === false) {
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Export failed: generated Excel XML is incomplete.';
    exit;
}

if (function_exists('simplexml_load_string')) {
    $previousUseErrors = libxml_use_internal_errors(true);
    $xmlCheck = simplexml_load_string($excelContent);
    if ($xmlCheck === false) {
        libxml_clear_errors();
        libxml_use_internal_errors($previousUseErrors);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Export failed: generated Excel XML is invalid.';
        exit;
    }
    libxml_use_internal_errors($previousUseErrors);
}

header("Content-Type: application/vnd.ms-excel; charset=UTF-8");
$exportFileName = 'BC_du_gio_theo_chuyen_vien/ST.xls';
if ($selectedReportView === 'observer_program_summary') {
    $exportFileName = 'So_luong_giao_vien_du_gio_theo_chuyen_vien_ST.xls';
} elseif ($selectedReportView === 'system_summary') {
    $exportFileName = 'BC_du_gio_tong_hop_ca_he_thong.xls';
} elseif ($selectedReportView === 'probation_detail') {
    $exportFileName = 'BC_du_gio_GV_trong_thoi_gian_thu_viec.xls';
} elseif ($selectedReportView === 'weak_criteria_detail') {
    $exportFileName = 'BC_tong_hop_diem_yeu_cua_GV_theo_chuonh_trinh_cu.xls';
} elseif ($selectedReportView === 'weak_criteria_ck_detail') {
    $exportFileName = 'BC_tong_hop_diem_yeu_cua_GV_theo_chuong_trinh_moi_CK.xls';
}
header("Content-Disposition: attachment; filename=" . $exportFileName);
header("Pragma: no-cache");
header("Expires: 0");
echo "\xEF\xBB\xBF";
echo $excelContent;
exit;
