<?php
include '../lib/PHPExcel/IOFactory.php';
include '../lib/PHPExcel.php';
include "resource.inc";
$aut = getAuthorised();

print_header(array('FU', _('Người dùng'), _('Nhập người dùng')), '', $aut[1]);
global $db_common_host, $db_common_login, $db_common_password, $db_common_database;
$thongbao         = "";
$login            = "";
$UserName         = $_SESSION['UserName'];
$arrs             = array();
$ids = '';
$number_success = 0;
$number_error = 0;
function pushError(&$arrs, $region, $center, $teacher, $code, $nationality, $hinhThuc, $batDau, $email, $content) {
    $arrs[] = array(
        'region' => $region,
        'center' => $center,
        'teacher' => $teacher,
        'code' => $code,
        'nationality' => $nationality,
        'hinhThuc' => $hinhThuc,
        'batDau' => $batDau,
        'email' => $email,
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

                $region = $rowData[$row-1][0];

                $center = $rowData[$row-1][1];
                $teacher = $rowData[$row-1][2];
                $code = $rowData[$row-1][3];
                $nationality = $rowData[$row-1][4];
                $hinhThuc = $rowData[$row-1][5];
                $batDau = isset($rowData[$row-1][6]) ? $rowData[$row-1][6] : null;
                $email = $rowData[$row-1][7];
                if (!empty($batDau)) {
                    if (is_numeric($batDau)) {
                        $phpDate = PHPExcel_Shared_Date::ExcelToPHP($batDau);
                        $batDau = date("d/m/Y", $phpDate);
                    } else {
                        $time = strtotime($batDau);
                        if ($time) {
                            $batDau = date("d/m/Y", $time);
                        } else {
                            $batDau = null;
                        }
                    }
                } else {
                    $batDau = null;
                }
                if (empty($code)) {
                    $number_error = $number_error + 1;
                    pushError($arrs, $region, $center, $teacher, $code, $nationality, $hinhThuc, $batDau, $email, 'Mã giáo viên trống');
                    continue;
                }
                if (!empty($email)) {
                    // Truy vấn lấy 1 record theo email
                    $sql = "SELECT * FROM fu_user WHERE user_email = '$email' LIMIT 1";
                    $infoUser = $database->excute_query_return_record($sql);
                    if ($infoUser) {
                        $ids = $ids .', '.$infoUser['id'];
                        $update = "UPDATE fu_user SET ma_nguoi_dung = '$code' WHERE user_email = '$email'";
                        if (!$database->query($update)) {
                            pushError($arrs, $region, $center, $teacher, $code, $nationality, $hinhThuc, $batDau, $email, ' Update thất bại');
                            $number_error = $number_error + 1;
                        }else{
                            $number_success = $number_success + 1;
                        }
                    }else{
                        $number_error = $number_error + 1;
                        pushError($arrs, $region, $center, $teacher, $code, $nationality, $hinhThuc, $batDau, $email, 'Không tồn tại thông tin người dùng');
                    }
                }else{
                    $number_error = $number_error + 1;
                    pushError($arrs, $region, $center, $teacher, $code, $nationality, $hinhThuc, $batDau, $email, 'Email không tồn tại');
                    continue;
                }
            }
        }
        if(count($arrs)) {
            session_start();
            $_SESSION['error_arrs'] = $arrs;
        ?>
        Đã cập nhập thành công: <?php echo $number_success; ?><br>
        Lỗi: <?php echo $number_error; ?>
            <table class="sortable table table-striped">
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
            <?php foreach ($arrs as $k => $item){ ?>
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
            <?php }?>
                <tr>
                    <td colspan="8">
                        <a href="export_code_user_error.php" target="_blank">Xuất Excel trường hợp lỗi</a>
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


