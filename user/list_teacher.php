<?php
include_once "user.processor.php";
$database   = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut        = getAuthorised();
$menu_array = array("../index.php", "list_teacher.php");
print_header(array($title_scots, $title_teacher_list_menu, $title_list), 'sortable', $aut[1]);
checkPermissionAndExit("user_view");
user_list::pageloadTeacher(2);
$search_value = $_REQUEST['search_value'];
?>
<style>
    .read-more-state {
        display: none;
    }

    .li-teacher {
        margin-bottom: 1px !important;
    }

    .read-more-target {
        opacity: 0;
        max-height: 0;
        font-size: 0;
        transition: .25s ease;
    }

    .read-more-wrap {
        margin-bottom: 0px !important;
    }

    .read-more-state:checked ~ .read-more-wrap .read-more-target {
        opacity: 1;
        font-size: inherit;
        max-height: 999em;
    }

    .read-more-state ~ .read-more-trigger:before {
        content: 'Show more';
    }

    .read-more-state:checked ~ .read-more-trigger:before {
        content: 'Show less';
    }

    .read-more-trigger {
        cursor: pointer;
        display: inline-block;
        padding: 0 .5em;
        color: #666;
        font-size: .9em;
        line-height: 2;
        border: 1px solid #ddd;
        border-radius: .25em;
    }

    .zoom-mage {
        transition: transform .2s; /* Animation */
        width: 40px;
        height: 40px;
        margin: 0 auto;
    }

    .zoom-mage:hover {
        transform: scale(4); /* (150% zoom - Note: if the zoom is too large, it will go outside of the viewport) */
    }

    .fomat-td {
        height: 50px;
        /*display: block;*/
        white-space: nowrap;
        border-width: 1px !important;
        border-color: inherit;
        border-style: solid;
        border-bottom: 1px solid #c7d5d4;
    }

    .headcol1 {
        /*position: absolute;*/
        /*width: 50px;*/
        /*left: 0;*/
        /*top: auto;*/
        /*border-top-width: 1px;*/
        /*margin-top: -1px;*/
    }

    .headcol2 {
        /*position: absolute;*/
        /*width: 230px;*/
        /*left: 50px;*/
        /*top: auto;*/
        /*border-top-width: 1px;*/
        /*margin-top: -1px;*/
    }

    .headcol3 {
        /*position: absolute;*/
        /*width: 250px;*/
        /*left: 280px;*/
        /*top: auto;*/
        /*border-top-width: 1px;*/
        /*margin-top: -1px;*/
    }

    .wrapper-table {
        overflow-x: scroll;
        /*margin-left: 530px;*/
        overflow-y: visible;
        padding: 0;
    }
</style>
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
        <h2 class="title-primary"><?php echo $title_user_teacher_profile; ?></h2>
    </div>
    <?php
    echo " <p>Total " . " <font color='red'>" . $total_number . "</font> " . " record.</p>";
    if (checkPermission("user_add")) { ?>
        <a href='add_staff.php' class="btn-link-add"
           title='<?php echo $title_user_teacher_add; ?>'><?php echo $title_user_teacher_add; ?></a><br/>
    <?php } ?>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script>
        $(document).ready(function () {
            $("#teacher").autocomplete({
                source: '../group/searchTeacherLogin.php',
                select: function (event, ui) {
                    document.getElementById("teacher").value = ui.item.id;
                }
            });
        });
    </script>
    <script>
        function deActiveUser(user_login, is_delete) {
            if (!confirm('Bạn có chắc chắn thực thiện thao tác này không?')) {
                return false;
            }
            if (window.XMLHttpRequest) {// code for IE7+, Firefox, Chrome, Opera, Safari
                xmlhttp = new XMLHttpRequest();
            } else {// code for IE6, IE5
                xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
            }
            xmlhttp.onreadystatechange = function () {
                if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                    alert("Đã cập nhật thành công");
                    location.reload();
                }
            }
            xmlhttp.open("GET", "deactive.php?user_login=" + user_login + "&is_delete=" + is_delete, true);
            xmlhttp.send();
        }
    </script>
    <form method='get' action='list_teacher.php' style="width: 95%">
        <div class="mt-5 mb-3 row">
            <?
            $userLogin            = $_SESSION['UserName'];
            $aryCampusIDUserLogin = array();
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
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_working_location; ?>: </label>
                    <div class="col-sm-8">
                        <?
                        echo "<select class='form-select' name='campus_id'  id='campus_id' onchange='this.form.submit();'><option value='' selected=selected>Select</option>";
                        foreach ($dataCampusOfUser as $key => $campusOfUser) {
                            array_push($aryCampusIDUserLogin, $campusOfUser->id);
                            echo "<option value='" . $campusOfUser->id . "' " . ($_REQUEST['campus_id'] == $campusOfUser->id ? "selected=selected" : "") . ">" . $campusOfUser->campus_name . "</option>";
                        }
                        echo "</select>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_campus_in_charge; ?>: </label>
                    <div class="col-sm-8">
                        <?
                        echo "<select class='form-select' name='campus_in_charge'  id='campus_in_charge' onchange='this.form.submit();'><option value='' selected=selected>Select</option>";
                        foreach ($dataCampusOfUser as $key => $campusOfUser) {
                            echo "<option value='" . $campusOfUser->id . "' " . ($_REQUEST['campus_in_charge'] == $campusOfUser->id ? "selected=selected" : "") . ">" . $campusOfUser->campus_name . "</option>";
                        }
                        echo "</select>";
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_type_of_teaching_contract; ?>
                        : </label>
                    <div class="col-sm-8">
                        <?php
                        baseHTMLcontrol::genDropDownList("type_of_teaching_contract", $_REQUEST['type_of_teaching_contract'], $type_of_teaching_contract_list, "name", "value", "onchange='this.form.submit();'", " class='form-select'", 1); ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_nationality; ?>: </label>
                    <div class="col-sm-8">
                        <?php
                        baseHTMLcontrol::genDropDownList("nationality", $_REQUEST['nationality'], $nationality_list, "name", "value", "onchange='this.form.submit();'", " class='form-select'", 1); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5 mb-3 row">
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_status; ?>: </label>
                    <div class="col-sm-8">
                        <select class="form-select" name="is_delete" id="is_delete" onchange="this.form.submit();">
                            <option value="" <?php echo $_REQUEST['is_delete'] == "" ? "selected=selected" : "" ?>><?php echo _("Select"); ?></option>
                            <option value="0" <?php echo $_REQUEST['is_delete'] == "0" ? "selected=selected" : "" ?>>
                                Activated
                            </option>
                            <option value="1" <?php echo $_REQUEST['is_delete'] == "1" ? "selected=selected" : "" ?>>
                                Deactivated
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_qegree_qualification; ?>
                        : </label>
                    <div class="col-sm-8">
                        <select class="form-select" name="qegree_qualification" id="qegree_qualification"
                                onchange="this.form.submit();">
                            <option value="" <?php echo $_REQUEST['qegree_qualification'] == "" ? "selected=selected" : "" ?>><?php echo _("Select"); ?></option>
                            <option value="HS" <?php echo $_REQUEST['qegree_qualification'] == "HS" ? "selected=selected" : "" ?>>
                                <? echo $title_user_qegree_qualification_Highschool; ?>
                            </option>
                            <option value="BD" <?php echo $_REQUEST['qegree_qualification'] == "BD" ? "selected=selected" : "" ?>>
                                <? echo $title_user_qegree_qualification_Bachelor_degree; ?>
                            </option>
                            <option value="MD" <?php echo $_REQUEST['qegree_qualification'] == "MD" ? "selected=selected" : "" ?>>
                                <? echo $title_user_qegree_qualification_Master_degree; ?>
                            </option>
                            <option value="TC" <?php echo $_REQUEST['qegree_qualification'] == "TC" ? "selected=selected" : "" ?>>
                                <? echo $title_user_qegree_qualification_Teaching_certificate; ?>
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_teaching_apability; ?>
                        : </label>
                    <div class="col-sm-8">
                        <select class="form-select" name="teaching_apability" id="teaching_apability"
                                onchange="this.form.submit();">
                            <option value="" <?php echo $_REQUEST['teaching_apability'] == "" ? "selected=selected" : "" ?>><?php echo _("Select"); ?></option>
                            <option value="Kindy" <?php echo $_REQUEST['teaching_apability'] == "Kindy" ? "selected=selected" : "" ?>>
                                Kindy
                            </option>
                            <option value="Kids" <?php echo $_REQUEST['teaching_apability'] == "Kids" ? "selected=selected" : "" ?>>
                                Kids
                            </option>
                            <option value="Teens" <?php echo $_REQUEST['teaching_apability'] == "Teens" ? "selected=selected" : "" ?>>
                                Teens/Academic
                            </option>
                            <option value="IELTS" <?php echo $_REQUEST['teaching_apability'] == "IELTS" ? "selected=selected" : "" ?>>
                                IELTS
                            </option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_available_teaching_days; ?>
                        : </label>
                    <div class="col-sm-8">
                        <select class="form-select" name="available_teaching_days" id="available_teaching_days"
                                onchange="this.form.submit();">
                            <option value="" <?php echo $_REQUEST['available_teaching_days'] == "" ? "selected=selected" : "" ?>><?php echo _("Select"); ?></option>
                            <option value="Monday" <?php echo $_REQUEST['available_teaching_days'] == "Monday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Monday; ?>
                            </option>
                            <option value="Tuesday" <?php echo $_REQUEST['available_teaching_days'] == "Tuesday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Tuesday; ?>
                            </option>
                            <option value="Wednesday" <?php echo $_REQUEST['available_teaching_days'] == "Wednesday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Wednesday; ?>
                            </option>
                            <option value="Thursday" <?php echo $_REQUEST['available_teaching_days'] == "Thursday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Thursday; ?>
                            </option>
                            <option value="Friday" <?php echo $_REQUEST['available_teaching_days'] == "Friday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Friday; ?>
                            </option>
                            <option value="Saturday" <?php echo $_REQUEST['available_teaching_days'] == "Saturday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Saturday; ?>
                            </option>
                            <option value="Sunday" <?php echo $_REQUEST['available_teaching_days'] == "Sunday" ? "selected=selected" : "" ?>>
                                <?php echo $tille_day_name_Sunday; ?>
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5 mb-3 row">

            <div class="col-sm-3">
                <div class="row">
                    <label for="" class="col-sm-4 col-form-label"><?php echo $title_user_teacher; ?>: </label>
                    <div class="col-sm-8">
                        <input class='form-control' type="text" name="teacher" id="teacher"
                               value="<?php echo $_REQUEST['teacher']; ?>"/>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <input class="form-btn-link-add" type="submit" value="<?php echo $title_search; ?>"/>
                <?
                $parramExport = "export=1&campus_id=" . $_REQUEST['campus_id'] . "&campus_in_charge=" . $_REQUEST['campus_in_charge'] . "&type_of_teaching_contract=" . $_REQUEST['type_of_teaching_contract'] . "&nationality=" . $_REQUEST['nationality'] . "&is_delete=" . $_REQUEST['is_delete'] . "&qegree_qualification=" . $_REQUEST['qegree_qualification'] . "&teaching_apability=" . $_REQUEST['teaching_apability'] . "&available_teaching_days=" . $_REQUEST['available_teaching_days'] . "&teacher=" . $_REQUEST['teacher'] . "";
                ?>
                <a href="export_teacher.php?<?php echo $parramExport; ?>"
                   title='<?php echo $title_export_excel; ?>'><?php echo $title_export_excel; ?></a>
            </div>
        </div>
    </form>
    </br>
    </br>
    <div class="wrapper-table" style="height: auto; overflow: scroll;">
        <table style="width: 100%" class='table table-striped' id='id'>
            <thead>
            <tr>
                <th class="headcol11" rowspan="2" style="vertical-align: middle;"><?php echo $title_syllabus_no; ?></th>
                <th class="headcol22" rowspan="2"
                    style="vertical-align: middle;"><?php echo $title_user_working_location; ?></th>
                <th class="headcol32" rowspan="2"
                    style="vertical-align: middle;"><?php echo $title_user_teacher_name; ?></th>
                <th rowspan="2" style="vertical-align: middle;"><?php echo $title_user_avatar; ?></th>
                <th rowspan="2" style="vertical-align: middle;"><?php echo $title_user_teaching_apability; ?></th>
                <th rowspan="2" style="vertical-align: middle;"><?php echo $title_user_qegree_qualification; ?></th>
                <th colspan="3"><?php echo $title_user_contract_infomation; ?></th>
                <th colspan="5"><?php echo $title_user_basic_info; ?></th>
            </tr>
            <tr>
                <th><?php echo $title_user_type_of_contract; ?></th>
                <th><?php echo $title_user_start_of_work; ?></th>
                <th><?php echo $title_user_campus_in_charge; ?></th>
                <th><?php echo $title_user_gender; ?></th>
                <th><?php echo $title_user_user_DOB; ?></th>
                <th><?php echo $title_user_nationality; ?></th>
                <th><?php echo $title_user_email; ?></th>
                <th><?php echo $title_user_phone; ?></th>
            </tr>
            </thead>
            <tbody>
            <?php

            $sql            = "SELECT * FROM fu_campus where is_deleted < 1 order by id asc";
            $dataListCampus = $database->excute_query_return_array_list($sql);
            $aryCampus      = array();
            foreach ($dataListCampus as $campus) {
                $aryCampus[$campus->id] = $campus->campus_name;
            }


            for ($i = 0, $n = count($ds); $i < $n; $i++) {
                $obj = &$ds[$i];
                $stt = ((($_REQUEST['user_pageno'] > 0 ? $_REQUEST['user_pageno'] : 1) - 1) * 30) + ($i + 1);
                ?>
                <tr <?php if ($obj->is_delete == 1) {
                    echo " style = 'color:red'";
                } ?>>
                    <td class="headcol1 fomat-td"><?php echo($stt); ?></td>
                    <td class="headcol2 fomat-td" style="width: 200px">
                        <input type="checkbox" class="read-more-state" id="post-<?php echo($i + 1); ?>"/>
                        <ul class="read-more-wrap">
                            <?php
                            $campusList = implode(",", $aryCampusIDUserLogin);
                            if ($checkPermissionConnectAllData) {
                                $sql                 = "SELECT * FROM fu_user_campus where user_login='" . $obj->user_login . "' ";
                                $dataCampusOfTeacher = $database->excute_query_return_array_list($sql);
                            } else {
                                $sql                 = "SELECT * FROM fu_user_campus where user_login='" . $obj->user_login . "' and campus_id IN ($campusList)";
                                $dataCampusOfTeacher = $database->excute_query_return_array_list($sql);
                            }

                            $aryDataCampus     = array();
                            $aryDataCampusSort = array();
                            $currentCampus     = $_REQUEST['campus_id'];
                            foreach ($dataCampusOfTeacher as $key => $campusOfTeacher) {
                                array_push($aryDataCampus, $campusOfTeacher->campus_id);
                            }

                            array_unshift($aryDataCampus, current(array_splice($aryDataCampus, array_search($currentCampus, $aryDataCampus), 1)));
                            foreach ($aryDataCampus as $key => $objDataCampusSort) {
                                ?>
                                <li class="li-teacher <? echo $key > 5 ? "read-more-target" : ""; ?>"><? echo $aryCampus[$objDataCampusSort]; ?></li>
                                <?
                            }
                            ?>
                        </ul>
                        <? if (count($dataCampusOfTeacher) > 5) { ?>
                            <label for="post-<?php echo($i + 1); ?>" class="read-more-trigger"></label>
                        <? } ?>
                    </td>
                    <td class="headcol3 fomat-td"><?php echo htmlspecialchars($obj->user_surname) . " " . htmlspecialchars($obj->user_middlename) . htmlspecialchars($obj->user_givenname); ?></td>
                    <td class="fomat-td">
                        <?php if (!empty($obj->user_image)) { ?>
                        <img src='<?php echo $obj->user_image; ?>' class='zoom-mage'/></td>
                    <? } ?>
                    <td class="fomat-td"><?php echo $obj->teaching_apability ?></td>
                    <td class="fomat-td" width="130px"><?php
                        $aryqegree_qualification = explode(",", $obj->qegree_qualification);
                        foreach ($aryqegree_qualification as $qegree_qualification) {
                            echo $aryDegreeValue[$qegree_qualification] . "<br/>";
                        }
                        ?></td>
                    <td class="fomat-td"><?php echo $type_of_teaching_contract_Value[$obj->type_of_teaching_contract] ?></td>
                    <td class="fomat-td"><?php echo $obj->start_of_work ?></td>
                    <td class="fomat-td"><?php echo $aryCampus[$obj->campus_in_charge] ?></td>
                    <td class="fomat-td"><?php echo $genderValue[$obj->gender == 1]; ?></td>
                    <td class="fomat-td"><?php echo common::ConvertDateNguoc($obj->user_DOB); ?></td>
                    <td class="fomat-td"><?php echo $nationality_Value[$obj->nationality] ?></td>
                    <td class="fomat-td"><?php echo $obj->user_email ?></td>
                    <td class="fomat-td"><?php echo $obj->user_telephone ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
    <div>
        <?php
        echo $objpagenav->writePagesLinks("list_teacher.php?user_level=$user_level&search_value=$search_value");
        echo " (" . "total" . " " . $total_number . " " . "records" . ")";
        ?>
    </div>
</center>
<?php
unset($res);
print_footer();
?>
