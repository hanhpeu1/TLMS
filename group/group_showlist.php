<?php
include "group.processor.php";
include_once '../optimization/database_refine_cached_field.php';
$menu_array = array("../index.php", "group_showlist.php");
$aut        = getAuthorised();
print_header(array($title_scots, $title_class, $title_list), 'sortable', $aut[1]);
checkPermissionAndExit("group_view_list");
$sql = "update  fu_group set group_status = 1 WHERE DATE_ADD( STR_TO_DATE( group_end_date, '%d/%m/%Y' ), INTERVAL 3 DAY ) < CURDATE()";
$database->excute_non_query($sql);
group_list::pageload();
echo $msg;
?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#teacher").autocomplete({
                source: 'searchTeacherLogin.php',
                select: function (event, ui) {
                    document.getElementById("teacher").value = ui.item.id;
                }
            });

            $("#academic_facilitator").autocomplete({
                source: 'searchStaffLogin.php',
                select: function (event, ui) {
                    document.getElementById("academic_facilitator").value = ui.item.id;
                }
            });
        });
    </script>
    <style>
        .sortheader {
            color: white;
        }
    </style>
    <script type="text/javascript">
        function dodelete(id) {
            var form = document.group_filter;
            form.id.value = id;
            if (confirm("<?php echo _("Bạn có chắc muốn xóa lớp này?"); ?>")) {
                form.action.value = "dodelete";
                form.submit();
            }
        }

        function dosearch() {
            var form = document.group_filter;
            form.submit();
        }

        function reset_block_id() {
            document.group_filter.block_id.value = "";
        }

        function setopen(id) {
            var form = document.group_filter;
            form.id.value = id;
            if (confirm("<?php echo _("Bạn có chắc muốn mở lớp này?"); ?>")) {
                form.action.value = "setopen";
                form.submit();
            }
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
            <h2 class="title-primary"><?php echo $title_class_manage; ?></h2>
        </div>
        <?php
        echo _("Total ") . " <font color='red'>" . $total_number . "</font> " . _("record");
        ?>
        <p class="mt-3">
            <?php if (checkPermission("group_add")) { ?>
                <a class="btn-link-add" href='add.php'
                   title='<?php echo $title_class_add; ?>'><?php echo $title_class_add; ?></a>
            <?php } ?>
        </p>
        <form method='get' name="group_filter" action='group_showlist.php' style="width: 95%">
            <div class="mt-5 mb-3 row">
                <?php
                $userLogin = $_SESSION['UserName'];
                if ($checkPermissionConnectAllData) {
                    $sql              = "SELECT a.id, a.campus_name FROM fu_campus a where a.is_deleted < 1 ";
                    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
                } else {
                    $sql              = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
                    $dataCampusOfUser = $database->excute_query_return_array_list($sql);
                }
                ?>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_campus; ?>: </label>
                        <div class="col-sm-8">
                            <?
                            echo "<select class='form-select' name='campus_id'  id='campus_id' onchange='dosearch();'><option value='0' selected=selected >Select</option>";
                            foreach ($dataCampusOfUser as $key => $campusOfUser) {
                                echo "<option value='" . $campusOfUser->id . "' " . ($_REQUEST['campus_id'] == $campusOfUser->id ? "selected=selected" : "") . ">" . $campusOfUser->campus_name . "</option>";
                            }
                            echo "</select>";
                            ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_pragram; ?>: </label>
                        <div class="col-sm-8">
                            <?php baseHTMLControl::genDropDownList("department_id", $_REQUEST["department_id"], $department->result, "department_code", "id", "onchange=dosearch();", " class='form-select'", 1); ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_level; ?>: </label>
                        <div class="col-sm-8">
                            <?php baseHTMLControl::genDropDownList("subject_id", isset($_REQUEST['subject_id']) ? $_REQUEST['subject_id'] : $obj_group->psubject_id, $subjectClass->result, "subject_name", "id", "onchange=dosearch();", " class='form-select' $strReadOnly ", 1); ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_syllabus; ?>: </label>
                        <div class="col-sm-8">
                            <?php baseHTMLControl::genDropDownList("syllabus_id", isset($_REQUEST['syllabus_id']) ? $_REQUEST['syllabus_id'] : $obj_group->syllabus_id, $syllabusClass->result, "syllabus_name", "id", "onchange=dosearch();", " class='form-select' $strReadOnly ", 1); ?>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="id" id="id">
                <input type="hidden" name="action" id="action">
            </div>
            <div class="row">
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_teacher; ?>: </label>
                        <div class="col-sm-8">
                            <input class='form-control' type="text" name="teacher" id="teacher"
                                   value="<?php echo $_REQUEST['teacher']; ?>"/>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_academic_facilitator; ?>: </label>
                        <div class="col-sm-8">
                            <input class='form-control' type="text" name="academic_facilitator"
                                   id="academic_facilitator"
                                   value="<?php echo $_REQUEST['academic_facilitator']; ?>"/>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_class_status; ?>: </label>
                        <div class="col-sm-8">
                            <select class='form-select' name='group_status' id='group_status' onchange='dosearch();'>
                                <option value='' selected=selected>Select</option>
                                <option value="0" <?php if (isset($_REQUEST['group_status']) && $_REQUEST['group_status'] == '0') echo "selected"; ?>>
                                    On-going
                                </option>
                                <option value="1" <?php if (isset($_REQUEST['group_status']) && $_REQUEST['group_status'] == 1) echo "selected"; ?>>
                                    Closed
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_learning_mode; ?>: </label>
                        <div class="col-sm-8">
                            <select class='form-select' name='group_mode' id='group_mode' onchange='dosearch();'>
                                <option value='' selected=selected>Select</option>
                                <option value="0" <?php if (isset($_REQUEST['group_mode']) && $_REQUEST['group_mode'] == '0') echo "selected"; ?>>
                                    Online
                                </option>
                                <option value="1" <?php if (isset($_REQUEST['group_mode']) && $_REQUEST['group_mode'] == 1) echo "selected"; ?>>
                                    Convert to Online
                                </option>
                                <option value="2" <?php if (isset($_REQUEST['group_mode']) && $_REQUEST['group_mode'] == 2) echo "selected"; ?>>
                                    Offline
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row" style="margin-top:15px;">
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_class_observation; ?>: </label>
                        <div class="col-sm-8">
                            <select class='form-select' name='class_observation' id='class_observation'
                                    onchange='dosearch();'>
                                <option value='' selected=selected>Select</option>
                                <option value="1" <?php if (isset($_REQUEST['class_observation']) && $_REQUEST['class_observation'] == 1) echo "selected"; ?>>
                                    No
                                </option>
                                <option value="0" <?php if (isset($_REQUEST['class_observation']) && $_REQUEST['class_observation'] == '0') echo "selected"; ?>>
                                    Yes
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="row">
                        <label for="" class="col-sm-4 col-form-label"><?php echo $title_class_name; ?>: </label>
                        <div class="col-sm-8">
                            <input class='form-input form-control' type="text" name="group_name"
                                   value="<?php echo $_REQUEST['group_name'] ?>"/>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <input class="form-btn-link-add " type="submit" value="<?php echo $title_search; ?>"/>
                </div>
                <div class="col-sm-3">
                    <?
                    $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
                    $actual_link = str_replace("group_showlist.php", "export_excel_group_showlist.php", $actual_link);
                    $actual_link = $actual_link . "&excel=1";
                    $actual_link = str_replace("export_excel_group_showlist.php&excel=1", "export_excel_group_showlist.php?excel=1", $actual_link);
                    ?>
                    <a target="_blank" class="btn-link-add" href='<?php echo $actual_link; ?>'
                       title='<?php echo $tile_escot_export_excel; ?>'><?php echo $tile_escot_export_excel; ?></a>
                    <br/>
                    <br/>
                </div>
            </div>

        </form>
        <br/>
        <br/>
        <table class='sortable table table-striped' id='id'>
            <thead>
            <tr>
                <th><?php echo $title_no; ?> </th>
                <th><?php echo $title_class_name; ?> </th>
                <th><?php echo $title_level; ?></th>
                <th><?php echo $title_campus; ?></th>
                <th><?php echo $title_teacher; ?></th>
                <th><?php echo $title_academic_facilitator; ?></th>
                <th><?php echo $title_start_date; ?></th>
                <th><?php echo $title_expected_end_date; ?></th>
                <th><?php echo $title_class_status; ?></th>
                <th><?php echo $title_action; ?></th>
            </tr>
            </thead>
            <tbody>
            <form action="group_showlist.php" method="POST">
                <?php

                $sql            = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
                $dataCampusList = $database->excute_query_return_array_list($sql);
                $aryCampus      = array();
                foreach ($dataCampusList as $iCampus) {
                    $aryCampus[$iCampus->id] = $iCampus->campus_name;
                }

                $stt = 0;
                for ($i = 0, $n = count($ds); $i < $n; $i++) {
                    $obj         = &$ds[$i];
                    $lístTeacher = $database->excute_query_return_array_list("SELECT * FROM fu_user u inner join fu_group_teacher g on u.user_login=g.teacher_login WHERE g.groupid = '$obj->id'");

                    ?>
                    <tr>
                        <td class="center"><?php echo ++$stt; ?></td>
                        <td>
                            <a href="group_add.php?id=<?php echo $obj->id; ?>&action_class=edit"><?php echo htmlspecialchars($obj->group_name) ?></a>
                            <input type="hidden" name="list_group_id[]" value="<?php echo $obj->id; ?>"/>
                        </td>
                        <td> <?php echo htmlspecialchars($obj->psubject_name) ?></td>
                        <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
                        <td>
                            <?
                            for ($j = 0; $j < count($lístTeacher); $j++) {
                                $teacher                           = &$lístTeacher[$j];
                                $group_end_date                    = common::ConvertDateXuoi($obj->group_end_date);
                                $current_date                      = date("Y-m-d");
                                $current_date_add_30               = date('Y-m-d', strtotime($current_date . ' + 30 days'));
                                $group_end_dateTimestamp           = strtotime($group_end_date);
                                $current_date_add_30_dateTimestamp = strtotime($current_date_add_30);

                                echo $teacher->user_login . " (" . $teacher->user_surname . ' ' . $teacher->user_middlename . ' ' . $teacher->user_givenname . ")";
//                                if (!empty($group_end_date) && $group_end_dateTimestamp < $current_date_add_30_dateTimestamp) {
//                                    $sql             = "SELECT * FROM `observation_teacher` where group_id = '$obj->id' and teacher_login ='$teacher->user_login' ";
//                                    $observationInfo = $database->excute_query_return_record($sql);
//                                    if (empty($observationInfo)) {
//                                        ?>
<!--                                        <img src="notiTeacher.png" width="20" height="20" style="margin-left: 10px"/>-->
<!--                                    --><?// }
//                                }
                                echo "<br/>";
                            }
                            ?>
                        </td>
                        <td> <?php echo $obj->academic_facilitator_email . " (" . $obj->academic_facilitator . ")"; ?></td>
                        <td style="text-align: center"><?php echo $obj->group_start_date; ?></td>
                        <td style="text-align: center"><?php echo $obj->group_end_date; ?>
                            <?
                            $group_end_date          = common::ConvertDateXuoi($obj->group_end_date);
                            $current_date            = date("Y-m-d");
                            $group_end_dateTimestamp = strtotime($group_end_date);
                            $current_dateTimestamp   = strtotime($current_date);
                            if (!empty($group_end_date) && $group_end_dateTimestamp < $current_dateTimestamp && $obj->group_status == 0) {
                                ?>
                                <img src="icon_warning.png" width="20" height="20" style="margin-left: 10px"/>
                            <? } ?>
                        </td>
                        <td style="text-align: center"><?php
                            echo $obj->group_status == 0 ? "On-going" : "Closed";
                            echo "</br>";
                            if ($obj->group_mode == 0) {
                                echo "Online";
                            } else if ($obj->group_mode == 1) {
                                echo "Convert to Online";
                            } else if ($obj->group_mode == 2) {
                                echo "Offline";
                            }
                            ?></td>
                        <td style="text-align: center">
                            <?php
                            if (checkPermission("group_add")) {
                                ?>
                                <a href="group_add.php?id=<?php echo $obj->id ?>&action_class=edit"><?php echo $title_edit; ?></a>
                                <?php
                            }
                            if (checkPermission("group_delete")) {
                                ?>
                                |||
                                <a href="javascript:dodelete(<?php echo $obj->id ?>)"><?php echo $title_delete; ?> </a>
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
echo $objpagenav->writePagesLinks("group_showlist.php?search_value=$search_value");
echo " (" . _("Total") . " " . $total_number . " " . _("Record") . ")";
print_footer();
?>