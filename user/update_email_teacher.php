<?php
include '../lib/PHPExcel/IOFactory.php';
include '../lib/PHPExcel.php';
include "resource.inc";
$aut = getAuthorised();

print_header(array('FU', _('Người dùng'), _('Nhập người dùng')), '', $aut[1]);
global $db_common_host, $db_common_login, $db_common_password, $db_common_database;
$thongbao = "";
$login = "";
$UserName = $_SESSION['UserName'];
$arrs = array();
$ids = '';
$number_success = 0;
$number_error = 0;
function pushError(&$arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $phone, $content)
{
    $arrs[] = array(
        'maGv' => $maGv,
        'campus' => $campus,
        'nameGv' => $nameGv,
        'ngaySinh' => $birthday,
        'passport' => $passport,
        'emailCaNhan' => $emailCaNhan,
        'emailCongTy' => $emailCongTy,
        'phone' => $phone,
        'error' => $content
    );
}

?>
<body>
<script type="text/javascript">
    function dosubmit() {
        var form = document.form2;
        form.action.value = 'excel';
        form.submit();
    }

    function importuser() {
        var form = document.form2;
        form.action.value = 'importuser';
        form.submit();
    }
</script>
<h3><font color="red"><?php echo _("Cập nhật mã người dùng"); ?></h3></font>

<div class="thongbao">
    <?php
    if ($_POST['action'] == 'importuser') {
        if ($_FILES['csv'][size] > 0) {
            //get the csv file
            $fileTmp = $_FILES['csv']['tmp_name'];
            $name = $_FILES['csv']['name'];
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $objPHPExcel = PHPExcel_IOFactory::load($fileTmp);

            $sheet = $objPHPExcel->getActiveSheet();

            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = $sheet->rangeToArray(
                    "A{$row}:{$highestColumn}{$row}", // từ cột A đến cột cuối
                    NULL,
                    TRUE,
                    FALSE
                );
//                echo '<pre>'; print_r($rowData); echo '</pre>'; die;
                $maGv = $rowData[$row - 1][1];
                $campus = $rowData[$row - 1][2];
                $nameGv = $rowData[$row - 1][3];
                $birthday = $rowData[$row - 1][4];
                $passport = $rowData[$row - 1][5];
                $emailCaNhan = $rowData[$row - 1][6];
                $emailCaNhan = trim($emailCaNhan);
                $emailCaNhan = preg_replace('/\s+/', '', $emailCaNhan);
                $emailCongTy = $rowData[$row - 1][7];
                $emailCongTy = trim($emailCongTy);
                $emailCongTy = preg_replace('/\s+/', '', $emailCongTy);
                $soDienThoai = $rowData[$row - 1][8];
                $soDienThoai = str_replace("'", "", $soDienThoai);
                if (!empty($birthday)) {
                    if (is_numeric($birthday)) {
                        $phpDate = PHPExcel_Shared_Date::ExcelToPHP($birthday);
                        $dateBirthday = date("Y-m-d", $phpDate);
                    } else {
                        $time = strtotime($birthday);
                        if ($time) {
                            $dateBirthday = date("Y-m-d", $time);
                        } else {
                            $dateBirthday = null;
                        }
                    }
                } else {
                    $dateBirthday = null;
                }
                $updateFields = [];

                if (!empty($maGv)) {
                    $updateFields[] = "ma_nguoi_dung = '$maGv'";
                }

                if (!empty($dateBirthday)) {
                    $updateFields[] = "user_DOB = '$dateBirthday'";
                }

                if (!empty($passport)) {
                    $updateFields[] = "passport_no = '$passport'";
                }
                if (!empty($soDienThoai)) {
                    $updateFields[] = "user_telephone = '$soDienThoai'";
                }

                if (!empty($emailCongTy)) {
                    $sql = "SELECT * FROM fu_user WHERE user_code = '$emailCongTy' LIMIT 1";
                    $infoUser = $database->excute_query_return_record($sql);
                    if ($infoUser) {
                        $userId = $infoUser['id'];
                        $update = "UPDATE fu_user SET " . implode(", ", $updateFields) . " WHERE id = $userId";
                        $result = $database->query($update);
                        if ($result === false) {
                            pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, "Query: $update");
                        }else{
                            pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Đã tồn tại trên hệ thống và đã được update thông tin');
                        }
                        continue;
                    }

                }
                if (!empty($emailCaNhan)) {
                    // Truy vấn lấy 1 record theo email
                    $sql = "SELECT * FROM fu_user WHERE user_code = '$emailCaNhan' LIMIT 1";
                    $infoUser = $database->excute_query_return_record($sql);
                    if ($infoUser) {
                        $userId = $infoUser['id'];
                        $ids = $ids . ', ' . $infoUser['id'];
                        if (!empty($emailCongTy) && $infoUser['user_code'] !== $emailCongTy) {
                            $updateFields[] = "user_login = '$emailCongTy'";
                            $updateFields[] = "user_code = '$emailCongTy'";
                            $updateFields[] = "user_email = '$emailCongTy'";
                        }
                        if (!empty($updateFields)) {

                            $update = "UPDATE fu_user SET " . implode(", ", $updateFields) . " WHERE id = $userId";
                            $result = $database->query($update);
                            if ($result === false) {
                                $errorMessage = $database->error;
                                $errorCode    = $database->errno;
                                pushError($arrs, $maGv, $campus, $nameGv, $dateBirthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, "SQL Error (ID: $userId) - Code: {$database->errno} - Message: {$database->error} - Query: $update");
                                $number_error = $number_error + 1;
                            } else {
                                $number_success = $number_success + 1;
                                if (!empty($emailCongTy)) {
                                    $sql = "UPDATE fu_group_teacher SET teacher_login = '$emailCongTy' WHERE teacher_login = '$emailCaNhan'";
                                    $database->query($sql);
                                    $sql = "UPDATE notification_teacher SET user_login = '$emailCongTy' WHERE user_login = '$emailCaNhan'";
                                    $database->query($sql);
                                    $sql = "UPDATE dra_t1_user_role SET user_login = '$emailCongTy' WHERE user_login = '$emailCaNhan'";
                                    $database->query($sql);
                                    $sql = "UPDATE teacher_resources_detail SET teacher_login = '$emailCongTy' WHERE teacher_login = '$emailCaNhan'";
                                    $database->query($sql);
                                    $sql = "UPDATE observation_teacher SET teacher_login = '$emailCongTy' WHERE teacher_login = '$emailCaNhan'";
                                    $database->query($sql);
                                }
                            }

                        }

                    } else {
                        $number_error = $number_error + 1;
                        pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Không tồn tại thông tin người dùng');
                    }
                } else {
                    $number_error = $number_error + 1;
                    pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Email không tồn tại');
                    continue;
                }
            }
        }
        if (count($arrs)) {
            session_start();
            $_SESSION['error_arrs'] = $arrs;
            ?>
            Đã cập nhập thành công: <?php echo $number_success; ?><br>
            Lỗi: <?php echo $number_error; ?>
            <table class="sortable table table-striped">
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
                <?php foreach ($arrs as $k => $item) { ?>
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
                <?php } ?>
                <tr>
                    <td colspan="8">
                        <a href="export_update_email_teacher_error.php" target="_blank">Xuất Excel trường hợp lỗi</a>
                    </td>
                </tr>
            </table>

            <?php
        }
    } else {
        ?><br/><br/>
        <ul class="unstyled">
            <form action="" method="post" enctype="multipart/form-data" name="form2" id="form2">
                <?php echo _("Tạo một file Excel. Chú ý: chỉ chấp nhận file .xls (<b>không</b> xử lí với đuôi <b>.xlsx</b>) chứa thông tin người dùng theo mẫu sau: "); ?>
                <br/>
                <br/>

                <?php echo _("Ghi chú: Nếu trường hợp user đã tồn tại trên hệ thống. Hệ thống sẽ tự động update lại mã người dùng đó theo email"); ?>
                <br><?php echo _("Tải file mẫu tại đây: "); ?>
                <a href="TemplateImportUserCode.xls">tại đây.</a>
                <br/><br/>
                <input name="csv" type="file" id="csv"/>
                <input type="hidden" name="action" value=""/>
                <input type="button" name="import" value="<?php echo _('Import thông tin'); ?>"
                       onclick="javascript:importuser();"/>
            </form>
        </ul>
    <?php } ?>
</div>
</body>
</html>
<?php print_footer(); ?>


