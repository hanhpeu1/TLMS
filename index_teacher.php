<?php
include 'index_teacher.processor.php';
include './activity/helper/utility.php';
$aut = getAuthorised();
print_blank_header(array($title_scots), '', $aut[1]);
if ($aut[0] == 2) {
    $UserName       = $_SESSION['UserName'];
    $sql            = "SELECT * FROM fu_user where user_login = '$UserName'";
    $infoUser       = $database->excute_query_return_record($sql);
    $is_change_pass = $infoUser['is_change_pass'];
    if (empty($is_change_pass) && $_SESSION['log_type'] !== 'microsoft') {
        header("Location: user/change_pass_staff.php");
    }

    $sql         = "SELECT * FROM fu_campus ";
    $dataCampus  = $database->excute_query_return_array_list($sql);
    $aryCampusID = array();
    foreach ($dataCampus as $campus) {
        $aryCampusID[$campus->id] = $campus->campus_name;
    }

    ?>
    <script type="text/javascript" src="core/jquery_core/jquery-1.6.2.min.js"></script>
    <script type="text/javascript" src="core/jquery_tab/jquery-ui-1.8.16.tab.min.js"></script>
    <link rel='StyleSheet' href="core/jquery_tab/jquery-ui-1.8.16.tab.css" type='text/css'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        #count_noti, #count_noti_qa, #count_observation, #count_resource {
            color: white !important;
            background: red;
            top: 0px;
            left: 0px;
            position: absolute;
            border-radius: 50%;
            font-size: 10px;
            width: fit-content;
            padding-left: 3px;
            padding-right: 3px;
        }

        a.link {
            color: #0d6efd !important;
            text-decoration: underline;
        }

        .ui-widget-header {
            border: 1px solid #18477f !important;
            background: #18477f !important;
            color: #ffffff !important;
            font-weight: bold;
        }

        #wrapper {
            border: 1px red solid;
            width: 98%;
            margin-left: 10px;
            margin-top: 50px;
            margin-bottom: 50px;
            padding: 10px;
            display: block;
            float: left;
            font-size: 14px;
            font-family: 'Trebuchet MS', Tahoma, Verdana, Arial, sans-serif;
        }

        #block_item {
            border: 1px red solid;
            width: 350px;
            height: 100px;
            float: left;
            padding: 10px;
            margin: 5px;
            -moz-border-radius: 4px 4px 4px 4px;
            -webkit-border-radius: 4px 4px 4px 4px;
            -border-radius: 4px 4px 4px 4px;
        }

        .noborder tbody td {
            border: none;
        }

        #my_today_class {
            padding: 10px;
            margin: 10px;
            border: 1px #F6A828 solid;
            -moz-border-radius: 4px 4px 4px 4px;
            -webkit-border-radius: 4px 4px 4px 4px;
            -border-radius: 4px 4px 4px 4px;
        }

        #teacher_tabs {
            font-family: 'Trebuchet MS', Tahoma, Verdana, Arial, sans-serif;
            font-size: 12px;
            margin: 10px;
        }

        tbody, td, tfoot, th, thead, tr {
            border-color: inherit;
            /*border-style: unset !important;*/
            border-width: 1px !important;
        }
    </style>
    <script type="text/javascript">
        $(function () {
            $("#teacher_tabs").tabs();
        });

        function updateStatusQA(qaID) {
            if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
            } else {// code for IE6, IE5
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange = function () {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    if (parseInt(xmlhttp.responseText) > 0) {
                        document.getElementById("count_noti_qa").innerHTML = xmlhttp.responseText;
                    } else {
                        document.getElementById("count_noti_qa").innerHTML = "";
                    }
                    console.log(xmlhttp.responseText);
                }
            }
            xmlhttp.open("GET", "notification/update_status_qa.php?qaID=" + qaID, true);
            xmlhttp.send();
        }

        function updateStatusNotification(notificationID) {
            if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
            } else {// code for IE6, IE5
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange = function () {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    var myarrData = xmlhttp.responseText.split("_");
                    if (parseInt(myarrData[0]) > 0) {
                        document.getElementById("count_noti").innerHTML = myarrData[0];
                    } else {
                        document.getElementById("count_noti").innerHTML = "";
                    }
                    document.getElementById("count_" + notificationID).innerHTML = myarrData[1];
                    console.log(xmlhttp.responseText);
                }
            }
            xmlhttp.open("GET", "notification/update_status_noti.php?notificationID=" + notificationID, true);
            xmlhttp.send();
        }

        function updateStatusObservation(observationID) {
            if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
            } else {// code for IE6, IE5
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange = function () {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    if (parseInt(xmlhttp.responseText) > 0) {
                        document.getElementById("count_observation").innerHTML = xmlhttp.responseText;
                    } else {
                        document.getElementById("count_observation").innerHTML = "";
                    }
                }
            }
            xmlhttp.open("GET", "group/update_status_observation.php?observationID=" + observationID, true);
            xmlhttp.send();
        }

        function updateStatusResourses(teacherLogin) {
            if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
            } else {// code for IE6, IE5
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange = function () {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    if (parseInt(xmlhttp.responseText) > 0) {
                        document.getElementById("count_resource").innerHTML = xmlhttp.responseText;
                    } else {
                        document.getElementById("count_resource").innerHTML = "";
                    }
                }
            }
            xmlhttp.open("GET", "group/update_status_resource.php?teacherLogin=" + teacherLogin, true);
            xmlhttp.send();
        }
    </script>
    <center style="min-height: 600px">
        <?php
        include "teacher_center_search.php";
        if ($_SESSION['UserName'] == 'Coverteacher@scotsenglish.vn') {
            echo "<p style='color:red'>Tài khoản của Bạn chỉ có quyền xem tài liệu Ebook khi được cung cấp link Ebook.</p>";
        } else {
        ?>
        <div id="teacher_tabs">
            <ul>
                <li><a href="#tabs-mycourse"><?php echo _("My Class"); ?></a></li>
                <li><a href="#tabs-Observation"><?php echo _("Observation"); ?>
                        <span
                                id="<?php echo $number_observation_not_read > 0 ? "count_observation" : ""; ?>"><?php echo $number_observation_not_read > 0 ? $number_observation_not_read : ""; ?></span>
                    </a></li>
                <li><a href="#tabs-notification"><?php echo _("Notice"); ?><span
                                id="<?php echo $number_notice > 0 ? "count_noti" : ""; ?>"><?php echo $number_notice > 0 ? $number_notice : ""; ?></span>
                    </a></li>
                <li><a href="#tabs-qa"><?php echo _("Q&A"); ?><span
                                id="<?php echo $number_qa > 0 ? "count_noti_qa" : ""; ?>"><?php echo $number_qa > 0 ? $number_qa : ""; ?></span></a>
                </li>
                <li><a href="#tabs-resourse"
                       onclick="updateStatusResourses('<?php echo $_SESSION['UserName']; ?>')"><?php echo _("Resources"); ?>
                        <span
                                id="<?php echo $number_resourses_not_read > 0 ? "count_resource" : ""; ?>"><?php echo $number_resourses_not_read > 0 ? $number_resourses_not_read : ""; ?></span></a>
                </li>


            </ul>
            <div id="tabs-mycourse" align="left">
                <table class='table table-striped'>
                    <thead>
                    <th> <?php echo _("#"); ?> </th>
                    <th> <?php echo _("Class"); ?> </th>
                    <th> <?php echo _("Start Date"); ?> </th>
                    <th> <?php echo _("Expected End Date"); ?></th>
                    <th> <?php echo _("Class Status"); ?> </th>
                    <th> <?php echo _("Program"); ?> </th>
                    <th> <?php echo _("Level Name"); ?> </th>
                    <th> <?php echo _("Campus"); ?> </th>
                    </thead>
                    <tbody>
                    <?php
                    for ($i = 0; $i < count($ds_mycourses); $i++) {
                        $user = &$ds_mycourses[$i];
                        ?>
                        <tr>
                            <td class="center"><?php echo($i + 1) ?> </td>
                            <td>
                                <a class="link"
                                   href="group/group_add.php?id=<?php echo $user->id ?>"><?php echo $user->group_name; ?></a>
                            </td>
                            <td class="center"><?php echo($user->group_start_date); ?> </td>
                            <td class="center"><?php echo($user->group_end_date); ?> </td>
                            <td class="center"><?php
                                echo $user->group_status == 0 ? "On-going" : "Closed";
                                echo "</br>";
                                if ($user->group_mode == 0) {
                                    echo "Online";
                                } else if ($user->group_mode == 1) {
                                    echo "Convert to Online";
                                } else if ($user->group_mode == 2) {
                                    echo "Offline";
                                }
                                ?> </td>
                            <td class="center"><?php echo $user->department_code ?></td>
                            <td><?php echo $user->psubject_name ?></td>
                            <td class="center"><?php echo $aryCampusID[$user->campus_id]; ?> </td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>

            <div id="tabs-Observation" align="left">
                <table class='table table-striped'>
                    <thead>
                    <th><?php echo _("No"); ?> </th>
                    <th><?php echo _("Teacher"); ?></th>
                    <th><?php echo _("Observer"); ?></th>
                    <th><?php echo _("Observation Template"); ?></th>
                    <th><?php echo _("Class Name"); ?> </th>
                    <th><?php echo _("Campus"); ?></th>
                    <th><?php echo _("Date Observed"); ?></th>
                    <th><?php echo _("Actual Score"); ?></th>
                    <th><?php echo _("Rating"); ?></th>
                    <th><?php echo _("Ranking"); ?></th>
                    <th><?php echo _("Action"); ?></th>
                    </thead>
                    <tbody>
                    <?php

                    $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
                    $dataCampusList = $database->excute_query_return_array_list($sql);
                    $aryCampus      = array();
                    foreach ($dataCampusList as $iCampus) {
                        $aryCampus[$iCampus->id] = $iCampus->campus_name;
                    }

                    $sql          = "SELECT * FROM fu_user";
                    $dataUserList = $database->excute_query_return_array_list($sql);
                    $aryUser      = array();
                    foreach ($dataUserList as $iUser) {
                        $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
                    }

                    $stt = 0;
                    for ($i = 0, $n = count($observationlist); $i < $n; $i++) {
                        $obj = &$observationlist[$i];
                        $link = "group/view_teacher_observation.php?id=" . $obj->id;
                        if ($obj->version == 2) {
                            $link = "group/view_teacher_observation_new.php?id=" . $obj->id;
                        } elseif ($obj->version == 3) {
                            $link = "group/view_teacher_observation_new_2024.php?id=" . $obj->id;
                        } elseif ($obj->version == 4) {
                            $link = "group/view_teacher_observation_new_2025.php?id=" . $obj->id;
                            if (isset($obj->type_report) && $obj->type_report == 'phonic') {
                                $link = "group/view_teacher_observation_new_2025.php?id=" . $obj->id."&report_type=phonic";
                            }
                        }
                        ?>
                        <tr <?php echo $obj->is_read == 0 ? "style='font-weight: bold'; font-size:11px;" : ""; ?>>
                            <td class="center"><?php echo ++$stt; ?></td>
                            <td><?php echo $obj->teacher_login . " (" . $aryUser[$obj->teacher_login] . ")"; ?></td>
                            <td><?php echo $obj->observer_name; ?></td>
                            <td> <?php
                                switch ($obj->observation_template) {
                                    case '1':
                                        echo "Offline";
                                        break;
                                    case '0':
                                        echo "Online";
                                        break;
                                    case '2':
                                        echo "FLEX-TIME";
                                        break;
                                }
                                 ?> |

                                <a target="_blank"
                                   class="link"
                                   onclick="updateStatusObservation(<?php echo $obj->id; ?>)"
                                   href="<?php echo $link; ?>">
                                    View</a>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($obj->group_name) ?>
                                <input type="hidden" name="list_group_id[]" value="<?php echo $obj->id; ?>"/>
                            </td>
                            <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
                            <td style="text-align: center"><?php echo $obj->date_observed; ?></td>
                            <td style="text-align: center"><?php echo $obj->actual_score . "/" . $obj->total_score;; ?></td>
                            <td style="text-align: center"><?php echo $obj->rating; ?></td>
                            <td class="icon" style="text-align: center"><?php echo $obj->ranking . " "; ?>
                                <svg style="color:#d3b06c" class="svg-inline--fa fa-star fa-w-18" aria-hidden="true"
                                     focusable="false" data-prefix="fas"
                                     data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg"
                                     viewBox="0 0 576 512"
                                     data-fa-i2svg="">
                                    <path fill="currentColor"
                                          d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                                </svg>
                            </td>
                            <td>
                                <a target="_blank"
                                   class="link"
                                   onclick="updateStatusObservation(<?php echo $obj->id; ?>)"
                                   href="<?php echo $link; ?>">
                                    Detail</a>
                            </td>
                        </tr>
                        <?php
                    }

                    ?>
                    </tbody>
                </table>
            </div>
            <div id="tabs-notification" align="left">
                <table class='table table-striped'>
                    <thead>
                    <th> <?php echo _("No"); ?> </th>
                    <th> <?php echo _("Title"); ?> </th>
                    <th> <?php echo _("Created By"); ?> </th>
                    <th> <?php echo _("Created Date"); ?></th>
                    </thead>
                    <tbody>
                    <?php

                    for ($i = 0; $i < count($ds_notice); $i++) {
                        $iNotice = &$ds_notice[$i];

                        ?>
                        <tr <?php echo $iNotice->status == 0 ? "style='font-weight: bold'; font-size:11px;" : ""; ?>>
                            <td class="center"><?php echo($i + 1) ?> </td>
                            <td>
                                <a href="#" data-bs-toggle="modal"
                                   class="link"
                                   onclick="updateStatusNotification(<?php echo $iNotice->notification_id; ?>)"
                                   data-bs-target="#dataModal<?php echo $iNotice->id; ?>"><?php echo $iNotice->title; ?></a>
                                <div class="modal fade" id="dataModal<?php echo $iNotice->id; ?>" tabindex="-1"
                                     aria-labelledby="dataModal<?php echo $iNotice->id; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-scrollable  modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="exampleModalLabel"><?php echo $iNotice->title; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><b> Created By : </b><?php

                                                    $checkPermissionConnectAllData = checkPermissionOfUser("conect_all_data", $iNotice->created_by);

                                                    if ($checkPermissionConnectAllData) {
                                                        echo "Head Office";
                                                    } else {
                                                        echo $iNotice->created_by;
                                                    }

                                                    ?></p>
                                                <hr/>
                                                <p><b> Created Date : </b><?php echo $iNotice->created_at; ?></p>
                                                <hr/>
                                                <p><b> Read Count : </b><span
                                                            id="count_<?php echo $iNotice->notification_id; ?>"><?php echo $iNotice->read_count; ?></span>
                                                </p>
                                                <hr/>
                                                <div>
                                                    <?php echo $iNotice->content; ?>
                                                    <hr/>
                                                    <p><b>ATTACHMENTS: </b></p>
                                                    <?php
                                                    $sql                      = "SELECT * FROM notification_document where notification_id = '$iNotice->notification_id' and  document_type = '1'  order by id asc";
                                                    $listDocumentNotification = $database->excute_query_return_array_list($sql);
                                                    ?>
                                                    <?php if (!empty($listDocumentNotification)) {
                                                        $j = 0;
                                                        foreach ($listDocumentNotification as $iDocumentNotification) {
                                                            $link_file = $iDocumentNotification->document_file != "" ? ("notification/document/" . $iDocumentNotification->document_file) : $iDocumentNotification->document_link;
                                                            ?>
                                                            <p><a href="<?php echo $link_file; ?>" class="link"
                                                                  target="_blank"><?php echo $iDocumentNotification->document_name; ?>
                                                                    <img src="web_img/icon_file.gif"/> </a>
                                                            </p>
                                                        <?php }
                                                    } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="center"><?php

                                $checkPermissionConnectAllData = checkPermissionOfUser("conect_all_data", $iNotice->created_by);

                                if ($checkPermissionConnectAllData) {
                                    echo "Head Office";
                                } else {
                                    echo $iNotice->created_by;
                                }

                                ?> </td>

                            <td class="center"><?php echo $iNotice->created_at;
                                ?> </td>
                            <!-- Modal -->

                        </tr>

                        <?php
                    }

                    ?>
                    </tbody>
                </table>
            </div>

            <div id="tabs-qa" align="left">
                <div style="width: 100%">
                    <a style="display:block; width:130px; margin: 0 auto; color: white;" class="btn-link-add"
                       href='notification/add_qa.php'
                       title='ADD QUESTION'><?php echo _("ADD QUESTION"); ?></a>
                </div>
                <br/>
                <table class='table table-striped'>
                    <thead>
                    <th> <?php echo _("No"); ?> </th>
                    <th> <?php echo _("Campus"); ?> </th>
                    <th> <?php echo _("Title"); ?> </th>
                    <th> <?php echo _("Created Date"); ?></th>
                    <th> <?php echo _("Action"); ?></th>
                    </thead>
                    <tbody>
                    <?php

                    for ($i = 0; $i < count($ds_question_anwer); $i++) {
                        $objQuestionAnwer = &$ds_question_anwer[$i];
                        ?>
                        <tr <?php echo $objQuestionAnwer->status == 0 ? "style='font-weight: bold'; font-size:11px;" : ""; ?>>
                            <td class="center"><?php echo($i + 1) ?> </td>
                            <td class="center"><?php
                                if ($objQuestionAnwer->send_type == 0) {
                                    echo $aryQAValueSendType[0];
                                } else {
                                    $aryListCampus = !empty($objQuestionAnwer->campus) ? explode(",", $objQuestionAnwer->campus) : array();
                                    foreach ($aryListCampus as $campus) {
                                        echo $aryCampusID[$campus] . ", ";
                                    }
                                }
                                ?> </td>
                            <td>
                                <a href="notification/detail_qa.php?id=<?php echo $objQuestionAnwer->id; ?>"
                                   class="link"
                                   onclick="updateStatusQA(<?php echo $objQuestionAnwer->id; ?>)"
                                   target="_blank"><?php echo $objQuestionAnwer->title; ?></a>
                            </td>

                            <td class="center"><?php echo $objQuestionAnwer->created_at; ?> </td>
                            <td class="center">
                                <a href="notification/detail_qa.php?id=<?php echo $objQuestionAnwer->id; ?>"
                                   onclick="updateStatusQA(<?php echo $objQuestionAnwer->id; ?>)"
                                   class="link"
                                   target="_blank"> View</a>
                                |||
                                <a href="notification/reply_qa.php?id=<?php echo $objQuestionAnwer->id; ?>" class="link"
                                   onclick="updateStatusQA(<?php echo $objQuestionAnwer->id; ?>)"
                                   target="_blank"> Reply</a></td>
                        </tr>
                        <?php
                    }
                    ?>
                    </tbody>
                </table>
            </div>
            <div id="tabs-resourse" align="left">
                <table class='table table-striped'>
                    <thead>
                    <th style="width:5%"> <?php echo _("No"); ?> </th>
                    <th style="width:20%"> <?php echo _("Material Name"); ?> </th>
                    <th style="width:60%"> <?php echo _("Material Description"); ?> </th>
                    <th style="width:10%"> <?php echo _("FILE"); ?> </th>
                    </thead>
                    <tbody>
                    <?php
                    $i = 0;
                    foreach ($listResourses as $objResourses) {
                        $link_file = $objResourses->document_file != "" ? ("subject/document/" . $objResourses->document_file) : $objResourses->document_link;
                        ?>
                        <tr>
                            <td><?php echo ++$i; ?></td>
                            <td><?php echo $objResourses->document_name; ?></td>
                            <td><?php echo nl2br($objResourses->document_des); ?></td>
                            <td>
                                <a class="link" href="<?php echo $link_file; ?>" target="_blank">Link</a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
    </center>
    <?php
    }
} else {
    echo _("Bạn không có quyền truy cập vào trang web này.");
}
?>
<?php
print_footer();
?>
