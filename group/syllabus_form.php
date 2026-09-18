<?php
include 'resource.inc';
$aut = getAuthorised();
$syl_id                   = $_REQUEST['syllabus_id'];
$sql                      = "SELECT * FROM t7_syllabus_plan where syllabus_id = '$syl_id' order by course_session asc";
$dsSyllabusPlan = $database->excute_query_return_array_list($sql);

$additionalCondition = "";

if (isset($aut[1]) && $aut[1] != 'hanhdv@scotsenglish.vn') {
    $additionalCondition = " AND parent_id IS NULL";
}

$checkPermissionConnectAllData = checkPermission("conect_all_data");
if ($checkPermissionConnectAllData) {
    $sql                           = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' $additionalCondition order by document_order asc";
    $listSyllabusDocumentPlan      = $database->excute_query_return_array_list($sql);
} else {
    $sql                           = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' and is_ebook != 1 $additionalCondition order by document_order asc";
    $listSyllabusDocumentPlan      = $database->excute_query_return_array_list($sql);
}
$i                        = 0;
$documentPlan             = array();
foreach ($listSyllabusDocumentPlan as $iSyllabusDocumentPlan) {
    $link_file                                                                                                                                = $iSyllabusDocumentPlan->document_link != "" ? $iSyllabusDocumentPlan->document_link : ("document/" . $iSyllabusDocumentPlan->document_file);
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["name"] = $iSyllabusDocumentPlan->document_name;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["link"] = $link_file;
}
?>
<link type="text/css" rel="stylesheet" href="../core/fu.css"/>
<link rel='StyleSheet' href='../css/style.css' type='text/css'>
<script type="text/javascript">
    function add_materials_plan(id, type) {
        window.open("add_materials_plan.php?id=" + id + "&type=" + type, '_blank').focus();
    }

    function setDataMaterial(id, type, data) {
        var idboxDocument = "list_file_" + type + "_" + id;
        document.getElementById(idboxDocument).innerHTML = data;
    }
</script>
<style>
    .box-file-attack {
        min-width: 220px;
    }
</style>
<form name="syllabusplanform" method="post" action="subject.add.php">
    <div id="syllabusplan">
        <table>
            <tr>
                <th style="min-width: 100px"><?php echo _("Section No"); ?></th>
                <th style="min-width: 120px"><?php echo _("Lecture"); ?></th>
                <th><?php echo _("Section Objectives"); ?></th>
                <th><?php echo _("Section Main Contents"); ?></th>
                <th class="box-file-attack"><?php echo _("Materials Main Contents"); ?></th>
                <th><?php echo _("Homework & Supplementary Worksheet"); ?></th>
                <th class="box-file-attack"><?php echo _("Materials Homework"); ?></th>
                <th><?php echo _("Delete"); ?></th>
            </tr>
            <tbody>
            <?php

            for ($i = 0, $n = count($dsSyllabusPlan); $i < $n; $i++) {
                //Assign value to an array
                $obj_syllabusplan_array = &$dsSyllabusPlan[$i];
                ?>
                <?php $session_list = sql_query("SELECT * FROM $db_common_database.session_type ORDER BY `order` ASC"); ?>
                <tr>
                    <td><input type="text" name="course_session<?php echo $i ?>"
                               value="<?php echo $obj_syllabusplan_array->course_session ?>"
                               id="course_session<?php echo $i ?>" size="3"/></td>
                    <td><input type="text" name="lecture_name<?php echo $i ?>"
                               value="<?php echo $obj_syllabusplan_array->lecture_name ?>"
                               id="lecture_name<?php echo $i ?>" size="16"/></td>
                    <td><textarea rows="4" cols="30" name="muc_tieu<?php echo $i ?>"><?php echo $obj_syllabusplan_array->muc_tieu ?></textarea>
                    </td>
                    <td><textarea rows="4" cols="30" name="noi_dung<?php echo $i ?>"><?php echo $obj_syllabusplan_array->noi_dung ?></textarea>
                    </td>
                    <td>
                        <div id="list_file_materials_<?php echo $obj_syllabusplan_array->id ?>">
                            <?
                            if (!empty($documentPlan[$obj_syllabusplan_array->id . "_materials"])) {
                                foreach ($documentPlan[$obj_syllabusplan_array->id . "_materials"] as $iDocumentMaterial) {
                                    echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                }
                            }
                            ?>
                        </div>
                        </br>
                        <? if (true) { ?>
                            <a href="javascript:add_materials_plan('<?php echo $obj_syllabusplan_array->id ?>','materials');">Add
                                Meterials Main Contents </a>
                        <? } ?>
                    </td>
                    <td><textarea rows="4" cols="30" name="tu_hoc<?php echo $i ?>"><?php echo $obj_syllabusplan_array->tu_hoc ?></textarea>
                    </td>
                    <td>
                        <div id="list_file_homeworks_<?php echo $obj_syllabusplan_array->id ?>">
                            <?
                            if (!empty($documentPlan[$obj_syllabusplan_array->id . "_homeworks"])) {
                                foreach ($documentPlan[$obj_syllabusplan_array->id . "_homeworks"] as $iDocumentMaterial) {
                                    echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                }
                            }
                            ?>
                        </div>
                        </br>
                        <? if (true) { ?>
                            <a href="javascript:add_materials_plan('<?php echo $obj_syllabusplan_array->id ?>','homeworks');">Add
                                Meterials Homework</a>
                        <? } ?>
                    </td>
                    <td>
                        <input type="checkbox" name="deleteSyllabusPlan<?php echo $i ?>"/>
                    </td>
                </tr>
                <input type="hidden" name="syllabusPlanID<?php echo $i ?>"
                       value="<?php echo $obj_syllabusplan_array->id ?>"/>

            <?php } ?>
            </tbody>
        </table>
        <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>"/>
        <input type="hidden" name="updateSyllabusPlan" value="1"/>
        <input type="hidden" name="syllabus_id" value="<?php echo $_REQUEST['syllabus_id']; ?>"/>
        <?php if (checkPermission("syllabus_add")) { ?>
            <input type="button" name="saveSyllabusPlan" id="saveSyllabusPlan"
                   value="<?php echo _("Save"); ?>" <?php echo $obj_syllabus->status == "STARTED" ? " disabled=disabled " : "" ?>/>

            <!--            <input type="button" onclick="if (confirm('Bạn có chắc chắn muốn xóa tất cả các buổi học không?')) {-->
            <!--                            this.form.submit();-->
            <!--                        }" name="delete" id="delete" value="--><?php //echo _("Xóa toàn bộ"); ?><!--"/>-->
        <?php } ?>
    </div>
</form>
