<?php

include "group.processor.php";
include "../includes/function_database.php";
$groupID         = mysql_real_escape_string(trim($_REQUEST['id']));
$require_teacher = mysql_real_escape_string(trim($_REQUEST['require_teacher']));
$now             = date('Y-m-d H:i:s');
group_edit::pageload();
$GroupName = $database->excute_query_get_one_result("SELECT group_name FROM fu_group  WHERE id = '$groupID'");
?>
<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<link type="text/css" rel="stylesheet" href="../core/scots.css"/>
<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet'
      integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin=anonymous'>
<script src='https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js'
        integrity='sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p'
        crossorigin='anonymous'></script>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js'
        integrity='sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF'
        crossorigin='anonymous'></script>
<style>
    table {
        table-layout: fixed;
        width: 100%;
    }

    td {
        border-width: 1px !important;
    }

    .col-stt {
        width: 50px;
        height: 70px !important;
        z-index: 9999;
    }

    .col-name {
        width: 200px;
        height: 70px !important;
        z-index: 9999;
    }

    .col-total {
        width: 100px;
        height: 70px !important;
        z-index: 9999;
        vertical-align: center;
    }

    .col-mail {
        width: 200px;
        height: 70px !important;
        z-index: 9999;
    }

    .col-grade {
        width: 130px;
        word-wrap: break-word;
    }

    .headcol1 {
        position: absolute;
        width: 50px;
        left: 0;
        top: auto;
        border-top-width: 1px;
        /*only relevant for first row*/
        margin-top: -1px;
        /*compensate for top border*/
    }

    .headcol2 {
        position: absolute;
        width: 230px;
        left: 50px;
        top: auto;
        border-top-width: 1px;
        /*only relevant for first row*/
        margin-top: -1px;
        /*compensate for top border*/
    }

    .headcol3 {
        position: absolute;
        width: 250px;
        left: 280px;
        top: auto;
        border-top-width: 1px;
        /*only relevant for first row*/
        margin-top: -1px;
        /*compensate for top border*/
    }

    .headcol4 {
        position: absolute;
        width: 530px;
        left: 0px;
        top: auto;
        border-top-width: 1px;
        /*only relevant for first row*/
        margin-top: -1px;
        /*compensate for top border*/
    }

    .wrapper-table {
        /* width: 500px; */
        overflow-x: scroll;
        margin-left: 530px;
        overflow-y: visible;
        padding: 0;
    }

    .cot-noi-bat {
        background: #C6A166 !important;
        font-weight: bold !important;
    }
</style>
<?php
//$db_host_moodle     = "103.176.179.248";
//$db_login_moodle    = "root";
//$db_password_moodle = "123@123a";

$db_host_moodle     = "103.176.147.156";
$db_login_moodle    = "lms_user";
$db_password_moodle = "ScotsenglishPwd#21";

$db_database_moodle = "lms_scot_db";
$database_moodle    = new dbmodule($db_host_moodle, $db_login_moodle, $db_password_moodle, $db_database_moodle);
$sql                = "select * from mdl_course where fullname = '$GroupName'";
$courseNameMoodle   = $database_moodle->excute_query_return_record($sql);
if (empty($courseNameMoodle)) {
    ?>
    <div id="member_list" style="height: 300">
        No result information on E-Scots Learning System
    </div>
    <?php
} else {
    $courseIdMoodle = $courseNameMoodle["id"];
    $sql            = "SELECT
	u.id,
	u.email,
	u.picture,
	u.firstname,
	u.lastname,
	u.firstnamephonetic,
	u.lastnamephonetic,
	u.middlename,
	u.alternatename,
	u.imagealt 
FROM
	mdl_user u
	JOIN (
	SELECT DISTINCT
		eu3_u.id 
	FROM
		mdl_user eu3_u
		JOIN mdl_user_enrolments ej3_ue ON ej3_ue.userid = eu3_u.id
		JOIN mdl_enrol ej3_e ON (
			ej3_e.id = ej3_ue.enrolid 
			AND ej3_e.courseid = '$courseIdMoodle' 
		) 
	WHERE
		1 = 1 
		AND ej3_ue.STATUS = '0' 
		AND ej3_e.STATUS = '0' 
		 
		AND eu3_u.deleted = 0 
	) je ON je.id = u.id
	            	JOIN (
	SELECT DISTINCT
	ra.userid 
FROM
	mdl_role_assignments ra 
WHERE
	ra.roleid = 5 
	AND ra.userid NOT IN (
	SELECT DISTINCT
		ra.userid 
	FROM
		mdl_role_assignments ra 
	WHERE
	ra.roleid != 5 
	)
	) rainner ON rainner.userid = u.id 
	AND u.deleted = 0 
ORDER BY
	u.lastname ASC,
	u.firstname ASC,
	u.idnumber,
	u.email 
 ";
    $dataUser       = $database_moodle->excute_query_return_array_list($sql);

    $sql           = "SELECT * FROM mdl_grade_items WHERE 1 = 1 and courseid='$courseIdMoodle' and itemtype!='course' ORDER BY sortorder asc";
    $dataItemGrade = $database_moodle->excute_query_return_array_list($sql);
    ?>
    <div class="wrapper-table" style="height: auto; overflow: scroll; max-height: 900px">
        <table class="sortable table table-striped" id="member_list" name="member_list" style="width: 100%">
            <thead>
            <tr>
                <th class="col-stt headcol1"><?php echo _("#"); ?></th>
                <th class="col-name headcol2"><?php echo _("Student Name"); ?></th>
                <th class="col-mail headcol3"><?php echo _("Email address"); ?></th>
                <th class="col-total cot-noi-bat">STUDENT AVERAGE SCORE</th>
                <th class="col-total cot-noi-bat">NO. OF NOT COMPLETED ACTIVITY</th>
                <th class="col-total cot-noi-bat">NO. OF COMPLETED ACTIVITY</th>
                <?php
                foreach ($dataItemGrade as $objItemGrade) {
                    ?>
                    <th class="col-grade"><?php echo $objItemGrade->itemname; ?></th>
                    <?php
                }
                ?>

            </tr>
            </thead>
            <tbody>
            <form action="member_tab.php" name="member_group" method="get">
                <?php
                $gradeFlowItem       = array();
                $gradeFlowStudent    = array();
                $activityFlowStudent = array();

                for ($i = 0; $i < count($dataUser); $i++) {
                    $obj    = &$dataUser[$i];
                    $userId = $obj->id;
                    ?>
                    <tr>
                        <td class="headcol1"><?php echo($i + 1); ?></td>
                        <td class="headcol2"><?php echo $obj->firstname . " " . $obj->lastname; ?></td>
                        <td class="headcol3"><?php echo $obj->email; ?></td>
                        <?php
                        $courseTotal = 0;
                        foreach ($dataItemGrade as $objItemGrade) {
                            $gradeItemID     = $objItemGrade->id;
                            $dataGradeDetail = $database_moodle->excute_query_return_record("select * from mdl_grade_grades where userid='$userId' and itemid = '$gradeItemID'");
                            if (!empty($dataGradeDetail) && !empty($dataGradeDetail["finalgrade"])) {
                                $courseTotal = $courseTotal + round($dataGradeDetail["finalgrade"], 2);
                                if (!isset($gradeFlowItem[$gradeItemID])) {
                                    $gradeFlowItem[$gradeItemID]["total"] = round($dataGradeDetail["finalgrade"], 2);
                                    $gradeFlowItem[$gradeItemID]["count"] = 1;
                                } else {
                                    $gradeFlowItem[$gradeItemID]["total"] = $gradeFlowItem[$gradeItemID]["total"] + round($dataGradeDetail["finalgrade"], 2);
                                    $gradeFlowItem[$gradeItemID]["count"] = $gradeFlowItem[$gradeItemID]["count"] + 1;
                                }

                                if (!isset($gradeFlowStudent[$userId])) {
                                    $gradeFlowStudent[$userId]["total"] = round($dataGradeDetail["finalgrade"], 2);
                                    $gradeFlowStudent[$userId]["count"] = 1;
                                } else {
                                    $gradeFlowStudent[$userId]["total"] = $gradeFlowStudent[$userId]["total"] + round($dataGradeDetail["finalgrade"], 2);
                                    $gradeFlowStudent[$userId]["count"] = $gradeFlowStudent[$userId]["count"] + 1;
                                }

                                $activityFlowStudent[$userId]["complelete"] = $activityFlowStudent[$userId]["complelete"] + 1;
                            } else {
                                $activityFlowStudent[$userId]["notcomplelete"] = $activityFlowStudent[$userId]["notcomplelete"] + 1;
                            } ?>
                            <?php
                        }
                        ?>
                        <td class="cot-noi-bat">
                            <?
                            if (isset($gradeFlowStudent[$userId])) {
                                $avgGradeFlowStudent       = $gradeFlowStudent[$userId]["total"] / $gradeFlowStudent[$userId]["count"];
                                $resultAvgGradeFlowStudent = round($avgGradeFlowStudent, 2);
                                if ($resultAvgGradeFlowStudent >= 7.5) {
                                    echo $resultAvgGradeFlowStudent;
                                } else {
                                    echo "<span style='color:red;'>" . $resultAvgGradeFlowStudent . "</span>";
                                }
                            } else { ?>
                                <span style="color: red">0</span>
                            <? }
                            ?>
                        </td>
                        <td class="cot-noi-bat"><?php echo !empty($activityFlowStudent[$userId]["notcomplelete"]) ? $activityFlowStudent[$userId]["notcomplelete"] : 0; ?></td>
                        <td class="cot-noi-bat"><?php echo !empty($activityFlowStudent[$userId]["complelete"]) ? $activityFlowStudent[$userId]["complelete"] : 0; ?></td>
                        <?php
                        foreach ($dataItemGrade as $objItemGrade) {
                            $gradeItemID     = $objItemGrade->id;
                            $dataGradeDetail = $database_moodle->excute_query_return_record("select * from mdl_grade_grades where userid='$userId' and itemid = '$gradeItemID'");
                            ?>
                            <td>
                                <?php if (!empty($dataGradeDetail) && !empty($dataGradeDetail["finalgrade"])) {
                                    echo round($dataGradeDetail["finalgrade"], 2);
                                } else {
                                    ?>
                                    <span style="color: red">X</span>
                                <? } ?>
                            </td>
                            <?php
                        }
                        ?>
                    </tr>
                    <?php
                }
                ?>
                <tr style="background: #18477f !important; color: white;">
                    <td style="background: #18477f !important; color: white;" colspan="3" class="headcol4">CLASS AVERAGE
                        SCORE
                    </td>
                    <?
                    $totalActivityCompleteFlowStudent    = 0;
                    $totalActivityNotCompleteFlowStudent = 0;
                    foreach ($activityFlowStudent as $keyUserID => $detailActivityGrade) {
                        $totalActivityCompleteFlowStudent    = $totalActivityCompleteFlowStudent + $detailActivityGrade["complelete"];
                        $totalActivityNotCompleteFlowStudent = $totalActivityNotCompleteFlowStudent + $detailActivityGrade["notcomplelete"];
                    }
                    ?>
                    <td style="background: #18477f !important; color: white;">
                        <?
                        $totalAVGGradeFlowItem = 0;
                        foreach ($gradeFlowStudent as $keyUserID => $detailGrade) {
                            $avgGradeFlowStudent   = round($detailGrade["total"] / $detailGrade["count"], 2);
                            $totalAVGGradeFlowItem = $totalAVGGradeFlowItem + $avgGradeFlowStudent;
                        }
                        if (count($gradeFlowStudent) > 0) {
                            echo round($totalAVGGradeFlowItem / count($gradeFlowStudent), 2);
                        } else {
                            echo 0;
                        }
                        ?>

                    </td>

                    <td style="background: #18477f !important; color: white;">
                        <?
                        if (count($activityFlowStudent) > 0) {
                            echo round($totalActivityNotCompleteFlowStudent / count($activityFlowStudent), 0);
                        } else {
                            echo 0;
                        }
                        ?>
                    </td>

                    <td style="background: #18477f !important; color: white;">
                        <?

                        if (count($activityFlowStudent) > 0) {
                            echo round($totalActivityCompleteFlowStudent / count($activityFlowStudent), 0);
                        } else {
                            echo 0;
                        }
                        ?>
                    </td>
                    <?php
                    foreach ($dataItemGrade as $objItemGrade) {
                        $gradeItemID = $objItemGrade->id;
                        ?>
                        <td style="background: #18477f !important; color: white;">
                            <?
                            if (isset($gradeFlowItem[$gradeItemID])) {
                                $avgGradeFlowItem = $gradeFlowItem[$gradeItemID]["total"] / $gradeFlowItem[$gradeItemID]["count"];
                                echo round($avgGradeFlowItem, 2);
                            } else { ?>
                                <span style="color: white">0</span>
                            <? }
                            ?>
                        </td>
                        <?php
                    }
                    ?>

                </tr>
            </form>
            </tbody>
        </table>
    </div>
    <?php
}

?>

