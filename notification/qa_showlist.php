<?php
include "notification.processor.php";
$menu_array = array("../index.php", "qa_showlist.php");
$aut        = getAuthorised();
print_header(array($title_scots, $title_qa_title, $title_list), 'sortable', $aut[1]);
checkPermissionAndExit("group_view_list");
qa_list::pageload();
echo $msg;
?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <style>
        .sortheader {
            color: white;
        }
    </style>
    <script type="text/javascript">
        function dodelete(id) {
            var form = document.group_filter;
            form.id.value = id;
            if (confirm("<?php echo _("Bạn có chắc muốn xóa bản ghi này?"); ?>")) {
                form.action.value = "dodelete";
                form.submit();
            }
        }

        function dosearch() {
            var form = document.group_filter;
            form.submit();
        }

    </script>
    <center>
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
            <h2 class="title-primary"><?php echo $title_qa_title; ?></h2>
        </div>
        <?php
        echo _("Total ") . " <font color='red'>" . $total_number . "</font> " . _("record");
        ?>

        <form method='get' name="group_filter" action='qa_showlist.php' style="width: 95%">
            <div class="mt-5 mb-3 row">
                <div class="col-sm-6">
                    <div class="row">
                        <label for="" class="col-sm-2 col-form-label"><?php echo $title_qa_title_content; ?>: </label>
                        <div class="col-sm-7">
                            <input class='form-control' type="text" name="title" id="title"
                                   value="<?php echo $_REQUEST['title']; ?>"/>
                        </div>
                        <div class="col-sm-3">
                            <input class="form-btn-link-add " type="submit" value="<?php echo $title_search; ?>"/>

                        </div>
                    </div>
                </div>
            </div>
            <input type="hidden" name="id" id="id">
            <input type="hidden" name="action" id="action">
            </div>
        </form>
        <br/>
        <br/>
        <table class='sortable table table-striped' id='id'>
            <thead>
            <tr>
                <th><?php echo $title_no; ?> </th>
                <th><?php echo $title_campus; ?></th>
                <th><?php echo $title_qa_title_content; ?></th>
                <th><?php echo $title_qa_created_by; ?></th>
                <th><?php echo $title_qa_created_date; ?></th>
                <th><?php echo $title_action; ?></th>
            </tr>
            </thead>
            <tbody>
            <form action="notification_showlist.php" method="POST">
                <?php

                $sql         = "SELECT * FROM fu_campus ";
                $dataCampus  = $database->excute_query_return_array_list($sql);
                $aryCampusID = array();
                foreach ($dataCampus as $campus) {
                    $aryCampusID[$campus->id] = $campus->campus_name;
                }

                $sql            = "SELECT * FROM fu_user";
                $dataUserList = $database->excute_query_return_array_list($sql);
                $aryUser      = array();
                foreach ($dataUserList as $iUser) {
                    $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
                }

                $stt = 0;
                for ($i = 0, $n = count($ds); $i < $n; $i++) {
                    $objQuestionAnwer = &$ds[$i];
                    ?>
                    <tr>
                        <td class="center"><?php echo ++$stt; ?></td>
                        <td><?php
                            if ($objQuestionAnwer->send_type == 0) {
                                echo $aryQAValueSendType[0];
                            } else {
                                $aryListCampus = !empty($objQuestionAnwer->campus) ? explode(",", $objQuestionAnwer->campus) : array();
                                foreach ($aryListCampus as $campus) {
                                    echo $aryCampusID[$campus] . ", ";
                                }
                            }
                             ?></td>
                        <td><a target="_blank" href="detail_qa.php?id=<?php echo $objQuestionAnwer->id ?>"><?php echo $objQuestionAnwer->title; ?></a></td>
                        <td><?php echo $objQuestionAnwer->created_by; ?></td>
                        <td><?php echo $objQuestionAnwer->created_at; ?></td>
                        <td style="text-align: center">
                            <?php
                            if (checkPermission("group_add")) {
                                ?>
                                <a href="add_qa.php?id=<?php echo $objQuestionAnwer->id ?>"><?php echo $title_edit; ?></a> |||
                                <a href="reply_qa.php?id=<?php echo $objQuestionAnwer->id ?>"><?php echo $title_qa_reply; ?></a>
                                <?php
                            }
                            if (checkPermission("group_delete")) {
                                ?>
                                |||
                                <a href="javascript:dodelete(<?php echo $objQuestionAnwer->id ?>)"><?php echo $title_delete; ?> </a>
                                <?php
                            }
                            ?>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </form>
            </tbody>
        </table>
    </center>


<?php

echo $objpagenav->writePagesLinks("qa_showlist.php?search_value=$search_value");
echo " (" . _("Total") . " " . $total_number . " " . _("Record") . ")";
print_footer();
?>