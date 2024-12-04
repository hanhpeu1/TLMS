<?php
include "notification.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../index.php");
print_header(array($title_scots, _('QA List'), _('Reply')), 'sortable', $aut[1]);
$qaId = isset($_REQUEST['id']) ? mysql_real_escape_string(trim($_REQUEST['id'])) : null;
notification_edit::pageload();
if (!empty($_REQUEST['insert'])) {
    $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
}

$dataTeacher = array();
$sql         = "select * from fu_user where user_level='2'";
$ds_teacher  = $database->excute_query_return_array_list($sql);
foreach ($ds_teacher as $teacher) {
    $dataTeacher[strtolower($teacher->user_login)] = $teacher->user_login;
}
if ($aut[0] == 2) {
    $sql = "update question_anwer_reply set status = 1 where qa_id = '$qaId'";
    $database->excute_non_query($sql);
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

        .reply_teacher {
            border: 1px solid #ccc;
            border-radius: 12px;
            background: #ccc;
            padding-top: 10px;
        }

        .reply_admin {
            border: 1px solid #ccc;
            border-radius: 12px;
            background: #a1943a;
            color: white;
            padding-top: 10px;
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
        <h2 class="title-primary"><?php echo $title_qa_detail; ?></h2>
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


        function dosubmit(action) {
            var form = document.group;
            var content = form.content.value;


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

    </script>
    <form name="group" method='post' class="form_add needs-validation" style="width: 80%" enctype='multipart/form-data'>
        <?php
        $sql    = "SELECT * FROM `question_anwer` where id = '$qaId' ";
        $qaInfo = $database->excute_query_return_record($sql);
        $obiQA  = (object)$qaInfo;
        ?>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_title_content; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiQA->title ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_content; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiQA->content ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_qa_send_to; ?> :</label>
            <div class="col-sm-9">
                <?php echo $aryQAValueSendType[$obiQA->send_type]; ?>
            </div>
        </div>
        <hr/>
        <?php if ($obiQA->send_type == 1) { ?>
            <div id="box_campus" class="mb-3 row">
                <label for="" class="col-sm-3 col-form-label"><?php echo $title_campus; ?><span style='color:red'>*</span></label>
                <div class="col-sm-9">
                    <?php
                    $aryListCampus  = !empty($obiQA->campus) ? explode(",", $obiQA->campus) : array();
                    $userLogin      = $_SESSION['UserName'];
                    $sql            = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
                    $dataListCampus = $database->excute_query_return_array_list($sql);
                    foreach ($dataListCampus as $iCampus) {
                        echo $iCampus->campus_name . ", ";
                    }
                    ?>
                </div>
            </div>
            <hr/>
        <? } ?>
        <div id="box_campus" class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_qa_attachments; ?>: </label>
            <div class="col-sm-9">
                <?php
                $sql            = "SELECT * FROM question_anwer_document where qa_id = '$qaId' and  document_type = '1'  order by id asc";
                $listDocumentQA = $database->excute_query_return_array_list($sql);
                ?>
                <?php if (!empty($listDocumentQA)) {
                    $j = 0;
                    foreach ($listDocumentQA as $objDocumentQA) {
                        $link_file = $objDocumentQA->document_link != "" ? $objDocumentQA->document_link : ("document/" . $objDocumentQA->document_file)
                        ?>
                        <p><a href="<?php echo $link_file; ?>"
                              target="_blank"><?php echo $objDocumentQA->document_name; ?> <img
                                        src="../web_img/icon_file.gif"/> </a>
                        </p>
                    <?php }
                } ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_created_date; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiQA->created_at; ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_created_by; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiQA->created_by; ?>
            </div>
        </div>

        <div class="title-title">
            <div class="icon">
                <ul>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li class="li-center">
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                    <li>
                        <svg class="svg-inline--fa fa-star fa-w-18" aria-hidden="true" focusable="false"
                             data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                        <!-- <i class="fas fa-star"></i> -->
                    </li>
                </ul>
            </div>
            <div style="width: 100%">
                <a style="display:block; width:130px; margin: 0 auto; color: white;text-transform: uppercase" class="btn-link-add"
                   href='reply_qa.php?id=<?php echo $qaId; ?>'
                   title='REPLY'><?php echo $title_qa_reply; ?></a>
            </div>
        </div>
        <br/>
        <br/>
        <?php
        $sql         = "SELECT * FROM question_anwer_reply where qa_id = '$qaId' order by id asc";
        $listQAReply = $database->excute_query_return_array_list($sql);
        ?>
        <?php if (!empty($listQAReply)) {
            foreach ($listQAReply as $objQAReply) {
                if (!empty($dataTeacher[strtolower($objQAReply->created_by)])) {
                    ?>
                    <div class="mb-3 row">
                        <div class="col-sm-8 reply_teacher">
                            <div class="mb- row">
                                <label for="" class="col-sm-4">
                                    <b><?php echo $objQAReply->created_by; ?> : </b>
                                </label>
                                <div class="col-sm-8">
                                    <?php echo $objQAReply->content; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                        </div>
                    </div>
                <? } else { ?>
                    <div class="mb-3 row">
                        <div class="col-sm-4">
                        </div>
                        <div class="col-sm-8 reply_admin">
                            <div class="mb-3 row">
                                <label for="" class="col-sm-4">
                                    <b><?php

                                        $checkPermissionConnectAllData = checkPermissionOfUser("conect_all_data", $objQAReply->created_by);

                                        if ($checkPermissionConnectAllData) {
                                            echo "Head Office";
                                        } else {
                                            echo $objQAReply->created_by;
                                        }
                                        ?> : </b>
                                </label>
                                <div class="col-sm-8">
                                    <?php echo $objQAReply->content; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php }
            }
        } ?>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_qa_title_content; ?> :
            </label>
            <div class="col-sm-9">
                <textarea style="height:100pt" row="5" class='form-control input-info' type="text" name="content"
                          id="content"></textarea>
            </div>
        </div>

        <input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>"/>
        <input type="hidden" name="type" value="<?php echo $_REQUEST['type']; ?>"/>
        <input type="hidden" id="url_upload" name="url_upload" value="">
        <input type="hidden" id="id_document" name="id_document" value="">
        <input type="hidden" name="action" value="question_anwer_reply"/>

        <div class="mb-3 row">
            <div class="col-sm-6">
                <input class="form-btn-link-add" name='save' type='button' value='<?php echo $title_save; ?>'
                       onclick="dosubmit('question_anwer_reply')"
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