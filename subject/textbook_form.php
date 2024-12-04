<?php
include("resource.inc");
global $db_common_host, $db_common_login, $db_common_password, $db_common_database;
$UserName                      = $_SESSION['UserName'];
$checkPermissionConnectAllData = checkPermission("conect_all_data");

$sql                = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser           = $database->excute_query_return_record($sql);
$user_level         = $infoUser['user_level'];
$statusViewLinkFile = false;

if ($user_level == 2 || ($user_level == 1 and ($checkPermissionConnectAllData || empty($obj_syllabus->disable_view_file_staff)))) {
    $statusViewLinkFile = true;
}
if ($_GET['task'] == 3 || $_GET['task'] == "3") {
    $syllabus_id = mysql_real_escape_string($_REQUEST["syllabus_id"]);
    $subject_id  = mysql_real_escape_string($_REQUEST["id"]);
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'dosave_document' && isset($_POST['update_textbook']) && $_POST['update_textbook'] == 1) {
            $target_dir = 'document/';
            $thongbao   = "";
            if (!empty($_POST["document_name"])) {
                $total_files = count($_POST["document_name"]);
                for ($key = 0; $key < $total_files; $key++) {
                    $original_filename = $_FILES['fileUpload']['name'][$key];
                    $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                    $new_filename      = !empty($_FILES['fileUpload']['name'][$key]) ? (common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext) : "";
                    $new_filename      = str_replace(" ", "_", $new_filename);
                    $new_filename      = str_replace("'", "", $new_filename);
                    $maxFileSize       = 200 * 1024 * 1024; //20MB
                    $errors            = array();
                    if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                        $errors[$key] = 'File size is greater than allowed size';
                        echo 'File size is greater than allowed size';
                        exit;
                    }

                    $document_name   = mysql_real_escape_string($_POST["document_name"][$key]);
                    $document_link   = mysql_real_escape_string($_POST["document_link"][$key]);
                    $document_type   = 3;
                    $document_file   = "";
                    $create_by       = "";
                    $document_status = 0;

                    if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                        continue;
                    }
                    if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
                        move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                        $document_file = $new_filename;
                    } else {
                        echo 'File không phù hợp';
                        exit;
                    }
                    $strsql        = "Select syllabus_code from $db_common_database.t7_grade_syllabus where id='$syllabus_id'";
                    $syllabus_code = $database->excute_query_get_one_result($strsql);
                    if (!empty($syllabus_code)) {
                        $sql = "INSERT INTO $db_common_database.syllabus_document(subject_id, syllabus_id, document_name, document_link, document_file, is_ho,document_type,create_by,document_status,syllabus_code) "
                            . "VALUES ('" . $subject_id . "','" . $syllabus_id . "','$document_name', '$document_link', '$document_file'"
                            . ", '1', '$document_type', '$create_by', '$document_status', '$syllabus_code')  ON DUPLICATE KEY UPDATE subject_id='$subject_id'";
                        $database->excute_non_query($sql);
                        $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                    } else {
                        $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                    }
                }
            }
            echo "<br/>";
            echo "<br/>";
            echo "<h4 style='color:blue; text-align:center;'> $thongbao</h4>";
            header("Location: subject.add.php?id=$subject_id&syllabus_id=$syllabus_id&task=5");
        }
        if ($_POST['action'] === 'doDelete') {
            $id_document = mysql_real_escape_string($_POST["id_document"]);
            $sql         = "delete from $db_common_database.syllabus_document where id = $id_document";
            $database->excute_non_query($sql);

           // unlink('document/' . $_POST['url_upload']);
            echo "<h4 style='color:red; text-align:center;'> Đã xóa thành công</h4>";
        }
    }
    ?>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    <link type="text/css" rel="stylesheet" href="../core/scots.css"/>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
          integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
    <script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
            integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
            crossorigin='anonymous'></script>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
            integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
            crossorigin='anonymous'></script>
    <style>
        .button-save {
            border: none;
            color: white;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            align-items: center;
            margin: 5px auto;
            display: block;
        }
    </style>
    <script type="text/javascript">
        jQuery(document).ready(function () {
            $("#append").click(function (e) {
                $(".add-document-textbook").append('<tr>\
            <td>\
           Text Book Name <span style="color: red;font-weight: bold;"> * </span> : <input class="document_name form-control" type="text" name="document_name[]" style="width:400px" placeholder="Text Book Name" value=""  >\
            </td>\
            <td>\
            <?php echo $title_syllabus_document_link ?> : <input class="document_link form-control" type="text" name="document_link[]" placeholder="<?php echo $title_syllabus_document_link ?>" style="width:400px" value=""  >\
        </td>\
            <td>File Upload </td>\
            <td>\
                <input type="file" class="fileUpload form-control" name="fileUpload[]"  >\
                <input type="hidden" name="type[]"  value="">\
            </td>\
                <td>\
                        <a href="#" class="remove_this btn btn-danger">Remove</a>\
                </td>\
            </tr>');
                return false;
            });

            jQuery(document).on('click', '.remove_this', function () {
                jQuery(this).parent().parent().remove();
                return false;
            });
        });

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

        function doDelete(id, url) {
            if (!confirm("Bạn có chắc chắn muốn xóa"))
                return false;
            var form = document.form_textbook;
            form.action.value = 'doDelete';
            form.id_document.value = id;
            form.url_upload.value = url;
            form.submit();
        }
    </script>
    <form method='post' enctype='multipart/form-data' name="form_textbook" id="form_textbook">
        <div id="textbook">
            <div id="tabs-completed_course" align="left">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th><?php echo $title_coursebook_resource; ?></th>
                        <th><?php echo $title_file; ?></th>
                        <th><?php echo $title_order; ?></th>
                        <th><?php echo $title_action; ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql                  = "SELECT * FROM $db_common_database.syllabus_document where syllabus_id = '$syllabus_id' and document_type = 3 order by document_order asc, id asc";
                    $listSyllabusDocument = $database->excute_query_return_array_list($sql);
                    $i                    = 0;
                    foreach ($listSyllabusDocument as $iSyllabusDocument) {
                        $link_file = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("document/" . $iSyllabusDocument->document_file);
                        ?>
                        <tr>
                            <td><?php echo ++$i; ?></td>
                            <td><?php echo $iSyllabusDocument->document_name; ?></td>
                            <td>
                                <? if ($statusViewLinkFile) { ?>
                                    <a href="<?php echo $link_file; ?>" target="_blank">Link Download</a>
                                <?php } ?>
                            </td>
                            <td><?php echo $iSyllabusDocument->document_order; ?></td>
                            <td>
                                <?php if (checkPermission("syllabus_add")) { ?>
                                    <a href="edit_textbook_form.php?id=<?php echo $iSyllabusDocument->id ?>"><?php echo $title_edit; ?></a> |||
                                    <input name="dosave" type="button" class="form-btn-link-add button-save"
                                           style="display: unset;"
                                           onclick="doDelete(<?php echo $iSyllabusDocument->id; ?>, '<?php echo $iSyllabusDocument->document_file; ?>')"
                                           value="<?php echo $title_delete; ?>">
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
                <?php if (checkPermission("syllabus_add")) { ?>
                    <h3 style="text-align: center; margtin-top:20px;"><?php echo $title_add_coursebook_resource; ?></h3>
                    <h4 style="text-align: center;color: red">(Note that the system only accepts files with the
                        following
                        formats:
                        jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx, pptx, ppt, audio, video)</h4>
                    <div class="changebox">
                        <table class="table table-striped add-document-textbook">
                            <tr>
                                <td>
                                    <?php echo $title_subject_coursebook_name; ?><span style="color: red;font-weight: bold;"> * </span> : <input
                                            class="document_name form-control" type="text" name="document_name[]"
                                            placeholder="<?php echo $title_subject_coursebook_name; ?>"
                                            style="width:400px"
                                            value=""/>
                                </td>
                                <td>
                                    <?php echo $title_syllabus_document_link ?> : <input
                                            class="document_link form-control" type="text" name="document_link[]"
                                            placeholder="<?php echo $title_syllabus_document_link ?>"
                                            style="width:400px"
                                            value=""/>
                                </td>
                                <td><?php echo $title_document_file_upload;?></td>
                                <td>
                                    <input type="file" class="fileUpload form-control" name="fileUpload[]"/>
                                    <input type="hidden" name="type[]" value="">
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <button style="float:right; margin-left: 50px" class="btn btn-info" type="submit"
                                            id="append" name="append">
                                        <? echo $title_addition; ?>
                                    </button>
                                </td>
                            </tr>
                        </table>
                        <br/>
                        <div style="width:100%; float: left">
                            <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
                            <input type="hidden" id="id_document" name="id_document" value="">
                            <input type="hidden" id="url_upload" name="url_upload" value="">
                            <input type="hidden" name="syllabus_id" value="<?php echo $_REQUEST['syllabus_id']; ?>"/>
                            <input type="hidden" name="update_textbook" value="1"/>
                            <input type="hidden" id="action" name="action" value="">
                            <input class="form-btn-link-add button-save" name="dosave" type="button"
                                   onclick="dosubmit('dosave_document')"
                                   value="<?php echo $title_save; ?>">
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </form>
<?php } ?>