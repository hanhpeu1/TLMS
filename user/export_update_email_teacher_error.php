<?php
include "resource.inc";
session_start();
if (!isset($_SESSION['error_arrs']) || empty($_SESSION['error_arrs'])) {
    echo "Không có dữ liệu để xuất Excel";
    return;
}

$arrs = $_SESSION['error_arrs'];
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Danh sách dữ liệu lỗi.xls");
header('Content-type: text/html; charset=UTF-8');
?>
<table>
    <thead>
    <tr>
        <th style="width: 3%;">STT</th>
        <th style="width: 3%;">Mã GV</th>
        <th style="width: 10%;">CAMPUS </th>
        <th style="width: 10%;">Tên theo passport</th>
        <th style="width: 10%;">NGÀY SINH</th>
        <th style="width: 5%;">PASSPORT</th>
        <th style="width: 5%;">Email cá nhân</th>
        <th style="width: 5%;">Email công ty</th>
        <th style="width: 5%;">SỐ ĐIỆN THOẠI</th>
        <th style="width: 15%;">Lỗi</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($arrs as $key => $item ) {
        ?>
        <tr>
            <td><?php echo $k + 1; ?></td>
            <td><?php echo $item['maGv']; ?></td>
            <td><?php echo $item['campus']; ?></td>
            <td><?php echo $item['nameGv']; ?></td>
            <td><?php echo $item['ngaySinh']; ?></td>
            <td><?php echo $item['passport']; ?></td>
            <td><?php echo $item['emailCaNhan']; ?></td>
            <td><?php echo $item['emailCongTy']; ?></td>
            <td><?php echo $item['phone'] ?></td>
            <td><?php echo $item['error'] ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
