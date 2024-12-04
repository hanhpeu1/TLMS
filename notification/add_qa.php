<?php
include "notification.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../index.php");
print_header(array($title_scots, $title_qa_title, $title_add), 'sortable', $aut[1]);
$qaId = isset($_REQUEST['id']) ? mysql_real_escape_string(trim($_REQUEST['id'])) : null;
notification_edit::pageload();
if (!empty($_REQUEST['insert'])) {
    $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
}

if ($_POST['action'] === 'doDelete') {
    $id_document = mysql_real_escape_string($_POST["id_document"]);
    $sql         = "delete from  question_anwer_document where id = $id_document";
    $database->excute_non_query($sql);

    echo "<h4 style='color:red; text-align:center;'> Đã xóa thành công</h4>";
}
echo $msg;
?>
    <style type="text/css">
        .hidden {
            display: none !important;
        }

        .show {
            display: flex !important;
        }


        table.table_question textarea {
            white-space: normal;
            text-align: justify;
            -moz-text-align-last: center;
            text-align-last: center;
            color: red !important;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-weight: bold;
        }

        * {
            margin: 0;
            padding: 0;
            text-indent: 0;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-size: 13px !important;
        }

        .s1 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }

        .s2 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        h2 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        .s3 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }

        .s5 {
            color: #F00;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        .s7 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        .s8 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }

        p {
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
            margin: 0pt;
        }

        .s9 {
            color: #F00;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        .s10 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }

        h1 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        .s12 {
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: normal;
            text-decoration: none;
        }

        li {
            display: block;
        }

        #l1 {
            padding-left: 0pt;
            counter-reset: c1 1;
        }

        #l1 > li > *:first-child:before {
            counter-increment: c1;
            content: counter(c1, upper-latin) ". ";
            color: black;
            font-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        #l1 > li:first-child > *:first-child:before {
            counter-increment: c1 0;
        }

        li {
            display: block;
        }

        #l2 {
            padding-left: 0pt;
            counter-reset: d1 1;
        }

        #l2 > li > *:first-child:before {
            counter-increment: d1;
            content: counter(d1, upper-roman) ". ";
            color: black;
            font-familyfont-family: Manrope-Regular, Arial, Tahoma, Verdana, Arial, sans-serif !important;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        #l2 > li:first-child > *:first-child:before {
            counter-increment: d1 0;
        }

        table, tbody {
            vertical-align: top;
            overflow: visible;
        }
    </style>
    <div class="title-title">
        <div class="icon">
            <ul>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li class="li-center">
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
                <li>
                    <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false" data-prefix="fas"
                         data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                         data-fa-i2svg="">
                        <path fill="currentColor"
                              d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                    </svg>
                    <!-- <i class="fas fa-star"></i> -->
                </li>
            </ul>
        </div>
        <h2 class="title-primary"><?php echo $title_qa_add; ?></h2>
    </div>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
          integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
    <script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
            integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
            crossorigin='anonymous'></script>
    <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
            integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
            crossorigin='anonymous'></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

    <script type="text/javascript" src="ckeditor/ckeditor.js"></script>
    <script type="text/javascript" src="ckeditor/adapters/jquery.js"></script>
    <script type="text/javascript" src="ckeditor/config.js"></script>

    <script type="text/javascript">

        function changeTypeSendNotification(selectObj) {
            var selectIndex = selectObj.selectedIndex;
            var selectValue = selectObj.options[selectIndex].value;

            if (selectValue == "0") {
                $("#box_campus").addClass("hidden");
                $("#box_campus").removeClass("show");
            }

            if (selectValue == "1") {
                $("#box_campus").addClass("show");
                $("#box_campus").removeClass("hidden");
            }
        }

        function dosubmit(action) {
            var form = document.group;
            var send_type = form.send_type.value;
            var title = form.title.value;
            var content = form.content.value;

            if (send_type == "1") {

            }

            if (title == "") {
                alert("You must enter Title !!!");
                form.title.focus();
                return false;
            }

            // if (content == "") {
            //     alert("You must enter Content !!!");
            //     form.content.focus();
            //     return false;
            // }

            form.action.value = action;
            form.submit();
        }

        function doDelete(id, url) {
            if (!confirm("Bạn có chắc chắn muốn xóa"))
                return false;
            var form = document.group;
            form.action.value = 'doDelete';
            form.id_document.value = id;
            form.url_upload.value = url;
            form.submit();
        }

        jQuery(document).ready(function () {
            $("#append").click(function (e) {
                $(".add-document-textbook").append('<tr>\
            <td>\
           Document Name : <input class="document_name form-control" type="text" name="document_name[]" style="width:300px" placeholder="Document Name" value="">\
            </td>\
            <td>\
            Document Link : <input class="document_link form-control" type="text" name="document_link[]" placeholder="Document Link" style="width:300px" value="">\
        </td>\
            <td>File Upload \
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
    </script>
    <form name="group" method='post' class="form_add needs-validation" style="width: 80%" enctype='multipart/form-data'>
        <?php
        $sql    = "SELECT * FROM `question_anwer` where id = '$qaId' ";
        $qaInfo = $database->excute_query_return_record($sql);
        $obiQA  = (object)$qaInfo;
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_qa_send_to; ?> :</label>
            <div class="col-sm-9">
                <select class='form-select input-info' name="send_type"
                        id="send_type" onchange="changeTypeSendNotification(this)">
                    <?php foreach ($aryQASendType as $key => $objQASendType) {
                        ?>
                        <option value="<?php echo $objQASendType->value; ?>" <?php if ((isset($obiQA->send_type) && $obiQA->send_type == $objQASendType->value)) echo "selected"; ?>>
                            <?php echo $objQASendType->name; ?>
                        </option>
                    <? } ?>
                </select>
            </div>
        </div>
        <div id="box_campus" class="mb-3 row <?php echo $obiQA->send_type != 1 ? "hidden" : "show"; ?>">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_campus; ?><span style='color:red'>*</span></label>
            <div class="col-sm-9">
                <?php
                $aryListCampus = !empty($obiQA->campus) ? explode(",", $obiQA->campus) : array();
                $userLogin     = $_SESSION['UserName'];
                if ($checkPermissionConnectAllData) {
                    $sql            = "SELECT a.id, a.campus_name FROM fu_campus a where a.id!=89 and a.is_deleted < 1 ";
                    $dataListCampus = $database->excute_query_return_array_list($sql);
                } else {
                    $sql = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where  a.id!=89 and a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 and b.campus_id in (select campus_id from fu_group_teacher where teacher_login='$userLogin') ";
                    $dataListCampus = $database->excute_query_return_array_list($sql);
                }
                foreach ($dataListCampus as $iCampus) {
                    ?>
                    <div class="form-check">
                        <input type="checkbox" class="campus form-check-input" id="campus" name="campus[]"
                               value="<?php echo $iCampus->id; ?>" <?php if (in_array($iCampus->id, $aryListCampus)) {
                            echo "checked";
                        } ?>>
                        <label class="form-check-label" for="flexCheckDefault">
                            <?php echo $iCampus->campus_name; ?>
                        </label>
                    </div>
                    <?php
                }
                ?>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_title_content; ?> :
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info texteditor ' type="text"
                          name="title"><?php echo $obiQA->title ?></textarea>
            </div>
        </div>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_content; ?> :
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text"
                          name="content" id="content"><?php echo $obiQA->content ?></textarea>
            </div>
        </div>
        <?php
        $sql            = "SELECT * FROM question_anwer_document where qa_id = '$qaId' and  document_type = '1'  order by id asc";
        $listDocumentQA = $database->excute_query_return_array_list($sql);
        ?>
        <?php if (!empty($listDocumentQA)) { ?>
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>#</th>
                    <th><?php echo $title_document_name; ?></th>
                    <th><?php echo $title_document_link; ?></th>
                    <th><?php echo $title_action; ?></th>
                </tr>
                </thead>
                <tbody>
                <?php
                $i = 0;
                foreach ($listDocumentQA as $iDocumentQA) {
                    $link_file = $iDocumentQA->document_link != "" ? $iDocumentQA->document_link : ("document/" . $iDocumentQA->document_file);
                    ?>
                    <tr>
                        <td><?php echo ++$i; ?></td>
                        <td><?php echo $iDocumentQA->document_name; ?></td>
                        <td>
                            <a href="<?php echo $link_file; ?>" target="_blank">Link</a>
                        </td>
                        <td>
                            <input class="form-btn-link-add " name="dosave" type="button"
                                   onclick="doDelete(<?php echo $iDocumentQA->id; ?>, '<?php echo $iDocumentQA->document_file; ?>')"
                                   value="<?php echo _("Delete"); ?>">
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } ?>
        <div class="changebox">
            <table class="add-document-textbook table table-striped">
                <tr>
                    <td>
                        <?php echo $title_document_name; ?> : <input
                                class="document_name form-control" type="text" name="document_name[]"
                                placeholder="Document Name"
                                style="width:300px"
                                value="">
                    </td>
                    <td>
                        <?php echo $title_document_link; ?> : <input
                                class="document_link form-control" type="text" name="document_link[]"
                                placeholder="Document Link"
                                style="width:300px"
                                value="">
                    </td>
                    <td><?php echo $title_document_file_upload; ?> :
                        <input type="file" class="fileUpload form-control" name="fileUpload[]">
                        <input type="hidden" name="type[]" value="">
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <button style="float:right; margin-left: 50px" class="btn btn-info" type="submit"
                                id="append" name="append">
                            <?php echo $title_document_add; ?>
                        </button>
                    </td>
                </tr>
            </table>
        </div>
        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
        <input type="hidden" name="type" value="<?php echo $_REQUEST['type']; ?>"/>
        <input type="hidden" id="url_upload" name="url_upload" value="">
        <input type="hidden" id="id_document" name="id_document" value="">
        <input type="hidden" name="action" value="question_anwer_add"/>
        <input type="hidden" name="isInsert" value="<?php echo empty($qaId) ? '1' : '0'; ?>">

        <div class="mb-3 row">
            <div class="col-sm-6">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save; ?>'
                       onclick="dosubmit('question_anwer_add')"
                       style="width: 100px; display: block; align-content: center;margin: 0 auto;float:right">
            </div>
        </div>
    </form>
    <br><br>
    <link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
    <script type="text/javascript">
        CKEDITOR.replace('content', {
            toolbar: [
                {
                    name: 'basicstyles',
                    groups: ['basicstyles', 'cleanup'],
                    items: ['Bold', 'Italic', 'Strike', '-', 'RemoveFormat']
                },
                {
                    name: 'paragraph',
                    groups: ['list', 'indent', 'blocks', 'align', 'bidi'],
                    items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote']
                },
                {name: 'styles', items: ['Styles', 'Format']},
                {name: 'links', items: ['Link', 'Unlink', 'Anchor']},
                {name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar']},
            ],
            filebrowserBrowseUrl: 'ckeditor/ckfinder/ckfinder.html',
            filebrowserImageBrowseUrl: 'ckeditor/ckfinder/ckfinder.html?Type=Images',
            filebrowserFlashBrowseUrl: 'ckeditor/ckfinder/ckfinder.html?Type=Flash',
            filebrowserUploadUrl: 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
            filebrowserImageUploadUrl: 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
            filebrowserFlashUploadUrl: 'ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
        });
    </script>
<?php
print_footer();
?>