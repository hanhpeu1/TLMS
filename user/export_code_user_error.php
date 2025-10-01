<?php
include "resource.inc";
session_start();
if (!isset($_SESSION['error_arrs']) || empty($_SESSION['error_arrs'])) {
    echo "Không có dữ liệu để xuất Excel";
    return;
}

$arrs = $_SESSION['error_arrs'];
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Danh_Sach_Nguoi_Dung.xls");
header('Content-type: text/html; charset=UTF-8');
?>
<table>
    <thead>
    <tr>
        <th style="width: 3%;">STT</th>
        <th style="width: 3%;">Vùng</th>
        <th style="width: 10%;">Trung tâm</th>
        <th style="width: 10%;">Tên giáo viên</th>
        <th style="width: 10%;">Mã giáo viên</th>
        <th style="width: 5%;">Quốc tịch</th>
        <th style="width: 5%;">Hình thức</th>
        <th style="width: 5%;">Bắt đầu</th>
        <th style="width: 5%;">Email</th>
        <th style="width: 15%;">Lỗi</th>
    </tr>
    </thead>
    <tbody>
    <?php
    foreach ($arrs as $key => $item ) {
        ?>
        <tr>
            <td><?php echo $k+1; ?></td>
            <td><?php echo $item['region']; ?></td>
            <td><?php echo $item['center']; ?></td>
            <td><?php echo $item['teacher']; ?></td>
            <td><?php echo $item['code']; ?></td>
            <td><?php echo $item['nationality']; ?></td>
            <td><?php echo $item['hinhThuc']; ?></td>
            <td><?php echo $item['batDau']; ?></td>
            <td><?php echo $item['email'] ?></td>
            <td><?php echo $item['error'] ?></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
