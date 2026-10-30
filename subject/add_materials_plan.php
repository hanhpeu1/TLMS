<?php
include("resource.inc");
$aut = getAuthorised();
$additionalCondition = "";
$is_check = true;
//if (isset($aut[1]) && $aut[1] != 'hanhdv@scotsenglish.vn') {
//    $additionalCondition = " AND parent_id IS NULL";
//    $is_check = false;
//}
$menu_array = array("../", "../subject/subject.showlist.php");
print_header(array($title_scots, $title_level, $title_add), 'sortable', $aut[1]);
checkPermissionAndExit("subject_add");
$UserName = $_SESSION['UserName'];

global $db_common_host, $db_common_login, $db_common_password, $db_common_database;
$syllabus_plan_id = mysql_real_escape_string($_REQUEST["id"]);
$type = mysql_real_escape_string($_REQUEST["type"]);

$sql = "SELECT * FROM $db_common_database.syllabus_plan_document where syllabus_plan_id = '$syllabus_plan_id' and document_type ='$type' $additionalCondition order by document_order asc";
$listSyllabusDocument = $database->excute_query_return_array_list($sql);


$sql = "select * from $db_common_database.t7_syllabus_plan where id ='" . $syllabus_plan_id . "'";
$InfoDetailSyllabusPlan = $database->excute_query_return_record($sql);

$subject_id = $InfoDetailSyllabusPlan["subject_id"];
$syllabus_id = $InfoDetailSyllabusPlan["syllabus_id"];


if (isset($_POST['action'])) {
    if ($_POST['action'] === 'dosave_document' && isset($_POST['update_plan_document']) && $_POST['update_plan_document'] == 1) {
        $target_dir = 'document/';
        $thongbao = "";

        if (!empty($_POST["document_name"])) {
            $total_files = count($_POST["document_name"]);
            for ($key = 0; $key < $total_files; $key++) {
                $is_download = 0;
                $document_name = mysql_real_escape_string($_POST["document_name"][$key]);
                $document_link = mysql_real_escape_string($_POST["document_link"][$key]);
                $document_order = mysql_real_escape_string($_POST["document_order"][$key]);
                $is_ebook = $_POST['is_ebook'][$key] == "on" ? 1 : 0;
                $is_download = (int)$_POST['is_download'][$key];
                $is_print = (int)$_POST['is_print'][$key];

                $original_filename = $_FILES['fileUpload']['name'][$key];
                $ext = pathinfo($original_filename, PATHINFO_EXTENSION);
                $nameNotExt = common::khongdau($_FILES['fileUpload']['name'][$key]) . "_" . strtotime("now");
                $new_filename = !empty($_FILES['fileUpload']['name'][$key]) ? ($nameNotExt . '.' . $ext) : "";
                $new_filename = str_replace(" ", "_", $new_filename);
                $new_filename = str_replace("'", "", $new_filename);
                $maxFileSize = 300 * 1024 * 1024; //300MB
                $errors = array();
                if ($_FILES['fileUpload']['size'][$key] > $maxFileSize) {
                    $errors[$key] = 'File size is greater than allowed size';
                    echo 'File size is greater than allowed size';
                    exit;
                }

                $document_type = $type;
                $document_file = "";
                $create_by = "";
                $document_status = 0;
                $folderExtract = "";

                if ($document_link != "" && $_FILES['fileUpload']['name'][$key] != "") {
                    $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do chỉ được phép nhập Syllabus Link hoặc Upload file.</p>";
                    continue;
                }
                if ($document_link == "" && $_FILES['fileUpload']['name'][$key] == "") {
                    $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name do phải nhập Syllabus Link hoặc Upload file.</p>";
                    continue;
                }

                if (in_array(strtolower($ext), array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt')) or true) {
//                    echo strtolower($ext); die;
                    move_uploaded_file($_FILES['fileUpload']['tmp_name'][$key], $target_dir . $new_filename);
                    $document_file = $new_filename;

                    if ($is_ebook == 1) {
                        $unzip = new ZipArchive;
                        $out = $unzip->open(getcwd() . "/document/" . $new_filename);
                        if ($out === TRUE) {
                            $folderExtract = str_replace(".zip", "", $_FILES['fileUpload']['name'][$key]) . rand();
                            $folderExtract = str_replace(".pptx", "", $folderExtract);
                            $folderExtract = str_replace(".ppt", "", $folderExtract);
                            $unzip->extractTo(getcwd() . "/document/ebook/" . $folderExtract . "/");
                            $unzip->close();
                            $includeFileCheckPermission = "<?php include '../checkpermission.php'; ?>";
                            $fileContents = file_get_contents(getcwd() . "/document/ebook/" . $folderExtract . "/index.html");
                            $fh = fopen(getcwd() . "/document/ebook/" . $folderExtract . '/view.php', 'w+');
                            fputs($fh, $includeFileCheckPermission . $fileContents);
                            // unlink(getcwd() . "/document/ebook/" . $folderExtract . "/index.html");
                            fclose($fh);
                        } else {
                            echo 'Error';
                        }
                    }
                    $is_convert = null;
                    if ((in_array(strtolower($ext), array('zip'))) && $is_check && $document_type == 'materials') {
                        $filename_no_ext = pathinfo($original_filename, PATHINFO_FILENAME);
                        $nameNotExtNew = common::khongdau($filename_no_ext) . "_" . strtotime("now");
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
                        $htmlFilePath = $extractTo . '/index.html';

                        if (file_exists($htmlFilePath)) {
                            $htmlContent = file_get_contents($htmlFilePath);

                            // đoạn CSS muốn chèn
                            $cssToInsert = "
                                <style>
                                    .outline-info-panel .notes .notes-text p,
                                    .outline-info-panel .notes .notes-text span {
                                        user-select: text !important;
                                        -webkit-user-select: text !important;
                                        -moz-user-select: text !important;
                                    }
                                </style>
                                ";

                            // chèn trước </head>
                            if (strpos($htmlContent, '</head>') !== false) {
                                $htmlContent = str_replace('</head>', $cssToInsert . "\n</head>", $htmlContent);
                                file_put_contents($htmlFilePath, $htmlContent);
                            }
                        }
                        $document_file = $nameNotExtNew . '/index.html';
                        $is_convert = 1;
                    }
                }
                $strsql = "Select syllabus_code from $db_common_database.t7_grade_syllabus where id='$syllabus_id'";
                $syllabus_code = $database->excute_query_get_one_result($strsql);
                if (!empty($syllabus_code)) {
                    $sql = "INSERT INTO $db_common_database.syllabus_plan_document(syllabus_plan_id, subject_id, syllabus_id, document_name, document_link, document_file, is_ho,document_type,create_by,document_status,syllabus_code,document_order,is_ebook, folder_ebook, is_convert, is_download, is_print) "
                        . "VALUES ('" . $syllabus_plan_id . "','" . $subject_id . "','" . $syllabus_id . "','$document_name', '$document_link', '$document_file'"
                        . ", '1', '$document_type', '$create_by', '$document_status', '$syllabus_code', '$document_order', '$is_ebook', '$folderExtract', '$is_convert', '$is_download', '$is_print')  ON DUPLICATE KEY UPDATE subject_id='$subject_id'";

                    $database->excute_non_query($sql);
                    $thongbao = $thongbao . "<p style=\"color:blue;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý thành công tài liệu tên $document_name.</p>";
                } else {
                    $thongbao = $thongbao . "<p style=\"color:red;margin:0px; padding:0px\"> " . ($key + 1) . ". Xử lý không thành công tài liệu tên $document_name.</p>";
                }
            }
            $sql = "SELECT * FROM $db_common_database.syllabus_plan_document where syllabus_plan_id = '$syllabus_plan_id' and document_type ='$type' $additionalCondition  order by document_order asc";
            $listSyllabusDocument = $database->excute_query_return_array_list($sql);
            $dataMaterials = "";
            foreach ($listSyllabusDocument as $iSyllabusDocument) {
                $link_file = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("document/" . $iSyllabusDocument->document_file);
                if ($iSyllabusDocument->is_ebook == 1) {
                    $linkEbook = "document/ebook/" . $iSyllabusDocument->folder_ebook . "/view.php";
                    $dataMaterials = $dataMaterials . " <a href=" . $linkEbook . " target=\"_blank\">" . $iSyllabusDocument->document_name . "</a></br>";
                } else {
                    $dataMaterials = $dataMaterials . " <a href=" . $link_file . " target=\"_blank\">" . $iSyllabusDocument->document_name . "</a></br>";
                }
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

        $sql = "select * from syllabus_plan_document where id ='" . $id_document . "'";
        $InfoDetailSyllabusPlanDocument = $database->excute_query_return_record($sql);

        $sql = "delete from $db_common_database.syllabus_plan_document where id = $id_document OR parent_id = $id_document";
        $database->excute_non_query($sql);
        // unlink('document/' . $_POST['url_upload']);

        if (!empty($InfoDetailSyllabusPlanDocument) && !empty($InfoDetailSyllabusPlanDocument["is_ebook"])) {
            $folder_ebook = $InfoDetailSyllabusPlanDocument["folder_ebook"];
            $oldname = 'document/ebook/' . $folder_ebook;
            $newname = 'document/ebook/delete_' . $folder_ebook . rand();
            rename($oldname, $newname);
        }

        echo "<h4 style='color:red; text-align:center;'> Đã xóa thành công</h4>";
        $sql = "SELECT * FROM $db_common_database.syllabus_plan_document where syllabus_plan_id = '$syllabus_plan_id' and document_type ='$type' $additionalCondition order by document_order asc";
        $listSyllabusDocument = $database->excute_query_return_array_list($sql);
        $dataMaterials = "";
        foreach ($listSyllabusDocument as $iSyllabusDocument) {
            $link_file = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("document/" . $iSyllabusDocument->document_file);

            if ($iSyllabusDocument->is_ebook == 1) {
                $linkEbook = "document/ebook/" . $iSyllabusDocument->folder_ebook . "/view.php";
                $dataMaterials = $dataMaterials . " <a href=" . $linkEbook . " target=\"_blank\">" . $iSyllabusDocument->document_name . "</a></br>";
            } else {
                $dataMaterials = $dataMaterials . " <a href=" . $link_file . " target=\"_blank\">" . $iSyllabusDocument->document_name . "</a></br>";
            }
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
           Material Name <span style="color: red;font-weight: bold;"> * </span> : <input class="document_name form-control" type="text" name="document_name[]" style="width:250px" placeholder="Material Name" value="">\
            </td>\
            <td>\
            Material Link : <input class="document_link form-control" type="text" name="document_link[]" placeholder="Material Link" style="width:250px" value="">\
        </td>\
            <td> <br/> <input type="checkbox" name="is_ebook[]" /> Is Ebook</td>\
            <td>\
                Material File Upload<input type="file" class="fileUpload form-control" name="fileUpload[]" style="width:250px">\
                <input type="hidden" name="type[]"  value="">\
            </td>\
             <td>\
            Order : <input class="document_order form-control" type="text" name="document_order[]"  placeholder="Order"  style="width:100px"  value=""> </td>\
                 <td> Download: <select name="is_download[]" id="" class="form-control">\
                        <option value="0">No</option>\
                        <option value="1">YES</option>\
                    </select>\
                 </td>\
                 <td> Print: <select name="is_print[]" id="" class="form-control">\
                        <option value="0">No</option>\
                        <option value="1">YES</option>\
                    </select>\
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
    <h2 class="title-primary"><?php echo $title_update_materrials; ?></h2>
</div>
<div id="user_details">
    <table class="table table-striped">
        <tr>
            <td width="200px"><?php echo $title_level_code; ?></td>
            <td><?php echo $InfoDetailSyllabusPlan["subject_code"]; ?></td>
        </tr>
        <tr>
            <td width="200px"><?php echo $title_level_name; ?></td>
            <td><?php echo $InfoDetailSyllabusPlan["subject_name"]; ?></td>
        </tr>
        <tr>
            <td width="200px"><?php echo $title_syllabus_code; ?></td>
            <td><?php echo $InfoDetailSyllabusPlan["syllabus_code"]; ?></td>
        </tr>
        <tr>
            <td width="200px"><?php echo $title_syllabus_name; ?></td>
            <td><?php echo $InfoDetailSyllabusPlan["syllabus_name"]; ?></td>
        </tr>

        <tr>
            <td width="200px"><?php echo $title_syllabus_section_no; ?></td>
            <td><?php echo $InfoDetailSyllabusPlan["course_session"]; ?></td>
        </tr>
        <tr>
            <td width="200px"><?php echo $title_syllabus_section_object; ?></td>
            <td><?php echo nl2br($InfoDetailSyllabusPlan["muc_tieu"]); ?></td>
        </tr>
        <tr>
            <td width="200px"><?php echo $title_syllabus_main_contents; ?></td>
            <td><?php echo nl2br($InfoDetailSyllabusPlan["noi_dung"]); ?></td>
        </tr>
        <tr>
            <td width="200px"><?php echo $title_syllabus_worksheet; ?></td>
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
                    <th><?php echo $title_material_name; ?></th>
                    <th><?php echo $title_material_type; ?></th>
                    <th><?php echo $title_material_file_upload; ?></th>
                    <th><?php echo $title_order; ?></th>
                    <th><?php echo 'Download' ?></th>
                    <th><?php echo 'Print' ?></th>
                    <th><?php echo $title_acction; ?></th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                foreach ($listSyllabusDocument as $iSyllabusDocument) {
                    $link_file = $iSyllabusDocument->document_link != "" ? $iSyllabusDocument->document_link : ("document/" . $iSyllabusDocument->document_file);
                    if ($iSyllabusDocument->is_convert == 2) {
                        $link_file = "document/" . $iSyllabusDocument->document_file_new;
                    }
                    ?>
                    <tr>
                        <td><?php echo ++$i; ?></td>
                        <td><?php echo $iSyllabusDocument->document_name; ?></td>
                        <td><?php echo $iSyllabusDocument->is_ebook == 1 ? " Ebook" : ""; ?></td>
                        <td>
                            <a href="<?php
                            if ($iSyllabusDocument->is_ebook == 1) {
                                echo "document/ebook/" . $iSyllabusDocument->folder_ebook . "/view.php";
                            } else {
                                echo $link_file;
                            }
                            ?>" target="_blank">Link</a>
                        </td>
                        <td><?php echo $iSyllabusDocument->document_order; ?></td>
                        <td>
                            <?php if ($iSyllabusDocument->is_download == 1) {
                                echo 'Yes';
                            } else {
                                echo 'No';
                            }
                            ?>
                        </td>
                        <td>
                            <?php if ($iSyllabusDocument->is_print == 1) {
                                echo 'Yes';
                            } else {
                                echo 'No';
                            }
                            ?>
                        </td>
                        <td>
                            <?php if (checkPermission("subject_add")) { ?>
                                <a href="edit_materials_plan.php?id=<?php echo $iSyllabusDocument->id ?>"><?php echo _("Edit "); ?></a> |||
                                <input name="dosave" type="button"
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
                                <?php echo $title_material_name; ?><span
                                        style="color: red;font-weight: bold;"> * </span> : <input
                                        class="document_name form-control" type="text" name="document_name[]"
                                        placeholder="<?php echo $title_material_name; ?>"
                                        style="width:250px"
                                        value="">
                            </td>
                            <td>
                                <?php echo $title_material_link; ?> : <input
                                        class="document_link form-control" type="text" name="document_link[]"
                                        placeholder="Material Link"
                                        style="width:250px"
                                        value="">
                            </td>
                            <td>
                                <br/>
                                <input type="checkbox" name="is_ebook[]"/> Is Ebook
                            </td>
                            <td>
                                <?php echo $title_material_file_upload; ?>
                                <input type="file" class="fileUpload form-control" name="fileUpload[]"
                                       style="width:250px">
                                <input type="hidden" name="type[]" value="">
                            </td>
                            <td>
                                <?php echo $title_material_order; ?> : <input
                                        class="document_order form-control" type="text" name="document_order[]"
                                        placeholder="<?php echo $title_material_order; ?>"
                                        style="width:100px"
                                        value="">
                            </td>
                            <td>
                                <?php echo "Download"; ?> :
                                <select name="is_download[]" id="" class="form-control">
                                    <option value="0">No</option>
                                    <option value="1">YES</option>
                                </select>
                            </td>
                            <td>
                                <?php echo "Print"; ?> :
                                <select name="is_print[]" id="" class="form-control">
                                    <option value="0">No</option>
                                    <option value="1">YES</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">
                                <button style="float:right; margin-left: 50px" class="btn btn-info" type="submit"
                                        id="append" name="append">
                                    <? echo $title_material_addition; ?>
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
                        <br/>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</form>
