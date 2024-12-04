<?php
include("resource.inc");
$menu_array = array("../", "add_resource_teacher.php");
$aut        = getAuthorised();
print_header(array($title_scots, $title_index_admin_Manage_Resources, $title_add), 'sortable', $aut[1]);
//checkPermissionAndExit("conect_all_data");
global $db_common_host, $db_common_login, $db_common_password, $db_common_database;

$sql                  = "SELECT * FROM teacher_resources  order by document_order asc";
$listSyllabusDocument = $database->excute_query_return_array_list($sql);

if (isset($_POST['action'])) {
    if ($_POST['action'] === 'dosave_document') {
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

                $document_name  = mysql_real_escape_string($_POST["document_name"][$key]);
                $document_link  = mysql_real_escape_string($_POST["document_link"][$key]);
                $document_des   = mysql_real_escape_string($_POST["document_des"][$key]);
                $document_order = mysql_real_escape_string($_POST["document_order"][$key]);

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
                    if ($_FILES['fileUpload']['size'][$key] > 0) {
                        $document_file = $new_filename;
                    }
                }

                $sql = "INSERT INTO teacher_resources(document_name, document_link, document_file,create_by,document_des,document_order) "
                    . "VALUES ('$document_name', '$document_link', '$document_file'"
                    . ",'$create_by','$document_des','$document_order')";
                $database->excute_non_query($sql);
                $idTeacherResources = mysql_insert_id();

                $sql         = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=2 ";
                $teacherList = $database->excute_query_return_array_list($sql);
                foreach ($teacherList as $iUser) {
                    $teacherLogin = $iUser->user_login;
                    $sql          = "INSERT INTO teacher_resources_detail(resource_id, teacher_login, document_name, document_link, document_file,create_by,document_des,document_order) "
                        . "VALUES ('$idTeacherResources', '$teacherLogin', '$document_name', '$document_link', '$document_file'"
                        . ",'$create_by','$document_des','$document_order') ON DUPLICATE KEY UPDATE document_name='$document_name', document_link='$document_link', document_file='$document_file'";
                    $database->excute_non_query($sql);
                }

                $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";

            }
            $sql                  = "SELECT * FROM  teacher_resources   order by document_order asc";
            $listSyllabusDocument = $database->excute_query_return_array_list($sql);
        }
        echo "<br/>";
        echo "<br/>";
        echo "<h4 style='color:blue; text-align:center;'> $thongbao</h4>";
    }
    if ($_POST['action'] === 'doDelete') {
        $id_document = mysql_real_escape_string($_POST["id_document"]);

        $sql = "delete from teacher_resources where id = $id_document";
        $database->excute_non_query($sql);

        $sql = "delete from teacher_resources_detail where resource_id = $id_document";
        $database->excute_non_query($sql);

        echo "<h4 style='color:red; text-align:center;'> Đã xóa thành công</h4>";
        $sql                  = "SELECT * FROM  teacher_resources order by document_order asc";
        $listSyllabusDocument = $database->excute_query_return_array_list($sql);
    }
}
?>
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script type="text/javascript">
    jQuery(document).ready(function () {
        $("#append").click(function (e) {
            $(".add-document-textbook").append('<tr>\
            <td>\
           Material Name <span style="color: red;font-weight: bold;"> * </span> : <input class="document_name form-control" type="text" name="document_name[]" style="width:250px" placeholder="Material Name" value="">\
            </td>\
            <td>\
            Material Description : <textarea rows="4" cols="50" class="document_des form-control"  name="document_des[]" placeholder="Material Description" style="width:300px"></textarea>\
        </td>\
            <td>\
            Material Link : <input class="document_link form-control" type="text" name="document_link[]" placeholder="Material Link" style="width:250px" value="">\
        </td>\
            <td>Material File Upload <input type="file" class="fileUpload form-control" name="fileUpload[]">\
                <input type="hidden" name="type[]"  value="">\
            </td>\
             <td>\
            Order : <input class="document_order form-control" type="text" name="document_order[]"  placeholder="Order"  style="width:100px"  value=""> </td>\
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
    <h2 class="title-primary"><?php echo $title_material_title; ?></h2>
</div>

<form method='post' enctype='multipart/form-data' name="form_textbook" id="form_textbook">
    <div id="textbook">
        <div id="tabs-completed_course" align="left">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo $title_material_name; ?></th>
                    <th><?php echo $title_material_link; ?></th>
                    <th><?php echo $title_material_description; ?></th>
                    <th><?php echo $title_material_order; ?></th>
                    <th><?php echo $title_action; ?></th>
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
                        <td><?php echo nl2br($iSyllabusDocument->document_des); ?></td>
                        <td><?php echo($iSyllabusDocument->document_order); ?></td>
                        <td>
                            <?php if (checkPermission("subject_add") && $checkPermissionConnectAllData) { ?>
                                <a href="edit_resource_teacher.php?id=<?php echo $iSyllabusDocument->id ?>"><?php echo $title_edit; ?></a>
                                |||
                                <input class="form-btn-link-add " name="dosave" type="button"
                                       onclick="doDelete(<?php echo $iSyllabusDocument->id; ?>, '<?php echo $iSyllabusDocument->document_file; ?>')"
                                       value="<?php echo $title_delete; ?>">
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>
            <?php if ($checkPermissionConnectAllData) { ?>
                <h3 style="text-align: center"><?php
                    echo $title_material_add;
                    ?></h3>
                <h4 style="text-align: center;color: red">(Note that the system only accepts files with the following
                    formats:
                    jpg, jpeg, png, gif, pdf, doc, docx, xls, xlsx, pptx, ppt, audio, video)</h4>
                <div class="changebox">
                    <table class="add-document-textbook table table-striped">
                        <tr>
                            <td>
                                <?php echo $title_material_name; ?><span
                                        style="color: red;font-weight: bold;"> * </span> : <input
                                        class="document_name form-control" type="text" name="document_name[]"
                                        placeholder="Material Name"
                                        style="width:250px"
                                        value="">
                            </td>
                            <td>
                                <?php echo $title_material_description; ?> : <textarea rows="4" cols="50"
                                                                                       class="document_des form-control"
                                                                                       name="document_des[]"
                                                                                       placeholder="Material Description"
                                                                                       style="width:300px"></textarea>
                            </td>
                            <td>
                                <?php echo $title_material_link; ?> : <input
                                        class="document_link form-control" type="text" name="document_link[]"
                                        placeholder="Material Link"
                                        style="width:250px"
                                        value="">
                            </td>

                            <td><?php echo $title_material_file_upload; ?> <input type="file"
                                                                                  class="fileUpload form-control"
                                                                                  name="fileUpload[]">
                                <input type="hidden" name="type[]" value="">
                            </td>
                            <td>
                                <?php echo $title_material_order; ?> : <input
                                        class="document_order form-control" type="text" name="document_order[]"
                                        placeholder="Order"
                                        style="width:100px"
                                        value="">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <button style="float:right; margin-left: 50px" class="btn btn-info" type="submit"
                                        id="append" name="append">
                                    <?php echo $title_material_addition; ?>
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
                        <input class="form-btn-link-add " name="dosave" type="button"
                               onclick="dosubmit('dosave_document')" style="display: block;margin: 0 auto;"
                               value="<?php echo $title_save; ?>">
                        <br/>
                        <br/>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</form>
