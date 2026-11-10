<?php
include "observation.processor.php";
$menu_array = array("../index.php", "observation_showlist.php");
$aut = getAuthorised();
$checkRoleTLQM = false;
if (isset($aut[1])) {
    $userLoginTLQM = mysql_real_escape_string($aut[1]);
    $sql = "SELECT COUNT(*) FROM dra_t1_user_role WHERE user_login = '$userLoginTLQM' AND LOWER(role_alias) = 'tlqm'";
    $checkRoleTLQM = $database->excute_query_get_one_result($sql) > 0;
}
print_header(array($title_scots, $title_observation, $title_list), 'sortable', $aut[1]);
$title_dashboard_report = 'Dashboard Report';
$title_dashboard_report_detail='Dashboard Report Detail';
checkPermissionAndExit("group_view_list");
$query = "update  observation_teacher set teacher_feedback_status = 1,status_reason = 'expired',sent_end_date = DATE_ADD(sent_start_date, INTERVAL 3 DAY ) WHERE teacher_feedback_status = 3 AND DATE_ADD(sent_start_date, INTERVAL 2 DAY ) < CURDATE() AND (is_delete = 0 OR is_delete IS NULL) AND status = 1";
$database->excute_non_query($query);
observation_list::pageload();
 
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
    });

    $(document).ready(function () {
        $("#observer_login").autocomplete({
            source: 'observationSearchStaffLogin.php',
            select: function (event, ui) {
                document.getElementById("observer_login").value = ui.item.id;
            }
        });
    });
    $(function () {
        $("#from_date").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2010:2050"
        });
    });

    $(function () {
        $("#to_date").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2010:2050"
        });


    });
    $(function () {
        $("#from_date_sent").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2010:2050"
        });
    });
    $(function () {
        $("#to_date_sent").datepicker({
            dateFormat: "dd/mm/yy",
            changeMonth: true,
            changeYear: true, yearRange: "2010:2050"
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
        if (confirm("<?php echo _("Bạn có chắc muốn xóa bản ghi này?"); ?>")) {
            window.location.href = 'observation_showlist.php?action=dodelete&id=' + encodeURIComponent(id);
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
        <h2 class="title-primary" style="font-size: 20px"><?php echo $title_observation_manage; ?></h2>
        <h5 class="title-noti" style="font-size: 13px !important;"><?php echo $title_observation_warning; ?></h5>
    </div>
    <?php
    $link_add = 'add_teacher_observation_new_2025.php';
    if (date('Y-m-d') >= '2026-07-01') {
        $link_add = 'add_teacher_observation_ck_phonic_new_2025.php';
    }
    echo _("Total ") . " <font color='red'>" . $total_number . "</font> " . _("record");

//    if (isset($_REQUEST['type_report']) && $_REQUEST['type_report'] == 'phonic') {
//        $link_add = 'add_teacher_observation_ck_phonic_new_2025.php';
//    }
    ?>
    <p class="mt-3">
        <?php if (checkPermission("group_add") || checkPermission('add_observation')) { ?>
            <a class="btn-link-add" href='<?php echo $link_add; ?>'
               title='<?php echo $title_observation_add; ?>'><?php echo $title_observation_add; ?></a>
        <?php } ?>

    </p>
    <form method='get' name="group_filter" action='observation_showlist.php' style="width: 95%">
        <?php
        $userLogin = $_SESSION['UserName'];
        if ($checkPermissionConnectAllData) {
            $sql = "SELECT a.id, a.campus_name FROM fu_campus a where a.is_deleted < 1 ";
            $dataCampusOfUser = $database->excute_query_return_array_list($sql);
        } else {
            $sql = "SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin' and a.is_deleted < 1 ";
            $dataCampusOfUser = $database->excute_query_return_array_list($sql);
        }

        $campusList = implode(",", $_SESSION['campus_code']);
        if ($checkPermissionConnectAllData) {
            $sql = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=1 order by user_login asc";
            $staffList = $database->excute_query_return_array_list($sql);
        } else {
            $sql = "select user_surname,user_middlename,user_givenname,user_login from fu_user where  user_level=1  and user_login in (SELECT b.user_login FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.campus_id IN ($campusList)) order by user_login asc";
            $staffList = $database->excute_query_return_array_list($sql);
        }

        ?>
        <div class="mt-5 mb-3 row">
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label">Type Report:</label>

                    <div class="col-sm-8">
                        <?
                        echo "<select class='form-select' name='type_report'  id='type_report' onchange='dosearch();'>";
                        echo "<option value='default'>Other Observation Report</option>";
                        echo "<option value='phonic' " . (($_REQUEST['type_report'] == 'phonic' || $_REQUEST['type_report'] == '') ? "selected='selected'" : "") . ">CK Observation Report</option>";
                        echo "</select>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label">Vùng:</label>

                    <div class="col-sm-8">
                        <?
                        echo "<select class='form-select' name='region_id'  id='region_id' onchange='dosearch();'><option value='0' selected=selected >Select</option>";
                        foreach ($region_list as $key => $val) {
                            echo "<option value='" . $val->id . "' " . ($_REQUEST['region_id'] == $val->id ? "selected=selected" : "") . ">" . $val->region_name . "</option>";
                        }
                        echo "</select>";
                        ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5 mb-3 row">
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
                    <?
                    $userLogin = $_SESSION['UserName'];
                    if ($checkPermissionConnectAllData) {
                        $sql = "SELECT * FROM fu_group";
                        $dataGroup = $database->excute_query_return_array_list($sql);
                    } else {
                        $sql = "SELECT * FROM fu_group where campus_id in (SELECT a.id, a.campus_name FROM fu_campus a, fu_user_campus b where a.id = b.campus_id and b.user_login='$userLogin')";
                        $dataGroup = $database->excute_query_return_array_list($sql);
                    }
                    ?>
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_class_name; ?>: </label>
                    <div class="col-sm-8">
                        <?php
                        echo "<select class='form-select' name='group_id' id='group_id' onchange='dosearch();'>
                            <option value='' selected=selected >Select</option>";
                        foreach ($dataGroup as $key => $objGroup) {
                            echo "<option value='" . $objGroup->id . "' " . ($_REQUEST['group_id'] == $objGroup->id ? "selected=selected" : "") . ">" . $objGroup->group_name . "</option>";
                        }
                        echo "</select>";
                        ?>
                    </div>
                </div>
            </div>

            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_observation_ranking; ?>
                        : </label>
                    <div class="col-sm-8">
                        <select class='form-select' name='ranking' id='ranking' onchange='dosearch();'>
                            <option value='' selected=selected>Select</option>
                            <option value="1" <?php if (isset($_REQUEST['ranking']) && $_REQUEST['ranking'] == '1') echo "selected"; ?>>
                                1 star
                            </option>
                            <option value="2" <?php if (isset($_REQUEST['ranking']) && $_REQUEST['ranking'] == '2') echo "selected"; ?>>
                                2 star
                            </option>
                            <option value="3" <?php if (isset($_REQUEST['ranking']) && $_REQUEST['ranking'] == '3') echo "selected"; ?>>
                                3 star
                            </option>
                            <option value="4" <?php if (isset($_REQUEST['ranking']) && $_REQUEST['ranking'] == '4') echo "selected"; ?>>
                                4 star
                            </option>
                            <option value="5" <?php if (isset($_REQUEST['ranking']) && $_REQUEST['ranking'] == '5') echo "selected"; ?>>
                                5 star
                            </option>

                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-2 col-form-label"><?php echo $title_teacher; ?>: </label>
                    <div class="col-sm-7">
                        <input class='form-control' type="text" name="teacher" id="teacher"
                               value="<?php echo $_REQUEST['teacher']; ?>"/>
                    </div>
                    <div class="col-sm-3">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 mb-3 row">
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_from_date; ?> : </label>
                    <div class="col-sm-8">
                        <input class='form-control' type="text" name="from_date" id="from_date"
                               value="<?php echo $_REQUEST['from_date']; ?>"/>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_to_date; ?>: </label>
                    <div class="col-sm-8">
                        <input class='form-control' type="text" name="to_date" id="to_date"
                               value="<?php echo $_REQUEST['to_date']; ?>"/>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_observer; ?>: </label>
                    <div class="col-sm-8">
                        <input class='form-control' type="text" name="observer_login" id="observer_login"
                               value="<?php echo $_REQUEST['observer_login']; ?>"/>
                    </div>
                </div>
            </div>

<!--            <div class="col-sm-3">-->
<!--                <input type="text" id="date_range" class="form-control" name="time_send"/>-->
<!--            </div>-->
        </div>
        <div class="mt-5 mb-3 row">
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_report_status; ?>: </label>
                    <div class="col-sm-8">
                        <select class='form-select' name='status' id='status' onchange='dosearch();'>
                            <option value='' selected=selected>Select</option>
                            <option value="1" <?php if (isset($_REQUEST['status']) && $_REQUEST['status'] == '1') echo "selected"; ?>>
                                Sent
                            </option>
                            <option value="0" <?php if (isset($_REQUEST['status']) && $_REQUEST['status'] == '0') echo "selected"; ?>>
                                Save as draft
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo 'From Date Sent'; ?> : </label>
                    <div class="col-sm-8">
                        <input class='form-control' type="text" name="from_date_sent" id="from_date_sent"
                               value="<?php echo $_REQUEST['from_date_sent']; ?>"/>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo 'To Date Sent'; ?>: </label>
                    <div class="col-sm-8">
                        <input class='form-control' type="text" name="to_date_sent" id="to_date_sent"
                               value="<?php echo $_REQUEST['to_date_sent']; ?>"/>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <div class="col-sm-3">
                        <input class="form-btn-link-add " type="submit" value="<?php echo $title_search; ?>"/>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-3">
            <?
            $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
            $actual_link = str_replace("observation_showlist.php", "export_excel_observation_showlist.php", $actual_link);
            $actual_link = $actual_link . "&excel=1";
            $actual_link = str_replace("export_excel_observation_showlist.php&excel=1", "export_excel_observation_showlist.php?excel=1", $actual_link);
            ?>
            <a class="btn-link-add" href='<?php echo $actual_link; ?>'
               title='<?php echo _("Export Teacher Quality Report"); ?>'><?php echo "Export Teacher Quality Report"; ?> </a>

            <a class="btn-link-add" href='report.php?campus_id=<?php echo $_REQUEST['campus_id']; ?>'
               title='<?php echo _("Report Teacher Quality Report"); ?>'><?php echo $title_observation_export; ?></a>
            <a class="btn-link-add" href='report_new.php?campus_id=<?php echo $_REQUEST['campus_id']; ?>'
               title='<?php echo _("dashboard report "); ?>'><?php echo $title_dashboard_report; ?></a>
            <a class="btn-link-add" href='report_detail.php?campus_id=<?php echo $_REQUEST['campus_id']; ?>'
               title='<?php echo _("dashboard report "); ?>'><?php echo $title_dashboard_report_detail; ?></a>
            <?php if ($checkRoleTLQM) { ?>
                <a class="btn-link-add" href='observation_show_delete.php'
                   title='<?php echo _("Deleted Observations"); ?>'><?php echo "Deleted Observations"; ?></a>
            <?php } ?>
        </p>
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
            <th><?php echo $title_teacher . ' Name'; ?></th>
            <th><?php echo $title_teacher . ' Role'; ?></th>
            <th><?php echo 'Onboard date'; ?></th>
            <th><?php echo $title_teacher . ' Email'; ?></th>
            <th><?php echo $title_teacher . ' Code'; ?></th>
            <th><?php echo $title_observer; ?></th>
            <th><?php echo 'Observer Role'; ?></th>
            <th><?php echo $title_observation_template; ?></th>
            <th><?php echo $title_class_name; ?> </th>
            <th><?php echo 'Level of class' ?> </th>
<!--            <th>--><?php //echo 'Region' ?><!-- </th>-->
            <th><?php echo $title_campus; ?></th>
            <th><?php echo $title_observation_date_observed; ?></th>
            <th><?php echo 'Month Observed'; ?></th>

            <!--                <th>--><?php //echo $title_observation_rating; ?><!--</th>-->
            <!-- <th>< ?php echo "RANKING"; ?></th> -->

            <th><?php echo $title_report_status; ?></th>
            <th><?php echo "Delete By"; ?></th>
            <th><?php echo "Approve Status"; ?></th>
            <th><?php echo "Restorer"; ?></th>
            <th><?php echo $title_action; ?></th>
            <th><?php echo $title_observation_actual_score; ?></th>
            <th><?php echo "RANKING"; ?></th>
            <th><?php echo "AVG RANKING"; ?></th>
            <?php if (isset($_REQUEST['type_report']) && $_REQUEST['type_report'] == 'phonic') { ?>
                <th><?php echo "Professionalism"; ?></th>
                <th><?php echo "Technology and Resources"; ?></th>
                <th><?php echo "Class Management"; ?></th>
                <th><?php echo "Teaching Methodology"; ?></th>
                <th><?php echo "Communication and Instructions"; ?></th>
                <th><?php echo "Elicitation Techniques"; ?></th>
                <th><?php echo "Feedback and Error correction"; ?></th>
                <th><?php echo "Student Engagement"; ?></th>
                <th><?php echo "Time Management "; ?></th>
                <th><?php echo "Lesson goal Achievement "; ?></th>
            <?php } else { ?>
<!--                <th>--><?php //echo "Lesson Objectives"; ?><!--</th>-->
<!--                <th>--><?php //echo "Lesson Sequence"; ?><!--</th>-->
<!--                <th>--><?php //echo "Activities"; ?><!--</th>-->
<!--                <th>--><?php //echo "Time Allocation"; ?><!--</th>-->
<!--                <th>--><?php //echo "Teaching Aids & Materials"; ?><!--</th>-->
                <th><?php echo "Professional Demeanor and Attitude"; ?></th>
                <th><?php echo "Class Preparation and Readiness"; ?></th>
                <th><?php echo "Language Proficiency"; ?></th>
                <th><?php echo "Lesson Aim Achievement"; ?></th>
                <th><?php echo "Class Management"; ?></th>
                <th><?php echo "Class Engagement"; ?></th>
                <th><?php echo "Time Management"; ?></th>
                <th><?php echo "Giving Instructions"; ?></th>
                <th><?php echo "Elicitation Techniques"; ?></th>
                <th><?php echo "Feedback and Error correction"; ?></th>
            <?php } ?>
        </tr>
        </thead>
        <tbody>
        <form action="observation_showlist.php" method="POST">
            <?php
            $type_of_teaching_contract_list = [
                    0 => '----',
                    1 => 'Full-time Foreign Teacher (Package 80h)',
                    2 => 'Full-time Foreign Teacher (Package 90h)',
                    3 => 'Full-time Foreign Teacher (Min 50h)',
                    4 => 'Part-time Foreign Teacher',
                    5 => 'Part-Time Viet Teacher Aca-IELTS',
                    6 => 'Full-Time Viet Teacher Aca-IELTS',
                    7 => 'Full-Time Grammar Teacher',
            ];
            $sql = "SELECT id, campus_name FROM fu_campus where is_deleted < 1";
            $dataCampusList = $database->excute_query_return_array_list($sql);
            $aryCampus = array();
            foreach ($dataCampusList as $iCampus) {
                $aryCampus[$iCampus->id] = $iCampus->campus_name;
            }

            $sql = "SELECT * FROM fu_user";
            $dataUserList = $database->excute_query_return_array_list($sql);
            $aryUser = array();
            $aryCode = array();
            foreach ($dataUserList as $iUser) {
                $aryUser[$iUser->user_login] = $iUser->user_surname . ' ' . $iUser->user_middlename . ' ' . $iUser->user_givenname;
                $aryCode[$iUser->user_login] = $iUser->ma_nguoi_dung;
            }

            $stt = 0;
            //                echo '<pre>';
            //                print_r($ds);
            //                echo '</pre>';
            //                die;
            for ($i = 0, $n = count($ds); $i < $n; $i++) {
                $obj = &$ds[$i];

                $link = "view_teacher_observation.php?id=" . $obj->id;
                $link_edit = "add_teacher_observation.php?id=" . $obj->id;
                if ($obj->version == 2) {
                    $link = "view_teacher_observation_new.php?id=" . $obj->id;
                    $link_edit = "add_teacher_observation_new.php?id=" . $obj->id;
                } elseif ($obj->version == 3) {
                    $link = "view_teacher_observation_new_2024.php?id=" . $obj->id;
                    $link_edit = "add_teacher_observation_new_2024.php?id=" . $obj->id;
                } elseif ($obj->version == 4) {
                    $link = "view_teacher_observation_new_2025.php?id=" . $obj->id;
                    $link_edit = "add_teacher_observation_new_2025.php?id=" . $obj->id;
                    if (isset($obj->type_report) && ($obj->type_report == 'phonic')) {
                        $link = "view_teacher_observation_new_2025.php?id=" . $obj->id."&report_type=phonic";
                        $link_edit = "add_teacher_observation_ck_phonic_new_2025.php?id=" . $obj->id;
                    }
                }
                ?>
                <tr>
                    <td class="center"><?php echo ++$stt; ?></td>
                    <td><?php echo $aryUser[$obj->teacher_login]; ?></td>
                    <td><?php echo $type_of_teaching_contract_list[$obj->teacher_role]; ?></td>
                    <td style="text-align: center"><?php echo $obj->onboard_date; ?></td>
                    <td><?php echo $obj->teacher_login; ?></td>
                    <td><?php echo $aryCode[$obj->teacher_login]; ?></td>
                    <td><?php echo $obj->observer_name; ?></td>
                    <td><?php echo $obj->observer_role; ?></td>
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
                        <?php


                        ?>
                        <a target="_blank"
                           class="link"
                           href="<?php echo $link ?>">
                            <?php echo $title_view; ?></a>
                    </td>
                    <td>
                        <a href="group_add.php?id=<?php echo $obj->group_id; ?>&action_class=edit"><?php echo htmlspecialchars($obj->group_name) ?></a>
                        <input type="hidden" name="list_group_id[]" value="<?php echo $obj->id; ?>"/>
                    </td>
                    <td><?php echo $obj->syllabus_name; ?></td>
<!--                    <td>--><?php //echo $obj->region_name; ?><!--</td>-->
                    <td> <?php echo $aryCampus[$obj->campus_id]; ?></td>
                    <td style="text-align: center"><?php echo $obj->date_observed; ?></td>
                    <?php
                    $monthYear = '';

                    if (!empty($obj->date_observed)) {
                        $date = DateTime::createFromFormat('d/m/Y H:i', $obj->date_observed);

                        if (!$date) {
                            $date = DateTime::createFromFormat('d/m/Y', $obj->date_observed);
                        }

                        if ($date) {
                            $monthYear = $date->format('m/Y');
                        }
                    }

                    ?>
                    <td style="text-align: center"><?php echo $monthYear; ?></td>


                    <td>
                        <?php echo($obj->status == 1 ? "Sent" : "Save as draft") ?><br>
                        <?php echo(!empty($obj->sent_start_date) && $obj->sent_start_date != '0000-00-00' ? date('d/m/Y', strtotime($obj->sent_start_date)) : '') ?>
                    </td>
                    <td>
                        <?php echo(!empty($obj->date_delete) && $obj->date_delete != '0000-00-00 00:00:00' ? date('d/m/Y H:i:s', strtotime($obj->date_delete)) : '') ?><br>
                        <?php echo $obj->user_delete; ?>
                    </td>
                    <td style="text-align: center">
                        <?php
                        if ($obj->teacher_feedback_status == 1) {
                            echo "Approve";
                        } elseif ($obj->teacher_feedback_status == 2) {
                            echo '<span style="color: red">Reject</span>';
                        } elseif ($obj->teacher_feedback_status == 3) {
                            echo '<span style="color: blue">Waiting</span>';
                        }
                        ?> 
                    </td> 
                    <td>
                        <?php echo $obj->user_restores; ?>
                    </td>

                    <td style="text-align: center">
                        <?php
                        if (checkPermission("group_add") && (empty($obj->teacher_feedback_status) || $obj->teacher_feedback_status == 2 || $obj->teacher_feedback_status == 3)) {
                            ?>
                            <a href="<?php echo $link_edit; ?>"><?php echo $title_edit; ?></a>
                            |||
                            <?php
                        }
                        if ($obj->teacher_feedback_status == 1) {
                            if (checkPermission("group_delete_abs_approve")) {
                                ?>
                                <a href="javascript:dodelete(<?php echo $obj->id ?>)"><?php echo $title_delete; ?> </a>
                                <?php
                            }
                        } else {
                            if (checkPermission("group_delete") && (empty($obj->teacher_feedback_status) || $obj->teacher_feedback_status == 2 || $obj->teacher_feedback_status == 3)) {
                                ?>
                                <a href="javascript:dodelete(<?php echo $obj->id ?>)"><?php echo $title_delete; ?> </a>
                                <?php
                            }
                        }

                        ?>
                    </td>
                    <td style="text-align: center"><?php echo $obj->actual_score . "/20" ?></td>
                    <td class="icon" style="text-align: center"><?php echo $obj->ranking . " "; ?>
                        <svg style="color:#d3b06c" class="svg-inline--fa fa-star fa-w-18" aria-hidden="true"
                             focusable="false" data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                    </td>
                    <td class="icon" style="text-align: center"><?php echo $obj->avg_ranking . " "; ?>
                        <svg style="color:#d3b06c" class="svg-inline--fa fa-star fa-w-18" aria-hidden="true"
                             focusable="false" data-prefix="fas"
                             data-icon="star" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512"
                             data-fa-i2svg="">
                            <path fill="currentColor"
                                  d="M259.3 17.8L194 150.2 47.9 171.5c-26.2 3.8-36.7 36.1-17.7 54.6l105.7 103-25 145.5c-4.5 26.3 23.2 46 46.4 33.7L288 439.6l130.7 68.7c23.2 12.2 50.9-7.4 46.4-33.7l-25-145.5 105.7-103c19-18.5 8.5-50.8-17.7-54.6L382 150.2 316.7 17.8c-11.7-23.6-45.6-23.9-57.4 0z"></path>
                        </svg>
                    </td>
                    <?php if (isset($_REQUEST['type_report']) && $_REQUEST['type_report'] == 'phonic') { ?>
                        <td style="text-align: center"><?php echo($obj->professional_demeanor_and_attitude) ?></td>
                        <td style="text-align: center"><?php echo($obj->technology_and_resources) ?></td>
                        <td style="text-align: center"><?php echo($obj->class_management) ?></td>
                        <td style="text-align: center"><?php echo($obj->teaching_methodology) ?></td>
                        <td style="text-align: center"><?php echo($obj->communication_and_instructions) ?></td>
                        <td style="text-align: center"><?php echo($obj->elicitation_techniques) ?></td>
                        <td style="text-align: center"><?php echo($obj->feedback_and_error_correction) ?></td>
                        <td style="text-align: center"><?php echo($obj->student_engagement) ?></td>
                        <td style="text-align: center"><?php echo($obj->time_management) ?></td>
                        <td style="text-align: center"><?php echo($obj->lesson_goal_achievement) ?></td>
                    <?php } else { ?>
<!--                        <td style="text-align: center">--><?php //echo($obj->lesson_objective) ?><!--</td>-->
<!--                        <td style="text-align: center">--><?php //echo($obj->lesson_sequence) ?><!--</td>-->
<!--                        <td style="text-align: center">--><?php //echo($obj->activitie) ?><!--</td>-->
<!--                        <td style="text-align: center">--><?php //echo($obj->time_allocation) ?><!--</td>-->
<!--                        <td style="text-align: center">--><?php //echo($obj->teaching_aids_material) ?><!--</td>-->
                        <td style="text-align: center"><?php echo($obj->professional_demeanor_and_attitude) ?></td>
                        <td style="text-align: center"><?php echo($obj->class_preparation_and_readiness) ?></td>
                        <td style="text-align: center"><?php echo($obj->language_proficiency) ?></td>
                        <td style="text-align: center"><?php echo($obj->lesson_aim_achievement) ?></td>
                        <td style="text-align: center"><?php echo($obj->class_management) ?></td>
                        <td style="text-align: center"><?php echo($obj->class_engagement) ?></td>
                        <td style="text-align: center"><?php echo($obj->time_management) ?></td>
                        <td style="text-align: center"><?php echo($obj->giving_instruction) ?></td>
                        <td style="text-align: center"><?php echo($obj->elicitation_techniques) ?></td>
                        <td style="text-align: center"><?php echo($obj->feedback_and_error_correction) ?></td>
                    <?php } ?>
                </tr>


                <?php
            }
            ?>
        </form>
        </tbody>
    </table>
</center>


<?php

echo $objpagenav->writePagesLinks("observation_showlist.php?search_value=$search_value");
echo " (" . _("Total") . " " . $total_number . " " . _("Record") . ")";
print_footer();
?>
