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

function cleanImportValue($value)
{
    $value = trim((string)$value);
    return preg_replace('/\s+/', '', $value);
}

function escSql($value)
{
    $value = trim((string)$value);
    if (function_exists('mysql_real_escape_string')) {
        return mysql_real_escape_string($value);
    }
    if (function_exists('mysql_escape_string')) {
        return mysql_escape_string($value);
    }
    return addslashes($value);
}

function isCompanyEmail($email)
{
    return preg_match('/@(.+\.)?scotsenglish\.com$/i', trim((string)$email));
}

function getUserByCode($code)
{
    global $database;
    $code = escSql($code);
    if ($code === '') {
        return false;
    }
    $sql = "SELECT * FROM fu_user WHERE user_code = '$code' OR user_login = '$code' OR user_email = '$code' LIMIT 1";
    return $database->excute_query_return_record($sql);
}

function runUpdate($sql, &$errors)
{
    global $database;
    $result = $database->query($sql);
    if ($result === false) {
        $errors[] = $sql;
        return false;
    }
    return true;
}

function syncRelatedDataToCompanyEmail($oldEmail, $companyEmail, &$errors)
{
    $oldEmail = escSql($oldEmail);
    $companyEmail = escSql($companyEmail);

    if ($oldEmail === '' || $companyEmail === '' || strtolower($oldEmail) === strtolower($companyEmail)) {
        return true;
    }

    // Các bảng dưới đây thường có unique key theo cặp/cụm field.
    // Nếu email công ty đã có dòng tương ứng, cần xóa dòng email cá nhân trước để tránh duplicate khi UPDATE.
    $queries = array(
        "DELETE old_gt FROM fu_group_teacher old_gt INNER JOIN fu_group_teacher new_gt ON new_gt.groupid = old_gt.groupid AND new_gt.teacher_login = '$companyEmail' WHERE old_gt.teacher_login = '$oldEmail'",
        "UPDATE fu_group_teacher SET teacher_login = '$companyEmail' WHERE teacher_login = '$oldEmail'",

        "DELETE old_uc FROM fu_user_campus old_uc INNER JOIN fu_user_campus new_uc ON new_uc.campus_id = old_uc.campus_id AND new_uc.user_login = '$companyEmail' WHERE old_uc.user_login = '$oldEmail'",
        "UPDATE fu_user_campus SET user_login = '$companyEmail' WHERE user_login = '$oldEmail'",

        "DELETE old_role FROM dra_t1_user_role old_role INNER JOIN dra_t1_user_role new_role ON new_role.role_id = old_role.role_id AND new_role.role_alias = old_role.role_alias AND new_role.user_login = '$companyEmail' WHERE old_role.user_login = '$oldEmail'",
        "UPDATE dra_t1_user_role SET user_login = '$companyEmail' WHERE user_login = '$oldEmail'",

        "DELETE old_res FROM teacher_resources_detail old_res INNER JOIN teacher_resources_detail new_res ON new_res.resource_id = old_res.resource_id AND new_res.teacher_login = '$companyEmail' WHERE old_res.teacher_login = '$oldEmail'",
        "UPDATE teacher_resources_detail SET teacher_login = '$companyEmail' WHERE teacher_login = '$oldEmail'",

        "DELETE old_noti FROM notification_teacher old_noti INNER JOIN notification_teacher new_noti ON new_noti.notification_id = old_noti.notification_id AND new_noti.user_login = '$companyEmail' WHERE old_noti.user_login = '$oldEmail'",
        "UPDATE notification_teacher SET user_login = '$companyEmail' WHERE user_login = '$oldEmail'",

        "UPDATE notification SET teacher_login = '$companyEmail' WHERE teacher_login = '$oldEmail'",
        "UPDATE observation_teacher SET teacher_login = '$companyEmail' WHERE teacher_login = '$oldEmail'"
    );

    foreach ($queries as $sql) {
        runUpdate($sql, $errors);
    }

    return empty($errors);
}

function deactivateMergedPersonalUser($oldEmail, $companyUserId, &$errors)
{
    $oldEmail = escSql($oldEmail);
    $companyUserId = intval($companyUserId);

    if ($oldEmail === '' || $companyUserId <= 0) {
        return true;
    }

    // Không xóa user cá nhân để còn lịch sử; chỉ deactive để tránh login/danh sách bị trùng sau khi dữ liệu đã merge về email công ty.
    $sql = "UPDATE fu_user SET is_delete = 1 WHERE id <> $companyUserId AND (user_login = '$oldEmail' OR user_code = '$oldEmail' OR user_email = '$oldEmail')";
    return runUpdate($sql, $errors);
}

function buildUserUpdateFields($maGv, $dateBirthday, $passport, $soDienThoai)
{
    $updateFields = array();

    if (!empty($maGv)) {
        $updateFields[] = "ma_nguoi_dung = '" . escSql($maGv) . "'";
    }

    if (!empty($dateBirthday)) {
        $updateFields[] = "user_DOB = '" . escSql($dateBirthday) . "'";
    }

    if (!empty($passport)) {
        $updateFields[] = "passport_no = '" . escSql($passport) . "'";
    }

    if (!empty($soDienThoai)) {
        $updateFields[] = "user_telephone = '" . escSql($soDienThoai) . "'";
    }

    return $updateFields;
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
        if ($_FILES['csv']['size'] > 0) {
            //get the csv file
            $fileTmp = $_FILES['csv']['tmp_name'];
            $name = $_FILES['csv']['name'];
            $ext = pathinfo($name, PATHINFO_EXTENSION);
            $objPHPExcel = PHPExcel_IOFactory::load($fileTmp);

            $sheet = $objPHPExcel->getActiveSheet();

            $highestRow = $sheet->getHighestRow();
            $highestColumn = $sheet->getHighestColumn();

            for ($row = 2; $row <= $highestRow; $row++) {
                // File mẫu có cột A là STT, nên dữ liệu bắt đầu từ cột B.
                // Đọc trực tiếp từng cell để tránh lệch key do PHPExcel::rangeToArray trên các phiên bản khác nhau.
                $maGv = trim((string)$sheet->getCellByColumnAndRow(1, $row)->getValue());
                $campus = trim((string)$sheet->getCellByColumnAndRow(2, $row)->getValue());
                $nameGv = trim((string)$sheet->getCellByColumnAndRow(3, $row)->getValue());
                $birthday = $sheet->getCellByColumnAndRow(4, $row)->getValue();
                $passport = trim((string)$sheet->getCellByColumnAndRow(5, $row)->getValue());
                $emailCaNhan = cleanImportValue($sheet->getCellByColumnAndRow(6, $row)->getValue());
                $emailCongTy = cleanImportValue($sheet->getCellByColumnAndRow(7, $row)->getValue());
                $soDienThoai = str_replace("'", "", trim((string)$sheet->getCellByColumnAndRow(8, $row)->getValue()));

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

                if (empty($emailCongTy)) {
                    $number_error++;
                    pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Email công ty không tồn tại');
                    continue;
                }

                if (!isCompanyEmail($emailCongTy)) {
                    $number_error++;
                    pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Email công ty không thuộc domain scotsenglish.com');
                    continue;
                }

                $updateFields = buildUserUpdateFields($maGv, $dateBirthday, $passport, $soDienThoai);
                $companyUser = getUserByCode($emailCongTy);
                $personalUser = !empty($emailCaNhan) ? getUserByCode($emailCaNhan) : false;
                $syncErrors = array();

                if ($companyUser) {
                    $companyUserId = $companyUser['id'];

                    if (!empty($updateFields)) {
                        $update = "UPDATE fu_user SET " . implode(", ", $updateFields) . " WHERE id = $companyUserId";
                        runUpdate($update, $syncErrors);
                    }

                    if (!empty($emailCaNhan)) {
                        syncRelatedDataToCompanyEmail($emailCaNhan, $emailCongTy, $syncErrors);
                        if ($personalUser && $personalUser['id'] != $companyUserId) {
                            deactivateMergedPersonalUser($emailCaNhan, $companyUserId, $syncErrors);
                        }
                    }

                    if (empty($syncErrors)) {
                        $number_success++;
                        pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Đã đồng bộ dữ liệu liên quan về email công ty');
                    } else {
                        $number_error++;
                        pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Có lỗi khi đồng bộ: ' . implode(' | ', $syncErrors));
                    }
                    continue;
                }

                if ($personalUser) {
                    $personalUserId = $personalUser['id'];
                    $updateFields[] = "user_login = '" . escSql($emailCongTy) . "'";
                    $updateFields[] = "user_code = '" . escSql($emailCongTy) . "'";
                    $updateFields[] = "user_email = '" . escSql($emailCongTy) . "'";

                    $update = "UPDATE fu_user SET " . implode(", ", $updateFields) . " WHERE id = $personalUserId";
                    runUpdate($update, $syncErrors);
                    syncRelatedDataToCompanyEmail($emailCaNhan, $emailCongTy, $syncErrors);

                    if (empty($syncErrors)) {
                        $number_success++;
                        pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Đã đổi user cá nhân sang email công ty và đồng bộ dữ liệu liên quan');
                    } else {
                        $number_error++;
                        pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Có lỗi khi đổi email: ' . implode(' | ', $syncErrors));
                    }
                    continue;
                }

                $number_error++;
                pushError($arrs, $maGv, $campus, $nameGv, $birthday, $passport, $emailCaNhan, $emailCongTy, $soDienThoai, 'Không tìm thấy user theo email cá nhân hoặc email công ty');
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
                    <th style="width: 15%;">Kết quả</th>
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
                        <a href="export_update_email_teacher_error.php" target="_blank">Xuất Excel kết quả xử lý</a>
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

                <?php echo _("Ghi chú: Nếu có cả email cá nhân và email công ty, hệ thống sẽ đồng bộ dữ liệu liên quan về email công ty scotsenglish.com"); ?>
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

