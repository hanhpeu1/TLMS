<?php
include("resource.inc");
$menu_array = array("../", "../group/group_showlist.php");
print_header(array($title_scots, $title_class, $title_add), 'sortable', $aut[1]);
checkPermissionAndExit("group_add");
global $db_common_host, $db_common_login, $db_common_password, $db_common_database;
$syllabus_plan_id = mysql_real_escape_string($_REQUEST["id"]);
$type             = mysql_real_escape_string($_REQUEST["type"]);
$groupid          = mysql_real_escape_string($_REQUEST["groupid"]);

$sql                  = "SELECT * FROM group_syllabus_plan_document where group_id = '$groupid' and  syllabus_plan_id = '$syllabus_plan_id' and document_type ='$type' order by id asc";
$listSyllabusDocument = $database->excute_query_return_array_list($sql);

$sql                    = "select * from  group_syllabus_plan where groupid = '$groupid' and   id ='" . $syllabus_plan_id . "'";
$InfoDetailSyllabusPlan = $database->excute_query_return_record($sql);

$subject_id  = $InfoDetailSyllabusPlan["subject_id"];
$syllabus_id = $InfoDetailSyllabusPlan["syllabus_id"];
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'dosave_document' && isset($_POST['update_plan_document']) && $_POST['update_plan_document'] == 1) {
        $target_dir = '../subject/document/';
        $thongbao   = "";
        if (!empty($_POST["document_name"])) {
            $total_files = count($_POST["document_name"]);
            for ($key = 0; $key < $total_files; $key++) {
                $original_filename = $_FILES['fileUpload']['name'][$key];
                $ext               = pathinfo($original_filename, PATHINFO_EXTENSION);
                $new_filename      = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now") . '.' . $ext;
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
                $document_type   = $type;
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
                }
                $strsql        = "Select syllabus_code from $db_common_database.t7_grade_syllabus where id='$syllabus_id'";
                $syllabus_code = $database->excute_query_get_one_result($strsql);

                if (!empty($syllabus_code)) {
                    $sql = "INSERT INTO group_syllabus_plan_document(group_id, syllabus_plan_id, subject_id, syllabus_id, document_name, document_link, document_file, is_ho,document_type,create_by,document_status,syllabus_code) "
                        . "VALUES ('" . $groupid . "','" . $syllabus_plan_id . "','" . $subject_id . "','" . $syllabus_id . "','$document_name', '$document_link', '$document_file'"
                        . ", '0', '$document_type', '$create_by', '$document_status', '$syllabus_code')  ON DUPLICATE KEY UPDATE subject_id='$subject_id'";
                    $database->excute_non_query($sql);
                    $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                } else {
                    $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                }
            }
            $sql                  = "SELECT * FROM  group_syllabus_plan_document where group_id = '$groupid' and  syllabus_plan_id = '$syllabus_plan_id' and document_type ='$type' order by id asc";
            $listSyllabusDocument = $database->excute_query_return_array_list($sql);
            $dataMaterials        = "";
            foreach ($listSyllabusDocument as $iSyllabusDocument) {
                $link_file     = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("../subject/document/" . $iSyllabusDocument->document_file);
                $dataMaterials = $dataMaterials . " <a href=" . $link_file . " target=\"_blank\">" . $iSyllabusDocument->document_name . "</a></br>";
            }
            ?>
            <script type="text/javascript">
                opener.setDataMaterial('<? echo $syllabus_plan_id; ?>', '<? echo $type; ?>', '<? echo $dataMaterials; ?>');
            </script>
            <?php
        }
        echo "<br/>";
        echo "<br/>";
        echo "<h4 style='color:blue; text-align:center;'> $thongbao</h4>";
    }
    if ($_POST['action'] === 'doDelete') {
        $id_document = mysql_real_escape_string($_POST["id_document"]);

        $sql = "delete from  group_syllabus_plan_document where id = $id_document";
        $database->excute_non_query($sql);

        echo "<h4 style='color:red; text-align:center;'> Đã xóa thành công</h4>";
        $sql                  = "SELECT * FROM  group_syllabus_plan_document where group_id = '$groupid' and  syllabus_plan_id = '$syllabus_plan_id' and document_type ='$type' order by id asc";
        $listSyllabusDocument = $database->excute_query_return_array_list($sql);
        $dataMaterials        = "";
        foreach ($listSyllabusDocument as $iSyllabusDocument) {
            $link_file     = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("../subject/document/" . $iSyllabusDocument->document_file);
            $dataMaterials = $dataMaterials . " <a href=" . $link_file . " target=\"_blank\">" . $iSyllabusDocument->document_name . "</a></br>";
        }
        ?>
        <script type="text/javascript">
            opener.setDataMaterial('<? echo $syllabus_plan_id; ?>', '<? echo $type; ?>', '<? echo $dataMaterials; ?>');
        </script>
        <?php
    }
}
?>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script type="text/javascript">
    jQuery(document).ready(function () {
        $("#append").click(function (e) {
            $(".add-document-textbook").append('<tr>\
            <td>\
           Material Name <span style="color: red;font-weight: bold;"> * </span> : <input class="document_name form-control" type="text" name="document_name[]" style="width:400px" placeholder="Material Name" value="">\
            </td>\
            <td>\
            Material Link : <input class="document_link form-control" type="text" name="document_link[]" placeholder="Material Link" style="width:400px" value="">\
        </td>\
            <td>Material File Upload </td>\
            <td>\
                <input type="file" class="fileUpload form-control" name="fileUpload[]">\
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
    <h2 class="title-primary">Update Materials Syllabus</h2>
</div>
<div id="user_details">
    <table class="table table-striped">
        <tr>
            <td width="200px">Level Code</td>
            <td><?php echo $InfoDetailSyllabusPlan["subject_code"]; ?></td>
        </tr>
        <tr>
            <td width="200px">Level Name</td>
            <td><?php echo $InfoDetailSyllabusPlan["subject_name"]; ?></td>
        </tr>
        <tr>
            <td width="200px">Syllabus Code</td>
            <td><?php echo $InfoDetailSyllabusPlan["syllabus_code"]; ?></td>
        </tr>
        <tr>
            <td width="200px">Sybllabus Name</td>
            <td><?php echo $InfoDetailSyllabusPlan["syllabus_name"]; ?></td>
        </tr>

        <tr>
            <td width="200px">Section No</td>
            <td><?php echo $InfoDetailSyllabusPlan["course_session"]; ?></td>
        </tr>
        <tr>
            <td width="200px">Section Objectives</td>
            <td><?php echo nl2br($InfoDetailSyllabusPlan["muc_tieu"]); ?></td>
        </tr>
        <tr>
            <td width="200px">Section Main Contents</td>
            <td><?php echo nl2br($InfoDetailSyllabusPlan["noi_dung"]); ?></td>
        </tr>
        <tr>
            <td width="200px">Homework & Supplementary Worksheet</td>
            <td><?php echo nl2br($InfoDetailSyllabusPlan["tu_hoc"]); ?></td>
        </tr>
    </table>
</div>
<form method='post' enctype='multipart/form-data' name="form_textbook" id="form_textbook">
    <div id="textbook">
        <div id="tabs-completed_course" align="left">
            <h3 style="text-align: center"><?php
                echo _("List Materials ");
                if ($type == 'materials') {
                    echo "Main Contents";
                } else {
                    echo "Homework & Supplementary Worksheet";
                }

                ?> </h3>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo _("Material Name"); ?></th>
                    <th><?php echo _("Material File"); ?></th>
                    <th><?php echo _("Action"); ?></th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                foreach ($listSyllabusDocument as $iSyllabusDocument) {
                    $link_file = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("../subject/document/" . $iSyllabusDocument->document_file);
                    ?>
                    <tr>
                        <td><?php echo ++$i; ?></td>
                        <td><?php echo $iSyllabusDocument->document_name; ?></td>
                        <td>
                            <a href="<?php echo $link_file; ?>" target="_blank">Link</a>
                        </td>
                        <td>
                            <?php if (checkPermission("subject_add") || $iSyllabusDocument->is_ho == 0) { ?>
                                <input class="form-btn-link-add " name="dosave" type="button"
                                       onclick="doDelete(<?php echo $iSyllabusDocument->id; ?>, '<?php echo $iSyllabusDocument->document_file; ?>')"
                                       value="<?php echo _("Delete"); ?>">
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
            <?php if (true) { ?>
                <h3 style="text-align: center"><?php
                    echo _("Add Materials ");
                    if ($type == 'materials') {
                        echo "Main Contents";
                    } else {
                        echo "Homework & Supplementary Worksheet";
                    }

                    ?></h3>
                <h4 style="text-align: center;color: red">(Note that the system only accepts files with the following
                    formats:
                    jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx, pptx, ppt, audio, video)</h4>
                <div class="changebox">
                    <table class="add-document-textbook table table-striped">
                        <tr>
                            <td>
                                Material Name<span style="color: red;font-weight: bold;"> * </span> : <input
                                        class="document_name form-control" type="text" name="document_name[]"
                                        placeholder="Material Name"
                                        style="width:400px"
                                        value="">
                            </td>
                            <td>
                                Material Link : <input
                                        class="document_link form-control" type="text" name="document_link[]"
                                        placeholder="Material Link"
                                        style="width:400px"
                                        value="">
                            </td>
                            <td>Material File Upload</td>
                            <td>
                                <input type="file" class="fileUpload form-control" name="fileUpload[]">
                                <input type="hidden" name="type[]" value="">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <button style="float:right; margin-left: 50px" class="btn btn-info" type="submit"
                                        id="append" name="append">
                                    Add (+)
                                </button>
                            </td>
                        </tr>
                    </table>
                    <br/>
                    <div>
                        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
                        <input type="hidden" name="type" value="<?php echo $_REQUEST['type']; ?>"/>
                        <input type="hidden" id="url_upload" name="url_upload" value="">
                        <input type="hidden" id="id_document" name="id_document" value="">
                        <input type="hidden" name="update_plan_document" value="1"/>
                        <input type="hidden" id="action" name="action" value="">
                        <input class="form-btn-link-add " name="dosave" type="button" onclick="dosubmit('dosave_document')"  style="display: block;margin: 0 auto;"
                               value="<?php echo _("Save"); ?>">
                        <br/>
                        <br/>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</form>
