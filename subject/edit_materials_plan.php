<?php
include("resource.inc");

$aut = getAuthorised();
//$additionalCondition = "";
$additionalCondition = "";
$is_check = true;
//if (isset($aut[1]) && $aut[1] != 'hanhdv@scotsenglish.vn') {
//    $additionalCondition = " AND parent_id IS NULL";
//    $is_check = false;
//}


$menu_array = array("../", "../subject/subject.showlist.php");
print_header(array($title_scots, $title_scots, $title_add), 'sortable', $aut[1]);
checkPermissionAndExit("subject_add");
$Id                  = mysql_real_escape_string(trim($_REQUEST['id']));
$sql                 = "SELECT * FROM syllabus_plan_document  where id = '$Id'";
$syllabusDocument    = $database->excute_query_return_record($sql);
$objSyllabusDocument = (object)$syllabusDocument;
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'dosave_document') {
        $target_dir = 'document/';
        $thongbao   = "";
        if (!empty($_POST["document_name"])) {
            $total_files = count($_POST["document_name"]);
            for ($key = 0; $key < $total_files; $key++) {
                $original_filename = $_FILES['fileUpload']['name'][$key];
                $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                $new_filename      = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
                $new_filename      = str_replace(" ", "_", $new_filename);
                $new_filename      = str_replace("'", "", $new_filename);
                $maxFileSize       = 300 * 1024 * 1024; //300MB
                $errors            = array();
                if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                    $errors[$key] = 'File size is greater than allowed size';
                    echo 'File size is greater than allowed size';
                    exit;
                }

                $document_name  = mysql_real_escape_string($_POST["document_name"][$key]);
                $document_link  = mysql_real_escape_string($_POST["document_link"][$key]);
                $document_order = mysql_real_escape_string($_POST["document_order"][$key]);
                $is_download = (int) $_POST['is_download'][$key];
                $is_print = (int) $_POST['is_print'][$key];

                $document_file   = "";
                $create_by       = "";
                $document_status = 0;

                if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                    $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                    continue;
                }
                if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "" && empty($objSyllabusDocument->document_file)) {
                    $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                    continue;
                }
                if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                    move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                    if ($_FILES['fileUpload']['size'][$key] > 0) {
                        // code mới
                        $document_file = $new_filename;
                        $is_convert = $objSyllabusDocument->is_convert;
                        if((in_array(strtolower($ext), array('zip'))) && $is_check && $syllabusDocument->document_type == 'materials') {
                            //echo '<pre>'; print_r('Duy'); echo '</pre>';die();
                            $filename_no_ext = pathinfo($original_filename, PATHINFO_FILENAME);
                            $nameNotExtNew        = common::khongdau($filename_no_ext) . "_" . strtotime("now");
                            $destinationFolder = '/var/www/html/tlms/subject/document/';
                            $extractTo = $destinationFolder . $nameNotExtNew;
                            $zipFilePath = '../subject/document/' . $new_filename;
                            $zip = new ZipArchive();

                            if ($zip->open($zipFilePath) === true) {
                                if (!is_dir($extractTo)) {
                                    mkdir($extractTo, 0777, true);
                                }

                                $zip->extractTo($extractTo);
                                $zip->close();
                            }
                            if (file_exists($zipFilePath)) {
                                unlink($zipFilePath);                // Xóa file zip
                            }
                            $document_file = $nameNotExtNew.'/index.html';

                            $is_convert = 1;
                        }

                        $sql           = "update syllabus_plan_document set document_file = '$document_file', is_convert = '$is_convert'  where id ='$Id'";
                        $database->excute_non_query($sql);
                    }
                }

                $sql = "update syllabus_plan_document set document_name = '$document_name', document_link = '$document_link', document_order='$document_order', is_download='$is_download', is_print='$is_print' where id ='$Id'";
                $database->excute_non_query($sql);

                $thongbao            = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                $sql                 = "SELECT * FROM syllabus_plan_document  where id = '$Id'";
                $syllabusDocument    = $database->excute_query_return_record($sql);
                $objSyllabusDocument = (object)$syllabusDocument;
            }
        }
        echo "<br/>";
        echo "<br/>";
        echo "<h4 style='color:blue; text-align:center;'> $thongbao</h4>";
    }
}
?>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script type="text/javascript">
    function dosubmit(action) {
        var form = document.form_textbook;
        form.action.value = action;
        var document_name = document.getElementsByClassName("document_name");
        var fileUpload = document.getElementsByClassName("fileUpload");

        for (var i = 0; i < document_name.length; ++i) {
            if (document_name[i].value === '') {
                alert("Xin nhập đầy đủ Tên Text Book");
                document_name[i].focus();
                return false;
            }
        }

        form.submit();
    }
</script>

<div class="title-title">
    <div class="icon">
        <ul>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li class="li-center">
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
            <li>
                <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                     data-prefix="fas" data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 576 512" data-fa-i2svg="">
                    <path fill="currentColor"
                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                </svg>
                <!-- <i class="fas fa-star"></i> -->
            </li>
        </ul>
    </div>
</div>

<form method='post' enctype='multipart/form-data' name="form_textbook" id="form_textbook">
    <div id="textbook">
        <div id="tabs-completed_course" align="left">
            <h3 style="text-align: center"><?php
                echo _("Edit Materials Main Contents ");
                ?></h3>
            <h4 style="text-align: center;color: red">(Note that the system only accepts files with the following
                formats:
                jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx, pptx, ppt, audio, video)</h4>
            <div class="changebox">
                <table class="add-document-textbook table table-striped">
                    <tr>
                        <td>
                            <? echo $title_material_name; ?><span style="color: red;font-weight: bold;"> * </span> :
                            <input
                                    class="document_name form-control" type="text" name="document_name[]"
                                    placeholder="Material Name"
                                    style="width:250px"
                                    value="<? echo $objSyllabusDocument->document_name; ?>">
                        </td>

                        <td>
                            <? echo $title_material_link; ?> : <input
                                    class="document_link form-control" type="text" name="document_link[]"
                                    placeholder="Material Link"
                                    style="width:250px"
                                    value="<? echo $objSyllabusDocument->document_link; ?>">
                        </td>

                        <td><? echo $title_document_file_upload; ?><input type="file" class="fileUpload form-control"
                                                                          name="fileUpload[]">
                            <input type="hidden" name="type[]" value="">
                        </td>
                        <td>
                            <? echo $title_order; ?> : <input
                                    class="document_order form-control" type="text" name="document_order[]"
                                    placeholder="Order"
                                    style="width:100px"
                                    value="<? echo $objSyllabusDocument->document_order; ?>">
                        </td>
                        <td>
                            <? echo 'Download'; ?> :
                            <select name="is_download[]" id="" class="form-control">
                                <option value="0" <?php echo $objSyllabusDocument->is_download == 0 ? 'selected' : '' ?> >NO</option>
                                <option value="1" <?php echo $objSyllabusDocument->is_download == 1 ? 'selected' : '' ?>>YES</option>
                            </select>
                        </td>
                        <td>
                            <? echo 'Print'; ?> :
                            <select name="is_print[]" id="" class="form-control">
                                <option value="0" <?php echo $objSyllabusDocument->is_print == 0 ? 'selected' : '' ?> >NO</option>
                                <option value="1" <?php echo $objSyllabusDocument->is_print == 1 ? 'selected' : '' ?>>YES</option>
                            </select>
                        </td>
                    </tr>
                </table>
                <br/>
                <div>
                    <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
                    <input type="hidden" name="type" value="<?php echo $_REQUEST['type']; ?>"/>
                    <input type="hidden" id="url_upload" name="url_upload" value="">

                    <input type="hidden" id="action" name="action" value="">
                    <input class="form-btn-link-add " name="dosave" type="button"
                           onclick="dosubmit('dosave_document')" style="display: block;margin: 0 auto;"
                           value="<?php echo $title_save; ?>">
                    <br/>
                    <br/>
                </div>
            </div>
        </div>
    </div>
</form>
