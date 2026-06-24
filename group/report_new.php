<?php
include "observation.processor.php";

$menu_array = array("../index.php", "observation_showlist.php");
$aut = getAuthorised();
print_header(array($title_scots, $title_observation, _('Teacher Observation Dashboard')), 'sortable', $aut[1]);
checkPermissionAndExit("group_view_list");

function format_dashboard_number($value)
{
    return number_format((float)$value, 0, ',', '.');
}

function calculate_dashboard_percent_value($value, $total)
{
    if ((float)$total <= 0) {
        return 0;
    }

    return round((((float)$value / (float)$total) * 100), 2);
}

function format_dashboard_percent($value, $total)
{
    return number_format(calculate_dashboard_percent_value($value, $total), 2, ',', '.') . '%';
}

function format_dashboard_percent_short($value, $total)
{
    return number_format(round(calculate_dashboard_percent_value($value, $total), 1), 1, ',', '.') . '%';
}

function format_dashboard_percent_whole($value, $total)
{
    return number_format(round(calculate_dashboard_percent_value($value, $total), 0), 0, ',', '.') . '%';
}

function format_dashboard_score($value)
{
    return number_format((float)$value, 1, ',', '.');
}

function display_text($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function build_observed_date_expression()
{
    return "COALESCE(
        STR_TO_DATE(SUBSTRING_INDEX(observation_teacher.date_observed, ' ', 1), '%d/%m/%Y'),
        STR_TO_DATE(observation_teacher.date_observed, '%Y-%m-%d'),
        STR_TO_DATE(observation_teacher.date_observed, '%Y-%m-%d %H:%i:%s')
    )";
}

function build_onboard_date_expression()
{
    return "COALESCE(
        STR_TO_DATE(observation_teacher.onboard_date, '%Y-%m-%d'),
        STR_TO_DATE(observation_teacher.onboard_date, '%Y-%m-%d %H:%i:%s'),
        STR_TO_DATE(observation_teacher.onboard_date, '%d/%m/%Y')
    )";
}

function build_sent_start_date_expression()
{
    return "DATE(observation_teacher.sent_start_date)";
}

function parse_report_date($value)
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

function parse_observation_timestamp($value)
{
    $value = trim((string)$value);
    if ($value === '') {
        return 0;
    }

    $formats = array(
        'd/m/Y H:i:s',
        'd/m/Y',
        'Y-m-d H:i:s',
        'Y-m-d',
    );

    foreach ($formats as $format) {
        $date = DateTime::createFromFormat($format, $value);
        if ($date instanceof DateTime && $date->format($format) === $value) {
            return (int)$date->getTimestamp();
        }
    }

    $timestamp = strtotime($value);
    return ($timestamp !== false) ? (int)$timestamp : 0;
}

function build_weak_criteria_report_data($database, $baseWhere, $observedDateExpression, $criteriaConfig, $typeReport)
{
    $criteriaWhere = $baseWhere;
    $criteriaWhere[] = "$observedDateExpression IS NOT NULL";
    $criteriaWhere[] = "observation_teacher.type_report = '" . $typeReport . "'";

    $criteriaFields = array();
    foreach ($criteriaConfig as $criterion) {
        $criteriaFields[] = 'observation_teacher.' . $criterion['field'];
    }

    $criteriaFieldSql = '';
    if (!empty($criteriaFields)) {
        $criteriaFieldSql = ",
                    " . implode(",
                    ", $criteriaFields);
    }

    $criteriaSql = "SELECT
                    observation_teacher.id,
                    observation_teacher.teacher_login,
                    observation_teacher.date_observed,
                    COALESCE(
                        NULLIF(TRIM(observation_teacher.region_name), ''),
                        NULLIF(TRIM(fr.region_name), ''),
                        'Chua xac dinh'
                    ) AS region_name,
                    CASE
                        WHEN observation_teacher.region_id IS NOT NULL
                             AND observation_teacher.region_id <> ''
                             AND observation_teacher.region_id <> 0 THEN observation_teacher.region_id
                        WHEN fc.region_id IS NOT NULL
                             AND fc.region_id <> 0 THEN fc.region_id
                        ELSE 999999
                    END AS region_sort" . $criteriaFieldSql . "
                 FROM observation_teacher
                 LEFT JOIN fu_campus fc ON observation_teacher.campus_id = fc.id
                 LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
                 WHERE " . implode(' AND ', $criteriaWhere) . "
                 ORDER BY CAST(
                    CASE
                        WHEN observation_teacher.region_id IS NOT NULL
                             AND observation_teacher.region_id <> ''
                             AND observation_teacher.region_id <> 0 THEN observation_teacher.region_id
                        WHEN fc.region_id IS NOT NULL
                             AND fc.region_id <> 0 THEN fc.region_id
                        ELSE 999999
                    END AS UNSIGNED
                 ) ASC,
                 COALESCE(
                    NULLIF(TRIM(observation_teacher.region_name), ''),
                    NULLIF(TRIM(fr.region_name), ''),
                    'Chua xac dinh'
                 ) ASC,
                 observation_teacher.teacher_login ASC,
                 $observedDateExpression DESC,
                 observation_teacher.id DESC";
    $criteriaRows = $database->excute_query_return_array_list($criteriaSql);

    if (!is_array($criteriaRows)) {
        $criteriaRows = array();
    }

    $criteriaTotalObservedSql = "SELECT
                    COUNT(DISTINCT observation_teacher.teacher_login) AS observed_teachers
                 FROM observation_teacher
                 WHERE " . implode(' AND ', $criteriaWhere);
    $criteriaTotalObservedData = $database->excute_query_return_record($criteriaTotalObservedSql);
    $criteriaTotalObservedTeachers = !empty($criteriaTotalObservedData['observed_teachers'])
            ? (int)$criteriaTotalObservedData['observed_teachers']
            : 0;

    $criteriaCountMap = array();
    foreach ($criteriaConfig as $criterion) {
        $criteriaCountMap[$criterion['field']] = 0;
    }

    $latestTeacherByRegion = array();
    $latestWeakTeacherByRegion = array();
    $latestWeakTeacherOverall = array();
    foreach ($criteriaRows as $criteriaRow) {
        $teacherLogin = isset($criteriaRow->teacher_login) ? trim((string)$criteriaRow->teacher_login) : '';
        if ($teacherLogin === '') {
            continue;
        }

        $regionSortValue = isset($criteriaRow->region_sort) ? trim((string)$criteriaRow->region_sort) : '999999';
        if ($regionSortValue === '') {
            $regionSortValue = '999999';
        }

        $regionNameValue = isset($criteriaRow->region_name) ? trim((string)$criteriaRow->region_name) : 'Chua xac dinh';
        if ($regionNameValue === '') {
            $regionNameValue = 'Chua xac dinh';
        }

        $observedTimestamp = parse_observation_timestamp(isset($criteriaRow->date_observed) ? $criteriaRow->date_observed : '');
        $rowId = isset($criteriaRow->id) && is_numeric($criteriaRow->id) ? (int)$criteriaRow->id : 0;

        $regionTeacherKey = $regionSortValue . '||' . $regionNameValue . '||' . $teacherLogin;
        if (!isset($latestTeacherByRegion[$regionTeacherKey])
            || $observedTimestamp > $latestTeacherByRegion[$regionTeacherKey]['timestamp']
            || ($observedTimestamp === $latestTeacherByRegion[$regionTeacherKey]['timestamp'] && $rowId > $latestTeacherByRegion[$regionTeacherKey]['id'])
        ) {
            $latestTeacherByRegion[$regionTeacherKey] = array(
                    'timestamp' => $observedTimestamp,
                    'id' => $rowId,
                    'region_sort' => $regionSortValue,
                    'region_name' => $regionNameValue,
            );
        }

        foreach ($criteriaConfig as $criterion) {
            $criterionField = $criterion['field'];
            $criterionRawValue = isset($criteriaRow->{$criterionField}) ? trim((string)$criteriaRow->{$criterionField}) : '';
            if ($criterionRawValue === '' || !is_numeric($criterionRawValue)) {
                continue;
            }

            if ((float)$criterionRawValue >= 2) {
                continue;
            }

            $regionWeakTeacherKey = $regionSortValue . '||' . $regionNameValue . '||' . $criterionField . '||' . $teacherLogin;
            if (!isset($latestWeakTeacherByRegion[$regionWeakTeacherKey])
                || $observedTimestamp > $latestWeakTeacherByRegion[$regionWeakTeacherKey]['timestamp']
                || ($observedTimestamp === $latestWeakTeacherByRegion[$regionWeakTeacherKey]['timestamp'] && $rowId > $latestWeakTeacherByRegion[$regionWeakTeacherKey]['id'])
            ) {
                $latestWeakTeacherByRegion[$regionWeakTeacherKey] = array(
                        'timestamp' => $observedTimestamp,
                        'id' => $rowId,
                        'region_sort' => $regionSortValue,
                        'region_name' => $regionNameValue,
                        'field' => $criterionField,
                        'teacher_login' => $teacherLogin,
                );
            }

            $overallWeakTeacherKey = $criterionField . '||' . $teacherLogin;
            if (!isset($latestWeakTeacherOverall[$overallWeakTeacherKey])
                || $observedTimestamp > $latestWeakTeacherOverall[$overallWeakTeacherKey]['timestamp']
                || ($observedTimestamp === $latestWeakTeacherOverall[$overallWeakTeacherKey]['timestamp'] && $rowId > $latestWeakTeacherOverall[$overallWeakTeacherKey]['id'])
            ) {
                $latestWeakTeacherOverall[$overallWeakTeacherKey] = array(
                        'timestamp' => $observedTimestamp,
                        'id' => $rowId,
                        'field' => $criterionField,
                        'teacher_login' => $teacherLogin,
                );
            }
        }
    }

    $criteriaStatsByRegion = array();
    foreach ($latestTeacherByRegion as $regionTeacher) {
        $regionKey = $regionTeacher['region_sort'] . '||' . $regionTeacher['region_name'];
        if (!isset($criteriaStatsByRegion[$regionKey])) {
            $criteriaStatsByRegion[$regionKey] = array(
                    'region_sort' => $regionTeacher['region_sort'],
                    'region_name' => $regionTeacher['region_name'],
                    'observed_teachers' => 0,
                    'criteria_counts' => $criteriaCountMap,
            );
        }

        $criteriaStatsByRegion[$regionKey]['observed_teachers']++;
    }

    foreach ($latestWeakTeacherByRegion as $weakRegionTeacher) {
        $regionKey = $weakRegionTeacher['region_sort'] . '||' . $weakRegionTeacher['region_name'];
        if (!isset($criteriaStatsByRegion[$regionKey])) {
            $criteriaStatsByRegion[$regionKey] = array(
                    'region_sort' => $weakRegionTeacher['region_sort'],
                    'region_name' => $weakRegionTeacher['region_name'],
                    'observed_teachers' => 0,
                    'criteria_counts' => $criteriaCountMap,
            );
        }

        $criterionField = $weakRegionTeacher['field'];
        if (isset($criteriaStatsByRegion[$regionKey]['criteria_counts'][$criterionField])) {
            $criteriaStatsByRegion[$regionKey]['criteria_counts'][$criterionField]++;
        }
    }

    $criteriaStatsList = array_values($criteriaStatsByRegion);
    usort($criteriaStatsList, function ($left, $right) {
        $leftSort = isset($left['region_sort']) ? (int)$left['region_sort'] : 999999;
        $rightSort = isset($right['region_sort']) ? (int)$right['region_sort'] : 999999;
        if ($leftSort === $rightSort) {
            return strcmp($left['region_name'], $right['region_name']);
        }
        return ($leftSort < $rightSort) ? -1 : 1;
    });

    $criteriaMaxRateByField = array();
    foreach ($criteriaConfig as $criterion) {
        $criteriaMaxRateByField[$criterion['field']] = 0;
    }

    foreach ($criteriaStatsList as $criteriaStat) {
        $regionTeacherCount = isset($criteriaStat['observed_teachers']) ? (int)$criteriaStat['observed_teachers'] : 0;
        if ($regionTeacherCount <= 0) {
            continue;
        }

        foreach ($criteriaConfig as $criterion) {
            $weakCount = isset($criteriaStat['criteria_counts'][$criterion['field']]) ? (int)$criteriaStat['criteria_counts'][$criterion['field']] : 0;
            $weakRate = calculate_dashboard_percent_value($weakCount, $regionTeacherCount);
            if ($weakRate > $criteriaMaxRateByField[$criterion['field']]) {
                $criteriaMaxRateByField[$criterion['field']] = $weakRate;
            }
        }
    }

    $criteriaTotals = array(
            'observed_teachers' => $criteriaTotalObservedTeachers,
            'criteria_counts' => $criteriaCountMap,
    );
    foreach ($latestWeakTeacherOverall as $weakOverallTeacher) {
        $criterionField = $weakOverallTeacher['field'];
        if (isset($criteriaTotals['criteria_counts'][$criterionField])) {
            $criteriaTotals['criteria_counts'][$criterionField]++;
        }
    }

    $criteriaTotalRateByField = array();
    $criteriaTotalMaxRate = 0;
    foreach ($criteriaConfig as $criterion) {
        $criterionField = $criterion['field'];
        $totalWeakCount = isset($criteriaTotals['criteria_counts'][$criterionField]) ? (int)$criteriaTotals['criteria_counts'][$criterionField] : 0;
        $totalRate = calculate_dashboard_percent_value($totalWeakCount, $criteriaTotals['observed_teachers']);
        $criteriaTotalRateByField[$criterionField] = $totalRate;
        if ($totalRate > $criteriaTotalMaxRate) {
            $criteriaTotalMaxRate = $totalRate;
        }
    }

    return array(
            'stats_list' => $criteriaStatsList,
            'max_rate_by_field' => $criteriaMaxRateByField,
            'totals' => $criteriaTotals,
            'total_rate_by_field' => $criteriaTotalRateByField,
            'total_max_rate' => $criteriaTotalMaxRate,
    );
}

$hasDateFilterRequest = array_key_exists('from_date', $_REQUEST)
        || array_key_exists('to_date', $_REQUEST)
        || array_key_exists('from_date_send', $_REQUEST)
        || array_key_exists('to_date_send', $_REQUEST)
        || array_key_exists('from_date_sent', $_REQUEST)
        || array_key_exists('to_date_sent', $_REQUEST);
$fromDateObject = parse_report_date(isset($_REQUEST['from_date']) ? $_REQUEST['from_date'] : '');
$toDateObject = parse_report_date(isset($_REQUEST['to_date']) ? $_REQUEST['to_date'] : '');
$fromDateSendRequest = isset($_REQUEST['from_date_send'])
        ? $_REQUEST['from_date_send']
        : (isset($_REQUEST['from_date_sent']) ? $_REQUEST['from_date_sent'] : '');
$toDateSendRequest = isset($_REQUEST['to_date_send'])
        ? $_REQUEST['to_date_send']
        : (isset($_REQUEST['to_date_sent']) ? $_REQUEST['to_date_sent'] : '');
$fromDateSendObject = parse_report_date($fromDateSendRequest);
$toDateSendObject = parse_report_date($toDateSendRequest);

if (!$hasDateFilterRequest) {
    $currentMonthDate = new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
    $fromDateObject = clone $currentMonthDate;
    $fromDateObject->modify('first day of this month')->setTime(0, 0, 0);
    $toDateObject = clone $currentMonthDate;
    $toDateObject->modify('last day of this month')->setTime(0, 0, 0);
}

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
$fromDateSendValue = ($fromDateSendObject instanceof DateTime) ? $fromDateSendObject->format('d/m/Y') : '';
$toDateSendValue = ($toDateSendObject instanceof DateTime) ? $toDateSendObject->format('d/m/Y') : '';
$fromDateSendSql = ($fromDateSendObject instanceof DateTime) ? $fromDateSendObject->format('Y-m-d') : '';
$toDateSendSql = ($toDateSendObject instanceof DateTime) ? $toDateSendObject->format('Y-m-d') : '';
$probationReferenceDateObject = ($toDateObject instanceof DateTime)
        ? clone $toDateObject
        : new DateTime('now', new DateTimeZone('Asia/Ho_Chi_Minh'));
$probationReferenceDateSql = $probationReferenceDateObject->format('Y-m-d');

$selectedCampusId = isset($_REQUEST['campus_id']) ? (int)$_REQUEST['campus_id'] : 0;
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

$teacherScopeSql = '';
if ($selectedCampusId > 0) {
    $teacherScopeSql = " INNER JOIN fu_user_campus uc ON fu_user.user_login = uc.user_login AND uc.campus_id = " . $selectedCampusId;
} elseif (!$checkPermissionConnectAllData) {
    if (!empty($accessibleCampusIds)) {
        $teacherScopeSql = " INNER JOIN fu_user_campus uc ON fu_user.user_login = uc.user_login AND uc.campus_id IN (" . implode(',', $accessibleCampusIds) . ")";
    } else {
        $teacherScopeSql = " INNER JOIN fu_user_campus uc ON 1 = 0";
    }
}

$teacherCountSql = "SELECT COUNT(DISTINCT fu_user.user_login)
                    FROM fu_user
                    $teacherScopeSql
                    WHERE fu_user.user_level = 2 AND fu_user.is_delete = 0";
$totalTeachers = (int)$database->excute_query_get_one_result($teacherCountSql);

$observedDateExpression = build_observed_date_expression();
$onboardDateExpression = build_onboard_date_expression();
$sentStartDateExpression = build_sent_start_date_expression();
$observationWhere = array("1 = 1");

if ($fromDateSql !== '') {
    $observationWhere[] = "$observedDateExpression >= '$fromDateSql'";
}

if ($toDateSql !== '') {
    $observationWhere[] = "$observedDateExpression <= '$toDateSql'";
}

if ($fromDateSendSql !== '') {
    $observationWhere[] = "$sentStartDateExpression >= '$fromDateSendSql'";
}

if ($toDateSendSql !== '') {
    $observationWhere[] = "$sentStartDateExpression <= '$toDateSendSql'";
}

if ($selectedCampusId > 0) {
    $observationWhere[] = "observation_teacher.campus_id = " . $selectedCampusId;
} elseif (!$checkPermissionConnectAllData) {
    if (!empty($accessibleCampusIds)) {
        $observationWhere[] = "observation_teacher.campus_id IN (" . implode(',', $accessibleCampusIds) . ")";
    } else $observationWhere[] = "1 = 0";
}

$scoreExpression = "CAST(IFNULL(observation_teacher.actual_score, 0) AS DECIMAL(10,2))";
$teacherLoginExpression = "CASE
    WHEN TRIM(IFNULL(observation_teacher.teacher_login, '')) <> '' THEN observation_teacher.teacher_login
    ELSE NULL
END";

$dashboardSql = "SELECT
                    COUNT(*) AS total_observations,
                    COUNT(DISTINCT $teacherLoginExpression) AS observed_teachers,
                    SUM(CASE WHEN $scoreExpression >= 19 THEN 1 ELSE 0 END) AS star5_count,
                    SUM(CASE WHEN $scoreExpression >= 16 AND $scoreExpression < 19 THEN 1 ELSE 0 END) AS star4_count,
                    SUM(CASE WHEN $scoreExpression >= 13 AND $scoreExpression < 16 THEN 1 ELSE 0 END) AS star3_count,
                    SUM(CASE WHEN $scoreExpression < 13 THEN 1 ELSE 0 END) AS star2_count,
                    SUM($scoreExpression) AS total_score_sum
                 FROM observation_teacher
                 WHERE " . implode(' AND ', $observationWhere);
$dashboardData = $database->excute_query_return_record($dashboardSql);

$totalObservations = !empty($dashboardData['total_observations']) ? (int)$dashboardData['total_observations'] : 0;
$observedTeachers = !empty($dashboardData['observed_teachers']) ? (int)$dashboardData['observed_teachers'] : 0;
$star5Count = !empty($dashboardData['star5_count']) ? (int)$dashboardData['star5_count'] : 0;
$star4Count = !empty($dashboardData['star4_count']) ? (int)$dashboardData['star4_count'] : 0;
$star3Count = !empty($dashboardData['star3_count']) ? (int)$dashboardData['star3_count'] : 0;
$star2Count = !empty($dashboardData['star2_count']) ? (int)$dashboardData['star2_count'] : 0;
$totalScoreSum = !empty($dashboardData['total_score_sum']) ? (float)$dashboardData['total_score_sum'] : 0;

$regionStatsSql = "SELECT
                    COALESCE(
                        NULLIF(TRIM(observation_teacher.region_name), ''),
                        NULLIF(TRIM(fr.region_name), ''),
                        'Chua xac dinh'
                    ) AS region_name,
                    CASE
                        WHEN observation_teacher.region_id IS NOT NULL
                             AND observation_teacher.region_id <> ''
                             AND observation_teacher.region_id <> 0 THEN observation_teacher.region_id
                        WHEN fc.region_id IS NOT NULL
                             AND fc.region_id <> 0 THEN fc.region_id
                        ELSE 999999
                    END AS region_sort,
                    COUNT(DISTINCT $teacherLoginExpression) AS observed_teachers,
                    COUNT(*) AS total_observations,
                    SUM(CASE WHEN $scoreExpression >= 19 THEN 1 ELSE 0 END) AS star5_count,
                    SUM(CASE WHEN $scoreExpression >= 16 AND $scoreExpression < 19 THEN 1 ELSE 0 END) AS star4_count,
                    SUM(CASE WHEN $scoreExpression >= 13 AND $scoreExpression < 16 THEN 1 ELSE 0 END) AS star3_count,
                    SUM(CASE WHEN $scoreExpression < 13 THEN 1 ELSE 0 END) AS star2_count,
                    SUM($scoreExpression) AS total_score_sum
                 FROM observation_teacher
                 LEFT JOIN fu_campus fc ON observation_teacher.campus_id = fc.id
                 LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
                 WHERE " . implode(' AND ', $observationWhere) . "
                 GROUP BY region_sort, region_name
                 ORDER BY CAST(region_sort AS UNSIGNED) ASC, region_name ASC";
$regionStatsList = $database->excute_query_return_array_list($regionStatsSql);

if (!is_array($regionStatsList)) {
    $regionStatsList = array();
}

$regionSummaryTotals = array(
        'total_observations' => 0,
        'star5_count' => 0,
        'star4_count' => 0,
        'star3_count' => 0,
        'star2_count' => 0,
        'total_score_sum' => 0,
);

foreach ($regionStatsList as $regionStat) {
    $regionSummaryTotals['total_observations'] += isset($regionStat->total_observations) ? (int)$regionStat->total_observations : 0;
    $regionSummaryTotals['star5_count'] += isset($regionStat->star5_count) ? (int)$regionStat->star5_count : 0;
    $regionSummaryTotals['star4_count'] += isset($regionStat->star4_count) ? (int)$regionStat->star4_count : 0;
    $regionSummaryTotals['star3_count'] += isset($regionStat->star3_count) ? (int)$regionStat->star3_count : 0;
    $regionSummaryTotals['star2_count'] += isset($regionStat->star2_count) ? (int)$regionStat->star2_count : 0;
    $regionSummaryTotals['total_score_sum'] += isset($regionStat->total_score_sum) ? (float)$regionStat->total_score_sum : 0;
}

$observerLoginGroupExpression = "COALESCE(NULLIF(TRIM(ot.observer_login), ''), 'Chua xac dinh')";
$observerNameDisplayExpression = "COALESCE(NULLIF(TRIM(MAX(ot.observer_name)), ''), $observerLoginGroupExpression)";

$observerStatsSql = "SELECT
                    $observerLoginGroupExpression AS observer_login,
                    $observerNameDisplayExpression AS observer_name,
                    COUNT(DISTINCT CASE
                        WHEN TRIM(IFNULL(ot.teacher_login, '')) <> '' THEN ot.teacher_login
                        ELSE NULL
                    END) AS observed_teachers,
                    COUNT(*) AS total_observations,
                    SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 19 THEN 1 ELSE 0 END) AS star5_count,
                    SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 16 AND CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 19 THEN 1 ELSE 0 END) AS star4_count,
                    SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) >= 13 AND CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 16 THEN 1 ELSE 0 END) AS star3_count,
                    SUM(CASE WHEN CAST(IFNULL(ot.actual_score, 0) AS DECIMAL(10,2)) < 13 THEN 1 ELSE 0 END) AS star2_count
                 FROM observation_teacher ot
                 JOIN fu_user fu
                    ON fu.user_login COLLATE utf8_unicode_ci = ot.teacher_login COLLATE utf8_unicode_ci
                 WHERE " . str_replace('observation_teacher.', 'ot.', implode(' AND ', $observationWhere)) . "
                   AND ot.observer_role = 'HO'
                 GROUP BY $observerLoginGroupExpression
                 ORDER BY $observerNameDisplayExpression ASC, $observerLoginGroupExpression ASC";
$observerStatsList = $database->excute_query_return_array_list($observerStatsSql);

if (!is_array($observerStatsList)) {
    $observerStatsList = array();
}

$observerObservedTeachersTotalSql = "SELECT
                    COUNT(DISTINCT CASE
                        WHEN TRIM(IFNULL(ot.teacher_login, '')) <> '' THEN ot.teacher_login
                        ELSE NULL
                    END) AS observed_teachers
                 FROM observation_teacher ot
                 WHERE " . str_replace('observation_teacher.', 'ot.', implode(' AND ', $observationWhere)) . "
                   AND ot.observer_role = 'HO'";
$observerObservedTeachersTotalData = $database->excute_query_return_record($observerObservedTeachersTotalSql);
$observerObservedTeachersTotal = !empty($observerObservedTeachersTotalData['observed_teachers'])
        ? (int)$observerObservedTeachersTotalData['observed_teachers']
        : 0;

$observerSummaryTotals = array(
        'total_observations' => 0,
        'star5_count' => 0,
        'star4_count' => 0,
        'star3_count' => 0,
        'star2_count' => 0,
);

foreach ($observerStatsList as $observerStat) {
    $observerSummaryTotals['total_observations'] += isset($observerStat->total_observations) ? (int)$observerStat->total_observations : 0;
    $observerSummaryTotals['star5_count'] += isset($observerStat->star5_count) ? (int)$observerStat->star5_count : 0;
    $observerSummaryTotals['star4_count'] += isset($observerStat->star4_count) ? (int)$observerStat->star4_count : 0;
    $observerSummaryTotals['star3_count'] += isset($observerStat->star3_count) ? (int)$observerStat->star3_count : 0;
    $observerSummaryTotals['star2_count'] += isset($observerStat->star2_count) ? (int)$observerStat->star2_count : 0;
}

$probationWhere = $observationWhere;
$probationReferenceDateExpression = "'" . $probationReferenceDateSql . "'";
$probationWhere[] = "$observedDateExpression IS NOT NULL";
$probationWhere[] = "$onboardDateExpression IS NOT NULL";
$probationWhere[] = "DATEDIFF($probationReferenceDateExpression, $onboardDateExpression) >= 0";
$probationWhere[] = "DATEDIFF($probationReferenceDateExpression, $onboardDateExpression) <= 60";

$probationStatsSql = "SELECT
                    COALESCE(
                        NULLIF(TRIM(observation_teacher.region_name), ''),
                        NULLIF(TRIM(fr.region_name), ''),
                        'Chua xac dinh'
                    ) AS region_name,
                    CASE
                        WHEN observation_teacher.region_id IS NOT NULL
                             AND observation_teacher.region_id <> ''
                             AND observation_teacher.region_id <> 0 THEN observation_teacher.region_id
                        WHEN fc.region_id IS NOT NULL
                             AND fc.region_id <> 0 THEN fc.region_id
                        ELSE 999999
                    END AS region_sort,
                    COUNT(DISTINCT $teacherLoginExpression) AS observed_teachers,
                    COUNT(*) AS total_observations,
                    SUM(CASE WHEN $scoreExpression >= 19 THEN 1 ELSE 0 END) AS star5_count,
                    SUM(CASE WHEN $scoreExpression >= 16 AND $scoreExpression < 19 THEN 1 ELSE 0 END) AS star4_count,
                    SUM(CASE WHEN $scoreExpression >= 13 AND $scoreExpression < 16 THEN 1 ELSE 0 END) AS star3_count,
                    SUM(CASE WHEN $scoreExpression < 13 THEN 1 ELSE 0 END) AS star2_count
                 FROM observation_teacher
                 LEFT JOIN fu_campus fc ON observation_teacher.campus_id = fc.id
                 LEFT JOIN fu_region fr ON fc.region_id = fr.id AND fr.is_delete = 0
                 WHERE " . implode(' AND ', $probationWhere) . "
                 GROUP BY region_sort, region_name
                 ORDER BY CAST(region_sort AS UNSIGNED) ASC, region_name ASC";
$probationStatsList = $database->excute_query_return_array_list($probationStatsSql);

if (!is_array($probationStatsList)) {
    $probationStatsList = array();
}

$probationSummarySql = "SELECT
                    COUNT(DISTINCT $teacherLoginExpression) AS observed_teachers,
                    COUNT(*) AS total_observations,
                    SUM(CASE WHEN $scoreExpression >= 19 THEN 1 ELSE 0 END) AS star5_count,
                    SUM(CASE WHEN $scoreExpression >= 16 AND $scoreExpression < 19 THEN 1 ELSE 0 END) AS star4_count,
                    SUM(CASE WHEN $scoreExpression >= 13 AND $scoreExpression < 16 THEN 1 ELSE 0 END) AS star3_count,
                    SUM(CASE WHEN $scoreExpression < 13 THEN 1 ELSE 0 END) AS star2_count
                 FROM observation_teacher
                 WHERE " . implode(' AND ', $probationWhere);
$probationSummaryData = $database->excute_query_return_record($probationSummarySql);

$probationObservedTeachers = !empty($probationSummaryData['observed_teachers']) ? (int)$probationSummaryData['observed_teachers'] : 0;
$probationTotalObservations = !empty($probationSummaryData['total_observations']) ? (int)$probationSummaryData['total_observations'] : 0;
$probationStar5Count = !empty($probationSummaryData['star5_count']) ? (int)$probationSummaryData['star5_count'] : 0;
$probationStar4Count = !empty($probationSummaryData['star4_count']) ? (int)$probationSummaryData['star4_count'] : 0;
$probationStar3Count = !empty($probationSummaryData['star3_count']) ? (int)$probationSummaryData['star3_count'] : 0;
$probationStar2Count = !empty($probationSummaryData['star2_count']) ? (int)$probationSummaryData['star2_count'] : 0;

$legacyWeakCriteriaConfig = array(
        array('field' => 'professional_demeanor_and_attitude', 'label' => '1. Professionalism'),
        array('field' => 'class_preparation_and_readiness', 'label' => '2. Class Preparation and Readiness'),
        array('field' => 'language_proficiency', 'label' => '3. Language Proficiency'),
        array('field' => 'lesson_aim_achievement', 'label' => '4. Lesson Aim Achievement'),
        array('field' => 'class_management', 'label' => '5. Class Management'),
        array('field' => 'class_engagement', 'label' => '6. Class Engagement'),
        array('field' => 'time_management', 'label' => '7. Time Management'),
        array('field' => 'giving_instruction', 'label' => '8. Giving Instructions'),
        array('field' => 'elicitation_techniques', 'label' => '9. Elicitation Techniques'),
        array('field' => 'feedback_and_error_correction', 'label' => '10. Feedback and Error correction'),
);
$legacyWeakCriteriaReport = build_weak_criteria_report_data(
        $database,
        $observationWhere,
        $observedDateExpression,
        $legacyWeakCriteriaConfig,
        'default'
);
$legacyWeakCriteriaStatsList = $legacyWeakCriteriaReport['stats_list'];
$legacyWeakCriteriaMaxRateByField = $legacyWeakCriteriaReport['max_rate_by_field'];
$legacyWeakCriteriaTotals = $legacyWeakCriteriaReport['totals'];
$legacyWeakCriteriaTotalRateByField = $legacyWeakCriteriaReport['total_rate_by_field'];
$legacyWeakCriteriaTotalMaxRate = $legacyWeakCriteriaReport['total_max_rate'];

$ckWeakCriteriaConfig = array(
        array('field' => 'professional_demeanor_and_attitude', 'label' => '1. Professionalism'),
        array('field' => 'technology_and_resources', 'label' => '2. Technology and Resources'),
        array('field' => 'class_management', 'label' => '3. Class Management'),
        array('field' => 'teaching_methodology', 'label' => '4. Teaching Methodology'),
        array('field' => 'communication_and_instructions', 'label' => '5. Communication and Instructions'),
        array('field' => 'elicitation_techniques', 'label' => '6. Elicitation Techniques'),
        array('field' => 'feedback_and_error_correction', 'label' => '7. Feedback and Error correction'),
        array('field' => 'student_engagement', 'label' => '8. Student Engagement'),
        array('field' => 'time_management', 'label' => '9. Time Management'),
        array('field' => 'lesson_goal_achievement', 'label' => '10. Lesson goal Achievement'),
);
$ckWeakCriteriaReport = build_weak_criteria_report_data(
        $database,
        $observationWhere,
        $observedDateExpression,
        $ckWeakCriteriaConfig,
        'phonic'
);
$ckWeakCriteriaStatsList = $ckWeakCriteriaReport['stats_list'];
$ckWeakCriteriaMaxRateByField = $ckWeakCriteriaReport['max_rate_by_field'];
$ckWeakCriteriaTotals = $ckWeakCriteriaReport['totals'];
$ckWeakCriteriaTotalRateByField = $ckWeakCriteriaReport['total_rate_by_field'];
$ckWeakCriteriaTotalMaxRate = $ckWeakCriteriaReport['total_max_rate'];

$selectedCampusName = ($selectedCampusId > 0 && isset($campusNameMap[$selectedCampusId])) ? $campusNameMap[$selectedCampusId] : 'tất cả campus';

$dateRangeLabel = 'TẤT CẢ THỜI GIAN';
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

echo $msg;
?>
<script src="../js/jquery-1.12.4.js"></script>
<link rel="stylesheet" href="../css/jquery-ui.min.css"/>
<script src="../js/jquery-ui.min.js"></script>
<link rel="stylesheet" href="../css/report_new_dashboard.css?v=20260620_1"/>

<script type="text/javascript">
    function dosearch() {
        document.report_dashboard_filter.submit();
    }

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
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                         data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 576 512">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                         data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 576 512">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li class="li-center">
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                         data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 576 512">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                         data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 576 512">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                         data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 576 512">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                </li>
            </ul>
        </div>
        <h2 class="title-primary">TEACHER OBSERVATION DASHBOARD</h2>
    </div>

    <div class="dashboard-page">
        <form method="get" name="report_dashboard_filter" action="report_new.php">
            <div class="dashboard-filter">
                <div class="dashboard-filter__item">
                    <label for="campus_id">Campus</label>
                    <select class="form-select" name="campus_id" id="campus_id" onchange="dosearch();">
                        <option value="0">T&#7845;t c&#7843; campus</option>
                        <?php foreach ($dataCampusOfUser as $campus) { ?>
                            <option value="<?php echo (int)$campus->id; ?>" <?php echo ($selectedCampusId === (int)$campus->id) ? 'selected="selected"' : ''; ?>>
                                <?php echo display_text($campus->campus_name); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="dashboard-filter__item">
                    <label for="from_date">T&#7915; ng&#224;y</label>
                    <input class="dashboard-input" type="text" name="from_date" id="from_date" value="<?php echo display_text($fromDateValue); ?>">
                </div>

                <div class="dashboard-filter__item">
                    <label for="to_date">&#272;&#7871;n ng&#224;y</label>
                    <input class="dashboard-input" type="text" name="to_date" id="to_date" value="<?php echo display_text($toDateValue); ?>">
                </div>

                <div class="dashboard-filter__item">
                    <label for="from_date_send">T&#7915; ng&#224;y g&#7917;i</label>
                    <input class="dashboard-input" type="text" name="from_date_send" id="from_date_send" value="<?php echo display_text($fromDateSendValue); ?>">
                </div>

                <div class="dashboard-filter__item">
                    <label for="to_date_send">&#272;&#7871;n ng&#224;y g&#7917;i</label>
                    <input class="dashboard-input" type="text" name="to_date_send" id="to_date_send" value="<?php echo display_text($toDateSendValue); ?>">
                </div>

                <div class="dashboard-filter__item dashboard-filter__item--button">
                    <button class="dashboard-filter__button" type="submit">L&#7885;c d&#7919; li&#7879;u</button>
                </div>

                <div class="dashboard-filter__note">
                    Ph&#7841;m vi hi&#7875;n th&#7883;: <?php echo display_text($selectedCampusName); ?>
                </div>
            </div>
        </form>

        <div class="dashboard-table-wrap" style="border: 0.5px solid; border-color:#0a53be">
            <table class="dashboard-table">
                <tr class="heading-primary">
                    <th colspan="7">TEACHER OBSERVATION DASHBOARD</th>
                </tr>
                <tr class="heading-secondary">
                    <th colspan="7"><?php echo display_text($dateRangeLabel); ?></th>
                </tr>
                <tr class="heading-section">
                    <th colspan="7">T&#7892;NG QUAN H&#7878; TH&#7888;NG</th>
                </tr>
                <tr>
                    <th class="metric-label">T&#7893;ng GV trong h&#7879; th&#7889;ng</th>
                    <th class="metric-label">T&#7893;ng s&#7889; GV &#273;&#432;&#7907;c Observe</th>
                    <th class="metric-label">S&#7889; l&#432;&#7907;t Observe</th>
                    <th class="metric-label">T&#7881; l&#7879; &#273;&#7841;t 5&#9733; (Score &ge; 19)</th>
                    <th class="metric-label">T&#7881; l&#7879; &#273;&#7841;t 4&#9733; (Score &ge; 16)</th>
                    <th class="metric-label">T&#7881; l&#7879; &#273;&#7841;t 3&#9733; (Score &ge; 13)</th>
                    <th class="metric-label">T&#7881; l&#7879; &#273;&#7841;t 2&#9733;</th>
                </tr>
                <tr>
                    <td class="metric-value metric-total"><?php echo format_dashboard_number($totalTeachers); ?></td>
                    <td class="metric-value metric-observed"><?php echo format_dashboard_number($observedTeachers); ?></td>
                    <td class="metric-value metric-observed"><?php echo format_dashboard_number($totalObservations); ?></td>
                    <td class="metric-value metric-rate"><?php echo format_dashboard_percent($star5Count, $totalObservations); ?></td>
                    <td class="metric-value metric-rate"><?php echo format_dashboard_percent($star4Count, $totalObservations); ?></td>
                    <td class="metric-value metric-rate"><?php echo format_dashboard_percent($star3Count, $totalObservations); ?></td>
                    <td class="metric-value metric-rate"><?php echo format_dashboard_percent($star2Count, $totalObservations); ?></td>
                </tr>
            </table>
        </div>

        <div class="dashboard-table-wrap" style="border: 0.5px solid; border-color:#0a53be">
            <table class="dashboard-table">
                <tr>
                    <th colspan="12" class="section-banner">THỐNG KÊ THEO VÙNG</th>
                </tr>
                <tr>
                    <th class="metric-label">STT</th>
                    <th class="metric-label">V&#249;ng</th>
                    <th class="metric-label">S&#7889; GV &#273;&#432;&#7907;c Observed</th>
                    <th class="metric-label">S&#7889; l&#432;&#7907;t Observe</th>
                    <th class="metric-label">5&#9733; (&ge;19)</th>
                    <th class="metric-label">4&#9733; (16-18)</th>
                    <th class="metric-label">3&#9733; (13-15)</th>
                    <th class="metric-label">2&#9733; (&lt;13)</th>
                    <th class="metric-label">T&#7881; l&#7879; 5&#9733;</th>
                    <th class="metric-label">T&#7881; l&#7879; 4&#9733;</th>
                    <th class="metric-label">T&#7881; l&#7879; 3&#9733;</th>
                    <th class="metric-label">T&#7881; l&#7879; 2&#9733;</th>
                </tr>
                <?php if (count($regionStatsList) > 0) { ?>
                    <?php $regionIndex = 0; ?>
                    <?php foreach ($regionStatsList as $regionStat) { ?>
                        <?php
                        $regionIndex++;
                        $regionObservedTeachers = isset($regionStat->observed_teachers) ? (int)$regionStat->observed_teachers : 0;
                        $regionObservationCount = isset($regionStat->total_observations) ? (int)$regionStat->total_observations : 0;
                        $regionStar5 = isset($regionStat->star5_count) ? (int)$regionStat->star5_count : 0;
                        $regionStar4 = isset($regionStat->star4_count) ? (int)$regionStat->star4_count : 0;
                        $regionStar3 = isset($regionStat->star3_count) ? (int)$regionStat->star3_count : 0;
                        $regionStar2 = isset($regionStat->star2_count) ? (int)$regionStat->star2_count : 0;
                        $regionScoreSum = isset($regionStat->total_score_sum) ? (float)$regionStat->total_score_sum : 0;
                        ?>
                        <tr>
                            <td><?php echo $regionIndex; ?></td>
                            <td class="text-left"><?php echo display_text($regionStat->region_name); ?></td>
                            <td><?php echo format_dashboard_number($regionObservedTeachers); ?></td>
                            <td><?php echo format_dashboard_number($regionObservationCount); ?></td>
                            <td><?php echo format_dashboard_number($regionStar5); ?></td>
                            <td><?php echo format_dashboard_number($regionStar4); ?></td>
                            <td><?php echo format_dashboard_number($regionStar3); ?></td>
                            <td><?php echo format_dashboard_number($regionStar2); ?></td>
                            <td><?php echo format_dashboard_percent_short($regionStar5, $regionObservationCount); ?></td>
                            <td><?php echo format_dashboard_percent_short($regionStar4, $regionObservationCount); ?></td>
                            <td><?php echo format_dashboard_percent_short($regionStar3, $regionObservationCount); ?></td>
                            <td><?php echo format_dashboard_percent_short($regionStar2, $regionObservationCount); ?></td>

                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="12">Kh&#244;ng c&#243; d&#7919; li&#7879;u theo v&#249;ng trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
                <tr class="total-row">
                    <td colspan="2" class="text-left">T&#7892;NG C&#7896;NG</td>
                    <td><?php echo format_dashboard_number($observedTeachers); ?></td>
                    <td><?php echo format_dashboard_number($regionSummaryTotals['total_observations']); ?></td>
                    <td><?php echo format_dashboard_number($regionSummaryTotals['star5_count']); ?></td>
                    <td><?php echo format_dashboard_number($regionSummaryTotals['star4_count']); ?></td>
                    <td><?php echo format_dashboard_number($regionSummaryTotals['star3_count']); ?></td>
                    <td><?php echo format_dashboard_number($regionSummaryTotals['star2_count']); ?></td>
                    <td><?php echo format_dashboard_percent_short($regionSummaryTotals['star5_count'], $regionSummaryTotals['total_observations']); ?></td>
                    <td><?php echo format_dashboard_percent_short($regionSummaryTotals['star4_count'], $regionSummaryTotals['total_observations']); ?></td>
                    <td><?php echo format_dashboard_percent_short($regionSummaryTotals['star3_count'], $regionSummaryTotals['total_observations']); ?></td>
                    <td><?php echo format_dashboard_percent_short($regionSummaryTotals['star2_count'], $regionSummaryTotals['total_observations']); ?></td>
                </tr>
            </table>
        </div>

        <div class="dashboard-table-wrap" style="border: 0.5px solid; border-color:#0a53be">
            <table  class="dashboard-table dashboard-table--observer-stats">
                <tr>
                    <th colspan="8" class="section-banner">THỐNG KÊ THEO OBSERVER</th>
                </tr>
                <tr>
                    <th class="metric-label">STT</th>
                    <th class="metric-label observer-column">Observer</th>
                    <th class="metric-label">S&#7889; GV Observe</th>
                    <th class="metric-label">S&#7889; l&#432;&#7907;t Observe</th>
                    <th class="metric-label">5&#9733; (&ge;19)</th>
                    <th class="metric-label">4&#9733; (16-18)</th>
                    <th class="metric-label">3&#9733; (13-15)</th>
                    <th class="metric-label">2&#9733; (&lt;13)</th>
                </tr>
                <?php if (count($observerStatsList) > 0) { ?>
                    <?php $observerIndex = 0; ?>
                    <?php foreach ($observerStatsList as $observerStat) { ?>
                        <?php
                        $observerIndex++;
                        $observerName = isset($observerStat->observer_name) ? trim($observerStat->observer_name) : '';
                        $observerLogin = isset($observerStat->observer_login) ? trim($observerStat->observer_login) : '';
                        $observerDisplay = $observerName;
                        if ($observerDisplay === '') {
                            $observerDisplay = $observerLogin;
                        }
                        if ($observerLogin !== '' && $observerLogin !== 'Chua xac dinh' && $observerLogin !== $observerDisplay) {
                            $observerDisplay .= ' (' . $observerLogin . ')';
                        }
                        if ($observerDisplay === '') {
                            $observerDisplay = 'Chua xac dinh';
                        }
                        $observerObservedTeachers = isset($observerStat->observed_teachers) ? (int)$observerStat->observed_teachers : 0;
                        $observerObservationCount = isset($observerStat->total_observations) ? (int)$observerStat->total_observations : 0;
                        $observerStar5 = isset($observerStat->star5_count) ? (int)$observerStat->star5_count : 0;
                        $observerStar4 = isset($observerStat->star4_count) ? (int)$observerStat->star4_count : 0;
                        $observerStar3 = isset($observerStat->star3_count) ? (int)$observerStat->star3_count : 0;
                        $observerStar2 = isset($observerStat->star2_count) ? (int)$observerStat->star2_count : 0;
                        ?>
                        <tr>
                            <td><?php echo $observerIndex; ?></td>
                            <td class="text-left observer-column"><?php echo display_text($observerDisplay); ?></td>
                            <td><?php echo format_dashboard_number($observerObservedTeachers); ?></td>
                            <td><?php echo format_dashboard_number($observerObservationCount); ?></td>
                            <td><?php echo format_dashboard_number($observerStar5); ?></td>
                            <td><?php echo format_dashboard_number($observerStar4); ?></td>
                            <td><?php echo format_dashboard_number($observerStar3); ?></td>
                            <td><?php echo format_dashboard_number($observerStar2); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="8">Kh&#244;ng c&#243; d&#7919; li&#7879;u theo observer trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
<!--                <tr class="total-row">-->
<!--                    <td colspan="2" class="text-left">T&#7892;NG C&#7896;NG</td>-->
<!--                    <td>--><?php //echo format_dashboard_number($observerObservedTeachersTotal); ?><!--</td>-->
<!--                    <td>--><?php //echo format_dashboard_number($observerSummaryTotals['total_observations']); ?><!--</td>-->
<!--                    <td>--><?php //echo format_dashboard_number($observerSummaryTotals['star5_count']); ?><!--</td>-->
<!--                    <td>--><?php //echo format_dashboard_number($observerSummaryTotals['star4_count']); ?><!--</td>-->
<!--                    <td>--><?php //echo format_dashboard_number($observerSummaryTotals['star3_count']); ?><!--</td>-->
<!--                    <td>--><?php //echo format_dashboard_number($observerSummaryTotals['star2_count']); ?><!--</td>-->
<!--                </tr>-->
            </table>
        </div>
        <div class="dashboard-table-wrap" style="border: 0.5px solid; border-color:#0a53be">
            <table class="dashboard-table">
                <tr>
                    <th colspan="8" class="section-banner">THỐNG KÊ SỐ LƯỢNG GV PROBATION (ONBOARD< 61 NGÀY) ĐƯỢC OBSERVED TRONG KHOẢNG THỜI GIAN CHỌN</th>
                </tr>
                <tr>
                    <th class="metric-label">STT</th>
                    <th class="metric-label">V&#249;ng</th>
                    <th class="metric-label">S&#7889; GV &#273;&#432;&#7907;c Observed</th>
                    <th class="metric-label">S&#7889; l&#432;&#7907;t Observe</th>
                    <th class="metric-label">5&#9733; (&ge;19)</th>
                    <th class="metric-label">4&#9733; (16-18)</th>
                    <th class="metric-label">3&#9733; (13-15)</th>
                    <th class="metric-label">2&#9733; (&lt;13)</th>
                </tr>
                <?php if (count($probationStatsList) > 0) { ?>
                    <?php $probationIndex = 0; ?>
                    <?php foreach ($probationStatsList as $probationStat) { ?>
                        <?php
                        $probationIndex++;
                        $probationRegionObservedTeachers = isset($probationStat->observed_teachers) ? (int)$probationStat->observed_teachers : 0;
                        $probationRegionObservationCount = isset($probationStat->total_observations) ? (int)$probationStat->total_observations : 0;
                        $probationRegionStar5 = isset($probationStat->star5_count) ? (int)$probationStat->star5_count : 0;
                        $probationRegionStar4 = isset($probationStat->star4_count) ? (int)$probationStat->star4_count : 0;
                        $probationRegionStar3 = isset($probationStat->star3_count) ? (int)$probationStat->star3_count : 0;
                        $probationRegionStar2 = isset($probationStat->star2_count) ? (int)$probationStat->star2_count : 0;
                        ?>
                        <tr>
                            <td><?php echo $probationIndex; ?></td>
                            <td class="text-left"><?php echo display_text($probationStat->region_name); ?></td>
                            <td><?php echo format_dashboard_number($probationRegionObservedTeachers); ?></td>
                            <td><?php echo format_dashboard_number($probationRegionObservationCount); ?></td>
                            <td><?php echo format_dashboard_number($probationRegionStar5); ?></td>
                            <td><?php echo format_dashboard_number($probationRegionStar4); ?></td>
                            <td><?php echo format_dashboard_number($probationRegionStar3); ?></td>
                            <td><?php echo format_dashboard_number($probationRegionStar2); ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="8">Kh&#244;ng c&#243; d&#7919; li&#7879;u probation trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
                <tr class="total-row">
                    <td colspan="2" class="text-left">T&#7893;ng</td>
                    <td><?php echo format_dashboard_number($probationObservedTeachers); ?></td>
                    <td><?php echo format_dashboard_number($probationTotalObservations); ?></td>
                    <td><?php echo format_dashboard_number($probationStar5Count); ?></td>
                    <td><?php echo format_dashboard_number($probationStar4Count); ?></td>
                    <td><?php echo format_dashboard_number($probationStar3Count); ?></td>
                    <td><?php echo format_dashboard_number($probationStar2Count); ?></td>
                </tr>
            </table>
        </div>

        <div class="dashboard-table-wrap" style="border: 0.5px solid; border-color:#0a53be">
            <table class="dashboard-table dashboard-table--criteria">
                <tr>
                    <th colspan="12" class="section-banner">BÁO CÁO ĐIỂM YẾU CỦA GIÁO VIÊN THEO CHƯƠNG TRÌNH CŨ (DEFAULT)</th>
                </tr>
                <tr>
                    <th class="metric-label">STT</th>
                    <th class="metric-label">V&#249;ng</th>
                    <?php foreach ($legacyWeakCriteriaConfig as $legacyCriterion) { ?>
                        <th class="metric-label"><?php echo display_text($legacyCriterion['label']); ?></th>
                    <?php } ?>
                </tr>
                <?php if (count($legacyWeakCriteriaStatsList) > 0) { ?>
                    <?php $legacyWeakCriteriaIndex = 0; ?>
                    <?php foreach ($legacyWeakCriteriaStatsList as $legacyWeakCriteriaStat) { ?>
                        <?php
                        $legacyWeakCriteriaIndex++;
                        $legacyRegionTeacherCount = isset($legacyWeakCriteriaStat['observed_teachers']) ? (int)$legacyWeakCriteriaStat['observed_teachers'] : 0;
                        ?>
                        <tr>
                            <td><?php echo $legacyWeakCriteriaIndex; ?></td>
                            <td class="text-left"><?php echo display_text($legacyWeakCriteriaStat['region_name']); ?></td>
                            <?php foreach ($legacyWeakCriteriaConfig as $legacyCriterion) { ?>
                                <?php
                                $legacyWeakCount = isset($legacyWeakCriteriaStat['criteria_counts'][$legacyCriterion['field']]) ? (int)$legacyWeakCriteriaStat['criteria_counts'][$legacyCriterion['field']] : 0;
                                $legacyWeakRate = calculate_dashboard_percent_value($legacyWeakCount, $legacyRegionTeacherCount);
                                $isPeakRate = $legacyRegionTeacherCount > 0
                                        && $legacyWeakRate > 0
                                        && abs($legacyWeakRate - $legacyWeakCriteriaMaxRateByField[$legacyCriterion['field']]) < 0.00001;
                                ?>
                                <td class="<?php echo $isPeakRate ? 'criteria-peak' : ''; ?>">
                                    <?php echo format_dashboard_percent($legacyWeakCount, $legacyRegionTeacherCount); ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="12">Kh&#244;ng c&#243; d&#7919; li&#7879;u theo ti&#234;u ch&#237; ch&#432;&#417;ng tr&#236;nh c&#361; trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
                <tr class="total-row">
                    <td colspan="2" class="text-left">T&#7893;ng</td>
                    <?php foreach ($legacyWeakCriteriaConfig as $legacyCriterion) { ?>
                        <?php
                        $criterionField = $legacyCriterion['field'];
                        $legacyTotalWeakCount = isset($legacyWeakCriteriaTotals['criteria_counts'][$criterionField]) ? (int)$legacyWeakCriteriaTotals['criteria_counts'][$criterionField] : 0;
                        $legacyTotalRate = isset($legacyWeakCriteriaTotalRateByField[$criterionField]) ? (float)$legacyWeakCriteriaTotalRateByField[$criterionField] : 0;
                        $isTotalPeakRate = $legacyTotalRate > 0
                                && abs($legacyTotalRate - $legacyWeakCriteriaTotalMaxRate) < 0.00001;
                        ?>
                        <td class="<?php echo $isTotalPeakRate ? 'criteria-peak-total' : ''; ?>">
                            <?php echo format_dashboard_percent($legacyTotalWeakCount, $legacyWeakCriteriaTotals['observed_teachers']); ?>
                        </td>
                    <?php } ?>
                </tr>
            </table>
        </div>

        <div class="dashboard-table-wrap" style="border: 0.5px solid; border-color:#0a53be">
            <table class="dashboard-table dashboard-table--criteria">
                <tr>
                    <th colspan="12" class="section-banner">BÁO CÁO ĐIỂM YẾU CỦA GIÁO VIÊN THEO CHƯƠNG TRÌNH MỚI (CK)</th>
                </tr>
                <tr>
                    <th class="metric-label">STT</th>
                    <th class="metric-label">V&#249;ng</th>
                    <?php foreach ($ckWeakCriteriaConfig as $ckCriterion) { ?>
                        <th class="metric-label"><?php echo display_text($ckCriterion['label']); ?></th>
                    <?php } ?>
                </tr>
                <?php if (count($ckWeakCriteriaStatsList) > 0) { ?>
                    <?php $ckWeakCriteriaIndex = 0; ?>
                    <?php foreach ($ckWeakCriteriaStatsList as $ckWeakCriteriaStat) { ?>
                        <?php
                        $ckWeakCriteriaIndex++;
                        $ckRegionTeacherCount = isset($ckWeakCriteriaStat['observed_teachers']) ? (int)$ckWeakCriteriaStat['observed_teachers'] : 0;
                        ?>
                        <tr>
                            <td><?php echo $ckWeakCriteriaIndex; ?></td>
                            <td class="text-left"><?php echo display_text($ckWeakCriteriaStat['region_name']); ?></td>
                            <?php foreach ($ckWeakCriteriaConfig as $ckCriterion) { ?>
                                <?php
                                $ckWeakCount = isset($ckWeakCriteriaStat['criteria_counts'][$ckCriterion['field']]) ? (int)$ckWeakCriteriaStat['criteria_counts'][$ckCriterion['field']] : 0;
                                $ckWeakRate = calculate_dashboard_percent_value($ckWeakCount, $ckRegionTeacherCount);
                                $isCkPeakRate = $ckRegionTeacherCount > 0
                                        && $ckWeakRate > 0
                                        && abs($ckWeakRate - $ckWeakCriteriaMaxRateByField[$ckCriterion['field']]) < 0.00001;
                                ?>
                                <td class="<?php echo $isCkPeakRate ? 'criteria-peak' : ''; ?>">
                                    <?php echo format_dashboard_percent($ckWeakCount, $ckRegionTeacherCount); ?>
                                </td>
                            <?php } ?>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr class="empty-row">
                        <td colspan="12">Kh&#244;ng c&#243; d&#7919; li&#7879;u theo ti&#234;u ch&#237; ch&#432;&#417;ng tr&#236;nh m&#7899;i trong kho&#7843;ng th&#7901;i gian &#273;&#432;&#7907;c ch&#7885;n.</td>
                    </tr>
                <?php } ?>
                <tr class="total-row">
                    <td colspan="2" class="text-left">T&#7893;ng</td>
                    <?php foreach ($ckWeakCriteriaConfig as $ckCriterion) { ?>
                        <?php
                        $criterionField = $ckCriterion['field'];
                        $ckTotalWeakCount = isset($ckWeakCriteriaTotals['criteria_counts'][$criterionField]) ? (int)$ckWeakCriteriaTotals['criteria_counts'][$criterionField] : 0;
                        $ckTotalRate = isset($ckWeakCriteriaTotalRateByField[$criterionField]) ? (float)$ckWeakCriteriaTotalRateByField[$criterionField] : 0;
                        $isCkTotalPeakRate = $ckTotalRate > 0
                                && abs($ckTotalRate - $ckWeakCriteriaTotalMaxRate) < 0.00001;
                        ?>
                        <td class="<?php echo $isCkTotalPeakRate ? 'criteria-peak-total' : ''; ?>">
                            <?php echo format_dashboard_percent($ckTotalWeakCount, $ckWeakCriteriaTotals['observed_teachers']); ?>
                        </td>
                    <?php } ?>
                </tr>
            </table>
        </div>
    </div>
</center>

<?php
print_footer();
?>
