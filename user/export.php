<?php
include "resource.inc";
checkPermissionAndExit("user_export");
$campus_id    = isset($_GET['campus_id']) ? $_GET['campus_id'] : '';
$user_level   = isset($_GET['user_level']) ? $_GET['user_level'] : '';
$staff_type   = isset($_GET['staff_type']) ? $_GET['staff_type'] : '';
$is_delete    = isset($_GET['is_delete']) ? $_GET['is_delete'] : '';
$search_value = isset($_GET['search_value']) ? $_GET['search_value'] : '';
$where        = "1 = 1 ";
if ($campus_id !== '') {
    $campus_id = (int) $campus_id;

    $where .= " AND EXISTS (
        SELECT 1
        FROM fu_user_campus uc
        WHERE uc.user_login = u.user_login
        AND uc.campus_id = $campus_id
    )";
}

if ($user_level !== '') {
    $where .= " AND u.user_level = '" . addslashes($user_level) . "'";
}

if ($staff_type !== '' && $staff_type != '0') {
    $where .= " AND u.staff_type = '" . addslashes($staff_type) . "'";
}

if ($is_delete !== '') {
    $where .= " AND u.is_delete = '" . addslashes($is_delete) . "'";
}

if ($search_value !== '') {
    $search = addslashes($search_value);

    $where .= " AND (
        u.user_code LIKE '%$search%'
        OR u.user_givenname LIKE '%$search%'
        OR u.user_surname LIKE '%$search%'
        OR u.user_middlename LIKE '%$search%'
        OR u.user_login LIKE '%$search%'
        OR u.user_email LIKE '%$search%'
    )";
}


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Danh_Sach_Nguoi_Dung.xls");
header('Content-type: text/html; charset=UTF-8');
echo "\xEF\xBB\xBF";
$sql = "SELECT u.* FROM fu_user u WHERE $where ORDER BY u.user_code ASC";
$ds  = $database->excute_query_return_array_list($sql);
?>
<style>
    table, th, td {
        border-collapse: collapse;
    }
    th, td {
        padding: 5px;
        text-align: left;
    }
</style>
<table>
    <thead>
    <tr >
        <th>#</th>
        <th><?php echo "User Type"; ?></th>
        <th><?php echo "User Login"; ?></th>
        <th><?php echo "Mã Người Dùng"; ?></th>
        <th><?php echo "Onboard Date"; ?></th>
        <th><?php echo "Working Days"; ?></th>
        <th><?php echo "Observation Count"; ?></th>
        <th><?php echo "Latest Observation Date"; ?></th>
        <th><?php echo "Email"; ?></th>
        <th><?php echo "Surname"; ?></th>
        <th><?php echo "Middle Name"; ?></th>
        <th><?php echo "Givenname Name"; ?></th>
        <th><?php echo "Nick name"; ?></th>
        <th><?php echo "Phone"; ?></th>
        <th><?php echo "Sex"; ?></th>
        <th><?php echo "Status"; ?></th>
    </tr>
    </thead>
    <tbody>
    <?php
    for ($i = 0; $i < count($ds); $i++) {
        $obj = $ds[$i];

        $email = $obj->user_login;
        $sql = "SELECT id, teacher_login, date_observed
                    FROM observation_teacher
                    WHERE teacher_login = '$email'
                    ORDER BY 
                        CASE 
                            WHEN date_observed LIKE '%:%' 
                            THEN STR_TO_DATE(date_observed, '%d/%m/%Y %H:%i')
                            ELSE STR_TO_DATE(date_observed, '%d/%m/%Y')
                        END DESC";
        $result = $database->excute_query_return_array_list($sql);
        $totalObservation = 0;
        if (!empty($result)) {
            $totalObservation = count($result);
        }
        $firstObservation = null;
        if (!empty($result)) {
            $firstObservation = $result[0];
        }
        $startDate = DateTime::createFromFormat('d/m/Y', $obj->start_of_work);
        $today = new DateTime();
        $diff = $today->diff($startDate);
        $numberOfDays = (int)$diff->days;
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php
                if ($obj->user_level == 1) {
                    echo "Staff";
                    if ($obj->staff_type == 1) {
                        echo " (AS)";
                    }
                    if ($obj->staff_type == 2) {
                        echo " (AF)";
                    }
                    if ($obj->staff_type == 3) {
                        echo " (CM)";
                    }
                } else if ($obj->user_level == 2) {
                    echo "Teacher";
                } else if ($obj->user_level == 3) {
                    echo "TA";
                } ?></td>
            <td><?php echo $obj->user_login ?></td>
            <td><?php echo $obj->ma_nguoi_dung ?></td>
            <td><?php echo $obj->start_of_work ?></td>
            <td>
                <?php
                $exclamationMark = '';
                if ($totalObservation == 0 && $numberOfDays > 50) {
                    $exclamationMark = '!';
                    echo '<strong style="color: red; font-size: 20px">'.$exclamationMark.'</strong><strong>'. $numberOfDays.'</strong>';
                }else{
                    echo $numberOfDays;
                }
                ?>
            </td>

            <td><?php echo $totalObservation ?></td>
            <td><?php
                $dateObservedDisplay = '';

                if (!empty($firstObservation->date_observed)) {
                    $dateObserved = trim($firstObservation->date_observed);

                    if (strpos($dateObserved, ':') !== false) {
                        $dateObj = DateTime::createFromFormat('d/m/Y H:i', $dateObserved);
                    } else {
                        $dateObj = DateTime::createFromFormat('d/m/Y', $dateObserved);
                    }

                    if ($dateObj) {
                        $dateObservedDisplay = $dateObj->format('d/m/Y');
                    }
                }

                echo $dateObservedDisplay
                ?>
            </td>
            <td><?php echo $obj->user_email ?></td>
            <td><?php echo htmlspecialchars($obj->user_surname) ?></td>
            <td><?php echo htmlspecialchars($obj->user_middlename) ?></td>
            <td><?php echo htmlspecialchars($obj->user_givenname) ?></td>
            <td><?php echo htmlspecialchars($obj->nick_name) ?></td>
            <td><?php echo htmlspecialchars($obj->user_telephone) ?></td>
            <td><?php echo($obj->gender == 1 ? "Male" : "Female") ?></td>
            <td><?php echo($obj->is_delete == 1 ? "DeActive" : "Active") ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
