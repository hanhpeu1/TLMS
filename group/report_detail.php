<?php
include "observation.processor.php";
$menu_array = array("../index.php", "observation_showlist.php");
$aut = getAuthorised();
print_header(array($title_scots, $title_observation, _('Observer Detail Report')), 'sortable', $aut[1]);
checkPermissionAndExit("group_view_list");
function report_detail_display_text($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function report_detail_format_number($value)
{
    return number_format((float)$value, 0, ',', '.');
}
function report_detail_calculate_percent($value, $total)
{
    if ((float)$total <= 0) {
        return 0;
    }
    return round((((float)$value / (float)$total) * 100), 2);
}
function report_detail_format_percent($value, $total)
{
    return number_format(report_detail_calculate_percent($value, $total), 2, ',', '.') . '%';
}
function report_detail_build_empty_criteria_counts($criteriaConfig)
{
    $criteriaCounts = array();
    foreach ($criteriaConfig as $criterion) {
        $criteriaCounts[$criterion['field']] = 0;
    }
    return $criteriaCounts;
}
function report_detail_parse_date($value)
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
$fromDateObject = report_detail_parse_date(isset($_REQUEST['from_date']) ? $_REQUEST['from_date'] : '');
$toDateObject = report_detail_parse_date(isset($_REQUEST['to_date']) ? $_REQUEST['to_date'] : '');
$fromDateSendRequest = isset($_REQUEST['from_date_send'])
        ? $_REQUEST['from_date_send']
        : (isset($_REQUEST['from_date_sent']) ? $_REQUEST['from_date_sent'] : '');
$toDateSendRequest = isset($_REQUEST['to_date_send'])
        ? $_REQUEST['to_date_send']
        : (isset($_REQUEST['to_date_sent']) ? $_REQUEST['to_date_sent'] : '');
$fromDateSendObject = report_detail_parse_date($fromDateSendRequest);
$toDateSendObject = report_detail_parse_date($toDateSendRequest);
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
    $sql = "SELECT a.id, a.campus_name FROM fu_campus a WHERE a.is_deleted < 1 ORDER BY a.campus_name ASC";
    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
} else {
    $sql = "SELECT a.id, a.campus_name
            FROM fu_campus a
            INNER JOIN fu_user_campus b ON a.id = b.campus_id
            WHERE b.user_login = '$userLogin' AND a.is_deleted < 1
            ORDER BY a.campus_name ASC";
    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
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
    array('field' => 'professional_demeanor_and_attitude', 'label' => 'Professional demeanor<br/>and attitude', 'percent_label' => '%<br/>(C/W)'),
    array('field' => 'class_preparation_and_readiness', 'label' => 'Class preparation and<br/>readiness', 'percent_label' => '%<br/>(E/W)'),
    array('field' => 'language_proficiency', 'label' => 'Language proficiency', 'percent_label' => '%<br/>(G/W)'),
    array('field' => 'lesson_aim_achievement', 'label' => 'Lesson aim<br/>achievement', 'percent_label' => '%<br/>(I/W)'),
    array('field' => 'class_management', 'label' => 'Class<br/>management', 'percent_label' => '%<br/>(L/W)'),
    array('field' => 'class_engagement', 'label' => 'Class<br/>engagement', 'percent_label' => '%<br/>(M/W)'),
    array('field' => 'time_management', 'label' => 'Time<br/>management', 'percent_label' => '%<br/>(O/W)'),
    array('field' => 'giving_instruction', 'label' => 'Giving<br/>instruction', 'percent_label' => '%<br/>(Q/W)'),
    array('field' => 'elicitation_techniques', 'label' => 'Elicitation<br/>techniques', 'percent_label' => '%<br/>(S/W)'),
    array('field' => 'feedback_and_error_correction', 'label' => 'Feedback and<br/>error correction', 'percent_label' => '%<br/>(U/W)'),
);
$weakCriteriaCkDetailConfig = array(
    array('field' => 'student_engagement', 'label' => 'Student<br/>Engagement', 'percent_label' => '%'),
    array('field' => 'elicitation_techniques', 'label' => 'Elicitation<br/>Techniques', 'percent_label' => '%'),
    array('field' => 'feedback_and_error_correction', 'label' => 'Feedback and<br/>Error correction', 'percent_label' => '%'),
    array('field' => 'teaching_methodology', 'label' => 'Teaching<br/>Methodology', 'percent_label' => '%'),
    array('field' => 'communication_and_instructions', 'label' => 'Communication and<br/>Instructions', 'percent_label' => '%'),
    array('field' => 'class_management', 'label' => 'Class<br/>Management', 'percent_label' => '%'),
    array('field' => 'time_management', 'label' => 'Time<br/>Management', 'percent_label' => '%'),
    array('field' => 'lesson_goal_achievement', 'label' => 'Lesson goal<br/>Achievement', 'percent_label' => '%'),
    array('field' => 'professional_demeanor_and_attitude', 'label' => 'Professionalism', 'percent_label' => '%'),
    array('field' => 'technology_and_resources', 'label' => 'Technology and<br/>Resources', 'percent_label' => '%'),
);
$weakCriteriaDetailViews = array('weak_criteria_detail', 'weak_criteria_ck_detail');
$isWeakCriteriaDetailView = in_array($selectedReportView, $weakCriteriaDetailViews, true);
$weakCriteriaDetailConfig = $weakCriteriaDefaultDetailConfig;
$weakCriteriaDetailTypeReport = 'default';
$weakCriteriaDetailPageTitle = 'T&#7893;ng h&#7907;p &#273;i&#7875;m y&#7871;u c&#7911;a gi&#225;o vi&#234;n theo ch&#432;&#417;ng tr&#236;nh c&#361;';
$weakCriteriaDetailBannerTitle = 'T&#7892;NG H&#7906;P &#272;I&#7874;M Y&#7870;U C&#7910;A GV THEO CH&#431;&#416;NG TR&#204;NH C&#360;';
$weakCriteriaDetailSubtitle = '(Theo v&#249;ng/campus: GV theo b&#7843;n ghi g&#7847;n nh&#7845;t trong t&#7915;ng v&#249;ng; T&#7893;ng h&#7879; th&#7889;ng: theo b&#7843;n ghi g&#7847;n nh&#7845;t to&#224;n h&#7879; th&#7889;ng; ti&#234;u ch&#237; &lt;2)';
$weakCriteriaDetailEmptyMessage = 'Kh&#244;ng c&#243; d&#7919; li&#7879;u &#273;i&#7875;m y&#7871;u GV theo ch&#432;&#417;ng tr&#236;nh c&#361; trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.';
if ($selectedReportView === 'weak_criteria_ck_detail') {
    $weakCriteriaDetailConfig = $weakCriteriaCkDetailConfig;
    $weakCriteriaDetailTypeReport = 'phonic';
    $weakCriteriaDetailPageTitle = 'T&#7893;ng h&#7907;p &#273;i&#7875;m y&#7871;u c&#7911;a gi&#225;o vi&#234;n theo ch&#432;&#417;ng tr&#236;nh m&#7899;i (CK)';
    $weakCriteriaDetailBannerTitle = 'T&#7892;NG H&#7906;P &#272;I&#7874;M Y&#7870;U C&#7910;A GV THEO CH&#431;&#416;NG TR&#204;NH M&#7898;I (CK)';
    $weakCriteriaDetailEmptyMessage = 'Kh&#244;ng c&#243; d&#7919; li&#7879;u &#273;i&#7875;m y&#7871;u GV theo ch&#432;&#417;ng tr&#236;nh m&#7899;i (CK) trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.';
}
$detailWhere = array(
    "(ot.is_delete = 0 OR ot.is_delete IS NULL)",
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
        "(ot.is_delete = 0 OR ot.is_delete IS NULL)",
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
    "(ot.is_delete = 0 OR ot.is_delete IS NULL)",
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
$weakCriteriaDetailData = array();
$weakCriteriaDetailGrandTotals = array(
    'observed_teachers' => 0,
    'criteria_counts' => report_detail_build_empty_criteria_counts($weakCriteriaDetailConfig),
);
if ($isWeakCriteriaDetailView) {
    $weakCriteriaDetailWhere = array(
        "(ot.is_delete = 0 OR ot.is_delete IS NULL)",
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
                'criteria_counts' => report_detail_build_empty_criteria_counts($weakCriteriaDetailConfig),
            );
        }
        if (!isset($weakCriteriaCampusMap[$campusKey])) {
            $weakCriteriaCampusMap[$campusKey] = array(
                'region_sort' => $regionSort,
                'region_name' => $regionName,
                'campus_sort' => $campusSort,
                'campus_name' => $campusName,
                'observed_teachers' => 0,
                'criteria_counts' => report_detail_build_empty_criteria_counts($weakCriteriaDetailConfig),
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
                        'criteria_counts' => report_detail_build_empty_criteria_counts($weakCriteriaDetailConfig),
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
$detailExportParams = array();
if ($selectedReportView !== '') {
    $detailExportParams['report_view'] = $selectedReportView;
}
if ($selectedCampusId > 0) {
    $detailExportParams['campus_id'] = $selectedCampusId;
}
if ($fromDateValue !== '') {
    $detailExportParams['from_date'] = $fromDateValue;
}
if ($toDateValue !== '') {
    $detailExportParams['to_date'] = $toDateValue;
}
if ($fromDateSendValue !== '') {
    $detailExportParams['from_date_send'] = $fromDateSendValue;
}
if ($toDateSendValue !== '') {
    $detailExportParams['to_date_send'] = $toDateSendValue;
}
$detailExportUrl = 'export_excel_report_detail.php';
if (!empty($detailExportParams)) {
    $detailExportUrl .= '?' . http_build_query($detailExportParams);
}
echo $msg;
?>
<script src="../js/jquery-1.12.4.js"></script>
<link rel="stylesheet" href="../css/jquery-ui.min.css"/>
<script src="../js/jquery-ui.min.js"></script>
<link rel="stylesheet" href="../css/report_new_dashboard.css?v=20260613_1"/>
<link rel="stylesheet" href="../css/report_detail.css?v=20260625_2"/>
<script type="text/javascript">
    $(function () {
        $("#from_date, #to_date, #from_date_send, #to_date_send").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true,
            yearRange: "2010:2050"
        });
    });
</script>
<center>
    <div class="title-title">
        <div class="icon">
            <ul>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                        <path fill="currentColor" d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                        <path fill="currentColor" d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li class="li-center">
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                        <path fill="currentColor" d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                        <path fill="currentColor" d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                        <path fill="currentColor" d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
            </ul>
        </div>
        <h2 class="title-primary">
            <?php echo ($isWeakCriteriaDetailView)
                ? $weakCriteriaDetailPageTitle
                : (($selectedReportView === 'observer_program_summary')
                ? 'S&#7888; L&#431;&#7906;NG GV D&#7920; GI&#7900;'
                : (($selectedReportView === 'system_summary')
                    ? 'BC D&#7920; GI&#7900; T&#7892;NG H&#7906;P C&#7842; H&#7878; TH&#7888;NG'
                    : (($selectedReportView === 'probation_detail')
                        ? 'BC D&#7920; GI&#7900; GV TRONG TH&#7900;I GIAN TH&#7916; VI&#7878;C'
                        : 'BC D&#7920; GI&#7900; THEO CHUY&#202;N VI&#202;N/ST'))); ?>
        </h2>
    </div>
    <div class="detail-page">
        <form method="get" action="report_detail.php">
            <div class="dashboard-filter">
                <div class="dashboard-filter__item">
                    <label for="report_view">Lo&#7841;i b&#225;o c&#225;o</label>
                    <select class="form-select" name="report_view" id="report_view">
                        <option value="observer_detail" <?php echo ($selectedReportView === 'observer_detail') ? 'selected="selected"' : ''; ?>>
                            Báo cáo dự giờ theo chuyên viên / ST
                        </option>
                        <option value="observer_program_summary" <?php echo ($selectedReportView === 'observer_program_summary') ? 'selected="selected"' : ''; ?>>
                            Số lượng GV dự giờ theo chuyên viên / ST
                        </option>
                        <option value="system_summary" <?php echo ($selectedReportView === 'system_summary') ? 'selected="selected"' : ''; ?>>
                            BC dự giờ tổng hợp cả hệ thống
                        </option>
                        <option value="probation_detail" <?php echo ($selectedReportView === 'probation_detail') ? 'selected="selected"' : ''; ?>>
                            BC dự giờ GV trong thời gian thử việc
                        </option>
                        <option value="weak_criteria_detail" <?php echo ($selectedReportView === 'weak_criteria_detail') ? 'selected="selected"' : ''; ?>>
                            Tổng hợp điểm yếu của giáo viên theo chương trình cũ
                        </option>
                        <option value="weak_criteria_ck_detail" <?php echo ($selectedReportView === 'weak_criteria_ck_detail') ? 'selected="selected"' : ''; ?>>
                            T&#7893;ng h&#7907;p &#273;i&#7875;m y&#7871;u c&#7911;a gi&#225;o vi&#234;n theo ch&#432;&#417;ng tr&#236;nh m&#7899;i (CK)
                        </option>
                    </select>
                </div>
                <div class="dashboard-filter__item">
                    <label for="campus_id">Campus</label>
                    <select class="form-select" name="campus_id" id="campus_id">
                        <option value="0">T&#7845;t c&#7843; campus</option>
                        <?php foreach ($dataCampusOfUser as $campus) { ?>
                            <?php $campusId = (int)$campus->id; ?>
                            <option value="<?php echo $campusId; ?>" <?php echo ($selectedCampusId === $campusId) ? 'selected="selected"' : ''; ?>>
                                <?php echo report_detail_display_text($campus->campus_name); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="dashboard-filter__item">
                    <label for="from_date">Từ ngày observe</label>
                    <input class="form-control" type="text" name="from_date" id="from_date" value="<?php echo report_detail_display_text($fromDateValue); ?>"/>
                </div>
                <div class="dashboard-filter__item">
                    <label for="to_date">Đến ngày observe</label>
                    <input class="form-control" type="text" name="to_date" id="to_date" value="<?php echo report_detail_display_text($toDateValue); ?>"/>
                </div>
                <div class="dashboard-filter__item">
                    <label for="from_date_send">T&#7915; ng&#224;y g&#7917;i</label>
                    <input class="form-control" type="text" name="from_date_send" id="from_date_send" value="<?php echo report_detail_display_text($fromDateSendValue); ?>"/>
                </div>
                <div class="dashboard-filter__item">
                    <label for="to_date_send">&#272;&#7871;n ng&#224;y g&#7917;i</label>
                    <input class="form-control" type="text" name="to_date_send" id="to_date_send" value="<?php echo report_detail_display_text($toDateSendValue); ?>"/>
                </div>
                <div class="dashboard-filter__item dashboard-filter__item--button">
                    <button class="dashboard-filter__button" type="submit">L&#7885;c d&#7919; li&#7879;u</button>
                </div>
                <div class="dashboard-filter__item dashboard-filter__item--button">
                    <a class="detail-export-link" href="<?php echo report_detail_display_text($detailExportUrl); ?>">Xu&#7845;t Excel</a>
                </div>
            </div>
        </form>
        <div class="detail-filter-meta">
            Campus: <strong><?php echo report_detail_display_text($selectedCampusName); ?></strong>
            | Th&#7901;i gian: <strong><?php echo report_detail_display_text($dateRangeLabel); ?></strong>
        </div>
        <?php if ($selectedReportView === 'observer_program_summary') { ?>
        <div class="dashboard-table-wrap">
            <table class="dashboard-table detail-table detail-table--observer-program">
                <tr>
                    <th colspan="8" class="detail-banner">
                        S&#7889; l&#432;&#7907;ng GV d&#7921; gi&#7901;
                        <span class="detail-subtitle">(theo chuy&#234;n vi&#234;n/ST)</span>
                    </th>
                </tr>
                <tr>
                    <th class="metric-label">Observer</th>
                    <th class="metric-label">V&#249;ng ph&#7909; tr&#225;ch</th>
                    <th class="metric-label">AM</th>
                    <th class="metric-label">CK</th>
                    <th class="metric-label">GAS</th>
                    <th class="metric-label">Kid</th>
                    <th class="metric-label">Kindy</th>
                    <th class="metric-label">T&#7893;ng SL b&#7843;n ghi</th>
                </tr>
                <?php if (!empty($observerProgramRows)) { ?>
                    <?php foreach ($observerProgramRows as $observerProgramRow) { ?>
                        <tr>
                            <td class="text-left"><?php echo report_detail_display_text(isset($observerProgramRow->observer_name) ? $observerProgramRow->observer_name : ''); ?></td>
                            <td class="text-left"><?php echo report_detail_display_text(isset($observerProgramRow->region_name) ? $observerProgramRow->region_name : ''); ?></td>
                            <td><?php echo report_detail_format_number(isset($observerProgramRow->am_count) ? $observerProgramRow->am_count : 0); ?></td>
                            <td><?php echo report_detail_format_number(isset($observerProgramRow->ck_count) ? $observerProgramRow->ck_count : 0); ?></td>
                            <td><?php echo report_detail_format_number(isset($observerProgramRow->gas_count) ? $observerProgramRow->gas_count : 0); ?></td>
                            <td><?php echo report_detail_format_number(isset($observerProgramRow->kid_count) ? $observerProgramRow->kid_count : 0); ?></td>
                            <td><?php echo report_detail_format_number(isset($observerProgramRow->kindy_count) ? $observerProgramRow->kindy_count : 0); ?></td>
                            <td><?php echo report_detail_format_number(isset($observerProgramRow->total_records) ? $observerProgramRow->total_records : 0); ?></td>
                        </tr>
                    <?php } ?>
                    <tr class="total-row">
                        <td colspan="2" class="text-left">Grand Total</td>
                        <td><?php echo report_detail_format_number($observerProgramGrandTotals['am_count']); ?></td>
                        <td><?php echo report_detail_format_number($observerProgramGrandTotals['ck_count']); ?></td>
                        <td><?php echo report_detail_format_number($observerProgramGrandTotals['gas_count']); ?></td>
                        <td><?php echo report_detail_format_number($observerProgramGrandTotals['kid_count']); ?></td>
                        <td><?php echo report_detail_format_number($observerProgramGrandTotals['kindy_count']); ?></td>
                        <td><?php echo report_detail_format_number($observerProgramGrandTotals['total_records']); ?></td>
                    </tr>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="8">Kh&#244;ng c&#243; d&#7919; li&#7879;u s&#7889; l&#432;&#7907;ng GV d&#7921; gi&#7901; theo chuy&#234;n vi&#234;n/ST trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <?php } ?>
        <?php if ($isWeakCriteriaDetailView) { ?>
        <?php $weakCriteriaDetailColumnCount = 2 + (count($weakCriteriaDetailConfig) * 2) + 1; ?>
        <div class="dashboard-table-wrap">
            <table class="dashboard-table detail-table detail-table--weak-criteria">
                <colgroup>
                    <col class="weak-col-region"/>
                    <col class="weak-col-campus"/>
                    <?php foreach ($weakCriteriaDetailConfig as $criterion) { ?>
                        <col class="weak-col-metric"/>
                        <col class="weak-col-percent"/>
                    <?php } ?>
                    <col class="weak-col-observed"/>
                </colgroup>
                <tr>
                    <th colspan="<?php echo $weakCriteriaDetailColumnCount; ?>" class="detail-banner">
                        <?php echo $weakCriteriaDetailBannerTitle; ?>
                        <span class="detail-subtitle"><?php echo $weakCriteriaDetailSubtitle; ?>
</span>
                    </th>
                </tr>
                <tr>
                    <th class="metric-label">Region</th>
                    <th class="metric-label">Campus</th>
                    <?php foreach ($weakCriteriaDetailConfig as $criterion) { ?>
                        <th class="metric-label"><?php echo $criterion['label']; ?></th>
                        <th class="metric-label"><?php echo $criterion['percent_label']; ?></th>
                    <?php } ?>
                    <th class="metric-label">T&#7893;ng GV<br/>&#273;&#432;&#7907;c d&#7921; gi&#7901;</th>
                </tr>
                <?php if (!empty($weakCriteriaDetailData)) { ?>
                    <?php foreach ($weakCriteriaDetailData as $weakCriteriaRegionItem) { ?>
                        <?php foreach ($weakCriteriaRegionItem['campuses'] as $weakCriteriaCampusItem) { ?>
                            <tr>
                                <td class="text-left"><?php echo report_detail_display_text($weakCriteriaCampusItem['region_name']); ?></td>
                                <td class="text-left"><?php echo report_detail_display_text($weakCriteriaCampusItem['campus_name']); ?></td>
                                <?php foreach ($weakCriteriaDetailConfig as $criterion) { ?>
                                    <?php
                                    $criterionField = $criterion['field'];
                                    $weakCount = isset($weakCriteriaCampusItem['criteria_counts'][$criterionField]) ? (int)$weakCriteriaCampusItem['criteria_counts'][$criterionField] : 0;
                                    $observedTeacherCount = isset($weakCriteriaCampusItem['observed_teachers']) ? (int)$weakCriteriaCampusItem['observed_teachers'] : 0;
                                    ?>
                                    <td><?php echo report_detail_format_number($weakCount); ?></td>
                                    <td><?php echo report_detail_format_percent($weakCount, $observedTeacherCount); ?></td>
                                <?php } ?>
                                <td><?php echo report_detail_format_number(isset($weakCriteriaCampusItem['observed_teachers']) ? $weakCriteriaCampusItem['observed_teachers'] : 0); ?></td>
                            </tr>
                        <?php } ?>
                        <tr class="campus-total-row">
                            <td class="campus-total-cell"><?php echo report_detail_display_text($weakCriteriaRegionItem['region_name'] . ' Total'); ?></td>
                            <td class="campus-total-observer"></td>
                            <?php foreach ($weakCriteriaDetailConfig as $criterion) { ?>
                                <?php
                                $criterionField = $criterion['field'];
                                $regionWeakCount = isset($weakCriteriaRegionItem['totals']['criteria_counts'][$criterionField]) ? (int)$weakCriteriaRegionItem['totals']['criteria_counts'][$criterionField] : 0;
                                $regionObservedTeacherCount = isset($weakCriteriaRegionItem['totals']['observed_teachers']) ? (int)$weakCriteriaRegionItem['totals']['observed_teachers'] : 0;
                                ?>
                                <td class="campus-total-cell"><?php echo report_detail_format_number($regionWeakCount); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_percent($regionWeakCount, $regionObservedTeacherCount); ?></td>
                            <?php } ?>
                            <td class="campus-total-cell"><?php echo report_detail_format_number(isset($weakCriteriaRegionItem['totals']['observed_teachers']) ? $weakCriteriaRegionItem['totals']['observed_teachers'] : 0); ?></td>
                        </tr>
                    <?php } ?>
                    <tr class="total-row">
                        <td colspan="2" class="text-left">T&#7893;ng h&#7879; th&#7889;ng</td>
                        <?php foreach ($weakCriteriaDetailConfig as $criterion) { ?>
                            <?php
                            $criterionField = $criterion['field'];
                            $grandWeakCount = isset($weakCriteriaDetailGrandTotals['criteria_counts'][$criterionField]) ? (int)$weakCriteriaDetailGrandTotals['criteria_counts'][$criterionField] : 0;
                            $grandObservedTeacherCount = isset($weakCriteriaDetailGrandTotals['observed_teachers']) ? (int)$weakCriteriaDetailGrandTotals['observed_teachers'] : 0;
                            ?>
                            <td><?php echo report_detail_format_number($grandWeakCount); ?></td>
                            <td><?php echo report_detail_format_percent($grandWeakCount, $grandObservedTeacherCount); ?></td>
                        <?php } ?>
                        <td><?php echo report_detail_format_number(isset($weakCriteriaDetailGrandTotals['observed_teachers']) ? $weakCriteriaDetailGrandTotals['observed_teachers'] : 0); ?></td>
                    </tr>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="<?php echo $weakCriteriaDetailColumnCount; ?>"><?php echo $weakCriteriaDetailEmptyMessage; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <?php } ?>
        <?php if ($selectedReportView === 'observer_detail') { ?>
        <div class="dashboard-table-wrap">
            <table class="dashboard-table detail-table">
                <tr>
                    <th colspan="12" class="detail-banner">
                        BC DỰ GIỜ THEO CHUYÊN VIÊN/ST
                        <span class="detail-subtitle">(CK + chương trình cũ)</span>
                    </th>
                </tr>
                <tr>
                    <th class="metric-label">Region</th>
                    <th class="metric-label">Campus</th>
                    <th class="metric-label">Observer</th>
                    <th class="metric-label">2*(&lt;13)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">3*(13-15)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">4*(16-18)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">5*(&gt;=19)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">Tổng SL bản ghi</th>
                </tr>
                <?php if (!empty($reportData)) { ?>
                    <?php foreach ($reportData as $regionItem) { ?>
                        <?php
                        $regionRowspan = 0;
                        foreach ($regionItem['campuses'] as $campusItem) {
                            $regionRowspan += count($campusItem['observers']) + 1;
                        }
                        $isFirstRegionRow = true;
                        ?>
                        <?php foreach ($regionItem['campuses'] as $campusItem) { ?>
                            <?php
                            $observerCount = count($campusItem['observers']);
                            $isFirstCampusRow = true;
                            ?>
                            <?php foreach ($campusItem['observers'] as $observerItem) { ?>
                                <tr>
                                    <?php if ($isFirstRegionRow) { ?>
                                        <td class="region-cell" rowspan="<?php echo $regionRowspan; ?>">
                                            <?php echo report_detail_display_text($regionItem['region_name']); ?>
                                        </td>
                                        <?php $isFirstRegionRow = false; ?>
                                    <?php } ?>
                                    <?php if ($isFirstCampusRow) { ?>
                                        <td class="campus-cell" rowspan="<?php echo $observerCount; ?>">
                                            <?php echo report_detail_display_text($campusItem['campus_name']); ?>
                                        </td>
                                        <?php $isFirstCampusRow = false; ?>
                                    <?php } ?>
                                    <td class="text-left"><?php echo report_detail_display_text($observerItem['observer_name']); ?></td>
                                    <td><?php echo report_detail_format_number($observerItem['star2_count']); ?></td>
                                    <td><?php echo report_detail_format_percent($observerItem['star2_count'], $observerItem['total_records']); ?></td>
                                    <td><?php echo report_detail_format_number($observerItem['star3_count']); ?></td>
                                    <td><?php echo report_detail_format_percent($observerItem['star3_count'], $observerItem['total_records']); ?></td>
                                    <td><?php echo report_detail_format_number($observerItem['star4_count']); ?></td>
                                    <td><?php echo report_detail_format_percent($observerItem['star4_count'], $observerItem['total_records']); ?></td>
                                    <td><?php echo report_detail_format_number($observerItem['star5_count']); ?></td>
                                    <td><?php echo report_detail_format_percent($observerItem['star5_count'], $observerItem['total_records']); ?></td>
                                    <td><?php echo report_detail_format_number($observerItem['total_records']); ?></td>
                                </tr>
                            <?php } ?>
                            <tr>
                                <td class="campus-total-cell"><?php echo report_detail_display_text($campusItem['campus_name'] . ' Total'); ?></td>
                                <td class="campus-total-observer"></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_number($campusItem['totals']['star2_count']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_percent($campusItem['totals']['star2_count'], $campusItem['totals']['total_records']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_number($campusItem['totals']['star3_count']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_percent($campusItem['totals']['star3_count'], $campusItem['totals']['total_records']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_number($campusItem['totals']['star4_count']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_percent($campusItem['totals']['star4_count'], $campusItem['totals']['total_records']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_number($campusItem['totals']['star5_count']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_percent($campusItem['totals']['star5_count'], $campusItem['totals']['total_records']); ?></td>
                                <td class="campus-total-cell"><?php echo report_detail_format_number($campusItem['totals']['total_records']); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } ?>
                    <tr class="total-row">
                        <td colspan="3" class="text-left">Grand Total</td>
                        <td><?php echo report_detail_format_number($grandTotals['star2_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star2_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['star3_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star3_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['star4_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star4_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['star5_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star5_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['total_records']); ?></td>
                    </tr>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="12">Kh&#244;ng c&#243; d&#7919; li&#7879;u theo chuy&#234;n vi&#234;n/ST trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <?php } ?>
        <?php if ($selectedReportView === 'system_summary') { ?>
        <div class="dashboard-table-wrap">
            <table class="dashboard-table detail-table">
                <tr>
                    <th colspan="11" class="detail-banner detail-banner--system">
                        BC D&#7920; GI&#7900; T&#7892;NG H&#7906;P C&#7842; H&#7878; TH&#7888;NG
                        <span class="detail-subtitle">(CK + ch&#432;&#417;ng tr&#236;nh c&#361;)</span>
                    </th>
                </tr>
                <tr>
                    <th class="metric-label">Region</th>
                    <th class="metric-label">Campus</th>
                    <th class="metric-label">2*(&lt;13)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">3*(13-15)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">4*(16-18)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">5*(&gt;=19)</th>
                    <th class="metric-label">%</th>
                    <th class="metric-label">T&#7893;ng SL b&#7843;n ghi</th>
                </tr>
                <?php if (!empty($systemSummaryData)) { ?>
                    <?php foreach ($systemSummaryData as $systemRegionItem) { ?>
                        <?php
                        $systemCampusCount = count($systemRegionItem['campuses']);
                        $isFirstSystemRegionRow = true;
                        ?>
                        <?php foreach ($systemRegionItem['campuses'] as $systemCampusItem) { ?>
                            <?php $systemCampusTotals = $systemCampusItem['totals']; ?>
                            <tr>
                                <?php if ($isFirstSystemRegionRow) { ?>
                                    <td class="region-cell" rowspan="<?php echo $systemCampusCount; ?>">
                                        <?php echo report_detail_display_text($systemRegionItem['region_name']); ?>
                                    </td>
                                    <?php $isFirstSystemRegionRow = false; ?>
                                <?php } ?>
                                <td class="campus-cell text-left"><?php echo report_detail_display_text($systemCampusItem['campus_name']); ?></td>
                                <td><?php echo report_detail_format_number($systemCampusTotals['star2_count']); ?></td>
                                <td><?php echo report_detail_format_percent($systemCampusTotals['star2_count'], $systemCampusTotals['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($systemCampusTotals['star3_count']); ?></td>
                                <td><?php echo report_detail_format_percent($systemCampusTotals['star3_count'], $systemCampusTotals['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($systemCampusTotals['star4_count']); ?></td>
                                <td><?php echo report_detail_format_percent($systemCampusTotals['star4_count'], $systemCampusTotals['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($systemCampusTotals['star5_count']); ?></td>
                                <td><?php echo report_detail_format_percent($systemCampusTotals['star5_count'], $systemCampusTotals['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($systemCampusTotals['total_records']); ?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td class="campus-total-cell"><?php echo report_detail_display_text($systemRegionItem['region_name'] . ' Total'); ?></td>
                            <td class="campus-total-observer"></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($systemRegionItem['totals']['star2_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($systemRegionItem['totals']['star2_count'], $systemRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($systemRegionItem['totals']['star3_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($systemRegionItem['totals']['star3_count'], $systemRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($systemRegionItem['totals']['star4_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($systemRegionItem['totals']['star4_count'], $systemRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($systemRegionItem['totals']['star5_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($systemRegionItem['totals']['star5_count'], $systemRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($systemRegionItem['totals']['total_records']); ?></td>
                        </tr>
                    <?php } ?>
                    <tr class="total-row">
                        <td colspan="2" class="text-left">Grand Total</td>
                        <td><?php echo report_detail_format_number($grandTotals['star2_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star2_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['star3_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star3_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['star4_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star4_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['star5_count']); ?></td>
                        <td><?php echo report_detail_format_percent($grandTotals['star5_count'], $grandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($grandTotals['total_records']); ?></td>
                    </tr>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="11">Kh&#244;ng c&#243; d&#7919; li&#7879;u t&#7893;ng h&#7907;p trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <?php } ?>
        <?php if ($selectedReportView === 'probation_detail') { ?>
        <div class="dashboard-table-wrap">
            <table class="dashboard-table detail-table detail-table--probation">
                <tr>
                    <th colspan="14" class="detail-banner detail-banner--probation">
                        BC D&#7920; GI&#7900; GV TRONG TH&#7900;I GIAN TH&#7916; VI&#7878;C
                        <span class="detail-subtitle">C&#225;ch t&#237;nh: L&#7845;y theo s&#7889; l&#432;&#7907;ng b&#7843;n ghi</span>
                        <span class="detail-subtitle">Th&#7901;i gian: Trong 2 th&#225;ng (60 ng&#224;y) t&#237;nh t&#7915; ng&#224;y on-board</span>
                    </th>
                </tr>
                <tr>
                    <th class="metric-label">Region</th>
                    <th class="metric-label">Campus</th>
                    <th class="metric-label">M&#227; GV</th>
                    <th class="metric-label">T&#234;n GV</th>
                    <th class="metric-label">S&#7889; ng&#224;y OB</th>
                    <th class="metric-label">2*(&lt;13)</th>
                    <th class="metric-label">%<br/>(CN/CW)</th>
                    <th class="metric-label">3*(13-15)</th>
                    <th class="metric-label">%<br/>(CQ/CW)</th>
                    <th class="metric-label">4*(16-18)</th>
                    <th class="metric-label">%<br/>(CS/CW)</th>
                    <th class="metric-label">5*(&gt;=19)</th>
                    <th class="metric-label">%<br/>(CU/CW)</th>
                    <th class="metric-label">T&#7893;ng SL b&#7843;n ghi</th>
                </tr>
                <?php if (!empty($probationDisplayData)) { ?>
                    <?php foreach ($probationDisplayData as $probationRegionItem) { ?>
                        <?php
                        $probationRegionRowCount = count($probationRegionItem['rows']);
                        $isFirstProbationRegionRow = true;
                        ?>
                        <?php foreach ($probationRegionItem['rows'] as $probationTeacherRow) { ?>
                            <tr>
                                <?php if ($isFirstProbationRegionRow) { ?>
                                    <td class="region-cell" rowspan="<?php echo $probationRegionRowCount; ?>">
                                        <?php echo report_detail_display_text($probationRegionItem['region_name']); ?>
                                    </td>
                                    <?php $isFirstProbationRegionRow = false; ?>
                                <?php } ?>
                                <td class="campus-cell text-left"><?php echo report_detail_display_text($probationTeacherRow['campus_name']); ?></td>
                                <td><?php echo report_detail_display_text($probationTeacherRow['teacher_code']); ?></td>
                                <td class="text-left"><?php echo report_detail_display_text($probationTeacherRow['teacher_name']); ?></td>
                                <td><?php echo report_detail_format_number($probationTeacherRow['probation_days']); ?></td>
                                <td><?php echo report_detail_format_number($probationTeacherRow['star2_count']); ?></td>
                                <td><?php echo report_detail_format_percent($probationTeacherRow['star2_count'], $probationTeacherRow['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($probationTeacherRow['star3_count']); ?></td>
                                <td><?php echo report_detail_format_percent($probationTeacherRow['star3_count'], $probationTeacherRow['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($probationTeacherRow['star4_count']); ?></td>
                                <td><?php echo report_detail_format_percent($probationTeacherRow['star4_count'], $probationTeacherRow['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($probationTeacherRow['star5_count']); ?></td>
                                <td><?php echo report_detail_format_percent($probationTeacherRow['star5_count'], $probationTeacherRow['total_records']); ?></td>
                                <td><?php echo report_detail_format_number($probationTeacherRow['total_records']); ?></td>
                            </tr>
                        <?php } ?>
                        <tr>
                            <td class="campus-total-cell"><?php echo report_detail_display_text($probationRegionItem['region_name'] . ' Total'); ?></td>
                            <td class="campus-total-observer"></td>
                            <td class="campus-total-observer"></td>
                            <td class="campus-total-observer"></td>
                            <td class="campus-total-observer"></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($probationRegionItem['totals']['star2_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($probationRegionItem['totals']['star2_count'], $probationRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($probationRegionItem['totals']['star3_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($probationRegionItem['totals']['star3_count'], $probationRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($probationRegionItem['totals']['star4_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($probationRegionItem['totals']['star4_count'], $probationRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($probationRegionItem['totals']['star5_count']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_percent($probationRegionItem['totals']['star5_count'], $probationRegionItem['totals']['total_records']); ?></td>
                            <td class="campus-total-cell"><?php echo report_detail_format_number($probationRegionItem['totals']['total_records']); ?></td>
                        </tr>
                    <?php } ?>
                    <tr class="total-row">
                        <td colspan="5" class="text-left">Grand Total</td>
                        <td><?php echo report_detail_format_number($probationGrandTotals['star2_count']); ?></td>
                        <td><?php echo report_detail_format_percent($probationGrandTotals['star2_count'], $probationGrandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($probationGrandTotals['star3_count']); ?></td>
                        <td><?php echo report_detail_format_percent($probationGrandTotals['star3_count'], $probationGrandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($probationGrandTotals['star4_count']); ?></td>
                        <td><?php echo report_detail_format_percent($probationGrandTotals['star4_count'], $probationGrandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($probationGrandTotals['star5_count']); ?></td>
                        <td><?php echo report_detail_format_percent($probationGrandTotals['star5_count'], $probationGrandTotals['total_records']); ?></td>
                        <td><?php echo report_detail_format_number($probationGrandTotals['total_records']); ?></td>
                    </tr>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="14">Kh&#244;ng c&#243; d&#7919; li&#7879;u probation trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
            </table>
        </div>
        <?php } ?>
    </div>
</center>
<?php
print_footer();
?>
