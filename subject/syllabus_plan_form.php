<?php
include 'resource.inc';
$aut = getAuthorised();
$additionalCondition = "AND parent_id IS NULL";
//if (isset($aut[1]) && $aut[1] != 'hanhdv@scotsenglish.vn') {
//    $additionalCondition = " AND parent_id IS NULL";
//}

$database                      = new dbmodule($db_host, $db_login, $db_password, $db_database);
$syl_id                        = $_REQUEST['syllabus_id'];
$checkPermissionConnectAllData = checkPermission("conect_all_data");
if ($checkPermissionConnectAllData) {
    $sql                           = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' $additionalCondition order by document_order asc";
    $listSyllabusDocumentPlan      = $database->excute_query_return_array_list($sql);
} else {
    $sql                           = "SELECT * FROM syllabus_plan_document where syllabus_id = '$syl_id' and is_ebook != 1 $additionalCondition order by document_order asc";
    $listSyllabusDocumentPlan      = $database->excute_query_return_array_list($sql);
}
$i                             = 0;
$documentPlan                  = array();
$UserName                      = $_SESSION['UserName'];
$checkPermissionConnectAllData = checkPermission("conect_all_data");
$statusAddEdit                 = checkPermission("subject_add");

$sql                = "SELECT * FROM fu_user where user_login = '$UserName'";
$infoUser           = $database->excute_query_return_record($sql);
$user_level         = $infoUser['user_level'];
$statusViewLinkFile = false;
if ($user_level == 2 || ($user_level == 1 and ($checkPermissionConnectAllData || empty($obj_syllabus->disable_view_file_staff)))) {
    $statusViewLinkFile = true;
}

foreach ($listSyllabusDocumentPlan as $iSyllabusDocumentPlan) {
    $link_file                                                                                                                                        = $iSyllabusDocumentPlan->document_link != "" ? $iSyllabusDocumentPlan->document_link : ("document/" . $iSyllabusDocumentPlan->document_file);
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["name"]         = $iSyllabusDocumentPlan->document_name;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["link"]         = $link_file;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["is_ebook"]     = $iSyllabusDocumentPlan->is_ebook;
    $documentPlan[$iSyllabusDocumentPlan->syllabus_plan_id . "_" . $iSyllabusDocumentPlan->document_type][$iSyllabusDocumentPlan->id]["folder_ebook"] = $iSyllabusDocumentPlan->folder_ebook;
}
?>
<script type="text/javascript">
    function add_materials_plan(id, type) {
        window.open("add_materials_plan.php?id=" + id + "&type=" + type, '_blank').focus();
    }

    function setDataMaterial(id, type, data) {
        var idboxDocument = "list_file_" + type + "_" + id;
        document.getElementById(idboxDocument).innerHTML = data;
    }
</script>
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
    .box-file-attack {
        min-width: 250px;
    }

    body, input, textarea {
        font-family: Arial, Tahoma, Verdana, Arial, sans-serif !important;
        font-size: 13px; /* if that’s what you want... */
    }

    td {
        border: 1px solid #c7d5d4;
    }

    .button-save {
        color: white;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        align-items: center;
        margin: 20px auto;
        display: block;
    }

    .text-uppercase {
        text-transform: uppercase;
    }
</style>

<form name="syllabusplanform" method="post" action="subject.add.php">

    <div id="syllabusplan">
        <? if ($statusAddEdit) { ?>
            <center>
                <h5>
                    <a href="import_syllabus_excel.php?syllabus_id=<?php echo $_REQUEST['syllabus_id']; ?>&id=<?php echo $_REQUEST['id']; ?>"
                       target="_blank"><?php echo $title_syllabus_import_excel; ?></a>
                </h5>
            </center>
        <? } ?>
        <table class='table table-striped'>
            <thead>
            <tr>
                <th class="text-uppercase" style="min-width: 40px"><?php echo $title_syllabus_no; ?></th>
                <th class="text-uppercase" style="min-width: 120px"><?php echo _("Lecture"); ?></th>
                <th class="text-uppercase" style="min-width: 100px"><?php echo $title_syllabus_unit; ?></th>
                <th class="text-uppercase"><?php echo $title_syllabus_section_object; ?></th>
                <th class="text-uppercase"><?php echo $title_syllabus_main_contents; ?></th>
                <th class="box-file-attack text-uppercase"><?php echo $title_syllabus_teaching_materials; ?></th>
                <th class="text-uppercase"><?php echo $title_syllabus_homework_assignment; ?></th>
                <th class="box-file-attack text-uppercase"><?php echo $title_syllabus_worksheet; ?></th>
                <? if ($statusAddEdit) { ?>
                    <th class="text-uppercase"><?php echo $title_delete; ?></th>
                <? } ?>
            </tr>
            </thead>
            <tbody>
            <?php
            if ($_REQUEST['delete']) {
                $sql = "DELETE FROM $db_common_database.t7_syllabus_plan WHERE syllabus_id='$syl_id'";
                $database->excute_non_query($sql);
            }
            for ($i = 0, $n = count($dsSyllabusPlan); $i < $n; $i++) {
                //Assign value to an array
                $obj_syllabusplan_array = &$dsSyllabusPlan[$i];
                ?>
                <tr>
                    <td><input type="text" name="course_session<?php echo $i ?>"
                               value="<?php echo $obj_syllabusplan_array->course_session ?>"
                               id="course_session<?php echo $i ?>" size="2"/></td>
                    <td><input type="text" name="lecture_name<?php echo $i ?>"
                               value="<?php echo $obj_syllabusplan_array->lecture_name ?>"
                               id="lecture_name<?php echo $i ?>" size="16"/></td>
                    <td><input type="text" name="unit<?php echo $i ?>"
                               value="<?php echo $obj_syllabusplan_array->unit ?>"
                               id="unit<?php echo $i ?>" size="12"/></td>
                    <td><textarea rows="4" cols="50" name="muc_tieu<?php echo $i ?>"
                                  style="width:100%"><?php echo $obj_syllabusplan_array->muc_tieu ?></textarea>
                    </td>
                    <td><textarea rows="4" cols="50" name="noi_dung<?php echo $i ?>"
                                  style="width:100%"><?php echo $obj_syllabusplan_array->noi_dung ?></textarea>
                    </td>
                    <td>
                        <div id="list_file_materials_<?php echo $obj_syllabusplan_array->id ?>">
                            <?
                            if (!empty($documentPlan[$obj_syllabusplan_array->id . "_materials"])) {
                                foreach ($documentPlan[$obj_syllabusplan_array->id . "_materials"] as $iDocumentMaterial) {
                                    if ($statusViewLinkFile) {
                                        $is_ebook     = $iDocumentMaterial["is_ebook"];
                                        $folder_ebook = $iDocumentMaterial["folder_ebook"];
                                        if ($is_ebook == 1) {
                                            echo " <a href='document/ebook/" . $folder_ebook . "/view.php' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                        } else {
//                                            echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                            echo '<a href="' . $iDocumentMaterial["link"] . '" target="_blank">' . $iDocumentMaterial["name"] . '</a><br>';
                                        }
                                    } else {
                                        echo " <span>" . $iDocumentMaterial["name"] . "</span></br>";
                                    }
                                }
                            }
                            ?>
                        </div>
                        </br>
                        </br>
                        <? if ($statusAddEdit) { ?>
                            <a style="float: right"
                               href="javascript:add_materials_plan('<?php echo $obj_syllabusplan_array->id ?>','materials');"><?php echo $title_syllabus_add_edit; ?></a>
                        <? } ?>
                    </td>
                    <td><textarea rows="4" cols="50" name="tu_hoc<?php echo $i ?>"
                                  style="width:100%"><?php echo $obj_syllabusplan_array->tu_hoc ?></textarea>
                    </td>
                    <td>
                        <div id="list_file_homeworks_<?php echo $obj_syllabusplan_array->id ?>">
                            <?
                            if (!empty($documentPlan[$obj_syllabusplan_array->id . "_homeworks"])) {
                                foreach ($documentPlan[$obj_syllabusplan_array->id . "_homeworks"] as $iDocumentMaterial) {
                                    if ($statusViewLinkFile) {
                                        $is_ebook     = $iDocumentMaterial["is_ebook"];
                                        $folder_ebook = $iDocumentMaterial["folder_ebook"];
                                        if ($is_ebook == 1) {
                                            echo " <a href='document/ebook/" . $folder_ebook . "/view.php' target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                        } else {
                                            echo " <a href=" . $iDocumentMaterial["link"] . " target='_blank'>" . $iDocumentMaterial["name"] . "</a></br>";
                                        }
                                    } else {
                                        echo " <span>" . $iDocumentMaterial["name"] . "</span></br>";
                                    }
                                }
                            }
                            ?>
                        </div>
                        </br>
                        </br>
                        <? if ($statusAddEdit) { ?>
                            <a style="float: right"
                               href="javascript:add_materials_plan('<?php echo $obj_syllabusplan_array->id ?>','homeworks');"><?php echo $title_syllabus_add_edit; ?></a>
                        <? } ?>
                    </td>
                    <? if ($statusAddEdit) { ?>
                        <td>
                            <input type="checkbox" name="deleteSyllabusPlan<?php echo $i ?>"/>
                        </td>
                    <? } ?>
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
            <div style="width:100%; float: left">
                <input type="button" class="form-btn-link-add button-save" name="saveSyllabusPlan" id="saveSyllabusPlan"
                       value="<?php echo $title_save; ?>"/>
            </div>
            <br/>
            <br/>

        <?php } ?>
    </div>
</form>
