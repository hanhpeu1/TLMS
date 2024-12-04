<?php
include_once "user.processor.php";
$database   = new dbmodule($db_host, $db_login, $db_password, $db_database);
$aut        = getAuthorised();
checkPermissionAndExit("user_view");
user_list::pageloadTeacher(2);
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Danh_Sach_Giao_Vien.xls");
header('Content-type: text/html; charset=UTF-8');
$search_value = $_REQUEST['search_value'];
?>
<center>
    <div class="title-title">
        <h2 class="title-primary"><?php echo $title_user_teacher_profile; ?></h2>
    </div>
        <table border="1" style="width: 100%" class='table table-striped' id='id'>
            <thead>
            <tr>
                <th  rowspan="2" style="vertical-align: middle;"><?php echo $title_syllabus_no; ?></th>
                <th rowspan="2"
                    style="vertical-align: middle;"><?php echo $title_user_working_location; ?></th>
                <th  rowspan="2"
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
                    <td class=" "><?php echo($stt); ?></td>
                    <td class=" " style="width: 200px">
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
                    <td class=" "><?php echo htmlspecialchars($obj->user_surname) . " " . htmlspecialchars($obj->user_middlename) . htmlspecialchars($obj->user_givenname); ?></td>
                    <td class="">
                        <?php if (!empty($obj->user_image)) { ?>
                        <img src='https://tlms.scotsenglish.edu.vn/user/<?php echo $obj->user_image; ?>' width="30" height="30"/></td>
                    <? } ?>
                    <td class=""><?php echo $obj->teaching_apability ?></td>
                    <td class="" width="130px"><?php
                        $aryqegree_qualification = explode(",", $obj->qegree_qualification);
                        foreach ($aryqegree_qualification as $qegree_qualification) {
                            echo $aryDegreeValue[$qegree_qualification] . "<br/>";
                        }
                        ?></td>
                    <td class=""><?php echo $type_of_teaching_contract_Value[$obj->type_of_teaching_contract] ?></td>
                    <td class=""><?php echo $obj->start_of_work ?></td>
                    <td class=""><?php echo $aryCampus[$obj->campus_in_charge] ?></td>
                    <td class=""><?php echo $genderValue[$obj->gender == 1]; ?></td>
                    <td class=""><?php echo common::ConvertDateNguoc($obj->user_DOB); ?></td>
                    <td class=""><?php echo $nationality_Value[$obj->nationality] ?></td>
                    <td class=""><?php echo $obj->user_email ?></td>
                    <td class=""><?php echo $obj->user_telephone ?></td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
</center>
<?php
unset($res);
?>
