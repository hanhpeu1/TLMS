<?php
include '../lib/PHPExcel/IOFactory.php';
include "resource.inc";
$aut = getAuthorised();
if ($aut[0] != 13 && $aut[0] != 1 && $aut[0] != 4) {
    header("Location: ../access_denied.php");
}
print_header(array('FU', _('Người dùng'), _('Nhập người dùng')), '', $aut[1]);
global $db_common_host, $db_common_login, $db_common_password, $db_common_database;

function get_next_row($current_session, $current_col, $current_row, &$worksheet)
{
    global $worksheet;
    for ($i = $current_row + 1; $i < $current_row + 20; $i++) {
        if ($worksheet->getCellByColumnAndRow($current_col, $i)->getValue() != "") {
            return $i;
        }
    }
    return 0;
}

function chuanhoa($content)
{
    $content = trim($content);
    $content = str_replace("-", "", $content);
    $content = preg_replace('/\s+/', '', $content);
    $content = preg_match("/[Pp]{1}[HhKkTtBbAaQqDdSs]{1}\d{5}/", $content, $matches);
    return $matches[0];
}

$fileType         = 'Excel5';
$fileName         = 'testFile.xls';
$objReader        = PHPExcel_IOFactory::createReader($fileType);
$thongbao         = "";
$login            = "";
$sql              = "SELECT role_id FROM dra_t1_user_role WHERE user_login = '" . trim(($aut[1])) . "'";
$ds_role_one_user = $database->excute_query_return_array_list($sql);
$UserName         = $_SESSION['UserName'];
if ($_POST['action'] == 'save') {
    $filename_up     = $_REQUEST["filename"];
    $objPHPExcel     = $objReader->load("newuser/$filename_up");
    $sheetNames      = $objPHPExcel->getSheetNames();
    $worksheet       = $objPHPExcel->setActiveSheetIndex(0);
    $objWorksheet    = $objPHPExcel->getActiveSheet();
    $highestRow      = $objWorksheet->getHighestRow();
    $first_col       = 0;
    $first_row       = 2;
    $number_col      = 10;
    $current_col     = $first_col;
    $current_row     = $first_row;
    $current_session = $worksheet->getCellByColumnAndRow($first_col, $first_row)->getValue();
    $i               = 0;

    do {
        $i++;
        $UserType       = $worksheet->getCellByColumnAndRow($current_col, $current_row)->getValue();
        $StaffType      = $worksheet->getCellByColumnAndRow($current_col + 1, $current_row)->getValue();
        $UserLogin      = $worksheet->getCellByColumnAndRow($current_col + 2, $current_row)->getValue();
        $Password       = $worksheet->getCellByColumnAndRow($current_col + 3, $current_row)->getValue();
        $Email          = $worksheet->getCellByColumnAndRow($current_col + 4, $current_row)->getValue();
        $Surname        = $worksheet->getCellByColumnAndRow($current_col + 5, $current_row)->getValue();
        $MiddleName     = $worksheet->getCellByColumnAndRow($current_col + 6, $current_row)->getValue();
        $GivenName      = $worksheet->getCellByColumnAndRow($current_col + 7, $current_row)->getValue();
        $Sex            = $worksheet->getCellByColumnAndRow($current_col + 8, $current_row)->getValue();
        $DateOfBirth    = $worksheet->getCellByColumnAndRow($current_col + 9, $current_row)->getValue();
        $Phone          = $worksheet->getCellByColumnAndRow($current_col + 10, $current_row)->getValue();
        $TypeOfContract = $worksheet->getCellByColumnAndRow($current_col + 11, $current_row)->getValue();
        $WorkLocation   = $worksheet->getCellByColumnAndRow($current_col + 12, $current_row)->getValue();


        $current_row     = get_next_row($current_session, $current_col, $current_row, $worksheet);
        $last_row        = $current_row;
        $UserType        = mysql_real_escape_string(trim($UserType));
        $StaffType       = mysql_real_escape_string(trim($StaffType));
        $UserLogin       = mysql_real_escape_string(trim($UserLogin));
        $Password        = mysql_real_escape_string(trim($Password));
        $Password        = md5($Password);
        $Email           = mysql_real_escape_string(trim($Email));
        $Surname         = mysql_real_escape_string(trim($Surname));
        $MiddleName      = mysql_real_escape_string(trim($MiddleName));
        $GivenName       = mysql_real_escape_string($GivenName);
        $Sex             = mysql_real_escape_string($Sex);
        $DateOfBirth     = mysql_real_escape_string($DateOfBirth);
        $DateOfBirth            = common::ConvertDateXuoi($DateOfBirth);
        $Phone           = mysql_real_escape_string($Phone);
        $TypeOfContract  = mysql_real_escape_string($TypeOfContract);
        $WorkLocation    = mysql_real_escape_string($WorkLocation);
        $aryWorkLocation = explode(",", $WorkLocation);

        $TypeOfContractInsert = $TypeOfContract == 1 ? "full_time" : "part_time";

        $duplicationUser = "";

        $sql             = "SELECT user_login FROM fu_user WHERE user_login = '$UserLogin'";
        $duplicationUser = $database->excute_query_get_one_result($sql);
        if ($duplicationUser != "") {
            $thongbao = $thongbao . sprintf(_("<p style ='color:red;'>%s - Người dùng có tên đăng nhập <b>%s</b> đã tồn tại trên hệ thống.</p><br>"), $i, $UserLogin);
        } else {

            $sql = "INSERT INTO fu_user(staff_type, user_level, user_code, user_login,user_pass, user_email, user_surname, user_middlename, user_givenname, gender, user_DOB, user_telephone, type_of_contract)"
                . " VALUES('$UserType', '$UserType', '$UserLogin', '$UserLogin', '$Password', '$Email', '$Surname', '$MiddleName',"
                . " '$GivenName', '$Sex', '$DateOfBirth', '$Phone', '$TypeOfContractInsert')";
            $database->excute_non_query($sql);
            $sql = "delete from fu_user_campus where user_login = '$UserLogin'";
            $database->excute_non_query($sql);
            foreach ($aryWorkLocation as $icampus) {
                $campusID = $database->excute_query_get_one_result("select id from fu_campus where campus_code = '$icampus'");
                $sql      = "insert into fu_user_campus(campus_id,user_login)
                values('$campusID','$UserLogin') ON DUPLICATE KEY UPDATE campus_id = $campusID";
                $database->excute_non_query($sql);
            }
            $thongbao = $thongbao . sprintf(_("<p style ='color:green;'>%s - Đã thêm người dùng có tên đăng nhập <b>%s</b> vào hệ thống.</p><br>"), $i, $UserLogin);
        }

    } while ($current_row > 0);

    unlink("newuser/$filename_up");
}
?>
<body>
<script type="text/javascript">
    function dosubmit() {
        var form = document.form2;
        form.action.value = 'save';
        form.submit();
    }

    function importuser() {
        var form = document.form2;
        form.action.value = 'importuser';
        form.submit();
    }
</script>
<h3><font color="red"><?php echo _("KIỂM TRA KĨ THÔNG TIN TRÊN EXCEL TRƯỚC KHI THỰC HIỆN THAO TÁC NÀY "); ?></h3></font>
<div class="thongbao">
    <?php
    if ($_POST['action'] == 'importuser') {
        if ($_FILES['csv'][size] > 0) {
            //get the csv file
            $file = $_FILES[csv][tmp_name];
            $name = $_FILES[csv][name];

            $ext = pathinfo($name, PATHINFO_EXTENSION);
            if ($ext == 'xls') {
                move_uploaded_file($file, 'newuser/' . $name);
            } else {
                echo "<h3 style='color:red'>Định dạng file không hợp lệ</h3>";
                exit;
            }
        }
        $objPHPExcel     = $objReader->load("newuser/$name");
        $sheetNames      = $objPHPExcel->getSheetNames();
        $worksheet       = $objPHPExcel->setActiveSheetIndex(0);
        $objWorksheet    = $objPHPExcel->getActiveSheet();
        $highestRow      = $objWorksheet->getHighestRow();
        $first_col       = 0;
        $first_row       = 2;
        $number_col      = 10;
        $current_col     = $first_col;
        $current_row     = $first_row;
        $current_session = $worksheet->getCellByColumnAndRow($first_col, $first_row)->getValue();
        $i               = 0;
        ?>
        <table>
            <tr>
                <th style="width: 3%;"><?php echo _("STT"); ?></th>
                <th style="width: 10%;"><?php echo _("UserType"); ?></th>
                <th style="width: 10%;"><?php echo _("StaffType"); ?></th>
                <th style="width: 10%;"><?php echo _("UserLogin"); ?></th>
                <th style="width: 5%;"><?php echo _("Password"); ?></th>
                <th style="width: 5%;"><?php echo _("Email"); ?></th>
                <th style="width: 5%;"><?php echo _("Surname"); ?></th>
                <th style="width: 5%;"><?php echo _("MiddleName"); ?></th>
                <th style="width: 5%;"><?php echo _("GivenName"); ?></th>
                <th style="width: 5%;"><?php echo _("Sex"); ?></th>
                <th style="width: 5%;"><?php echo _("DateOfBirth"); ?></th>
                <th style="width: 5%;"><?php echo _("Phone"); ?></th>
                <th style="width: 5%;"><?php echo _("TypeOfContract"); ?></th>
                <th style="width: 5%;"><?php echo _("WorkLocation"); ?></th>
            </tr>

            <?php
            do {
                $i++;
                $UserType       = $worksheet->getCellByColumnAndRow($current_col, $current_row)->getValue();
                $StaffType      = $worksheet->getCellByColumnAndRow($current_col + 1, $current_row)->getValue();
                $UserLogin      = $worksheet->getCellByColumnAndRow($current_col + 2, $current_row)->getValue();
                $Password       = $worksheet->getCellByColumnAndRow($current_col + 3, $current_row)->getValue();
                $Email          = $worksheet->getCellByColumnAndRow($current_col + 4, $current_row)->getValue();
                $Surname        = $worksheet->getCellByColumnAndRow($current_col + 5, $current_row)->getValue();
                $MiddleName     = $worksheet->getCellByColumnAndRow($current_col + 6, $current_row)->getValue();
                $GivenName      = $worksheet->getCellByColumnAndRow($current_col + 7, $current_row)->getValue();
                $Sex            = $worksheet->getCellByColumnAndRow($current_col + 8, $current_row)->getValue();
                $DateOfBirth    = $worksheet->getCellByColumnAndRow($current_col + 9, $current_row)->getValue();
                $Phone          = $worksheet->getCellByColumnAndRow($current_col + 10, $current_row)->getValue();
                $TypeOfContract = $worksheet->getCellByColumnAndRow($current_col + 11, $current_row)->getValue();
                $WorkLocation   = $worksheet->getCellByColumnAndRow($current_col + 12, $current_row)->getValue();


                $current_row    = get_next_row($current_session, $current_col, $current_row, $worksheet);
                $last_row       = $current_row;
                $UserType       = mysql_real_escape_string(trim($UserType));
                $StaffType      = mysql_real_escape_string(trim($StaffType));
                $UserLogin      = mysql_real_escape_string(trim($UserLogin));
                $Password       = mysql_real_escape_string(trim($Password));
                $Email          = mysql_real_escape_string(trim($Email));
                $Surname        = mysql_real_escape_string(trim($Surname));
                $MiddleName     = mysql_real_escape_string(trim($MiddleName));
                $GivenName      = mysql_real_escape_string($GivenName);
                $Sex            = mysql_real_escape_string($Sex);
                $DateOfBirth    = mysql_real_escape_string($DateOfBirth);
                $Phone          = mysql_real_escape_string($Phone);
                $TypeOfContract = mysql_real_escape_string($TypeOfContract);
                $WorkLocation   = mysql_real_escape_string($WorkLocation);

                ?>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php
                        switch ($UserType) {
                            case 1:
                                echo "Staff";
                                break;
                            case 2:
                                echo "Teacher";
                                break;
                            default:
                                return "N/A";
                        }
                        ?></td>
                    <td><?php  
                        switch ($StaffType) {
                            case 1:
                                echo "AS";
                                break;
                            case 2:
                                echo "AF";
                                break;
                            case 3:
                                echo "CM";
                                break;
                            default:
                                return "N/A";
                        }
                        ?></td>
                    <td><?php echo $UserLogin; ?></td>
                    <td><?php echo $Password; ?></td>
                    <td><?php echo $Email; ?></td>
                    <td><?php echo $Surname; ?></td>
                    <td><?php echo $MiddleName; ?></td>
                    <td><?php echo $GivenName; ?></td>
                    <td><?php echo $Sex == 1 ? "Nam" : "Nữ"; ?></td>
                    <td><?php echo $DateOfBirth; ?></td>
                    <td><?php echo $Phone; ?></td>
                    <td><?php
                        switch ($TypeOfContract) {
                            case 1:
                                echo "Full-time";
                                break;
                            case 2:
                                echo "Part-time";
                                break;

                            default:
                                return "N/A";
                        }
                        ?></td>
                    <td><?php echo $WorkLocation; ?></td>
                </tr>
                <?php
            } while ($current_row > 0);
            ?>
            <tr>
                <td colspan="8">
                    <form action="" method="post" enctype="multipart/form-data" name="form2" id="form2">
                        <input type="hidden" name="action" value=""/>
                        <input type="hidden" name="filename" value="<?php echo $name; ?>"/>
                        <input type="button" name="import" value="<?php echo _('Xác nhận'); ?>" onclick="javascript:if (confirm('Are you sure?'))
                                            dosubmit();" style="float:left;"/>
                    </form>
                </td>
            </tr>
        </table>
        <?php
    } else if ($_POST['action'] == 'save') {
        echo "<div style=\"padding:10px;padding-left:40px;\">" . $thongbao . "</div>";
    } else {
        ?><br/><br/>
        <h2><?php echo _("Nhập thông tin người dùng mới"); ?></h2>
        <hr/>
        <ul class="unstyled">
            <form action="" method="post" enctype="multipart/form-data" name="form2" id="form2">
                <?php echo _("Tạo một file Excel. Chú ý: chỉ chấp nhận file .xls (<b>không</b> xử lí với đuôi <b>.xlsx</b>) chứa thông tin người dùng theo mẫu sau: "); ?>
                <br/>
                <br/>
                <p>
                    <code> UserType | StaffType | UserLogin | Password | Email | Surname | Middle name | Given name |
                        Sex | Date Of Bỉrth | Phone |
                        Type Of Contract | Work Location
                    </code>

                </p>
                <br/>
                <?php echo _("Với điều kiện:"); ?>
                <ul>
                    <li>
                        <strong><?php echo _("UserType: 1: Staff  ; 2: Teacher; 3: TA"); ?></strong>
                    </li>
                    <li>
                        <strong><?php echo _("StaffType: 1: AS  ; 2: AF ; 3: CM"); ?></strong>
                    </li>

                    <li>
                        <strong><?php echo _("Date of birth : Fomat dạng text dd/mm/yyyy"); ?></strong>
                    </li>
                    <li>
                        <strong><?php echo _("Sex: 1: Male ; 0: Female"); ?></strong>
                    </li>
                    <li>
                        <strong><?php echo _("Type of contract: 1: Full-time ; 2: Part-time"); ?></strong>
                    </li>
                    <li>
                        <strong><?php echo _("Working Location: (Danh sách Campus Code cách nhau bằng dấu phâỷ, danh sách campus code lấy tại )."); ?>
                            <a
                                    href="https://tlms.scotsenglish.edu.vn/campus/index.php">tại đây.</a></strong></li>
                    <li> Download Template này <a href="TemplateImportUser.xls">tại đây.</a><br/><br/></li>
                </ul>
                <?php echo _("Duyệt tới file này sau đó nhấn nút <strong>Import thông tin.</strong>"); ?>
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
