<?php
include "notification.processor.php";
$aut        = getAuthorised();
$menu_array = array("../index.php", "../index.php");
print_header(array($title_scots, $title_notice_title, $title_notice_detail_title), 'sortable', $aut[1]);
$notificationId = isset($_REQUEST['id']) ? mysql_real_escape_string(trim($_REQUEST['id'])) : null;
notification_edit::pageload();
if (!empty($_REQUEST['insert'])) {
    $msg = "<span style='color:green;text-align: center;display: block'>Update successful.</span>";
}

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

        table, tbody {
            vertical-align: top;
            overflow: visible;
        }
        tbody, td, tfoot, th, thead, tr {
            border-color: inherit;
             /*border-style: unset !important;*/
            border-width: 1px !important;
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
        <h2 class="title-primary"><?php echo $title_notice_detail_title; ?></h2>
    </div>

    <form name="group" method='post' class="form_add needs-validation" style="width: 80%" enctype='multipart/form-data'>
        <?php
        $sql              = "SELECT * FROM `notification` where id = '$notificationId' ";
        $NotificationInfo = $database->excute_query_return_record($sql);
        $obiNotification  = (object)$NotificationInfo;
        ?>
        <div class="mb-3 row">
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_notice_send_to; ?> :</label>
            <div class="col-sm-9">
                <?php echo $aryValueSendType[$obiNotification->send_type]; ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_notice_title_content; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiNotification->title ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_notice_content; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiNotification->content ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_notice_read_count; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiNotification->read_count ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_notice_status_send_mail; ?> :
            </label>
            <div class="col-sm-9">
                <p><?php echo $obiNotification->send_mail_to_teacher == 1 ? " Send email to Teacher " : " Don't Send email to Teacher"; ?></p>
                <p><?php echo $obiNotification->send_mail_to_af == 1 ? "  Send email to AS" : " Don't Send email to AS"; ?></p>
                <p><?php echo $obiNotification->send_mail_to_cm == 1 ? " Send email to CM " : " Don't Send email to CM"; ?></p>
            </div>
        </div>
        <hr/>

        <?php if ($obiNotification->send_type == 1) { ?>
            <div id="box_campus" class="mb-3 row">
                <label for="" class="col-sm-3 col-form-label"><?php echo $title_campus; ?><span style='color:red'>*</span></label>
                <div class="col-sm-9">
                    <?php
                    $aryListCampus  = !empty($obiNotification->campus) ? explode(",", $obiNotification->campus) : array();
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
            <label for="" class="col-sm-3 col-form-label"><?php echo $title_notice_attachments; ?></label>
            <div class="col-sm-9">
                <?php
                $sql                      = "SELECT * FROM notification_document where notification_id = '$obiNotification->id' and  document_type = '1'  order by id asc";
                $listDocumentNotification = $database->excute_query_return_array_list($sql);
                ?>
                <?php if (!empty($listDocumentNotification)) {
                    $j = 0;
                    foreach ($listDocumentNotification as $objDocumentQA) {
                        $link_file = $objDocumentQA->document_link != "" ? $objDocumentQA->document_link : ("document/" . $objDocumentQA->document_file);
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
                <?php echo $title_notice_created_date; ?> :
            </label>
            <div class="col-sm-9">
                <?php echo $obiNotification->created_at; ?>
            </div>
        </div>
        <hr/>
        <div class="mb-3 row">
            <label for="" class="s7 col-sm-3 col-form-label">
                <?php echo $title_created_by; ?> :
            </label>
            <div class="col-sm-9">

                <?php
                $checkPermissionConnectAllData = checkPermissionOfUser("conect_all_data", $obiNotification->created_by);

                if ($checkPermissionConnectAllData) {
                    echo "Head Office";
                } else {
                    echo $obiNotification->created_by;
                }
                ?>
            </div>
        </div>


    </form>
    <br><br>
    <link rel="stylesheet" type="text/css" href="../core/ddcolortabs.css"/>
<?php
print_footer();
?>