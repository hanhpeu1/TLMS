<?php
include '../lib/PHPExcel/IOFactory.php';
include_once "resource.inc";

function get_next_row($current_session, $current_col, $current_row, &$worksheet)
{
    global $worksheet;
    for ($i = $current_row + 1; $i < $current_row + 20; $i++) {
        $next_session = trim($worksheet->getCellByColumnAndRow($current_col, $i)->getCalculatedValue());
        if ($next_session !== '' && $next_session != $current_session) {
            return $i;
        }
    }
    return 0;
}

$database = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut      = getAuthorised();
print_header(array('Scot', 'Subject', 'Import syllabus'), 'sortable', $aut[1]);
$syllabus_id = $_POST['syllabus_id'] ? $_POST['syllabus_id'] : $_REQUEST['syllabus_id'];
$sql         = "update  t7_grade_syllabus a, fu_subject b set a.subject_code=b.subject_code where a.subject_id=b.id and b.id='$syllabus_id'";
$database->excute_non_query($sql);
$fileType  = 'Excel5';
$objReader = PHPExcel_IOFactory::createReader($fileType);

if ($_FILES['csv'][size] > 0) {
    $file         = $_FILES[csv][tmp_name];
    $objPHPExcel  = $objReader->load($file);
    $sheetNames   = $objPHPExcel->getSheetNames();
    $worksheet    = $objPHPExcel->setActiveSheetIndex(0);
    $objWorksheet = $objPHPExcel->getActiveSheet();
    $highestRow   = $objWorksheet->getHighestRow();
    $first_col    = 0;
    $first_row    = 2;
    $number_col   = 4;
    $current_col  = $first_col;
    $current_row  = $first_row;
    $header_second_col = strtolower(trim($worksheet->getCellByColumnAndRow($current_col + 1, 1)->getValue()));
    $has_lecture_col = ($header_second_col == 'lecture');
    do {

        $current_session = $worksheet->getCellByColumnAndRow($current_col, $current_row)->getCalculatedValue();
        $lecture_name    = $has_lecture_col ? $worksheet->getCellByColumnAndRow($current_col + 1, $current_row)->getValue() : '';
        $unit            = $worksheet->getCellByColumnAndRow($current_col + ($has_lecture_col ? 2 : 1), $current_row)->getValue();
        $muc_tieu        = $worksheet->getCellByColumnAndRow($current_col + ($has_lecture_col ? 3 : 2), $current_row)->getValue();
        $noi_dung        = $worksheet->getCellByColumnAndRow($current_col + ($has_lecture_col ? 4 : 3), $current_row)->getValue();
        $tu_hoc          = $worksheet->getCellByColumnAndRow($current_col + ($has_lecture_col ? 5 : 4), $current_row)->getValue();

        $current_row = get_next_row($current_session, $current_col, $current_row, $worksheet);
        $last_row    = $current_row;
        $current_session = mysql_real_escape_string(trim($current_session));
        $lecture_name    = mysql_real_escape_string($lecture_name);
        $unit            = mysql_real_escape_string($unit);
        $muc_tieu        = mysql_real_escape_string($muc_tieu);
        $noi_dung        = mysql_real_escape_string($noi_dung);
        $tu_hoc          = mysql_real_escape_string($tu_hoc);

        $lecture_update = $has_lecture_col ? "lecture_name='$lecture_name', " : '';
        $sql = "UPDATE t7_syllabus_plan set " . $lecture_update . "unit='$unit', noi_dung='$noi_dung',tu_hoc='$tu_hoc', muc_tieu = '$muc_tieu' WHERE course_session='$current_session' and syllabus_id='$syllabus_id'";
        $database->excute_non_query($sql);
    } while ($current_row > 0);
    $subject_id = mysql_real_escape_string(trim($_REQUEST['id']));
    $msg        .= "<br>Có $current_session buổi học đã được cập nhật thành công.<br /><a href='subject.add.php?id=$subject_id&syllabus_id=$syllabus_id'>Quay lại</a>";
    unlink("temp/abc.xls");
}
?>
    <body>
    <h3><font color="red"> <?php if (!$msg) { ?>Import Syllabus Plan From Excel<?php } ?><?php echo $msg ?></h3></font>
    <hr/>
    <ul class="unstyled">
    </ul>
    <?php
    if (!empty($_GET[success])) {
        echo "<font style='color: green'><strong>Dữ liệu đã được cập nhật.</strong></font><br /><br />";
    } //generic success notice  
    ?>
    <form action="" method="post" enctype="multipart/form-data" name="form2" id="form2">
        <span class="badge badge-info">1. </span> Tạo một file Excel theo thứ tự cột: NO, Lecture, Unit, Section/Object, Main contents, Homework. Chú ý: chỉ chấp nhận file .xls
        (<b>không</b> xử lí với đuôi <b>.xlsx</b><br/>

        <?php echo _("Với điều kiện:"); ?>
        <ul>
            <li> Download Template này <a href="TemplateImportSyllabusPlan.xls?v=<?php echo filemtime('TemplateImportSyllabusPlan.xls'); ?>">tại đây.</a><br/><br/></li>
        </ul>
        <span class="badge badge-info">2/</span> <?php echo _("Duyệt tới file này sau đó nhấn nút <strong>Import thông tin.</strong>"); ?>
        <br/><br/>
        Chọn file Excel cần import: <br/>
        <input name="csv" type="file" id="csv"/>
        <input type="submit" name="Submit" value="Import CSV"/>
        <input type="hidden" name="syllabus_id" value="<?php echo $_REQUEST['syllabus_id']; ?>"/>
        <input type="hidden" name="subject_id" value="<?php echo $_REQUEST['id']; ?>"/>
    </form>
    </body>
    </html>
<?php print_footer(); ?>