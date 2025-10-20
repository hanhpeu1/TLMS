<?php
include "resource.inc";
checkPermissionAndExit("user_export");
$level        = $_REQUEST['user_level'];
$search_value = $_REQUEST['search_value'];
$where        = "1 = 1 ";

if ($level !== null && $level !== '') {
    $where .= " and user_level = $level ";
}
if ($search_value !== null && $search_value !== '') {
    $where .= " and ( user_code  like '%$search_value%' or user_givenname like '%$search_value%' or user_surname like '%$search_value%' or user_middlename like '%$search_value%' or user_login like '%$search_value%' or user_email like '%$search_value%') ";
}

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Danh_Sach_Nguoi_Dung.xls");
header('Content-type: text/html; charset=UTF-8');
echo "\xEF\xBB\xBF";
$sql = "select * from fu_user where $where ORDER BY user_code ASC";
$ds  = $database->excute_query_return_array_list($sql);
?>
<style>
    table, th, td {
        border: 1px solid black;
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
        <th><?php echo "User Login"; ?></th>
        <th><?php echo "Mã Người Dùng"; ?></th>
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
        ?>
        <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo $obj->user_login ?></td>
            <td><?php echo $obj->ma_nguoi_dung ?></td>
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
